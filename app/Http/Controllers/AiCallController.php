<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Twilio\Rest\Client;
use App\Models\Candidate;
use App\Models\AiCallLog;
use Illuminate\Support\Facades\Log;



class AiCallController extends Controller
{

    public function start()
    {
        // $candidate = Candidate::findOrFail($candidateId);

        $sid = env('TWILIO_SID');
        $token = env('TWILIO_AUTH_TOKEN');

        $twilio = new Client($sid, $token);

        // $call = $twilio->calls->create(
        //     $candidate->phone,
        //     env('TWILIO_NUMBER'),
        //     [
        //         'url' => route('ai.call.flow')
        //     ]
        // );
       $call = $twilio->calls->create(
            '+916264800152',     // verified number
            env('TWILIO_NUMBER'),
            ['url' => route('ai.call.flow')]
        );



        return response()->json([
            'status' => 'call_started',
            'call_sid' => $call->sid
        ]);
    }


    public function flow()
    {
        return response()->xml(
            '<Response>
            <Say>Hello, I am calling from White Force recruitment.</Say>
            <Say>Are you interested in this job? Please say yes or no.</Say>
            <Gather input="speech" action="/ai-call-response" timeout="5"/>
        </Response>'
        );
    }

    public function response(Request $request)
    {
        $speech = strtolower($request->SpeechResult);

        if (str_contains($speech, 'yes')) {
            $status = 'Interested';
        } else {
            $status = 'Not Interested';
        }

        AiCallLog::create([
            'response' => $speech,
            'status' => $status
        ]);
    }

}
