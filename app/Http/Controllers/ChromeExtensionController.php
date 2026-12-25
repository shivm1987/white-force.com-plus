<?php

namespace App\Http\Controllers;

header('Access-Control-Allow-Origin: http://localhost:8100');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: X-Requested-With,Content-Type');
header('Access-Control-Allow-Methods: POST,GET,OPTIONS');

use Illuminate\Http\Request;
use App\Models\Candidate;
use App\Models\CandidateLoginUser;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use DB;

class ChromeExtensionController extends Controller
{

    private string $template  = 'start_hiring';
    private string $sourceApp = 'crome_extention';

    public function sendResponse($result, $message)
    {
        $response = [
            'status' => true,
            'data' => $result,
            'message' => $message,
        ];

        return response()->json($response, 200);
    }

    public function sendError($error, $errorMessages = [], $code = 200)
    {
        $response = [
            'status' => false,
            'message' => $error,
        ];
        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }
        return response()->json($response, $code);
    }

    public function userLoginFromExtension()
    {
        $message = "User Logged In Successfully.";
        $data = file_get_contents("php://input");
        $request = json_decode($data, TRUE);
        if ($request) {
            if (empty($request['email']) || empty($request['password'])) {
                $message = "Email and Password can not be empty.";
                return $this->sendError($message, $message);
            }

            $checklogin = User::where('email', $request['email'])->where('is_active', 1)->select('id', 'profile_image', 'name', 'email', 'contact', 'password')->first();
            if (!empty($checklogin)) {
                if (Hash::check($request['password'], $checklogin->password)) {
                    return $this->sendResponse($checklogin, $message);
                }
            }
            $message = "Invalid Username / Password.";
            return $this->sendError($message, $message);
        } else {
            $message = "Invalid Request.";
            return $this->sendError($message, $message);
        }
    }

    public function storeCandidateProfileData()
    {
        $message  = "Candidate Inserted Successfully.";
        $rawInput = file_get_contents("php://input");
        $request  = json_decode($rawInput, true);

        if (!$request || !is_array($request)) {
            $message = "Invalid Request";
            return $this->sendError($message, $message);
        }

        try {
            if (empty($request['email']) && empty($request['mobile'])) {
                $message = "Email and mobile can not be empty";
                return $this->sendError($message, $message);
            }
            if (empty($request['created_by'])) {
                $message = "You are not logged in";
                return $this->sendError($message, $message);
            }

            $candidate = null;
            if (!empty($request['email'])) {
                $candidate = Candidate::where('email', $request['email'])->select('email')->first();
            }
            if (!$candidate && !empty($request['mobile'])) {
                $candidate = Candidate::where('mobile', $request['mobile'])->select('mobile')->first();
            }
            if (!empty($candidate)) {
                $message = "User Already Exists";
                return $this->sendError($message, $message);
            }

            $dobTs = !empty($request['dob']) ? strtotime($request['dob']) : false;

            // Create new candidate
            $candidate = new Candidate();
            $candidate->name                       = $request['name'] ?? '';
            $candidate->email                      = $request['email'] ?? '';
            $candidate->mobile                     = $request['mobile'] ?? '';
            $candidate->preferred_location         = $request['pref_location'] ?? '';
            $candidate->current_location           = $request['current_location'] ?? '';
            $candidate->expected_salary            = $request['expected_salary'] ?? '';
            $candidate->date_of_birth              = $dobTs ? date('Y-m-d', $dobTs) : null;
            $candidate->gender                     = !empty($request['gender']) ? strtolower($request['gender']) : '';
            $candidate->marital_status             = !empty($request['marital_status']) ? strtolower($request['marital_status']) : '';
            $candidate->total_experience           = $request['total_experience'] ?? '';
            $candidate->experience                 = !empty($request['total_experience']) ? 'yes' : 'no';
            $candidate->current_title              = $request['current_designation'] ?? '';
            $candidate->skills                     = !empty($request['skills']) && is_array($request['skills']) ? implode(',', $request['skills']) : '';
            $candidate->current_salary             = $request['current_salary'] ?? '';
            $candidate->highest_qualification      = $request['highest_qualification'] ?? '';
            $candidate->highest_qualification_year = $request['highestQualification_year'] ?? '';
            $candidate->current_company            = $request['current_company'] ?? '';
            $candidate->created_by                 = $request['created_by'] ?? '';
            $candidate->source                     = $request['domain'] ?? 'Other';
            $candidate->notice_period              = !empty($request['notice_period']) ? json_encode($request['notice_period']) : '';
            $candidate->software_category          = User::where('id', $request['created_by'])->value('software_category') ?? 'onrole';


            $imgSrc = (!empty($request['imgSrc']) && (!isset($request['domain']) || $request['domain'] != "Job Hai"))
                ? (string) $request['imgSrc']
                : null;

            unset($request['resumeHTML'], $request['imgSrc']);

            $candidate->resume_parser_json     = json_encode($request);
            $candidate->parser_data_percentage = $this->calculateParserDataPercentage($candidate);

            $data          = $request;
            $plainPassword = null;

            DB::transaction(function () use (&$candidate, &$data, &$plainPassword) {
                $candidate->save();
                $data['id'] = $candidate->id;

                $candidateLoginUserData = [
                    'name'          => $candidate->name ?: null,
                    'email'         => $candidate->email,
                    'mobile'        => $candidate->mobile,
                    'slug'          => 'self',
                    'profile_image' => $data['profile_image'] ?? null,
                ];

                $loginUser = CandidateLoginUser::where('candidate_id', $candidate->id)->first();

                if ($loginUser) {
                    $loginUser->update($candidateLoginUserData);
                } else {
                    $plainPassword = \Illuminate\Support\Str::random(10);
                    CandidateLoginUser::create(array_merge($candidateLoginUserData, [
                        'candidate_id' => $candidate->id,
                        'password'     => Hash::make($plainPassword),
                    ]));
                }
            });

            if (!empty($candidate->resume_file)) {
                $data['resume_url'] = Storage::disk('s3')->url('candidate_resume/' . $candidate->resume_file);
            }

            $notifyData = array_merge($data, [
                'id'             => $candidate->id,
                'candidate_id'   => $candidate->id,
                'name'           => $candidate->name,
                'email'          => $candidate->email,
                'mobile'         => $candidate->mobile,
                'created_by'     => $candidate->created_by,
                'plain_password' => $plainPassword,
            ]);
            $imgSrcLocal = $imgSrc;
            $candidateId = $candidate->id;

            app()->terminating(function () use ($candidateId, $imgSrcLocal, $notifyData) {
                if (!empty($notifyData['email'])) {
                    try {
                        self::SendEmailToCandidates($notifyData);
                        \Log::info('Extension candidate email sent', ['candidate_id' => $candidateId]);
                    } catch (\Throwable $e) {
                        \Log::error('Chrome extension email failed: ' . $e->getMessage(), ['candidate_id' => $candidateId]);
                    }
                }

                if ($imgSrcLocal) {
                    try {
                        $ctx            = stream_context_create(['http' => ['timeout' => 10]]);
                        $pathParts      = explode('/', parse_url($imgSrcLocal, PHP_URL_PATH) ?: $imgSrcLocal);
                        $image_filename = time() . '_' . end($pathParts);

                        if (strlen($image_filename) < 255) {
                            $contents = @file_get_contents($imgSrcLocal, false, $ctx);
                            if ($contents !== false) {
                                Storage::disk('s3')->put('candidate_profile_pic/' . $image_filename, $contents, 'public');
                                Candidate::where('id', $candidateId)->update(['image' => $image_filename]);
                            }
                        }
                    } catch (\Throwable $e) {
                        \Log::error('Extension image upload failed: ' . $e->getMessage(), ['candidate_id' => $candidateId]);
                    }
                }
            });

            return $this->sendResponse($request, $message);
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            return $this->sendError($message, $message);
        }
    }

    private function calculateParserDataPercentage(Candidate $candidate): float
    {
        $fields = [
            'name',
            'email',
            'mobile',
            'preferred_location',
            'current_location',
            'expected_salary',
            'date_of_birth',
            'gender',
            'marital_status',
            'total_experience',
            'current_title',
            'skills',
            'current_salary',
            'highest_qualification',
            'highest_qualification_year',
            'current_company',
            'notice_period',
        ];

        $filled = 0;
        foreach ($fields as $field) {
            $value = $candidate->{$field};
            if ($value !== null && trim((string) $value) !== '') {
                $filled++;
            }
        }

        return round(($filled / count($fields)) * 100, 2);
    }

    public function uploadBase64File($candidate_id, $base64File)
    {

        $fileData = preg_replace('/^data:application\/pdf;base64,/', '', $base64File);
        $fileData = base64_decode($fileData);

        if (!$fileData) {
            return response()->json(['error' => 'Invalid PDF base64 string'], 400);
        }

        $fileName = uniqid() . '.pdf';
        Storage::disk('s3')->put($fileName, $fileData, 'public');

        $fileUrl = Storage::disk('s3')->url($fileName);
        $candidate = Candidate::find($candidate_id);
        $candidate->resume_file = $fileName;
        $candidate->save();
        return response()->json([
            'message' => 'PDF uploaded successfully to S3',
            'file_url' => $fileUrl,
        ]);
    }

    public function storeCandidateFromChromeExtention(Request $request)
    {
        $message = "Candidate Inserted Successfully.";

        $data = $request->json()->all();
        if (empty($data)) {
            $data = $request->all();
        }

        if (empty($data)) {
            return $this->sendError("Invalid Request", "Invalid Request");
        }

        try {
            if (empty($data['mobile'])) {
                return $this->sendError(
                    "Mobile can not be empty",
                    "Mobile can not be empty"
                );
            }

            if (empty($data['created_by'])) {
                return $this->sendError(
                    "You are not logged in",
                    "You are not logged in"
                );
            }

            // Duplicate check
            $candidate = null;

            if (!empty($data['email'])) {
                // MySQL collation case-insensitive hai, LOWER() lagane se index use nahi hota
                $candidate = Candidate::where('email', trim($data['email']))->first();
            }

            if (!$candidate && !empty($data['mobile'])) {
                $candidate = Candidate::where('mobile', $data['mobile'])->first();
            }

            if ($candidate) {
                return $this->sendError(
                    "User Already Exists",
                    "User Already Exists"
                );
            }

            $candidate = new Candidate();

            $parsed = $data['data'] ?? $data;

            // Basic Details
            $candidate->name   = $parsed['name'] ?? '';
            $candidate->email  = !empty($data['email'])
                ? $data['email']
                : (!empty($parsed['email']) ? $parsed['email'] : null);
            $candidate->mobile = !empty($data['mobile'])
                ? $data['mobile']
                : (!empty($parsed['mobile']) ? $parsed['mobile'] : null);

            $candidate->gender = !empty($parsed['gender'])
                ? strtolower($parsed['gender'])
                : '';

            // DOB
            if (!empty($parsed['dob']) && $parsed['dob'] != 'Not Mentioned') {
                $ts = strtotime($parsed['dob']);
                $candidate->date_of_birth = ($ts !== false) ? date('Y-m-d', $ts) : null;
            }

            // Experience
            $candidate->total_experience = $parsed['total_experience'] ?? '';
            $candidate->experience       = !empty($parsed['total_experience']) ? 'yes' : 'no';

            // Locations
            $candidate->current_location   = $parsed['current_location'] ?? '';
            $preferredLoc = $parsed['preferred_location']
                ?? $parsed['preferredLocation']          // Shine camelCase
                ?? $parsed['desired_job_location']
                ?? '';
            $candidate->preferred_location = is_array($preferredLoc)
                ? implode(', ', $preferredLoc)
                : $preferredLoc;

            // Salary
            $candidate->current_salary  = $parsed['current_salary']  ?? '';
            $candidate->expected_salary = $parsed['expected_salary'] ?? '';

            // Notice Period
            $candidate->notice_period = $parsed['notice_period'] ?? '';

            // Industry
            $candidate->industry = $parsed['desired_industry'] ?? '';

            // Designation / Functional Area
            $candidate->current_title = $parsed['functional_area']
                ?? $parsed['desired_functional_area']
                ?? '';

            // Qualification
            $candidate->highest_qualification      = $parsed['highest_qualification']     ?? '';
            $candidate->highest_qualification_year = $parsed['highestQualification_year'] ?? '';

            // Company
            $candidate->current_company = $parsed['current_company'] ?? '';

            // Skills
            if (!empty($parsed['skills'])) {
                $candidate->skills = is_array($parsed['skills'])
                    ? implode(',', $parsed['skills'])
                    : $parsed['skills'];
            }

            // Extra columns — cached
            $extraCols = \Illuminate\Support\Facades\Cache::remember('candidates_extra_cols', 86400, function () {
                return array_values(array_intersect(
                    ['career_objective', 'job_type', 'shift_type', 'team_size_handled'],
                    Schema::getColumnListing('candidates')
                ));
            });
            foreach ($extraCols as $col) {
                $candidate->{$col} = $parsed[$col] ?? null;
            }

            $candidate->created_by = $data['created_by'];
            $candidate->source     = $data['domain'] ?? 'Resume Parser';
            $candidate->added_from = 'extension';

            $candidate->software_category = User::where('id', $data['created_by'])
                ->value('software_category') ?? 'onrole';

            // Profile image response ke baad download hogi (neeche)
            $imgSrc = (!empty($data['imgSrc']) && (!isset($data['domain']) || $data['domain'] != "Job Hai"))
                ? (string) $data['imgSrc']
                : null;

            // Save
            if ($request->hasFile('resume')) {
                $filepath = time() . '_' . rand() . '.pdf';
                Storage::disk('public_uploads')->put('candidate_resume/' . $filepath, file_get_contents($request->file('resume')));
                $base_path = str_replace('src', '', base_path());
                $temppdfpath = $base_path . "/candidate_resume/" . $filepath;
                $convertedpdfpath = convertPdfVersion($temppdfpath);
                if (!empty($convertedpdfpath)) {
                    Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($convertedpdfpath), 'public');
                    unlink($convertedpdfpath);
                } else {
                    Storage::disk('s3')->put('candidate_resume/' . $filepath, file_get_contents($temppdfpath), 'public');
                }
                unlink($temppdfpath);
                $candidate->resume_file = $filepath;
            }
            $candidate->resume_parser_json = json_encode($data, JSON_UNESCAPED_UNICODE);
            $candidate->parser_data_percentage = 4.55;
            $candidate->is_active          = 1;
            $plainPassword = null;

            \Illuminate\Support\Facades\DB::transaction(function () use (&$candidate, &$data, &$plainPassword) {
                $candidate->save();
                $data['id'] = $candidate->id;

                $candidateLoginUserData = [
                    'name'          => $candidate->name ?: null,
                    'email'         => $candidate->email,
                    'mobile'        => $candidate->mobile,
                    'slug'          => 'self',
                    'profile_image' => $data['profile_image'] ?? null,
                ];

                $loginUser = CandidateLoginUser::where('candidate_id', $candidate->id)->first();

                if ($loginUser) {
                    $loginUser->update($candidateLoginUserData);
                } else {
                    $plainPassword = \Illuminate\Support\Str::random(10);
                    CandidateLoginUser::create(array_merge($candidateLoginUserData, [
                        'candidate_id' => $candidate->id,
                        'password'     => Hash::make($plainPassword),
                    ]));
                }
            });

            // Resume ka link response me
            if (!empty($candidate->resume_file)) {
                $data['resume_url'] = Storage::disk('s3')->url('candidate_resume/' . $candidate->resume_file);
            }

            // Har naye candidate pe WhatsApp + email (saved candidate ki values se)
            $notifyData = array_merge($data, [
                'id'             => $candidate->id,
                'candidate_id'   => $candidate->id,
                'name'           => $candidate->name,
                'email'          => $candidate->email,
                'mobile'         => $candidate->mobile,
                'created_by'     => $candidate->created_by,
                'plain_password' => $plainPassword,
            ]);
            $imgSrcLocal = $imgSrc;
            $candidateId = $candidate->id;

            // Response jaane ke baad chalega, extension ko wait nahi karna padega
            app()->terminating(function () use ($candidateId, $imgSrcLocal, $notifyData) {
                // 1. WhatsApp
                if (!empty($notifyData['mobile'])) {
                    try {
                        $wa = SendCromExtentionWhatsAppInfo($notifyData);
                        \Log::info('Extension candidate WhatsApp', [
                            'candidate_id' => $candidateId,
                            'status'       => $wa['status'] ?? null,
                            'message'      => $wa['message'] ?? null,
                        ]);
                    } catch (\Throwable $e) {
                        \Log::error('Crome extension WhatsApp failed: ' . $e->getMessage(), ['candidate_id' => $candidateId]);
                    }
                }

                // 2. Email
                if (!empty($notifyData['email'])) {
                    try {
                        self::SendEmailToCandidates($notifyData);
                        \Log::info('Extension candidate email sent', ['candidate_id' => $candidateId]);
                    } catch (\Throwable $e) {
                        \Log::error('Crome extension email failed: ' . $e->getMessage(), ['candidate_id' => $candidateId]);
                    }
                }

                // 3. Profile image (sabse aakhir me, kyunki ye slow hai)
                if ($imgSrcLocal) {
                    try {
                        $ctx            = stream_context_create(['http' => ['timeout' => 10]]);
                        $pathParts      = explode('/', parse_url($imgSrcLocal, PHP_URL_PATH) ?: $imgSrcLocal);
                        $image_filename = time() . '_' . end($pathParts);

                        if (strlen($image_filename) < 255) {
                            $contents = @file_get_contents($imgSrcLocal, false, $ctx);
                            if ($contents !== false) {
                                Storage::disk('s3')->put('candidate_profile_pic/' . $image_filename, $contents, 'public');
                                Candidate::where('id', $candidateId)->update(['image' => $image_filename]);
                            }
                        }
                    } catch (\Throwable $e) {
                        \Log::error('Extension image upload failed: ' . $e->getMessage(), ['candidate_id' => $candidateId]);
                    }
                }
            });

            return $this->sendResponse($data, $message);
        } catch (\Exception $e) {
            \Log::error('storeCandidateFromChromeExtention: ' . $e->getMessage());
            return $this->sendError($e->getMessage(), $e->getMessage());
        }
    }

    public function whatsappReport(Request $request)
    {
        $apiUrl = rtrim((string) config('services.wf_whatsapp.report_base_url'), '/') . '/api/whatsapp/external/messages';
        $apiKey = (string) config('services.wf_whatsapp.report_api_key');
        $perPage = 25;
        $page = max(1, (int) $request->input('page', 1));
        $authUser = Auth::user();

        if (in_array($authUser->role, ['assistant_manager', 'talent_acquisition', 'manager'])) {
            $teamIds = [$authUser->id];
        } else {
            $teamIds = array_unique(array_merge([$authUser->id], $authUser->descendantIds()));
        }
        $senders = User::whereIn('id', $teamIds)->where('is_active', 1)->orderBy('name')->get(['id', 'name']);

        $all = collect();
        $apiPage = 1;
        $totalPages = 1;

        do {
            $params = [
                'source_app'    => (string) config('services.wf_whatsapp.chrome_source_app'),
                'template_name' => $this->templateA,
                'page'       => $apiPage,
                'limit'      => 100, // Reduced to 100 per page to prevent timeouts
            ];

            // Agar search query recipient ke liye hai toh API level par bhej sakte hain
            if ($request->filled('q')) {
                $params['recipient_number'] = preg_replace('/\D/', '', $request->q);
            }

            if ($request->filled('from')) {
                $params['from'] = $request->from;
            }

            if ($request->filled('to')) {
                $params['to'] = $request->to;
            }

            try {
                $response = Http::withHeaders(['x-internal-api-key' => $apiKey])->timeout(20)->get($apiUrl, $params);

                if (!$response->successful()) {
                    \Log::error('WhatsApp API Error', [
                        'status' => $response->status(),
                        'body'   => $response->body()
                    ]);
                    break;
                }

                $json = $response->json();
                $messages = $json['messages'] ?? [];

                if (empty($messages)) {
                    break;
                }

                $all = $all->concat(collect($messages));
                $totalPages = (int) ($json['totalPages'] ?? 1);
                $apiPage++;
            } catch (\Throwable $e) {
                Log::error('WhatsApp Report Exception', [
                    'error' => $e->getMessage()
                ]);
                break;
            }

            // Safety limit: max 10 pages tak hi fetch karein taaki server hang na ho
        } while ($apiPage <= $totalPages && $apiPage <= 10);

        // dd($params, $this->templateA, $all->take(3)->map(fn($m) => [
        //     'template_name' => $m['template_name'] ?? null,
        //     'direction'     => $m['direction'] ?? null,
        //     'source_app'    => $m['source_app'] ?? null,
        //     'sent_at'       => $m['sent_at'] ?? null,
        // ])->all());

        // --------------------------------
        // 3. Outgoing Template Messages Mapping
        // --------------------------------
        // dd($all);
        $items = $all->filter(function ($m) {
            return strtolower($m['direction'] ?? '') === 'outgoing'
                && ($m['template_name'] ?? '') === 'candidate_profile_completion_reminder';
        })->map(function ($m) {
            $p = $m['template_params_json'] ?? [];

            if (is_string($p)) {
                $p = json_decode($p, true) ?? [];
            }

            if (!is_array($p)) {
                $p = [];
            }

            $name = $p['name'] ?? '';
            $email = $p['email'] ?? '';

            if (empty($name) && isset($p['body']) && is_array($p['body'])) {
                $name = $p['body']['name'] ?? '';
                $email = $p['body']['email'] ?? '';
            }

            // v1 API: params "1" (name) aur "9" ("Email: ...") key se aa sakte hain
            if (empty($name)) {
                $name = $p['1'] ?? ($m['recipient_name'] ?? '');
            }
            if (empty($email) && !empty($p['9']) && is_string($p['9'])) {
                $email = trim(preg_replace('/^Email:\s*/i', '', $p['9']));
            }

            // v1 API: params "1" (name) aur "9" ("Email: ...") key se aa sakte hain
            if (empty($name)) {
                $name = $p['1'] ?? ($m['recipient_name'] ?? '');
            }
            if (empty($email) && !empty($p['9']) && is_string($p['9'])) {
                $email = trim(preg_replace('/^Email:\s*/i', '', $p['9']));
            }

            // v1 API: params "1" (name) aur "9" ("Email: ...") key se aa sakte hain
            if (empty($name)) {
                $name = $p['1'] ?? ($m['recipient_name'] ?? '');
            }
            if (empty($email) && !empty($p['9']) && is_string($p['9'])) {
                $email = trim(preg_replace('/^Email:\s*/i', '', $p['9']));
            }

            return (object) [
                'id'            => $m['id'] ?? null,
                'candidate_id'  => $m['source_reference_id'] ?? '',
                'name'          => is_string($name) ? trim($name) : '',
                'email'         => is_string($email) ? trim($email) : '',
                'recipient'     => $m['recipient_number'] ?? '',
                'status'        => strtolower($m['status'] ?? ''),
                'user_id'       => (string) ($m['source_user_id'] ?? $m['sent_by'] ?? ''),
                'sender_name'   => $m['source_user_name'] ?? '',
                'message_id'    => $m['message_id'] ?? '',
                'error'         => $m['error_message'] ?? null,
                'sent_at'       => $m['sent_at'] ?? null,
                'template_name' => $m['template_name'] ?? '',
                'source_app'    => $m['source_app'] ?? '',
                'direction'     => $m['direction'] ?? '',
            ];
        })->sortByDesc('sent_at')->values();

        // v1 API se gaye messages me name/email params me nahi aate, isliye candidates table se bharte hain
        $missing = $items->filter(fn($i) => $i->name === '' && $i->candidate_id !== '');
        if ($missing->isNotEmpty() && function_exists('dec')) {
            $idMap = [];
            foreach ($missing as $i) {
                try {
                    $idMap[$i->candidate_id] = (int) dec($i->candidate_id);
                } catch (\Throwable $e) {
                    // galat/purana id skip
                }
            }

            $candidates = \Illuminate\Support\Facades\DB::table('candidates')
                ->whereIn('id', array_filter($idMap))
                ->get(['id', 'name', 'email'])
                ->keyBy('id');

            $items = $items->map(function ($i) use ($idMap, $candidates) {
                $c = $candidates[$idMap[$i->candidate_id] ?? 0] ?? null;
                if ($c) {
                    $i->name  = $i->name ?: trim((string) $c->name);
                    $i->email = $i->email ?: trim((string) $c->email);
                }
                return $i;
            });
        }
        // dd($items);
        // --------------------------------
        // 4. Role Based Filter
        // --------------------------------
        $teamIdsStr = array_map('strval', $teamIds);

        // Agar admin ya higher role hai (jiske descendants hain), toh filtering apply karein
        // if (!in_array($authUser->role, ['assistant_manager', 'talent_acquisition', 'manager'])) {
        //     $items = $items->filter(function ($i) use ($teamIdsStr) {
        //         return in_array($i->user_id, $teamIdsStr, true);
        //     })->values();
        // } else {
        //     // Apni khud ki entries ya jinka user_id match ho
        //     $items = $items->filter(function ($i) use ($teamIdsStr) {
        //         return in_array($i->user_id, $teamIdsStr, true);
        //     })->values();
        // }
        // dd($items);
        // --------------------------------
        // 5. Sender Filter
        // --------------------------------
        if ($request->filled('sender')) {
            $items = $items->filter(function ($i) use ($request) {
                return $i->user_id === (string) $request->sender;
            })->values();
        }

        // --------------------------------
        // 6. Candidate ID Filter
        // --------------------------------
        if ($request->filled('candidate_id')) {
            $items = $items->filter(function ($i) use ($request) {
                return (string) $i->candidate_id === (string) $request->candidate_id;
            })->values();
        }
        // dd($items);
        // --------------------------------
        // 7. Search Filter
        // --------------------------------
        if ($request->filled('search')) {
            $s = mb_strtolower($request->search);
            $items = $items->filter(function ($i) use ($s) {
                return str_contains(mb_strtolower($i->name), $s)
                    || str_contains(mb_strtolower($i->email), $s)
                    || str_contains(mb_strtolower($i->message_id), $s)
                    || str_contains(mb_strtolower($i->recipient), $s);
            })->values();
        }

        // --------------------------------
        // 8. Status Filter
        // --------------------------------
        if ($request->filled('status')) {
            $st = strtolower($request->status);
            $items = $items->filter(function ($i) use ($st) {
                if ($st === 'delivered') {
                    return in_array($i->status, ['delivered', 'read']);
                }
                return $i->status === $st;
            })->values();
        }
        // dd($items);
        // dd($request->all(), $items->take(3));
        // --------------------------------
        // 9. Summary (Calculated after all filters)
        // --------------------------------
        $summary = [
            'total_sent' => $items->count(),
            'unique'     => $items->pluck('recipient')->filter()->unique()->count(),
            'delivered'  => $items->filter(function ($i) {
                return in_array($i->status, ['delivered', 'read']);
            })->count(),
            'failed'     => $items->where('status', 'failed')->count(),
        ];

        // --------------------------------
        // 10. Manual Pagination on Collection
        // --------------------------------
        $currentPageItems = $items->slice(($page - 1) * $perPage, $perPage)->values();

        $reports = new LengthAwarePaginator(
            $currentPageItems,
            $items->count(),
            $perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->except('page')
            ]
        );

        return view('shine_data.chrome_data', compact('reports', 'summary', 'senders'));
    }

    public function storeCandidateData(Request $request)
    {
        $inserted = 0;
        $duplicates = 0;
        $failed = 0;
        $errors = [];
        $insertedMobiles = [];
        $duplicateMobiles = [];

        try {

            $payload = $request->all();
            if (isset($payload['candidates']) && is_array($payload['candidates'])) {
                $candidates = $payload['candidates'];
            } elseif (isset($payload[0]) && is_array($payload[0])) {
                $candidates = $payload;
            } else {
                $candidates = !empty($payload) ? [$payload] : [];
            }
            if (empty($candidates)) {
                return $this->sendError(
                    'Invalid Request',
                    'Candidate data is required'
                );
            }
            // Maximum 1000 candidates per request
            if (count($candidates) > 1000) {
                return $this->sendError(
                    'Limit Exceeded',
                    'Maximum 1000 candidates allowed per request'
                );
            }
            // Get default system user
            $defaultCreatedBy = config('services.shine_crawler.created_by');
            // Collect emails and mobile numbers
            $emails = [];
            $mobiles = [];
            foreach ($candidates as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $profile = isset($item['data']) && is_array($item['data']) ? $item['data'] : $item;

                $email = strtolower(trim(
                    $item['email'] ?? $profile['email'] ?? ''
                ));

                $mobile = trim(
                    (string) ($item['mobile'] ?? $profile['mobile'] ?? '')
                );

                if ($email !== '') {
                    $emails[] = $email;
                }

                if ($mobile !== '') {
                    $mobiles[] = $mobile;
                }
            }

            $emails = array_unique($emails);
            $mobiles = array_unique($mobiles);

            $existingQuery = Candidate::query();
            if (!empty($emails) || !empty($mobiles)) {
                $existingQuery->where(function ($query) use ($emails, $mobiles) {
                    if (!empty($emails)) {
                        $query->whereIn('email', $emails);
                    }
                    if (!empty($mobiles)) {
                        if (!empty($emails)) {
                            $query->orWhereIn('mobile', $mobiles);
                        } else {
                            $query->whereIn('mobile', $mobiles);
                        }
                    }
                });

                $existingCandidates = $existingQuery->get(['email', 'mobile']);
            } else {
                $existingCandidates = collect();
            }

            // Track existing email/mobile
            $existingEmails = [];
            $existingMobiles = [];

            foreach ($existingCandidates as $existing) {
                if (!empty($existing->email)) {
                    $existingEmails[strtolower(trim($existing->email))] = true;
                }
                if (!empty($existing->mobile)) {
                    $existingMobiles[trim((string) $existing->mobile)] = true;
                }
            }
            // Process each candidate independently
            foreach ($candidates as $index => $item) {
                try {
                    if (!is_array($item)) {
                        throw new \Exception('Invalid candidate format');
                    }
                    $profile = isset($item['data']) && is_array($item['data']) ? $item['data'] : $item;
                    $email = strtolower(trim($item['email'] ?? $profile['email'] ?? ''));
                    $mobile = trim((string) ($item['mobile'] ?? $profile['mobile'] ?? ''));
                    $name = $item['name'] ?? $profile['name'] ?? '';
                    // Required fields
                    if (empty($email) && empty($mobile)) {
                        throw new \Exception('Email or mobile required');
                    }
                    // Duplicate check
                    if (
                        ($email !== '' && isset($existingEmails[$email])) ||
                        ($mobile !== '' && isset($existingMobiles[$mobile]))
                    ) {
                        $duplicates++;
                        $duplicateMobiles[] = $mobile !== '' ? $mobile : $email;
                        continue;
                    }

                    // Created by from API or default system user
                    $createdBy = $item['created_by'] ?? $defaultCreatedBy;
                    if (empty($createdBy) || !User::where('id', $createdBy)->exists()) {
                        throw new \Exception('Valid system created_by user not found');
                    }
                    // Preferred locations
                    $preferredLocation = $profile['preferred_location'] ?? [];
                    if (is_array($preferredLocation)) {
                        $preferredLocation = implode(',', $preferredLocation);
                    }
                    // Skills
                    $skills = $profile['skills'] ?? [];
                    if (is_array($skills)) {
                        $skills = implode(',', $skills);
                    }
                    // DOB
                    $dob = null;
                    if (!empty($profile['dob'])) {
                        $timestamp = strtotime($profile['dob']);

                        if ($timestamp !== false) {
                            $dob = date('Y-m-d', $timestamp);
                        }
                    }
                    // Create candidate
                    $candidate = new Candidate();
                    $candidate->name = $name;
                    $candidate->email = $email;
                    $candidate->mobile = $mobile;
                    $candidate->preferred_location = $preferredLocation;
                    $candidate->current_location = $profile['current_location'] ?? '';
                    $candidate->current_salary = $profile['current_salary'] ?? '';
                    $candidate->expected_salary = $profile['expected_salary'] ?? '';
                    $candidate->date_of_birth = $dob;
                    $candidate->gender = !empty($profile['gender']) ? strtolower($profile['gender']) : '';
                    $candidate->marital_status = $profile['marital_status'] ?? '';
                    $candidate->total_experience = $profile['total_experience'] ?? '';
                    $candidate->experience = !empty($profile['total_experience']) ? 'yes' : 'no';
                    $candidate->current_title = $profile['current_designation'] ?? '';
                    $candidate->current_company = $profile['current_company'] ?? '';
                    $candidate->skills = $skills;
                    $candidate->highest_qualification = $profile['highest_qualification'] ?? '';
                    $candidate->highest_qualification_year = $profile['highestQualification_year'] ?? '';
                    $candidate->created_by = $createdBy;
                    $candidate->source = 'Shine_night_crawler';
                    $candidate->added_from = 'extension';
                    $noticePeriod = $profile['notice_period'] ?? '';
                    $candidate->notice_period = is_array($noticePeriod) ? json_encode($noticePeriod) : $noticePeriod;
                    $candidate->software_category = User::where('id', $createdBy)->value('software_category') ?? 'onrole';
                    $candidate->resume_parser_json = json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);


                    $plainPassword = null;
                    \Illuminate\Support\Facades\DB::transaction(function () use (&$candidate, &$data, &$plainPassword) {
                        $candidate->save();
                        $data['id'] = $candidate->id;

                        $candidateLoginUserData = [
                            'name'          => $candidate->name ?: null,
                            'email'         => $candidate->email,
                            'mobile'        => $candidate->mobile,
                            'slug'          => 'self',
                            'profile_image' => $data['profile_image'] ?? null,
                        ];

                        $loginUser = CandidateLoginUser::where('candidate_id', $candidate->id)->first();

                        if ($loginUser) {
                            $loginUser->update($candidateLoginUserData);
                        } else {
                            $plainPassword = \Illuminate\Support\Str::random(10);
                            CandidateLoginUser::create(array_merge($candidateLoginUserData, [
                                'candidate_id' => $candidate->id,
                                'password'     => Hash::make($plainPassword),
                            ]));
                        }
                    });

                    if ($plainPassword) {
                        try {
                            SendCromExtentionWhatsAppInfo(array_merge($data ?? [], [
                                'candidate_id'   => $candidate->id,
                                'name'           => $candidate->name,
                                'email'          => $candidate->email,
                                'mobile'         => $candidate->mobile,
                                'created_by'     => $createdBy,
                                'plain_password' => $plainPassword,
                            ]));
                        } catch (\Throwable $e) {
                            \Log::error('Crome extension WhatsApp failed: ' . $e->getMessage());
                        }
                    }

                    if ($email !== '') {
                        $existingEmails[$email] = true;
                    }
                    if ($mobile !== '') {
                        $existingMobiles[$mobile] = true;
                    }
                    $inserted++;
                    $insertedMobiles[] = $mobile !== '' ? $mobile : $email;
                } catch (\Throwable $e) {
                    $failed++;
                    $errors[] = [
                        'index' => $index,
                        'email' => $item['email'] ?? null,
                        'mobile' => $item['mobile'] ?? null,
                        'error' => $e->getMessage()
                    ];
                    \Log::error('Shine Candidate Import Failed', [
                        'index' => $index,
                        'error' => $e->getMessage()
                    ]);
                    continue;
                }
            }
            return $this->sendResponse([
                'total_received' => count($candidates),
                'inserted' => $inserted,
                'inserted_mobiles' => $insertedMobiles,
                'duplicates' => $duplicates,
                'duplicate_mobiles' => $duplicateMobiles,
                'failed' => $failed,
                'errors' => $errors
            ], 'Shine Candidate Import Completed');
        } catch (\Throwable $e) {
            \Log::error('Shine Bulk Import Error', [
                'error' => $e->getMessage(),
                'line' => $e->getLine()
            ]);
            return $this->sendError(
                'Import Failed',
                $e->getMessage()
            );
        }
    }

    function enc($candidateIds)
    {
        $key = substr(hash('sha256', config('services.shine_link.key')), 0, 16);
        $iv  = substr(md5(config('services.shine_link.key')), 0, 16);
        $raw = openssl_encrypt((string) $candidateIds, 'AES-128-CBC', $key, OPENSSL_RAW_DATA, $iv);
        return rtrim(strtr(base64_encode($raw), '+/', '-_'), '=');
    }

    public function SendEmailToCandidates($mailData)
    {
        $emailStatus = 'skipped';
        $mailResponse = null;

        // Candidate ID
        $candidateId = $mailData['candidate_id'] ?? null;

        // Validate candidate ID
        if (!$candidateId || !is_numeric($candidateId)) {
            \Log::warning('Candidate email skipped: invalid candidate ID', [
                'candidate_id' => $candidateId,
            ]);

            return [
                'email_status' => 'skipped',
                'candidate_id' => $candidateId,
                'recipient' => null,
            ];
        }

        $candidateId = (int) $candidateId;

        // Get candidate from database
        $c = \App\Models\Candidate::find($candidateId);

        if (!$c) {
            \Log::warning('Candidate email skipped: candidate not found', [
                'candidate_id' => $candidateId,
            ]);

            return [
                'email_status' => 'skipped',
                'candidate_id' => $candidateId,
                'recipient' => null,
            ];
        }

        // Profile percentage from database
        // NULL or invalid value = default 5%
        $pct = ($c && $c->parser_data_percentage !== null
            && is_numeric($c->parser_data_percentage))
            ? round((float) $c->parser_data_percentage, 2)
            : 45.00;

        $pct = max(0, min(100, $pct));

        $remaining = 100 - $pct;

        // Profile percentage colors and labels
        if ($pct < 40) {
            $barColor = '#e5484d';
            $barTrack = '#fde4e4';
            $tagBg = '#fde8e8';
            $tagColor = '#c62828';
            $tagText = 'NEEDS ATTENTION';
        } elseif ($pct < 70) {
            $barColor = '#ff8a00';
            $barTrack = '#ffe9cc';
            $tagBg = '#fff1dc';
            $tagColor = '#c25e00';
            $tagText = 'ALMOST THERE';
        } elseif ($pct < 100) {
            $barColor = '#13a35a';
            $barTrack = '#d6f3e3';
            $tagBg = '#e3f8ec';
            $tagColor = '#0f7f46';
            $tagText = 'GOOD PROGRESS';
        } else {
            $barColor = '#13a35a';
            $barTrack = '#d6f3e3';
            $tagBg = '#e3f8ec';
            $tagColor = '#0f7f46';
            $tagText = 'PROFILE COMPLETE';
        }

        // Candidate details
        $toEmail = trim($c->email ?? ($mailData['email'] ?? ''));
        $candidateName = trim($c->name ?? ($mailData['name'] ?? '')) ?: 'Candidate';

        // Sender details
        $authUser = auth()->user();

        $senderId = $mailData['sender_id'] ?? ($authUser->id ?? null);
        $senderName = $mailData['sender_name'] ?? ($authUser->name ?? null);

        // Encrypted candidate ID for profile link
        $encryptedCandidateId = enc($candidateId);
        $subject = 'New Career Opportunities';
        $profileUpdateLink = 'https://white-force.com/plus/fill-data/' . $encryptedCandidateId;
        $appDownloadLink = 'https://play.google.com/store/apps/details?id=com.whiteforce.hiringapp&hl=en_IN&pli=1';

        // Send email
        if ($toEmail !== '' && filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                \Illuminate\Support\Facades\Mail::send(
                    'emails.candidate-new-opportunity',
                    [
                        'candidateName'     => $candidateName,
                        'profileUpdateLink' => $profileUpdateLink,
                        'appDownloadLink'   => $appDownloadLink,

                        // Profile percentage
                        'pct'               => $pct,
                        'remaining'         => $remaining,
                        'barColor'          => $barColor,
                        'tagBg'             => $tagBg,
                        'tagColor'          => $tagColor,
                        'tagText'           => $tagText,
                        'barTrack'          => $barTrack,
                        // Login credentials
                        'showLogin' => !empty($mailData['plain_password'])
                            && (!empty($mailData['email']) || !empty($mailData['mobile'])),

                        'loginEmail'    => $mailData['email'] ?? '',
                        'loginMobile'   => $mailData['mobile'] ?? '',
                        'plainPassword' => $mailData['plain_password'] ?? '',
                    ],
                    function ($message) use ($toEmail, $candidateName, $subject) {
                        $message->to($toEmail, $candidateName)
                            ->subject($subject);
                    }
                );

                $emailStatus = 'sent';
                $mailResponse = [
                    'to' => $toEmail,
                    'link' => $profileUpdateLink,
                    'profile_percentage' => $pct,
                ];
            } catch (\Throwable $e) {
                $emailStatus = 'failed';
                $mailResponse = [
                    'exception' => get_class($e),
                    'message' => $e->getMessage(),
                    'to' => $toEmail,
                ];
                \Log::error('Chrome extension candidate email failed', [
                    'candidate_id' => $candidateId,
                    'error' => $e->getMessage(),
                ]);
            }
        } else {
            $mailResponse = [
                'message' => 'Invalid or missing email address',
                'to' => $toEmail,
            ];
            \Log::warning('Candidate email skipped: invalid or missing email', [
                'candidate_id' => $candidateId,
                'email' => $toEmail,
            ]);
        }

        // Save email report
        try {
            $row = [
                'source'              => 'extension',
                'source_reference_id' => $candidateId,
                'source_user_id'      => $senderId,
                'channel'             => 'email',
                'contact_person'      => $candidateName,
                'recipient'           => $toEmail,
                'subject'             => $subject,
                'template_name'       => 'candidate-new-opportunity',
                'status'              => $emailStatus,
                'sender_name'         => $senderName,
                'sender_id'           => $senderId,
                'error'               => mb_substr(
                    json_encode($mailResponse, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                    0,
                    60000
                ),
                'sent_at'             => $emailStatus === 'sent' ? now() : null,
                'created_at'          => now(),
                'updated_at'          => now(),
            ];

            $cols = \Illuminate\Support\Facades\Schema::getColumnListing('bulk_send_report');

            $row = array_intersect_key($row, array_flip($cols));

            \Illuminate\Support\Facades\DB::table('bulk_send_report')->insert($row);
        } catch (\Throwable $e) {

            \Log::error('bulk_send_report insert failed (shine_crowel)', [
                'candidate_id' => $candidateId,
                'error' => $e->getMessage(),
            ]);
        }

        return [
            'email_status' => $emailStatus,
            'candidate_id' => $candidateId,
            'recipient' => $toEmail,
            'profile_percentage' => $pct,
        ];
    }
}
