<?php

namespace App\Http\Controllers;

use App\Exports\PositionWiseCandidateExport;
use App\Jobs\SendPositionWiseWhatsappJob;
use App\Models\Candidate;
use App\Models\Jobalertreport;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class NotAttendController extends Controller
{
    public function sendWhatsappToNotAttend(Request $request)
    {
        $result = \App\Services\NotAttendWhatsappService::sendForPipelines($request->pipelineIds, true);

        return response()->json([
            'status' => $result['status'],
            'message' => $result['message'],
            'warning' => ($result['skipped'] ?? 0) > 0
                ? "{$result['skipped']} candidate(s) skipped (missing mobile or interview date)."
                : '',
        ]);
    }

    public function notAttendCadidateReport(Request $request)
    {
        $not_attend_reports = Jobalertreport::where('message_type', 'not_attend_candidate');
        $not_attend_reports->when($request->name, function ($q) use ($request) {
            $q->where('name', 'like', '%' . $request->name . '%');
        });
        $not_attend_reports->when($request->mobile, function ($q) use ($request) {
            $q->where('mobile', 'like', '%' . $request->mobile . '%');
        });

        $not_attend_reports->when($request->from_date, function ($q) use ($request) {
            $q->whereDate('created_at', '>=', $request->from_date);
        });

        $not_attend_reports->when($request->to_date, function ($q) use ($request) {
            $q->whereDate('created_at', '<=', $request->to_date);
        });

        $not_attend_reports = $not_attend_reports->orderBy('id', 'DESC')->paginate(50);

        return view('not_attend_candidates.not_attend_candidate_report', compact('not_attend_reports'));
    }

    public function positionWiseReport()
    {
        // return 1;
        try {
            SendPositionWiseWhatsappJob::dispatch();

            return response()->json([
                'status' => true,
                'message' => 'WhatsApp job dispatched successfully.',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to dispatch WhatsApp job: ' . $e->getMessage(),
            ], 500);
        }
    }
}
