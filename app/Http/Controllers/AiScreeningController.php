<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\AiScreeningSession;
class AiScreeningController extends Controller
{
    public function start(Request $request)
    {
        $request->validate([
            'jd_pdf' => 'required|mimes:pdf'
        ]);

        $response = Http::attach(
            'file',
            file_get_contents($request->file('jd_pdf')),
            $request->file('jd_pdf')->getClientOriginalName()
        )->post('https://astro-buddy.in/AI/start-chat');

        $data = $response->json();

        // save session
        AiScreeningSession::create([
            'session_id' => $data['id'],
            'last_response' => json_encode($data),
        ]);

        return response()->json($data);
    }

        public function reply(Request $request)
    {
        $request->validate([
            'session_id' => 'required',
            'message'    => 'required'
        ]);

        $response = Http::post('https://astro-buddy.in/AI/reply-chat', [
            'sessionId' => $request->session_id,
            'message'   => $request->message
        ]);

        $data = $response->json();

        AiScreeningSession::where('session_id', $request->session_id)
            ->update([
                'last_response' => json_encode($data),
                'is_completed'  => $data['scope']['chatFinished'] ?? false
            ]);

        return response()->json($data);
    }

}
