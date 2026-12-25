<?php

namespace App\Http\Controllers;

use App\Models\RelatedCandidateWatiReport;
use App\Models\RelatedCandidateToken;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Auth;
use App\Models\RelatedCandidateWatiReports;

class InterviewScheduleController extends Controller
{

    public function interviewScheduleReport(Request $request)
    {
        $query = DB::table('interview_schedule')->where('user_id', auth()->user()->id);

        if ($request->filled('name')) {
            $query->where('name', 'LIKE', '%' . $request->name . '%');
        }

        if ($request->filled('mobile')) {
            $query->where('mobile', 'LIKE', '%' . $request->mobile . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $types = DB::table('interview_schedule')->whereNotNull('type')->distinct()->pluck('type');
        $records = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();

        return view('reports.inter_view_schedule', compact('records', 'types'));
    }


    public function prescreeningNew(Request $request)
    {
        $candidate_data = RelatedCandidateToken::where('token', $request['token'])->with('candidate', 'sendBy', 'position:id,position_name')->first();
        if (empty($candidate_data)) {
            $message = "Invalid Request";
            return view('pages.related_candidate.prescreening.error_page', compact('message'));
        }

        $expire_date  = \Carbon\Carbon::parse($candidate_data->expire_date)->toDateString();
        $current_date = \Carbon\Carbon::now()->toDateString();

        if ($current_date <= $expire_date) {
            $gender = strtolower($candidate_data->candidate->gender ?? '');
            $candidate_image = $gender === 'female' ? url('images/femaleimage.jpg') : url('images/maleimage.jpg');
            return view('pages.related_candidate.prescreening.form', compact('candidate_data', 'candidate_image'));
        }

        $message      = "This link is expired. You can contact our executive through mail";
        $mail         = $candidate_data->sendBy->email;
        $phone_number = $candidate_data->sendBy->contact;
        return view('pages.related_candidate.prescreening.error_page', compact('message', 'mail', 'phone_number'));
    }
}
