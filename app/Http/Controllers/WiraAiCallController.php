<?php



namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Position;
use App\Models\Sheet;
use App\Models\User;
use App\Models\LeadGenerate;
use App\Models\WiraCallHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;


class WiraAiCallController extends Controller
{
    /**
     * Fetch position info (Client Name and Plain Text JD).
     */

    public function getPositionData($id)
    {
        $position = Position::with('findClientGet')->find($id);
        if (! $position) {

            return response()->json(['success' => false, 'message' => 'Position not found.'], 404);
        }
        $location = $position->locations ?? $position->city ?? 'N/A';
        $experience = '';
        if ($position->min_year_exp !== null && $position->max_year_exp !== null) {

            $experience = $position->min_year_exp . ' to ' . $position->max_year_exp . ' Years';
        } elseif ($position->min_year_exp !== null) {
            $experience = $position->min_year_exp . '+ Years';
        } else {
            $experience = 'N/A';
        }

        $salary = '';
        if ($position->min_salary !== null && $position->max_salary !== null) {
            $salary = $position->min_salary . ' - ' . $position->max_salary;
        } else {
            $salary = 'N/A';
        }


        $edu = $position->edu_qualification ?? 'N/A';
        $skills = $position->skill_set ?? 'N/A';
        $rawJd = strip_tags(html_entity_decode($position->job_description ?? ''));
        $rawJd = trim(preg_replace('/\s+/', ' ', $rawJd));

        $formattedJd = 'Job Title: ' . $position->position_name . "\n"
            . 'Location: ' . $location . "\n"
            . 'Experience Required: ' . $experience . "\n"
            . 'Salary Range: ' . $salary . "\n"
            . 'Education Qualification: ' . $edu . "\n"
            . 'Skills Required: ' . $skills . "\n"
            . "Job Description:\n" . $rawJd;

        $companyName = 'White Force';
        $defaultIntro = 'हेलो, मैं वीरा बात कर रही हूँ व्हाइट फोर्स की तरफ से। मैं आपसे ' . ($position->position_name ?? 'एक जॉब') . ' के बारे में बात करना चाहती हूँ।';

        return response()->json([
            'success' => true,
            'company_name' => $companyName,
            'job_description' => $formattedJd,
            'position_name' => $position->position_name,
            'default_intro' => $defaultIntro,
        ]);
    }

    private function isWithinCallingHours()
    {
        $now = \Carbon\Carbon::now('Asia/Kolkata');
        $currentHour = (int) $now->format('H');
        $currentMinute = (int) $now->format('i');
        if ($currentHour < 10 || $currentHour > 20 || ($currentHour == 20 && $currentMinute > 0)) {
            return false;
        }
        return true;
    }


    public function initiateCall(Request $request)
    {
        if (! $this->isWithinCallingHours()) {
            return response()->json([
                'success' => false,
                'message' => 'AI Calls can only be initiated between 10:00 AM and 7:00 PM.',
            ], 422);
        }

        $request->validate([
            'source' => 'nullable|string',
            'sheet_id' => 'required',
            'mobile' => 'required|string',
            'candidate_name' => 'required|string',
            'position' => 'required|string',
            'company_name' => 'nullable|string',
            'intro' => 'required|string',
            'job_description' => 'required|string',
            'language' => 'nullable|string',
        ]);

        // Daily limit check per user (default: 200, or custom limit set by admin)
        $authUser = Auth::user();
        $dailyLimit = (!empty($authUser->wira_call_daily_limit) && (int) $authUser->wira_call_daily_limit > 0)
            ? (int) $authUser->wira_call_daily_limit
            : 200;

        $todayCallsCount = WiraCallHistory::where('user_id', Auth::id())
            ->whereDate('created_at', date('Y-m-d'))
            ->count();

        if ($todayCallsCount >= $dailyLimit) {
            return response()->json([
                'success' => false,
                'message' => "Daily AI call limit of {$dailyLimit} calls has been reached. You have already initiated {$todayCallsCount} calls today.",
            ], 422);
        }



        $source = $request->source ?? 'sheet';
        $sheetId = $request->sheet_id;
        $candidateId = null;
        $positionId = null;
        $cand = null;
        $sheet = null;
        $rawSheetId = (string) $sheetId;
        $isImp = str_starts_with($rawSheetId, 'imp_');
        $cleanId = $isImp ? (int) str_replace('imp_', '', $rawSheetId) : (is_numeric($rawSheetId) ? (int) $rawSheetId : $rawSheetId);

        if ($source === 'candidate' || $isImp) {
            if (is_numeric($cleanId)) {
                $cand = Candidate::find($cleanId);
            }

            if (! $cand && \Illuminate\Support\Facades\Schema::hasTable('new_import_candidates')) {
                $impCand = \App\Models\NewImportCandidate::find($cleanId);
                if ($impCand) {
                    $cand = new Candidate();
                    $cand->id = 'imp_' . $impCand->id;
                    $cand->raw_import_id = $impCand->id;
                    $cand->name = $impCand->name ?? 'Candidate';
                    $cand->mobile = $impCand->mobile ?? '';
                    $cand->email = $impCand->email ?? '';
                    $cand->current_title = $impCand->designation ?? '';
                }
            }
            if ($cand) {
                $candidateId = $cand->id;
            }
        } else {
            if (is_numeric($cleanId)) {
                $sheet = Sheet::find($cleanId);
            }
            if ($sheet) {
                $candidateId = $sheet->candidate_id ?? null;
                $positionId = $sheet->position_id ?? null;
            } else {
                if (is_numeric($cleanId)) {
                    $cand = Candidate::find($cleanId);
                }

                if (! $cand && \Illuminate\Support\Facades\Schema::hasTable('new_import_candidates')) {
                    $impCand = \App\Models\NewImportCandidate::find($cleanId);
                    if ($impCand) {
                        $cand = new Candidate();
                        $cand->id = 'imp_' . $impCand->id;
                        $cand->raw_import_id = $impCand->id;
                        $cand->name = $impCand->name ?? 'Candidate';
                        $cand->mobile = $impCand->mobile ?? '';
                        $cand->email = $impCand->email ?? '';
                        $cand->current_title = $impCand->designation ?? '';
                    }
                }
                if ($cand) {
                    $candidateId = $cand->id;
                }
            }
        }



        $phone = $this->formatPhoneNumber($request->mobile);

        $language = $request->language ?? 'hi';



        $positionObj = null;

        if ($positionId) {

            $positionObj = Position::with('findClientGet')->find($positionId);
        }

        $resolvedCompanyName = trim($request->company_name ?? '') ?: ($positionObj ? ($positionObj->findClientGet->name ?? $positionObj->clientname) : null) ?: 'White Force';



        $candidateName = trim($request->candidate_name ?? '') ?: ($cand->name ?? ($sheet->candidate_name ?? 'Candidate'));

        $candidateEmail = trim($request->email ?? '') ?: ($cand->email ?? ($sheet->email ?? null));

        $resolvedJobId = (int) ($request->position_id ?? $positionId ?? ($positionObj ? $positionObj->id : 0));

        $realCandidateId = (int) (isset($cand->raw_import_id) ? $cand->raw_import_id : (is_numeric($candidateId) ? $candidateId : $cleanId));



        // Position-wise Duplicate Check: If call already completed for this candidate on this position, block it!
        $tenDigitPhone = substr(preg_replace('/[^0-9]/', '', $phone), -10);
        if (!empty($tenDigitPhone) && $resolvedJobId > 0) {
            $existingCompletedCall = WiraCallHistory::where('position_id', $resolvedJobId)
                ->where(function ($q) use ($tenDigitPhone) {
                    $q->whereRaw("RIGHT(phone_number, 10) = ?", [$tenDigitPhone]);
                })
                ->where('status', 'completed')
                ->latest('id')
                ->first();

            if ($existingCompletedCall) {
                $completedDate = $existingCompletedCall->created_at ? $existingCompletedCall->created_at->format('d M Y, h:i A') : 'earlier';
                $interest = $existingCompletedCall->interest ?: ($existingCompletedCall->job_interest ?: 'Recorded');
                $score = $existingCompletedCall->score !== null ? " (Score: {$existingCompletedCall->score})" : "";
                return response()->json([
                    'success' => false,
                    'is_already_completed' => true,
                    'message' => "Candidate ({$candidateName} - {$phone}) ki call is position ke liye {$completedDate} ko already COMPLETE ho chuki hai (Interest: {$interest}{$score}). Dobara call allow nahi hai.",
                ], 422);
            }
        }

        $payload = [

            'to' => $phone,

            'from' => '+918065539995',
            // 'from' => '+918031320770',

            'type' => 'outbound-screening',

            'candidateId' => $realCandidateId > 0 ? $realCandidateId : null,

            'candidateData' => (object) [

                'candidate_name' => $candidateName,

                'candidate_email' => $candidateEmail,

                'recruiter_id' => Auth::id(),

                'recruiter_name' => Auth::user()->name ?? null,

                'position_id' => $resolvedJobId,

                'sheet_id' => (int) $sheetId,

                'source' => $source,

            ],

            'name' => $candidateName,

            'email' => $candidateEmail,

            'jobId' => $resolvedJobId > 0 ? $resolvedJobId : null,

            'jobTitle' => $request->position,

            'intro' => $request->intro,

            'jobDescription' => $request->job_description,

            'companyName' => $resolvedCompanyName,

            'language' => $language,

            'callConfig' => [

                'language' => $language,

                'tts' => [

                    'languageCode' => $this->getLanguageLocale($language),

                ],

                'stt' => [

                    'languageCode' => $this->getLanguageLocale($language),

                ],

            ],

        ];



        $apiUrl = 'https://wira-ai.com/call/make-plivo-call';

        $apiKey = env('WIRA_AI_API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');



        try {

            $response = Http::withoutVerifying()->withHeaders([

                'User-Agent' => 'WhiteForce-WiraAI/2.0',

                'Content-Type' => 'application/json',

                'x-api-key' => $apiKey,

            ])->post($apiUrl, $payload);



            if ($response->successful()) {

                $resData = $response->json();

                $callId = $resData['data']['wiraCallId']

                    ?? $resData['wiraCallId']

                    ?? ($resData['data'][0]['data']['wiraCallId'] ?? null)

                    ?? ($resData['data'][0]['wiraCallId'] ?? null)

                    ?? ($resData['data']['conversationCall']['callId'] ?? null)

                    ?? ($resData['data']['callId'] ?? null)

                    ?? ($resData['callId'] ?? null)

                    ?? null;



                if (! $callId) {

                    $callId = 'wira_' . time() . '_' . rand(1000, 9999);
                }



                $wiraCallData = [

                    'user_id' => Auth::id(),

                    'software_category' => Auth::user()->software_category ?? 'onrole',

                    'candidate_id' => $candidateId,

                    'position_id' => $positionId,

                    'job_title' => $request->position,

                    'company_name' => $resolvedCompanyName,

                    'phone_number' => $phone,

                    'wira_call_id' => (string) $callId,

                    'call_id' => (string) $callId,

                    'status' => 'initiated',

                    'language' => $language,

                ];



                if ($source === 'sheet') {

                    $wiraCallData['calling_sheet_id'] = $sheetId;
                }



                $history = WiraCallHistory::create($wiraCallData);



                return response()->json([

                    'success' => true,

                    'message' => 'AI Outbound call initiated successfully!',

                    'call_id' => $callId,

                    'data' => $resData,

                ]);
            } else {

                return response()->json([

                    'success' => false,

                    'message' => 'AI Service Error: ' . ($response->json()['message'] ?? 'Call initiation failed.'),

                ], 400);
            }
        } catch (\Exception $e) {

            Log::error('Wira AI Call Exception: ' . $e->getMessage());



            return response()->json([

                'success' => false,

                'message' => 'Failed to connect to AI calling service: ' . $e->getMessage(),

            ], 500);
        }
    }



    /**

     * Helper to map language code to TTS/STT locale

     */

    private function getLanguageLocale($lang)

    {

        $locales = [

            'hi' => 'hi-IN',

            'en' => 'en-IN',

            'bn' => 'bn-IN',

            'gu' => 'gu-IN',

            'kn' => 'kn-IN',

            'ml' => 'ml-IN',

            'mr' => 'mr-IN',

            'or' => 'or-IN',

            'pa' => 'pa-IN',

            'ta' => 'ta-IN',

            'te' => 'te-IN',

        ];



        return $locales[$lang] ?? 'hi-IN';
    }



    /**

     * Initiate Bulk AI Calls

     */

    public function initiateBulkCall(Request $request)

