<?php

namespace App\Services;

use App\Models\Pipeline;
use App\Models\WiraInterviewReminder;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * WIRA AI reminder call (type "outbound-interview-reminder") a couple of hours before a pipeline interview.
 *
 * Interviews are read from pipelines.interview_date + interview_time_from, so every screen that sets or changes
 * an interview is covered. One reminder per pipeline + interview time; a rescheduled interview gets a new one.
 *
 * All datetimes in wira_interview_reminders are IST wall-clock strings ("Y-m-d H:i:s"), because the web process
 * runs in IST and the console in UTC.
 */
class WiraInterviewReminderService
{
    const CALL_TYPE = 'outbound-interview-reminder';
    const TZ = 'Asia/Kolkata';
    const FORMAT = 'Y-m-d H:i:s';

    // No reminder once the candidate has left the interview stage
    const CLOSED_STAGES = ['rejected', 'backout', 'selected', 'offered', 'joined'];

    const FINAL_CALL_STATUSES = ['completed', 'failed', 'no_answer', 'busy', 'canceled', 'cancelled'];

    const SKIP_REASONS = [
        'interview_rescheduled' => 'Interview rescheduled',
        'interview_removed' => 'Interview removed',
        'stage_closed' => 'Candidate moved out of interview stage',
        'no_phone' => 'Mobile number missing',
        'too_late' => 'Too close to interview time / outside calling hours',
        'pipeline_deleted' => 'Pipeline entry deleted',
    ];

    const STATUS_LABELS = [
        'confirmed' => 'Will attend',
        'rescheduled' => 'Wants reschedule',
        'declined' => 'Declined',
        'problem' => 'Has concern',
        'unknown' => 'No clear answer',
    ];

    /**
     * Create reminder rows for upcoming interviews and cancel rows whose interview time changed.
     */
    public function syncSchedules(): int
    {
        $created = 0;
        $today = now(self::TZ)->toDateString();
        $until = now(self::TZ)->addDays(max(1, (int) $this->config('lookahead_days', 2)))->toDateString();

        Pipeline::query()
            ->whereBetween('interview_date', [$today, $until])
            ->whereNotNull('interview_time_from')
            ->whereNotIn('stage', self::CLOSED_STAGES)
            ->with('candidate:id,mobile')
            ->chunkById(200, function ($pipelines) use (&$created) {
                foreach ($pipelines as $pipeline) {
                    $interviewAt = $this->interviewAt($pipeline);
                    if (! $interviewAt || $interviewAt->lte(now(self::TZ))) {
                        continue;
                    }
                    $key = $interviewAt->format(self::FORMAT);

                    WiraInterviewReminder::where('pipeline_id', $pipeline->id)
                        ->where('status', 'scheduled')
                        ->where('interview_at', '!=', $key)
                        ->update(['status' => 'canceled', 'skip_reason' => 'interview_rescheduled']);

                    $existing = WiraInterviewReminder::where('pipeline_id', $pipeline->id)->where('interview_at', $key)->first();
                    if ($existing) {
                        // Interview moved back to a time whose reminder was canceled
                        if ($existing->status === 'canceled' && $existing->skip_reason === 'interview_rescheduled') {
                            $existing->update([
                                'status' => 'scheduled',
                                'skip_reason' => null,
                                'scheduled_at' => $this->reminderTime($interviewAt)->format(self::FORMAT),
                            ]);
                        }
                        continue;
                    }

                    WiraInterviewReminder::create([
                        'pipeline_id' => $pipeline->id,
                        'candidate_id' => $pipeline->candidate_id,
                        'position_id' => $pipeline->position_id,
                        'user_id' => $pipeline->created_by,
                        'phone' => $this->formatPhone($pipeline->candidate->mobile ?? null),
                        'interview_at' => $key,
                        'scheduled_at' => $this->reminderTime($interviewAt)->format(self::FORMAT),
                        'status' => 'scheduled',
                    ]);
                    $created++;
                }
            });

        return $created;
    }

