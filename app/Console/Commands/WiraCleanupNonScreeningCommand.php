<?php

namespace App\Console\Commands;

use App\Models\WiraCallHistory;
use App\Models\WiraInterviewConfirmation;
use App\Services\WiraInterviewConfirmationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

/**
 * Removes rows that an older sync copied into wira_call_histories although they are not screening calls:
 * 2nd AI calls (interview confirmation) and other call types of the same WIRA account (payroll, reminders).
 * Dry run unless --delete is given.
 */
class WiraCleanupNonScreeningCommand extends Command
{
    protected $signature = 'wira:cleanup-non-screening
                            {--days=30 : Check rows without a recruiter created in the last N days}
                            {--delete : Actually delete (default only lists what would be deleted)}';

    protected $description = 'Find (and with --delete remove) non-screening WIRA calls stored in wira_call_histories';

    public function handle()
    {
        $toDelete = [];

        // 1. Our own 2nd calls: their WIRA id is recorded in wira_interview_confirmations
        $confirmationIds = WiraInterviewConfirmation::whereNotNull('wira_call_id')->pluck('wira_call_id')->unique()->all();
        foreach (WiraCallHistory::whereIn('wira_call_id', $confirmationIds)->pluck('id') as $id) {
            $toDelete[$id] = WiraInterviewConfirmationService::CALL_TYPE;
        }
        $this->info(count($toDelete) . ' rows are 2nd AI calls (interview confirmation).');

        // 2. Rows without a recruiter: ask WIRA what type of call they are
        $unknown = WiraCallHistory::whereNull('user_id')
            ->where('created_at', '>=', now()->subDays((int) $this->option('days'))->startOfDay())
            ->whereNotNull('wira_call_id')
            ->whereNotIn('id', array_keys($toDelete))
            ->get(['id', 'wira_call_id', 'call_id']);

        $this->info("Checking {$unknown->count()} rows without a recruiter with WIRA...");
        $notFound = 0;
        foreach ($unknown as $row) {
            $type = $this->callType($row->wira_call_id);
            if ($type === null) {
                $notFound++;
                continue;
            }
            if ($type !== WiraInterviewConfirmationService::SCREENING_TYPE) {
                $toDelete[$row->id] = $type;
            }
        }
        if ($notFound) {
            $this->warn("{$notFound} rows could not be checked (WIRA did not return them); they are kept.");
        }

        if (! $toDelete) {
            $this->info('Nothing to clean up.');
            return 0;
        }

        $byType = array_count_values($toDelete);
        $this->table(['Call type', 'Rows'], collect($byType)->map(fn ($n, $t) => [$t, $n])->values()->all());

        // 2nd-call rows that were wrongly queued for these non-screening rows
        $linked = WiraInterviewConfirmation::whereIn('screening_history_id', array_keys($toDelete))->get(['id', 'status']);
        $this->info($linked->count() . ' entries in wira_interview_confirmations point to these rows (' .
            $linked->countBy('status')->map(fn ($n, $s) => "$s: $n")->implode(', ') . ').');

        if (! $this->option('delete')) {
            $this->warn('Dry run: nothing deleted. Run again with --delete to remove these rows.');
            return 0;
        }

        DB::transaction(function () use ($toDelete, $linked) {
            WiraInterviewConfirmation::whereIn('id', $linked->pluck('id'))->delete();
            foreach (array_chunk(array_keys($toDelete), 500) as $chunk) {
                WiraCallHistory::whereIn('id', $chunk)->delete();
            }
        });
        \Illuminate\Support\Facades\Cache::flush();

        $this->info('Deleted ' . count($toDelete) . ' rows from wira_call_histories and ' . $linked->count() . ' linked 2nd-call entries.');

        return 0;
    }

    private function callType(string $wiraCallId): ?string
    {
        try {
            $body = Http::acceptJson()->timeout(20)
                ->withHeaders(['x-api-key' => (string) config('services.wira.api_key')])
                ->get(rtrim(config('services.wira.base_url'), '/') . '/conversation-calls/' . urlencode($wiraCallId) . '/full')
                ->json();
        } catch (\Exception $e) {
            return null;
        }

        // WIRA answers HTTP 200 even when the call is not found: check the body
        return ! empty($body['success']) ? ($body['data']['conversationCall']['type'] ?? null) : null;
    }
}
