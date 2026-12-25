<?php

namespace App\Jobs;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\EmailAttachmentSyncRequest;
use App\Models\Candidate;

class EmailAttachmentSyncRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $request_id;
    public $timeout = 0;

    public function __construct($request_id)
    {
        $this->request_id = $request_id;
    }

    public function handle()
    {
        $sync_request = EmailAttachmentSyncRequest::find($this->request_id);
        if (!$sync_request)
            return;

        $payload = [
            "provider" => strtolower(trim($sync_request->account_type)),
            "email" => trim($sync_request->email),
            "password" => trim($sync_request->app_password),
            "date" => \Carbon\Carbon::parse($sync_request->from_date)->format('Y-m-d'),
        ];

        try {
            \Log::info('LOCAL ENV', [
                'env' => app()->environment(),
                'php' => PHP_VERSION,
            ]);

            $response = Http::withHeaders([
                'x-api-key' => '1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e',
                'Accept' => 'application/json',
            ])
                ->timeout(120)
                ->connectTimeout(30)
                ->withoutVerifying() // 🔴 SSL FIX
                ->retry(2, 2000)
                ->post('https://astro-buddy.in/parser/api/v1/emailSync', $payload);

            \Log::info('EmailSync API Response', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            if (!$response->successful()) {

                $body = $response->json();

                // ✅ NO DATA FOUND (VALID CASE)
                if (
                    $response->status() === 404 &&
                    isset($body['message']) &&
                    str_contains($body['message'], 'No valid/parsing resume')
                ) {
                    $sync_request->status = 4; // no data
                    $sync_request->candidate_ids = null;
                    $sync_request->save();
                    return;
                }

                // ❌ REAL FAILURE
                $sync_request->status = 3;
                $sync_request->save();
                return;
            }


            $items = $response->json()['data'] ?? [];

            $newItems = array_filter($items, fn($i) => empty($i['already_exists']));

            if (empty($newItems)) {
                $sync_request->status = 4;
                $sync_request->save();
                return;
            }

            $savedCandidateIds = [];

            foreach ($newItems as $item) {
                $parsed = $item['parsed_resume'] ?? [];
                if (empty($parsed))
                    continue;
                $candidateEmail =
                    $item['candidate_email']
                    ?? ($parsed['contact']['email'] ?? null);
                if (!$candidateEmail)
                    continue;
                if (Candidate::where('email', $candidateEmail)->exists())
                    continue;
                $candidate = new Candidate();
                $candidate->name = $parsed['full_name'] ?? 'Unknown';
                $candidate->email = $candidateEmail;
                $candidate->mobile = $parsed['contact']['phone'] ?? null;
                $candidate->address = $parsed['contact']['address'] ?? null;
                $candidate->skills = !empty($parsed['skills'])
                    ? implode(',', $parsed['skills'])
                    : null;

                if (!empty($parsed['departments'][0]['roles'][0])) {
                    $role = $parsed['departments'][0]['roles'][0];
                    $candidate->current_company = $role['company'] ?? null;
                    $candidate->current_title = $role['role'] ?? null;
                }

                if (!empty($parsed['education'][0])) {
                    $edu = $parsed['education'][0];
                    $candidate->highest_qualification =
                        ($edu['level'] ?? '') . ' - ' . ($edu['field'] ?? '');
                }

                $candidate->resume_parser_json = json_encode($parsed);
                $candidate->added_from = 'email';
                $candidate->created_by = $sync_request->user_id;
                $candidate->software_category = $sync_request->software_category;
                $candidate->save();

                // ===== PDF =====
                if (!empty($item['file_url'])) {
                    try {
                        $pdf = Http::timeout(60)->get($item['file_url'])->body();
                        $fileName = $item['file_name'];

                        Storage::disk('public_uploads')
                            ->put('candidate_resume/' . $fileName, $pdf);

                        Storage::disk('s3')
                            ->put('candidate_resume/' . $fileName, $pdf, 'public');

                        $candidate->resume_file = $fileName;
                        $candidate->save();
                    } catch (\Exception $e) {
                        \Log::error('PDF upload failed: ' . $e->getMessage());
                    }
                }
                $savedCandidateIds[] = $candidate->id;
            }

            $sync_request->candidate_ids = implode(',', $savedCandidateIds);
            $sync_request->status = 1;
            $sync_request->save();

        } catch (\Throwable $e) {

            \Log::error('Email Sync Job Exception', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            $sync_request->status = 3;
            $sync_request->save();
        }
    }

}
