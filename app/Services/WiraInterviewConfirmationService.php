<?php

namespace App\Services;

use App\Models\WiraCallHistory;
use App\Models\WiraInterviewConfirmation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Second WIRA AI call (type "outbound-interview-confirmation").
 *
 * Only candidates whose first screening call marked them as interested are called:
 *  - On-role categories: interested (HIGH/MEDIUM) AND screening score strictly > 50
 *  - All other categories: interested AND job interest level MEDIUM or HIGH
 *
 * Eligibility is decided here (backend only), stored on wira_call_histories, and re-checked
 * right before every dial.
 */
class WiraInterviewConfirmationService
{
    const CALL_TYPE = 'outbound-interview-confirmation';
    const SCREENING_TYPE = 'outbound-screening';
    const TZ = 'Asia/Kolkata';

    // Screening call still running: no decision yet
    const IN_FLIGHT_STATUSES = ['initiated', 'in_progress', 'in-progress', 'finalizing'];
    const COMPLETED_STATUSES = ['completed', 'score_generated'];

    // Hangups after which the screening interest result cannot be trusted
    const UNRELIABLE_HANGUPS = ['no_response', 'no_answer', 'candidate_busy', 'busy', 'language_barrier', 'voicemail_detected'];

    const FINAL_CALL_STATUSES = ['completed', 'no_answer', 'busy', 'failed', 'canceled'];

    const EXCLUSION_REASONS = [
        'screening_not_completed' => 'First call not completed (busy / no answer / failed)',
        'unreliable_result' => 'First call result not reliable (too short / dropped)',
        'invalid_call_id' => 'No valid screening call ID',
        'not_interested' => 'Not interested / LOW interest',
        'no_interest_result' => 'Interest result not available',
        'interest_not_medium_high' => 'Interest level not MEDIUM / HIGH',
        'no_score' => 'On-role: screening score missing',
        'score_not_above_50' => 'On-role: score not above 50%',
        'score_below_threshold' => 'Off-role: score below 30%',
        'feature_paused' => '2nd AI call is turned off',
        'no_phone' => 'Phone number missing',
        'duplicate_screening' => '2nd call already exists for this phone + position',
        'already_responded' => 'Already confirmed / declined via 2nd call',
        // Manual send only
        'already_completed' => '2nd call already completed',
        'already_calling' => '2nd call already in progress',
        'already_skipped' => '2nd call already skipped / rejected',
        'wira_rejected' => 'Rejected by WIRA',
    ];

    // Options of the report's "2nd Call Result" filter (see applyReportFilter)
    const REPORT_FILTERS = [
        'interested' => 'Interested for interview (confirmed + rescheduled)',
        'confirmed' => 'Interview confirmed',
        'rescheduled' => 'Rescheduled',
        'declined' => 'Declined',
        'not_answered' => 'Not answered (all attempts)',
        'completed' => '2nd call completed (any result)',
        'scheduled' => '2nd call scheduled / in progress',
        'eligible' => 'Eligible for 2nd call',
        'excluded' => 'Excluded by rules',
    ];

