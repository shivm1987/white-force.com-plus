<?php

namespace App\Jobs;

use App\Models\WiraCallHistory;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class InitiateWiraAiCallJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $payload;
    public $logData;

    public $timeout = 60;
    public $tries = 3;

    public function __construct(array $payload, array $logData)
    {
        $this->payload = $payload;
        $this->logData = $logData;
    }

    public function handle()
    {
        $apiUrl = 'https://wira-ai.com/call/make-plivo-call';

        try {
            $apiKey = env('WIRA_AI_API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');
            $response = Http::withoutVerifying()->withHeaders([
                'User-Agent' => 'WhiteForce-WiraAI/2.0',
                'Content-Type' => 'application/json',
                'x-api-key' => $apiKey,
            ])->post($apiUrl, $this->payload);

            Log::info("InitiateWiraAiCallJob Response for Candidate ID " . ($this->payload['candidateId'] ?? 'N/A') . ": " . $response->body());

            if ($response->successful()) {
                $data = $response->json();
                $uuid = $data['data']['wiraCallId']
                    ?? $data['wiraCallId']
                    ?? $data['requestUuid']
                    ?? $data['data']['requestUuid']
                    ?? $data['callId']
                    ?? $data['data']['callId']
                    ?? $data['request_uuid']
                    ?? $data['data']['request_uuid']
                    ?? $data['data']['jobId']
                    ?? $data['jobId']
                    ?? null;

                $this->logData['call_id'] = (string) ($uuid ?? ($this->payload['candidateId'] ?? time()));
                $this->logData['status'] = 'initiated';
                WiraCallHistory::create($this->logData);
                Log::info("InitiateWiraAiCallJob successfully queued call with call_id: " . $this->logData['call_id']);
                return;
            }

            // Log initial status as initiated with warning error if API returned non-200
            $this->logData['call_id'] = (string) ($this->payload['candidateId'] ?? time());
            $this->logData['status'] = 'initiated';
            $this->logData['error'] = 'API Non-200 Response: ' . ($response->json()['message'] ?? $response->body());
            WiraCallHistory::create($this->logData);
        } catch (\Exception $e) {
            Log::error("InitiateWiraAiCallJob Exception for Candidate ID " . ($this->payload['candidateId'] ?? 'N/A') . ": " . $e->getMessage());
            $this->logData['call_id'] = (string) ($this->payload['candidateId'] ?? time());
            $this->logData['status'] = 'initiated';
            $this->logData['error'] = $e->getMessage();
            WiraCallHistory::create($this->logData);
        }
    }
}