    {

        $ids = $request->ids ?? $request->sheet_ids ?? $request->candidate_ids ?? [];

        if (is_string($ids)) {

            $ids = array_filter(explode(',', $ids));
        }



        if (empty($ids) || ! is_array($ids)) {

            return response()->json(['success' => false, 'message' => 'Please select at least one candidate.'], 422);
        }



        $request->validate([

            'position_id' => 'required',

            'intro' => 'required|string',

            'job_description' => 'required|string',

        ]);



        // Dynamic daily call limit check for bulk calls (default 200, or custom limit set by admin)
        $authUser = Auth::user();
        $dailyLimit = (!empty($authUser->wira_call_daily_limit) && (int) $authUser->wira_call_daily_limit > 0)
            ? (int) $authUser->wira_call_daily_limit
            : 200;

        $todayCallsCount = WiraCallHistory::where('user_id', Auth::id())
            ->whereDate('created_at', date('Y-m-d'))
            ->count();

        $requestedCount = count($ids);

        if ($todayCallsCount >= $dailyLimit) {
            return response()->json([
                'success' => false,
                'message' => "Daily AI call limit of {$dailyLimit} calls has been reached. You have already initiated {$todayCallsCount} calls today.",
            ], 422);
        }

        if (($todayCallsCount + $requestedCount) > $dailyLimit) {
            $remaining = max(0, $dailyLimit - $todayCallsCount);
            return response()->json([
                'success' => false,
                'message' => "Daily AI call limit is {$dailyLimit} calls. You have {$remaining} calls remaining today, but selected {$requestedCount} candidates. Please select {$remaining} or fewer candidates.",
            ], 422);
        }



        $position = Position::find($request->position_id);

        if (! $position) {

            return response()->json(['success' => false, 'message' => 'Position not found.'], 404);
        }



        $source = $request->source ?? 'sheet';



        $items = collect();

        $normalCandIds = [];

        $impCandIds = [];

        $sheetIds = [];



        foreach ($ids as $rawId) {

            $strId = (string) $rawId;

            if (str_starts_with($strId, 'imp_')) {

                $impCandIds[] = (int) str_replace('imp_', '', $strId);
            } elseif ($source === 'candidate') {

                $normalCandIds[] = (int) $strId;
            } elseif ($source === 'sheet') {

                $sheetIds[] = (int) $strId;
            } else {

                if (is_numeric($strId)) {

                    $normalCandIds[] = (int) $strId;
                }
            }
        }



        if (!empty($normalCandIds)) {

            $candItems = Candidate::whereIn('id', $normalCandIds)->get();

            $items = $items->concat($candItems);



            $foundIds = $candItems->pluck('id')->toArray();

            $missingIds = array_diff($normalCandIds, $foundIds);

            if (!empty($missingIds)) {

                $moreImp = \Illuminate\Support\Facades\DB::table('new_import_candidates')->whereIn('id', $missingIds)->get();

                $items = $items->concat($moreImp);

                $foundImpIds = $moreImp->pluck('id')->toArray();

                $stillMissing = array_diff($missingIds, $foundImpIds);

                if (!empty($stillMissing)) {

                    $sheetItems = Sheet::whereIn('id', $stillMissing)->get();

                    $items = $items->concat($sheetItems);
                }
            }
        }



        if (!empty($impCandIds)) {

            $impItems = \Illuminate\Support\Facades\DB::table('new_import_candidates')->whereIn('id', $impCandIds)->get();

            $items = $items->concat($impItems);
        }



        if (!empty($sheetIds)) {

            $sheetItems = Sheet::whereIn('id', $sheetIds)->get();

            $items = $items->concat($sheetItems);
        }



        if ($items->isEmpty()) {

            return response()->json(['success' => false, 'message' => 'Selected candidate records not found.'], 404);
        }



        $language = $request->language ?? 'hi';

        $introTemplate = $request->intro;

        $resolvedCompanyName = 'White Force';



        $validBatchPayload = [];
        $validLogDataArray = [];
        $successCount = 0;
        $failedCount = 0;

        // Position-wise Duplicate Protection: Load all completed candidate phones for this position
        $completedPhonesForPos = WiraCallHistory::where('position_id', $position->id)
            ->where('status', 'completed')
            ->pluck('phone_number')
            ->map(function ($p) {
                return substr(preg_replace('/[^0-9]/', '', $p), -10);
            })
            ->filter()
            ->unique()
            ->flip()
            ->toArray();

        $skippedCompletedCount = 0;

        foreach ($items as $idx => $item) {
            $rawPhone = $item->candidate_mobile ?? ($item->mobile ?? ($item->phone_number ?? ''));
            $phone = $this->formatPhoneNumber($rawPhone);
            $cleanDigits = preg_replace('/[^0-9]/', '', $phone);

            // Skip candidates whose call is already completed for this position
            $tenDigitPhone = substr($cleanDigits, -10);
            if (!empty($tenDigitPhone) && isset($completedPhonesForPos[$tenDigitPhone])) {
                $skippedCompletedCount++;
                continue;
            }



            $candidateName = trim($item->name ?? ($item->candidate_name ?? 'Candidate')) ?: 'Candidate';

            $candidateEmail = trim($item->email ?? '') ?: null;

            $resolvedJobId = (int) ($position->id ?? 0);

            $realCandidateId = (int) ($item->raw_import_id ?? (is_numeric($item->id) ? $item->id : ($item->candidate_id ?? 0)));



            // Strict validation: Skip invalid/masked phone numbers and record failure individually

            if (empty($phone) || strlen($cleanDigits) < 10) {

                $invalidLog = [

                    'user_id' => Auth::id(),

                    'software_category' => Auth::user()->software_category ?? 'onrole',

                    'calling_sheet_id' => ($source === 'sheet') ? $item->id : null,

                    'candidate_id' => ($source === 'candidate') ? $item->id : null,

                    'phone_number' => $rawPhone ?: 'N/A',

                    'language' => $language,

                    'position_id' => $position->id,

                    'job_title' => $position->position_name,

                    'company_name' => $resolvedCompanyName,

                    'call_id' => 'wira_' . time() . '_' . rand(1000, 9999),

                    'status' => 'failed',

                    'error' => 'Invalid or masked mobile number: ' . ($rawPhone ?: 'Empty'),

                ];

                WiraCallHistory::create($invalidLog);

                $failedCount++;

                continue;
            }



            // Format intro speech for candidate

            $candidateIntro = str_replace(

                ['${name}', '${jobTitle}', '${companyName}'],

                [$candidateName, $position->position_name, $resolvedCompanyName],

                $introTemplate

            );



            $payload = [

                'to' => $phone,

                // 'from' => '+918031320770',
                'from' => '+918065539995',

                'type' => 'outbound-screening',

                'candidateId' => $realCandidateId > 0 ? $realCandidateId : null,

                'candidateData' => (object) [

                    'candidate_name' => $candidateName,

                    'candidate_email' => $candidateEmail,

                    'recruiter_id' => Auth::id(),

                    'recruiter_name' => Auth::user()->name ?? null,

                    'position_id' => $resolvedJobId,

                    'sheet_id' => ($source === 'sheet') ? (int) $item->id : null,

                    'source' => $source,

                ],

                'name' => $candidateName,

                'email' => $candidateEmail,

                'jobId' => $resolvedJobId > 0 ? $resolvedJobId : null,

                'jobTitle' => $position->position_name,

                'intro' => $candidateIntro,

                'jobDescription' => $request->job_description,

                'companyName' => $resolvedCompanyName,

                'language' => $language,

                'callConfig' => [

                    'language' => $language,

                    'maxCallDurationMs' => 600000,

                    'idle' => [

                        'warningAfterMs' => 7000,

                        'disconnectAfterMs' => 17000,

                    ],

                    'tts' => [

                        'speaker' => 'priya',

                        'languageCode' => $this->getLanguageLocale($language),

                    ],

                    'stt' => [

                        'languageCode' => $this->getLanguageLocale($language),

                        'sampleRate' => 16000,

                    ],

                    'messages' => [

                        'idleWarning' => [

                            "hi" => "क्या आप अभी भी लाइन पर हैं?",

                            "en" => "Are you still on the line?",

                            "bn" => "আপনি কি এখনও লাইনে আছেন?",

                            "gu" => "શું તમે હજુ પણ લાઇન પર છો?",

                            "kn" => "ನೀವು ಇನ್ನೂ ಲೈನ್ನಲ್ಲಿ ಇದ್ದೀರಾ?",

                            "ml" => "നിങ്ങൾ ഇപ്പോഴും ലൈനിൽ ഉണ്ടോ?",

                            "mr" => "तुम्ही अजूनही लाइनवर आहात का?",

                            "or" => "ଆପଣ ଏପର୍ଯ୍ୟନ୍ତ ଲାଇନରେ ଅଛନ୍ତି କି?",

                            "pa" => "ਕੀ ਤੁਸੀਂ ਅਜੇ ਵੀ ਲਾਈਨ 'ਤੇ ਹੋ?",

                            "ta" => "நீங்கள் இன்னும் லைனில் இருக்கிறீர்களா?",

                            "te" => "మీరు ఇంకా లైన్లో ఉన్నారా?",

                        ],

                        'idleDisconnect' => [

                            "hi" => "कोई जवाब न मिलने के कारण यह कॉल अब समाप्त की जा रही है।",

                            "en" => "No response received. This call will now be disconnected.",

                            "bn" => "কোনো সাড়া না পাওয়ায় এই কলটি এখন সংযোগ বিচ্ছিন্ন করা হচ্ছে।",

                            "gu" => "કોઈ પ્રતિસાદ ન મળવાને કારણે આ કૉલ હવે ડિસ્કનેક્ટ કરવામાં આવશે।",

                            "kn" => "ಯಾವುದೇ ಪ್ರತಿಕ୍ରಿಯೆ ಬರದ ಕಾರಣ ಈ ಕರೆಯನ್ನು ಈಗ ಸಂಪರ್ਕ କಡಿತಗೊಳಿಸಲಾಗುತ್ತಿದೆ.",

                            "ml" => "പ്രതികരണം ലഭിക്കാത്തതിനാൽ ഈ കോൾ ഇപ്പോൾ വിച്ഛേദിക്കപ്പെടുന്നു.",

                            "mr" => "कोणताही प्रतिसाद न मिळाल्यामुळे हे कॉल आता डिस्कनेक्ट केले जात आहे.",

                            "or" => "କୌଣସି ପ୍ରତିକ୍ରିୟା ନ ମିଳିବାରୁ ଏହି କଲ୍ ବର୍ତ୍ତମାନ ସଂଯୋଗ ବିଚ୍ଛିନ୍ନ କରାଯାଉଛି।",

                            "pa" => "ਕੋਈ ਜਵਾਬ ਨਾ ਮਿਲਣ ਕਾਰਨ ਇਹ ਕਾਲ ਹੁਣ ਡਿਸਕਨੈਕਟ ਕੀਤੀ ਜਾ ਰਹੀ ਹੈ।",

                            "ta" => "எந்த பதிலும் இல்லாததால் இந்த அழைப்பு இப்போது துண்டிக்கப்படுகிறது.",

                            "te" => "స్పందన లేనందున ఈ కాల్ ఇప్పుడు డిస్కනেকట్ చేయబడుతోంది.",

                        ],

                    ],

                ],

            ];



            $logData = [

                'user_id' => Auth::id(),

                'software_category' => Auth::user()->software_category ?? 'onrole',

                'calling_sheet_id' => ($source === 'sheet') ? $item->id : null,

                'candidate_id' => ($source === 'candidate') ? $item->id : null,

                'phone_number' => $phone,

                'language' => $language,

                'position_id' => $position->id,

                'job_title' => $position->position_name,

                'company_name' => $resolvedCompanyName,

                'status' => 'initiated',

            ];



            $validBatchPayload[] = $payload;

            $validLogDataArray[] = [

                'logData' => $logData,

                'phone' => $phone,

            ];
        }



        // Process valid candidates in chunks of 25 with auto-healing retry

        if (!empty($validBatchPayload)) {

            $apiKey = env('WIRA_AI_API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');

            $batchUrl = 'https://wira-ai.com/call/make-plivo-call-batch';



            $payloadChunks = array_chunk($validBatchPayload, 25);

            $logChunks = array_chunk($validLogDataArray, 25);



            foreach ($payloadChunks as $cIdx => $chunkItems) {

                $currentLogChunk = $logChunks[$cIdx] ?? [];



                try {

                    $response = Http::withoutVerifying()

                        ->timeout(60)

                        ->connectTimeout(15)

                        ->withHeaders([

                            'User-Agent' => 'WhiteForce-WiraAI/2.0',

                            'Content-Type' => 'application/json',

                            'x-api-key' => $apiKey,

                        ])

                        ->post($batchUrl, $chunkItems);



                    // Auto-healing: If 400 error due to invalid item in batch, extract valid items and retry

                    if ($response->status() === 400) {

                        $errResp = $response->json();

                        $itemsValidation = $errResp['data'][0]['data'] ?? [];



                        if (is_array($itemsValidation) && !empty($itemsValidation)) {

                            $retryPayload = [];

                            $retryLogChunk = [];



                            foreach ($itemsValidation as $vIdx => $vItem) {

                                if (isset($currentLogChunk[$vIdx])) {

                                    $entry = $currentLogChunk[$vIdx];

                                    if (isset($vItem['statusCode']) && $vItem['statusCode'] == 200) {

                                        $retryPayload[] = $chunkItems[$vIdx];

                                        $retryLogChunk[] = $entry;
                                    } else {

                                        // Invalid item

                                        $reason = implode(', ', $vItem['data']['missingFieldMessages'] ?? ['Invalid call parameter']);

                                        $logData = $entry['logData'];

                                        $logData['call_id'] = 'wira_' . time() . '_' . rand(1000, 9999);

                                        $logData['status'] = 'failed';

                                        $logData['error'] = 'API validation failed: ' . $reason;

                                        WiraCallHistory::create($logData);

                                        $failedCount++;
                                    }
                                }
                            }



                            if (!empty($retryPayload)) {

                                $response = Http::withoutVerifying()

                                    ->timeout(60)

                                    ->connectTimeout(15)

                                    ->withHeaders([

                                        'User-Agent' => 'WhiteForce-WiraAI/2.0',

                                        'Content-Type' => 'application/json',

                                        'x-api-key' => $apiKey,

                                    ])

                                    ->post($batchUrl, $retryPayload);

                                $currentLogChunk = $retryLogChunk;
                            }
                        }
                    }



                    if ($response->successful()) {

                        $respData = $response->json();

                        $rawResults = $respData['data'] ?? [];



                        // Flatten/normalize batch results across potential API response wrapper formats

                        $batchResults = [];

                        if (isset($rawResults[0]['data']) && is_array($rawResults[0]['data'])) {

                            if (isset($rawResults[0]['data'][0]) && is_array($rawResults[0]['data'][0])) {

                                $batchResults = $rawResults[0]['data'];
                            } elseif (isset($rawResults[0]['data']['wiraCallId'])) {

                                $batchResults = [$rawResults[0]['data']];
                            } else {

                                $batchResults = $rawResults[0]['data'];
                            }
                        } elseif (is_array($rawResults)) {

                            $batchResults = $rawResults;
                        }



                        // Create phone-to-wiraCallId lookup for 100% accurate correlation

                        $phoneMap = [];

                        foreach ($batchResults as $bItem) {

                            if (is_array($bItem)) {

                                $bPhone = $bItem['to'] ?? ($bItem['data']['to'] ?? null);

                                $bWiraId = $bItem['wiraCallId'] ?? ($bItem['data']['wiraCallId'] ?? null);

                                if ($bPhone && $bWiraId) {

                                    $cleanP = preg_replace('/[^0-9]/', '', $bPhone);

                                    $phoneMap[$cleanP] = (string) $bWiraId;
                                }
                            }
                        }



                        foreach ($currentLogChunk as $idx => $entry) {

                            $logData = $entry['logData'];

                            $phone = $entry['phone'];

                            $cleanPhone = preg_replace('/[^0-9]/', '', $phone);



                            $itemRes = $batchResults[$idx] ?? null;

                            $wiraCallId = null;



                            if (!empty($phoneMap[$cleanPhone])) {

                                $wiraCallId = $phoneMap[$cleanPhone];
                            } elseif (is_array($itemRes)) {

                                $wiraCallId = $itemRes['wiraCallId']

                                    ?? ($itemRes['data']['wiraCallId'] ?? ($itemRes['callId'] ?? ($itemRes['data']['callId'] ?? null)));
                            }



                            if (!empty($wiraCallId)) {

                                $wiraCallId = (string) $wiraCallId;

                                $logData['wira_call_id'] = $wiraCallId;

                                $logData['call_id'] = $wiraCallId;

                                $logData['status'] = 'initiated';

                                $logData['error'] = null;



                                WiraCallHistory::create($logData);

                                $successCount++;
                            } else {

                                $logData['call_id'] = 'wira_' . time() . '_' . rand(1000, 9999);

                                $logData['status'] = 'failed';

                                $logData['error'] = 'Batch item processing failed: ' . ($itemRes['message'] ?? 'No wiraCallId returned');

                                WiraCallHistory::create($logData);

                                $failedCount++;
                            }
                        }
                    } else {

                        // Extract error message from API response

                        $errResp = $response->json();

                        $errMsg = $errResp['message'] ?? 'HTTP ' . $response->status();



                        foreach ($currentLogChunk as $entry) {

                            $logData = $entry['logData'];

                            $logData['call_id'] = 'wira_' . time() . '_' . rand(1000, 9999);

                            $logData['status'] = 'failed';

                            $logData['error'] = 'Batch API error: ' . $errMsg;

                            WiraCallHistory::create($logData);

                            $failedCount++;
                        }
                    }
                } catch (\Exception $e) {

                    foreach ($currentLogChunk as $entry) {

                        $logData = $entry['logData'];

                        $logData['call_id'] = 'wira_' . time() . '_' . rand(1000, 9999);

                        $logData['status'] = 'failed';

                        $logData['error'] = 'Batch exception: ' . $e->getMessage();

                        WiraCallHistory::create($logData);

                        $failedCount++;
                    }
                }
            }
        }



        if (empty($validBatchPayload)) {
            if ($skippedCompletedCount > 0) {
                return response()->json([
                    'success' => false,
                    'is_already_completed' => true,
                    'message' => "Selected candidate(s) ({$skippedCompletedCount}) ki call is position ke liye pehle hi COMPLETE ho chuki hai. Koi nayi call initiate nahi ki gayi.",
                    'skipped_completed' => $skippedCompletedCount,
                ], 422);
            }
            return response()->json([
                'success' => false,
                'message' => 'No valid candidate phone numbers found to initiate calls.',
            ], 422);
        }

        $finalMsg = "Bulk AI Calls Processed via Batch API! Successfully queued: {$successCount}, Failed: {$failedCount}";
        if ($skippedCompletedCount > 0) {
            $finalMsg .= " ({$skippedCompletedCount} candidate(s) skip kiye gaye kyunki unki call is position ke liye pehle hi Complete ho chuki thi).";
        }

        return response()->json([
            'success' => $successCount > 0,
            'message' => $finalMsg,
            'success_count' => $successCount,
            'failed_count' => $failedCount,
            'skipped_completed' => $skippedCompletedCount,
        ]);
    }



    public function getCallDetails($callId)