    /**
     * Pure eligibility check on one screening call.
     *
     * @return array [bool|null $eligible, string|null $reasonCode]  ($eligible null = screening call still running)
     */
    public function evaluate(WiraCallHistory $call): array
    {
        $status = strtolower(trim($call->status ?? ''));
        if ($status === '' || in_array($status, self::IN_FLIGHT_STATUSES)) {
            return [null, null];
        }
        if (! in_array($status, self::COMPLETED_STATUSES)) {
            return [false, 'screening_not_completed'];
        }
        if (! $this->isValidScreeningCallId($call->call_id)) {
            return [false, 'invalid_call_id'];
        }

        $hangup = strtolower(trim($call->hangup_cause ?? ''));
        $jobInterest = $this->normalizeLevel($call->job_interest);
        $interest = $this->normalizeLevel($call->interest);

        if ($hangup === 'candidate_not_interested'
            || in_array($jobInterest, ['LOW', 'NOT_INTERESTED'])
            || in_array($interest, ['LOW', 'NOT_INTERESTED'])) {
            return [false, 'not_interested'];
        }
        if ((int) $call->duration < 20 || in_array($hangup, self::UNRELIABLE_HANGUPS)) {
            return [false, 'unreliable_result'];
        }

        if ($this->isOnrole($call->software_category)) {
            $level = $jobInterest ?: $interest;
            if (! $level) {
                return [false, 'no_interest_result'];
            }
            if (! in_array($level, ['HIGH', 'MEDIUM'])) {
                return [false, 'interest_not_medium_high'];
            }
            if ($call->score === null || $call->score === '' || ! is_numeric($call->score)) {
                return [false, 'no_score'];
            }
            if ((float) $call->score <= 50) {
                return [false, 'score_not_above_50'];
            }
        } else {
            if (! $jobInterest) {
                return [false, 'no_interest_result'];
            }
            if (! in_array($jobInterest, ['HIGH', 'MEDIUM'])) {
                return [false, 'interest_not_medium_high'];
            }
            // Offrole MEDIUM calls with very low scores are not genuinely interested
            if (! \App\Support\WiraInterestRule::passesScore($call->software_category, $call->score, $call->job_interest, $call->interest)) {
                return [false, 'score_below_threshold'];
            }
        }

        if (strlen($this->phoneLast10($call->phone_number)) < 10) {
            return [false, 'no_phone'];
        }

        return [true, null];
    }

    /**
     * Evaluate finished screening calls created in the last $days days and store the decision.
     */
    public function refreshEligibility(int $days): int
    {
        $count = 0;

        WiraCallHistory::query()
            ->where('created_at', '>=', now()->subDays($days)->startOfDay())
            ->whereNotIn('status', self::IN_FLIGHT_STATUSES)
            ->where(function ($q) {
                $q->whereNull('second_call_evaluated_at')
                    ->orWhereColumn('updated_at', '>', 'second_call_evaluated_at');
            })
            ->chunkById(500, function ($calls) use (&$count) {
                foreach ($calls as $call) {
                    [$eligible, $reason] = $this->evaluate($call);
                    if ($eligible === null) {
                        continue;
                    }
                    $this->storeEvaluation($call->id, $eligible, $reason);
                    $count++;
                }
            });

        return $count;
    }

    /**
     * Put eligible screening calls (last $days days) that have no second call yet into the scheduling queue.
     */
    public function queueEligible(int $days): int
    {
        if ($this->isPaused()) {
            return 0;
        }

        $queued = 0;

        WiraCallHistory::query()
            ->where('second_call_eligible', 1)
            ->where('created_at', '>=', now()->subDays($days)->startOfDay())
            ->doesntHave('interviewConfirmation')
            ->chunkById(200, function ($calls) use (&$queued) {
                foreach ($calls as $call) {
                    // Re-check: the row may have changed since it was evaluated
                    [$eligible, $reason] = $this->evaluate($call);
                    if (! $eligible) {
                        $this->storeEvaluation($call->id, (bool) $eligible, $reason ?? 'unreliable_result');
                        continue;
                    }

                    $phone10 = $this->phoneLast10($call->phone_number);
                    if ($this->hasOtherConfirmation($phone10, $call->position_id)) {
                        $this->storeEvaluation($call->id, false, 'duplicate_screening');
                        continue;
                    }

                    WiraInterviewConfirmation::create([
                        'screening_history_id' => $call->id,
                        'screening_call_id' => $call->call_id,
                        'user_id' => $call->user_id,
                        'software_category' => $call->software_category,
                        'candidate_id' => $call->candidate_id,
                        'position_id' => $call->position_id,
                        'phone_last10' => $phone10,
                        'status' => 'scheduled',
                        'scheduled_at' => $this->firstCallTime($call),
                    ]);
                    $queued++;
                }
            });

        return $queued;
    }

