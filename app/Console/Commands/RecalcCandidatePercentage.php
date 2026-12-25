<?php

namespace App\Console\Commands;

use App\Services\ProfileCompletion;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class RecalcCandidatePercentage extends Command
{
    protected $signature = 'candidates:recalc-percentage
                            {--all : Saare candidates ka edited % dobara nikalo (parser % sirf NULL wale me bharega)}';
    protected $description = 'parser_data_percentage / edited_data_percentage calculate karta hai';

    public function handle()
    {
        $all = (bool) $this->option('all');
        $done = 0;

        DB::table('candidates')
            ->when(!$all, fn ($q) => $q->whereNull('parser_data_percentage'))
            ->orderBy('id')
            ->chunkById(500, function ($rows) use (&$done) {
                foreach ($rows as $row) {
                    $pct = ProfileCompletion::calculate($row);
                    $upd = ['edited_data_percentage' => $pct];

                    if (is_null($row->parser_data_percentage)) {
                        $upd['parser_data_percentage'] = $pct;   // purana parser % overwrite nahi hota
                    }

                    DB::table('candidates')->where('id', $row->id)->update($upd);
                    $done++;
                }
                $this->info("Processed: {$done}");
            });

        $this->info("Done. Total {$done} candidates updated.");
        return 0;
    }
}