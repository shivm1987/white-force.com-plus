<?php

namespace App\Services;

use App\Models\Pipeline;
use App\Models\User;
use App\Models\WiraInterviewReminder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * GM follow-up of candidates who told the AI reminder call "I will attend the interview".
 *
 * Once the interview time (+ grace) has passed, the recruiter should have moved the pipeline stage
 * (selected / rejected / did not attend ...). Candidates still without a stage change are listed for the
 * General Manager, who writes a remark; the remark goes to pipeline_remarks so it shows in the pipeline chat.
 */
class InterviewReminderReviewService
{
    // Roles that get the popup automatically on login / page load
    const AUTO_POPUP_ROLES = ['general_manager'];

    // Roles that may open the review and write remarks
    const REVIEW_ROLES = ['general_manager', 'business_head', 'admin', 'superadmin'];

    const LOOKBACK_DAYS = 7;

    // Time after the interview start before a missing stage change counts as pending
    const GRACE_HOURS = 2;

    const SNOOZE_SESSION_KEY = 'irr_review_snooze_until';

    const SNOOZE_HOURS = 2;

    private $reminders;

    public function __construct(WiraInterviewReminderService $reminders)
    {
        $this->reminders = $reminders;
    }

    public function canReview(?User $user): bool
    {
        return $user && in_array($user->role, self::REVIEW_ROLES);
    }

    public function autoPopup(?User $user): bool
    {
        return $user && in_array($user->role, self::AUTO_POPUP_ROLES);
    }

    /**
     * Recruiters whose reminders the user may review.
     */
    public function scopeUserIds(User $user): ?array
    {
        if (WiraReportScope::isAdmin()) {
            return User::where('software_category', WiraReportScope::category())->pluck('id')->all();
        }

        return WiraReportScope::teamUserIds();
    }

    /**
     * Summary per recruiter and the candidates waiting for a GM remark.
     */
    public function data(User $user): array
    {
        $tz = WiraInterviewReminderService::TZ;
        $now = now($tz);
        $from = $now->copy()->subDays(self::LOOKBACK_DAYS)->startOfDay();
        $dueBefore = $now->copy()->subHours(self::GRACE_HOURS)->format('Y-m-d H:i:s');

        $rows = WiraInterviewReminder::query()
            ->whereIn('user_id', $this->scopeUserIds($user))
            ->whereBetween('interview_at', [$from->format('Y-m-d H:i:s'), $now->format('Y-m-d H:i:s')])
            ->where('interview_status', 'confirmed')
            ->where('status', '!=', 'canceled')
            ->with([
                'pipeline:id,stage,interview_date,interview_time_from,interview_venue',
                'candidate:id,name,mobile',
                'position:id,position_name,client_id,clientname',
                'position.findClientGet',
                'user:id,name,parent_id',
            ])
            ->orderBy('interview_at')
            ->get()
            ->filter(function ($r) {
                return $this->reminders->outcome($r) === 'confirmed';
            })
            // One row per pipeline: its latest "will attend" interview
            ->groupBy('pipeline_id')
            ->map(function ($items) {
                return $items->sortByDesc('interview_at')->first();
            })
            ->values();

        $changed = $this->reminders->stageChangedIds($rows);

        $teams = [];
        $pending = collect();
        foreach ($rows as $r) {
            $t = &$teams[$r->user_id];
            $t = $t ?? ['user' => $r->user, 'will_attend' => 0, 'interview_over' => 0, 'stage_updated' => 0, 'not_attend' => 0, 'pending' => 0, 'reviewed' => 0];
            $t['will_attend']++;

            if ($r->interview_at > $dueBefore || ! $r->pipeline) {
                unset($t);
                continue;
            }
            // Interview moved to a later time after the call: not due yet
            $current = $this->reminders->interviewAt($r->pipeline);
            if ($current && $current->format('Y-m-d H:i:s') > $r->interview_at) {
                unset($t);
                continue;
            }

            $t['interview_over']++;
            if (isset($changed[$r->id])) {
                $t['stage_updated']++;
                if ($r->pipeline->stage === 'not_attend') {
                    $t['not_attend']++;
                }
            } elseif ($r->reviewed_at) {
                $t['reviewed']++;
            } else {
                $t['pending']++;
                $pending->push($r);
            }
            unset($t);
        }

        uasort($teams, function ($a, $b) {
            return [$b['pending'], $b['will_attend']] <=> [$a['pending'], $a['will_attend']];
        });

        return [
            'teams' => $teams,
            'pending' => $pending,
            'from' => $from,
            'totals' => [
                'will_attend' => array_sum(array_column($teams, 'will_attend')),
                'interview_over' => array_sum(array_column($teams, 'interview_over')),
                'stage_updated' => array_sum(array_column($teams, 'stage_updated')),
                'not_attend' => array_sum(array_column($teams, 'not_attend')),
                'pending' => array_sum(array_column($teams, 'pending')),
                'reviewed' => array_sum(array_column($teams, 'reviewed')),
            ],
        ];
    }

    /**
     * Save the GM remark on the reminder and in the pipeline chat.
     */
    public function saveRemark(WiraInterviewReminder $reminder, User $user, string $remark): void
    {
        $interviewAt = \Carbon\Carbon::parse($reminder->interview_at)->format('d M Y, h:i A');
        $chat = "[GM Review - AI Interview Reminder] Candidate confirmed attending the interview on {$interviewAt}, "
            . "but the stage was not updated after the interview.\nRemark: " . $remark;

        DB::transaction(function () use ($reminder, $user, $remark, $chat) {
            DB::table('pipeline_remarks')->insert([
                'pipeline_id' => $reminder->pipeline_id,
                'chat' => $chat,
                'created_by' => $user->id,
            ]);

            $reminder->update([
                'reviewed_by' => $user->id,
                'reviewed_at' => now(WiraInterviewReminderService::TZ)->format('Y-m-d H:i:s'),
                'review_remark' => $remark,
            ]);
        });
    }

    public function isSnoozed(): bool
    {
        $until = session(self::SNOOZE_SESSION_KEY);

        return $until && now()->timestamp < (int) $until;
    }

    public function snooze(): void
    {
        session([self::SNOOZE_SESSION_KEY => now()->addHours(self::SNOOZE_HOURS)->timestamp]);
    }
}
