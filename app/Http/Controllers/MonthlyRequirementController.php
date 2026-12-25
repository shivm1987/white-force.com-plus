<?php

namespace App\Http\Controllers;

use App\Exports\MonthlyRequirementReportExport;
use App\Exports\MonthlyRequirementSampleExport;
use App\Imports\MonthlyRequirementImport;
use App\Models\Client;
use App\Models\ClientAllotment;
use App\Models\MonthlyPositionRequirement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MonthlyRequirementController extends Controller
{
    /**
     * Display the Monthly Position Requirement Report & Upload Dashboard
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $userCategory = $user->software_category ?? 'onrole';
        $userRole = strtolower($user->role ?? '');

        // Category is strictly taken from Auth user's software_category
        $categoryFilter = $userCategory;

        $query = MonthlyPositionRequirement::with(['user', 'client']);

        // Strictly filter by Auth user's software_category
        $query->where('software_category', $userCategory);

        // Filter: Parent and Child Wise Hierarchy
        $selectedParentId = $request->get('parent_id');
        $selectedChildId = $request->get('child_id');

        if (!empty($selectedParentId)) {
            $parent = User::find($selectedParentId);
            $allChilds = $parent ? $parent->descendantIds($userCategory) : [];
            array_unshift($allChilds, (int) $selectedParentId);

            if (!empty($selectedChildId) && $selectedChildId != '0') {
                $query->where('user_id', $selectedChildId);
            } else {
                $query->whereIn('user_id', $allChilds);
            }
        } elseif (!empty($selectedChildId) && $selectedChildId != '0') {
            $query->where('user_id', $selectedChildId);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        } else {
            // Access Control Logic for non-admin users default view
            if ($userRole !== 'admin' && $userRole !== 'superadmin') {
                $allowedUserIds = array_merge([$user->id], $user->descendantIds($categoryFilter) ?? []);
                $query->whereIn('user_id', $allowedUserIds);
            }
        }

        // Filter: Month
        if ($request->filled('month')) {
            $query->where('month', 'like', '%' . $request->month . '%');
        }

        // Filter: Company Name / Client
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . $request->company_name . '%');
        }

        // Filter: Position Name Search
        if ($request->filled('position_name')) {
            $query->where('position_name', 'like', '%' . $request->position_name . '%');
        }

        // Filter: Year / Date From & To
        if ($request->filled('date_from')) {
            $query->whereDate('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('date', '<=', $request->date_to);
        }

        // Calculate Summary Card Metrics on the filtered query
        $filteredQueryForMetrics = clone $query;
        $totalPositions = (int) $filteredQueryForMetrics->sum('position_count');
        $totalClosed = (int) $filteredQueryForMetrics->sum('position_closed');
        $totalBacklog = (int) $filteredQueryForMetrics->sum('backlog_position');
        $totalCompanies = $filteredQueryForMetrics->distinct('company_name')->count('company_name');

        // Client-wise sorted Paginated List
        $requirements = $query->orderBy('company_name', 'asc')->orderBy('id', 'desc')->paginate(25)->withQueryString();

        // Fetch Parent-Child dropdown lists filtered by category
        $categoryUserIds = User::where('software_category', $userCategory)->where('is_active', 1)->pluck('id')->toArray();
        $allParentsRaw = getAllParentRollWise();
        $allParents = [];
        foreach ($allParentsRaw as $role => $users) {
            $filtered = array_intersect_key($users, array_flip(array_map('intval', $categoryUserIds)));
            if (!empty($filtered)) {
                $allParents[$role] = $filtered;
            }
        }

        $dropdownChildren = [];
        if ($request->filled('parent_id')) {
            $allChilds = User::where('parent_id', $request->parent_id)->where('software_category', $userCategory)->pluck('id')->toArray();
            array_unshift($allChilds, (int) $request->parent_id);
            $dropdownChildren = User::whereIn('id', $allChilds)->where('software_category', $userCategory)->get();
        }

        // Fetch Managers / Subordinates List for dropdown filter
        if ($userRole === 'admin' || $userRole === 'superadmin') {
            $managersList = User::where('is_active', 1)
                ->when(!empty($categoryFilter), function ($q) use ($categoryFilter) {
                    return $q->where('software_category', $categoryFilter);
                })
                ->orderBy('name')
                ->get();
        } else {
            $allowedUserIds = array_merge([$user->id], $user->descendantIds($userCategory) ?? []);
            $managersList = User::whereIn('id', $allowedUserIds)->orderBy('name')->get();
        }

        // Fetch Allotted Clients for Manager (used in manual entry form dropdown & excel)
        $userAndDescendants = array_merge([$user->id], $user->descendantIds($categoryFilter) ?? []);
        $allottedClientIds = ClientAllotment::whereIn('alloted_to', $userAndDescendants)
            ->pluck('client_id')
            ->filter()
            ->unique()
            ->toArray();

        if (!empty($allottedClientIds)) {
            $allottedClients = Client::where(function ($q) use ($allottedClientIds, $userAndDescendants) {
                    $q->whereIn('id', $allottedClientIds)
                      ->orWhereIn('created_by', $userAndDescendants);
                })
                ->where('software_category', $categoryFilter)
                ->where('is_active', 1)
                ->orderBy('name')
                ->get();
        } else {
            $allottedClients = Client::where('software_category', $categoryFilter)
                ->where('is_active', 1)
                ->orderBy('name')
                ->get();
        }

        return view('reports.monthly_requirement_report', compact(
            'requirements',
            'totalPositions',
            'totalClosed',
            'totalBacklog',
            'totalCompanies',
            'managersList',
            'allottedClients',
            'categoryFilter',
            'allParents',
            'dropdownChildren'
        ));
    }

    /**
     * Download Dynamic Sample Excel File for Manager
     */
    public function downloadSample()
    {
        $export = new MonthlyRequirementSampleExport();
        $spreadsheet = $export->generate();

        $fileName = 'Monthly_Requirement_Template_' . date('M_Y') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * Import Excel File uploaded by Manager
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240'
        ]);

        try {
            $file = $request->file('excel_file');
            $importer = new MonthlyRequirementImport();
            $importer->import($file->getRealPath());

            $count = $importer->getImportedCount();
            $errors = $importer->getErrors();

            if (!empty($errors)) {
                return redirect()->back()->with('error', implode('<br>', $errors));
            }

            return redirect()->back()->with('success', "🎉 Successfully imported {$count} monthly position requirements!");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Import Failed: ' . $e->getMessage());
        }
    }

    /**
     * Store single requirement manually via UI Modal
     */
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position_name' => 'required|string|max:255',
            'position_count' => 'required|integer|min:0',
            'position_closed' => 'nullable|integer|min:0',
            'backlog_position' => 'nullable|integer|min:0',
            'month' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $user = Auth::user();

        // Check if company_name maps to a Client ID
        $client = Client::where('name', trim($request->company_name))->first();

        MonthlyPositionRequirement::create([
            'user_id' => $user->id,
            'software_category' => $request->get('software_category', $user->software_category ?? 'onrole'),
            'month' => trim($request->month),
            'date' => $request->date ?: date('Y-m-d'),
            'company_name' => trim($request->company_name),
            'client_id' => $client ? $client->id : $request->client_id,
            'position_name' => trim($request->position_name),
            'position_count' => (int) $request->position_count,
            'position_closed' => (int) ($request->position_closed ?? 0),
            'backlog_position' => (int) ($request->backlog_position ?? 0),
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Monthly position requirement added successfully!');
    }

    /**
     * Update single requirement record
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position_name' => 'required|string|max:255',
            'position_count' => 'required|integer|min:0',
            'position_closed' => 'nullable|integer|min:0',
            'backlog_position' => 'nullable|integer|min:0',
            'month' => 'required|string',
            'date' => 'nullable|date',
        ]);

        $record = MonthlyPositionRequirement::findOrFail($id);

        $client = Client::where('name', trim($request->company_name))->first();

        $record->update([
            'company_name' => trim($request->company_name),
            'client_id' => $client ? $client->id : $record->client_id,
            'position_name' => trim($request->position_name),
            'position_count' => (int) $request->position_count,
            'position_closed' => (int) ($request->position_closed ?? 0),
            'backlog_position' => (int) ($request->backlog_position ?? 0),
            'month' => trim($request->month),
            'date' => $request->date ?: $record->date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Monthly position requirement updated successfully!');
    }

    /**
     * Delete requirement record
     */
    public function destroy($id)
    {
        $record = MonthlyPositionRequirement::findOrFail($id);
        $record->delete();

        return redirect()->back()->with('success', 'Requirement record deleted successfully!');
    }

    /**
     * Export Report to Excel
     */
    public function exportReport(Request $request)
    {
        $user = Auth::user();
        $userCategory = $user->software_category ?? 'onrole';
        $userRole = strtolower($user->role ?? '');

        $query = MonthlyPositionRequirement::with(['user', 'client']);
        $query->where('software_category', $userCategory);

        // Filter: Parent and Child Wise Hierarchy
        $selectedParentId = $request->get('parent_id');
        $selectedChildId = $request->get('child_id');

        if (!empty($selectedParentId)) {
            $parent = User::find($selectedParentId);
            $allChilds = $parent ? $parent->descendantIds($userCategory) : [];
            array_unshift($allChilds, (int) $selectedParentId);

            if (!empty($selectedChildId) && $selectedChildId != '0') {
                $query->where('user_id', $selectedChildId);
            } else {
                $query->whereIn('user_id', $allChilds);
            }
        } elseif (!empty($selectedChildId) && $selectedChildId != '0') {
            $query->where('user_id', $selectedChildId);
        } elseif ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        } else {
            if ($userRole !== 'admin' && $userRole !== 'superadmin') {
                $allowedUserIds = array_merge([$user->id], $user->descendantIds($userCategory) ?? []);
                $query->whereIn('user_id', $allowedUserIds);
            }
        }
        if ($request->filled('month')) {
            $query->where('month', 'like', '%' . $request->month . '%');
        }
        if ($request->filled('company_name')) {
            $query->where('company_name', 'like', '%' . $request->company_name . '%');
        }
        if ($request->filled('position_name')) {
            $query->where('position_name', 'like', '%' . $request->position_name . '%');
        }

        $data = $query->orderBy('id', 'desc')->get();

        $fileName = 'Monthly_Position_Requirement_Report_' . date('d_M_Y') . '.xlsx';
        return Excel::download(new MonthlyRequirementReportExport($data), $fileName);
    }
}