    {

        $callLog = $this->resolveCallHistory($callId);

        if (! $callLog) {

            return response()->json(['success' => false, 'message' => 'Call log not found locally.'], 404);
        }



        // Sync from Wira API if call is not yet completed OR if detailed screening fields are missing

        if ($callLog->status !== 'completed' || empty($callLog->summary) || empty($callLog->screening_qa) || empty($callLog->clean_transcript)) {

            $this->syncCallStatusFromApi($callLog);

            $callLog->refresh();
        }



        // Format duration into minutes and seconds

        $formattedDuration = '0 sec';

        if ($callLog->duration !== null && $callLog->duration >= 0) {

            $mins = floor($callLog->duration / 60);

            $secs = $callLog->duration % 60;

            $formattedDuration = ($mins > 0 ? "{$mins} min " : '') . "{$secs} sec";
        }

        $callLog->formatted_duration = $formattedDuration;



        // Formatted cost (INR conversion, rate ~₹1.50/min)

        $costInr = $this->calculateCallCostInr($callLog->total_cost, $callLog->duration);

        $callLog->formatted_cost = '₹' . number_format($costInr, 2);



        // Formatted hangup cause label

        $hangupCauseLabels = [

            'conversation_completed' => 'Conversation Completed',

            'candidate_ended_call' => 'Candidate Ended Call',

            'candidate_busy' => 'Candidate Busy',

            'requested_callback' => 'Requested Callback',

            'candidate_not_interested' => 'Not Interested',

            'candidate_already_placed' => 'Already Placed / Employed',

            'call_dropped' => 'Call Dropped',

            'language_barrier' => 'Language Barrier',

            'no_response' => 'No Response',

            'system_ended_call' => 'System Timeout',

            'unknown' => 'Unknown',

        ];

        $callLog->formatted_hangup_cause = $hangupCauseLabels[$callLog->hangup_cause] ?? ucwords(str_replace('_', ' ', $callLog->hangup_cause ?? ''));



        // Check if candidate is already in pipeline

        $alreadyInPipeline = false;

        $targetPositionId = $callLog->position_id ?? ($callLog->callingSheet ? $callLog->callingSheet->position_id : null);

        $targetCandidateId = $callLog->candidate_id ?? ($callLog->callingSheet ? $callLog->callingSheet->id : null);



        if ($targetCandidateId && $targetPositionId) {

            $alreadyInPipeline = \App\Models\Pipeline::where('candidate_id', $targetCandidateId)

                ->where('position_id', $targetPositionId)

                ->exists();
        }

        $callLog->already_in_pipeline = $alreadyInPipeline;

        $callLog->target_position_id = $targetPositionId;

        $callLog->target_candidate_id = $targetCandidateId;



        // Normalize array fields to prevent JS parsing failures

        foreach (['screening_qa', 'transcript', 'clean_transcript', 'screening_questions'] as $jsonField) {

            if (is_string($callLog->$jsonField)) {

                $decoded = json_decode($callLog->$jsonField, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {

                    $callLog->$jsonField = $decoded;
                }
            }
        }

        $callLog->loadMissing(['user.parent', 'user.realparent']);
        $callLog->recruiter_name = $callLog->user ? $callLog->user->name : 'N/A';
        $callLog->manager_name = $callLog->user ? ($callLog->user->realparent ? $callLog->user->realparent->name : ($callLog->user->parent ? $callLog->user->parent->name : 'Admin')) : 'N/A';

        // Second AI call (interview confirmation) shown next to the screening call, never mixed into it
        $callLog->second_call = $this->secondCallDetails($callLog);

        return response()->json([

            'success' => true,

            'data' => $callLog,

        ]);
    }


    public function addToPipeline(Request $request)

    {

        $request->validate([

            'candidate_id' => 'required',

            'position_id' => 'required',

        ]);



        $candidateId = $request->candidate_id;

        $positionId = $request->position_id;



        $existing = \App\Models\Pipeline::where('candidate_id', $candidateId)

            ->where('position_id', $positionId)

            ->first();



        if ($existing) {

            return response()->json([

                'success' => true,

                'message' => 'Candidate is already in the pipeline for this position.',

                'already_added' => true,

            ]);
        }



        $position = Position::findOrFail($positionId);

        $stages = $position->stagesArr;



        $curQuarter = ceil(date('n') / 3);

        $curYear = date('Y');



        // Bypassing Eloquent mass-assignment constraints since $fillable is limited to candidate_id

        $pipe = new \App\Models\Pipeline();

        $pipe->position_id = $positionId;

        $pipe->stage = $stages[0] ?? 'sourcing';

        $pipe->candidate_id = $candidateId;

        $pipe->created_by = Auth::id();

        $pipe->owner = $position->created_by;

        $pipe->cre_quarter = $curQuarter;

        $pipe->cre_quarter_year = $curYear;

        $pipe->software_category = Auth::user()->software_category ?? 'onrole';

        $pipe->matching_percentage = null;

        $pipe->save();



        // Dispatch CandidateBatchHeader job

        \App\Jobs\CandidateBatchHeader::dispatch(

            $pipe->id,

            $pipe->position_id,

            $pipe->candidate_id

        );



        return response()->json([

            'success' => true,

            'message' => 'Candidate successfully added to position pipeline!',

            'already_added' => false,

        ]);
    }


    public function syncSoftwareCategories(Request $request)

    {

        try {

            // 1. Update from positions table where position_id exists

            \Illuminate\Support\Facades\DB::statement("

                UPDATE wira_call_histories w

                INNER JOIN positions p ON w.position_id = p.id

                SET w.software_category = p.software_category

                WHERE p.software_category IS NOT NULL AND p.software_category != ''

            ");



            // 2. Update remaining records from users table where user_id exists

            \Illuminate\Support\Facades\DB::statement("

                UPDATE wira_call_histories w

                INNER JOIN users u ON w.user_id = u.id

                SET w.software_category = u.software_category

                WHERE (w.software_category IS NULL OR w.software_category = '')

                  AND u.software_category IS NOT NULL AND u.software_category != ''

            ");



            // 3. Fallback default to 'onrole' for any leftover NULL records

            \Illuminate\Support\Facades\DB::table('wira_call_histories')

                ->whereNull('software_category')

                ->orWhere('software_category', '')

                ->update(['software_category' => 'onrole']);



            $totalCount = \Illuminate\Support\Facades\DB::table('wira_call_histories')->count();

            $onroleCount = \Illuminate\Support\Facades\DB::table('wira_call_histories')

                ->whereIn('software_category', function_exists('ONROLE_CATEGORY') ? ONROLE_CATEGORY() : ['onrole'])

                ->count();

            $offroleCount = \Illuminate\Support\Facades\DB::table('wira_call_histories')

                ->whereIn('software_category', function_exists('OFFROLE_CATEGORY') ? OFFROLE_CATEGORY() : ['offrole'])

                ->count();



            return response()->json([

                'success' => true,

                'message' => 'Software categories synced successfully for all Wira call histories!',

                'data' => [

                    'total_calls' => $totalCount,

                    'onrole_calls' => $onroleCount,

                    'offrole_calls' => $offroleCount,

                ],

            ]);
        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => 'Error syncing software categories: ' . $e->getMessage(),

            ], 500);
        }
    }


    public function refreshCallStatus($callId)

    {

        $callLog = $this->resolveCallHistory($callId);

        if (! $callLog) {

            return response()->json(['success' => false, 'message' => 'Call log not found.'], 404);
        }



        if ($callLog->status !== 'completed') {

            $this->syncCallStatusFromApi($callLog);

            $callLog->refresh();
        }



        return response()->json([

            'success' => true,

            'status' => $callLog->status,

            'interest' => $callLog->interest,

            'score' => $callLog->score,

        ]);
    }


    public function createCandidateAndAddToPipeline(Request $request)

    {

        $request->validate([

            'position_id' => 'required',

            'name' => 'required|string',

            'mobile' => 'required|string',

            'email' => 'nullable|string',

            'current_title' => 'required|string',

            'total_experience' => 'required',

            'current_salary' => 'required',

            'expected_salary' => 'required',

            'city' => 'nullable|string',

            'call_history_id' => 'nullable',

        ]);



        $position = Position::findOrFail($request->position_id);

        $phone = preg_replace('/[^0-9]/', '', $request->mobile);

        if (strlen($phone) > 10) {

            $phone = substr($phone, -10);
        }



        // Check if candidate with this mobile number already exists in candidates table

        $candidate = Candidate::where('mobile', 'like', "%{$phone}%")->first();



        if (!$candidate) {

            $candidate = new Candidate();

            $candidate->name = $request->name;

            $candidate->mobile = $request->mobile;

            $candidate->email = $request->email ?? ($phone . '@white-force.com');

            $candidate->current_title = $request->current_title;

            $candidate->total_experience = (float) $request->total_experience;

            $candidate->experience = $request->total_experience . ' Years';

            $candidate->current_salary = $request->current_salary;

            $candidate->expected_salary = $request->expected_salary;

            $candidate->current_location = $request->city ?? ($position->city ?? 'N/A');

            $candidate->city = $request->city ?? ($position->city ?? 'N/A');

            $candidate->skills = $request->skills ?? ($position->skill_set ?? $request->current_title);

            $candidate->notice_period = $request->notice_period ?? 'Immediate';

            $candidate->software_category = Auth::user()->software_category ?? 'offrole';

            $candidate->added_from = 'wira_ai_call';

            $candidate->created_by = Auth::id();

            $candidate->is_active = 1;

            $candidate->save();
        }



        // If call_history_id is passed, link it to the newly created / found candidate

        if ($request->filled('call_history_id')) {

            $callLog = WiraCallHistory::find($request->call_history_id);

            if ($callLog) {

                $callLog->candidate_id = $candidate->id;

                $callLog->save();
            }
        }



        // Check if candidate is already in the pipeline for this position

        $existing = \App\Models\Pipeline::where('candidate_id', $candidate->id)

            ->where('position_id', $position->id)

            ->first();



        if ($existing) {

            return response()->json([

                'success' => true,

                'message' => 'Candidate created/found and is already in the pipeline for this position.',

                'candidate_id' => $candidate->id,

                'already_added' => true,

            ]);
        }



        $stages = $position->stagesArr;

        $curQuarter = ceil(date('n') / 3);

        $curYear = date('Y');



        $pipe = new \App\Models\Pipeline();

        $pipe->position_id = $position->id;

        $pipe->stage = $stages[0] ?? 'sourcing';

        $pipe->candidate_id = $candidate->id;

        $pipe->created_by = Auth::id();

        $pipe->owner = $position->created_by;

        $pipe->cre_quarter = $curQuarter;

        $pipe->cre_quarter_year = $curYear;

        $pipe->software_category = Auth::user()->software_category ?? 'offrole';

        $pipe->matching_percentage = null;

        $pipe->save();



        // Dispatch CandidateBatchHeader job

        \App\Jobs\CandidateBatchHeader::dispatch(

            $pipe->id,

            $pipe->position_id,

            $pipe->candidate_id

        );



        return response()->json([

            'success' => true,

            'message' => 'Candidate profile created and added to pipeline successfully!',

            'candidate_id' => $candidate->id,

        ]);
    }


    private function wiraReportViewerScope(): array
    {
        return [[\App\Services\WiraReportScope::category()], \App\Services\WiraReportScope::teamUserIds()];
    }

    // Own software category + user hierarchy
    private function applyWiraReportUserScope($query, array $childUsers): void
    {
        \App\Services\WiraReportScope::apply($query, $childUsers);
    }

    private function secondCallDetails(WiraCallHistory $callLog): ?array
    {
        $conf = $callLog->interviewConfirmation()->first();
        if (! $conf) {
            return null;
        }

        $service = app(\App\Services\WiraInterviewConfirmationService::class);
        $toIst = function ($time) {
            return $time ? $time->copy()->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : null;
        };
        $initiatedBy = $conf->initiated_by ? User::where('id', $conf->initiated_by)->value('name') : null;

        return [
            'status' => $conf->status,
            'source' => $conf->source,
            'initiated_by' => $initiatedBy,
            'outcome' => $conf->outcome,
            'interview_day' => $conf->interview_day,
            'rescheduled_to' => $conf->rescheduled_to,
            'decline_reason' => $conf->decline_reason,
            'concern' => $conf->concern,
            'referral' => $conf->referral,
            'summary' => $conf->summary,
            'recording_url' => $conf->recording_url,
            'transcript' => $conf->transcript,
            'duration' => $conf->duration,
            'attempts' => $conf->attempts,
            'attempt_log' => $conf->attempt_log,
            'exclusion' => in_array($conf->status, ['skipped', 'failed']) ? $service->exclusionLabel($conf->exclusion_reason) : null,
            'scheduled_at' => $toIst($conf->scheduled_at),
            'last_attempt_at' => $toIst($conf->last_attempt_at),
            'completed_at' => $toIst($conf->completed_at),
        ];
    }

    /**
     * Send the second AI call (interview confirmation) now for candidates selected in the WIRA report.
     */
    public function sendSecondCall(Request $request, \App\Services\WiraInterviewConfirmationService $service)
    {
        $request->validate([
            'ids' => 'required|array|min:1|max:200',
            'ids.*' => 'integer',
        ]);

        if (! config('services.wira.api_key')) {
            return response()->json(['success' => false, 'message' => 'WIRA API key is not configured (WIRA_AI_API_KEY).'], 422);
        }

        [$allowedCategories, $childUsers] = $this->wiraReportViewerScope();
        $calls = WiraCallHistory::with('interviewConfirmation')
            ->whereIn('id', array_unique($request->ids))
            ->whereIn('software_category', $allowedCategories);
        $this->applyWiraReportUserScope($calls, $childUsers);
        $calls = $calls->get();

        $result = $service->sendManually($calls, (int) Auth::id());

        $notVisible = count(array_unique($request->ids)) - $calls->count();
        if ($notVisible > 0) {
            $result['skipped']['not_visible'] = $notVisible;
        }

        $parts = [];
        if ($result['dialled']) {
            $parts[] = "{$result['dialled']} call(s) started";
        }
        if ($result['scheduled']) {
            $parts[] = $result['next_window']
                ? "{$result['scheduled']} scheduled for {$result['next_window']} (calls run 10:00 AM – 7:00 PM)"
                : "{$result['scheduled']} will be retried shortly";
        }
        $skippedLabels = [];
        foreach ($result['skipped'] as $code => $count) {
            $label = $code === 'not_visible' ? 'Not in your report' : $service->exclusionLabel($code);
            $skippedLabels[] = "{$label}: {$count}";
        }
        if ($skippedLabels) {
            $parts[] = 'Not sent – ' . implode(', ', $skippedLabels);
        }
        if (! empty($result['errors'])) {
            $parts[] = 'WIRA said: ' . implode(' | ', array_unique(array_filter($result['errors'])));
        }

        return response()->json([
            'success' => ($result['dialled'] + $result['scheduled']) > 0,
            'message' => $parts ? implode('. ', $parts) . '.' : 'Nothing to send.',
            'result' => $result,
        ]);
    }

    public function reportPage(Request $request)
    {
        $value = Auth::user()->software_category;
        [$allowedCategories, $childUsers] = $this->wiraReportViewerScope();
        $baseQuery = WiraCallHistory::query();
        $this->applyWiraReportUserScope($baseQuery, $childUsers);

        if ($request->filled('user_id')) {
            $baseQuery->where('user_id', $request->user_id);
        } elseif ($request->filled('parent_id')) {
            $parentObj = User::find($request->parent_id);
            if ($parentObj) {
                $parentChildIds = $parentObj->descendantIds();
                array_unshift($parentChildIds, (int) $parentObj->id);
                $baseQuery->whereIn('user_id', $parentChildIds);
            }
        }

        if ($request->filled('candidate_coming_from')) {
            $baseQuery->whereHas('candidate', function ($q) {
                $q->where('added_from', 'self');
            });
        }

        if ($request->position_id) {
            $baseQuery->where(function ($q) use ($request) {
                $q->where('position_id', $request->position_id)
                    ->orWhereHas('callingSheet', function ($sq) use ($request) {
                        $sq->where('position_id', $request->position_id);
                    });
            });
        }

        // Client-Wise Filter
        if ($request->filled('client_id')) {
            $clientPosIds = Position::where('client_id', $request->client_id)->pluck('id')->toArray();
            $baseQuery->where(function ($q) use ($clientPosIds) {
                $q->whereIn('position_id', $clientPosIds)
                    ->orWhereHas('callingSheet', function ($sq) use ($clientPosIds) {
                        $sq->whereIn('position_id', $clientPosIds);
                    });
            });
        }

        if ($request->start_date && $request->end_date) {
            $baseQuery->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        }

        $query = (clone $baseQuery)->with(['user.parent', 'user.realparent', 'callingSheet', 'candidate', 'position.findClientGet', 'interviewConfirmation']);

        $secondCallService = app(\App\Services\WiraInterviewConfirmationService::class);
        if ($request->filled('second_call')) {
            $secondCallService->applyReportFilter($query, $request->second_call);
        }

        if ($request->status) {
            $statusVal = strtolower(trim($request->status));
            if ($statusVal === 'busy') {
                $query->where(function ($q) {
                    $q->where('status', 'busy')
                        ->orWhere('hangup_cause', 'candidate_busy');
                });
            } elseif (in_array($statusVal, ['no_answer', 'no-answer'])) {
                $query->where(function ($q) {
                    $q->whereIn('status', ['no_answer', 'no-answer', 'no_response'])
                        ->orWhereIn('hangup_cause', ['no_answer', 'no_response']);
                });
            } elseif (in_array($statusVal, ['in_progress', 'in-progress'])) {
                $query->whereIn('status', ['in_progress', 'in-progress', 'finalizing']);
            } elseif ($statusVal === 'failed') {
                $query->whereIn('status', ['failed', 'canceled']);
            } else {
                $query->where('status', $statusVal);
            }
        }

        // Unified Candidate Interest Filter
        $interestFilter = $request->interest ?: $request->job_interest;
        if (!empty($interestFilter)) {
            $intVal = strtoupper(trim($interestFilter));
            $onroleCats = function_exists('ONROLE_CATEGORY') ? ONROLE_CATEGORY() : ['onrole', 'franchise-onrole', 'onrole-franchise'];

            if (in_array($intVal, ['INTERESTED', 'HIGH', 'HI', 'H', 'MED', 'MEDIUM', 'M'])) {
                $query->where('status', 'completed')
                    ->where('duration', '>=', 20)
                    ->whereNotIn('hangup_cause', ['no_response', 'no_answer', 'candidate_busy', 'busy', 'language_barrier', 'candidate_not_interested']);

                $query->where(function ($q) {
                    $q->whereNull('job_interest')
                        ->orWhereNotIn('job_interest', ['LOW', 'Low', 'NOT_INTERESTED']);
                })->where(function ($q) {
                    $q->whereNull('interest')
                        ->orWhereNotIn('interest', ['LOW', 'Low', 'NOT_INTERESTED']);
                });

                if ($intVal === 'INTERESTED') {
                    $query->where(function ($q) {
                        $q->whereIn('job_interest', ['HIGH', 'MED', 'MEDIUM', 'High', 'Medium', 'Med'])
                            ->orWhere(function ($sq) {
                                $sq->whereNull('job_interest')
                                    ->whereIn('interest', ['HIGH', 'MED', 'MEDIUM', 'High', 'Medium', 'Med']);
                            });
                    });
                } elseif (in_array($intVal, ['HIGH', 'HI', 'H'])) {
                    $query->where(function ($q) {
                        $q->whereIn('job_interest', ['HIGH', 'High', 'HI', 'H'])
                            ->orWhere(function ($sq) {
                                $sq->whereNull('job_interest')
                                    ->whereIn('interest', ['HIGH', 'High', 'HI', 'H']);
                            });
                    });
                } elseif (in_array($intVal, ['MED', 'MEDIUM', 'M'])) {
                    $query->where(function ($q) {
                        $q->whereIn('job_interest', ['MED', 'MEDIUM', 'Med', 'Medium'])
                            ->orWhere(function ($sq) {
                                $sq->whereNull('job_interest')
                                    ->whereIn('interest', ['MED', 'MEDIUM', 'Med', 'Medium']);
                            });
                    });
                }

                $query->where(function ($q) use ($onroleCats) {
                    $q->where(function ($sq) use ($onroleCats) {
                        $sq->whereIn('software_category', $onroleCats)
                            ->whereNotNull('score')
                            ->where('score', '>=', 50);
                    })->orWhere(function ($sq) use ($onroleCats) {
                        $sq->whereNotIn('software_category', $onroleCats)
                            ->orWhereNull('software_category');
                    });
                });
            } elseif (in_array($intVal, ['LOW', 'LO', 'L', 'NOT_INTERESTED'])) {
                $query->where(function ($q) {
                    $q->whereIn('job_interest', ['LOW', 'Low', 'LO', 'L', 'NOT_INTERESTED'])
                        ->orWhereIn('interest', ['LOW', 'Low', 'LO', 'L', 'NOT_INTERESTED'])
                        ->orWhere('hangup_cause', 'candidate_not_interested')
                        ->orWhere(function ($sq) {
                            $sq->whereNotNull('score')
                                ->where('score', '<', 50);
                        });
                });
            } else {
                $query->where(function ($q) use ($intVal) {
                    $q->where('job_interest', $intVal)
                        ->orWhere('interest', $intVal);
                });
            }
        }

        if ($request->hangup_cause) {
            $query->where('hangup_cause', $request->hangup_cause);
        }

        if ($request->language) {
            $query->where('language', $request->language);
        }

        if ($request->filled('score_min')) {
            $query->where('score', '>=', (int) $request->score_min);
        }

        // Pipeline Stage / Status Filter
        if ($request->filled('pipeline_stage')) {
            $stageFilter = strtolower(trim($request->pipeline_stage));
            if ($stageFilter === 'in_pipeline') {
                $query->whereExists(function ($sq) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id');
                });
            } elseif ($stageFilter === 'not_in_pipeline') {
                $query->whereNotExists(function ($sq) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id');
                });
            } else {
                $query->whereExists(function ($sq) use ($stageFilter) {
                    $sq->select(\Illuminate\Support\Facades\DB::raw(1))
                        ->from('pipelines')
                        ->whereRaw('pipelines.candidate_id = wira_call_histories.candidate_id')
                        ->whereRaw('pipelines.position_id = wira_call_histories.position_id')
                        ->where('pipelines.stage', $stageFilter);
                });
            }
        }



