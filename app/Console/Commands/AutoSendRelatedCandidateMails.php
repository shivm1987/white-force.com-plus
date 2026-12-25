<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Position;
use App\Models\Candidate;
use App\Models\Pipeline;
use App\Models\EmailAppPassword;
use App\Models\RelatedCandidateToken;
use App\Models\User;
use App\Jobs\NewSendMailJob;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AutoSendRelatedCandidateMails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'emails:send-auto-related-candidates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically send related candidate mails overnight for active positions';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        Log::info('Start auto sending related candidate mails command.');

        $oneWeekAgo = Carbon::now('Asia/Kolkata')->subDays(7);

        // 1. Fetch active positions created in the last 1 week
        $positions = Position::where('is_active', '1')
            ->where('is_close', 0)
            ->where('is_hold', 0)
            ->where('created_at', '>=', $oneWeekAgo)
            ->get();

        if ($positions->isEmpty()) {
            Log::info('No active positions created in the last 1 week found.');
            $this->info('No active positions created in the last 1 week found.');
            return 0;
        }

        $this->info('Found ' . $positions->count() . ' active positions created in the last 1 week.');
        $delaySeconds = 0;
        $baseMailingTime = $this->getNextMailingWindowStart();

        foreach ($positions as $position) {
            $this->info("Processing position: {$position->position_name} (ID: {$position->id})");

            // 2. Fetch the recruiter (creator)
            $recruiter = User::find($position->created_by);
            if (!$recruiter) {
                Log::warning("Recruiter not found for position ID: {$position->id}");
                $this->warn("Recruiter not found for position ID: {$position->id}");
                continue;
            }

            // 3. Get recruiter EmailAppPassword
            $app_password = EmailAppPassword::where('user_id', $recruiter->id)->first();
            if (!$app_password) {
                Log::warning("Email app password not configured for recruiter: {$recruiter->name} (ID: {$recruiter->id}). Skipping position ID: {$position->id}");
                $this->warn("Email app password not configured for recruiter: {$recruiter->name}. Skipping.");
                continue;
            }

            // Check daily limit for the recruiter (max 50 emails per day)
            $todayStart = Carbon::today('Asia/Kolkata')->startOfDay();
            $todayEnd = Carbon::today('Asia/Kolkata')->endOfDay();
            $sentTodayCount = RelatedCandidateToken::where('mail_send_by_id', $recruiter->id)
                ->where('is_automated', 1)
                ->whereBetween('created_at', [$todayStart, $todayEnd])
                ->count();

            if ($sentTodayCount >= 50) {
                $this->info("Recruiter {$recruiter->name} has already reached the daily limit of 50 automated emails. Skipping this position.");
                Log::info("Recruiter {$recruiter->name} has already reached the daily limit of 50 automated emails. Skipping position ID: {$position->id}");
                continue;
            }

            $remainingLimit = 50 - $sentTodayCount;

            // 4. Fetch candidates already in pipeline or already sent a related candidate mail
            $already_in_pipeline = Pipeline::where('position_id', $position->id)->pluck('candidate_id')->toArray();
            $already_sent_mails = RelatedCandidateToken::where('position_id', $position->id)->pluck('candidate_id')->toArray();
            $excluded_candidate_ids = array_unique(array_merge($already_in_pipeline, $already_sent_mails));

            try {
                $response = Http::timeout(30)->post('https://astro-buddy.in/AI/search-candidates-enriched', [
                    "data" => [
                        "id" => $position->id,
                        "position_name" => $position->position_name,
                        "skill_set" => $position->skill_set,
                        "min_year_exp" => $position->min_year_exp,
                        "max_year_exp" => $position->max_year_exp,
                        "locations" => $position->locations,
                        "industry" => $position->industry,
                    ],
                    "threshold" => 75,
                    "limit" => 50,
                    "page" => 1
                ]);

                if ($response->failed()) {
                    Log::error("AI API failed for position ID: {$position->id}");
                    $this->error("AI API failed for position ID: {$position->id}");
                    continue;
                }

                $apiData = $response->json();
                $rawCandidates = collect($apiData['data'] ?? []);

                if ($rawCandidates->isEmpty()) {
                    $this->info("No candidates returned from AI API for position: {$position->position_name}");
                    continue;
                }

                $matchedCount = 0;

                // 6. Map and calculate scores for each candidate
                foreach ($rawCandidates as $item) {
                    // Stop once we find the remaining limit matching candidates for this recruiter
                    if ($matchedCount >= $remainingLimit) {
                        break;
                    }

                    $candidate = (object) $item['data'];
                    $candidate->similarity = $item['similarity'];

                    // Check if already in pipeline or already sent
                    if (in_array($candidate->id, $excluded_candidate_ids)) {
                        continue;
                    }

                    // Fix experience
                    $candidate->total_experience = is_numeric($candidate->total_experience)
                        ? (float) $candidate->total_experience
                        : 0;

                    $position_percentage = 0;
                    $skills_percentage = 0;
                    $location_percentage = 0;
                    $experience_percentage = 0;

                    // Position Match
                    if (!empty($candidate->current_title)) {
                        $positionWords = array_unique(changeStringToArray($position->position_name));
                        $candidateWords = array_unique(changeStringToArray($candidate->current_title));

                        $matched = count(array_intersect($candidateWords, $positionWords));

                        if (count($positionWords) > 0) {
                            $position_percentage = round(($matched / count($positionWords)) * 100);
                        }
                    }

                    // Skills Match
                    if (!empty($candidate->skills)) {
                        $positionSkills = array_unique(explode(",", strtolower($position->skill_set)));
                        $candidateSkills = array_unique(explode(",", strtolower($candidate->skills)));

                        $matched = count(array_intersect($candidateSkills, $positionSkills));

                        if (count($positionSkills) > 0) {
                            $skills_percentage = round(($matched / count($positionSkills)) * 100);
                        }
                    }

                    // Location Match
                    if ($candidate->current_location == $position->locations) {
                        $location_percentage += 50;
                    }
                    if ($candidate->preferred_location == $position->locations) {
                        $location_percentage += 50;
                    }

                    // Experience Match
                    if (
                        $candidate->total_experience >= $position->min_year_exp &&
                        $candidate->total_experience <= $position->max_year_exp
                    ) {
                        $experience_percentage = 100;
                    }

                    // Final Score (AI + Manual)
                    $manualScore = round(
                        ($position_percentage +
                            $skills_percentage +
                            $location_percentage +
                            $experience_percentage) / 4
                    );

                    $overall_percentage = round(($manualScore + $candidate->similarity) / 2);

                    // Only send if overall score is 30% or higher
                    if ($overall_percentage < 30) {
                        continue;
                    }

                    $candidate->overall_percentage = $overall_percentage;

                    // 7. Dispatch Mail with Staggered Delay
                    $mail_date = date('Y-m-d H:i:s');
                    $token = base64_encode($candidate->id . '_' . $position->id . '_' . $mail_date);
                    $from_date = strtotime(date('Y-m-d', strtotime($mail_date)));
                    $expire_date = date('Y-m-d', strtotime(' 15 days', $from_date));

                    $details = [
                        'name' => $candidate->name,
                        'email' => $candidate->email,
                        'position_name' => $position->position_name,
                        'exp_range' => $position->min_year_exp . ' To ' . $position->max_year_exp . ' Years',
                        'salary_range' => $position->min_salary . ' To ' . $position->max_salary,
                        'job_type' => $position->job_type,
                        'skillSet' => $position->skill_set,
                        'auth_email' => $recruiter->email,
                        'auth_name' => $recruiter->name,
                        'auth_number' => $recruiter->contact,
                        'job_description' => $position->job_description,
                        'link' => url('prescreening') . '?token=' . $token,
                        'percentage' => $candidate->overall_percentage,
                        'expire_date' => $expire_date
                    ];

                    // Render mail template html
                    $html = view('emails.related_candidate_mail', compact('details'))->render();

                    $mailData = [
                        'candidate_email' => $candidate->email,
                        'sender_email' => $app_password->email_address,
                        'app_password' => $app_password->app_password,
                        'account_type' => $app_password->account_type,
                        'subject' =>  "Congrats!! You have been shortlisted for " . $details['position_name'] . " position!",
                        'html' => $html,
                    ];

                    // Add delay (15-second intervals) from the base mailing window start
                    $dispatchTime = $baseMailingTime->copy()->addSeconds($delaySeconds);
                    NewSendMailJob::dispatch($mailData)->delay($dispatchTime);

                    // 8. Save token log
                    $related_candidate_token = RelatedCandidateToken::where([
                        'candidate_id' => $candidate->id,
                        'position_id' => $position->id,
                        'mail_send_by_id' => $recruiter->id
                    ])->first();

                    if (empty($related_candidate_token)) {
                        $related_candidate_token = new RelatedCandidateToken();
                    }

                    $related_candidate_token->token = $token;
                    $related_candidate_token->candidate_id = $candidate->id;
                    $related_candidate_token->position_id = $position->id;
                    $related_candidate_token->mail_send_by_id = $recruiter->id;
                    $related_candidate_token->expire_date = $expire_date;
                    $related_candidate_token->percentage = $candidate->overall_percentage;
                    $related_candidate_token->is_automated = 1;
                    $related_candidate_token->save();

                    $delaySeconds += 15;
                    $matchedCount++;
                }

                $this->info("Matched and queued {$matchedCount} candidates for position: {$position->position_name}");
                Log::info("Matched and queued {$matchedCount} candidates for position ID: {$position->id}");

            } catch (\Exception $e) {
                Log::error("Error processing position ID {$position->id}: " . $e->getMessage());
                $this->error("Error processing position ID {$position->id}: " . $e->getMessage());
            }

            // Free memory / clean up references
            unset($rawCandidates);
            unset($apiData);
            unset($already_in_pipeline);
            unset($already_sent_mails);
            unset($excluded_candidate_ids);
            gc_collect_cycles();
        }

        Log::info('Completed auto sending related candidate mails command.');
        $this->info('Auto sending related candidate mails command finished.');
        return 1;
    }

    /**
     * Calculate the base mailing dispatch start time.
     * If current time is outside the 9:00 PM to 9:00 AM window, set base to 9:00 PM tonight.
     * Otherwise, start immediately (now).
     *
     * @return \Carbon\Carbon
     */
    private function getNextMailingWindowStart()
    {
        $now = Carbon::now('Asia/Kolkata');
        $ninePM = Carbon::now('Asia/Kolkata')->setTime(21, 0, 0);
        $nineAM = Carbon::now('Asia/Kolkata')->setTime(9, 0, 0);

        // If it's between 9 PM and 11:59:59 PM, or between 12 AM and 9 AM
        if ($now->greaterThanOrEqualTo($ninePM) || $now->lessThanOrEqualTo($nineAM)) {
            return $now;
        }

        // Between 9 AM and 9 PM: Next window starts at 9 PM today
        return $ninePM;
    }
}
