<?php

namespace App\Jobs;

use App\Models\Pipeline;
use App\Models\Position;
use App\Models\WatiResponse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPositionWiseWhatsappJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $sendCount = WatiResponse::count();
        if ($sendCount > 1500) {
            return response()->json([
                'status' => false,
                'message' => ' limit of 1500 messages has been reached.'
            ], 429);
        }
        $positionNames = ['Picker'];

        $positions = Position::where(function ($q) use ($positionNames) {
            foreach ($positionNames as $name) {
                $q->orWhere('position_name', 'LIKE', "%{$name}%");
            }
        })->pluck('id');
        $pipelines = Pipeline::whereIn('position_id', $positions)
            ->whereNotIn('stage', ['offered', 'joined'])
            ->with('candidate')
            ->get();
        $alreadySentContacts = WatiResponse::pluck('contact')->toArray();
        $contactPersons = [
           
            ['name' => 'Anushka Gupta', 'number' => '8770187707', 'email' => 'anushka.gupta@white-force.in'],
            ['name' => 'Simran Dsouza', 'number' => '9303440707', 'email' => 'simran.dsouza@white-force.in'],
        ];

        $index = 0;
        $authToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiI2NWNkMzA5NS04YzZkLTQ2ZTItYjRjZi0xZTIzNzA2ZWU2ZjIiLCJ1bmlxdWVfbmFtZSI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwibmFtZWlkIjoibWlsaUB3aGl0ZS1mb3JjZS5jb20iLCJlbWFpbCI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwiYXV0aF90aW1lIjoiMDYvMTMvMjAyNSAxMTowMTo1NCIsInRlbmFudF9pZCI6IjQ1NDA0MCIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.SJjUSUR9t8te39VWoMVpeXeEhMSYvxqhOvm6EfJIpfY';

        foreach ($pipelines as $pipe) {

            if (!$pipe->candidate?->mobile) {
                continue;
            }

            $contact = preg_replace('/\D/', '', $pipe->candidate->mobile);

            if (strlen($contact) == 10) {
                $whatsappNumber = '91' . $contact;
            } elseif (strlen($contact) == 12 && str_starts_with($contact, '91')) {
                $whatsappNumber = $contact;
            } else {
                continue;
            }

            if (in_array($whatsappNumber, $alreadySentContacts)) {
                continue;
            }

            $person = $contactPersons[$index % count($contactPersons)];
            $index++;

            // $postData = [
            //     "template_name" => "argent_hiring",
            //     "broadcast_name" => "argent_hiring",
            //     "parameters" => [
            //         ["name" => "candidate_name", "value" => $pipe->candidate->name ?? '-'],
            //         ["name" => "contact_person_name", "value" => $person['name']],
            //         ["name" => "contact_person_number", "value" => $person['number']],
            //         ["name" => "contact_person_email", "value" => $person['email']],
            //     ]
            // ];
            $postData = [
                "template_name" => "jalert1",
                "broadcast_name" => "jalert1",
                "parameters" => [
                    ["name" => "1", "value" => "*" . ($pipe->candidate->name ?? '-') . "*"],
                    ["name" => "2", "value" =>  '*Picker/Packer/Loader*'],
                    ["name" => "3", "value" => "*Vendor - White Force Company, Apply Job Via App - https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp*" ],
                    ["name" => "4", "value" =>  "*Picker/Packer/Loader (Milk Basket Company)*"],
                    ["name" => "5", "value" => "*Indraprastha Gas CNG Station, Near Dhaula Toll, Sector 77, Gurgaon*"],
                    ["name" => "6", "value" => "*15000 CTC / Night Shift Allowance / Dinner*"],
                    ["name" => "7", "value" => "*" . $person['name'] . " - " . $person['number'] . "*"],
                ]
            ];

            $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

            $curl = curl_init();
            curl_setopt_array($curl, [
                CURLOPT_URL => $apiUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($postData),
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer {$authToken}",
                    "Content-Type: application/json"
                ],
            ]);

            $response = curl_exec($curl);
            curl_close($curl);
            // $response = curl_exec($curl);
            // curl_close($curl);
            WatiResponse::create([
                'name' => $pipe->candidate->name ?? '-',
                'contact' => $whatsappNumber,
                'position_id' => $pipe->position_id,
                'candidate_id' => $pipe->candidate->id,
                'response' => $response,
                'sender_name' => $person['name']
            ]);
            $alreadySentContacts[] = $whatsappNumber;
            sleep(2);
        }
    }
}
