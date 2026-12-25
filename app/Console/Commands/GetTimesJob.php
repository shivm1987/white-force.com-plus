<?php

namespace App\Console\Commands;

use App\Http\Controllers\TimesjobController;
use Illuminate\Console\Command;

class GetTimesJob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:gettimesjobresponse';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $shine_job = (new TimesjobController())->timesjobCandidateResponse();
            // \Log::info('Times job data retrieved successfully');
        } catch (\Exception $e) {
            \Log::error('Error while retrieving Times job data: ' . $e->getMessage());
            return 0;
        }
        return 1;
    }
}