        $reports = $query->orderBy('id', 'desc')->paginate(20);

        // Standard Pipeline Stages List
        $pipelineStages = [
            'in_pipeline' => 'In Pipeline (All)',
            'not_in_pipeline' => 'Not in Pipeline',
            'sourcing' => 'Sourcing',
            'telephonic' => 'Telephonic Interview',
            'f2f' => 'F2F / Video Interview',
            'hold' => 'On Hold',
            'hot' => 'Hot Candidate',
            'selected' => 'Selected',
            'offered' => 'Offered',
            'joined' => 'Joined',
            'rejected' => 'Rejected',
            'backout' => 'Backout',
            'not_attend' => 'Did Not Attend',
        ];

        // 3. Metrics & Performance Aggregation (Cached 180s for massive speedup)
        $summaryCacheKey = 'wira_rep_summary_' . md5(json_encode([
            'auth_id' => Auth::id(),
            'role' => Auth::user()->role,
            'cat' => $request->software_category,
            'allowed_cats' => $allowedCategories,
            'child_users' => $childUsers,
            'pid' => $request->parent_id,
            'uid' => $request->user_id,
            'pos' => $request->position_id,
            'client' => $request->client_id,
            'start' => $request->start_date,
            'end' => $request->end_date,
            'stage' => $request->pipeline_stage,
        ]));

        $summaryData = \Illuminate\Support\Facades\Cache::remember($summaryCacheKey, 180, function () use ($baseQuery, $request, $pipelineStages, $allowedCategories) {
            $allFiltered = (clone $baseQuery)->setEagerLoads([])
                ->select('id', 'user_id', 'software_category', 'candidate_id', 'position_id', 'status', 'hangup_cause', 'interest', 'job_interest', 'score', 'duration', 'total_cost')
                ->get();

            $candIds = $allFiltered->pluck('candidate_id')->filter()->unique()->values()->toArray();
            $existingPipelineMap = [];
            // Chunked: one whereIn over all candidates exceeds MySQL's 65,535 placeholder limit (General error 1390)
            foreach (array_chunk($candIds, 5000) as $candChunk) {
                $pipes = \App\Models\Pipeline::whereIn('candidate_id', $candChunk)
                    ->select('candidate_id', 'position_id', 'stage')
                    ->get();
                foreach ($pipes as $p) {
                    $existingPipelineMap[$p->candidate_id . '_' . $p->position_id] = $p->stage ?? 'sourcing';
                }
            }

            $userIds = $allFiltered->pluck('user_id')->filter()->unique()->values()->toArray();
            $cachedUsers = !empty($userIds) ? User::whereIn('id', $userIds)->select('id', 'name', 'role')->get()->keyBy('id') : collect([]);

            $onroleCats = function_exists('ONROLE_CATEGORY') ? array_flip(ONROLE_CATEGORY()) : ['onrole' => 1, 'franchise-onrole' => 1, 'onrole-franchise' => 1];

            $userStats = [];
            $catStats = [];
            $globalStats = [
                'total' => 0,
                'completed' => 0,
                'busy' => 0,
                'no_answer' => 0,
                'initiated' => 0,
                'in_progress' => 0,
                'failed' => 0,
                'interested' => 0,
                'interested_high' => 0,
                'interested_med' => 0,
                'interested_low' => 0,
                'in_pipeline' => 0,
                'total_sec' => 0,
                'total_cost_inr' => 0,
                'score_sum' => 0,
                'score_cnt' => 0,
            ];

            $stageFilter = strtolower(trim($request->pipeline_stage ?? ''));
            $stageFilteredCount = 0;

            foreach ($allFiltered as $item) {
                $uid = $item->user_id ?? 0;
                $cat = $item->software_category ?? 'onrole';
                $uKey = $uid . '_' . $cat;

                if (!isset($userStats[$uKey])) {
                    $userStats[$uKey] = [
                        'user_id' => $uid,
                        'software_category' => $cat,
                        'total_calls' => 0,
                        'completed' => 0,
                        'interested_count' => 0,
                        'interested_high' => 0,
                        'interested_med' => 0,
                        'in_pipeline' => 0,
                        'busy_count' => 0,
                        'failed_count' => 0,
                        'score_sum' => 0,
                        'score_cnt' => 0,
                        'total_duration_sec' => 0,
                        'total_cost_inr' => 0,
                    ];
                }
                if (!isset($catStats[$cat])) {
                    $catStats[$cat] = [
                        'category' => $cat,
                        'total_calls' => 0,
                        'completed' => 0,
                        'interested_count' => 0,
                        'busy_count' => 0,
                        'failed_count' => 0,
                        'score_sum' => 0,
                        'score_cnt' => 0,
                        'total_duration_sec' => 0,
                        'total_cost_inr' => 0,
                    ];
                }

                $st = $item->status ?? '';
                $dur = (int)($item->duration ?? 0);
                $cost = $this->calculateCallCostInr($item->total_cost, $dur);
                $score = $item->score;

                $pipeKey = ($item->candidate_id ?? 0) . '_' . ($item->position_id ?? 0);
                $inPipe = isset($existingPipelineMap[$pipeKey]);
                $pipeStage = $existingPipelineMap[$pipeKey] ?? null;

                if (!empty($stageFilter)) {
                    if ($stageFilter === 'in_pipeline' && $inPipe) $stageFilteredCount++;
                    elseif ($stageFilter === 'not_in_pipeline' && !$inPipe) $stageFilteredCount++;
                    elseif (strtolower(trim($pipeStage ?? '')) === $stageFilter) $stageFilteredCount++;
                }

                $isCompleted = ($st === 'completed');
                $isBusy = ($st === 'busy' || ($item->hangup_cause ?? '') === 'candidate_busy');
                $isNoAnswer = ($st === 'no_answer');
                $isInitiated = ($st === 'initiated');
                $isInProgress = ($st === 'in_progress' || $st === 'finalizing');
                $isFailed = ($st === 'failed' || $st === 'canceled');
                if (!$isCompleted && !$isBusy && !$isNoAnswer && !$isInitiated && !$isInProgress && !$isFailed) {
                    $isFailed = true;
                }

                $hangup = strtolower(trim($item->hangup_cause ?? ''));
                $jInt = strtoupper(trim($item->job_interest ?? ''));
                $cInt = strtoupper(trim($item->interest ?? ''));
                $isCatOnrole = isset($onroleCats[strtolower(trim($cat))]);

                $isInterestedAny = false;
                $isInterestedHigh = false;
                $isInterestedMed = false;
                $isInterestedLow = false;

                if (
                    $isCompleted && $dur >= 20 && !in_array($hangup, ['no_response', 'no_answer', 'candidate_busy', 'busy', 'language_barrier', 'candidate_not_interested'])
                    && !in_array($jInt, ['LOW', 'NOT_INTERESTED']) && !in_array($cInt, ['LOW', 'NOT_INTERESTED'])
                ) {

                    $high = ($jInt === 'HIGH' || ($jInt === '' && $cInt === 'HIGH'));
                    $med = (in_array($jInt, ['MED', 'MEDIUM']) || ($jInt === '' && in_array($cInt, ['MED', 'MEDIUM'])));
                    $scoreOk = (!$isCatOnrole || ($score !== null && (int)$score >= 50));

                    if ($scoreOk) {
                        if ($high) {
                            $isInterestedHigh = true;
                            $isInterestedAny = true;
                        } elseif ($med) {
                            $isInterestedMed = true;
                            $isInterestedAny = true;
                        }
                    }
                }

                if (
                    in_array($jInt, ['LOW', 'NOT_INTERESTED']) || in_array($cInt, ['LOW', 'NOT_INTERESTED'])
                    || in_array($hangup, ['candidate_not_interested', 'language_barrier', 'no_response'])
                    || ($isCatOnrole && $score !== null && (int)$score < 50)
                ) {
                    $isInterestedLow = true;
                }

                $userStats[$uKey]['total_calls']++;
                $catStats[$cat]['total_calls']++;
                $globalStats['total']++;
                $globalStats['total_sec'] += $dur;
                $globalStats['total_cost_inr'] += $cost;

                if ($score !== null) {
                    $sc = (float)$score;
                    $userStats[$uKey]['score_sum'] += $sc;
                    $userStats[$uKey]['score_cnt']++;
                    $catStats[$cat]['score_sum'] += $sc;
                    $catStats[$cat]['score_cnt']++;
                    $globalStats['score_sum'] += $sc;
                    $globalStats['score_cnt']++;
                }

                $userStats[$uKey]['total_duration_sec'] += $dur;
                $userStats[$uKey]['total_cost_inr'] += $cost;
                $catStats[$cat]['total_duration_sec'] += $dur;
                $catStats[$cat]['total_cost_inr'] += $cost;

                if ($isCompleted) {
                    $userStats[$uKey]['completed']++;
                    $catStats[$cat]['completed']++;
                    $globalStats['completed']++;
                }
                if ($isBusy) {
                    $userStats[$uKey]['busy_count']++;
                    $catStats[$cat]['busy_count']++;
                    $globalStats['busy']++;
                }
                if ($isNoAnswer) $globalStats['no_answer']++;
                if ($isInitiated) $globalStats['initiated']++;
                if ($isInProgress) $globalStats['in_progress']++;
                if ($isFailed) {
                    $userStats[$uKey]['failed_count']++;
                    $catStats[$cat]['failed_count']++;
                    $globalStats['failed']++;
                }
                if ($inPipe) {
                    $userStats[$uKey]['in_pipeline']++;
                    $globalStats['in_pipeline']++;
                }
                if ($isInterestedAny) {
                    $userStats[$uKey]['interested_count']++;
                    $catStats[$cat]['interested_count']++;
                    $globalStats['interested']++;
                }
                if ($isInterestedHigh) $userStats[$uKey]['interested_high']++;
                if ($isInterestedMed) $userStats[$uKey]['interested_med']++;
                if ($isInterestedHigh) $globalStats['interested_high']++;
                if ($isInterestedMed) $globalStats['interested_med']++;
                if ($isInterestedLow) $globalStats['interested_low']++;
            }

            // User Summary
            $userSummaryList = [];
            foreach ($userStats as $u) {
                $uObj = $cachedUsers->get($u['user_id']);
                $userSummaryList[] = [
                    'user_id' => $u['user_id'],
                    'user_name' => $uObj->name ?? 'Unknown User',
                    'user_role' => $uObj->role ?? 'Recruiter',
                    'software_category' => $u['software_category'],
                    'total_calls' => $u['total_calls'],
                    'completed' => $u['completed'],
                    'interested_count' => $u['interested_count'],
                    'interested_high' => $u['interested_high'],
                    'interested_med' => $u['interested_med'],
                    'in_pipeline' => $u['in_pipeline'],
                    'busy_count' => $u['busy_count'],
                    'failed_count' => $u['failed_count'],
                    'avg_score' => $u['score_cnt'] > 0 ? round($u['score_sum'] / $u['score_cnt']) : 0,
                    'total_duration_sec' => $u['total_duration_sec'],
                    'total_duration_min' => round($u['total_duration_sec'] / 60, 1),
                    'total_cost' => number_format($u['total_cost_inr'], 2),
                ];
            }
            usort($userSummaryList, function ($a, $b) {
                return $b['total_calls'] <=> $a['total_calls'];
            });

            // Category Summary
            $catSummaryList = [];
            foreach ($catStats as $c) {
                $catSummaryList[] = [
                    'category' => $c['category'],
                    'total_calls' => $c['total_calls'],
                    'completed' => $c['completed'],
                    'interested_count' => $c['interested_count'],
                    'busy_count' => $c['busy_count'],
                    'failed_count' => $c['failed_count'],
                    'avg_score' => $c['score_cnt'] > 0 ? round($c['score_sum'] / $c['score_cnt']) : 0,
                    'total_duration_sec' => $c['total_duration_sec'],
                    'total_duration_min' => round($c['total_duration_sec'] / 60, 1),
                    'total_cost' => number_format($c['total_cost_inr'], 2),
                ];
            }

            // Pipeline Label & Card Count
            if (!empty($stageFilter)) {
                if ($stageFilter === 'in_pipeline') {
                    $pipelineCount = $globalStats['in_pipeline'];
                    $pipelineLabel = 'In Pipeline (All)';
                } elseif ($stageFilter === 'not_in_pipeline') {
                    $pipelineCount = $globalStats['total'] - $globalStats['in_pipeline'];
                    $pipelineLabel = 'Not in Pipeline';
                } else {
                    $pipelineCount = $stageFilteredCount;
                    $pipelineLabel = ($pipelineStages[$stageFilter] ?? ucfirst($stageFilter)) . ' (Pipeline)';
                }
            } else {
                $pipelineCount = $globalStats['in_pipeline'];
                $pipelineLabel = 'Add to Pipeline';
            }

            return [
                'userSummary' => collect($userSummaryList),
                'categorySummary' => collect($catSummaryList),
                'globalStats' => $globalStats,
                'pipelineLabel' => $pipelineLabel,
                'pipelineCount' => $pipelineCount,
                'secondCall' => app(\App\Services\WiraInterviewConfirmationService::class)->reportSummary($baseQuery),
            ];
        });

        $userSummary = $summaryData['userSummary'];
        $categorySummary = $summaryData['categorySummary'];
        $globalStats = $summaryData['globalStats'];

        $hasActiveDrillDownFilters = !empty($request->pipeline_stage)
            || !empty($request->status)
            || !empty($request->interest)
            || !empty($request->job_interest)
            || $request->filled('score_min')
            || $request->filled('score_max')
            || !empty($request->hangup_cause)
            || !empty($request->language)
            || !empty($request->second_call);

        $secondCall = $summaryData['secondCall'] ?? null;