    /**
     * Whether a recruiter may send the second call for this screening call from the report.
     * Never once a second call has been dialled or finished (auto or manual).
     */
    public function canSendManually(WiraCallHistory $call): bool
    {
        if ($this->isPaused() || $call->second_call_eligible !== true) {
            return false;
        }

        $conf = $call->interviewConfirmation;

        return ! $conf || in_array($conf->status, ['scheduled', 'retry_scheduled']);
    }

    /**
     * Send the second call now for recruiter-selected screening calls.
     * Every candidate is re-checked against the same eligibility rules as the automatic flow.
     *
     * @param  \Illuminate\Support\Collection|WiraCallHistory[]  $calls  (with interviewConfirmation loaded)
     * @return array ['dialled' => int, 'scheduled' => int, 'next_window' => string|null, 'skipped' => [reasonCode => count]]
     */
    public function sendManually($calls, int $userId): array
    {
        $result = ['dialled' => 0, 'scheduled' => 0, 'next_window' => null, 'skipped' => []];
        $skip = function ($code) use (&$result) {
            $result['skipped'][$code] = ($result['skipped'][$code] ?? 0) + 1;
        };

        if ($this->isPaused()) {
            $result['skipped']['feature_paused'] = count($calls);
            return $result;
        }

        $inWindow = $this->withinDispatchWindow();
        $sendAt = $inWindow ? now() : $this->nextWindowStart();
        $rowIds = [];

        foreach ($calls as $call) {
            $conf = $call->interviewConfirmation;
            if ($conf && in_array($conf->status, WiraInterviewConfirmation::DONE_STATUSES)) {
                $skip('already_completed');
                continue;
            }
            if ($conf && in_array($conf->status, ['dispatching', 'queued'])) {
                $skip('already_calling');
                continue;
            }
            if ($conf && in_array($conf->status, ['skipped', 'failed'])) {
                $skip('already_skipped');
                continue;
            }

            [$eligible, $reason] = $this->evaluate($call);
            if ($eligible !== null) {
                $this->storeEvaluation($call->id, $eligible, $reason);
            }
            if (! $eligible) {
                $skip($reason ?? 'screening_not_completed');
                continue;
            }

            if ($conf) {
                // Already waiting for the automatic slot: bring it forward
                $conf->update(['scheduled_at' => $sendAt, 'source' => 'manual', 'initiated_by' => $userId]);
                $rowIds[] = $conf->id;
                continue;
            }

            $phone10 = $this->phoneLast10($call->phone_number);
            if ($this->hasOtherConfirmation($phone10, $call->position_id)) {
                $this->storeEvaluation($call->id, false, 'duplicate_screening');
                $skip('duplicate_screening');
                continue;
            }

            $rowIds[] = WiraInterviewConfirmation::create([
                'screening_history_id' => $call->id,
                'screening_call_id' => $call->call_id,
                'user_id' => $call->user_id,
                'software_category' => $call->software_category,
                'candidate_id' => $call->candidate_id,
                'position_id' => $call->position_id,
                'phone_last10' => $phone10,
                'status' => 'scheduled',
                'source' => 'manual',
                'initiated_by' => $userId,
                'scheduled_at' => $sendAt,
            ])->id;
        }

        if (! $rowIds) {
            return $result;
        }

        if (! $inWindow) {
            $result['scheduled'] = count($rowIds);
            $result['next_window'] = $sendAt->copy()->setTimezone(self::TZ)->format('d M Y, h:i A');
            return $result;
        }

        $result['dialled'] = $this->dispatchDue($rowIds);
        // Rows WIRA asked to retry shortly (busy / temporary error) stay scheduled
        $result['scheduled'] = WiraInterviewConfirmation::whereIn('id', $rowIds)
            ->whereIn('status', ['scheduled', 'retry_scheduled'])->count();
        foreach (WiraInterviewConfirmation::whereIn('id', $rowIds)->whereIn('status', ['skipped', 'failed'])->get() as $row) {
            if (isset(self::EXCLUSION_REASONS[$row->exclusion_reason])) {
                $skip($row->exclusion_reason);
            } else {
                $skip('wira_rejected');
                $result['errors'][] = $row->last_error;
            }
        }

        return $result;
    }

