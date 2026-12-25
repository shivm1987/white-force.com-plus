<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DeleteOldJobs extends Command
{
    /**
     * Command signature
     */
    protected $signature = 'jobs:cleanup';

    /**
     * Command description
     */
    protected $description = 'Delete old jobs in chunks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $totalDeleted = 0;

        while (true) {

            $ids = DB::table('jobs')
                ->where('queue', 'default')
                ->whereBetween('created_at', [
                    strtotime('2026-05-26 00:00:00'),
                    strtotime('2026-05-27 00:00:00')
                ])
                ->limit(100)
                ->pluck('id');

            if ($ids->isEmpty()) {
                break;
            }

            $deleted = DB::table('jobs')
                ->whereIn('id', $ids)
                ->delete();

            $totalDeleted += $deleted;

            $this->info("Deleted: {$deleted} rows");

            sleep(1);
        }

        $this->info("Total Deleted: {$totalDeleted}");
    }
}