<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Jobs\SendSixMonthOldCandidateEmail;
use Carbon\Carbon;
use App\Services\EmailValidator;
use App\Services\EmailVerifier;

class QueueSixMonthOldCandidateEmails extends Command
{
    // protected $signature = 'candidates:queue-six-month-emails';
    protected $signature = 'candidates:queue-six-month-emails {--limit=0 : Max emails to queue (0 = no limit)}';
    protected $description = 'Queue six month old rejected candidate emails';

    public function handle()
    {
        $sixMonthsAgo = Carbon::now()->subMonths(6);
        $totalQueued = 0;
        $limit = (int) $this->option('limit');
        // DB::Table('candidates')->where('id', 1341779)
            DB::table('candidates')
                ->whereNotNull('candidates.email')
                ->where('candidates.email', '!=', '')
                ->whereExists(function ($query) use ($sixMonthsAgo) {
                    $query->select(DB::raw(1))
                        ->from('pipelines')
                        ->whereColumn('pipelines.candidate_id', 'candidates.id')
                        ->where('pipelines.stage', 'rejected')
                        ->where('pipelines.created_at', '<=', $sixMonthsAgo);
                })
              //Already sent or currently queued candidates skip
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))->from('bulk_send_report')
                    ->whereColumn('bulk_send_report.source_reference_id', 'candidates.id')
                    ->where('bulk_send_report.source', 'six_month_rejected_candidates')
                    ->where('bulk_send_report.template_name', 'candidate-new-opportunity')
                    ->whereIn('bulk_send_report.status', ['sent', 'queued', 'processing', 'invalid']);
            })

            ->select('candidates.id', 'candidates.name', 'candidates.email')
            ->orderBy('candidates.id')
            ->chunkById($limit > 0 ? min(500, $limit) : 500, function ($candidates) use (&$totalQueued, $limit) {
                if ($limit > 0 && $totalQueued >= $limit) {
                    return false;
                }

                $pre = EmailVerifier::check($candidates->pluck('email')->all());
                $res = EmailValidator::check(array_keys($pre['valid']));
                $validEmails   = $res['valid'];
                \Log::info('SixMonth chunk', [
                    'candidates' => $candidates->count(),
                    'pre_valid'  => count($pre['valid']),
                    'pre_checked' => count($pre['checked']),
                    'res_valid'  => count($res['valid']),
                    'res_checked' => count($res['checked']),
                ]);

                $checkedEmails = array_diff_key($pre['checked'], $pre['valid']) + $res['checked'];

                foreach ($candidates as $candidate) {

                    if ($limit > 0 && $totalQueued >= $limit) {
                        return false;
                    }

                    $emailKey = strtolower(trim((string) $candidate->email));
                    $isValid  = isset($validEmails[$emailKey]);

                    if (!$isValid && !isset($checkedEmails[$emailKey])) {
                        continue;
                    }
                    $reportId = DB::table('bulk_send_report')->insertGetId([
                        'source' => 'six_month_rejected_candidates',
                        'source_reference_id' => $candidate->id,
                        'source_user_id' => null,
                        'channel' => 'email',
                        'contact_person' => $candidate->name,
                        'company_name' => 'White Force',
                        'recipient' => $candidate->email,
                        'subject' => 'New Career Opportunities',
                        'template_name' => 'candidate-new-opportunity',
                        'status' => $isValid ? 'queued' : 'invalid',
                        'sender_name' => 'six month old',
                        'sender_id' => null,
                        'error' => $isValid ? null : 'Email validation failed (valid=false)',
                        'sent_at' => null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    if (!$isValid) {
                        continue;
                    }

                    SendSixMonthOldCandidateEmail::dispatch($candidate->id, $reportId);
                    $totalQueued++;
                }
            }, 'candidates.id', 'id');

        $this->info("Total Emails Queued: " . $totalQueued);
        return Command::SUCCESS;
    }
}
