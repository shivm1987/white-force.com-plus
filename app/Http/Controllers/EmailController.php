<?php

namespace App\Http\Controllers;

use App\Exports\PipelineExport;
use App\Jobs\SendBulkEmailToHrJob;
use App\Models\EmailAppPassword;
use App\Models\BulkEmailTohrs;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Part\HtmlPart;
use App\Jobs\SendEmailJob;
use App\Exports\TrackerExport;
use App\Exports\BatchHeaderExport;
use App\Jobs\SendTrackerAndBatchHeaderJob;
use App\Models\Candidate;
use App\Models\CheckedCandidate;
use App\Models\Client;
use Carbon\Carbon;
use ZipArchive;
use DB;
use App\Models\Hr;

class EmailController extends Controller
{

    public function bulkEmailToHr(Request $request)
    {

        $pipelineId = $request->pipeline_id;
        $app_password_exist = EmailAppPassword::where('user_id', Auth::id())->where('is_verified', 1)->first();

        if (!$app_password_exist || empty($app_password_exist->email_address) || empty($app_password_exist->app_password)) {
            return redirect()->back()->with('showAppPasswordAlert', true);
        }
        $showAppPasswordAlert = false;
        return view('bulk-email-to-hr.bulk-email-to-hr-model', compact('pipelineId', 'showAppPasswordAlert'));
    }

    public function bulkEmailToHrSidebar(Request $request)
    {
        $app_password_exist = EmailAppPassword::where('user_id', Auth::id())->where('is_verified', 1)->first();
        if (!$app_password_exist || empty($app_password_exist->email_address) || empty($app_password_exist->app_password)) {
            return redirect()->back()->with('showAppPasswordAlert', true);
        }

        $candidateIds = $request->candidateIds;
        $pipelinedata = Pipeline::whereIn('id', $candidateIds)->select('id', 'position_id')->get()->toArray();
        $pipelineId = array_column($pipelinedata, 'id');
        $positionIds = array_column($pipelinedata, 'position_id');
        

        $hrs_emails = Hr::join('clients', 'hrs.client_id', '=', 'clients.id')
            ->join('positions', 'clients.id', '=', 'positions.client_id')
            ->whereIn('positions.id', $positionIds)
            ->pluck('hrs.email')
            ->toArray();
        $users = [];
        $user = User::find(Auth::user()->id);
        if (Auth::user()->role !== "admin") {
            if ($user->role == 'assistant_manager') {
                $manager = getParent($user->id, 1);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } else if ($user->role == 'talent_acquisition') {
                $manager = getParent($user->id, 2);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } else if ($user->role == 'manager') {
                $teamIds = [$user->parent->id, $user->id, ...$user->descendantIds()];
            } else {
                $descendantIds = $user->descendantIds();
                $teamIds = [Auth::user()->id, ...$descendantIds];
            }
            $users = User::whereIn('id', $teamIds)->where('is_active', 1)->pluck('email')->toArray();
        }
        $suggested_emails = array_unique(array_merge($hrs_emails, $users));
        array_push($suggested_emails, 'ea.md@rajpal-group.com');
        
        $showAppPasswordAlert = false;
        if (!empty($user->profile_image)) {
            $user->profile_image = 'https://white-force.com/plus/' . $user->profile_image;
        } else {
            $user->profile_image = 'https://white-force.com/plus/user-image/profile-icon-user-profile.jpg';
        }
        return view('bulk-email-to-hr.bulk-email-to-hr-model', compact('pipelineId', 'showAppPasswordAlert', 'suggested_emails', 'user'));
    }


