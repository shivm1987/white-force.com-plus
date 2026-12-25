<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\NewJobPostingController;
class FetchJobicyJobs extends Command
{
    protected $signature = 'jobs:fetch-jobicy';
    protected $description = 'Fetch jobs from Jobicy API and save them in third_party_jobs table';
    public function handle()
    {
        try {
            $this->info('Fetching Jobicy jobs...');
            $jobicy_job = (new NewJobPostingController())->getJobicyJobs();
        } catch (\Exception $e) {
            \Log::error('Error while retrieving Muse job data: ' . $e->getMessage());
            return 0;
        }
        return 1;


    }
}
