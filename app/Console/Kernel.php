<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Jobs\SendPositionWiseWhatsappJob;
use App\Console\Commands\ExpireJobs;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\CloneOldHappiestCandidate::class,
        Commands\CloneOldOnroleCandidate::class,
        Commands\CloneOldOffroleCandidate::class,
        Commands\GetShineJob::class,
        Commands\GetMuseJobs::class,
        Commands\GetJobjobjobJob::class,
        Commands\GetIndianInternshipJob::class,
        Commands\GetJobsoidJob::class,
        Commands\GetTimesJob::class,
        Commands\BulkResumeParsing::class,
        Commands\MigrateCandidateData::class,
        Commands\MigratePositionData::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        try {
            $schedule->call('\App\Http\Controllers\PipelineController@deleteBatchHeader')->dailyAt('7:00');
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('command:getshinejob')->everyTenMinutes();
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('command:getmusejob')->everyTenMinutes();
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('command:getjobjobjob')->everyTenMinutes();
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('command:getindianinternship')->everyTenMinutes();
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('command:getjobsoidjob')->everyTenMinutes();
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('command:gettimesjobresponse')->everyTenMinutes();
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('bulkresume:parsing')->dailyAt('2:00');
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('jobs:fetch-jobicy')->dailyAt('2:00');
        } catch (\Exception $e) {
        }
        //   ✅ PRODUCTION (comment test & enable this)
        $schedule->job(new SendPositionWiseWhatsappJob())
            ->timezone('Asia/Kolkata')
            ->dailyAt('19:30');

        try {
            $schedule->command('migrate:candidate_data')->hourly();
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('migrate:position_data')->hourly();
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('emails:send-auto-related-candidates')
                ->timezone('Asia/Kolkata')
                ->dailyAt('21:05');
        } catch (\Exception $e) {
        }
        try {
            // IST: interviews start from 08:00, so their reminder goes from 06:00
            $schedule->command('interview:reminder')->everyTenMinutes()->timezone('Asia/Kolkata')->between('06:00', '22:00');
        } catch (\Exception $e) {
        }
        try {
            $schedule->command('pipeline:send-not-attend-whatsapp')->everyTenMinutes()->between('09:00', '21:00');
        } catch (\Exception $e) {
        }

        try {
            $schedule->command('candidates:queue-six-month-emails')->dailyAt('22:00')->timezone('Asia/Kolkata')->withoutOverlapping();
        } catch (\Exception $e) {
        }
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