    public function sendTrackerAndBatchHeader(Request $request)
    {
        $request->validate([
            'pipeline_id' => 'required',
            'email_to' => 'required|array|min:1',
            'subject' => 'required|string|max:255',
        ]);
        $userEmail = EmailAppPassword::where('user_id', Auth()->id())->where('is_verified', 1)->first();
        if (!$userEmail || empty($userEmail->email_address) || empty($userEmail->app_password)) {
            return false;
        }
        $pipelineIds = is_array($request['pipeline_id']) ? $request['pipeline_id'] : explode(',', $request['pipeline_id']);
        $pipelineIds = array_filter(array_unique($pipelineIds));
        
        $positionId = Pipeline::whereIn('id', $pipelineIds)->pluck('position_id')->toArray();
        $positionId = implode(',', array_filter(array_unique($positionId)));
        
        $positionData = Position::whereIn('id', explode(',', $positionId))->select('position_name', 'clientname', 'client_id')->get()->toArray();
        $positionNames = implode(',', array_unique(array_column($positionData, 'position_name')));
        $clientNames = implode(',', array_unique(array_column($positionData, 'clientname')));
        $clientIds = implode(',', array_unique(array_column($positionData, 'client_id')));
        $data = [
            'pipeline_ids'  => implode(',', $pipelineIds),
            'position_ids'  => $positionId,
            'user_id'       => Auth::id(),
            'from_email'    => $userEmail->email_address ?? '-',
            'to_email'      => implode(',', $request['email_to']),
            'cc'            => implode(',', $request['cc'] ?? []),
            'subject'       => $request['subject'],
            'body'          => $request['message'],
            'software_category' => Auth::user()->software_category,
            'position_names'   => $positionNames,
            'client_names'     => $clientNames,
            'client_ids'      => $clientIds,
        ];
        $bulkEmail = BulkEmailTohrs::create($data);

        SendTrackerAndBatchHeaderJob::dispatch($bulkEmail->id)->delay(now()->addMinutes(1));
        return true;
    }
    
    public function bulkEmailToHrReport(Request $request)
    {
        $allParents = getAllParentRollWise();
        return view('bulk-email-to-hr.bulk_email_report', compact('allParents'));
    }

    public function bulkEmailToHrReportData(Request $request)
    {
        $fromDate = $request->from_date ? Carbon::parse($request->from_date)->startOfDay() : null;
        $toDate = $request->to_date ? Carbon::parse($request->to_date)->endOfDay() : null;
        $parentId = $request->parent;

        $bulkEmails = BulkEmailTohrs::where('status', 2);

        if ($fromDate && $toDate) {
            $bulkEmails->whereBetween('created_at', [$fromDate, $toDate]);
        }

        if (empty($request->team)) {
            $parent = User::find($request->parent);
            $user_ids = $parent->descendantIds();
            array_unshift($user_ids, $request->parent);
        } else {
            $user_ids = [$request->team];
        }

        $bulkEmails = $bulkEmails->whereIn('user_id', $user_ids)->orderby('id', 'DESC')->paginate(50);
        return view('bulk-email-to-hr.bulk_email_report_data', compact('bulkEmails'))->render();
    }


    public function showCandidate(Request $request)
    {  
        $pipelineIds = BulkEmailTohrs::where('id', $request->id)->pluck('pipeline_ids')->first();
        $pipelineIds = explode(',', $pipelineIds);
        $candidateIds = Pipeline::whereIn('id', $pipelineIds)->pluck('candidate_id')->unique()->toArray();
        $candidates = Candidate::whereIn('id', $candidateIds)->get();

        return view('bulk-email-to-hr.show-candidate-model', compact('candidates'));
    }

