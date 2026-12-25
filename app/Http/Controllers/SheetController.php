<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Sheet;
use App\Models\User;
use App\Models\ExcelSheets;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SheetsImport;
use Illuminate\Support\Facades\Auth;
use App\Models\Position;
use App\Exports\CallingSheetSampleExport;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SheetController extends Controller
{
    public function sheet_view(Request $request)
    {
        $user = Auth::user();
        $childUsers = $user->descendantIds();
        array_unshift($childUsers, $user->id);

        $softwareCategory = $user->software_category ?? 'onrole';
        $allowedCategories = ($softwareCategory === 'offrole') ? ['offrole'] : ['onrole', 'corporate'];

        // Fetch active category users once for fast in-memory tree building (0 recursive DB calls)
        $allCategoryUsers = User::whereIn('software_category', $allowedCategories)
            ->where('is_active', 1)
            ->get(['id', 'name', 'role', 'parent_id']);

        $childrenMap = [];
        foreach ($allCategoryUsers as $u) {
            if ($u->parent_id) {
                $childrenMap[$u->parent_id][] = (int)$u->id;
            }
        }

        // Recursive in-memory tree helper
        $getTreeIds = function ($userId) use (&$getTreeIds, &$childrenMap) {
            $ids = [];
            if (isset($childrenMap[$userId])) {
                foreach ($childrenMap[$userId] as $cId) {
                    $ids[] = $cId;
                    $ids = array_merge($ids, $getTreeIds($cId));
                }
            }
            return $ids;
        };

        // Current user child list
        $childUsers = $getTreeIds($user->id);
        array_unshift($childUsers, (int)$user->id);

        // Retrieve hierarchy users for filter dropdowns
        $parentUsers = $allCategoryUsers->whereIn('role', ['admin', 'business_head', 'general_manager', 'senior_manager', 'manager']);
        $recruiterUsers = $allCategoryUsers->whereIn('id', $childUsers);

        // Build parentChildMap for dynamic cascading dropdowns
        $parentChildMap = [];
        foreach ($parentUsers as $pUser) {
            $descendants = $getTreeIds($pUser->id);
            array_unshift($descendants, (int)$pUser->id);
            $parentChildMap[$pUser->id] = array_values(array_unique($descendants));
        }

        // Build calling sheet candidates query
        $query = Sheet::with(['GetUser'])
            ->whereIn('software_category', $allowedCategories);

        // Hierarchy scoping:
        if (in_array($user->role, ['admin', 'business_head'])) {
            // Admin sees all in software category
        } else {
            $query->whereIn('created_by', $childUsers);
        }

        // Filter: Parent Manager
        if ($request->filled('parent_id')) {
            $parentChildIds = $getTreeIds((int)$request->parent_id);
            array_unshift($parentChildIds, (int)$request->parent_id);
            $query->whereIn('created_by', $parentChildIds);
        }

        // Filter: Child / Recruiter
        if ($request->filled('user_id')) {
            $query->where('created_by', $request->user_id);
        }

        // Filter: Date Range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('start_date')) {
            $query->where('created_at', '>=', $request->start_date . ' 00:00:00');
        } elseif ($request->filled('end_date')) {
            $query->where('created_at', '<=', $request->end_date . ' 23:59:59');
        }

        // Filter: Company Name
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . trim($request->company_name) . '%');
        }

        // Filter: Role / Position
        if ($request->filled('position')) {
            $query->where('position', 'like', '%' . trim($request->position) . '%');
        }

        // Filter: Location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . trim($request->location) . '%');
        }

        // Filter: Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Dynamic & Comprehensive Filter Options
        $cachePrefix = 'sheet_flt_v3_' . md5(json_encode($allowedCategories));

        $distinctCompanies = \Illuminate\Support\Facades\Cache::remember($cachePrefix . '_comp', 300, function () use ($allowedCategories) {
            $sheetCompanies = Sheet::whereIn('software_category', $allowedCategories)
                ->whereNotNull('company_name')->where('company_name', '!=', '')
                ->orderBy('id', 'desc')
                ->limit(3000)
                ->pluck('company_name');

            $clientCompanies = \App\Models\Client::whereNotNull('name')->where('name', '!=', '')
                ->pluck('name');

            return $sheetCompanies->merge($clientCompanies)
                ->map(fn($c) => trim($c))
                ->filter(fn($c) => !empty($c) && strlen($c) > 1 && !in_array($c, ['-', '*', '.', 'N/A', 'na', 'null']))
                ->unique(fn($c) => strtolower($c))
                ->values()
                ->sortBy(fn($c) => strtolower($c))
                ->values();
        });

        $distinctPositions = \Illuminate\Support\Facades\Cache::remember($cachePrefix . '_pos', 300, function () use ($allowedCategories) {
            $sheetPositions = Sheet::whereIn('software_category', $allowedCategories)
                ->whereNotNull('position')->where('position', '!=', '')
                ->orderBy('id', 'desc')
                ->limit(3000)
                ->pluck('position');

            $activePositions = Position::whereIn('software_category', $allowedCategories)
                ->whereNotNull('position_name')->where('position_name', '!=', '')
                ->pluck('position_name');

            return $sheetPositions->merge($activePositions)
                ->map(fn($p) => trim($p))
                ->filter(fn($p) => !empty($p) && strlen($p) > 1 && !in_array($p, ['-', '*', '.', 'N/A', 'na', 'null']))
                ->unique(fn($p) => strtolower($p))
                ->values()
                ->sortBy(fn($p) => strtolower($p))
                ->values();
        });

        $distinctLocations = \Illuminate\Support\Facades\Cache::remember($cachePrefix . '_loc', 300, function () use ($allowedCategories) {
            $sheetLocations = Sheet::whereIn('software_category', $allowedCategories)
                ->whereNotNull('location')->where('location', '!=', '')
                ->orderBy('id', 'desc')
                ->limit(3000)
                ->pluck('location');

            $activeLocations = Position::whereIn('software_category', $allowedCategories)
                ->whereNotNull('city')->where('city', '!=', '')
                ->pluck('city');

            return $sheetLocations->merge($activeLocations)
                ->map(fn($l) => trim($l))
                ->filter(fn($l) => !empty($l) && strlen($l) > 1 && !in_array($l, ['-', '*', '.', 'N/A', 'na', 'null']))
                ->unique(fn($l) => strtolower($l))
                ->values()
                ->sortBy(fn($l) => strtolower($l))
                ->values();
        });

        $distinctStatuses = \Illuminate\Support\Facades\Cache::remember($cachePrefix . '_st', 300, function () use ($allowedCategories) {
            $sheetStatuses = Sheet::whereIn('software_category', $allowedCategories)
                ->whereNotNull('status')->where('status', '!=', '')
                ->orderBy('id', 'desc')
                ->limit(1000)
                ->pluck('status');

            $standardStatuses = collect([
                'interested',
                'not interested',
                'no answer',
                'ringing',
                'call back',
                'wrong number',
                'switched off',
                'out of coverage',
                'busy',
                'completed',
                'initiated',
                'connected',
                'joined',
                'rejected',
                'hold'
            ]);

            return $sheetStatuses->merge($standardStatuses)
                ->map(fn($s) => trim($s))
                ->filter(fn($s) => !empty($s) && strlen($s) > 1 && !in_array($s, ['-', '*', '.', '..', 'null']))
                ->unique(fn($s) => strtolower($s))
                ->values()
                ->sortBy(fn($s) => strtolower($s))
                ->values();
        });

        // Fast paginated candidates list
        $candidates = $query->orderBy('id', 'desc')->paginate(25)->appends($request->all());

        // Uploaded Excel files list
        $excelSheet = ExcelSheets::with('GetUser')
            ->whereIn('created_by', $childUsers)
            ->whereIn('software_category', $allowedCategories)
            ->orderBy('id', 'desc')
            ->paginate(10);

        $count = $candidates->total();
        $currentUser = $user->role;
        if (Auth::user()->software_category == 'franchise-onrole' || Auth::user()->software_category == 'partner') {
            return view('partner.pages.sheet.sheet_view', compact(
                'candidates',
                'excelSheet',
                'currentUser',
                'count',
                'parentUsers',
                'recruiterUsers',
                'parentChildMap',
                'distinctCompanies',
                'distinctPositions',
                'distinctLocations',
                'distinctStatuses'
            ));
        }

        return view('pages.sheet.sheet_view', compact(
            'candidates',
            'excelSheet',
            'currentUser',
            'count',
            'parentUsers',
            'recruiterUsers',
            'parentChildMap',
            'distinctCompanies',
            'distinctPositions',
            'distinctLocations',
            'distinctStatuses'
        ));
    }

    // Excel sheet import function
    public function importExcel(Request $request)
    {
        set_time_limit(300);
        ini_set('memory_limit', '512M');
        \Illuminate\Support\Facades\DB::disableQueryLog();

        $request->validate([
            'file' => 'required'
        ]);
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();

        $excelSheet = new ExcelSheets();
        $excelSheet->name = $fileName;
        $excelSheet->software_category = Auth::user()->software_category ?? 'onrole';
        $excelSheet->created_by = Auth::user()->id;
        $excelSheet->save();

        $excel_id = $excelSheet->id;
        $import = new SheetsImport($excel_id);
        Excel::import($import, $file);

        $importedCount = isset($import->importedCount) ? $import->importedCount : (method_exists($import, 'getImportedCount') ? $import->getImportedCount() : 0);

        if ($importedCount == 0) {
            // Delete the empty ExcelSheet entry if no candidate was imported
            $excelSheet->delete();
            return redirect('sheet_view')->with('warning', 'No candidate data found in the imported sheet.');
        }

        if (in_array(Auth::user()->software_category, ['partner', 'franchise-onrole'])) {
            return redirect('partner_sheet_view_list')
                ->with('success', "Calling sheet imported successfully: {$importedCount} candidate(s) added.");
        }

        return redirect('sheet_view')->with('success', "Calling sheet imported successfully: {$importedCount} candidate(s) added.");
    }

    public function sheet($sheetId)
    {
        $sheetName = ExcelSheets::where('id', $sheetId)->where('software_category', Auth::user()->software_category)->first();
        $sheetName = $sheetName->name ?? "Not Found";

        $sheet = Sheet::with(['GetUser', 'wiraCalls'])->where('excel_id', $sheetId)->where('software_category', Auth::user()->software_category)->orderBy('id', 'desc')->paginate(100);
        $positions = Position::with('findClientGet')->where('created_by', Auth::user()->id)->where('is_active', 1)->get();
        if (Auth::user()->software_category == 'partner' || Auth::user()->software_category == 'franchise-onrole') {
            return view('partner.pages.sheet.sheet', compact('sheet', 'sheetName'));
        }
        return view('pages.sheet.sheet', compact('sheet', 'sheetName', 'positions'));
    }

    // Delete single sheet entry
    public function callingSheetDelete($id)
    {
        $calling_sheet = Sheet::where('id', $id)->first();
        if ($calling_sheet) {
            $calling_sheet->delete();
        }
        return back()->with('success', 'Calling Sheet candidate deleted successfully.');
    }

    public function bulkDelete(Request $request)
    {
        if ($request->id) {
            $ids = explode(",", $request->id);
            foreach ($ids as $id) {
                $excelSheet = ExcelSheets::where('id', $id)->first();
                if ($excelSheet) {
                    $excelSheet->delete();
                }
            }
            return back()->with('success', 'Calling Sheet bulk delete successful.');
        } else {
            return back();
        }
    }

    // Update candidate status (strictly 3 allowed statuses)
    public function updateCandidateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Interested,Not Interested,Call not connected',
        ]);

        $sheet = Sheet::findOrFail($id);
        $sheet->status = $request->status;
        $sheet->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!',
                'status' => $sheet->status
            ]);
        }

        return back()->with('success', 'Candidate status updated successfully!');
    }

    // Add manager's remark function
    public function addManagerRemark(Request $request, $id)
    {
        $sheet = Sheet::where('id', $id)->first();
        if (! $sheet) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Candidate record not found.'], 404);
            }
            return back()->with('error', 'Candidate record not found.');
        }

        $sheet->manager_remerk = $request->remark;
        $sheet->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Manager remark saved successfully!',
                'remark' => $sheet->manager_remerk
            ]);
        }

        return back()->with('success', 'Manager Remark Added Successfully');
    }

    public function addGMRemark(Request $request, $id)
    {
        $sheet = Sheet::where('id', $id)->first();
        if ($sheet) {
            $sheet->gm_remark = $request->remark;
            $sheet->save();
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'GM remark saved successfully!',
                'remark' => $sheet->gm_remark
            ]);
        }

        return back()->with('success', 'GM Remark Added Successfully');
    }

    // Delete Excel sheet & associated candidates
    public function deleteExcel($id)
    {
        $excelSheet = ExcelSheets::where('id', $id)->first();
        if ($excelSheet) {
            $excelSheet->delete();
            Sheet::where('excel_id', $id)->delete();
        }
        return back()->with('success', 'Calling Sheet Deleted Successfully');
    }

    // Dynamic Sample Excel Download with Recruiter-specific Dropdowns & Feedback column
    public function downloadSampleExcel()
    {
        $exporter = new CallingSheetSampleExport();
        $spreadsheet = $exporter->generate();

        $fileName = 'Calling_Sheet_Sample.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }
}