    /**
     * Dial every due second call after revalidating the candidate.
     *
     * @param  array|null  $ids  only these confirmation rows (manual send)
     * @param  bool  $manualOnly  only rows sent manually (automatic calling disabled)
     */
    public function dispatchDue(?array $ids = null, bool $manualOnly = false): int
    {
        // Recover rows left in "dispatching" by a crashed run
        WiraInterviewConfirmation::where('status', 'dispatching')
            ->where('updated_at', '<', now()->subMinutes(10))
            ->update(['status' => 'scheduled']);

        if ($this->isPaused() || ! $this->withinDispatchWindow()) {
            return 0;
        }

        $due = WiraInterviewConfirmation::whereIn('status', ['scheduled', 'retry_scheduled'])
            ->where('scheduled_at', '<=', now())
            ->when($ids !== null, function ($q) use ($ids) {
                $q->whereIn('id', $ids);
            }, function ($q) {
                $q->limit(config('services.wira.interview_confirmation.dispatch_batch', 50));
            })
            ->when($manualOnly, function ($q) {
                $q->where('source', 'manual');
            })
            ->orderBy('scheduled_at')
            ->get();

        $dispatched = 0;
        foreach ($due as $row) {
            $previousStatus = $row->status;
            $claimed = WiraInterviewConfirmation::whereKey($row->id)
                ->where('status', $previousStatus)
                ->update(['status' => 'dispatching', 'updated_at' => now()]);
            if (! $claimed) {
                continue;
            }

            $reason = $this->revalidate($row);
            if ($reason) {
                $row->update(['status' => 'skipped', 'exclusion_reason' => $reason]);
                continue;
            }

            $result = $this->dispatchCall($row, $previousStatus);
            if ($result === 'unauthorized') {
                break;
            }
            if ($result === 'queued') {
                $dispatched++;
            }
        }

        return $dispatched;
    }

    /**
     * Read results of dialled second calls and decide on retries.
     */
    public function pollQueued(): int
    {
        $rows = WiraInterviewConfirmation::where('status', 'queued')
            ->whereNotNull('wira_call_id')
            ->where(function ($q) {
                $q->whereNull('last_polled_at')->orWhere('last_polled_at', '<', now()->subMinute());
            })
            ->orderBy('last_polled_at')
            ->limit(100)
            ->get();

        $finished = 0;
        foreach ($rows as $row) {
            if ($this->pollOne($row)) {
                $finished++;
            }
        }

        return $finished;
    }

    /**
     * Parse the outcome out of the confirmation call summary.
     */
    public function parseSummary(?string $summary): array
    {
        $summary = trim((string) $summary);
        $labels = 'Interview day|Rescheduled to|Decline reason|Candidate concern|Referral|Voicemail|Screening callId';

        $pick = function ($label) use ($summary, $labels) {
            return preg_match('/' . $label . ': (.*?)\.(?= (?:' . $labels . ')\b|$)/su', $summary, $m) ? $m[1] : null;
        };

        return [
            'status' => preg_match('/Status: (\w+)\./u', $summary, $m) ? strtolower($m[1]) : null,
            'interview_day' => $pick('Interview day'),
            'rescheduled_to' => $pick('Rescheduled to'),
            'decline_reason' => $pick('Decline reason'),
            'concern' => $pick('Candidate concern'),
            'referral' => $pick('Referral'),
            'screening_call_id' => $pick('Screening callId'),
            'voicemail' => (bool) preg_match('/Voicemail \/ call assistant answered/u', $summary),
        ];
    }