        $metrics = [
            'total' => $globalStats['total'],
            'filtered_total' => $reports->total(),
            'has_active_filters' => $hasActiveDrillDownFilters,
            'completed' => $globalStats['completed'],
            'busy' => $globalStats['busy'],
            'no_answer' => $globalStats['no_answer'],
            'failed' => $globalStats['failed'],
            'initiated' => $globalStats['initiated'],
            'in_progress' => $globalStats['in_progress'],
            'interested' => $globalStats['interested'],
            'interested_high' => $globalStats['interested_high'],
            'interested_med' => $globalStats['interested_med'],
            'interested_low' => $globalStats['interested_low'],
            'in_pipeline' => $globalStats['in_pipeline'],
            'pipeline_card_label' => $summaryData['pipelineLabel'],
            'pipeline_card_count' => $summaryData['pipelineCount'],
            'avg_score' => $globalStats['score_cnt'] > 0 ? round($globalStats['score_sum'] / $globalStats['score_cnt']) : 0,
            'total_duration_sec' => $globalStats['total_sec'],
            'total_duration_min' => round($globalStats['total_sec'] / 60, 1),
            'total_cost' => number_format($globalStats['total_cost_inr'], 2),
        ];

        // Preload pipeline records and exact stages for the current page
        $pageCandIds = [];
        foreach ($reports as $item) {
            $cId = $item->candidate_id ?? ($item->callingSheet ? $item->callingSheet->id : null);
            if (!empty($cId)) {
                $pageCandIds[] = $cId;
            }
        }
        $pageCandIds = array_values(array_unique($pageCandIds));

        $pagePipesMap = [];
        if (!empty($pageCandIds)) {
            $pagePipes = \App\Models\Pipeline::whereIn('candidate_id', $pageCandIds)
                ->select('id', 'candidate_id', 'position_id', 'stage', 'created_at')
                ->get();
            foreach ($pagePipes as $pp) {
                $pagePipesMap[$pp->candidate_id . '_' . $pp->position_id] = $pp;
            }
        }

        foreach ($reports as $item) {
            $candId = $item->candidate_id ?? ($item->callingSheet ? $item->callingSheet->id : null);
            $posId = $item->position_id ?? ($item->callingSheet ? $item->callingSheet->position_id : null);
            $key = ($candId ?? 0) . '_' . ($posId ?? 0);
            $item->pipeline_record = $pagePipesMap[$key] ?? null;
            $item->pipeline_stage = $item->pipeline_record ? ($item->pipeline_record->stage ?? 'sourcing') : null;
        }

        // Dropdowns Caching (1 hour cache)
        $dropdownCacheKey = 'wira_rep_dropdowns_' . md5(json_encode([
            'cat' => $allowedCategories,
            'child_users' => $childUsers,
            'role' => Auth::user()->role,
        ]));

        $dropdownData = \Illuminate\Support\Facades\Cache::remember($dropdownCacheKey, 3600, function () use ($allowedCategories, $childUsers) {
            $initiatedUserIds = WiraCallHistory::whereIn('software_category', $allowedCategories)->pluck('user_id')->unique()->toArray();
            $usersQuery = User::whereIn('software_category', $allowedCategories);
            if (!in_array(Auth::user()->role ?? '', ['admin', 'superadmin'])) {
                $usersQuery->whereIn('id', $childUsers);
            }
            $users = $usersQuery->where(function ($q) use ($initiatedUserIds) {
                $q->where('is_wira_call_allowed', 1)
                    ->orWhereIn('id', $initiatedUserIds);
            })
                ->orderBy('name', 'asc')
                ->get(['id', 'name']);

            $initiatedPosIds = WiraCallHistory::whereIn('software_category', $allowedCategories)->whereNotNull('position_id')->pluck('position_id')->unique()->toArray();
            $allPosIds = array_filter(array_unique($initiatedPosIds));

            $positions = Position::whereIn('software_category', $allowedCategories);
            if (count($allPosIds) > 0) {
                $positions->whereIn('id', $allPosIds);
            } else {
                $positions->whereIn('created_by', $childUsers);
            }
            $positions = $positions->with('findClientGet')->orderBy('position_name', 'asc')->get(['id', 'position_name', 'client_id']);

            $clients = [];
            foreach ($positions as $p) {
                if ($p->findClientGet) {
                    $clients[$p->findClientGet->id] = $p->findClientGet->client_name ?? ($p->findClientGet->name ?? ('Client #' . $p->findClientGet->id));
                }
            }
            asort($clients);

            return compact('users', 'positions', 'clients');
        });

        $users = $dropdownData['users'];
        $positions = $dropdownData['positions'];
        $clients = $dropdownData['clients'];

        $allParents = function_exists('getAllParentRollWise') ? getAllParentRollWise() : [];

        $preloadedChildren = [];

        if ($request->filled('parent_id') && function_exists('getAllChildrenRollWise')) {
            $preloadedChildren = getAllChildrenRollWise($request->parent_id);
        }

        $authUser = Auth::user();
        $fusersQuery = User::where('is_active', 1)->where('software_category', $authUser->software_category);
        if ($authUser->software_category == 'partner') {
            $fusersQuery->where('id', $authUser->id);
        } elseif ($authUser->role !== 'admin') {
            $fusersQuery->whereIn('id', $this->getRoleWiseTeamIds($authUser));
        }

        $fusers = $fusersQuery->orderBy('name', 'asc')->get(['id', 'name']);

        if (in_array(Auth::user()->software_category, ['franchise-onrole', 'onrole-franchise', 'partner'])) {
            return view('partner.reports.wira_report', compact('fusers', 'reports', 'users', 'positions', 'clients', 'pipelineStages', 'metrics', 'userSummary', 'categorySummary', 'allParents', 'preloadedChildren', 'secondCall', 'secondCallService'));
        }

