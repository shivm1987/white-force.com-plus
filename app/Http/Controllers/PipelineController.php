<?php

namespace App\Http\Controllers;

use App\Jobs\CandidateBatchHeader;
use Illuminate\Http\Request;
use App\Models\Position;
use App\Models\User;
use App\Models\Client;
use App\Models\Pipeline;
use App\Models\Candidate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;
use Illuminate\Support\Facades\Storage;
use Mpdf\Mpdf as Mpdf;
use GuzzleHttp\Client as GuzzleClient;
use Illuminate\Support\Facades\Http;
use App\Models\FranchiseAllocation;


use App\Models\Target;
use Exception;

class PipelineController extends Controller
{
    public function index($id)
    {
        $position = Position::with('findClientGet', 'pipeline.candidate')->find($id);
        $pipeline = $position->pipeline;
        $usersArr = array_unique($pipeline->pluck('created_by')->toArray() ?? []);
        $stages = $position->stagesArr;

        $users = User::whereIn('id', $usersArr)->get();

        foreach ($stages as $stage) {
            $$stage = $position->pipeline->where('stage', $stage)->count();
        }
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.pipeline', compact(
                'position',
                'users',
                'stages',
                'sourcing',
                'telephonic',
                'f2f',
                'not_attend',
                'rejected',
                'hot',
                'hold',
                'selected',
                'backout',
                'offered',
                'joined'
            ));
        }
        return view('pages.position.pipeline.pipeline', compact(
            'position',
            'users',
            'stages',
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined'
        ));
    }

    public function addCandidateToPipeline($position_id)
    {
        $user = Auth::user();
        $candidateList = Candidate::query();

        if ($user->software_category === 'partner') {
            $pipelineCandidates = Pipeline::where('position_id', $position_id)->where('created_by', $user->id)->pluck('candidate_id');
            $allotedCandidates = FranchiseAllocation::where('user_id', $user->id)->where('data_type', 'candidate')->pluck('data_id');
            $candidateList->whereIn('id', $allotedCandidates)->whereNotIn('id', $pipelineCandidates);
        } else {
            $pipelineCandidates = Pipeline::where('position_id', $position_id)->pluck('candidate_id');
            $candidateList->where([
                'software_category' => $user->software_category,
                'created_by'        => $user->id,
            ])->whereNotIn('id', $pipelineCandidates);
        }

        $candidateList = $candidateList
            ->select('id', 'name', 'email', 'mobile', 'created_by')
            ->orderBy('id', 'desc')
            ->paginate(10);

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.add_candidate_to_pipeline', compact('candidateList', 'position_id'));
        }

        return view('pages.position.pipeline.add_candidate_to_pipeline', compact('candidateList', 'position_id'));
    }

    public function assignToPipeline(Request $request)
    {
        try {
            $curQuarter = ceil(date('n') / 3);
            $curYear = date('Y');
            $positionId = $request->position_id;
            $candidateIds = array_unique($request->selectedCandidate ?? []);

            $reAddAfter = now()->subMonths(6);
            $pipelineCandidates = Pipeline::where('position_id', $positionId)->where('created_at', '>=', $reAddAfter)->pluck('candidate_id')->toArray();

            if (!empty($candidateIds) && empty(array_diff($candidateIds, $pipelineCandidates))) {
                return 2;
            }

            $position = Position::findOrFail($positionId);
            $stages = (new Position())->stagesArr;
            if (!empty($position->jd_json)) {
                $jdJson = json_decode($position->jd_json, true);
            } else {
                $jdJson = [
                    "job_title" => $position->position_name,
                    "industry" => $position->industry,
                    "skills" => $position->skill_set ? json_decode($position->skill_set, true) : [],
                    "experience" => ($position->min_year_exp ?? 0) . "-" . ($position->max_year_exp ?? 0) . " years",
                    "education" => [
                        [
                            "education_type" => $position->edu_qualification,
                            "education_name" => $position->specification,
                        ]
                    ],
                    "location" => [
                        "country" => $position->countries,
                        "state" => $position->states,
                        "city" => $position->city,
                        "postal_code" => $position->postal_code,
                    ],
                    "job_description" => strip_tags($position->job_description),
                    "gender" => $position->gender,
                ];
            }

            foreach ($candidateIds as $candidateId) {

                if (in_array($candidateId, $pipelineCandidates)) {
                    continue;
                }
                $candidate = Candidate::find($candidateId);
                if (!$candidate)
                    continue;
                if (!empty($candidate->resume_parser_json)) {
                    $resumeJson = json_decode($candidate->resume_parser_json, true);
                } else {
                    $resumeJson = [
                        "full_name" => $candidate->name,
                        "contact" => $candidate->mobile,
                        "email" => $candidate->email,
                        "experience" => $candidate->experience,
                        "industry" => $candidate->industry,
                        "skills" => $candidate->skills ? json_decode($candidate->skills, true) : [],
                        "experience_details" => [
                            [
                                "company_name" => $candidate->current_company,
                                "role" => $candidate->current_title,
                                "industry" => $candidate->industry,
                            ]
                        ],
                        "education" => [
                            [
                                "education_type" => $candidate->highest_qualification_type,
                                "education_name" => $candidate->highest_qualification,
                                "education_year" => $candidate->highest_qualification_year,
                            ]
                        ],
                        "location" => [
                            "country" => $candidate->country,
                            "state" => $candidate->state,
                            "city" => $candidate->city,
                            "postal_code" => $candidate->pin_code,
                            "address" => $candidate->address,
                        ]
                    ];
                }
                $similarityScore = null;
                $response = Http::withHeaders([
                    'x-api-key' => '1b2c3d4e-5f6a-7b8c-9d0e-1f2a3b4c5d6e',
                    'accept' => 'application/json',
                    'Content-Type' => 'application/json'
                ])->post(
                    "https://astro-buddy.in/parser/api/v1/jdresume/compareResumesJSON",
                    [
                        "jd" => $jdJson,
                        "resumes" => [$resumeJson]
                    ]
                );
                if ($response->successful()) {
                    $json = $response->json();
                    $similarityScore = $json['data'][1]['similarity_score'] ?? null;
                }
                
                $pipelines_check = Pipeline::where('position_id', $positionId)
                    ->where('candidate_id', $candidateId)
                    ->where('created_at', '>=', $reAddAfter)
                    ->exists();

                if ($pipelines_check) {
                    continue;
                }
                $pipe = new Pipeline();
                $pipe->position_id = $positionId;
                $pipe->stage = $stages[0];
                $pipe->candidate_id = $candidateId;
                $pipe->created_by = auth()->id();
                $pipe->owner = $position->created_by;
                $pipe->cre_quarter = $curQuarter;
                $pipe->cre_quarter_year = $curYear;
                $pipe->software_category = auth()->user()->software_category ?? 'onrole';
                $pipe->matching_percentage = $similarityScore;
                $pipe->save();


                $pipelineCandidates[] = $candidateId;
                CandidateBatchHeader::dispatch(
                    $pipe->id,
                    $pipe->position_id,
                    $pipe->candidate_id
                );
            }


            return 1;
        } catch (\Exception $e) {

            return $e->getMessage();
        }
    }

    public function getCandidateByQuery(Request $request)
    {
        $position_id = request('position_id');
        $pipeline_candidates = Pipeline::where('position_id', $position_id)->pluck('candidate_id')->toArray();

        if (Auth::user()->software_category == 'partner') {
            $allocatedCandidateIds = DB::table('franchise_allocations')->where('user_id', Auth::user()->id)->where('data_type', 'candidate')->pluck('data_id')->toArray();

            $candidateList = Candidate::where('is_active', 1)
                ->whereIn('id', $allocatedCandidateIds)
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . request('queryString') . '%')
                        ->orWhere('mobile', 'like', '%' . request('queryString') . '%')
                        ->orWhere('email', 'like', '%' . request('queryString') . '%');
                })
                ->whereNotIn('id', $pipeline_candidates)
                ->orderBy('id', 'desc')
                ->select('id', 'name', 'email', 'mobile', 'created_by')
                ->paginate(50);
        } else {

            $candidateList = Candidate::where(['is_active' => 1, 'software_category' => Auth::user()->software_category])
                ->orderBy('id', 'desc')
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . request('queryString') . '%')
                        ->orWhere('mobile', 'like', '%' . request('queryString') . '%')
                        ->orWhere('email', 'like', '%' . request('queryString') . '%');
                })
                ->whereNotIn('id', $pipeline_candidates);

            if ($request->checked) {
                $candidateList = $candidateList->select('id', 'name', 'email', 'mobile', 'created_by')->paginate(50);
            } else {
                $candidateList = $candidateList->where('created_by', Auth::user()->id)
                    ->select('id', 'name', 'email', 'mobile', 'created_by')->paginate(50);
            }
        }

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.add_candidate_to_pipeline', compact('candidateList', 'position_id'));
        }
        return view('pages.position.pipeline.candidate_result', compact('candidateList', 'position_id'));
    }

    public function candidateMoveToStage(Request $request)
    {
        $pipeline = Pipeline::findOrFail($request->pipeline);
        $pipeline->stage = $request->status;
        $pipeline->save();

        if ($request->status == 'not_attend') {
            try {
                \App\Services\NotAttendWhatsappService::sendForPipelines($pipeline->id);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("candidateMoveToStage auto whatsapp error: " . $e->getMessage());
            }
        }

        return 1;
    }

    public function openInterviewScheduleForm($pipeline)
    {
        $pipelineData = Pipeline::find($pipeline);

        $interview_date = $pipelineData->interview_date;
        $venue = $pipelineData->interview_venue;
        $interview_time_from = $pipelineData->interview_time_from;
        $interview_time_to = $pipelineData->interview_time_to;
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.interview_schedule', compact('pipeline', 'interview_date', 'venue', 'interview_time_from', 'interview_time_to'));
        }
        return view('pages.position.pipeline.interview_schedule', compact('pipeline', 'interview_date', 'venue', 'interview_time_from', 'interview_time_to'));
    }
    public function rejectByManager($pipeline)
    {
        $pipelineData = Pipeline::find($pipeline);
        $pipelineId = $pipelineData->id;
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.reject_by_manager_model', compact('pipelineId', 'pipelineData'));
        }
        return view('pages.position.pipeline.reject_by_manager_model', compact('pipelineId', 'pipelineData'));
    }
    public function rejectCandidateByManager(Request $request)
    {

        $pipelineId = $request->pipeline_id;
        $pipelineData = Pipeline::find($pipelineId);
        $pipelineData->rejected_by_manager = 1;
        $pipelineData->rejected_reason = $request->rejected_reason;
        $pipelineData->save();
        return redirect()->back()->with('success', 'Candidate rejected successfully');
    }

    public function openInterviewScheduleFormMultiple(Request $request)
    {
        $candidates = $request->candidates;
        $pipelines = Pipeline::with('candidate')->whereIn('id', $candidates)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.interview_schedule_bulk', compact('candidates', 'pipelines'));
        }
        return view('pages.position.pipeline.interview_schedule_bulk', compact('candidates', 'pipelines'));
    }
    public function openOfferedForm($pipeline)
    {

        $today = Carbon::now()->format('d-m-Y');
        $pipelineData = Pipeline::find($pipeline);
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.position.pipeline.candidateOffer', compact('pipeline', 'pipelineData', 'today'));
        }
        return view('pages.position.pipeline.candidateOffer', compact('pipeline', 'pipelineData', 'today'));
    }



    public function getCandidateAccrodingStage(Request $request)
    {
        $authUser = Auth::user();
        $currentStage = $request->stage;
        $position = Position::with('findClientGet', 'pipeline.candidate')->find($request->position);
        $candidates = $position->pipeline->where('stage', $currentStage);

        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {
            if ($authUser->role === 'assistant_manager') {
                $manager = getParent($authUser->id, 1);
                $teamIds = [$authUser->id]; //array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'talent_acquisition') {
                $manager = getParent($authUser->id, 2);
                $teamIds = [$authUser->id]; //array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'manager') {
                $teamIds = [$authUser->id];
                //$teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
            } else {
                $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
            }
            $candidates = $position->pipeline->whereIn('created_by', $teamIds)->where('stage', $currentStage);
            $candidates->load('latestInterviewReminder');
            return view('partner.pages.position.pipeline.stage-wise-pipeline_candidate', compact('candidates', 'currentStage', 'position'));
        }

        $candidates->load('latestInterviewReminder');
        return view('pages.position.pipeline.stage-wise-pipeline_candidate', compact('candidates', 'currentStage', 'position'));
    }


    public function interviewReminderCalls($pipeline, \App\Services\WiraInterviewReminderService $service)
    {
        $pipelineData = Pipeline::with('candidate', 'position')->findOrFail($pipeline);
        $reminders = $service->historyFor($pipelineData->id);
        $nextInterviewAt = $service->interviewAt($pipelineData);

        return view('pages.position.pipeline.interview_reminder_calls', compact('pipelineData', 'reminders', 'nextInterviewAt', 'service'));
    }


    public function pipelineStageUpdate(Request $request)
    {
        $changeStatus = Pipeline::find($request->pipeline);
        $changeStatus->stage = $request->stage;
        $changeStatus->save();

        if ($request->stage == 'not_attend' && $changeStatus) {
            try {
                \App\Services\NotAttendWhatsappService::sendForPipelines($changeStatus->id);
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error("pipelineStageUpdate auto whatsapp error: " . $e->getMessage());
            }
        }

        return 1;
    }

    public function candidateBatchHeader(Request $request, $pipeline_id, $position_id, $candidate_id)
    {
        $request->allowCredentials;
        $pipeline = Pipeline::find($pipeline_id);
        if (!$pipeline) {
            return response()->json(['status' => false, 'message' => 'Pipeline not found']);
        }
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        if (!$candidate || !$position) {
            return response()->json(['status' => false, 'message' => 'Candidate or Position not found']);
        }
        $val = function ($value, $default = '-') {
            return (isset($value) && $value !== '' && $value !== null) ? $value : $default;
        };
        try {
            $resume_json = json_decode($candidate->resume_parser_json, true) ?? [];
            $age = '-';
            if (!empty($candidate->date_of_birth)) {
                $age = Carbon::parse($candidate->date_of_birth)->age;
            }
            $location = $candidate->current_location
                ?? $candidate->city
                ?? ($resume_json['contact']['address'] ?? null)
                ?? $candidate->address;
            $gender = $candidate->gender ?? ($resume_json['gender'] ?? null);
            $languages = !empty($candidate->languages)
                ? array_map('trim', explode(',', $candidate->languages))
                : ($resume_json['languages'] ?? ["English"]);

            $payload = [
                "static" => true,
                "data" => [
                    "name"            => $val($candidate->name),
                    "designation"     => $val($position->position_name),
                    "age"             => $val($age),
                    "location"        => $val($location),
                    "gender"          => $val(ucfirst($gender)),
                    "languages"       => $languages,
                    "currentCompany"  => $val($candidate->current_company),
                    "currentPosition" => $val($candidate->current_title),
                    "currentSalary"   => $val($candidate->current_salary),
                    "expectedSalary"  => $val($candidate->expected_salary),
                    "totalExperience" => $val($candidate->total_experience),
                    "noticePeriod"    => $val($candidate->notice_period),
                    "degree"          => $val($candidate->highest_qualification),
                    "yearOfDegree"    => $val($candidate->highest_qualification_year),
                ],
            ];
            $response = Http::timeout(120)->post('https://astro-buddy.in/AI/create-official-batch-header', $payload);
            $result = $response->json();
            if (!empty($result['success']) && $result['success'] == true) {
                $publicUrl    = $result['data']['publicUrl'];
                $fileName     = $result['data']['fileName'];
                $mergedFileName = $fileName;

                $tmpDir     = storage_path('app/new_batch_tmp');
                $headerPath = $tmpDir . '/' . $fileName;
                $resumePath = $tmpDir . '/resume_' . $fileName;
                $mergedPath = $tmpDir . '/' . $mergedFileName;

                if (!is_dir($tmpDir)) mkdir($tmpDir, 0775, true);

                // ── Step 1: Batch header download from astro-buddy ──────────────────
                $headerContent = Http::timeout(60)->get($publicUrl)->body();
                file_put_contents($headerPath, $headerContent);

                // ── Step 2: Resume download from S3 ─────────────────────────────────
                $resumeDownloaded = false;
                if (!empty($candidate->resume_file)) {
                    $s3Key = 'candidate_resume/' . $candidate->resume_file;
                    try {
                        if (\Storage::disk('s3')->exists($s3Key)) {
                            $stream      = \Storage::disk('s3')->readStream($s3Key);
                            $localHandle = fopen($resumePath, 'wb');
                            stream_copy_to_stream($stream, $localHandle);
                            fclose($localHandle);
                            if (is_resource($stream)) fclose($stream);
                            $resumeDownloaded = true;
                            \Log::info('Resume downloaded: ' . $resumePath);
                        } else {
                            \Log::warning('Resume not found in S3: ' . $s3Key);
                        }
                    } catch (\Exception $e) {
                        \Log::error('Resume S3 fetch failed: ' . $e->getMessage());
                    }
                }

                // ── Step 3: Merge ───────────────────────────────────────────────────
                $finalPath = $headerPath; // fallback: header only

                if ($resumeDownloaded && file_exists($resumePath)) {
                    try {
                        $mpdf = new \Mpdf\Mpdf([
                            'tempDir' => $tmpDir,
                        ]);

                        // Batch header pages
                        $mpdf->showWatermarkImage = false;
                        $headerPageCount = $mpdf->SetSourceFile($headerPath);
                        for ($i = 1; $i <= $headerPageCount; $i++) {
                            $tpl  = $mpdf->importPage($i);
                            $size = $mpdf->getTemplateSize($tpl);
                            $mpdf->AddPage($size['width'] > $size['height'] ? 'L' : 'P');
                            $mpdf->useTemplate($tpl, 0, 0, $size['width'], $size['height'], true);
                        }

                        // Watermark on resume pages
                        $logoPath = public_path('logo/whiteforce.png');
                        if (file_exists($logoPath)) {
                            $mpdf->SetWatermarkImage($logoPath, 0.08);
                            $mpdf->showWatermarkImage = true;
                        }

                        // Resume pages
                        $resumePageCount = $mpdf->SetSourceFile($resumePath);
                        for ($i = 1; $i <= $resumePageCount; $i++) {
                            $tpl  = $mpdf->importPage($i);
                            $size = $mpdf->getTemplateSize($tpl);
                            $mpdf->AddPage($size['width'] > $size['height'] ? 'L' : 'P');
                            $mpdf->useTemplate($tpl, 0, 0, $size['width'], $size['height'], true);
                        }

                        $mpdf->Output($mergedPath, 'F');
                        $finalPath = $mergedPath;
                        \Log::info('Merged PDF: ' . $mergedPath);
                    } catch (\Exception $e) {
                        \Log::error('Merge failed: ' . $e->getMessage());
                        $finalPath = $headerPath; // fallback
                    }
                }

                // ── Step 4: Upload merged to S3 ─────────────────────────────────────
                $finalFileName = basename($finalPath);
                try {
                    \Storage::disk('s3')->put(
                        'candidate_batch_header/' . $finalFileName,
                        file_get_contents($finalPath),
                        'public'
                    );
                    \Log::info('Uploaded to S3: candidate_batch_header/' . $finalFileName);
                } catch (\Exception $e) {
                    \Log::error('S3 upload failed: ' . $e->getMessage());
                }

                // ── Step 5: Cleanup ─────────────────────────────────────────────────
                foreach ([$headerPath, $resumePath, $mergedPath] as $f) {
                    if ($f && file_exists($f)) @unlink($f);
                }

                // ── Step 6: DB save ─────────────────────────────────────────────────
                $pipeline->batch_header_file = $finalFileName;
                $pipeline->batch_header_date = now()->format('Y-m-d');
                $pipeline->save();

                // Final public URL
                $finalUrl = \Storage::disk('s3')->url('candidate_batch_header/' . $finalFileName);
                \Log::info('S3 Final URL: ' . $finalUrl);
                \Log::info('Final URL being sent: ' . $finalUrl);
                \Log::info('Final filename: ' . $finalFileName);

                return response()->json([
                    'status'    => true,
                    'message'   => 'New AI Batch header generated successfully 🎉',
                    'file_url'  => $finalUrl,
                    'file_name' => $finalFileName,
                ]);
            }
        } catch (\Exception $e) {
            \Log::error('generateNewBatchHeader failed: ' . $e->getMessage());
            return response()->json([
                'status'  => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // public function candidateBatchHeader($pipeline_id, $position_id, $candidate_id)
    // {
    //     $pipeline = Pipeline::find($pipeline_id);

    //     if (empty($pipeline)) {
    //         return 0;
    //     }

    //     $oldBatchHeaderFile = $pipeline->batch_header_file;
    //     $regenerateDate = '2026-09-18';
    //     if (!empty($oldBatchHeaderFile)) {
    //         if ($pipeline->batch_header_date !== $regenerateDate) {
    //             return 0;
    //         }
    //     }

    //     $candidate = Candidate::find($candidate_id);
    //     $position = Position::find($position_id);

    //     if (empty($candidate) || empty($position)) {
    //         return 0;
    //     }

    //     $document = new Mpdf([
    //         'mode' => 'utf-8',
    //         'format' => 'A4',
    //         'margin_header' => '0',
    //         'margin_top' => '5',
    //         'margin_left' => '8',
    //         'margin_right' => '8',
    //         'margin_bottom' => '5',
    //         'margin_footer' => '0',
    //     ]);

    //     $candidate_name = str_replace(' ', '_', $candidate->name);
    //     $filename = $candidate_name . '_' . rand() . '.pdf';
    //     $documentFileName = "/batch_header/" . $filename;

    //     $document->WriteHTML(
    //         view(
    //             'pages.batchHeader.batchheader',
    //             compact('candidate', 'position')
    //         )
    //     );

    //     Storage::disk('public_uploads')->put(
    //         $documentFileName,
    //         $document->Output($documentFileName, "S")
    //     );

    //     $batch_header_file =
    //         "/home/admin/web/white-force.com/public_html/plus/batch_header/"
    //         . $filename;

    //     $delete_file_array = [];

    //     $delete_file_array[] = $documentFileName;

    //     $updatedBatchHeader = null;
    //     $outputFilePath = null;

    //     if (
    //         !empty($candidate->resume_file) &&
    //         Storage::disk('s3')->exists(
    //             'candidate_resume/' . $candidate->resume_file
    //         )
    //     ) {

    //         try {

    //             $candidate_resume_path =
    //                 "batch_header/candidate_resume/" . $filename;

    //             Storage::disk('public_uploads')->put(
    //                 $candidate_resume_path,
    //                 file_get_contents(
    //                     Storage::disk('s3')->url(
    //                         'candidate_resume/' . $candidate->resume_file
    //                     )
    //                 )
    //             );

    //             $candidate_resume =
    //                 '/home/admin/web/white-force.com/public_html/plus/'
    //                 . $candidate_resume_path;

    //             /*
    //             |--------------------------------------------------------------------------
    //             | Merge Batch Header + Resume
    //             |--------------------------------------------------------------------------
    //             */

    //             $mpdf = new Mpdf();

    //             $mpdf->SetSourceFile($batch_header_file);

    //             for (
    //                 $i = 1;
    //                 $i <= $this->count($batch_header_file);
    //                 $i++
    //             ) {

    //                 $mpdf->AddPage();

    //                 $mpdf->useTemplate(
    //                     $mpdf->importPage($i)
    //                 );
    //             }


    //             $mpdf->SetWatermarkImage(
    //                 '/home/admin/web/white-force.com/public_html/plus/logo/whiteforce.png'
    //             );

    //             $mpdf->showWatermarkImage = true;

    //             $mpdf->SetSourceFile($candidate_resume);

    //             for (
    //                 $i = 1;
    //                 $i <= $this->count($candidate_resume);
    //                 $i++
    //             ) {

    //                 $mpdf->AddPage();

    //                 $mpdf->useTemplate(
    //                     $mpdf->importPage($i)
    //                 );
    //             }

    //             $outputFilePath =
    //                 '/home/admin/web/white-force.com/public_html/plus/'
    //                 . 'batch_header/merged_pdf/'
    //                 . $filename;

    //             $mpdf->Output(
    //                 $outputFilePath,
    //                 'F'
    //             );

    //             $updatedBatchHeader = $this->removeContactDetails(
    //                 $outputFilePath,
    //                 $candidate->mobile,
    //                 $candidate->email,
    //                 $filename
    //             );

    //             $delete_file_array[] = $candidate_resume_path;
    //             $delete_file_array[] =
    //                 'batch_header/merged_pdf/' . $filename;

    //             $delete_file_array[] =
    //                 'batch_header/updated_batch_header/' . $filename;
    //         } catch (\Exception $e) {

    //             \Log::error(
    //                 'Batch Header Resume Merge Error',
    //                 [
    //                     'pipeline_id' => $pipeline_id,
    //                     'candidate_id' => $candidate_id,
    //                     'error' => $e->getMessage(),
    //                 ]
    //             );
    //         }
    //     }

    //     $final_batch_header_file =
    //         !empty($updatedBatchHeader)
    //         ? $updatedBatchHeader
    //         : (
    //             !empty($outputFilePath)
    //             ? $outputFilePath
    //             : $batch_header_file
    //         );

    //     $newS3Path = "candidate_batch_header/" . $filename;

    //     Storage::disk('s3')->put(
    //         $newS3Path,
    //         file_get_contents($final_batch_header_file),
    //         'public'
    //     );


    //     Storage::disk('public_uploads')->delete(
    //         $delete_file_array
    //     );


    //     $candidate_details = $candidate->resume_parser_json;
    //     $position_details = $position->jd_json;
    //     $matching = new RelatedCandidateController();


    //     if (
    //         !empty($oldBatchHeaderFile) &&
    //         $oldBatchHeaderFile !== $filename
    //     ) {

    //         $oldS3Path =
    //             "candidate_batch_header/" . $oldBatchHeaderFile;

    //         if (Storage::disk('s3')->exists($oldS3Path)) {

    //             Storage::disk('s3')->delete($oldS3Path);
    //         }
    //     }

    //     $pipeline->batch_header_file = $filename;
    //     $pipeline->batch_header_date = date('Y-m-d');
    //     $pipeline->save();

    //     return 1;
    // }
    // public function candidateBatchHeader($pipeline_id, $position_id, $candidate_id)
    // {
    //     $pipeline = Pipeline::find($pipeline_id);
    //     if (empty($pipeline) || !empty($pipeline->batch_header_file)) {
    //         return 0;
    //     }
    //     $candidate = Candidate::find($candidate_id);
    //     $position = Position::find($position_id);

    //     $document = new Mpdf([
    //         'mode' => 'utf-8',
    //         'format' => 'A4',
    //         'margin_header' => '0',
    //         'margin_top' => '5',
    //         'margin_left' => '8',
    //         'margin_right' => '8',
    //         'margin_bottom' => '5',
    //         'margin_footer' => '0',
    //     ]);
    //     $candidate_name = str_replace(' ', '_', $candidate->name);
    //     $filename = $candidate_name . '_' . rand() . '.pdf';
    //     $documentFileName = "/batch_header/" . $filename;

    //     $header = [
    //         'Content-Type' => 'application/pdf',
    //         'Content-Disposition' => 'inline; filename="' . $documentFileName . '"'
    //     ];

    //     $document->WriteHTML(view('pages.batchHeader.batchheader', compact('candidate', 'position')));
    //     Storage::disk('public_uploads')->put($documentFileName, $document->Output($documentFileName, "S"));
    //     $batch_header_file = "/home/admin/web/white-force.com/public_html/plus/batch_header/" . $filename;

    //     $delete_file_array = [];
    //     array_push($delete_file_array, $documentFileName);

    //     if (!empty($candidate->resume_file) && Storage::disk('s3')->exists('candidate_resume/' . $candidate->resume_file)) {
    //         try {
    //             $candidate_resume_path = "batch_header/candidate_resume/" . $filename;

    //             Storage::disk('public_uploads')->put($candidate_resume_path, file_get_contents(Storage::disk('s3')->url('candidate_resume/' . $candidate->resume_file)));

    //             $candidate_resume = '/home/admin/web/white-force.com/public_html/plus/' . $candidate_resume_path;

    //             $mpdf = new Mpdf();
    //             $mpdf->SetSourceFile($batch_header_file);
    //             for ($i = 1; $i <= $this->count($batch_header_file); $i++) {
    //                 $mpdf->AddPage();
    //                 $mpdf->useTemplate($mpdf->importPage($i));
    //             }

    //             $mpdf->SetWatermarkImage('/home/admin/web/white-force.com/public_html/plus/logo/whiteforce.png');
    //             $mpdf->showWatermarkImage = true;

    //             $mpdf->SetSourceFile($candidate_resume);
    //             for ($i = 1; $i <= $this->count($candidate_resume); $i++) {
    //                 $mpdf->AddPage();
    //                 $mpdf->useTemplate($mpdf->importPage($i));
    //             }

    //             $outputFilePath = '/home/admin/web/white-force.com/public_html/plus/batch_header/merged_pdf/' . $filename;
    //             $mpdf->Output($outputFilePath, 'F');

    //             $updatedBatchHeader = $this->removeContactDetails($outputFilePath, $candidate->mobile, $candidate->email, $filename);
    //             array_push($delete_file_array, $candidate_resume_path);
    //             array_push($delete_file_array, 'batch_header/merged_pdf/' . $filename);
    //             array_push($delete_file_array, 'batch_header/updated_batch_header/' . $filename);
    //         } catch (\Exception $e) {
    //         }
    //     }

    //     $final_batch_header_file = !empty($updatedBatchHeader) ? $updatedBatchHeader : (!empty($outputFilePath) ? $outputFilePath : $batch_header_file);

    //     Storage::disk('s3')->put("candidate_batch_header/" . $filename, file_get_contents($final_batch_header_file), 'public');
    //     Storage::disk('public_uploads')->delete($delete_file_array);

    //     //matching
    //     $candidate_details = $candidate->resume_parser_json;
    //     $position_details = $position->jd_json;

    //     $matching = new RelatedCandidateController();


    //     $pipeline->batch_header_file = $filename;
    //     $pipeline->batch_header_date = date('Y-m-d');
    //     $pipeline->save();
    // }

    public function removeContactDetails($filePath = null, $phone = null, $email = null, $filename = null)
    {

        $apiKey = 'shainki.whiteforce@gmail.com_OAzAJF1PJa1v01AgXwjrNVd6AGHUtJPa0tmwNXFvIMEFwwMj8DvxcIJ98Tl8Ug5i';

        $client = new GuzzleClient();

        // Step 1: Upload the PDF to PDF.co
        $uploadResponse = $client->post('https://api.pdf.co/v1/file/upload', [
            'headers' => [
                'x-api-key' => $apiKey,
            ],
            'multipart' => [
                [
                    'name' => 'file',
                    'contents' => fopen($filePath, 'r'),
                    'filename' => $filename,
                ]
            ]
        ]);

        // Log the full response for debugging
        $uploadResult = json_decode($uploadResponse->getBody(), true);

        // Check if the response contains the 'url' and 'id' fields
        if (!empty($uploadResult['url'])) {
            $fileUrl = $uploadResult['url'];  // File URL for redaction

            // Step 2: Perform text replacement (redaction)
            $response = $client->post('https://api.pdf.co/v1/pdf/edit/delete-text', [
                'headers' => [
                    'x-api-key' => $apiKey,
                    'Content-Type' => 'application/json',
                ],
                'json' => [
                    'url' => $fileUrl,
                    'searchStrings' => [$phone, $email],
                    'replacementStrings' => ['[REDACTED]'],
                    'name' => $filename,
                ]
            ]);

            $result = json_decode($response->getBody(), true);

            if (!empty($result['url'])) {
                // Download the processed PDF
                $updateResumePath = "batch_header/updated_batch_header/" . $filename;
                Storage::disk('public_uploads')->put($updateResumePath, file_get_contents($result['url']));
                return "/home/admin/web/white-force.com/public_html/plus/" . $updateResumePath;
                // return back()->with([
                //     'success' => 'Phone number redacted successfully via PDF.co',
                //     'filename' => $filename,
                // ]);
            } else {
                return false;
            }
        }
    }

    public function downloadSingleBatchHeader($filename)
    {
        if (Storage::disk('s3')->exists('candidate_batch_header/' . $filename)) {
            $file = Storage::disk('s3')->get('candidate_batch_header/' . $filename);
            return response($file, 200)
                ->header('Content-Type', Storage::disk('s3')->mimeType('candidate_batch_header/' . $filename))
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
        }
        if (str_contains($filename, 'full_packet_')) {
            $url = "https://astro-buddy.in/AI/assets/official_full_packets/" . $filename;
            return redirect()->away($url);
        }
        abort(404);
    }

    // public function downloadSingleBatchHeader($filename)
    // {

    //     if (Storage::disk('s3')->exists('candidate_batch_header/' . $filename)) {
    //         $file = Storage::disk('s3')->get('candidate_batch_header/' . $filename);
    //         return response($file, 200)->header('Content-Type', Storage::disk('s3')->mimeType('candidate_batch_header/' . $filename))->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    //     }
    // }

    public function count($path)
    {
        $pdf = file_get_contents($path);
        $number = preg_match_all("/\/Page\W/", $pdf, $dummy);
        return $number;
    }


    // public function downloadBulkBatchHeader(Request $request)
    // {
    //     $all_ids = explode(",", $request->selected_pipeline_ids);
    //     $batchHeaderFiles = Pipeline::whereIn('id', $all_ids)->whereNotNull('batch_header_file')->pluck('batch_header_file')->toArray();

    //     if (empty($batchHeaderFiles)) {
    //         return response()->json(['error' => 'Please generate batch header first'], 500);
    //     }

    //     $zip = new ZipArchive();
    //     $zip_file = base_path();
    //     $zip_file = str_replace("src", "files.zip", $zip_file);
    //     if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
    //         foreach ($batchHeaderFiles as $file) {
    //             $fileContents = Storage::disk('s3')->get('candidate_batch_header/' . $file);
    //             $fileName = basename($file);
    //             $zip->addFromString($fileName, $fileContents);
    //         }
    //         $zip->close();
    //         $headers = [
    //             'Content-Type' => 'application/zip',
    //             'Content-Disposition' => 'attachment; filename="files.zip"',
    //         ];
    //         return response()->download($zip_file, 'files.zip', $headers);
    //     } else {
    //         return response()->json(['error' => 'Failed to open zip archive'], 500);
    //     }
    // }

    public function downloadBulkBatchHeader(Request $request)
    {
        $all_ids = explode(",", $request->selected_pipeline_ids);
        $batchHeaderFiles = Pipeline::whereIn('id', $all_ids)
            ->whereNotNull('batch_header_file')
            ->pluck('batch_header_file')
            ->toArray();
        if (empty($batchHeaderFiles)) {
            return response()->json(['error' => 'Please generate batch header first'], 500);
        }
        $zip = new ZipArchive();
        $zip_file = storage_path('app/files.zip');
        if ($zip->open($zip_file, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            foreach ($batchHeaderFiles as $file) {
                $fileName = basename($file);
                if (Storage::disk('s3')->exists('candidate_batch_header/' . $file)) {
                    $fileContents = Storage::disk('s3')->get('candidate_batch_header/' . $file);
                    $zip->addFromString($fileName, $fileContents);
                } elseif (str_contains($file, 'full_packet_')) {
                    $url = "https://astro-buddy.in/AI/assets/official_full_packets/" . $file;
                    try {
                        $response = Http::timeout(120)->get($url);
                        if ($response->successful()) {
                            $zip->addFromString($fileName, $response->body());
                        }
                    } catch (\Exception $e) {
                        \Log::error("Bulk download AI file error: " . $e->getMessage());
                    }
                } elseif (str_contains($file, 'batch_header_')) {

                    $url = "https://astro-buddy.in/AI/assets/official_batch_headers/" . $file;
                    try {
                        $response = Http::timeout(120)->get($url);
                        if ($response->successful()) {
                            $zip->addFromString($fileName, $response->body());
                        }
                    } catch (\Exception $e) {
                        \Log::error("Bulk download AI file error: " . $e->getMessage());
                    }
                }
            }
            $zip->close();
            return response()->download($zip_file, 'batch_headers.zip')->deleteFileAfterSend(true);
        }
        return response()->json(['error' => 'Failed to create zip'], 500);
    }

    public function matching_percentage()
    {
        $candidate = Candidate::find(109);
        $position = Position::find(47);

        $candidate_details = json_decode($candidate->resume_parser_json, true);
        $position_details = json_decode($position->jd_json, true);
        $candidate_skills = array_unique(array_merge(explode(',', $candidate->skills), array_unique($candidate_details['Skills'])));
        $position_skills = array_unique(array_merge(explode(',', $position->skill_set), array_unique($position_details['Tools_and_technologies']), array_unique($position_details['Concept'])));

        $matched_skills = array_intersect($candidate_skills, $position_skills);

        $skill_percentage = count($matched_skills) * 10;
    }

    public function deleteBatchHeader()
    {
        $startDate = Carbon::now()->subDays(15)->toDateString();
        $getBatchHeaders = Pipeline::whereNotNull('batch_header_file')->where('batch_header_date', '<=', $startDate)->get();
        foreach ($getBatchHeaders as $batchHeader) {
            if (Storage::disk('s3')->exists('candidate_batch_header/' . $batchHeader->batch_header_file)) {
                Storage::disk('s3')->delete('candidate_batch_header/' . $batchHeader->batch_header_file);
            }
            $batchHeader->batch_header_file = null;
            $batchHeader->batch_header_date = null;
            $batchHeader->save();
        }
    }

    public function removeCandidateFromPipeline(Request $request)
    {
        $candidates =  $request->candidates ?? [];
        if (!empty($candidates)) {
            Pipeline::whereIn('id', $request->candidates)->delete();
            return 1;
        }
        return 0;
    }

    function openJoinedForm($pipeline)
    {
        $position = Pipeline::with('position')->find($pipeline);
        $previous_stage = request('previous_stage');
        return view('pages.position.pipeline.candidate_join', compact('pipeline', 'position', 'previous_stage'));
    }


    function savedJoinedDetails(Request $request)
    {
        $pipeline = Pipeline::find($request->pipeline);
        $candidate = Candidate::find($pipeline->candidate_id);

        if (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {
            $aadhar = $request->input('aadhar_number');
            if (empty($aadhar) || !$this->verifyVerhoeff($aadhar)) {
                return response()->json(['error' => 'Invalid Aadhaar number (Verhoeff checksum failed).'], 422);
            }
            $candidate->aadhar_card = $aadhar;
        }

        $pipeline->position->management_fee = $request->management_fee;
        $pipeline->position->flat_amount = $request->flat_amount;
        $pipeline->position->save();

        if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
            $fee = $request->management_fee;
            if ($fee == '0') {
                $value = $request->flat_amount;
            } else if ($fee == '8.33') {
                $value = $pipeline->actual_ctc ?? 0;
            } else {
                $value = round(($pipeline->actual_ctc * $fee * 12) / 100);
            }

            $pipeline->offerd_ctc = $value;
            $pipeline->save();
        }

        if (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {

            if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
                $image = $request->file('offerLetter');
                $image_name = $image->getClientOriginalName();
                $path = '/offerLetter/';
                $image->move(public_path() . $path, $image_name);
                $candidate->offer_letter = $path . $image_name;
            }
        } else if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {

            if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
                $image = $request->file('offerLetter');
                $image_name = $image->getClientOriginalName();
                $path = '/offerLetter/';
                $image->move(public_path() . $path, $image_name);
                $candidate->offer_letter = $path . $image_name;
            }
        }
        $candidate->save();


        $curQuarter = ceil(date('n', time()) / 3);
        $curYear = date('Y');
        $pipeline->join_quarter = $curQuarter;
        $pipeline->join_quarter_year = $curYear;
        $pipeline->stage = 'joined';
        $pipeline->is_joined = '1';
        $pipeline->save();
        return 1;
    }

    // function openJoinedForm($pipeline)
    // {
    //     $position = Pipeline::with('position')->find($pipeline);
    //     return view('pages.position.pipeline.candidate_join', compact('pipeline', 'position'));
    // }


    // function savedJoinedDetails(Request $request)
    // {
    //     $pipeline = Pipeline::find($request->pipeline);
    //     $pipeline->position->management_fee = $request->management_fee;
    //     $pipeline->position->flat_amount = $request->flat_amount;
    //     $pipeline->position->save();

    //     if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
    //         $fee = $request->management_fee;
    //             if ($fee == '0') {
    //                    $value = $request->flat_amount;
    //             } else if ($fee == '8.33') {
    //                 $value = $pipeline->actual_ctc ?? 0;
    //             } else {
    //                 $value = round(($pipeline->actual_ctc * $fee * 12) / 100);
    //             }

    //         $pipeline->offerd_ctc = $value;
    //         $pipeline->save();
    //     }

    //     $candidate = Candidate::find($pipeline->candidate_id);

    //     if (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {

    //         if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
    //             $image = $request->file('offerLetter');
    //             $image_name = $image->getClientOriginalName();
    //             $path = '/offerLetter/';
    //             $image->move(public_path() . $path, $image_name);
    //             $candidate->offer_letter = $path . $image_name;
    //         }
    //     } else if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {

    //         if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
    //             $image = $request->file('offerLetter');
    //             $image_name = $image->getClientOriginalName();
    //             $path = '/offerLetter/';
    //             $image->move(public_path() . $path, $image_name);
    //             $candidate->offer_letter = $path . $image_name;
    //         }
    //     }
    //     $candidate->save();


    //     $curQuarter = ceil(date('n', time()) / 3);
    //     $curYear = date('Y');
    //     $pipeline->join_quarter = $curQuarter;
    //     $pipeline->join_quarter_year = $curYear;
    //     $pipeline->stage = 'joined';
    //     $pipeline->is_joined = '1';
    //     $pipeline->save();
    //     return 1;
    // }

    function old_savedJoinedDetails(Request $request)
    {
        $pipeline = Pipeline::find($request->pipeline);
        $pipeline->position->management_fee = $request->management_fee;
        $pipeline->position->flat_amount = $request->flat_amount;
        $pipeline->position->save();

        if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
            $fee = $request->management_fee;
            if ($fee) {
                if ($fee == '0') {
                    $value = $request->flat_amount;
                } else if ($fee == '8.33') {
                    $value = $pipeline->actual_ctc ?? 0;
                } else {
                    $value = round(($pipeline->actual_ctc * $fee * 12) / 100);
                }
            }
            $pipeline->offerd_ctc = $value;
            $pipeline->save();
        }

        $candidate = Candidate::find($pipeline->candidate_id);
        // Get Target

        // Auth::user()->checkTarget()
        $lastInsertedRecord = Target::where('user_id', $pipeline->created_by)->orderBy('id', 'desc')->first();
        if (!$lastInsertedRecord) {
            return 0;
        }

        if (in_array(Auth::user()->software_category, OFFROLE_CATEGORY())) {

            // $candidate->uan = $request->uan_esic;
            // $candidate->is_payroll = $request->is_payroll;
            // $candidate->companytype = $request->company_type;

            if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
                $image = $request->file('offerLetter');
                $image_name = $image->getClientOriginalName();
                $path = '/offerLetter/';
                $image->move(public_path() . $path, $image_name);
                $candidate->offer_letter = $path . $image_name;
            }
        } else if (in_array(Auth::user()->software_category, ONROLE_CATEGORY())) {
            // $candidate->uan = $request->uan_esic;
            // $candidate->is_payroll = $request->is_payroll;
            // $candidate->companytype = $request->company_type;

            if (!empty($request->offerLetter) && $request->hasFile('offerLetter')) {
                $image = $request->file('offerLetter');
                $image_name = $image->getClientOriginalName();
                $path = '/offerLetter/';
                $image->move(public_path() . $path, $image_name);
                $candidate->offer_letter = $path . $image_name;
            }
        }
        $candidate->save();



        // Target Calculation
        if ($lastInsertedRecord) {
            // Target Calculations
            $lastInsertedRecord->complete = $lastInsertedRecord->complete + $pipeline->offerd_ctc;
            $lastInsertedRecord->remaining = $lastInsertedRecord->remaining - $pipeline->offerd_ctc;
            $lastInsertedRecord->save();

            //Save Joining Details
            $curQuarter = ceil(date('n', time()) / 3);
            $curYear = date('Y');
            $pipeline->join_quarter = $curQuarter;
            $pipeline->join_quarter_year = $curYear;
            $pipeline->stage = 'joined';
            $pipeline->is_joined = '1';
            $pipeline->save();
            return 1;
        } else {
            return 0;
        }
    }

    public function store_pipeline_chat(Request $request)
    {
        try {
            if ($request->hasFile('file')) {
                $image = $request->file('file');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move('pipeline_chats', $imageName); // Move the image to
                $chatId = DB::table('pipeline_remarks')->insertGetId([
                    'pipeline_id' => $request->pipeline_id,
                    'image_path' => $imageName,
                    'chat' => $request->text,
                    'created_by' => Auth::user()->id,
                    'software_category' => Auth::user()->software_category
                ]);
            } else {
                $chatId = DB::table('pipeline_remarks')->insertGetId([
                    'pipeline_id' => $request->pipeline_id,
                    'chat' => $request->text,
                    'created_by' => Auth::user()->id,
                    'software_category' => Auth::user()->software_category
                ]);
            }
            $chat = DB::table('pipeline_remarks')->where('id', $chatId)->first();
            return response()->json(['success' => $chat], 200);
        } catch (Exception $e) {
            return response()->json(['error' => 'File not found or invalid.'], 500);
        }
    }

    public function pipeline_previous_chat(Request $request)
    {
        try {

            // $image = $this->profile_image;

            // if(file_exists($image)){
            //      $path = str_replace('user-image/', 'user-image/thumb/', $image);
            //      return url($path);
            // }else{
            //  return 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_960_720.png';
            // }
            $softCat = Auth::user()->software_category;
            $chats = DB::table('pipeline_remarks')->where('pipeline_id', $request->id)->select('image_path', 'chat', 'created_by', 'created_at', 'id')->where('software_category', $softCat)->limit(50)->orderBy('id', 'DESC')->get();
            $chats = $chats->reverse();
            return view('pages.position.pipeline.pipeline_chat', compact('chats'));
        } catch (Exception $e) {
            return response()->json(['error' => 'somthing wrong.'], 500);
        }
    }

    public function delete_pipeline_chat(Request $request)
    {
        try {
            $chat = DB::table('pipeline_remarks')->where('id', $request->chat_id)->first();
            if ($chat && $chat->created_by == Auth::user()->id) {
                if ($chat->image_path) {
                    unlink('pipeline_chats/' . $chat->image_path);
                }
                DB::table('pipeline_remarks')->where('id', $request->chat_id)->delete();
                return response()->json(['success' => true], 200);
            } else {
                return response()->json(['success' => false], 200);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function candidateBatchHeaderNew(Request $request, $pipeline_id, $position_id, $candidate_id)
    {
        $baseImage = $request->baseImage;
        $candidate_id = 306395;
        $pipeline = Pipeline::find($pipeline_id);
        if (empty($pipeline) || !empty($pipeline->batch_header_file)) {
            return 0;
        }
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);

        $document = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_header' => '0',
            'margin_top' => '0',
            'margin_left' => '0',
            'margin_right' => '0',
            'margin_bottom' => '0',
            'margin_footer' => '0',
        ]);
        $candidate_name = str_replace(' ', '_', $candidate->name);
        $filename = $candidate_name . '_' . rand() . '.pdf';
        $documentFileName = "/batch_header/" . $filename;

        $header = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $documentFileName . '"'
        ];

        $document->showWatermarkImage = true;
        $document->WriteHTML(view('pages.batchHeader.batchheadernew', compact('candidate', 'position', 'baseImage')));
        Storage::disk('public_uploads')->put($documentFileName, $document->Output($documentFileName, "S"));
        $batch_header_file = "/home/admin/web/white-force.com/public_html/plus/batch_header/" . $filename;

        $delete_file_array = [];
        array_push($delete_file_array, $documentFileName);

        if (!empty($candidate->resume_file) && Storage::disk('s3')->exists('candidate_resume/' . $candidate->resume_file)) {
            try {
                $candidate_resume_path = "batch_header/candidate_resume/" . $filename;

                Storage::disk('public_uploads')->put($candidate_resume_path, file_get_contents(Storage::disk('s3')->url('candidate_resume/' . $candidate->resume_file)));

                $candidate_resume = '/home/admin/web/white-force.com/public_html/plus/' . $candidate_resume_path;

                $mpdf = new Mpdf();
                $mpdf->SetSourceFile($batch_header_file);
                for ($i = 1; $i <= $this->count($batch_header_file); $i++) {
                    $mpdf->AddPage();
                    $mpdf->useTemplate($mpdf->importPage($i));
                }

                $mpdf->SetWatermarkImage('/home/admin/web/white-force.com/public_html/plus/logo/whiteforce.png');
                $mpdf->showWatermarkImage = true;

                $mpdf->SetSourceFile($candidate_resume);
                for ($i = 1; $i <= $this->count($candidate_resume); $i++) {
                    $mpdf->AddPage();
                    $mpdf->useTemplate($mpdf->importPage($i));
                }

                $outputFilePath = '/home/admin/web/white-force.com/public_html/plus/batch_header/merged_pdf/' . $filename;
                $mpdf->Output($outputFilePath, 'F');
                array_push($delete_file_array, $candidate_resume_path);
                array_push($delete_file_array, 'batch_header/merged_pdf/' . $filename);
            } catch (\Exception $e) {
            }
        }
        $final_batch_header_file = !empty($outputFilePath) ? $outputFilePath : $batch_header_file;

        Storage::disk('s3')->put("candidate_batch_header/" . $filename, file_get_contents($final_batch_header_file), 'public');
        Storage::disk('public_uploads')->delete($delete_file_array);

        //matching
        $candidate_details = $candidate->resume_parser_json;
        $position_details = $position->jd_json;

        $matching = new RelatedCandidateController();
        if (!empty($candidate_details) && !empty($position_details)) {
            $matching_percentage = round($matching->compareJsonArrays($position_details, $candidate_details));
            $pipeline->matching_percentage = ($matching_percentage <= 20 && $matching_percentage > 5) ? ($matching_percentage + 25) : $matching_percentage;
        }

        $pipeline->batch_header_file = $filename;
        $pipeline->batch_header_date = date('Y-m-d');
        $pipeline->save();
    }

    public function bulk_stage_change(Request $request)
    {
        try {
            $stage = $request->stage;
            $pipelines = $request->pipeline ?? [];
            foreach ($pipelines as $pipelineId) {
                $data = Pipeline::find($pipelineId);
                if ($data->stage == "offered" || $data->stage == "joined") {
                    return 2;
                }
            }
            foreach ($pipelines as $pipelineId) {
                $data = Pipeline::find($pipelineId);
                $data->stage = $stage;
                $data->save();
            }

            if ($stage == 'not_attend' && !empty($pipelines)) {
                try {
                    \App\Services\NotAttendWhatsappService::sendForPipelines($pipelines);
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error("bulk_stage_change auto whatsapp error: " . $e->getMessage());
                }
            }

            return 1;
        } catch (Exception $e) {
            return 0;
        }
    }
    public function send_to_hrMark(Request $request)
    {
        $pipeline = Pipeline::find($request->id);
        $pipeline->sent_to_hr = Carbon::now();
        $pipeline->save();
        return 1;
    }

    public function bulk_send_to_hr(Request $request)
    {
        $pipeline_ids = $request->pipeline_ids;
        if (is_array($pipeline_ids) && count($pipeline_ids) > 0) {
            Pipeline::whereIn('id', $pipeline_ids)->update(['sent_to_hr' => Carbon::now()]);
            return 1;
        }
        return 0;
    }

    public function get_bd_data(Request $request)
    {
        try {
            $bd_id = $request->bd_id;
            $client = Client::where('bd_id', $bd_id)->first();

            if (!$client) {
                return response()->json(["error" => "Client not found"], 404);
            }

            $positions = Position::where('client_id', $client->id)->select('id', 'position_name')->get();
            $data = [];

            foreach ($positions as $key => $position) {
                $details = [];
                $details["position_name"] = $position->position_name;
                $candidates = Pipeline::where('position_id', $position->id)
                    ->join('candidates', 'pipelines.candidate_id', '=', 'candidates.id')
                    ->select('candidates.id', 'candidates.name', 'candidates.email', 'candidates.mobile', 'candidates.current_title', 'candidates.expected_salary', 'pipelines.stage', 'pipelines.joining_date', 'pipelines.offerd_ctc')
                    ->get();
                $details["candidates"] = $candidates;
                $data[$key] = $details;
            }

            return response()->json(["data" => $data], 200);
        } catch (Exception $e) {
            return response()->json(["error" => $e->getMessage()], 401);
        }
    }

    //shiv mehra changes
    public function getRejectedCandidates(Request $request)
    {
        $perPage = $request->get('per_page', 25);
        $rejectedCandidates = Pipeline::where('stage', 'rejected')->select('id', 'candidate_id')->with(['getSmscandidate' => function ($query) {
            $query->select('id', 'name', 'mobile', 'current_title');
        }])->paginate($perPage);
        return response()->json([
            'status' => true,
            'data' => $rejectedCandidates
        ]);
    }

    public function addToPipelineFromAppliedCandidate(Request $request)
    {
        $candidateId = $request->candidate_id;
        $positionId = $request->job_id;

        $existingPipelineCandidateIds = Pipeline::where('position_id', $positionId)
            ->where('candidate_id', $candidateId)->first();
        if ($existingPipelineCandidateIds) {
            return redirect()->back()->with('error', 'Candidate already exists in the pipeline.');
        }

        $pipeline = new Pipeline();
        $pipeline->position_id = $positionId;
        $pipeline->stage = 'sourcing';
        $pipeline->candidate_id = $candidateId;
        $pipeline->created_by = Auth::user()->id;
        $pipeline->owner = Position::find($positionId)->created_by;
        $pipeline->software_category = Auth::user()->software_category ?? 'onrole';
        $pipeline->save();
        // return redirect('position/pipeline/', $positionId)->back()->with('success', 'Candidate added to pipeline successfully.');
        return redirect()->back()->with('success', 'Candidate added to pipeline successfully.');
    }


    public function downloadNewBatchHeader2026($filename)
    {
        $s3Key = 'candidate_batch_header/' . $filename;
        if (\Storage::disk('s3')->exists($s3Key)) {
            return redirect(\Storage::disk('s3')->url($s3Key));
        }
        abort(404, 'File not found');
    }


    public function generateNewBatchHeader(Request $request, $pipeline_id, $position_id, $candidate_id)
    {
        $request->allowCredentials;
        $pipeline = Pipeline::find($pipeline_id);
        if (!$pipeline) {
            return response()->json(['status' => false, 'message' => 'Pipeline not found']);
        }
        $candidate = Candidate::find($candidate_id);
        $position = Position::find($position_id);
        if (!$candidate || !$position) {
            return response()->json(['status' => false, 'message' => 'Candidate or Position not found']);
        }
        $val = function ($value, $default = '-') {
            return (isset($value) && $value !== '' && $value !== null) ? $value : $default;
        };
        try {
            $resume_json = json_decode($candidate->resume_parser_json, true) ?? [];
            $age = '-';
            if (!empty($candidate->date_of_birth)) {
                $age = Carbon::parse($candidate->date_of_birth)->age;
            }
            $location = $candidate->current_location
                ?? $candidate->city
                ?? ($resume_json['contact']['address'] ?? null)
                ?? $candidate->address;
            $gender = $candidate->gender ?? ($resume_json['gender'] ?? null);
            $languages = !empty($candidate->languages)
                ? array_map('trim', explode(',', $candidate->languages))
                : ($resume_json['languages'] ?? ["English"]);

            $payload = [
                "static" => true,
                "allowCredentials" => $request->allowCredentials ??     false,
                "batchHeaderData" => [
                    "name" => $val($candidate->name),
                    "designation" => $val($position->position_name),
                    "age" => $val($age),
                    "location" => $val($location),
                    "gender" => $val(ucfirst($gender)),
                    "languages" => $languages,
                    "currentCompany" => $val($candidate->current_company),
                    "currentPosition" => $val($candidate->current_title),
                    "currentSalary" => $val($candidate->current_salary),
                    "expectedSalary" => $val($candidate->expected_salary),
                    "totalExperience" => $val($candidate->total_experience),
                    "noticePeriod" => $val($candidate->notice_period),
                    "degree" => $val($candidate->highest_qualification),
                    "yearOfDegree" => $val($candidate->highest_qualification_year),
                ],
                "resumeData" => array_map(function ($v) {
                    return ($v === null || $v === '') ? '-' : $v;
                }, array_merge($candidate->toArray(), $resume_json))
            ];
            $response = Http::timeout(120)
                ->post('https://astro-buddy.in/AI/create-official-full-packet', $payload);
            $result = $response->json();
            if (!empty($result['success']) && $result['success'] == true) {

                $publicUrl = $result['data']['publicUrl'];
                $fileName = basename($publicUrl);

                $pipeline->new_batch_header_file = $fileName;
                $pipeline->new_batch_header_date = now()->format('Y-m-d');
                $pipeline->save();
                return response()->json([
                    'status' => true,
                    'message' => 'New AI Batch header generated successfully 🎉'
                ]);
            }

            return response()->json([
                'status' => false,
                'message' => $result['message'] ?? 'API failed'
            ], 500);
        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    public function downloadNewBatchHeader($filename)
    {
        if (str_contains($filename, 'full_packet_')) {
            $url = "https://astro-buddy.in/AI/assets/official_full_packets/" . $filename;
            return redirect()->away($url);
        }
        abort(404);
    }

    public function downloadBulkNewBatchHeader(Request $request)
    {
        $all_ids = explode(",", $request->selected_pipeline_ids);
        $files = Pipeline::whereIn('id', $all_ids)
            ->whereNotNull('new_batch_header_file')
            ->pluck('new_batch_header_file')
            ->toArray();
        if (empty($files)) {
            return response()->json(['error' => 'Generate new batch header first'], 500);
        }
        $zip = new \ZipArchive();
        $zip_file = storage_path('app/new_batch_headers.zip');
        if ($zip->open($zip_file, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            foreach ($files as $file) {
                $url = "https://astro-buddy.in/AI/assets/official_full_packets/" . $file;
                try {
                    $response = Http::timeout(120)->get($url);

                    if ($response->successful()) {
                        $zip->addFromString(basename($file), $response->body());
                    }
                } catch (\Exception $e) {
                    \Log::error("Bulk new download error: " . $e->getMessage());
                }
            }
            $zip->close();
            return response()->download($zip_file, 'new_batch_headers.zip')
                ->deleteFileAfterSend(true);
        }

        return response()->json(['error' => 'Zip creation failed'], 500);
    }



    public function validateAadhar(Request $request)
    {
        $aadhar = $request->input('aadhar_number');
        if (empty($aadhar)) {
            return response()->json("Aadhaar number is required.");
        }

        $isValid = $this->verifyVerhoeff($aadhar);
        if ($isValid) {
            return response()->json(true);
        } else {
            return response()->json("Invalid Aadhaar number (Verhoeff checksum failed).");
        }
    }

    public function verifyVerhoeff($aadhaar)
    {
        $aadhaar = str_replace(' ', '', $aadhaar);
        if (!preg_match('/^[2-9]{1}[0-9]{11}$/', $aadhaar)) {
            return false;
        }

        $d = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 2, 3, 4, 0, 6, 7, 8, 9, 5],
            [2, 3, 4, 0, 1, 7, 8, 9, 5, 6],
            [3, 4, 0, 1, 2, 8, 9, 5, 6, 7],
            [4, 0, 1, 2, 3, 9, 5, 6, 7, 8],
            [5, 9, 8, 7, 6, 0, 4, 3, 2, 1],
            [6, 5, 9, 8, 7, 1, 0, 4, 3, 2],
            [7, 6, 5, 9, 8, 2, 1, 0, 4, 3],
            [8, 7, 6, 5, 9, 3, 2, 1, 0, 4],
            [9, 8, 7, 6, 5, 4, 3, 2, 1, 0]
        ];

        $p = [
            [0, 1, 2, 3, 4, 5, 6, 7, 8, 9],
            [1, 5, 7, 6, 2, 8, 3, 0, 9, 4],
            [5, 8, 0, 3, 7, 9, 6, 1, 4, 2],
            [8, 9, 1, 6, 0, 4, 3, 5, 2, 7],
            [9, 4, 5, 3, 1, 2, 6, 8, 7, 0],
            [4, 2, 8, 6, 5, 7, 3, 9, 0, 1],
            [2, 7, 9, 3, 8, 0, 6, 4, 1, 5],
            [7, 0, 4, 6, 9, 1, 3, 2, 5, 8]
        ];

        $c = 0;
        $arr = array_reverse(str_split($aadhaar));

        foreach ($arr as $i => $digit) {
            $c = $d[$c][$p[$i % 8][$digit]];
        }

        return $c === 0;
    }
}