    /**
     * Second-call numbers for the WIRA report, for the screening calls matched by $screeningQuery.
     */
    public function reportSummary(Builder $screeningQuery): array
    {
        $screening = (clone $screeningQuery)->setEagerLoads([]);

        $summary = [
            'eligible' => (clone $screening)->where('second_call_eligible', 1)->count(),
            'excluded' => 0,
            'scheduled' => 0,
            'completed' => 0,
            'confirmed' => 0,
            'rescheduled' => 0,
            'declined' => 0,
            'skipped' => 0,
            'exclusion_reasons' => [],
        ];

        $excluded = (clone $screening)->where('second_call_eligible', 0)
            ->toBase()
            ->select('second_call_exclusion_reason', DB::raw('count(*) as total'))
            ->groupBy('second_call_exclusion_reason')
            ->get();
        foreach ($excluded as $row) {
            $code = $row->second_call_exclusion_reason ?: 'unreliable_result';
            $summary['exclusion_reasons'][$code] = ($summary['exclusion_reasons'][$code] ?? 0) + (int) $row->total;
            $summary['excluded'] += (int) $row->total;
        }

        $confirmations = WiraInterviewConfirmation::whereIn('screening_history_id', (clone $screening)->select('wira_call_histories.id'))
            ->select('status', 'outcome', 'exclusion_reason', DB::raw('count(*) as total'))
            ->groupBy('status', 'outcome', 'exclusion_reason')
            ->toBase()
            ->get();
        foreach ($confirmations as $row) {
            $total = (int) $row->total;
            if (in_array($row->status, WiraInterviewConfirmation::PENDING_STATUSES)) {
                $summary['scheduled'] += $total;
            } elseif (in_array($row->status, WiraInterviewConfirmation::DONE_STATUSES)) {
                $summary['completed'] += $total;
                if (in_array($row->outcome, ['confirmed', 'rescheduled', 'declined'])) {
                    $summary[$row->outcome] += $total;
                }
            } else {
                // skipped at call time / rejected by WIRA
                $summary['skipped'] += $total;
                $code = isset(self::EXCLUSION_REASONS[$row->exclusion_reason]) ? $row->exclusion_reason : 'skipped_other';
                $summary['exclusion_reasons'][$code] = ($summary['exclusion_reasons'][$code] ?? 0) + $total;
            }
        }

        arsort($summary['exclusion_reasons']);

        return $summary;
    }

    /**
     * Apply the report's "2nd Call" drill-down filter to a wira_call_histories query.
     */
    public function applyReportFilter(Builder $query, string $filter): void
    {
        switch ($filter) {
            case 'eligible':
                $query->where('second_call_eligible', 1);
                break;
            case 'excluded':
                $query->where(function ($q) {
                    $q->where('second_call_eligible', 0)
                        ->orWhereHas('interviewConfirmation', function ($c) {
                            $c->whereIn('status', ['skipped', 'failed']);
                        });
                });
                break;
            case 'scheduled':
                $query->whereHas('interviewConfirmation', function ($c) {
                    $c->whereIn('status', WiraInterviewConfirmation::PENDING_STATUSES);
                });
                break;
            case 'completed':
                $query->whereHas('interviewConfirmation', function ($c) {
                    $c->whereIn('status', WiraInterviewConfirmation::DONE_STATUSES);
                });
                break;
            case 'interested':
                // 2nd call answered and the candidate will come for the interview (on the planned or another day)
                $query->whereHas('interviewConfirmation', function ($c) {
                    $c->whereIn('status', WiraInterviewConfirmation::DONE_STATUSES)->whereIn('outcome', ['confirmed', 'rescheduled']);
                });
                break;
            case 'confirmed':
            case 'rescheduled':
            case 'declined':
                $query->whereHas('interviewConfirmation', function ($c) use ($filter) {
                    $c->whereIn('status', WiraInterviewConfirmation::DONE_STATUSES)->where('outcome', $filter);
                });
                break;
            case 'not_answered':
                // all attempts used without reaching the candidate
                $query->whereHas('interviewConfirmation', function ($c) {
                    $c->where('status', 'exhausted');
                });
                break;
        }
    }

    public function exclusionLabel(?string $code): string
    {
        return self::EXCLUSION_REASONS[$code] ?? ($code ? ucfirst(str_replace('_', ' ', $code)) : 'Not eligible');
    }

    /* ------------------------------------------------------------------ */

