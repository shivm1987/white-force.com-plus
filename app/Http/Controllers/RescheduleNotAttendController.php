<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\EmailAppPassword;
use App\Jobs\NewSendMailJob;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RescheduleNotAttendController extends Controller
{
    /**
     * Display the main rescheduled form.
     */
    public function index(Request $request)
    {
        $app_password = EmailAppPassword::where('user_id', Auth::id())->first();
        $has_app_password = !empty($app_password);

        return view('pages.reschedule.not_attend_reschedule', compact('has_app_password'));
    }

    /**
     * Search active positions dynamically for Select2.
     */
    public function searchPositions(Request $request)
    {
        $search = $request->input('q');
        $query = Position::where('is_active', 1);

        if (Auth::user()->role !== 'admin') {
            $query->where('software_category', Auth::user()->software_category ?? 'onrole');
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('position_name', 'LIKE', '%' . $search . '%')
                  ->orWhere('clientname', 'LIKE', '%' . $search . '%');
            });
        }

        $positions = $query->orderBy('position_name', 'ASC')
            ->limit(30)
            ->get();

        $results = [];
        foreach ($positions as $position) {
            $results[] = [
                'id' => $position->id,
                'text' => $position->position_name . ' (' . $position->clientname . ')'
            ];
        }

        return response()->json($results);
    }

    /**
     * Retrieve candidates under the selected positions who are marked as not_attend in the last 1 week.
     */
    public function getCandidates(Request $request)
    {
        $position_ids = $request->input('position_ids', []);
        if (empty($position_ids)) {
            return response()->json([
                'status' => 'success',
                'html' => '<tr><td colspan="7" class="text-center text-muted py-4">Please select at least one position to load candidates.</td></tr>'
            ]);
        }

        $pipelines = Pipeline::with(['candidate', 'position'])
            ->whereIn('position_id', $position_ids)
            ->where('stage', 'not_attend')
            ->where(function ($q) {
                $q->whereDate('interview_date', '>=', Carbon::now()->subDays(7))
                  ->orWhereDate('updated_at', '>=', Carbon::now()->subDays(7));
            })
            ->orderBy('updated_at', 'DESC')
            ->get();

        if ($pipelines->isEmpty()) {
            return response()->json([
                'status' => 'success',
                'html' => '<tr><td colspan="7" class="text-center text-muted py-4">No "Not Attend" candidates found in the last week for selected positions.</td></tr>'
            ]);
        }

        $html = '';
        foreach ($pipelines as $pipeline) {
            $candidate = $pipeline->candidate;
            $position = $pipeline->position;
            if (!$candidate || !$position) {
                continue;
            }

            $prevDate = $pipeline->interview_date ? Carbon::parse($pipeline->interview_date)->format('d-m-Y') : 'N/A';
            $prevTime = ($pipeline->interview_time_from || $pipeline->interview_time_to)
                ? ($pipeline->interview_time_from . ' - ' . $pipeline->interview_time_to)
                : 'N/A';

            $html .= '<tr class="candidate-row" data-id="' . $pipeline->id . '">
                <td style="width: 50px; text-align: center;">
                    <div class="form-check custom-checkbox">
                        <input type="checkbox" class="form-check-input candidate-checkbox" id="pipeline_' . $pipeline->id . '" name="pipeline_ids[]" value="' . $pipeline->id . '">
                        <label class="form-check-label" for="pipeline_' . $pipeline->id . '"></label>
                    </div>
                </td>
                <td class="font-w600">' . htmlspecialchars($candidate->name ?? '') . '</td>
                <td>' . htmlspecialchars($position->position_name ?? '') . '</td>
                <td>' . htmlspecialchars($candidate->email ?? '') . '</td>
                <td>' . htmlspecialchars($candidate->mobile ?? '') . '</td>
                <td><span class="badge badge-xs light badge-danger">Not Attend</span></td>
                <td><small class="text-muted">' . htmlspecialchars($prevDate) . ' (' . htmlspecialchars($prevTime) . ')</small></td>
            </tr>';
        }

        return response()->json([
            'status' => 'success',
            'html' => $html
        ]);
    }

    /**
     * Process bulk rescheduling for selected candidates and send emails.
     */
    public function rescheduleCandidates(Request $request)
    {
        $request->validate([
            'pipeline_ids' => 'required|array',
            'pipeline_ids.*' => 'integer|exists:pipelines,id',
            'interview_date' => 'required|date',
            'interview_time_from' => 'required',
            'interview_time_to' => 'required',
            'interview_venue' => 'required|string|max:1000',
        ]);

        $logged_in_user_id = Auth::id();
        $app_password = EmailAppPassword::where('user_id', $logged_in_user_id)->first();

        if (empty($app_password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please set up your Email App Password first in settings to send rescheduling emails.'
            ], 422);
        }

        $pipeline_ids = $request->input('pipeline_ids');
        $dispach_time = getDispatchTime();

        foreach ($pipeline_ids as $pipeline_id) {
            $pipeline = Pipeline::with(['candidate', 'position'])->find($pipeline_id);
            if (!$pipeline || !$pipeline->candidate || !$pipeline->position) {
                continue;
            }

            // Update rescheduling details on pipeline
            $pipeline->interview_date = $request->interview_date;
            $pipeline->interview_time_from = $request->interview_time_from;
            $pipeline->interview_time_to = $request->interview_time_to;
            $pipeline->interview_venue = $request->interview_venue;
            $pipeline->save();

            // Send WhatsApp interview notification using existing helper
            try {
                sendWhatsappInterviewMessage($pipeline);
            } catch (\Exception $e) {
                // Keep processing if WhatsApp fails
            }

            // Format interview details
            $formatted_date = Carbon::parse($pipeline->interview_date)->format('d-m-Y');
            
            $info = [
                'name' => $pipeline->candidate->name ?? '',
                'candidate_email' => $pipeline->candidate->email,
                'qa' => 'https://www.white-force.com/jobs/interview-question-answer/' . $pipeline->position->id,
                'position' => $pipeline->position->position_name,
                'companyname' => $pipeline->position->clientname,
                'interview_date' =>  $formatted_date,
                'timefrom' => $pipeline->interview_time_from,
                'timeto' => $pipeline->interview_time_to,
                'venue' => $pipeline->interview_venue,
                'job_description' => $pipeline->position->job_description,
                'min_exp' => $pipeline->position->min_year_exp,
                'max_exp' => $pipeline->position->max_year_exp,
                'job_type' =>  $pipeline->position->job_type,
                'min_salary' => $pipeline->position->min_salary,
                'max_salary' => $pipeline->position->max_salary,
                'sender_email' => Auth::user()->email,
                'sender_name' => Auth::user()->name,
                'sender_contact' => Auth::user()->contact,
                "app_password" => $app_password->app_password,
                "account_type" => $app_password->account_type
            ];

            // Render rescheduling email layout
            $job_description = strip_tags($info['job_description']);
            $html = view('emails.reschedule_interview', compact('info', 'job_description'))->render();

            $emailData = [
                'candidate_email' => $pipeline->candidate->email,
                'sender_email' => $app_password->email_address,
                "app_password" => $app_password->app_password,
                "account_type" => $app_password->account_type,
                "subject" => "Interview Rescheduled: " . ($pipeline->position->position_name ?? 'Recruitment Update'),
                "html" => $html,
            ];
            // Dispatch mail sending job
            NewSendMailJob::dispatch($emailData);
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Candidates rescheduled successfully and emails queued!'
        ]);
    }
}
