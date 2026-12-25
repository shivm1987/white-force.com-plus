<?php

namespace App\jobsNew;

use App\Http\Controllers\NewJobPostingController;
use App\Http\Controllers\XmlController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class jazzhr_Job implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $job_id;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($job_id)
    {
        $this->job_id = $job_id;
    }

    /**
     * Execute the job.
     *
     * @return void
     */

    public function handle()
    {
        $controller = app(XmlController::class);
        $controller->sendToJazzHrJob($this->job_id);
    }

    // public function handle()
    // {
    //     // $controller = app(XmlController::class);
    //     // $controller->sendToJazzHrJob($this->job_id);
    //     //$response = (new NewJobPostingController())->sendToJazzHrJob($this->job_id);
    // }
}
