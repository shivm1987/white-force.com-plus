<?php

namespace App\jobsNew;

use App\Http\Controllers\CommonController;
use App\Http\Controllers\XmlController;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class joobleJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $job_id;
    public $currency;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($job_id, $currency)
    {
        $this->job_id = $job_id;
        $this->currency = $currency;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $controller = app(XmlController::class);
        $controller->sendToJooble($this->job_id);
    }
}
