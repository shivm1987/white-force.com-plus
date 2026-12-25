<?php

namespace App\Jobs;

use App\Http\Controllers\CommonController;
use App\Models\CanadaJob;
use App\Models\JobPostedTo;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class Canada_jobs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $job_id;

    public function __construct($job_id)
    {
        $this->job_id = $job_id;
    }

    public function handle()
    {
        $response = (new CanadaJobController())->canadaJobsFeed($this->job_id);
    }
}
