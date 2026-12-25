<?php

namespace App\jobsNew;

use App\Http\Controllers\CommonController;
use App\Http\Controllers\XmlController;
use App\Models\CanadaJob;
use App\Models\JobPostedTo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class Canada_job implements ShouldQueue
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
        $controller->sendToCanadaJob($this->job_id);
    }
}