    private function dispatchCall(WiraInterviewConfirmation $row, string $previousStatus): string
    {
        $payload = [
            'type' => self::CALL_TYPE,
            'callId' => $row->screening_call_id,
        ];

        try {
            $response = $this->http()->post($this->url('/make-plivo-call'), $payload);
        } catch (\Exception $e) {
            Log::error("WIRA confirmation dispatch error (row {$row->id}): " . $e->getMessage());
            $row->update(['status' => $previousStatus, 'scheduled_at' => now()->addMinutes(10), 'last_error' => $e->getMessage()]);
            return 'retry';
        }

        $body = $response->json() ?? [];
        $code = (int) ($body['statusCode'] ?? $response->status());
        $message = (string) ($body['message'] ?? $response->body());
        $data = $body['data'] ?? [];

        if ($response->status() === 401) {
            Log::error('WIRA confirmation dispatch unauthorized: check WIRA_AI_API_KEY.');
            $row->update(['status' => $previousStatus, 'last_error' => 'Unauthorized: check WIRA_AI_API_KEY']);
            return 'unauthorized';
        }

        if ($code === 200 && ! empty($body['success']) && ! empty($data['wiraCallId'])) {
            $row->update([
                'status' => 'queued',
                'wira_call_id' => (string) $data['wiraCallId'],
                'attempts' => $row->attempts + 1,
                'last_attempt_at' => now(),
                'last_polled_at' => null,
                'last_error' => null,
            ]);
            return 'queued';
        }

        $existingId = $data['data']['existingWiraCallId'] ?? null;
        if ($existingId) {
            // WIRA already has an active / finished confirmation call for this screening call: track that one
            $row->update([
                'status' => 'queued',
                'wira_call_id' => (string) $existingId,
                'last_polled_at' => null,
                'last_error' => $message,
            ]);
            return 'queued';
        }

        if (stripos($message, 'already being processed') !== false) {
            $row->update(['status' => $previousStatus, 'scheduled_at' => now()->addMinutes(5), 'last_error' => $message]);
            return 'retry';
        }

        if ($code >= 500 || stripos($message, 'intro audio') !== false) {
            $row->update(['status' => $previousStatus, 'scheduled_at' => now()->addMinutes(10), 'last_error' => $message]);
            return 'retry';
        }

        // Invalid / unknown callId, not a screening call, no phone, validation error: never retry
        $row->update(['status' => 'failed', 'exclusion_reason' => mb_substr($message, 0, 250), 'last_error' => $message]);
        return 'failed';
    }

