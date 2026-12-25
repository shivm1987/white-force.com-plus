<?php

namespace App\Imports;

use App\Models\User;
use App\Models\BulkWhatsapp;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class ContactImportWati implements ToCollection
{
    protected $userId;
    protected $template;

    public function __construct($userId, $template)
    {
        $this->userId = $userId;
        $this->template = $template;
    }

    public function collection(Collection $rows)
    {
        $user = User::findOrFail($this->userId);
        $userEmail = $user->email ?? '';
        $userPhone = $user->contact ?? '8269417032';
        $authToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1bmlxdWVfbmFtZSI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwibmFtZWlkIjoibWlsaUB3aGl0ZS1mb3JjZS5jb20iLCJlbWFpbCI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwiYXV0aF90aW1lIjoiMTIvMjMvMjAyNSAwNzo0MTo0OSIsInRlbmFudF9pZCI6IjQ1NDA0MCIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.GpIkkkKBnsPio2UpT3dnu0VBRpJ0gNyTBE6uYTYsLEA';
        $tenantId = config('services.wati.tenant_id');
        try {
            foreach ($rows as $index => $row) {

                if ($index === 0)
                    continue;

                $name = trim($row[0]);
                $mobile = '91' . trim($row[1]);

                if (empty($mobile))
                    continue;

                $existingCandidate = BulkWhatsapp::where('mobile', $mobile)->first();
                if ($existingCandidate)
                    continue;

                $postData = [
                    "template_name" => $this->template,
                    "broadcast_name" => $this->template,
                    "parameters" => [
                        ["name" => "email", "value" => $userEmail],
                        ["name" => "phone", "value" => $userPhone],
                    ]
                ];

                $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$mobile}";

                $curl = curl_init();
                curl_setopt_array($curl, [
                    CURLOPT_URL => $apiUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT => 30,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => json_encode($postData),
                    CURLOPT_HTTPHEADER => [
                        "Authorization: Bearer {$authToken}",
                        "Content-Type: application/json"
                    ],
                ]);

                $response = curl_exec($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                $curlError = curl_error($curl);
                curl_close($curl);

                $responseData = json_decode($response, true);

                $isSent = (
                    $curlError === '' &&
                    $httpCode === 200 &&
                    isset($responseData['result']) &&
                    $responseData['result'] === true
                );

                BulkWhatsapp::create([
                    'mobile' => $mobile,
                    'name' => $name,
                    'status' => $isSent ? 'sent' : 'failed',
                    'response' => $curlError ?: $response,
                ]);
            }

        } catch (\Throwable $e) {
            dd($e->getMessage());
        }


    }
}


