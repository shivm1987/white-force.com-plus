<?php

namespace App\Services;

use App\Models\Candidate;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotAttendWhatsappService
{
    /**
     * Send WhatsApp to a single pipeline ID or list of pipeline IDs.
     *
     * @param int|array|\Illuminate\Support\Collection $pipelineInput
     * @param bool $force (if true, bypasses already-sent timestamp check, used by manual UI button)
     * @return array
     */
    public static function sendForPipelines($pipelineInput, bool $force = false): array
    {
        $ids = is_array($pipelineInput) 
            ? $pipelineInput 
            : ($pipelineInput instanceof \Illuminate\Support\Collection ? $pipelineInput->toArray() : [$pipelineInput]);

        if (empty($ids)) {
            return ['status' => false, 'sent' => 0, 'skipped' => 0, 'message' => 'No pipelines provided.'];
        }

        $query = Pipeline::whereIn('id', $ids)->where('stage', 'not_attend');

        if (!$force) {
            $query->whereNull('not_attend_whatsapp_sent_at');
        }

        $pipelines = $query->get();

        if ($pipelines->isEmpty()) {
            return ['status' => false, 'sent' => 0, 'skipped' => 0, 'message' => 'No eligible not_attend candidates found.'];
        }

        // Only send if interview_date is present
        $validPipelines = $pipelines->whereNotNull('interview_date');
        $skippedCount = $pipelines->count() - $validPipelines->count();

        if ($validPipelines->isEmpty()) {
            return [
                'status' => false,
                'sent' => 0,
                'skipped' => $skippedCount,
                'message' => 'Interview date not scheduled for selected candidate(s).'
            ];
        }

        // Batch load dependencies
        $uniqueCandIds = $validPipelines->pluck('candidate_id')->filter()->unique()->toArray();
        $uniquePosIds = $validPipelines->pluck('position_id')->filter()->unique()->toArray();
        $uniqueUserIds = $validPipelines->pluck('created_by')->filter()->unique()->toArray();

        $candidates = Candidate::whereIn('id', $uniqueCandIds)->get()->keyBy('id');
        $positions = Position::whereIn('id', $uniquePosIds)->pluck('position_name', 'id');
        $users = User::whereIn('id', $uniqueUserIds)->get()->keyBy('id');

        $sentCount = 0;

        foreach ($validPipelines as $pipe) {
            try {
                $candidate = $candidates[$pipe->candidate_id] ?? null;
                if (!$candidate || empty($candidate->mobile)) {
                    $skippedCount++;
                    continue;
                }

                $rawMobile = preg_replace('/\D/', '', $candidate->mobile);
                if (strlen($rawMobile) < 10) {
                    $skippedCount++;
                    continue;
                }

                $jobTitle = $positions[$pipe->position_id] ?? 'Industrial / Technical Role';
                
                // Determine recruiter info
                $recruiter = $users[$pipe->created_by] ?? ($candidate->created_by ? User::find($candidate->created_by) : null);
                if (!$recruiter && Auth::check()) {
                    $recruiter = Auth::user();
                }

                $contactPerson = $recruiter ? $recruiter->name : 'White Force HR';
                $contactPhone = $recruiter && !empty($recruiter->contact) 
                    ? preg_replace('/\D/', '', $recruiter->contact) 
                    : '08069640700';

                $interviewDate = Carbon::parse($pipe->interview_date)->format('d-m-Y');

                $payload = [
                    'candidate_name' => $candidate->name,
                    'candidate_mobile' => $candidate->mobile,
                    'job_title' => $jobTitle,
                    'date' => $interviewDate,
                    'contact_person' => $contactPerson,
                    'phone' => $contactPhone,
                    'user_id' => $recruiter ? $recruiter->id : (Auth::id() ?? 1),
                ];

                if (function_exists('sendWhatsappMessageNotAttend')) {
                    $res = sendWhatsappMessageNotAttend($payload, $pipe->candidate_id, $payload['user_id']);
                }

                // Mark pipeline as sent
                $pipe->not_attend_whatsapp_sent_at = Carbon::now();
                $pipe->save();

                $sentCount++;

                // Subtle pacing to prevent API burst
                usleep(150000); // 150ms
            } catch (\Throwable $e) {
                Log::error("NotAttendWhatsappService Error for pipeline {$pipe->id}: " . $e->getMessage());
                $skippedCount++;
            }
        }

        return [
            'status' => true,
            'sent' => $sentCount,
            'skipped' => $skippedCount,
            'message' => "WhatsApp sent to {$sentCount} candidate(s)."
        ];
    }

    /**
     * Process pending recent not_attend candidates automatically (used by cron / scheduler).
     *
     * @param int $limit Maximum candidates per run to maintain 0% server impact
     * @return array
     */
    public static function processPendingAutomated(int $limit = 25): array
    {
        // Only target candidates updated or created in the last 3 days to avoid touching old archive data
        $pendingPipelines = Pipeline::where('stage', 'not_attend')
            ->whereNull('not_attend_whatsapp_sent_at')
            ->whereNotNull('interview_date')
            ->where('updated_at', '>=', Carbon::now()->subDays(3))
            ->orderBy('id', 'DESC')
            ->limit($limit)
            ->pluck('id')
            ->toArray();

        if (empty($pendingPipelines)) {
            return ['status' => true, 'sent' => 0, 'message' => 'No pending not_attend candidates.'];
        }

        $result = self::sendForPipelines($pendingPipelines, false);
        Log::info("NotAttendAutoWhatsApp Cron: Sent {$result['sent']}, Skipped {$result['skipped']}.");

        return $result;
    }
}