    private function pollOne(WiraInterviewConfirmation $row): bool
    {
        try {
            $response = $this->http()->get($this->url('/conversation-calls/' . urlencode($row->wira_call_id) . '/full'));
        } catch (\Exception $e) {
            $row->update(['last_polled_at' => now(), 'last_error' => $e->getMessage()]);
            return false;
        }

        $body = $response->json() ?? [];
        // WIRA returns HTTP 200 for "not found" / DB errors: the real result is in the body
        if (empty($body['success']) || empty($body['data']['conversationCall'])) {
            $row->update(['last_polled_at' => now(), 'last_error' => (string) ($body['message'] ?? $response->body())]);
            return false;
        }

        $call = $body['data']['conversationCall'];
        $screening = $body['data']['outboundScreening'] ?? [];
        $callStatus = $call['status'] ?? null;
        $summary = $call['summary'] ?? null;

        $row->fill([
            'call_status' => $callStatus,
            'hangup_cause' => $call['hangupCause'] ?? null,
            'interest' => $call['interest'] ?? null,
            'score' => isset($screening['score']) && is_numeric($screening['score']) ? (int) $screening['score'] : null,
            'duration' => isset($call['duration']) && is_numeric($call['duration']) ? (int) $call['duration'] : null,
            'total_cost' => isset($call['totalCost']) && is_numeric($call['totalCost']) ? (float) $call['totalCost'] : null,
            'recording_url' => $call['recordingUrl'] ?? $row->recording_url,
            'transcript' => $call['transcript'] ?? null,
            'summary' => $summary,
            'last_polled_at' => now(),
            'last_error' => null,
        ]);

        if (! in_array($callStatus, self::FINAL_CALL_STATUSES)) {
            $row->save();
            return false;
        }

        if ($callStatus === 'completed' && ! $summary) {
            // Summary is written shortly after the call ends; give it 15 minutes before treating it as unclear
            $endedAt = ! empty($call['endedAt']) ? Carbon::parse($call['endedAt']) : null;
            if (! $endedAt || $endedAt->gt(now()->subMinutes(15))) {
                $row->save();
                return false;
            }
        }

        $parsed = $this->parseSummary($summary);
        $outcome = $callStatus === 'completed' ? ($parsed['status'] ?: 'unknown') : $callStatus;
        if (($call['hangupCause'] ?? null) === 'voicemail_detected' || $parsed['voicemail']) {
            $outcome = 'voicemail';
        }

        $row->fill([
            'outcome' => $outcome,
            'interview_day' => $parsed['interview_day'],
            'rescheduled_to' => $parsed['rescheduled_to'],
            'decline_reason' => $parsed['decline_reason'],
            'concern' => $parsed['concern'],
            'referral' => $parsed['referral'],
        ]);

        $log = $row->attempt_log ?? [];
        $log[] = [
            'attempt' => $row->attempts,
            'wira_call_id' => $row->wira_call_id,
            'call_status' => $callStatus,
            'outcome' => $outcome,
            'at' => now()->toDateTimeString(),
        ];
        $row->attempt_log = $log;

        $retryable = in_array($callStatus, ['no_answer', 'busy', 'failed'])
            || ($callStatus === 'completed' && in_array($outcome, ['voicemail', 'wrong_person', 'unknown']));
        $maxAttempts = max(1, (int) config('services.wira.interview_confirmation.max_attempts', 3));

        if ($retryable && $row->attempts < $maxAttempts) {
            $row->status = 'retry_scheduled';
            $row->scheduled_at = $this->retryTime();
        } else {
            $row->status = $retryable ? 'exhausted' : 'completed';
            $row->completed_at = now();
        }

        $row->save();

        return true;
    }

    /**
     * Fresh eligibility check right before dialling. Returns an exclusion reason, or null when the call may go out.
     */
    private function revalidate(WiraInterviewConfirmation $row): ?string
    {
        $screening = WiraCallHistory::find($row->screening_history_id);
        if (! $screening) {
            return 'invalid_call_id';
        }

        [$eligible, $reason] = $this->evaluate($screening);
        if ($eligible !== null) {
            $this->storeEvaluation($screening->id, $eligible, $reason);
        }
        if (! $eligible) {
            return $reason ?? 'unreliable_result';
        }

        if ($this->hasRespondedConfirmation($row->phone_last10, $row->position_id, $row->id)) {
            return 'already_responded';
        }

        // screening_call_id is fixed when the row is queued; never adopt a later call_id from the screening row,
        // an external sync may have written another call's id there

        return null;
    }

    private function hasOtherConfirmation(string $phone10, $positionId): bool
    {
        if (! $positionId) {
            return false;
        }

        return WiraInterviewConfirmation::where('phone_last10', $phone10)
            ->where('position_id', $positionId)
            ->whereNotIn('status', ['skipped', 'failed'])
            ->exists();
    }

    private function hasRespondedConfirmation(?string $phone10, $positionId, int $exceptId): bool
    {
        if (! $phone10 || ! $positionId) {
            return false;
        }

        return WiraInterviewConfirmation::where('phone_last10', $phone10)
            ->where('position_id', $positionId)
            ->where('id', '!=', $exceptId)
            ->whereIn('outcome', WiraInterviewConfirmation::RESPONDED_OUTCOMES)
            ->exists();
    }

    private function storeEvaluation(int $historyId, bool $eligible, ?string $reason): void
    {
        // Query builder update so updated_at of the screening row is not touched
        DB::table('wira_call_histories')->where('id', $historyId)->update([
            'second_call_eligible' => $eligible ? 1 : 0,
            'second_call_exclusion_reason' => $eligible ? null : $reason,
            'second_call_evaluated_at' => now(),
        ]);
    }

