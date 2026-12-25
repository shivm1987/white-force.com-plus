<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class GenerateBatchHeaderJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $pipeline_id;

    public function __construct($pipeline_id)
    {
        $this->pipeline_id = $pipeline_id;
    }

    public function handle()
    {
        $pipeline = \App\Models\Pipeline::find($this->pipeline_id);

        if (!$pipeline)
            return;

        $candidate = \App\Models\Candidate::find($pipeline->candidate_id);
        $position = \App\Models\Position::find($pipeline->position_id);

        if (!$candidate || !$position)
            return;

        // ✅ helper
        $val = function ($value, $default = '-') {
            return (isset($value) && $value !== '' && $value !== null) ? $value : $default;
        };

        $resume_json = json_decode($candidate->resume_parser_json, true) ?? [];

        // 🔥 AGE
        $age = '-';
        if (!empty($candidate->date_of_birth)) {
            $age = Carbon::parse($candidate->date_of_birth)->age;
        }

        // 🔥 BASIC
        $location = $candidate->current_location
            ?? $candidate->city
            ?? ($resume_json['contact']['address'] ?? null)
            ?? $candidate->address;

        $gender = $candidate->gender ?? ($resume_json['gender'] ?? null);

        $languages = !empty($candidate->languages)
            ? array_map('trim', explode(',', $candidate->languages))
            : ($resume_json['languages'] ?? ["English"]);

        // 🔥 PAYLOAD
        $payload = [
            "static" => true,
            "allowCredentials" => true,
            "batchHeaderData" => [
                "name" => $val($candidate->name),
                "designation" => $val($position->position_name),
                "age" => $val($age),
                "location" => $val($location),
                "gender" => $val(ucfirst($gender)),
                "languages" => $languages,
                "currentCompany" => $val($candidate->current_company),
                "currentPosition" => $val($candidate->current_title),
                "currentSalary" => $val($candidate->current_salary),
                "expectedSalary" => $val($candidate->expected_salary),
                "totalExperience" => $val($candidate->total_experience),
                "noticePeriod" => $val($candidate->notice_period),
                "degree" => $val($candidate->highest_qualification),
                "yearOfDegree" => $val($candidate->highest_qualification_year),
            ],
            "resumeData" => array_map(function ($v) {
                return ($v === null || $v === '') ? '-' : $v;
            }, array_merge($candidate->toArray(), $resume_json))
        ];

        try {

            \Log::info("Job Started", ['pipeline_id' => $this->pipeline_id]);

            $response = Http::timeout(120)
                ->post('https://astro-buddy.in/AI/create-official-full-packet', $payload);

            $result = $response->json();

            \Log::info("API Response", $result);

            if (!empty($result['success'])) {

                $fileName = basename($result['data']['publicUrl']);

                $pipeline->new_batch_header_file = $fileName;
                $pipeline->new_batch_header_date = now()->format('Y-m-d');
                $pipeline->save();

                \Log::info("Batch header saved", ['file' => $fileName]);

            } else {
                \Log::error("API Failed", $result);
            }

        } catch (\Exception $e) {

            \Log::error("Job Exception: " . $e->getMessage());
        }
    }
}
