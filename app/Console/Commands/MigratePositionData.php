<?php

namespace App\Console\Commands;


use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use App\Models\TempBulkParsedResume;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use App\Models\Position;

class MigratePositionData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * 
     * @var string
     */
    protected $signature = 'migrate:position_data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate position data from sql to postgres';

    const API = 'https://astro-buddy.in/AI/save-jobs';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $positions = Position::where('is_migrated', 0)
            ->where([
                'is_active' => 1,
                'is_close' => 0,
                'is_hold' => 0
            ])
            ->select('id', 'clientname', 'position_name', 'locations', 'job_description', 'skill_set', 'min_year_exp', 'max_year_exp', 'edu_qualification', 'specification', 'salary_type', 'salary_type', 'min_salary', 'max_salary', 'job_type', 'industry', 'gender', 'jd_json')
            ->take(1000)
            ->orderBy('id', 'desc')
            ->get();

        $positionchunks = $positions->chunk(20);
        foreach($positionchunks as $key => $positionchunk) {
            try {
                $payload = [
                    'data' => $positionchunk->values()->toArray()
                ];
                $response = Http::timeout(180)->post(self::API, $payload);
                //dd($response);
                if ($response->successful())
                {
                    $body       = $response->json();
                    $results    = collect($body['results'] ?? []);
                    $successIds = $results->where('database', true)->pluck('id')->toArray();

                    if (!empty($successIds))
                    {
                        Position::whereIn('id', $successIds)->update(['is_migrated' => 1]);
                    }

                    // Log::info(
                    //     'Candidates migrated: ' . count($successIds) . '/' . $candidateChunk->count() .
                    //     ' | Total in DB: ' . ($body['totalCount'] ?? '?')
                    // );
                }
                else
                {
                    // Log::error('Failed to migrate candidates: ' . $response->body());
                }
                //sleep(1);
            } catch (Exception $e) {
                dd($e->getMessage());
            }
        }
    }
}
   
   