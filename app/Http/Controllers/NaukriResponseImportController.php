<?php

namespace App\Http\Controllers;

use App\Exports\NaukriResponseSampleExport;
use App\Imports\NaukriResponseImport;
use App\Models\Candidate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class NaukriResponseImportController extends Controller
{
    /**
     * Display the Naukri Response candidates list with filters.
     * Accessible only by candidate-master category users.
     */
    public function index(Request $request)
    {
        $userCategory = Auth::user()->software_category ?? '';
        if (!in_array($userCategory, ['candidates-master', 'candidate-master'])) {
            return redirect()->back()->with('error', 'Only candidate_master category users are authorized to view this page.');
        }

        $query = Candidate::with('createdBy')
            ->where('source', 'Naukri Response')
            ->orderBy('id', 'desc');

        if ($request->filled('fromDate') && $request->filled('toDate')) {
            $query->whereBetween('created_at', [$request->fromDate . ' 00:00:00', $request->toDate . ' 23:59:59']);
        }

        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->filled('job_title')) {
            $query->where('job_title', $request->job_title);
        }

        if ($request->filled('location')) {
            $query->where(function ($q) use ($request) {
                $q->where('current_location', 'like', '%' . $request->location . '%')
                  ->orWhere('city', 'like', '%' . $request->location . '%');
            });
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }

        $totalCount = (clone $query)->count();
        $candidates = $query->paginate(20);

        // Unique job titles for dropdown filter
        $jobTitles = Candidate::where('source', 'Naukri Response')
            ->whereNotNull('job_title')
            ->select('job_title')
            ->distinct()
            ->pluck('job_title');

        // Master users for filter dropdown
        $masterUsers = User::whereIn('software_category', ['candidates-master', 'candidate-master'])
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'email']);

        return view('pages.new_import_candidate.naukri_import_candidate_list', compact('candidates', 'totalCount', 'jobTitles', 'masterUsers'));
    }

    /**
     * Import candidates from Naukri Response Excel file.
     * Validates candidate_master category, sets timeouts, and skips duplicates.
     */
    public function import(Request $request)
    {
        $userCategory = Auth::user()->software_category ?? '';
        if (!in_array($userCategory, ['candidates-master', 'candidate-master'])) {
            return back()->with('error', 'Only candidate_master category users are authorized to import Naukri responses.');
        }

        $request->validate([
            'file' => 'required|mimes:xls,xlsx,csv',
        ]);

        try {
            // Prevent gateway / script timeouts on large excel uploads
            set_time_limit(300);
            ini_set('memory_limit', '512M');

            $file = $request->file('file');
            $import = new NaukriResponseImport();
            Excel::import($import, $file);

            $msg = "Naukri Responses imported successfully! (Imported: {$import->importedCount}, Duplicates: {$import->duplicateCount}, Skipped: {$import->skippedCount})";
            return back()->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Error importing Naukri Excel: ' . $e->getMessage());
        }
    }

    /**
     * Download the sample excel format for Naukri Response imports.
     */
    public function downloadSample()
    {
        $userCategory = Auth::user()->software_category ?? '';
        if (!in_array($userCategory, ['candidates-master', 'candidate-master'])) {
            return back()->with('error', 'Unauthorized access.');
        }

        $filePath = public_path('assets/excel/naukri_response_sample.xlsx');
        if (file_exists($filePath)) {
            return response()->download($filePath, 'naukri_response_sample.xlsx');
        }

        return Excel::download(new NaukriResponseSampleExport(), 'naukri_response_sample.xlsx');
    }
}
