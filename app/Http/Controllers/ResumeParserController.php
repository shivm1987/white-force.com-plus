<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\TempBulkParsedResume;
use App\Models\User;
use App\Models\ContactQuery;
use App\Services\AstroResumeParserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ResumeParserController extends Controller
{
    protected $parserService;

    public function __construct(AstroResumeParserService $parserService)
    {
        $this->parserService = $parserService;
    }

    public function upload_bulk_resume()
    {
        if (Auth::user()->role != 'admin') {
            $all_resume_file = TempBulkParsedResume::where('uploaded_by', Auth::user()->id)->orderBy('id', 'desc')->get();
        } else {
            $all_resume_file = TempBulkParsedResume::orderBy('id', 'desc')->get();
        }

        $total_single = count($all_resume_file->where('upload_type', 'single'));
        $total_bulk = count($all_resume_file->where('upload_type', 'bulk'));

        $success_single = count($all_resume_file->where('upload_type', 'single')->where('status', 1));
        $success_bulk = count($all_resume_file->where('upload_type', 'bulk')->where('status', 1));

        $failed_single = count($all_resume_file->where('upload_type', 'single')->where('status', 2));
        $failed_bulk = count($all_resume_file->where('upload_type', 'bulk')->where('status', 2));

        $pending_single = count($all_resume_file->where('upload_type', 'single')->where('status', 0));
        $pending_bulk = count($all_resume_file->where('upload_type', 'bulk')->where('status', 0));

        $total_resume = count($all_resume_file);
        $total_pending = count($all_resume_file->where('status', 0));
        $total_success = count($all_resume_file->where('status', 1));
        $total_failed = count($all_resume_file->where('status', 2));

        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.candidate-master.resume_parser.upload_bulk_resume', compact('all_resume_file', 'total_single', 'total_bulk', 'success_single', 'success_bulk', 'failed_single', 'failed_bulk', 'pending_single', 'pending_bulk', 'total_resume', 'total_success', 'total_failed', 'total_pending'));
        }
        return view('candidate-master.resume_parser.upload_bulk_resume', compact('all_resume_file', 'total_single', 'total_bulk', 'success_single', 'success_bulk', 'failed_single', 'failed_bulk', 'pending_single', 'pending_bulk', 'total_resume', 'total_success', 'total_failed', 'total_pending'));
    }

    public function uploaded_resume_list(Request $request)
    {
        $uniqueIds = TempBulkParsedResume::selectRaw('MAX(id) as id')
            ->whereNotNull('file_name')
            ->where('file_name', '!=', '')
            ->groupBy('file_name')
            ->pluck('id');

        $all_resume_file_data = TempBulkParsedResume::whereIn('id', $uniqueIds);

        if (!empty($request->from_date) && !empty($request->to_date)) {
            $from_date = date('Y-m-d', strtotime($request->from_date)) . ' 00:00:00';
            $to_date = date('Y-m-d', strtotime($request->to_date)) . ' 23:59:59';
            $all_resume_file_data = $all_resume_file_data->whereBetween('created_at', [$from_date, $to_date]);
        }
        if (isset($request->status)) {
            $all_resume_file_data = $all_resume_file_data->where('status', $request->status);
        }
        if (!empty($request->type)) {
            $all_resume_file_data = $all_resume_file_data->where('upload_type', $request->type);
        }
        if (!empty($request->uploaded_by)) {
            $all_resume_file_data = $all_resume_file_data->where('uploaded_by', $request->uploaded_by);
        }
        if (Auth::user()->role != 'admin') {
            $all_resume_file_data = $all_resume_file_data->where('uploaded_by', Auth::user()->id);
        }
        if (Auth::user()->role != 'admin') {
            $users = User::where(['software_category' => 'candidates-master', 'id' => Auth::user()->id])->get();
        } else {
            $users = User::where(['software_category' => 'candidates-master'])->get();
        }
        $input = $request->all();

        $all_resume_file = $all_resume_file_data->orderBy('id', 'desc')->paginate(25);
        $pending_all_resume_file = TempBulkParsedResume::whereIn('id', $uniqueIds)->where('status', '0')->paginate(25);
        $success_all_resume_file = TempBulkParsedResume::whereIn('id', $uniqueIds)->where('status', '1')->paginate(25);
        $failed_all_resume_file = TempBulkParsedResume::whereIn('id', $uniqueIds)->where('status', '2')->paginate(25);
        $contacts = ContactQuery::where('category', 'whiteforce')->paginate(25);
        $edit_resumes = TempBulkParsedResume::whereIn('id', $uniqueIds)->whereNotNull('edit_date')->paginate(25);

        return view('candidate-master.resume_parser.uploaded_resume_list', compact('contacts', 'success_all_resume_file', 'pending_all_resume_file', 'failed_all_resume_file', 'all_resume_file', 'input', 'users', 'edit_resumes'));
    }

    public function searchResume(Request $request)
    {
        $uniqueIds = TempBulkParsedResume::selectRaw('MAX(id) as id')
            ->whereNotNull('file_name')
            ->where('file_name', '!=', '')
            ->groupBy('file_name')
            ->pluck('id');

        $query = TempBulkParsedResume::whereIn('id', $uniqueIds);

        if ($request->date_search) {
            $dateRange = explode(' - ', $request->date_search);
            if (count($dateRange) === 2) {
                $startDatePart = explode('/', trim($dateRange[0]));
                $endDatePart = explode('/', trim($dateRange[1]));
                $startDate = $startDatePart[2] . '-' . $startDatePart[1] . '-' . $startDatePart[0];
                $endDate = $endDatePart[2] . '-' . $endDatePart[1] . '-' . $endDatePart[0];
                if ($startDate === $endDate) {
                    $endDate = date('Y-m-d', strtotime($endDate . ' +1 day'));
                }
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }
        }

        if (isset($request->status)) {
            $query->where('status', $request->status);
        }
        if (!empty($request->type)) {
            $query->where('upload_type', $request->type);
        }
        if (!empty($request->uploaded_by)) {
            $query->where('uploaded_by', $request->uploaded_by);
        }
        if (!empty($request->error_message)) {
            $query->where('error_message', $request->error_message);
        }
        if (!empty($request->edit_date)) {
            $dateRange = explode(' - ', $request->edit_date);
            if (count($dateRange) === 2) {
                $startDatePart = explode('/', trim($dateRange[0]));
                $endDatePart = explode('/', trim($dateRange[1]));
                $startDate = $startDatePart[2] . '-' . $startDatePart[1] . '-' . $startDatePart[0];
                $endDate = $endDatePart[2] . '-' . $endDatePart[1] . '-' . $endDatePart[0];
                if ($startDate === $endDate) {
                    $endDate = date('Y-m-d', strtotime($endDate . ' +1 day'));
                }
                $query->whereBetween('edit_date', [$startDate, $endDate]);
            }
        }

        if (Auth::user()->role != 'admin') {
            $query->where('uploaded_by', Auth::user()->id);
        }
        if ($request->has('edited_resume') && $request->edited_resume) {
            $query->whereNotNull('edit_date');
        }

        $all_resume_file = $query->clone()->orderBy('id', 'desc')->paginate(25);
        $successQuery = clone $query;
        $pendingQuery = clone $query;
        $failedQuery = clone $query;
        $editResumesQuery = clone $query;

        $success_all_resume_file = $successQuery->where('status', '1')->orderBy('id', 'desc')->paginate(25);
        $pending_all_resume_file = $pendingQuery->where('status', '0')->orderBy('id', 'desc')->paginate(25);
        $failed_all_resume_file = $failedQuery->where('status', '2')->orderBy('id', 'desc')->paginate(25);
        $edit_resumes = $editResumesQuery->whereNotNull('edit_date')->orderBy('id', 'desc')->paginate(25);

        $all_resume_file->appends($request->all());

        $users = User::where('software_category', 'candidates-master')
            ->when(Auth::user()->role != 'admin', function ($query) {
                return $query->where('id', Auth::user()->id);
            })
            ->get();

        if ($request->page > 0) {
            return view('candidate-master.resume_parser.uploaded_resume_list', compact('users', 'all_resume_file', 'pending_all_resume_file', 'success_all_resume_file', 'failed_all_resume_file', 'edit_resumes'));
        }

        return view('candidate-master.resume_parser.searchResult', compact('all_resume_file', 'pending_all_resume_file', 'success_all_resume_file', 'failed_all_resume_file', 'edit_resumes'));
    }

    public function store_bulk_resume(Request $request)
    {
        ini_set('max_execution_time', '1800');
        ini_set('memory_limit', '1024M');

        $isAjax = $request->ajax() || $request->wantsJson();

        if (!$request->hasFile('resume_file')) {
            return $isAjax
                ? response()->json(['status' => 400, 'message' => 'Please select PDF resume files.'], 400)
                : redirect()->back()->with('errmessage', 'Please select PDF resume files to upload.');
        }

        $files = $request->file('resume_file');
        $files = is_array($files) ? $files : [$files];

        $tempRecords   = [];
        $filesToUpload = [];
        $hasUploadType = Schema::hasColumn('temp_bulk_parsed_resume', 'upload_type');

        try {
            foreach ($files as $file) {
                if (!$file || !$file->isValid() || strtolower($file->getClientOriginalExtension()) !== 'pdf') {
                    continue;
                }

                $fileOriginalName = $file->getClientOriginalName();
                $filename = time() . '_' . uniqid() . '_' . str_replace(' ', '', $fileOriginalName);

                $destDir = dirname(base_path()) . DIRECTORY_SEPARATOR . 'parser_resume';
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0775, true);
                }
                $file->move($destDir, $filename);
                $storedPath = $destDir . DIRECTORY_SEPARATOR . $filename;

                $resume_to_parse = new TempBulkParsedResume();
                $resume_to_parse->link        = url('parser_resume/' . $filename);
                $resume_to_parse->file_name   = $fileOriginalName;
                $resume_to_parse->uploaded_by = Auth::id() ?: 1;
                if ($hasUploadType) {
                    $resume_to_parse->upload_type = 'bulk';
                }
                $resume_to_parse->status = 0;
                $resume_to_parse->save();

                $tempRecords[] = $resume_to_parse;

                $filesToUpload[] = [
                    'path' => $storedPath,
                    'name' => $fileOriginalName,
                ];
            }

            if (empty($filesToUpload)) {
                return $isAjax
                    ? response()->json(['status' => 400, 'message' => 'Only PDF files are allowed.'], 400)
                    : redirect()->back()->with('errmessage', 'Only PDF files are allowed.');
            }

            $uploadResult = $this->parserService->uploadResumes($filesToUpload);

            if ($uploadResult && !empty($uploadResult['batch_id'])) {
                $batchId = $uploadResult['batch_id'];
                $resumeIds = $uploadResult['resume_ids'] ?? [];

                foreach ($tempRecords as $i => $temp) {
                    $temp->batch_id = $batchId;
                    $temp->response = json_encode([
                        'batch_id'  => $batchId,
                        'resume_id' => $resumeIds[$i] ?? null,
                    ]);
                    $temp->save();
                }

                return $isAjax
                    ? response()->json([
                        'status'   => 200,
                        'batch_id' => $batchId,
                        'count'    => count($filesToUpload),
                        'message'  => 'Resumes uploaded successfully. AI parsing started in real time...',
                    ])
                    : redirect()->back()->with('success', 'Resumes uploaded successfully. AI Parsing is in progress.');
            }

            TempBulkParsedResume::whereIn('id', collect($tempRecords)->pluck('id'))
                ->update(['error_message' => 'Parser API did not return batch_id', 'status' => 2]);

            Log::error('Bulk resume parser failed', ['result' => $uploadResult]);

            return $isAjax
                ? response()->json(['status' => 500, 'message' => 'Failed to initiate parsing with AI engine.'], 500)
                : redirect()->back()->with('errmessage', 'Failed to initiate parsing with AI engine.');
        } catch (\Throwable $e) {
            Log::error('store_bulk_resume error: ' . $e->getMessage(), ['line' => $e->getLine(), 'file' => $e->getFile()]);

            return $isAjax
                ? response()->json(['status' => 500, 'message' => $e->getMessage()], 500)
                : redirect()->back()->with('errmessage', 'Error: ' . $e->getMessage());
        }
    }

    public function store_single_resume(Request $request)
    {
        $isAjax = $request->ajax() || $request->wantsJson();

        if (!$request->hasFile('single_resume_file')) {
            return $isAjax
                ? response()->json(['status' => 400, 'message' => 'Please select a resume file.'], 400)
                : redirect()->back()->with('errmessage', 'Please select a resume file.');
        }

        $file = $request->file('single_resume_file');
        $extention = $file->getClientOriginalExtension();
        if (strtolower($extention) != 'pdf') {
            return $isAjax
                ? response()->json(['status' => 400, 'message' => 'Please upload a PDF file.'], 400)
                : redirect()->back()->with('errmessage', 'Please upload a PDF file.');
        }

        $fileOriginalName = $file->getClientOriginalName();
        $filename = time() . '_' . uniqid() . '_' . str_replace(' ', '', $fileOriginalName);

        $destDir = dirname(base_path()) . DIRECTORY_SEPARATOR . 'parser_resume';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0775, true);
        }
        $file->move($destDir, $filename);
        $storedPath = $destDir . DIRECTORY_SEPARATOR . $filename;

        $hasUploadType = Schema::hasColumn('temp_bulk_parsed_resume', 'upload_type');
        $resume_to_parse = new TempBulkParsedResume();
        $resume_to_parse->link = url('parser_resume/' . $filename);
        $resume_to_parse->file_name = $fileOriginalName;
        $resume_to_parse->uploaded_by = Auth::id() ?: 1;
        if ($hasUploadType) {
            $resume_to_parse->upload_type = 'single';
        }
        $resume_to_parse->status = 0;
        $resume_to_parse->save();

        $uploadResult = $this->parserService->uploadResumes([[
            'path' => $storedPath,
            'name' => $fileOriginalName,
        ]]);

        if ($uploadResult && !empty($uploadResult['batch_id'])) {
            $batchId = $uploadResult['batch_id'];
            $resumeId = $uploadResult['resume_ids'][0] ?? null;

            $resume_to_parse->batch_id = $batchId;
            $resume_to_parse->response = json_encode([
                'batch_id'  => $batchId,
                'resume_id' => $resumeId,
            ]);
            $resume_to_parse->save();

            return $isAjax
                ? response()->json([
                    'status'   => 200,
                    'batch_id' => $batchId,
                    'count'    => 1,
                    'message'  => 'Resume uploaded successfully. Parsing in progress...',
                ])
                : redirect()->back()->with('success', 'Resume uploaded successfully and parsing is in progress.');
        }

        $resume_to_parse->status = 2;
        $resume_to_parse->error_message = 'Failed to initiate parsing with AI engine';
        $resume_to_parse->save();

        return $isAjax
            ? response()->json(['status' => 500, 'message' => 'AI Parser could not process the file.'], 500)
            : redirect()->back()->with('errmessage', 'AI Parser could not process the file.');
    }

    /**
     * Real-time AJAX endpoint to poll status directly from Django API and save candidate on completion.
     */
        public function check_batch_status($batch_id)
    {
        if (empty($batch_id)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid batch ID'], 400);
        }

        $statusData = $this->parserService->getBatchStatus($batch_id);
        if (!$statusData || !isset($statusData['resumes'])) {
            return response()->json([
                'status'    => 'pending',
                'completed' => 0,
                'total'     => 1,
                'message'   => 'Waiting for AI parser worker...'
            ]);
        }

        $resumes = $statusData['resumes'] ?? [];
        $total = count($resumes);
        $completedCount = 0;
        $parsedCandidates = [];

        // Fast indexed lookup by batch_id
        $batchTemps = TempBulkParsedResume::where('batch_id', $batch_id)->get();
        if ($batchTemps->isEmpty()) {
            $batchTemps = TempBulkParsedResume::where('response', 'like', '%' . $batch_id . '%')->get();
        }

        // Index by resume_id for instant O(1) matching
        $tempsByResumeId = [];
        foreach ($batchTemps as $t) {
            $decoded = json_decode($t->response, true);
            if (!empty($decoded['resume_id'])) {
                $tempsByResumeId[(int)$decoded['resume_id']] = $t;
            }
        }

        foreach ($resumes as $resumeItem) {
            $status = $resumeItem['status'] ?? 'pending';
            $resumeId = (int)($resumeItem['id'] ?? 0);
            $apiFile = $resumeItem['file'] ?? '';
            $apiFileName = basename($apiFile);
            $apiSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($apiFileName, PATHINFO_FILENAME)));

            // 1. Match by resume_id
            $matchedTemp = null;
            if ($resumeId > 0 && isset($tempsByResumeId[$resumeId])) {
                $matchedTemp = $tempsByResumeId[$resumeId];
            }

            // 2. Fallback: match by file slug
            if (!$matchedTemp) {
                foreach ($batchTemps as $temp) {
                    $tempFileSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo($temp->file_name, PATHINFO_FILENAME)));
                    $tempLinkSlug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', pathinfo(basename($temp->link), PATHINFO_FILENAME)));

                    if ($tempFileSlug === $apiSlug || $tempLinkSlug === $apiSlug || str_contains($apiSlug, $tempFileSlug) || str_contains($tempFileSlug, $apiSlug)) {
                        $matchedTemp = $temp;
                        break;
                    }
                }
            }

            if (in_array($status, ['done', 'failed', 'error', 'duplicate', 'skipped'])) {
                $completedCount++;

                // If already processed in an earlier poll cycle, do not re-save!
                if ($matchedTemp && $matchedTemp->status != 0) {
                    if ($matchedTemp->candidate_id) {
                        $parsedCandidates[] = [
                            'candidate_id' => $matchedTemp->candidate_id,
                            'name'         => $resumeItem['data']['name'] ?? 'Candidate',
                            'email'        => $resumeItem['data']['email'] ?? '',
                            'phone'        => $resumeItem['data']['phone'] ?? '',
                        ];
                    }
                    continue;
                }

                $candidateId = $this->parserService->saveCandidateFromParsedData($resumeItem, $matchedTemp);
                if ($candidateId) {
                    $parsedCandidates[] = [
                        'candidate_id' => $candidateId,
                        'name'         => $resumeItem['data']['name'] ?? 'Candidate',
                        'email'        => $resumeItem['data']['email'] ?? '',
                        'phone'        => $resumeItem['data']['phone'] ?? '',
                    ];
                }
            }
        }

        $isAllDone = ($total > 0 && $completedCount >= $total);

        return response()->json([
            'status'     => $isAllDone ? 'done' : 'processing',
            'total'      => $total,
            'completed'  => $completedCount,
            'percentage' => $total > 0 ? round(($completedCount / $total) * 100) : 0,
            'candidates' => $parsedCandidates,
        ]);
    }

    public function testing()
    {
        return response()->json([
            'status' => 'active',
            'engine' => 'Django + Groq LLM Bulk Resume Parser',
            'api'    => 'https://astro-buddy.in/django/api/resumes/'
        ]);
    }

    public function contactEnquiry(Request $request)
    {
        $contacts = ContactQuery::where('from_website', 'white-force')->paginate(25);
        return view('candidate-master.contact-enquiry.contact-list', compact('contacts'));
    }

    public function searchContact(Request $request)
    {
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('mobile');
        $category = $request->input('category');

        $contactsQuery = ContactQuery::query();
        if ($name) $contactsQuery->where('name', 'like', '%' . $name . '%');
        if ($email) $contactsQuery->where('email', 'like', '%' . $email . '%');
        if ($phone) $contactsQuery->where('contact', 'like', '%' . $phone . '%');
        if ($category) $contactsQuery->where('from_website', 'like', '%' . $category . '%');

        $contacts = $contactsQuery->paginate(25);
        if ($contacts->isEmpty()) {
            return view('404page.404page');
        }
        return view('candidate-master.contact-enquiry.contact-list', compact('contacts'));
    }

    public function contactStatusChange(Request $request)
    {
        $id = $request->id;
        $contact = ContactQuery::find($id);
        if ($contact) {
            $contact->status = '1';
            $contact->save();
            return response()->json(['message' => 'Status updated successfully'], 200);
        }
        return response()->json(['error' => 'Contact not found'], 404);
    }

    public function notEditedResume(Request $request)
    {
        $all_resume_file = TempBulkParsedResume::whereNull('edit_date')->where('status', 1);

        if ($request->date_search) {
            $dateRange = explode(' - ', $request->date_search);
            if (count($dateRange) === 2) {
                $startDatePart = explode('/', trim($dateRange[0]));
                $endDatePart = explode('/', trim($dateRange[1]));
                $startDate = $startDatePart[2] . '-' . $startDatePart[1] . '-' . $startDatePart[0];
                $endDate = $endDatePart[2] . '-' . $endDatePart[1] . '-' . $endDatePart[0];
                if ($startDate === $endDate) {
                    $endDate = date('Y-m-d', strtotime($endDate . ' +1 day'));
                }
                $all_resume_file->whereBetween('created_at', [$startDate, $endDate]);
            }
        }
        $all_resume_file = $all_resume_file->orderBy('id', 'DESC')->paginate(25);
        $all_resume_file->appends($request->only('date_search'));
        return view('candidate-master.resume_parser.not-edited_resume_list', compact('all_resume_file'));
    }
}
