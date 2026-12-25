<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WiraCallHistory;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncWiraAiCallsCommand extends Command
{
    protected $signature = 'wira:sync-calls {--pages=20} {--days=7}';
    protected $description = 'Sync latest real-time AI calling data from Astrobuddy into White Force Plus';

    public function handle()
    {
        $maxPages = (int) $this->option('pages');
        $days = (int) $this->option('days');
        $apiKey = env('API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');
        $totalSynced = 0;

        $startDateUtc = now()->subDays($days)->startOfDay()->toIso8601ZuluString();

        for ($p = 1; $p <= $maxPages; $p++) {
            try {
                $response = Http::withoutVerifying()->withHeaders([
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'WhiteForce-WiraAI/2.0',
                    'x-api-key' => $apiKey,
                ])->timeout(60)->post('https://astro-buddy.in/AI/candidates-with-calls', [
                    'pageNo' => $p,
                    'perPage' => 100,
                    'filters' => [
                        'callCreatedStart' => $startDateUtc
                    ]
                ]);

                if (! $response->successful()) {
                    break;
                }

                $data = $response->json();
                $candidates = $data['data']['candidates'] ?? [];
                if (empty($candidates)) {
                    break;
                }

                foreach ($candidates as $cand) {
                    $candData = $cand['candidateData'] ?? [];
                    $rawPhone = preg_replace('/[^0-9]/', '', $cand['phone'] ?? '');
                    $last10 = strlen($rawPhone) >= 10 ? substr($rawPhone, -10) : $rawPhone;
                    $calls = $cand['calls'] ?? [];

                    foreach ($calls as $call) {
                        $callId = $call['callId'] ?? null;
                        $callNumericId = $call['id'] ?? null;
                        if (! $callId && ! $callNumericId) continue;
                        // Only screening calls belong here: 2nd calls live in wira_interview_confirmations,
                        // payroll / reminder calls of the same WIRA account are not recruitment screening calls
                        if (! empty($call['type']) && $call['type'] !== \App\Services\WiraInterviewConfirmationService::SCREENING_TYPE) continue;

                        $records = WiraCallHistory::where(function($q) use ($callId, $callNumericId) {
                            if ($callNumericId) {
                                $q->where('wira_call_id', (string)$callNumericId)
                                  ->orWhere('call_id', (string)$callNumericId);
                            }
                            if ($callId) {
                                $q->orWhere('call_id', (string)$callId);
                            }
                        })->get();

                        if ($records->isEmpty() && ! empty($last10)) {
                            $records = WiraCallHistory::where('phone_number', 'like', '%' . $last10)
                                ->where(function($q) {
                                    $q->where('status', 'initiated')
                                      ->orWhereRaw('call_id REGEXP "^[0-9]+$"')
                                      ->orWhere('call_id', 'like', 'wira_%');
                                })
                                ->get();
                        }

                        if ($records->isEmpty()) {
                            // Create new record so no call is ever lost
                            $recruiterId = $candData['recruiter_id'] ?? null;
                            $posId = $candData['position_id'] ?? ($call['childData']['jobId'] ?? null);
                            $sheetId = $candData['sheet_id'] ?? null;
                            $candId = $cand['candidateId'] ?? null;

                            $userCat = 'onrole';
                            if ($recruiterId) {
                                $u = User::find($recruiterId);
                                if ($u && !empty($u->software_category)) {
                                    $userCat = $u->software_category;
                                }
                            }

                            $newRec = new WiraCallHistory();
                            $newRec->user_id = $recruiterId;
                            $newRec->software_category = $userCat;
                            $newRec->candidate_id = $candId;
                            $newRec->position_id = $posId;
                            $newRec->calling_sheet_id = $sheetId;
                            $newRec->phone_number = $cand['phone'] ?? ($call['fromPhone'] ?? '');
                            $records = collect([$newRec]);
                        }

                        foreach ($records as $historyRecord) {
                            $child = $call['childData'] ?? [];
                            if ($callNumericId) $historyRecord->wira_call_id = (string) $callNumericId;
                            if ($callId) $historyRecord->call_id = (string) $callId;
                            $historyRecord->status = $call['status'] ?? $historyRecord->status;
                            $historyRecord->language = $call['language'] ?? $historyRecord->language ?? 'en';

                            // 1. Engagement Level (call interest: HIGH, MED, LOW)
                            if (isset($call['interest'])) {
                                $historyRecord->interest = $call['interest'];
                            }

                            // 2. Role Interest (jobInterest inside childData or call: HIGH, MEDIUM, LOW)
                            if (isset($child['jobInterest'])) {
                                $historyRecord->job_interest = $child['jobInterest'];
                            } elseif (isset($call['jobInterest'])) {
                                $historyRecord->job_interest = $call['jobInterest'];
                            }

                            // 3. AI Score & Reason
                            if (isset($child['score']) && is_numeric($child['score'])) {
                                $historyRecord->score = intval($child['score']);
                            } elseif (isset($call['score']) && is_numeric($call['score'])) {
                                $historyRecord->score = intval($call['score']);
                            }

                            if (isset($child['scoreReason'])) {
                                $historyRecord->score_reason = $child['scoreReason'];
                            } elseif (isset($call['scoreReason'])) {
                                $historyRecord->score_reason = $call['scoreReason'];
                            }

                            // 4. Screening Q&A and Questions
                            if (isset($child['screeningQA'])) {
                                $historyRecord->screening_qa = $child['screeningQA'];
                            } elseif (isset($call['screeningQA'])) {
                                $historyRecord->screening_qa = $call['screeningQA'];
                            }

                            if (isset($child['screeningQuestions'])) {
                                $historyRecord->screening_questions = $child['screeningQuestions'];
                            } elseif (isset($call['screeningQuestions'])) {
                                $historyRecord->screening_questions = $call['screeningQuestions'];
                            }

                            // 5. Job Title & Company Name
                            if (!empty($child['jobTitle'])) {
                                $historyRecord->job_title = $child['jobTitle'];
                            }
                            if (!empty($child['companyName'])) {
                                $historyRecord->company_name = $child['companyName'];
                            } elseif (!empty($call['webName'])) {
                                $historyRecord->company_name = $call['webName'];
                            }

                            // 6. Duration & Cost
                            if (isset($call['duration']) && is_numeric($call['duration'])) {
                                $historyRecord->duration = intval($call['duration']);
                            }

                            $sarvam = (isset($call['sarvamTotalCost']) && is_numeric($call['sarvamTotalCost']) && strtolower((string)$call['sarvamTotalCost']) !== 'nan') ? floatval($call['sarvamTotalCost']) : 0.0;
                            $plivo = (isset($call['plivoTotalCost']) && is_numeric($call['plivoTotalCost']) && strtolower((string)$call['plivoTotalCost']) !== 'nan') ? floatval($call['plivoTotalCost']) : 0.0;
                            $gemini = (isset($call['geminiTotalCost']) && is_numeric($call['geminiTotalCost']) && strtolower((string)$call['geminiTotalCost']) !== 'nan') ? floatval($call['geminiTotalCost']) : 0.0;
                            $geminiPost = (isset($call['geminiPostCost']) && is_numeric($call['geminiPostCost']) && strtolower((string)$call['geminiPostCost']) !== 'nan') ? floatval($call['geminiPostCost']) : 0.0;
                            $preCost = (isset($call['preCost']) && is_numeric($call['preCost']) && strtolower((string)$call['preCost']) !== 'nan') ? floatval($call['preCost']) : 0.0;
                            $geminiPre = (isset($call['geminiPreCost']) && is_numeric($call['geminiPreCost']) && strtolower((string)$call['geminiPreCost']) !== 'nan') ? floatval($call['geminiPreCost']) : 0.0;

                            $cSum = $sarvam + $plivo + $gemini + $geminiPost + $preCost + $geminiPre;
                            $rawT = $call['totalCost'] ?? null;
                            $vRaw = ($rawT !== null && is_numeric($rawT) && strtolower((string)$rawT) !== 'nan') ? floatval($rawT) : 0.0;
                            $historyRecord->total_cost = $cSum > 0 ? round($cSum, 6) : round($vRaw, 6);

                            // 7. Transcripts, Summary & Recording
                            $historyRecord->recording_url = $call['recordingUrl'] ?? $historyRecord->recording_url;
                            $historyRecord->summary = $child['summary'] ?? $call['summary'] ?? $historyRecord->summary;
                            $historyRecord->transcript = $call['transcript'] ?? $historyRecord->transcript;
                            $historyRecord->clean_transcript = $call['cleanTranscript'] ?? $historyRecord->clean_transcript;
                            $historyRecord->hangup_cause = $call['hangupCause'] ?? $historyRecord->hangup_cause;
                            $historyRecord->hangup_by = $call['hangupBy'] ?? $historyRecord->hangup_by;

                            if (!empty($call['startedAt'])) $historyRecord->started_at = date('Y-m-d H:i:s', strtotime($call['startedAt']));
                            if (!empty($call['endedAt'])) $historyRecord->ended_at = date('Y-m-d H:i:s', strtotime($call['endedAt']));

                            $historyRecord->save();
                            $totalSynced++;
                        }
                    }
                }
            } catch (\Exception $e) {
                Log::error("SyncWiraAiCallsCommand error on page {$p}: " . $e->getMessage());
                break;
            }
        }

        $this->info("Successfully synced {$totalSynced} AI calls from Astrobuddy.");
        return 0;
    }
}
