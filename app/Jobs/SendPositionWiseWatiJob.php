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
use Carbon\Carbon;
class SendPositionWiseWatiJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function handle()
    {
        $authToken = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJqdGkiOiI2NWNkMzA5NS04YzZkLTQ2ZTItYjRjZi0xZTIzNzA2ZWU2ZjIiLCJ1bmlxdWVfbmFtZSI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwibmFtZWlkIjoibWlsaUB3aGl0ZS1mb3JjZS5jb20iLCJlbWFpbCI6Im1pbGlAd2hpdGUtZm9yY2UuY29tIiwiYXV0aF90aW1lIjoiMDYvMTMvMjAyNSAxMTowMTo1NCIsInRlbmFudF9pZCI6IjQ1NDA0MCIsImRiX25hbWUiOiJtdC1wcm9kLVRlbmFudHMiLCJodHRwOi8vc2NoZW1hcy5taWNyb3NvZnQuY29tL3dzLzIwMDgvMDYvaWRlbnRpdHkvY2xhaW1zL3JvbGUiOiJBRE1JTklTVFJBVE9SIiwiZXhwIjoyNTM0MDIzMDA4MDAsImlzcyI6IkNsYXJlX0FJIiwiYXVkIjoiQ2xhcmVfQUkifQ.SJjUSUR9t8te39VWoMVpeXeEhMSYvxqhOvm6EfJIpfY';

        $name = $this->data['name'];
        $mobile = preg_replace('/\D/', '', $this->data['mobile']);

        if (strlen($mobile) == 10) {
            $whatsappNumber = '91' . $mobile;
        } elseif (strlen($mobile) == 12 && str_starts_with($mobile, '91')) {
            $whatsappNumber = $mobile;
        } else {
            return;
        }
        if (
            WatiResponse::where('contact', $whatsappNumber)
                ->exists()
        ) {
            return;
        }
        $refId = 'ENQ' . date('Ymd') . rand(1000, 9999);
        $postData = [

            "template_name" => "jalert3",
            "broadcast_name" => "jalert3",
            "parameters" => [
                ["name" => "1", "value" => $name ?? '-'],
                ["name" => "2", "value" => 'आईटीआई फिटर - फ्रेशर्स और फिटिंग एवं असेंबलिंग में न्यूनतम 6 महीने का अनुभव'],
                ["name" => "3", "value" => Carbon::parse(now())->format('d,M Y')],
                ["name" => "4", "value" => 'आईटीआई फिटर'],
                ["name" => "5", "value" => 'पिरांगुट (उरावडे), पुणे'],
                ["name" => "6", "value" => '₹18,500 + पीएफ + ईएसआईसी'],
                ["name" => "7", "value" => 'सिमरन डिसूजा - 9303440707'],
                ["name" => "8", "value" => 'व्हाइट फोर्स कंपनी में जॉब के लिए आवेदन करें - https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp' . ' या हमारे व्हाट्सएप चैनल को ज्वाइन करें - https://whatsapp.com/channel/0029VaFrkkALI8YgZXYqyo1L']
            ]
        ];

        $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $apiUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$authToken}",
                "Content-Type: application/json"
            ],
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
        WatiResponse::create([
            'name' => $name ?? '-',
            'contact' => $whatsappNumber,
            'response' => $response,
            'sender_name' => 'Simran Disuza',
            'cam_position' => 'आईटीआई फिटर',
        ]);
    }
}
// public function failed(\Exception $exception)
// {
//     Candidate::whereIn('id', $this->candidateIds)
//         ->whereNotNull('mobile')
//         ->where('mobile', '!=', '')
//         ->select('id', 'name', 'mobile', 'created_by')
//         ->chunk(20, function ($candidates) use ($exception) {
//             foreach ($candidates as $row) {

//                 $contact = preg_replace('/\D/', '', $row->mobile);
//                 if (strlen($contact) == 10) {
//                     $whatsappNumber = '91' . $contact;
//                 } elseif (strlen($contact) == 12 && substr($contact, 0, 2) == '91') {
//                     $whatsappNumber = $contact;
//                 } else {
//                     continue;
//                 }
//                 $postData = [
//                     "template_name" => "position_wise_1",
//                     "broadcast_name" => "position_wise_1",
//                     "parameters" => [
//                         ["name" => "candidate_name", "value" => $row->name ?? '-'],
//                         ["name" => "contact_person_name", "value" => $this->authUser->name ?? '-'],
//                         ["name" => "contact_person_number", "value" => $this->authUser->contact ?? '-'],
//                         ["name" => "contact_person_email", "value" => $this->authUser->email ?? '-'],
//                     ]
//                 ];

//                 $apiUrl = "https://live-mt-server.wati.io/454040/api/v2/sendTemplateMessage?whatsappNumber={$whatsappNumber}";

//                 $curl = curl_init();
//                 curl_setopt_array($curl, [
//                     CURLOPT_URL => $apiUrl,
//                     CURLOPT_RETURNTRANSFER => true,
//                     CURLOPT_TIMEOUT => 30,
//                     CURLOPT_CUSTOMREQUEST => 'POST',
//                     CURLOPT_POSTFIELDS => json_encode($postData),
//                     CURLOPT_HTTPHEADER => [
//                         "Authorization: Bearer $authToken",
//                         'Content-Type: application/json'
//                     ],
//                 ]);

//                 $response = curl_exec($curl);
//                 $error = curl_error($curl);
//                 curl_close($curl);

//                 if ($error) {
//                     continue;
//                 }

//                 $decodedResponse = json_decode($response, true);

//                 if (!empty($decodedResponse['result']) && $decodedResponse['result'] === true) {

//                     Candidate::where('id', $row ->id)->update(['is_wati' => 1]);
//                 }
//             }
//         });
// }
