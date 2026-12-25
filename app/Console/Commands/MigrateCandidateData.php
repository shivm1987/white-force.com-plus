<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Models\Candidate;

class MigrateCandidateData extends Command
{
    protected $signature = 'migrate:candidate_data';
    protected $description = 'Migrate candidate data from sql to postgres';

    const API = 'https://astro-buddy.in/AI/save-candidates';

    public function __construct()
    {
        parent::__construct();
    }

    // public function handle()
    // {
    //     // $migratedCount = Candidate::where('is_migrated', 1)->count();

    //     $candidates = Candidate::where('is_migrated', 1)
    //         ->select(
    //             'id', 'name', 'email', 'mobile', 'experience',
    //             'current_company', 'current_title', 'city', 'state', 'country',
    //             'current_location', 'preferred_location', 'highest_qualification',
    //             'highest_qualification_type', 'total_experience', 'is_relocate',
    //             'salary_type', 'current_salary', 'expected_salary', 'marital_status',
    //             'industry', 'languages', 'notice_period', 'communication',
    //             'skills', 'gender', 'resume_parser_json'
    //         )
    //         ->take(5000)
    //         ->orderBy('id', 'desc')
    //         ->get();

    //     $candidateChunks = $candidates->chunk(500);

    //     foreach ($candidateChunks as $candidateChunk)
    //     {
    //         try
    //         {
    //             $payload = [
    //                 'data' => $candidateChunk->values()->toArray()
    //             ];

    //             $response = Http::timeout(180)->post(self::API, $payload);

    //             dump($response->body());

    //             if ($response->successful())
    //             {
    //                 $body       = $response->json();
    //                 $results    = collect($body['results'] ?? []);
    //                 $successIds = $results->where('database', true)->pluck('id')->toArray();

    //                 if (!empty($successIds))
    //                 {
    //                     Candidate::whereIn('id', $successIds)->update(['is_migrated' => 1]);
    //                 }

    //                 // Log::info(
    //                 //     'Candidates migrated: ' . count($successIds) . '/' . $candidateChunk->count() .
    //                 //     ' | Total in DB: ' . ($body['totalCount'] ?? '?')
    //                 // );
    //             }
    //             else
    //             {
    //                 // Log::error('Failed to migrate candidates: ' . $response->body());
    //             }
    //         }
    //         catch (Exception $e)
    //         {
    //             // Log::error('Error migrating candidates: ' . $e->getMessage());
    //         }
    //     }
    // }
}