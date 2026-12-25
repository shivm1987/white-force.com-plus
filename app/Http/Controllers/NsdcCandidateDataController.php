<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NsdcCandidateData;
use App\Imports\NsdcCandidateDataImport;
use App\Exports\NsdcCandidateSampleExport;
use App\Models\User;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\NsdcEnquiry;
use App\Models\AddedFrom;
use App\Models\Degree;
use App\Models\NsdcCourse;
use App\Models\NsdcStatus;


class NsdcCandidateDataController extends Controller
{
    /**
     * Display candidate list with filters & stats
     */
    public function index(Request $request)
    {
        $query = NsdcCandidateData::query();

        // Keyword search across multiple indexed fields
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // State filter
        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        // District filter
        if ($request->filled('district')) {
            $query->where('district', 'like', "%{$request->district}%");
        }

        // City filter
        if ($request->filled('city')) {
            $query->where('city', 'like', "%{$request->city}%");
        }

        if ($request->filled('user')) {
            $query->where('created_by', $request->user);
        }

        // Gender filter
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Education Type filter
        if ($request->filled('education_type')) {
            $query->where('education_type', 'like', "%{$request->education_type}%");
        }

        // Profile Completion filter
        if ($request->filled('profile_completion')) {
            $query->where('profile_completion', 'like', "%{$request->profile_completion}%");
        }

        // Date Range
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [$request->from_date . ' 00:00:00', $request->to_date . ' 23:59:59']);
        }

        // Summary Stats
        $totalCount = NsdcCandidateData::count();
        $ekycCompletedCount = NsdcCandidateData::where('ekyc_completed', 'like', 'Yes%')->count();
        $profileCompletedCount = NsdcCandidateData::where('profile_completion', 'like', 'Complete%')->count();

        // States for filter dropdown (cached / distinct)
        $distinctStates = NsdcCandidateData::whereNotNull('state')
            ->where('state', '!=', '')
            ->distinct()
            ->orderBy('state')
            ->pluck('state');

        // Education types for filter dropdown
        $distinctEduTypes = NsdcCandidateData::whereNotNull('education_type')
            ->where('education_type', '!=', '')
            ->distinct()
            ->orderBy('education_type')
            ->pluck('education_type');

        $candidates = $query->orderByDesc('id')->paginate(50)->appends($request->all());
        $teamId = User::where('id', Auth::user()->id)->Orwhere('parent_id', Auth::user()->id)->pluck('id')->ToArray();
        $users = User::whereIn('id', $teamId)->where('software_category', Auth::user()->software_category)->get();
        return view('pages.nsdc_candidate_data.index', compact(
            'candidates',
            'totalCount',
            'ekycCompletedCount',
            'profileCompletedCount',
            'distinctStates',
            'distinctEduTypes',
            'users'
        ));
    }

    /**
     * High-speed batch import without gateway timeout
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:51200', // max 50MB
        ]);

        set_time_limit(0);
        ini_set('memory_limit', '512M');

        try {
            $file = $request->file('file');
            $import = new NsdcCandidateDataImport(Auth::id());
            Excel::import($import, $file);

            return redirect()->back()->with('success', "NSDC Candidate Data imported successfully! ({$import->importedCount} records added).");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Download formatted sample Excel file
     */
    public function downloadSample()
    {
        $exporter = new NsdcCandidateSampleExport();
        $spreadsheet = $exporter->generate();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="nsdc_candidate_sample_format.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Delete single candidate
     */
    public function destroy($id)
    {
        $candidate = NsdcCandidateData::findOrFail($id);
        $candidate->delete();

        return redirect()->back()->with('success', 'Candidate record deleted successfully.');
    }

    /**
     * Bulk Delete
     */
    public function bulkDelete(Request $request)
    {
        if ($request->filled('ids')) {
            $ids = explode(',', $request->ids);
            NsdcCandidateData::whereIn('id', $ids)->delete();
            return redirect()->back()->with('success', count($ids) . ' Candidate records deleted successfully.');
        }
        return redirect()->back()->with('error', 'No candidate records selected for deletion.');
    }

    public function promotionalMessage(Request $request)
    {

        $currentMonth = now()->month;
        $currentYear = now()->year;

        $users = User::where('software_category', Auth::user()->software_category)->where('is_active', 1)->get();
        $nsdcenquirys = NsdcEnquiry::where('is_pramossional', 0);
        // $nsdcenquirys = $nsdcenquirys->where('is_pramossional', 0);
        if (in_array($request->status, ['0', '1', '2', '3', '4'])) {
            $nsdcenquirys->where('status', $request->status);
        }


        if ($request->status === 'monthlyHot') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 4);
        } elseif ($request->status === 'monthlyProgress') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 1);
        } elseif ($request->status === 'monthlyOnBoarded') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear)
                ->where('status', 2);
        } elseif ($request->status === 'monthlyTotal') {
            $nsdcenquirys->whereMonth('created_at', $currentMonth)
                ->whereYear('created_at', $currentYear);
        }

        if (!in_array(Auth::user()->role, ['admin', 'business_head'])) {
            $nsdcenquirys->where('added_by', Auth::user()->id);
        }


        $nsdcenquirys = $nsdcenquirys->orderByDesc('id', 'desc')->paginate(25);
        $addedfroms = DB::table('added_froms')->get();
        $nsdc_status = NsdcStatus::where('is_active', 1)->get();
        $users = User::where('is_active', 1)->where('software_category', 'NSDC')->get();
        return view('pages.nsdc.promotional_message', compact('nsdcenquirys', 'addedfroms', 'nsdc_status', 'users'));
    }


    public function promotionalMessagePost(Request $request)
    {
        $enqIds = $request->ids;
        foreach ($enqIds as $id) {
            $e = NsdcEnquiry::find($id);
            $data = [
                'enq' => $id,
                'name' => $request->name,
                'whatsappNumber' => $e->contact,
                'email' => $e->email,
                'user_id' => $e->added_by,
            ];

            sendPramossionalMessage($data);
        }
        return redirect()->back()->with('success', 'Promotional Message Sent Successfully');
    }

    public function indexR(Request $request)
    {
        $sent = $request->input('sent', '1'); // 1 = sent, 0 = not sent, all = everything

        $query = DB::table('nsdc_enquiry');

        if ($sent === '1' || $sent === '0') {
            $query->where('is_pramossional', (int) $sent);
        }

        if ($request->filled('course')) {
            $query->where('course', $request->course);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', (int) $request->status);
        }


        if ($request->filled('q')) {
            $s = '%' . trim($request->q) . '%';
            $query->where(function ($w) use ($s) {
                $w->where('name', 'like', $s)
                    ->orWhere('contact', 'like', $s)
                    ->orWhere('email', 'like', $s);
            });
        }

        $rows = $query->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $stats = [
            'total'   => DB::table('nsdc_enquiry')->count(),
            'sent'    => DB::table('nsdc_enquiry')->where('is_pramossional', 1)->count(),
            'pending' => DB::table('nsdc_enquiry')->where('is_pramossional', 0)->count(),
            'today'   => DB::table('nsdc_enquiry')->where('is_pramossional', 1)->count(),
        ];

        $courses = DB::table('nsdc_enquiry')->whereNotNull('course')->where('course', '!=', '')->distinct()->orderBy('course')->pluck('course');

        $statusLabels = [0 => 'Pending', 1 => 'In Progress', 2 => 'Onboard', 3 => 'Closed']; // 3 ka label apne hisaab se badal lena

        return view('pages.nsdc.nsdc_promotional_report', compact('rows', 'stats', 'courses', 'statusLabels', 'sent'));
    }
}