    /**
     * A few hours (delay_minutes) after the screening call ended, moved into the calling window:
     * after the window closes it goes to the next morning.
     */
    private function firstCallTime(WiraCallHistory $call): Carbon
    {
        $endedAt = $call->ended_at ? Carbon::parse($call->ended_at) : ($call->updated_at ?? now());
        $time = $endedAt->copy()->setTimezone(self::TZ)
            ->addMinutes(max(0, (int) config('services.wira.interview_confirmation.delay_minutes', 120)));

        // Backlog (e.g. first run): call at the next possible moment instead of a time in the past
        if ($time->isPast()) {
            $time = now(self::TZ);
        }

        return $this->toAppTimezone($this->fitIntoWindow($time));
    }

    /**
     * Calls only go out between window_start and window_end (IST); anything later moves to the next morning.
     */
    private function fitIntoWindow(Carbon $time): Carbon
    {
        [$start, $end] = $this->window();
        $time = $time->copy()->setTimezone(self::TZ);

        if ($time->format('H:i') >= $end) {
            return $time->addDay()->setTimeFromTimeString($start);
        }
        if ($time->format('H:i') < $start) {
            return $time->setTimeFromTimeString($start);
        }

        return $time;
    }

    private function window(): array
    {
        return [
            config('services.wira.interview_confirmation.window_start', '10:00'),
            config('services.wira.interview_confirmation.window_end', '19:00'),
        ];
    }

    /**
     * Stored datetimes are naive and written in the process timezone (routes/web.php switches it to IST),
     * so convert to that before saving instead of assuming UTC.
     */
    private function toAppTimezone(Carbon $time): Carbon
    {
        return $time->copy()->setTimezone(date_default_timezone_get());
    }

    private function retryTime(): Carbon
    {
        $time = now(self::TZ)->addMinutes(max(30, (int) config('services.wira.interview_confirmation.retry_after_minutes', 180)));

        return $this->toAppTimezone($this->fitIntoWindow($time));
    }

    private function nextWindowStart(): Carbon
    {
        $start = now(self::TZ)->setTimeFromTimeString($this->window()[0]);

        return $this->toAppTimezone($start->isPast() ? $start->addDay() : $start);
    }

    private function withinDispatchWindow(): bool
    {
        [$start, $end] = $this->window();
        $now = now(self::TZ)->format('H:i');

        return $now >= $start && $now < $end;
    }

    /**
     * Master kill switch for the second AI call: while paused nothing is queued or dialled.
     */
    public function isPaused(): bool
    {
        return (bool) config('services.wira.interview_confirmation.paused', true);
    }

    private function isOnrole(?string $category): bool
    {
        // Missing category falls back to the column default "onrole" (the stricter rule)
        $category = strtolower(trim($category ?? '')) ?: 'onrole';

        return in_array($category, ONROLE_CATEGORY());
    }

    private function normalizeLevel($value): ?string
    {
        $value = strtoupper(trim((string) $value));
        $map = ['MED' => 'MEDIUM', 'M' => 'MEDIUM', 'HI' => 'HIGH', 'H' => 'HIGH', 'LO' => 'LOW', 'L' => 'LOW', 'NOT INTERESTED' => 'NOT_INTERESTED'];

        return $value === '' ? null : ($map[$value] ?? $value);
    }

    private function isValidScreeningCallId($callId): bool
    {
        return (bool) preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', (string) $callId);
    }

    private function phoneLast10($phone): string
    {
        return substr(preg_replace('/[^0-9]/', '', (string) $phone), -10);
    }

    private function http()
    {
        return Http::acceptJson()
            ->timeout(30)
            ->withHeaders([
                'User-Agent' => 'WhiteForce-WiraAI/2.0',
                'x-api-key' => (string) config('services.wira.api_key'),
            ]);
    }

    private function url(string $path): string
    {
        return rtrim(config('services.wira.base_url'), '/') . $path;
    }
}
