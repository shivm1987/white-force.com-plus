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

class sercanto_Job implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $job_id;

    public function __construct($job_id)
    {
        $this->job_id = $job_id;
    }


    public function handle()
    {
        $controller = app(XmlController::class);
        $controller->sendToSercantoJob($this->job_id);
    }
}