        return view('reports.wira_report', compact('fusers', 'reports', 'users', 'positions', 'clients', 'pipelineStages', 'metrics', 'userSummary', 'categorySummary', 'allParents', 'preloadedChildren', 'secondCall', 'secondCallService'));
    }

    private function getRoleWiseTeamIds($authUser)
    {
        if ($authUser->role === 'assistant_manager') {
            $manager = getParent($authUser->id, 1);
            return array_values(array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]));
        }

        if ($authUser->role === 'talent_acquisition') {
            $manager = getParent($authUser->id, 2);
            return array_values(array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]));
        }

        if ($authUser->role === 'manager') {
            return array_values(array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]));
        }

        return array_values(array_unique([$authUser->id, ...$authUser->descendantIds()]));
    }


    public function exportInterestedCandidates(Request $request)
    {
        @set_time_limit(300);
        @ini_set('max_execution_time', '300');

        $startDate = $request->start_date ?: date('Y-m-d');
        $endDate = $request->end_date ?: date('Y-m-d');
        $filename = "Wira_AI_Interested_Candidates_{$startDate}_to_{$endDate}.xlsx";

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\WiraInterestedCandidateExport($request),
            $filename
        );
    }


    public function syncRealtimeApiHistory(Request $request)
    {
        @set_time_limit(180);
        @ini_set('max_execution_time', '180');

        try {
            $apiKey = env('API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');
            $apiUrl = 'https://astro-buddy.in/AI/candidates-with-calls';

            $filters = [];
            if ($request->filled('start_date') && $request->filled('end_date')) {
                $filters['callCreatedStart'] = $request->start_date . 'T00:00:00.000Z';
                $filters['callCreatedEnd'] = $request->end_date . 'T23:59:59.000Z';
            } elseif ($request->filled('start_date')) {
                $filters['callCreatedStart'] = $request->start_date . 'T00:00:00.000Z';
            } else {
                $filters['callCreatedStart'] = now()->subDays(2)->startOfDay()->toIso8601ZuluString();
            }

            if ($request->filled('status')) {
                $filters['status'] = $request->status;
            }

            $syncedCount = 0;
            // Default max pages to 3 for snappy web response (~1-2 seconds)
            $maxPages = (int) ($request->maxPages ?? 3);
            $lastAnalysis = [];

            for ($page = 1; $page <= $maxPages; $page++) {
                $response = Http::withoutVerifying()
                    ->timeout(20)
                    ->connectTimeout(5)
                    ->withHeaders([
                        'User-Agent' => 'WhiteForce-WiraAI/2.0',
                        'Content-Type' => 'application/json',
                        'x-api-key' => $apiKey,
                    ])
                    ->post($apiUrl, [
                        'pageNo' => $page,
                        'perPage' => 100,
                        'filters' => $filters
                    ]);

                if (! $response->successful()) {
                    break;
                }

                $data = $response->json();
                if (empty($data['success'])) {
                    break;
                }

                $candidates = $data['data']['candidates'] ?? [];
                if (empty($candidates)) {
                    break;
                }

                if (! empty($data['data']['analysis'])) {
                    $lastAnalysis = $data['data']['analysis'];
                }

                // 1. Batch collect all Call IDs, numeric IDs, and Recruiter IDs in this page
                $callIds = [];
                $numIds = [];
                $recruiterIds = [];

                foreach ($candidates as $cand) {
                    if (!empty($cand['candidateData']['recruiter_id'])) {
                        $recruiterIds[] = (int) $cand['candidateData']['recruiter_id'];
                    }
                    foreach ($cand['calls'] ?? [] as $call) {
                        if (!empty($call['callId'])) $callIds[] = (string) $call['callId'];
                        if (!empty($call['id'])) $numIds[] = (string) $call['id'];
                    }
                }

                // 2. Batch fetch existing records in 1 query
                $existing = WiraCallHistory::where(function ($q) use ($callIds, $numIds) {
                    if (!empty($callIds)) $q->whereIn('call_id', $callIds);
                    if (!empty($numIds)) $q->orWhereIn('wira_call_id', $numIds);
                })->get();

                $recordMap = [];
                foreach ($existing as $rec) {
                    if (!empty($rec->call_id)) $recordMap['call_' . $rec->call_id] = $rec;
                    if (!empty($rec->wira_call_id)) $recordMap['num_' . $rec->wira_call_id] = $rec;
                }

                // 3. Batch fetch recruiters in 1 query
                $recruiterCategoryMap = [];
                if (!empty($recruiterIds)) {
                    $recruiterCategoryMap = User::whereIn('id', array_unique($recruiterIds))
                        ->pluck('software_category', 'id')
                        ->toArray();
                }

                // 4. Process candidates and calls in-memory
                foreach ($candidates as $cand) {
                    $rawPhone = preg_replace('/[^0-9]/', '', $cand['phone'] ?? '');
                    $calls = $cand['calls'] ?? [];

                    foreach ($calls as $call) {
                        $callId = $call['callId'] ?? null;
                        $callNumericId = $call['id'] ?? null;
                        if (! $callId && ! $callNumericId) continue;
                        // Only screening calls belong here: 2nd calls live in wira_interview_confirmations,
                        // payroll / reminder calls of the same WIRA account are not recruitment screening calls
                        if (! empty($call['type']) && $call['type'] !== \App\Services\WiraInterviewConfirmationService::SCREENING_TYPE) continue;

                        $historyRecord = null;
                        if ($callId && isset($recordMap['call_' . $callId])) {
                            $historyRecord = $recordMap['call_' . $callId];
                        } elseif ($callNumericId && isset($recordMap['num_' . $callNumericId])) {
                            $historyRecord = $recordMap['num_' . $callNumericId];
                        }

                        if (!$historyRecord) {
                            $candData = $cand['candidateData'] ?? [];
                            $recruiterId = $candData['recruiter_id'] ?? null;
                            $posId = $candData['position_id'] ?? ($call['childData']['jobId'] ?? null);
                            $sheetId = $candData['sheet_id'] ?? null;
                            $candId = $cand['candidateId'] ?? null;
                            $userCat = $recruiterId && isset($recruiterCategoryMap[$recruiterId]) ? $recruiterCategoryMap[$recruiterId] : 'onrole';

                            $historyRecord = new WiraCallHistory();
                            $historyRecord->user_id = $recruiterId;
                            $historyRecord->software_category = $userCat;
                            $historyRecord->candidate_id = $candId;
                            $historyRecord->position_id = $posId;
                            $historyRecord->calling_sheet_id = $sheetId;
                            $historyRecord->phone_number = $cand['phone'] ?? ($call['fromPhone'] ?? '');
                        }

                        $child = $call['childData'] ?? [];
                        if ($callNumericId) $historyRecord->wira_call_id = (string) $callNumericId;
                        if ($callId) $historyRecord->call_id = (string) $callId;
                        $historyRecord->status = $call['status'] ?? $historyRecord->status;
                        $historyRecord->language = $call['language'] ?? $historyRecord->language ?? 'en';

                        // 1. Engagement Level
                        if (isset($call['interest'])) $historyRecord->interest = $call['interest'];

                        // 2. Role Interest
                        if (isset($child['jobInterest'])) $historyRecord->job_interest = $child['jobInterest'];
                        elseif (isset($call['jobInterest'])) $historyRecord->job_interest = $call['jobInterest'];

                        // 3. Score & Reason
                        if (isset($child['score']) && is_numeric($child['score'])) $historyRecord->score = intval($child['score']);
                        elseif (isset($call['score']) && is_numeric($call['score'])) $historyRecord->score = intval($call['score']);

                        if (isset($child['scoreReason'])) $historyRecord->score_reason = $child['scoreReason'];
                        elseif (isset($call['scoreReason'])) $historyRecord->score_reason = $call['scoreReason'];

                        // 4. Screening Questions & QA
                        if (isset($child['screeningQA'])) $historyRecord->screening_qa = $child['screeningQA'];
                        elseif (isset($call['screeningQA'])) $historyRecord->screening_qa = $call['screeningQA'];

                        if (isset($child['screeningQuestions'])) $historyRecord->screening_questions = $child['screeningQuestions'];
                        elseif (isset($call['screeningQuestions'])) $historyRecord->screening_questions = $call['screeningQuestions'];

                        // 5. Job Title & Company Name
                        if (!empty($child['jobTitle'])) $historyRecord->job_title = $child['jobTitle'];
                        if (!empty($child['companyName'])) $historyRecord->company_name = $child['companyName'];
                        elseif (!empty($call['webName'])) $historyRecord->company_name = $call['webName'];

                        // 6. Duration & Cost
                        if (isset($call['duration']) && is_numeric($call['duration'])) $historyRecord->duration = intval($call['duration']);

                        $rawCost = $call['totalCost'] ?? null;
                        if ($rawCost !== null && is_numeric($rawCost) && !is_nan(floatval($rawCost))) {
                            $historyRecord->total_cost = floatval($rawCost);
                        } else {
                            $calcCost = floatval($call['sarvamTotalCost'] ?? 0) + floatval($call['plivoTotalCost'] ?? 0) + floatval($call['geminiTotalCost'] ?? 0) + floatval($call['geminiPostCost'] ?? 0);
                            $historyRecord->total_cost = $calcCost > 0 ? $calcCost : 0.0;
                        }

                        // 7. Transcripts & Summary
                        $historyRecord->recording_url = $call['recordingUrl'] ?? $historyRecord->recording_url;
                        $historyRecord->summary = $child['summary'] ?? $call['summary'] ?? $historyRecord->summary;
                        $historyRecord->transcript = $call['transcript'] ?? $historyRecord->transcript;
                        $historyRecord->clean_transcript = $call['cleanTranscript'] ?? $historyRecord->clean_transcript;
                        $historyRecord->hangup_cause = $call['hangupCause'] ?? $historyRecord->hangup_cause;
                        $historyRecord->hangup_by = $call['hangupBy'] ?? $historyRecord->hangup_by;

                        if (!empty($call['startedAt'])) $historyRecord->started_at = date('Y-m-d H:i:s', strtotime($call['startedAt']));
                        if (!empty($call['endedAt'])) $historyRecord->ended_at = date('Y-m-d H:i:s', strtotime($call['endedAt']));

                        $historyRecord->save();
                        $syncedCount++;

                        if ($callId) $recordMap['call_' . $callId] = $historyRecord;
                        if ($callNumericId) $recordMap['num_' . $callNumericId] = $historyRecord;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Real-time AI Calling Data synced successfully!',
                'synced_count' => $syncedCount,
                'pages_processed' => $maxPages,
                'analysis' => $lastAnalysis,
            ]);
        } catch (\Exception $e) {
            Log::error('Error in syncRealtimeApiHistory: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Exception during real-time sync: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function syncPendingCallsAsync(Request $request)
    {
        @set_time_limit(30);

        // Perform 1 batch sync from candidates-with-calls API
        $request->merge(['maxPages' => 1]);
        $syncRes = $this->syncRealtimeApiHistory($request);
        $syncData = $syncRes->getData(true);

        $remainingPending = WiraCallHistory::query()
            ->where('status', 'initiated')
            ->count();

        return response()->json([
            'success' => true,
            'updated_count' => $syncData['synced_count'] ?? 0,
            'total_pending' => $remainingPending
        ]);
    }

    public function sendManualWhatsapp(Request $request)
    {
        $request->validate([
            'call_id' => 'required',
            'template_type' => 'required|in:success,unsuccessful,reschedule',
        ]);

        if ($request->template_type !== 'success') {
            return response()->json(['success' => false, 'message' => 'Currently only Shortlisted Candidate WhatsApp template is active.'], 400);
        }

        $callLog = $this->resolveCallHistory($request->call_id);
        if (! $callLog) {
            return response()->json(['success' => false, 'message' => 'Call history record not found.'], 404);
        }

        $phone = preg_replace('/[^0-9]/', '', $callLog->phone_number);
        if (strlen($phone) < 10) {
            return response()->json(['success' => false, 'message' => 'Invalid phone number.'], 400);
        }

        $candidateName = $callLog->candidate->name ?? $callLog->callingSheet->candidate_name ?? 'Candidate';
        $targetPosId = $callLog->position_id ?? ($callLog->callingSheet ? $callLog->callingSheet->position_id : null);
        $posObj = $targetPosId ? Position::find($targetPosId) : null;
        $positionName = $callLog->job_title ?? ($posObj ? $posObj->position_name : 'Position');


        $data = [

            'candidate_mobile' => $phone,

            'candidate_name' => $candidateName,

            'position_name' => $positionName,

            'score' => $callLog->score,

        ];



        if (function_exists('sendWiraAiScreeningWhatsapp')) {

            $res = sendWiraAiScreeningWhatsapp($data, $request->template_type);

            $sentTag = $request->template_type . '_sent';

            $callLog->update(['whatsapp_sent_status' => $sentTag]);



            return response()->json([

                'success' => true,

                'message' => 'WhatsApp template message sent successfully!',

                'sent_status' => $sentTag,

                'response' => $res,

            ]);
        }



        return response()->json(['success' => false, 'message' => 'WhatsApp service unavailable.'], 500);
    }



    /**

     * Format numbers to E.164.

     */

    public function formatPhoneNumber($number)

    {

        if (empty($number)) {

            return '';
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $number);

        $digits = ltrim($digits, '0');



        // Standard Indian Mobile (10 digits starting with 6,7,8,9)

        if (strlen($digits) == 10 && preg_match('/^[6-9]\d{9}$/', $digits)) {

            return '+91' . $digits;
        }

        // 12 digits starting with 91

        if (strlen($digits) == 12 && str_starts_with($digits, '91') && preg_match('/^[6-9]\d{9}$/', substr($digits, 2))) {

            return '+' . $digits;
        }

        // Valid 10 digits fallback

        if (strlen($digits) == 10) {

            return '+91' . $digits;
        }

        // General international E.164

        if (strlen($digits) >= 11 && strlen($digits) <= 13) {

            return '+' . $digits;
        }

        return '';
    }



    /**

     * Helper to sync call details from Wira API.

     */

    private function syncCallStatusFromApi(WiraCallHistory $callLog)

    {

        if (is_numeric($callLog->call_id) || str_starts_with($callLog->call_id, 'wira_') || $callLog->status === 'initiated') {

            $resolved = $this->resolveCallHistory($callLog);

            if ($resolved) {

                $callLog = $resolved;
            }
        }



        if (is_numeric($callLog->call_id) || str_starts_with($callLog->call_id, 'wira_')) {

            return;
        }



        try {

            $apiUrl = 'https://astro-buddy.in/AI/conversation-calls/' . $callLog->call_id . '/full';

            $response = Http::withoutVerifying()->timeout(20)->withHeaders([

                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',

            ])->get($apiUrl);



            if ($response->successful()) {

                $resData = $response->json();



                if (isset($resData['success']) && $resData['success'] && isset($resData['data'])) {

                    $wiraData = $resData['data'];

                    $convCall = $wiraData['conversationCall'] ?? [];

                    $screening = $wiraData['outboundScreening'] ?? [];



                    $callStatus = $convCall['status'] ?? $callLog->status;

                    $language = $convCall['language'] ?? $screening['language'] ?? $callLog->language ?? 'hi';

                    $interest = $screening['interest'] ?? $convCall['interest'] ?? $callLog->interest;

                    $jobInterest = $screening['jobInterest'] ?? null;

                    $score = $screening['score'] ?? null;

                    $scoreReason = $screening['scoreReason'] ?? null;

                    $hangupCause = $screening['hangupCause'] ?? $convCall['hangupCause'] ?? null;

                    $hangupBy = $screening['hangupBy'] ?? $convCall['hangupBy'] ?? null;

                    $duration = $screening['duration'] ?? $convCall['duration'] ?? null;

                    $totalCost = $this->extractOrCalculateTotalCost($screening);

                    if ($totalCost <= 0) {

                        $totalCost = $this->extractOrCalculateTotalCost($convCall);
                    }

                    if ($totalCost <= 0 && isset($wiraData)) {

                        $totalCost = $this->extractOrCalculateTotalCost($wiraData);
                    }

                    $recordingUrl = $screening['recordingUrl'] ?? $convCall['recordingUrl'] ?? null;

                    $summary = $screening['summary'] ?? $convCall['summary'] ?? null;

                    $transcript = $convCall['transcript'] ?? null;

                    $cleanTranscript = $convCall['cleanTranscript'] ?? null;

                    $screeningQA = $screening['screeningQA'] ?? null;

                    $screeningQuestions = $screening['screeningQuestions'] ?? null;

                    $jobTitle = $screening['jobTitle'] ?? null;

                    $companyName = $screening['companyName'] ?? null;

                    $startedAt = isset($convCall['startedAt']) ? date('Y-m-d H:i:s', strtotime($convCall['startedAt'])) : null;

                    $endedAt = isset($convCall['endedAt']) ? date('Y-m-d H:i:s', strtotime($convCall['endedAt'])) : null;



                    $updateData = [

                        'status' => $callStatus,

                        'language' => $language,

                        'interest' => $interest,

                        'score' => $score,

                        'duration' => $duration,

                        'recording_url' => $recordingUrl,

                        'transcript' => $transcript,

                    ];



                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'job_title') && $jobTitle) {

                        $updateData['job_title'] = $jobTitle;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'company_name') && $companyName) {

                        $updateData['company_name'] = $companyName;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'score_reason') && $scoreReason) {

                        $updateData['score_reason'] = $scoreReason;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'job_interest') && $jobInterest) {

                        $updateData['job_interest'] = $jobInterest;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'hangup_cause') && $hangupCause) {

                        $updateData['hangup_cause'] = $hangupCause;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'hangup_by') && $hangupBy) {

                        $updateData['hangup_by'] = $hangupBy;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'summary') && $summary) {

                        $updateData['summary'] = $summary;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'clean_transcript') && $cleanTranscript) {

                        $updateData['clean_transcript'] = $cleanTranscript;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'screening_qa') && $screeningQA) {

                        $updateData['screening_qa'] = is_array($screeningQA) ? json_encode($screeningQA) : $screeningQA;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'screening_questions') && $screeningQuestions) {

                        $updateData['screening_questions'] = is_array($screeningQuestions) ? json_encode($screeningQuestions) : $screeningQuestions;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'started_at') && $startedAt) {

                        $updateData['started_at'] = $startedAt;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'ended_at') && $endedAt) {

                        $updateData['ended_at'] = $endedAt;
                    }

                    if (\Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'total_cost') && $totalCost) {

                        $updateData['total_cost'] = $totalCost;
                    }



                    $callLog->update($updateData);



                    if (in_array($callStatus, ['completed', 'score_generated']) && (int) $score >= 70) {

                        $this->sendWiraWhatsappNotification($callLog, 'success');
                    }
                }
            }
        } catch (\Exception $e) {

            Log::error('Wira call status sync error for ' . $callLog->call_id . ': ' . $e->getMessage());
        }
    }



    /**

     * Calculate accurate call cost in INR (Rate ~₹1.50/min)

     */

    private function calculateCallCostInr($rawCost, $durationSecs)

    {

        $cost = floatval($rawCost ?? 0);

        $duration = intval($durationSecs ?? 0);



        if ($cost > 0) {

            // Astro-Buddy API returns totalCost in US Cents e.g. 2.868779 (for 101s call)

            // (cost / 100) * 85.0 = ₹2.44 INR

            if ($cost >= 1.0 && $cost <= 20.0) {

                return ($cost / 100.0) * 85.0;
            } elseif ($cost < 1.0) {

                return $cost * 85.0;
            } elseif ($cost > 20.0) {

                return $cost / 100.0;
            }

            return $cost;
        }



        if ($duration > 0) {

            // Rate is ₹1.50 per minute (duration in seconds / 60 * 1.50)

            return ($duration / 60.0) * 1.50;
        }



        return 0.0;
    }



    /**

     * Resolve a temporary call_id (or jobId) to its actual Plivo UUID & full details.

     */

    private function resolveCallHistory($callLogOrId)

    {

        if ($callLogOrId instanceof WiraCallHistory) {

            return $callLogOrId;
        }



        $idStr = trim((string)$callLogOrId);

        if ($idStr === '') {

            return null;
        }



        $callLog = WiraCallHistory::where('wira_call_id', $idStr)

            ->orWhere('call_id', $idStr)

            ->first();



        if (! $callLog && is_numeric($idStr)) {

            $callLog = WiraCallHistory::find((int) $idStr);
        }

        if (! $callLog) {

            $callLog = WiraCallHistory::where('id', $idStr)->first();
        }



        return $callLog;
    }



    /**

     * Webhook receiver for real-time status updates from Wira AI.

     */

    public function handleWebhook(Request $request)

    {

        Log::info('Wira AI Webhook Payload: ' . json_encode($request->all()));



        $payload = $request->all();

        $data = $payload['data'] ?? $payload;

        // Second (interview confirmation) calls must never overwrite the screening call row matched by phone
        if (($data['type'] ?? null) === \App\Services\WiraInterviewConfirmationService::CALL_TYPE) {
            return response()->json(['success' => true, 'message' => 'Interview confirmation call ignored; tracked by polling.']);
        }



        $callId = $data['callId'] ?? $data['call_id'] ?? $data['requestUuid'] ?? $data['request_uuid'] ?? $data['id'] ?? null;

        $phone = $data['phone'] ?? $data['phone_number'] ?? $data['to'] ?? null;



        $callLog = null;

        if ($callId) {

            $callLog = $this->resolveCallHistory($callId);
        }



        if (!$callLog && $phone) {

            $rawDigits = preg_replace('/[^0-9]/', '', $phone);

            if (strlen($rawDigits) >= 10) {

                $cleanPhone10 = substr($rawDigits, -10);

                $callLog = WiraCallHistory::where('phone_number', 'like', "%{$cleanPhone10}")

                    ->latest('id')

                    ->first();
            }
        }



        if (! $callLog) {

            return response()->json(['success' => false, 'message' => 'Call log not found locally.'], 404);
        }



        // Map updates from incoming webhook keys

        $status = $data['status'] ?? $callLog->status;

        $interest = $data['interest'] ?? $callLog->interest;

        $score = $data['score'] ?? $callLog->score;

        $duration = $data['duration'] ?? $callLog->duration;

        $recordingUrl = $data['recordingUrl'] ?? $data['recording_url'] ?? $callLog->recording_url;

        $transcript = $data['transcript'] ?? $callLog->transcript;



        // If webhook status is completed/finalizing/busy, sync full details from API directly as backup

        if (in_array($status, ['completed', 'failed', 'no_answer', 'busy'])) {

            $callLog->update(['status' => $status]);

            $this->syncCallStatusFromApi($callLog);
        } else {

            $callLog->update([

                'status' => $status,

                'interest' => $interest,

                'score' => $score,

                'duration' => $duration,

                'recording_url' => $recordingUrl,

                'transcript' => $transcript,

            ]);
        }



        return response()->json([

            'success' => true,

            'message' => 'Webhook processed successfully.',

            'log_id' => $callLog->id,

            'status' => $callLog->status

        ]);
    }



    /**

     * Diagnostic logs viewer endpoint.

     */

    public function debugLogs()

    {

        $logPath = storage_path('logs');

        $files = array_filter(glob($logPath . '/*.log'), 'is_file');



        if (empty($files)) {

            return 'No log files found in ' . $logPath;
        }



        // Get the latest log file by modified time

        usort($files, function ($a, $b) {

            return filemtime($b) - filemtime($a);
        });



        $latestLog = $files[0];

        $content = file_get_contents($latestLog);



        // Get the last 150 lines

        $lines = explode("\n", $content);

        $lastLines = array_slice($lines, -150);



        return response(implode("\n", $lastLines), 200, ['Content-Type' => 'text/plain']);
    }



    /**

     * Save/Update Recruiter Remark for a Call Log

     */

    public function saveRemark(Request $request)

    {

        $request->validate([

            'call_id' => 'required',

            'remark' => 'nullable|string',

        ]);



        try {

            if (! \Illuminate\Support\Facades\Schema::hasColumn('wira_call_histories', 'recruiter_remark')) {

                \Illuminate\Support\Facades\Schema::table('wira_call_histories', function ($table) {

                    $table->text('recruiter_remark')->nullable()->after('whatsapp_sent_status');
                });
            }



            $callLog = WiraCallHistory::find($request->call_id);

            if (! $callLog) {

                $callLog = WiraCallHistory::where('call_id', $request->call_id)->first();
            }



            if (! $callLog) {

                return response()->json(['success' => false, 'message' => 'Call history record not found.'], 404);
            }



            $remark = !empty($request->remark) ? trim($request->remark) : null;

            $callLog->update([
                'recruiter_remark' => $remark,
                'recruiter_remark_updated_at' => $remark ? now() : null,
                'recruiter_remark_by' => $remark ? Auth::id() : null,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Recruiter remark saved successfully!',
                'remark' => $callLog->recruiter_remark ?? '',
                'remark_date' => $callLog->recruiter_remark_updated_at ? $callLog->recruiter_remark_updated_at->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : '',
                'call_id' => $callLog->id,
            ]);
        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => 'Failed to save remark: ' . $e->getMessage(),

            ], 500);
        }
    }



    /**

     * Re-initiate all failed AI calls of today's date in background queue.

     */

    public function reinitiateTodayFailedCalls(Request $request)

    {

        if (! $this->isWithinCallingHours()) {

            return response()->json([

                'success' => false,

                'message' => 'AI Calls can only be initiated between 10:00 AM and 7:00 PM.',

            ], 422);
        }



        try {

            $today = date('Y-m-d');

            $failedCalls = WiraCallHistory::with(['position', 'candidate', 'callingSheet'])

                ->whereDate('created_at', $today)

                ->where('status', 'failed')

                ->get();



            if ($failedCalls->isEmpty()) {

                return response()->json([

                    'success' => true,

                    'message' => 'No failed AI calls found for today (' . $today . ').',

                    'total_reinitiated' => 0,

                    'date' => $today,

                ]);
            }



            $count = 0;

            foreach ($failedCalls as $call) {
                $phone = $this->formatPhoneNumber($call->phone_number);
                $pos = $call->position ?? ($call->callingSheet ? $call->callingSheet->position : null);
                $resolvedJobId = (int) ($call->position_id ?? ($pos ? $pos->id : 0));

                // Position-wise check: Skip if already completed
                $tenDigit = substr(preg_replace('/[^0-9]/', '', $phone), -10);
                if ($resolvedJobId > 0 && !empty($tenDigit)) {
                    $hasCompleted = WiraCallHistory::where('position_id', $resolvedJobId)
                        ->where(function ($q) use ($tenDigit) {
                            $q->whereRaw("RIGHT(phone_number, 10) = ?", [$tenDigit]);
                        })
                        ->where('status', 'completed')
                        ->exists();
                    if ($hasCompleted) {
                        continue;
                    }
                }

                $positionName = $call->job_title ?? ($pos ? $pos->position_name : 'Position');
                $candidateName = $call->candidate->name ?? ($call->callingSheet ? $call->callingSheet->candidate_name : 'Candidate');



                $candidateEmail = $call->candidate->email ?? ($call->callingSheet ? $call->callingSheet->email : null);

                $resolvedJobId = (int) ($call->position_id ?? ($pos ? $pos->id : 0));

                $realCandidateId = (int) ($call->candidate_id ?? $call->calling_sheet_id ?? $call->id);

                $language = $call->language ?? 'hi';



                $resolvedCompanyName = trim($call->company_name ?? '') ?: ($pos ? ($pos->findClientGet->name ?? $pos->clientname) : null) ?: 'White Force';

                $introTemplate = 'हेलो ${name}, मैं वीरा बात कर रही हूँ ${companyName} की तरफ से। मैं आपसे ${jobTitle} की जॉब के बारे में बात करना चाहती हूँ।';

                $candidateIntro = str_replace(

                    ['${name}', '${jobTitle}', '${companyName}'],

                    [$candidateName, $positionName, $resolvedCompanyName],

                    $introTemplate

                );



                $jobDescription = $pos ? ($pos->job_description ?? $pos->position_name) : $positionName;



                $payload = [

                    'to' => $phone,

                    //'from' => '+918031320770',
                    'from' => '+918065539995',

                    'type' => 'outbound-screening',

                    'name' => $candidateName,

                    'email' => $candidateEmail,

                    'candidateId' => $realCandidateId,

                    'jobId' => $resolvedJobId > 0 ? $resolvedJobId : null,

                    'jobTitle' => $positionName,

                    'companyName' => $resolvedCompanyName,

                    'intro' => $candidateIntro,

                    'jobDescription' => $jobDescription,

                    'candidateData' => (object) [

                        'candidate_name' => $candidateName,

                        'candidate_email' => $candidateEmail,

                        'recruiter_id' => $call->user_id ?? Auth::id(),

                        'position_id' => $resolvedJobId,

                        'call_history_id' => $call->id,

                    ],

                    'language' => $language,

                    'callConfig' => [

                        'language' => $language,

                        'tts' => [

                            'languageCode' => $this->getLanguageLocale($language),

                        ],

                        'stt' => [

                            'languageCode' => $this->getLanguageLocale($language),

                        ],

                    ],

                ];



                $apiUrl = 'https://astro-buddy.in/AI/make-plivo-call';



                try {

                    $response = Http::withoutVerifying()->withHeaders([

                        'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',

                        'Content-Type' => 'application/json',

                    ])->post($apiUrl, $payload);



                    if ($response->successful()) {

                        $resData = $response->json();

                        $uuid = $resData['data']['conversationCall']['callId']

                            ?? $resData['data']['callId']

                            ?? $resData['callId']

                            ?? $resData['data']['requestUuid']

                            ?? $resData['requestUuid']

                            ?? $resData['data']['request_uuid']

                            ?? $resData['request_uuid']

                            ?? $resData['data']['jobId']

                            ?? $resData['jobId']

                            ?? ('wira_' . time() . '_' . rand(1000, 9999));



                        $call->update([

                            'call_id' => (string) $uuid,

                            'status' => 'initiated',

                            'error' => null,

                        ]);

                        $count++;
                    }
                } catch (\Exception $e) {

                    Log::error("Reinitiate Today Failed Call Exception for ID {$call->id}: " . $e->getMessage());
                }
            }



            return response()->json([

                'success' => true,

                'message' => "Successfully re-initiated {$count} today's failed AI calls!",

                'total_reinitiated' => $count,

                'date' => $today,

            ]);
        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => 'Error re-initiating today failed calls: ' . $e->getMessage(),

            ], 500);
        }
    }



    /**
     * Admin Endpoint: Get Count of Stuck Initiated Calls by Date & User
     */
    public function countInitiatedCalls(Request $request)
    {
        $isAdmin = in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin'])
            /* role check */
            || Auth::user()->parent_id == 0;

        if (! $isAdmin) {
            return response()->json(['success' => false, 'message' => 'Unauthorized access. Only admin can access this.'], 403);
        }

        $targetDate = $request->target_date ?? date('Y-m-d');
        $userId = $request->user_id;

        $query = WiraCallHistory::where('status', 'initiated')
            ->whereDate('created_at', $targetDate);

        if (! empty($userId)) {
            $query->where('user_id', $userId);
        }

        $count = $query->count();

        return response()->json([
            'success' => true,
            'count' => $count,
            'target_date' => $targetDate,
            'user_id' => $userId,
        ]);
    }

    /**
     * Admin Endpoint: Re-initiate Stuck Initiated Calls User-wise and Date-wise
     */
    public function reinitiateInitiatedCalls(Request $request)
    {
        $isAdmin = in_array(strtolower(Auth::user()->role ?? ''), ['admin', 'superadmin'])
            /* role check */
            || Auth::user()->parent_id == 0;

        if (! $isAdmin) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access. Only admins can re-initiate calls.',
            ], 403);
        }

        if (! $this->isWithinCallingHours()) {
            return response()->json([
                'success' => false,
                'message' => 'AI Calls can only be initiated between 10:00 AM and 7:00 PM.',
            ], 422);
        }

        $request->validate([
            'target_date' => 'required|date',
        ]);

        set_time_limit(0);
        ignore_user_abort(true);

        $targetDate = $request->target_date;
        $userId = $request->user_id;

        // Fast action: Return array of initiated call IDs for frontend chunking (prevents any 504 timeout)
        if ($request->action === 'get_ids') {
            $query = WiraCallHistory::where('status', 'initiated')
                ->whereDate('created_at', $targetDate);
            if (! empty($userId)) {
                $query->where('user_id', $userId);
            }
            $callIds = $query->orderBy('id', 'asc')->pluck('id')->toArray();
            return response()->json([
                'success' => true,
                'call_ids' => $callIds,
                'total' => count($callIds),
            ]);
        }

        try {
            if ($request->has('call_ids') && is_array($request->call_ids)) {
                $callsToRetry = WiraCallHistory::with(['position.findClientGet', 'candidate', 'callingSheet.position'])
                    ->whereIn('id', $request->call_ids)
                    ->get();
            } else {
                $query = WiraCallHistory::with(['position.findClientGet', 'candidate', 'callingSheet.position'])
                    ->where('status', 'initiated')
                    ->whereDate('created_at', $targetDate);

                if (! empty($userId)) {
                    $query->where('user_id', $userId);
                }

                $callsToRetry = $query->get();
            }

            if ($callsToRetry->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => "No calls in 'initiated' status found for date: {$targetDate}" . ($userId ? " for selected recruiter." : "."),
                    'count' => 0,
                ]);
            }

            $successCount = 0;
            $failedCount = 0;
            $skippedCompletedCount = 0;

            $apiUrl = 'https://wira-ai.com/call/make-plivo-call';
            $apiKey = env('WIRA_AI_API_KEY', 'wiraai_api_16072026_X9mQ7vLp2Kf8RsW4YcT6Zn1A');

            // Pre-fetch completed phone numbers for all relevant positions in ONE single fast query
            $positionIds = [];
            foreach ($callsToRetry as $c) {
                $pos = $c->position ?? ($c->callingSheet ? $c->callingSheet->position : null);
                $pId = (int) ($c->position_id ?? ($pos ? $pos->id : 0));
                if ($pId > 0) {
                    $positionIds[] = $pId;
                }
            }
            $positionIds = array_unique($positionIds);

            $completedPhoneMap = [];
            if (! empty($positionIds)) {
                $completedRecords = WiraCallHistory::select('position_id', 'phone_number')
                    ->whereIn('position_id', $positionIds)
                    ->where('status', 'completed')
                    ->get();
                foreach ($completedRecords as $rec) {
                    $ten = substr(preg_replace('/[^0-9]/', '', (string)$rec->phone_number), -10);
                    if ($ten) {
                        $completedPhoneMap[$rec->position_id . '_' . $ten] = true;
                    }
                }
            }

            $chunks = $callsToRetry->chunk(25);

            foreach ($chunks as $chunk) {
                $preparedData = [];

                foreach ($chunk as $call) {
                    $phone = $this->formatPhoneNumber($call->phone_number);
                    $pos = $call->position ?? ($call->callingSheet ? $call->callingSheet->position : null);
                    $resolvedJobId = (int) ($call->position_id ?? ($pos ? $pos->id : 0));

                    // In-memory instant check: Skip if candidate has already completed a call for this exact position
                    $tenDigit = substr(preg_replace('/[^0-9]/', '', $phone), -10);
                    if ($resolvedJobId > 0 && !empty($tenDigit)) {
                        if (isset($completedPhoneMap[$resolvedJobId . '_' . $tenDigit])) {
                            $skippedCompletedCount++;
                            continue;
                        }
                    }

                    $positionName = $call->job_title ?? ($pos ? $pos->position_name : 'Position');
                    $candidateName = $call->candidate->name ?? ($call->callingSheet ? $call->callingSheet->candidate_name : 'Candidate');
                    $candidateEmail = $call->candidate->email ?? ($call->callingSheet ? $call->callingSheet->email : null);
                    $realCandidateId = (int) ($call->candidate_id ?? $call->calling_sheet_id ?? $call->id);
                    $language = $call->language ?? 'hi';

                    $resolvedCompanyName = trim($call->company_name ?? '') ?: ($pos ? ($pos->findClientGet->name ?? $pos->clientname) : null) ?: 'White Force';
                    $introTemplate = 'नमस्ते ${name}, मैं व्हाइट फोर्स से बात कर रही हूँ। ${companyName} के लिए हमारे पास ${jobTitle} का जॉब रोल है। क्या आप इसके बारे में जानने के लिए इच्छुक हैं?';
                    $candidateIntro = str_replace(
                        ['${name}', '${jobTitle}', '${companyName}'],
                        [$candidateName, $positionName, $resolvedCompanyName],
                        $introTemplate
                    );

                    $jobDescription = $pos ? ($pos->job_description ?? $pos->position_name) : $positionName;

                    $payload = [
                        'to' => $phone,
                        // 'from' => '+918031320770',
                        'from' => '+918065539995',
                        'type' => 'outbound-screening',
                        'name' => $candidateName,
                        'email' => $candidateEmail,
                        'candidateId' => $realCandidateId,
                        'jobId' => $resolvedJobId > 0 ? $resolvedJobId : null,
                        'jobTitle' => $positionName,
                        'companyName' => $resolvedCompanyName,
                        'intro' => $candidateIntro,
                        'jobDescription' => $jobDescription,
                        'candidateData' => (object) [
                            'candidate_name' => $candidateName,
                            'candidate_email' => $candidateEmail,
                            'recruiter_id' => $call->user_id ?? Auth::id(),
                            'position_id' => $resolvedJobId,
                            'call_history_id' => $call->id,
                        ],
                        'language' => $language,
                        'callConfig' => [
                            'language' => $language,
                            'tts' => [
                                'languageCode' => $this->getLanguageLocale($language),
                            ],
                            'stt' => [
                                'languageCode' => $this->getLanguageLocale($language),
                            ],
                        ],
                    ];

                    $preparedData[] = [
                        'payload' => $payload,
                        'call' => $call,
                    ];
                }

                if (empty($preparedData)) {
                    continue;
                }

                // Dispatch parallel cURL requests via Http::pool()
                $responses = Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($preparedData, $apiUrl, $apiKey) {
                    foreach ($preparedData as $idx => $entry) {
                        $pool->as('call_' . $idx)
                            ->withoutVerifying()
                            ->timeout(8)
                            ->withHeaders([
                                'User-Agent' => 'WhiteForce-WiraAI/2.0',
                                'Content-Type' => 'application/json',
                                'x-api-key' => $apiKey,
                            ])
                            ->post($apiUrl, $entry['payload']);
                    }
                });

                foreach ($preparedData as $idx => $entry) {
                    $res = $responses['call_' . $idx] ?? null;
                    $call = $entry['call'];

                    if ($res && ! ($res instanceof \Exception) && $res->successful()) {
                        $resData = $res->json();
                        $uuid = $resData['data']['wiraCallId']
                            ?? $resData['wiraCallId']
                            ?? ($resData['data'][0]['data']['wiraCallId'] ?? null)
                            ?? ($resData['data'][0]['wiraCallId'] ?? null)
                            ?? ($resData['data']['conversationCall']['callId'] ?? null)
                            ?? ($resData['data']['callId'] ?? null)
                            ?? ($resData['callId'] ?? null)
                            ?? ('wira_' . time() . '_' . rand(1000, 9999));

                        $call->update([
                            'call_id' => (string) $uuid,
                            'wira_call_id' => (string) $uuid,
                            'status' => 'initiated',
                            'error' => null,
                            'updated_at' => now(),
                        ]);

                        $successCount++;
                    } else {
                        $failedCount++;
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => "Re-initiation completed! Successfully re-called {$successCount} candidate(s)." .
                    ($skippedCompletedCount > 0 ? " ({$skippedCompletedCount} already completed candidates skipped)." : "") .
                    ($failedCount > 0 ? " ({$failedCount} failed to dispatch)." : ""),
                'total_found' => $callsToRetry->count(),
                'reinitiated_count' => $successCount,
                'skipped_completed' => $skippedCompletedCount,
                'failed_count' => $failedCount,
                'target_date' => $targetDate,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to re-initiate calls: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin Endpoint: Re-initiate Initiated/Pending Calls by Date
     */
    public function reinitiateCallsByDate(Request $request)
    {
        return $this->reinitiateInitiatedCalls($request);
    }

    /**

     * Master Cost Analysis Report for WIRA AI Calling (Admin Access Only)

     */

    public function costAnalysisReport(Request $request)

    {

        // Admin Access Control Check

        $userRole = strtolower(Auth::user()->role ?? '');

        $isAdmin = in_array($userRole, ['admin', 'superadmin'])

            /* role check */

            || Auth::user()->parent_id == 0;



        if (! $isAdmin) {

            abort(403, 'Unauthorized access. Only Admin users can view the WIRA AI Master Cost Analysis Report.');
        }



        // Date Filters - Default to Current Month

        $startDate = $request->start_date ?? date('Y-m-01');

        $endDate = $request->end_date ?? date('Y-m-d');

        $filterUserId = $request->user_id;

        $filterPositionId = $request->position_id;

        // Always the logged-in user's own software category
        $filterCategory = \App\Services\WiraReportScope::category();

        $filterStatus = $request->status;



        // Base Query

        $baseQuery = WiraCallHistory::with(['position', 'candidate', 'callingSheet', 'user'])

            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);



        if (! empty($filterUserId)) {

            $baseQuery->where('user_id', $filterUserId);
        }

        if (! empty($filterPositionId)) {

            $baseQuery->where('position_id', $filterPositionId);
        }

        if (! empty($filterCategory)) {

            $baseQuery->where('software_category', $filterCategory);
        }

        if (! empty($filterStatus)) {

            $baseQuery->where('status', $filterStatus);
        }



        // Currency Conversion Helper: Astro-Buddy API returns raw totalCost in USD ($). Convert USD to INR (85.0 INR/USD)

        $usdRate = 85.0;



        // Execute Base Query for Master Call Cost Ledger (Paginated)

        $callLogs = (clone $baseQuery)->orderBy('id', 'desc')->paginate(30)->appends($request->all());



        foreach ($callLogs as $log) {

            $log->cost_inr = round($this->calculateCallCostInr($log->total_cost, $log->duration), 2);

            $log->cost_usd = round($usdRate > 0 ? ($log->cost_inr / $usdRate) : 0, 4);
        }



        // Key Financial Metrics Calculation

        $totalCalls = (clone $baseQuery)->count();

        $completedCalls = (clone $baseQuery)->where('status', 'completed')->count();

        $noAnswerCalls = (clone $baseQuery)->where('status', 'no_answer')->count();

        $failedCalls = (clone $baseQuery)->where('status', 'failed')->count();



        $totalDurationSecs = (clone $baseQuery)->sum('duration') ?? 0;

        $totalDurationMins = round($totalDurationSecs / 60, 1);



        $totalSpentInr = 0;

        $allBaseLogs = (clone $baseQuery)->get();

        foreach ($allBaseLogs as $bLog) {

            $totalSpentInr += $this->calculateCallCostInr($bLog->total_cost, $bLog->duration);
        }

        $totalSpentUsd = $usdRate > 0 ? ($totalSpentInr / $usdRate) : 0;



        $avgCostPerCallInr = $totalCalls > 0 ? ($totalSpentInr / $totalCalls) : 0;

        $avgCostPerCallUsd = $totalCalls > 0 ? ($totalSpentUsd / $totalCalls) : 0;



        $avgCostPerCompletedInr = $completedCalls > 0 ? ($totalSpentInr / $completedCalls) : 0;

        $avgCostPerMinInr = $totalDurationMins > 0 ? ($totalSpentInr / $totalDurationMins) : 0;

        $answerRate = $totalCalls > 0 ? round(($completedCalls / $totalCalls) * 100, 1) : 0;



        // Format Spoken Duration (Hours, Minutes, Seconds)

        $hours = floor($totalDurationSecs / 3600);

        $remainingSecs = $totalDurationSecs % 3600;

        $mins = floor($remainingSecs / 60);

        $secs = $remainingSecs % 60;

        $formattedTotalDuration = ($hours > 0 ? "{$hours}h " : '') . ($mins > 0 ? "{$mins}m " : '') . "{$secs}s";



        // Recruiter Breakdown with INR Conversion

        $recruiterBreakdown = (clone $baseQuery)

            ->select(

                'user_id',

                \Illuminate\Support\Facades\DB::raw('COUNT(id) as total_calls'),

                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_calls"),

                \Illuminate\Support\Facades\DB::raw('SUM(duration) as total_duration_secs'),

                \Illuminate\Support\Facades\DB::raw('SUM(total_cost) as raw_total_spent')

            )

            ->groupBy('user_id')

            ->get();



        foreach ($recruiterBreakdown as $rec) {

            $spent = $rec->raw_total_spent ?? 0;

            if ($rec->total_calls > 0 && ($spent / $rec->total_calls) < 5.0) {

                $rec->total_spent = round($spent * $usdRate, 2);

                $rec->total_spent_usd = round($spent, 4);
            } else {

                $rec->total_spent = round($spent, 2);

                $rec->total_spent_usd = round($spent / $usdRate, 4);
            }
        }

        $recruiterBreakdown = $recruiterBreakdown->sortByDesc('total_spent')->values();



        // Position Breakdown with INR Conversion

        $positionBreakdown = (clone $baseQuery)

            ->select(

                'position_id',

                'job_title',

                'company_name',

                \Illuminate\Support\Facades\DB::raw('COUNT(id) as total_calls'),

                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_calls"),

                \Illuminate\Support\Facades\DB::raw('SUM(duration) as total_duration_secs'),

                \Illuminate\Support\Facades\DB::raw('SUM(total_cost) as raw_total_spent')

            )

            ->groupBy('position_id', 'job_title', 'company_name')

            ->get();



        foreach ($positionBreakdown as $pos) {

            $spent = $pos->raw_total_spent ?? 0;

            if ($pos->total_calls > 0 && ($spent / $pos->total_calls) < 5.0) {

                $pos->total_spent = round($spent * $usdRate, 2);

                $pos->total_spent_usd = round($spent, 4);
            } else {

                $pos->total_spent = round($spent, 2);

                $pos->total_spent_usd = round($spent / $usdRate, 4);
            }
        }

        $positionBreakdown = $positionBreakdown->sortByDesc('total_spent')->values();



        // Daily Trend Breakdown with INR Conversion

        $dailyTrend = (clone $baseQuery)

            ->select(

                \Illuminate\Support\Facades\DB::raw('DATE(created_at) as call_date'),

                \Illuminate\Support\Facades\DB::raw('COUNT(id) as total_calls'),

                \Illuminate\Support\Facades\DB::raw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_calls"),

                \Illuminate\Support\Facades\DB::raw('SUM(duration) as total_duration_secs'),

                \Illuminate\Support\Facades\DB::raw('SUM(total_cost) as raw_total_spent')

            )

            ->groupBy(\Illuminate\Support\Facades\DB::raw('DATE(created_at)'))

            ->orderByDesc('call_date')

            ->get();



        foreach ($dailyTrend as $day) {

            $spent = $day->raw_total_spent ?? 0;

            if ($day->total_calls > 0 && ($spent / $day->total_calls) < 5.0) {

                $day->total_spent = round($spent * $usdRate, 2);

                $day->total_spent_usd = round($spent, 4);
            } else {

                $day->total_spent = round($spent, 2);

                $day->total_spent_usd = round($spent / $usdRate, 4);
            }
        }



        // Dropdown Filters Population

        $users = User::whereIn('id', WiraCallHistory::pluck('user_id')->unique()->toArray())

            ->orderBy('name')

            ->get(['id', 'name']);



        $positions = Position::whereIn('id', WiraCallHistory::whereNotNull('position_id')->pluck('position_id')->unique()->toArray())

            ->orderBy('position_name')

            ->get(['id', 'position_name']);



        $metrics = [

            'total_spent' => $totalSpentInr,

            'total_spent_usd' => $totalSpentUsd,

            'total_calls' => $totalCalls,

            'completed_calls' => $completedCalls,

            'no_answer_calls' => $noAnswerCalls,

            'failed_calls' => $failedCalls,

            'answer_rate' => $answerRate,

            'total_duration_secs' => $totalDurationSecs,

            'formatted_duration' => $formattedTotalDuration,

            'avg_cost_per_call' => $avgCostPerCallInr,

            'avg_cost_per_call_usd' => $avgCostPerCallUsd,

            'avg_cost_per_completed' => $avgCostPerCompletedInr,

            'avg_cost_per_min' => $avgCostPerMinInr,

        ];



        return view('reports.cost_analysis', compact(

            'metrics',

            'callLogs',

            'recruiterBreakdown',

            'positionBreakdown',

            'dailyTrend',

            'users',

            'positions',

            'startDate',

            'endDate'

        ));
    }



    /**

     * Fetch call list for a specific recruiter (drilldown modal)

     */

    public function getRecruiterCalls($userId, Request $request)

    {

        try {

            $query = WiraCallHistory::with(['position', 'candidate', 'callingSheet'])

                ->where('user_id', $userId);

            // Only calls the logged-in user may see (own software category + own team)
            \App\Services\WiraReportScope::apply($query);



            if ($request->filled('start_date') && $request->filled('end_date')) {

                $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
            }



            if ($request->filled('software_category')) {

                $query->where('software_category', $request->software_category);
            }



            $calls = $query->orderBy('id', 'desc')->limit(150)->get();



            $formattedCalls = $calls->map(function ($call) {

                $candName = $call->candidate->name ?? ($call->callingSheet->candidate_name ?? 'N/A');

                $posName = $call->position->position_name ?? ($call->candidate->apply_for ?? ($call->callingSheet->position ?? 'N/A'));

                $dur = $call->duration;

                $mins = floor(($dur ?? 0) / 60);

                $secs = ($dur ?? 0) % 60;

                $fmtDur = $dur !== null ? (($mins > 0 ? $mins . 'm ' : '') . $secs . 's') : '-';



                $rawCost = floatval($call->total_cost ?? 0);

                $costInr = $this->calculateCallCostInr($rawCost, $dur);



                $candId = $call->candidate_id ?? ($call->callingSheet ? $call->callingSheet->id : null);

                $posId = $call->position_id ?? ($call->callingSheet ? $call->callingSheet->position_id : null);

                $inPipeline = false;

                if ($candId && $posId) {

                    $inPipeline = \App\Models\Pipeline::where('candidate_id', $candId)->where('position_id', $posId)->exists();
                }



                return [

                    'call_id' => $call->call_id ?? $call->id,

                    'candidate_name' => $candName,

                    'phone_number' => $call->phone_number,

                    'position_name' => $posName,

                    'duration' => $dur,

                    'formatted_duration' => $fmtDur,

                    'cost' => number_format($costInr, 2),

                    'score' => $call->score,

                    'status' => $call->status,

                    'hangup_cause' => $call->hangup_cause,

                    'in_pipeline' => $inPipeline,

                ];
            });



            return response()->json([

                'success' => true,

                'calls' => $formattedCalls,

            ]);
        } catch (\Exception $e) {

            return response()->json([

                'success' => false,

                'message' => $e->getMessage(),

            ], 500);
        }
    }



    public function extractOrCalculateTotalCost($data)

    {

        if (empty($data)) {

            return 0.0;
        }



        if (!is_array($data)) {

            if (is_numeric($data) && strtolower((string)$data) !== 'nan') {

                return floatval($data);
            }

            return 0.0;
        }



        $sarvam = (isset($data['sarvamTotalCost']) && is_numeric($data['sarvamTotalCost']) && strtolower((string)$data['sarvamTotalCost']) !== 'nan') ? floatval($data['sarvamTotalCost']) : 0.0;

        $plivo = (isset($data['plivoTotalCost']) && is_numeric($data['plivoTotalCost']) && strtolower((string)$data['plivoTotalCost']) !== 'nan') ? floatval($data['plivoTotalCost']) : 0.0;

        $gemini = (isset($data['geminiTotalCost']) && is_numeric($data['geminiTotalCost']) && strtolower((string)$data['geminiTotalCost']) !== 'nan') ? floatval($data['geminiTotalCost']) : 0.0;

        $geminiPost = (isset($data['geminiPostCost']) && is_numeric($data['geminiPostCost']) && strtolower((string)$data['geminiPostCost']) !== 'nan') ? floatval($data['geminiPostCost']) : 0.0;

        $preCost = (isset($data['preCost']) && is_numeric($data['preCost']) && strtolower((string)$data['preCost']) !== 'nan') ? floatval($data['preCost']) : 0.0;

        $geminiPre = (isset($data['geminiPreCost']) && is_numeric($data['geminiPreCost']) && strtolower((string)$data['geminiPreCost']) !== 'nan') ? floatval($data['geminiPreCost']) : 0.0;



        $componentsSum = $sarvam + $plivo + $gemini + $geminiPost + $preCost + $geminiPre;



        $rawTotal = $data['totalCost'] ?? $data['total_cost'] ?? null;

        $validRaw = ($rawTotal !== null && is_numeric($rawTotal) && strtolower((string)$rawTotal) !== 'nan') ? floatval($rawTotal) : null;



        // If component breakdown sum > 0, sum of components is the ground truth

        if ($componentsSum > 0) {

            return round($componentsSum, 6);
        }



        if ($validRaw !== null && $validRaw > 0) {

            return round($validRaw, 6);
        }



        return 0.0;
    }

    public function alloteCall_old(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer|exists:wira_call_histories,id',
            'alloted_to' => 'nullable|integer|exists:users,id',
        ]);

        $id = $validated['id'];

        $call = WiraCallHistory::findOrFail($id);
        if (empty($call->alloted_to)) {
            $call->alloted_to = $request->alloted_to;
            $call->save();
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Call is already allotted to another user.',
            ], 400);
        }
        $call->save();

        return response()->json([
            'success' => true,
            'message' => 'Call allotted successfully.',
        ]);
    }

    public function alloteCall(Request $request)
    {
        $validated = $request->validate([
            'id'         => 'required|integer|exists:wira_call_histories,id',
            'alloted_to' => 'nullable|integer|exists:users,id',
        ]);

        $callHistory = WiraCallHistory::findOrFail($validated['id']);

        $call = LeadGenerate::firstOrNew([
            'wira_call_histories_id' => $validated['id'],
        ]);

        if ($call->exists) {
            return response()->json([
                'success' => false,
                'message' => 'Call is already allotted to another user.',
            ], 400);
        }

        $call->alloted_to   = $validated['alloted_to'] ?? null;
        $call->added_by     = Auth::id();
        $call->candidate_id = $callHistory->candidate_id;
        if (empty($callHistory->id)) {
            $call->lead_type    = 'self';
        }
        $call->lead_type = 'AI';
        $call->save();

        return response()->json([
            'success' => true,
            'message' => 'Call allotted successfully.',
        ]);
    }

    public function allotedList(Request $request)
    {

        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date'   => 'nullable|date|after_or_equal:start_date',
            'alloted_to' => 'nullable|integer|exists:users,id',
            'user_id'    => 'nullable|integer|exists:users,id',
            'status'     => 'nullable|in:initiated,in_progress,completed,failed,no_answer,busy',
            'lead_type'  => 'nullable|in:self,AI',
        ]);

        [, $childUsers] = $this->wiraReportViewerScope();

        $lt = (new LeadGenerate())->getTable();
        $baseQuery = LeadGenerate::query()
            ->where(function ($q) use ($childUsers, $lt) {
                $q->whereIn("$lt.added_by", $childUsers)->orWhere("$lt.alloted_to", Auth::id());
            });


        $allotedUserIds = (clone $baseQuery)->distinct()->pluck("$lt.alloted_to")->filter()->all();
        $recruiterIds   = (clone $baseQuery)->distinct()->pluck("$lt.added_by")->filter()->all();
        $allotedUsers = User::whereIn('id', $allotedUserIds)->orderBy('name')->get(['id', 'name']);
        $recruiters   = User::whereIn('id', $recruiterIds)->orderBy('name')->get(['id', 'name']);
        $query = clone $baseQuery;


        if (!empty($validated['start_date']) || !empty($validated['end_date'])) {
            $query->whereHas('wiraCallHistory', function ($q) use ($validated) {
                if (!empty($validated['start_date'])) {
                    $q->whereDate('created_at', '>=', $validated['start_date']);
                }
                if (!empty($validated['end_date'])) {
                    $q->whereDate('created_at', '<=', $validated['end_date']);
                }
            });
        }

        // Alloted to
        if (!empty($validated['alloted_to'])) {
            $query->where("$lt.alloted_to", $validated['alloted_to']);
        }

        // Alloted by (added_by)
        if (!empty($validated['user_id'])) {
            $query->where("$lt.added_by", $validated['user_id']);
        }

        if (!empty($validated['lead_type'])) {
            if ($validated['lead_type'] == 'self') {
                $query->where("$lt.lead_type", 'self');
            } else {
                $query->where("$lt.wira_call_histories_id", null);
            }
        }


        // WIRA call status
        if (!empty($validated['status'])) {
            $status = $validated['status'];
            $query->whereHas('wiraCallHistory', function ($q) use ($status) {
                if ($status === 'busy') {
                    $q->where(function ($b) {
                        $b->where('status', 'busy')->orWhere('hangup_cause', 'candidate_busy');
                    });
                } else {
                    $q->where('status', $status);
                }
            });
        }

        $scoreExpr = Schema::hasColumn('wira_call_histories', 'score') ? 'w.score' : 'NULL';

        $stats = (clone $query)
            ->leftJoin('wira_call_histories as w', 'w.id', '=', "$lt.wira_call_histories_id")
            ->selectRaw("
                COUNT(*) AS total,
                SUM(CASE WHEN w.status = 'completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN UPPER(TRIM(COALESCE(NULLIF(w.job_interest, ''), w.interest, '')))
                    IN ('HIGH', 'HI', 'H', 'MED', 'MEDIUM', 'M') THEN 1 ELSE 0 END) AS interested,
                AVG($scoreExpr) AS avg_score,
                COUNT(DISTINCT $lt.alloted_to) AS alloted_users
            ")
            ->first();

        // Final records
        $calls = $query
            ->select("$lt.*")
            ->with([
                'user',
                'allotedUser',
                'candidate',
                'wiraCallHistory.user',
                'wiraCallHistory.candidate',
                'wiraCallHistory.callingSheet',
                'wiraCallHistory.position',
            ])
            ->orderByDesc("$lt.id")
            ->paginate(20)
            ->withQueryString();

        $statusOptions = [
            'initiated'   => 'Initiated',
            'in_progress' => 'In Progress',
            'completed'   => 'Completed',
            'failed'      => 'Failed',
            'no_answer'   => 'No Answer',
            'busy'        => 'Busy',
        ];
        $positions = Position::whereIn('id', WiraCallHistory::where('user_id', Auth::id())->pluck('position_id'))->select('position_name', 'id')->get();

        if (in_array(Auth::user()->software_category, ['franchise-onrole', 'partner'])) {
            return view('partner.reports.alloted_calls', compact('calls', 'stats', 'allotedUsers', 'recruiters', 'statusOptions', 'positions'));
        }

        return view('reports.allotted_to_onrole', compact('calls', 'stats', 'allotedUsers', 'recruiters', 'statusOptions', 'positions'));
    }

    private function leadForRemark($id): array
    {
        $lead = LeadGenerate::with(['wiraCallHistory.user', 'allotedUser', 'user', 'candidate'])->find($id);

        if (!$lead) {
            return [null, 'Lead not found.'];
        }

        $related = array_filter([
            (int) $lead->added_by,
            (int) $lead->alloted_to,
            (int) ($lead->wiraCallHistory->user_id ?? 0),
        ]);

        if (!in_array((int) \Illuminate\Support\Facades\Auth::id(), $related, true)) {
            return [null, 'You are not allowed to view remarks for this candidate.'];
        }

        return [$lead, null];
    }

    public function leadRemarks($id)
    {
        [$lead, $error] = $this->leadForRemark($id);

        if (!$lead) {
            return response()->json(['success' => false, 'message' => $error], 403);
        }

        $fmt = fn($d) => $d ? \Carbon\Carbon::parse($d)->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : '';
        $h = $lead->wiraCallHistory;
        $timeline = [];

        // 1. Wira AI call
        if ($h) {
            $interest = $h->job_interest ?: $h->interest;
            $timeline[] = [
                'type'  => 'call',
                'title' => 'Wira AI Call',
                'text'  => trim(ucwords(str_replace(['_', '-'], ' ', (string) $h->status))
                    . ($interest ? ' · Interest: ' . ucfirst(strtolower($interest)) : '')),
                'by'    => $h->user->name ?? 'System',
                'at'    => $fmt($h->created_at),
            ];

            // 2. Allotment se pehle ka recruiter remark (jisne likha uska naam, caller ka nahi)
            if (!empty($h->recruiter_remark)) {
                $remarkBy = !empty($h->recruiter_remark_by)
                    ? User::where('id', $h->recruiter_remark_by)->value('name')
                    : null;

                $timeline[] = [
                    'type'  => 'before',
                    'title' => 'Remark Before Allotment',
                    'text'  => $h->recruiter_remark,
                    'by'    => $remarkBy ?: '-',
                    'at'    => $fmt($h->recruiter_remark_updated_at ?? $h->updated_at),
                ];
            }
        }

        // 3. Allotment
        $timeline[] = [
            'type'  => 'allot',
            'title' => 'Alloted',
            'text'  => 'Alloted to ' . ($lead->allotedUser->name ?? 'Unknown User'),
            'by'    => $lead->user->name ?? '-',
            'at'    => $fmt($lead->created_at),
        ];

        // 4. Allotment ke baad ke remarks
        $remarks = \Illuminate\Support\Facades\DB::table('lead_remarks as r')
            ->leftJoin('users as u', 'u.id', '=', 'r.user_id')
            ->where('r.lead_generate_id', $lead->id)
            ->orderBy('r.id')
            ->get(['r.remark', 'r.created_at', 'u.name']);

        foreach ($remarks as $r) {
            $timeline[] = [
                'type'  => 'after',
                'title' => 'Remark After Allotment',
                'text'  => $r->remark,
                'by'    => $r->name ?? '-',
                'at'    => $fmt($r->created_at),
            ];
        }

        return response()->json([
            'success'   => true,
            'candidate' => $lead->candidate->name ?? '',
            'timeline'  => $timeline,
        ]);
    }

    public function storeLeadRemark(Request $request, $id)
    {
        $request->validate([
            'remark' => 'required|string|max:2000',
        ]);

        [$lead, $error] = $this->leadForRemark($id);

        if (!$lead) {
            return response()->json(['success' => false, 'message' => $error], 403);
        }

        \Illuminate\Support\Facades\DB::table('lead_remarks')->insert([
            'lead_generate_id'     => $lead->id,
            'wira_call_history_id' => $lead->wira_call_histories_id,
            'user_id'              => \Illuminate\Support\Facades\Auth::id(),
            'remark'               => trim($request->remark),
            'created_at'           => now(),
            'updated_at'           => now(),
        ]);

        return $this->leadRemarks($lead->id);
    }
}
