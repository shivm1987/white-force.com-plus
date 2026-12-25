<?php

namespace App\jobsNew;

use App\Http\Controllers\CommonController;
use App\Http\Controllers\XmlController;
use App\Models\JobPostedTo;
use App\Models\Jora;
use App\Models\Position;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class joraJob implements ShouldQueue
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
        $controller->sendToJora($this->job_id);
    }
}