    /**
     * Dial every due reminder after checking the interview is still on.
     */
    public function dispatchDue(): int
    {
        $now = now(self::TZ);

        // Recover rows left in "dispatching" by a crashed run
        WiraInterviewReminder::where('status', 'dispatching')
            ->where('updated_at', '<', now()->subMinutes(10))
            ->update(['status' => 'scheduled']);

        // Interview too close (or over) and still not called: drop it
        WiraInterviewReminder::where('status', 'scheduled')
            ->where('interview_at', '<=', $now->copy()->addMinutes($this->minGap())->format(self::FORMAT))
            ->update(['status' => 'skipped', 'skip_reason' => 'too_late']);

        if (! $this->withinWindow($now)) {
            return 0;
        }

        $due = WiraInterviewReminder::where('status', 'scheduled')
            ->where('scheduled_at', '<=', $now->format(self::FORMAT))
            ->orderBy('scheduled_at')
            ->limit(max(1, (int) $this->config('dispatch_batch', 50)))
            ->get();

        $dispatched = 0;
        foreach ($due as $row) {
            $claimed = WiraInterviewReminder::whereKey($row->id)
                ->where('status', 'scheduled')
                ->update(['status' => 'dispatching', 'updated_at' => now()]);
            if (! $claimed) {
                continue;
            }

            $pipeline = Pipeline::with('candidate', 'position.findClientGet')->find($row->pipeline_id);
            $reason = $this->revalidate($row, $pipeline);
            if ($reason) {
                $row->update(['status' => $reason === 'interview_rescheduled' ? 'canceled' : 'skipped', 'skip_reason' => $reason]);
                continue;
            }

            $result = $this->dispatchCall($row, $pipeline);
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
     * Pull results of dialled reminders from the WIRA candidates-with-calls API.
     */
    public function pollQueued(): int
    {
        $rows = WiraInterviewReminder::where('status', 'queued')
            ->whereNotNull('wira_call_id')
            ->where(function ($q) {
                $q->whereNull('last_polled_at')
                    ->orWhere('last_polled_at', '<', now(self::TZ)->subMinutes(2)->format(self::FORMAT));
            })
            ->orderBy('dispatched_at')
            ->limit(200)
            ->get();

        if ($rows->isEmpty()) {
            return 0;
        }

        $calls = $this->fetchCalls(Carbon::parse($rows->min('dispatched_at'), self::TZ)->subDay());
        if ($calls === null) {
            return 0;
        }

        $finished = 0;
        foreach ($rows as $row) {
            $call = $calls[$row->wira_call_id] ?? null;
            if (! $call) {
                // Calls outside the WIRA window wait up to a day there; give up after two
                $expired = Carbon::parse($row->dispatched_at, self::TZ)->lt(now(self::TZ)->subHours(48));
                $row->update([
                    'last_polled_at' => now(self::TZ)->format(self::FORMAT),
                    'status' => $expired ? 'failed' : 'queued',
                    'last_error' => $expired ? 'Call not found on WIRA after 48 hours' : $row->last_error,
                ]);
                continue;
            }

            if ($this->applyResult($row, $call)) {
                $finished++;
            }
        }

        return $finished;
    }

    /**
     * Reminder history of one pipeline entry, newest first.
     */
    public function historyFor(int $pipelineId)
    {
        return WiraInterviewReminder::where('pipeline_id', $pipelineId)->orderByDesc('id')->get();
    }

    /*
     * ------------------------------------------------------------------
     * Outcome: one answer to "what happened with this reminder", used by the pipeline badge, the history popup,
     * the report and the export. Row "status" alone is not enough: "completed" only means WIRA sent a final
     * result, which is also the case for busy / unanswered / failed calls.
     * ------------------------------------------------------------------
     */

    // [label, bootstrap colour, explanation]
    const OUTCOMES = [
        'confirmed' => ['Will attend', 'success', 'Call connected; candidate said they will come for the interview.'],
        'rescheduled' => ['Wants reschedule', 'warning', 'Call connected; candidate asked for another date / time.'],
        'declined' => ['Not interested', 'danger', 'Call connected; candidate said they will not come.'],
        'problem' => ['Has concern', 'warning', 'Call connected; candidate raised a concern (location, timing, salary etc.).'],
        'unclear' => ['Connected, no clear answer', 'secondary', 'Call connected but the candidate did not clearly say yes / no / reschedule (hung up, did not speak, or answer unclear). Listen to the recording.'],
        'voicemail' => ['Voicemail / IVR', 'secondary', 'Call was picked by voicemail or a call assistant, not the candidate.'],
        'no_answer' => ['No answer', 'secondary', 'Phone rang but the candidate did not pick up.'],
        'busy' => ['Busy', 'secondary', 'Candidate was busy / rejected the call.'],
        'call_failed' => ['Call failed', 'danger', 'Call could not connect (switched off, unreachable, invalid number or network issue).'],
        'in_progress' => ['Call placed, result awaited', 'primary', 'Call was placed; WIRA result not received yet.'],
        'pending' => ['Call scheduled', 'info', 'Reminder call will be placed at the planned time.'],
        'skipped' => ['Not called', 'secondary', 'Reminder was not placed (see reason).'],
        'dial_failed' => ['Call not placed (error)', 'danger', 'WIRA rejected the call request (see error).'],
        'canceled' => ['Old reminder (interview moved)', 'light', 'Interview time was changed, a new reminder was created for the new time.'],
    ];

    // Report groups => outcomes. "canceled" rows belong to an interview time that no longer exists: never counted.
    const OUTCOME_GROUPS = [
        'all' => ['confirmed', 'rescheduled', 'declined', 'problem', 'unclear', 'voicemail', 'no_answer', 'busy', 'call_failed', 'in_progress', 'pending', 'skipped', 'dial_failed'],
        'dialed' => ['confirmed', 'rescheduled', 'declined', 'problem', 'unclear', 'voicemail', 'no_answer', 'busy', 'call_failed', 'in_progress'],
        'connected' => ['confirmed', 'rescheduled', 'declined', 'problem', 'unclear'],
        'not_reached' => ['voicemail', 'no_answer', 'busy', 'call_failed'],
        'not_called' => ['pending', 'skipped', 'dial_failed'],
    ];

    /**
     * Works on a model or a plain row with status, wira_call_id, interview_status, call_status, hangup_cause
     * and either summary or is_voicemail.
     */
    public function outcome($r): string
    {
        $status = $r->status ?? null;
        if ($status === 'canceled') {
            return 'canceled';
        }
        if (in_array($status, ['scheduled', 'dispatching'])) {
            return 'pending';
        }
        if ($status === 'skipped') {
            return 'skipped';
        }
        if (empty($r->wira_call_id)) {
            return 'dial_failed';
        }
        // A captured answer means the candidate was on the line, whatever the telephony status says
        if (in_array($r->interview_status ?? null, ['confirmed', 'rescheduled', 'declined', 'problem'])) {
            return $r->interview_status;
        }
        if ($status === 'queued') {
            return 'in_progress';
        }

        $call = strtolower((string) ($r->call_status ?? ''));
        $hangup = strtolower((string) ($r->hangup_cause ?? ''));
        if ($call === 'busy' || str_contains($hangup, 'busy')) {
            return 'busy';
        }
        if (in_array($call, ['no_answer', 'no-answer', 'no_response', 'timeout']) || preg_match('/no[_ -]?(answer|response)|timeout/', $hangup)) {
            return 'no_answer';
        }
        $voicemail = isset($r->is_voicemail) ? (bool) $r->is_voicemail : str_contains((string) ($r->summary ?? ''), 'Voicemail / call assistant answered');
        if ($voicemail) {
            return 'voicemail';
        }
        if ($call === 'completed') {
            return 'unclear';
        }

        return 'call_failed';
    }

    /**
     * Pipeline card highlight for a candidate who told the reminder call they will attend / want another time.
     * Returns [css class, tooltip, tag text]; empty strings when there is nothing to highlight.
     */
    public function cardHighlight($pipeline): array
    {
        $reminder = $pipeline->relationLoaded('latestInterviewReminder') ? $pipeline->latestInterviewReminder : null;
        if (! $reminder || in_array($pipeline->stage, array_merge(self::CLOSED_STAGES, ['not_attend']))) {
            return ['', '', ''];
        }

        $outcome = $this->outcome($reminder);
        if ($outcome === 'confirmed') {
            return ['ai-card-attend', 'AI reminder call: candidate confirmed they will attend the interview', 'AI: Will attend'];
        }
        if ($outcome === 'rescheduled') {
            return [
                'ai-card-reschedule',
                'AI reminder call: candidate asked for another interview time' . ($reminder->rescheduled_time ? ' (' . $reminder->rescheduled_time . ')' : ''),
                'AI: Wants reschedule',
            ];
        }

        return ['', '', ''];
    }

    public function outcomeLabel(string $outcome): string
    {
        return self::OUTCOMES[$outcome][0] ?? ucfirst(str_replace('_', ' ', $outcome));
    }

    public function outcomeColor(string $outcome): string
    {
        return self::OUTCOMES[$outcome][1] ?? 'secondary';
    }

    public function outcomeHint(string $outcome): string
    {
        return self::OUTCOMES[$outcome][2] ?? '';
    }

    /**
     * Why a connected call has no clear answer, from the transcript.
     */
    public function unclearReason(WiraInterviewReminder $r): string
    {
        $userLines = collect(is_array($r->transcript) ? $r->transcript : [])->filter(function ($line) {
            $role = strtolower((string) (is_array($line) ? ($line['role'] ?? $line['speaker'] ?? '') : ''));
            $text = trim((string) (is_array($line) ? ($line['content'] ?? $line['text'] ?? '') : ''));
            return in_array($role, ['user', 'candidate', 'human']) && $text !== '';
        });

        if ($userLines->isEmpty()) {
            return 'Candidate did not speak';
        }
        if ($r->duration !== null && (int) $r->duration < 20) {
            return 'Call cut early (' . (int) $r->duration . ' sec)';
        }

        return 'Talked, but no clear yes / no';
    }

    /**
     * Reminder ids whose candidate had a pipeline stage change after the interview time ([id => true]).
     * Rows need id, candidate_id, position_id, interview_at. Stage changes are logged by StatusObserver in
     * pipelines_history (type "stage updated"); read with one grouped query, never a sub-query per row.
     */
    public function stageChangedIds(\Illuminate\Support\Collection $rows): array
    {
        if ($rows->isEmpty()) {
            return [];
        }

        $latest = [];
        foreach ($rows->pluck('candidate_id')->filter()->unique()->chunk(1000) as $candidateIds) {
            \App\Models\History::toBase()
                ->where('type', 'stage updated')
                ->whereIn('candidate_id', $candidateIds->all())
                ->where('created_at', '>=', $rows->min('interview_at'))
                ->groupBy('candidate_id', 'position_id')
                ->selectRaw('candidate_id, position_id, MAX(created_at) as last_change')
                ->get()
                ->each(function ($h) use (&$latest) {
                    $latest[$h->candidate_id . '_' . $h->position_id] = (string) $h->last_change;
                });
        }

        $changed = [];
        foreach ($rows as $r) {
            $last = $latest[$r->candidate_id . '_' . $r->position_id] ?? null;
            if ($last && $last >= $r->interview_at) {
                $changed[$r->id] = true;
            }
        }

        return $changed;
    }

    /**
     * Candidate's last spoken line, to judge an unclear call without opening the recording.
     */
    public function lastCandidateLine(WiraInterviewReminder $r): ?string
    {
        foreach (array_reverse(is_array($r->transcript) ? $r->transcript : []) as $line) {
            $role = strtolower((string) (is_array($line) ? ($line['role'] ?? $line['speaker'] ?? '') : ''));
            $text = trim((string) (is_array($line) ? ($line['content'] ?? $line['text'] ?? '') : ''));
            if (in_array($role, ['user', 'candidate', 'human']) && $text !== '') {
                return $text;
            }
        }

        return null;
    }

    public function statusLabel(?string $status): string
    {
        return self::STATUS_LABELS[$status] ?? ($status ? ucfirst(str_replace('_', ' ', $status)) : '-');
    }

    public function skipLabel(?string $code): string
    {
        return self::SKIP_REASONS[$code] ?? ($code ? ucfirst(str_replace('_', ' ', $code)) : '-');
    }

    /**
     * Interview start from pipelines.interview_date + interview_time_from ("10.30 AM", "10:30 AM" or "14:30"), IST.
     */
    public function interviewAt($pipeline): ?Carbon
    {
        if (empty($pipeline->interview_date) || empty($pipeline->interview_time_from)) {
            return null;
        }
        if (! preg_match('/(\d{1,2})\s*[.:]\s*(\d{2})\s*([AaPp][Mm])?/', $pipeline->interview_time_from, $m)) {
            return null;
        }

        $hour = (int) $m[1];
        $meridiem = strtoupper($m[3] ?? '');
        if ($meridiem === 'PM' && $hour < 12) {
            $hour += 12;
        } elseif ($meridiem === 'AM' && $hour === 12) {
            $hour = 0;
        }
        if ($hour > 23 || (int) $m[2] > 59) {
            return null;
        }

        try {
            return Carbon::parse(substr((string) $pipeline->interview_date, 0, 10), self::TZ)->setTime($hour, (int) $m[2]);
        } catch (\Exception $e) {
            return null;
        }
    }

    /* ------------------------------------------------------------------ */

    /**
     * lead_minutes before the interview. Too early in the morning: at window start the same day if that is still
     * early enough, otherwise the previous evening.
     */
    private function reminderTime(Carbon $interviewAt): Carbon
    {
        [$start, $end] = $this->window();
        $time = $interviewAt->copy()->subMinutes(max(15, (int) $this->config('lead_minutes', 120)));

        if ($time->format('H:i') < $start || ! $time->isSameDay($interviewAt)) {
            $sameDayStart = $interviewAt->copy()->setTimeFromTimeString($start);
            if ($sameDayStart->diffInMinutes($interviewAt, false) >= max(60, $this->minGap())) {
                $time = $sameDayStart;
            } else {
                $time = $interviewAt->copy()->subDay()->setTimeFromTimeString($this->config('previous_day_time', '19:00'));
            }
        } elseif ($time->format('H:i') >= $end) {
            $time = $time->setTimeFromTimeString($end)->subMinutes(30);
        }

        // Interview set at short notice: call at the next run
        return $time->isPast() ? now(self::TZ) : $time;
    }

    private function revalidate(WiraInterviewReminder $row, ?Pipeline $pipeline): ?string
    {
        if (! $pipeline) {
            return 'pipeline_deleted';
        }
        if (in_array($pipeline->stage, self::CLOSED_STAGES)) {
            return 'stage_closed';
        }

        $interviewAt = $this->interviewAt($pipeline);
        if (! $interviewAt) {
            return 'interview_removed';
        }
        if ($interviewAt->format(self::FORMAT) !== Carbon::parse($row->interview_at, self::TZ)->format(self::FORMAT)) {
            return 'interview_rescheduled';
        }
        if (now(self::TZ)->diffInMinutes($interviewAt, false) < $this->minGap()) {
            return 'too_late';
        }

        $phone = $this->formatPhone($pipeline->candidate->mobile ?? null);
        if (! $phone) {
            return 'no_phone';
        }
        if ($phone !== $row->phone) {
            $row->phone = $phone;
        }

        return null;
    }

    private function dispatchCall(WiraInterviewReminder $row, Pipeline $pipeline): string
    {
        $position = $pipeline->position;
        $candidate = $pipeline->candidate;
        $interviewAt = Carbon::parse($row->interview_at, self::TZ);
        $language = $this->config('language', 'hi');

        $payload = array_filter([
            'type' => self::CALL_TYPE,
            'to' => $row->phone,
            'candidateName' => trim($candidate->name ?? '') ?: null,
            'companyName' => ($position ? ($position->findClientGet->name ?? $position->clientname) : null) ?: 'White Force',
            'jobTitle' => $position->position_name ?? null,
            'interviewDate' => $interviewAt->format('Y-m-d'),
            'interviewTime' => $interviewAt->format('g:i A'),
            'interviewVenue' => trim($pipeline->interview_venue ?? '') ?: null,
            'language' => $language,
            'jobId' => $pipeline->position_id ? (string) $pipeline->position_id : null,
            'email' => filter_var($candidate->email ?? null, FILTER_VALIDATE_EMAIL) ?: null,
        ], function ($value) {
            return $value !== null && $value !== '';
        });

        $attempts = $row->attempts + 1;

        try {
            $response = $this->http()->post($this->url('/make-plivo-call'), $payload);
        } catch (\Exception $e) {
            Log::error("WIRA reminder dispatch error (row {$row->id}): " . $e->getMessage());
            return $this->retryOrFail($row, $attempts, $e->getMessage());
        }

        $body = $response->json() ?? [];
        $message = (string) ($body['message'] ?? $response->body());
        $data = $body['data'] ?? [];
        if (isset($data[0]) && is_array($data[0])) {
            $data = $data[0]['data'] ?? $data[0];
        }

        if ($response->status() === 401) {
            Log::error('WIRA reminder dispatch unauthorized: check WIRA_AI_API_KEY.');
            $row->update(['status' => 'scheduled', 'last_error' => 'Unauthorized: check WIRA_AI_API_KEY']);
            return 'unauthorized';
        }

        if ($response->successful() && ! empty($body['success']) && ! empty($data['wiraCallId'])) {
            $row->update([
                'status' => 'queued',
                'phone' => $row->phone,
                'wira_call_id' => (string) $data['wiraCallId'],
                'from_phone' => $data['from'] ?? null,
                'language' => $language,
                'attempts' => $attempts,
                'dispatched_at' => now(self::TZ)->format(self::FORMAT),
                'last_polled_at' => null,
                'last_error' => null,
            ]);
            return 'queued';
        }

        if ($response->status() >= 500) {
            return $this->retryOrFail($row, $attempts, $message);
        }

        // Validation error etc.: never retry
        $row->update(['status' => 'failed', 'attempts' => $attempts, 'last_error' => mb_substr($message . ' ' . json_encode($data), 0, 2000)]);
        return 'failed';
    }

    private function retryOrFail(WiraInterviewReminder $row, int $attempts, string $error): string
    {
        $retryAt = now(self::TZ)->addMinutes(5);
        $interviewAt = Carbon::parse($row->interview_at, self::TZ);

        if ($attempts >= 3 || $retryAt->diffInMinutes($interviewAt, false) < $this->minGap()) {
            $row->update(['status' => 'failed', 'attempts' => $attempts, 'last_error' => $error]);
            return 'failed';
        }

        $row->update(['status' => 'scheduled', 'attempts' => $attempts, 'scheduled_at' => $retryAt->format(self::FORMAT), 'last_error' => $error]);
        return 'retry';
    }

    /**
     * Reminder calls created since $since, keyed by WIRA call id. null when the API could not be read.
     */
    private function fetchCalls(Carbon $since): ?array
    {
        $calls = [];
        $maxPages = max(1, (int) $this->config('poll_pages', 5));

        for ($page = 1; $page <= $maxPages; $page++) {
            try {
                $response = $this->http()->post($this->config('results_url', 'https://astro-buddy.in/AI/candidates-with-calls'), [
                    'pageNo' => $page,
                    'perPage' => 100,
                    'filters' => [
                        'type' => self::CALL_TYPE,
                        'callCreatedStart' => $since->copy()->utc()->toIso8601ZuluString(),
                    ],
                ]);
            } catch (\Exception $e) {
                Log::error('WIRA reminder poll error: ' . $e->getMessage());
                return $page === 1 ? null : $calls;
            }

            $body = $response->json() ?? [];
            if (! $response->successful() || empty($body['success'])) {
                Log::error('WIRA reminder poll failed: ' . $response->body());
                return $page === 1 ? null : $calls;
            }

            foreach ($body['data']['candidates'] ?? [] as $candidate) {
                foreach ($candidate['calls'] ?? [] as $call) {
                    foreach (['id', 'callId', 'wiraCallId'] as $key) {
                        if (! empty($call[$key])) {
                            $calls[(string) $call[$key]] = $call;
                        }
                    }
                }
            }

            $pages = (int) ($body['data']['pagination']['pages'] ?? 1);
            if ($page >= $pages) {
                break;
            }
        }

        return $calls;
    }

    private function applyResult(WiraInterviewReminder $row, array $call): bool
    {
        $callStatus = strtolower((string) ($call['status'] ?? ''));
        // WIRA writes the outcome into the summary ("Status: rescheduled. Rescheduled to: ..."), same format as
        // the interview confirmation call; dedicated fields are used when present
        $parsed = app(WiraInterviewConfirmationService::class)->parseSummary($call['summary'] ?? null);
        $interviewStatus = strtolower((string) ($call['interviewStatus'] ?? $parsed['status'] ?? '')) ?: null;
        $final = in_array($callStatus, self::FINAL_CALL_STATUSES);

        $row->fill([
            'call_status' => $callStatus ?: null,
            'interview_status' => $interviewStatus ?? ($callStatus === 'completed' ? 'unknown' : null),
            'rescheduled_time' => $call['rescheduledTime'] ?? $parsed['rescheduled_to'],
            'problem_reason' => $call['problemReason'] ?? $parsed['decline_reason'] ?? $parsed['concern'],
            'referral' => $call['referral'] ?? $parsed['referral'],
            'duration' => isset($call['duration']) && is_numeric($call['duration']) ? (int) $call['duration'] : $row->duration,
            'hangup_by' => $call['hangupBy'] ?? null,
            'hangup_cause' => $call['hangupCause'] ?? null,
            'recording_url' => $call['recordingUrl'] ?? $row->recording_url,
            'transcript' => is_array($call['transcript'] ?? null) ? $call['transcript'] : $row->transcript,
            'summary' => $call['summary'] ?? $row->summary,
            'last_polled_at' => now(self::TZ)->format(self::FORMAT),
            'last_error' => null,
        ]);

        // The outcome is written shortly after the call ends: keep polling up to 15 minutes for it
        $waitingForOutcome = $callStatus === 'completed' && ! $interviewStatus
            && (! empty($call['endedAt']) && Carbon::parse($call['endedAt'])->gt(now()->subMinutes(15)));

        if ($final && ! $waitingForOutcome) {
            $row->status = 'completed';
            $row->completed_at = now(self::TZ)->format(self::FORMAT);
        }

        $row->save();

        return $row->status === 'completed';
    }

    private function formatPhone($mobile): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $mobile);
        if (strlen($digits) === 12 && substr($digits, 0, 2) === '91') {
            $digits = substr($digits, 2);
        }
        $digits = ltrim($digits, '0');

        return strlen($digits) === 10 ? '+91' . $digits : null;
    }

    private function withinWindow(Carbon $now): bool
    {
        [$start, $end] = $this->window();
        $time = $now->format('H:i');

        return $time >= $start && $time < $end;
    }

    private function window(): array
    {
        return [$this->config('window_start', '10:00'), $this->config('window_end', '20:00')];
    }

    private function minGap(): int
    {
        return max(10, (int) $this->config('min_gap_minutes', 30));
    }

    private function config(string $key, $default = null)
    {
        return config('services.wira.interview_reminder.' . $key, $default);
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
