<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CallingSheetReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $dates;
    public $user_ids;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $dates,array $user_ids)
    {
        $this->dates = $dates;
        $this->user_ids = $user_ids;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $counts = [];
        foreach ($this->user_ids as $id) {
            $countsRow = [];
            foreach ($this->dates as $d) {
                $startOfDay = $d . ' 00:00:00';
                $endOfDay = $d . ' 23:59:59';
                $count = Sheet::where('created_by', $id)
                    ->where('created_at', '>=', $startOfDay)
                    ->where('created_at', '<=', $endOfDay)
                    ->where('software_category', Auth::user()->software_category)
                    ->count();
                $countsRow[] = $count;
            }
            $user = User::find($id);
            $userName = $user ? $user->name : 'Unknown User';
            $countsRow["user"] = $userName;
            $counts[] = $countsRow;
        }
        return $counts;
    }
}
