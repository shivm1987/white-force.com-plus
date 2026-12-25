<?php

namespace App\Jobs;

use App\Models\Candidate;
use App\Models\User;
use App\Models\WatiResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPositionWiseWatiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $candidateIds;
    public $authUser;

    public $timeout = 120;
    public $tries = 3;

    public function __construct(array $candidateIds, $authUser)
    {
        $this->candidateIds = $candidateIds;
        $this->authUser = $authUser;
    }

    public function handle()
    {
        $authToken = env('WATI_AUTH_TOKEN'); 

        if (!$authToken) {
            return;
        }

        Candidate::whereIn('id', $this->candidateIds)
            ->whereNotNull('mobile')
            ->where('mobile', '!=', '')
            ->select('id', 'name', 'mobile', 'created_by')
            ->chunk(20, function ($candidates) use ($authToken) {
                foreach ($candidates as $row) {

                    $contact = preg_replace('/\D/', '', $row->mobile);
                    if (strlen($contact) == 10) {
                        $whatsappNumber = '91' . $contact;
                    } elseif (strlen($contact) == 12 && substr($contact, 0, 2) == '91') {
                        $whatsappNumber = $contact;
                    } else {
                        continue;
                    }
                    $postData = [
                        "template_name" => "position_wise_1",
                        "broadcast_name" => "position_wise_1",
                        "parameters" => [
                            ["name" => "candidate_name", "value" => $row->name ?? '-'],
                            ["name" => "contact_person_name", "value" => $this->authUser->name ?? '-'],
                            ["name" => "contact_person_number", "value" => $this->authUser->contact ?? '-'],
                            ["name" => "contact_person_email", "value" => $this->authUser->email ?? '-'],
                        ]
                    ];

                    $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

                    $curl = curl_init();
                    curl_setopt_array($curl, [
                        CURLOPT_URL => $apiUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_TIMEOUT => 30,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => json_encode($postData),
                        CURLOPT_HTTPHEADER => [
                            "Authorization: Bearer $authToken",
                            'Content-Type: application/json'
                        ],
                    ]);

                    $response = curl_exec($curl);
                    $error = curl_error($curl);
                    curl_close($curl);

                    if ($error) {
                        continue;
                    }

                    $decodedResponse = json_decode($response, true);

                    if (!empty($decodedResponse['result']) && $decodedResponse['result'] === true) {

                        Candidate::where('id', $row->id)->update(['is_wati' => 1]);

                        WatiResponse::create([
                            'name' => $row->name ?? '-',
                            'contact' => $row->mobile,
                            'candidate_id' => $row->id,
                            'response' => $response
                        ]);
                    }
                }
            });
    }
}
