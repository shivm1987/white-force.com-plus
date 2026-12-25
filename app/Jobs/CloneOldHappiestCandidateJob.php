<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\ResumeMatchingRequest;
use GuzzleHttp\Client;
use App\Http\Controllers\CloneOldDataController;

class CloneOldHappiestCandidateJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $timeout = 0;
    
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {}

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
       try{
            \Log::info('Happiest:Started');
            $api = new CloneOldDataController();
            $api->mergeOldHappiestData();
            \Log::info('Happiest:Completed');
            return 1;
        } catch(Exception $e){
            return 0;
        }
    }
}