    public function managerWiseCandidate(Request $request)
    {
        $selectedPosition = $request->positions ?? [];
        $positions = Position::with('findClientGet')->where(['is_active' => '1', 'is_close' => 0, 'is_hold' => 0, 'software_category' => (Auth::user()->software_category ?? 'onrole')])->orderBy('id', 'DESC');
        if (Auth::user()->role !== "admin") {
            $user = User::find(Auth::user()->id);
            if ($user->role == 'assistant_manager') {
                $manager = getParent($user->id, 1);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } else if ($user->role == 'talent_acquisition') {
                $manager = getParent($user->id, 2);
                $teamIds = [$manager->parent->id, $manager->id, ...$manager->descendantIds()];
            } else if ($user->role == 'manager') {
                $teamIds = [$user->parent->id, $user->id, ...$user->descendantIds()];
            } else {
                $descendantIds = $user->descendantIds();
                $teamIds = [Auth::user()->id, ...$descendantIds];
            }
            $positions = $positions->whereIn('created_by', $teamIds);
        }
        if (!empty($selectedPosition)) {
            $positions = $positions->whereIn('id', $selectedPosition);
        }
        $positions = $positions->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('pipelines')
                ->whereColumn('pipelines.position_id', 'positions.id')
                ->limit(1);
        });
        $positions = $positions->select('id', 'position_name', 'client_id', 'locations', 'created_by')->get();

        if (!empty($selectedPosition)) {
            $candidates = Pipeline::with('candidate:id,name,mobile,email,current_title', 'pco')
                ->whereIn('position_id', $selectedPosition)
                ->whereNotIn('stage', ['rejected', 'joined', 'offerred'])
                ->where('rejected_by_manager', 0)
                ->whereNotNull('batch_header_file')
                ->distinct('candidate_id')
                ->get(['candidate_id', 'id', 'stage', 'created_at', 'created_by']);
        } else {
            $candidates = [];
        }
        $app_password_exist = EmailAppPassword::where('user_id', Auth::user()->id)->where('is_verified', 1)->first();

        return view('bulk-email-to-hr.manager-wise-candidate', compact('app_password_exist', 'candidates', 'positions', 'selectedPosition'));
    }

    public function bulkEmails(Request $request)
    {
        $bulkEmails = BulkEmailTohrs::where('user_id', Auth::id())->select('from_email', 'to_email', 'cc', 'subject', 'body', 'status','pipeline_ids','created_at', 'error_message')->orderby('id', 'DESC')->paginate(25);
        return view('bulk-email-to-hr.bulk_email', compact('bulkEmails'));
    }


    public function searchCandidates(Request $request)
    {
        $query = $request->get('query');
        $selectedPosition = $request->get('selectedPosition', []);

        $candidateIds = Pipeline::whereIn('position_id', $selectedPosition)
            ->pluck('candidate_id');

        $candidates = Candidate::whereIn('id', $candidateIds)
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%$query%")
                    ->orWhere('email', 'like', "%$query%")
                    ->orWhere('mobile', 'like', "%$query%");
            })
            ->get();

        return view('bulk-email-to-hr.searchResult', compact('candidates'))->render();
    }


    public function checkBulkEmailStatus(Request $request)
    {
        $userId = $request->id;
        $emails = BulkEmailTohrs::where('user_id', $userId)->orderby('id', 'DESC')->paginate(25);
        return view('bulk-email-to-hr.bulk_email_status_modal', compact('emails'));
    }

    public function bulkBatchHeaderUpdate(Request $request)
    {
        $candidateIds = $request->candidateIds;
        $pipelinedata = Pipeline::whereIn('id', $candidateIds)->select('id', 'position_id', 'batch_header_file', 'candidate_id', 'batch_header_updated')->with('candidate:id,name')->get();

        return view('bulk-email-to-hr.bulk-batch-header-update-model', compact('pipelinedata'));
    }

    public function headerUrl(Request $request)
    {
        $key = $request->query('key');
        $s3Path = 'candidate_batch_header/' . $key;
        if (!$s3Path || !Storage::disk('s3')->exists($s3Path)) {
            return response()->json(['error' => 'File not found'], 404);
        }
        $url = Storage::disk('s3')->temporaryUrl($s3Path, now()->addMinutes(15));
        return response()->json(['url' => $url]);
    }

    public function uploadHeader(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf|max:10240',
            'batch_id' => 'required|integer'
        ]);

        $batch = Pipeline::with('candidate')->find($request->input('batch_id'));

        $candidate_name = str_replace(' ', '_', $batch->candidate->name);
        $filename = $candidate_name . '_' . rand() . '.pdf';

        $file = $request->file('file');
        $path = $file->storeAs('candidate_batch_header', $filename, 's3');

        if (!$path) {
            return response()->json(['error' => 'Upload failed'], 500);
        }

        
        if ($batch) {
            $batch->batch_header_file = $filename;
            $batch->batch_header_updated = 1;
            $batch->save();
        }

        $url = Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(15));
        return response()->json(['key' => $filename, 'url' => $url]);
    }
}
