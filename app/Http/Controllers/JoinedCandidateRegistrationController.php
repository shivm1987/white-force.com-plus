<?php

namespace App\Http\Controllers;

use App\Exports\JoinedCandidateRegistrationExport;
use App\Models\Pipeline;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class JoinedCandidateRegistrationController extends Controller
{
    /**
     * Display the Joined Candidates Registration List (Offrole Only)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        if (($user->software_category ?? '') !== 'offrole') {
            abort(403, 'This report is only available for offrole software category.');
        }

        $userCategory = 'offrole';
        $userRole = strtolower($user->role ?? '');

        // Base query: Joined stage candidates strictly for offrole software category
        $query = Pipeline::with(['candidate', 'position', 'pco.realparent', 'unlockedByUser'])
            ->where('software_category', 'offrole')
            ->where(function ($q) {
                $q->where('stage', 'joined')
                  ->orWhere('is_joined', 1);
            });

        // Date Filter: Default from 1 October 2026 onwards
        $fromDate = $request->get('from_date', '2026-10-01');
        $toDate = $request->get('to_date', Carbon::now()->format('Y-m-d'));

        if (!empty($fromDate) && !empty($toDate)) {
            $query->where(function ($q) use ($fromDate, $toDate) {
                $q->where(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate)
                        ->whereDate('joining_date', '<=', $toDate);
                })->orWhere(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate)
                        ->whereDate('created_at', '<=', $toDate);
                });
            });
        } elseif (!empty($fromDate)) {
            $query->where(function ($q) use ($fromDate) {
                $q->where(function ($sub) use ($fromDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate);
                })->orWhere(function ($sub) use ($fromDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate);
                });
            });
        }

        // Parent and Child Hierarchy Filter
        $selectedParentId = $request->get('parent_id');
        $selectedChildId = $request->get('child_id');

        if (!empty($selectedParentId)) {
            $parent = User::find($selectedParentId);
            $allChilds = $parent ? $parent->descendantIds($userCategory) : [];
            array_unshift($allChilds, (int) $selectedParentId);

            if (!empty($selectedChildId) && $selectedChildId != '0') {
                $query->where('created_by', $selectedChildId);
            } else {
                $query->whereIn('created_by', $allChilds);
            }
        } elseif (!empty($selectedChildId) && $selectedChildId != '0') {
            $query->where('created_by', $selectedChildId);
        } else {
            // Role-based hierarchy access: non-admins see themselves & their offrole team
            if (!in_array($userRole, ['admin', 'superadmin'])) {
                $allowedUserIds = array_merge([$user->id], $user->descendantIds($userCategory) ?? []);
                $query->whereIn('created_by', $allowedUserIds);
            }
        }

        // Registration Code Status Filter (All, Added, Pending)
        $codeStatus = $request->get('code_status', 'all');
        if ($codeStatus === 'added') {
            $query->whereNotNull('registration_code')->where('registration_code', '!=', '');
        } elseif ($codeStatus === 'pending') {
            $query->where(function ($q) {
                $q->whereNull('registration_code')->orWhere('registration_code', '');
            });
        }

        // Search Filter (Candidate Name, Mobile, Position, Registration Code)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('registration_code', 'like', "%{$search}%")
                  ->orWhereHas('candidate', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('mobile', 'like', "%{$search}%");
                  })
                  ->orWhereHas('position', function ($sub) use ($search) {
                      $sub->where('position_name', 'like', "%{$search}%");
                  });
            });
        }

        // Summary Metric Counts
        $countQuery = clone $query;
        $totalJoined = (clone $countQuery)->count();
        $codeAddedCount = (clone $countQuery)->whereNotNull('registration_code')->where('registration_code', '!=', '')->count();
        $codePendingCount = $totalJoined - $codeAddedCount;

        // Paginated Results
        $candidates = $query->orderBy('joining_date', 'desc')->orderBy('id', 'desc')->paginate(25)->withQueryString();

        // Hierarchy Dropdowns Filtered Strictly by Offrole Category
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
        if (!empty($selectedParentId)) {
            $childUserIds = User::where('parent_id', $selectedParentId)->where('software_category', $userCategory)->where('is_active', 1)->pluck('id')->toArray();
            array_unshift($childUserIds, (int) $selectedParentId);
            $dropdownChildren = User::whereIn('id', $childUserIds)->where('software_category', $userCategory)->orderBy('name', 'asc')->get();
        }

        return view('reports.joined_candidates_registration', compact(
            'candidates',
            'allParents',
            'dropdownChildren',
            'selectedParentId',
            'selectedChildId',
            'fromDate',
            'toDate',
            'codeStatus',
            'totalJoined',
            'codeAddedCount',
            'codePendingCount',
            'userRole'
        ));
    }

    /**
     * Update Registration Code for a Pipeline record via AJAX (Offrole Only)
     */
    public function saveRegistrationCode(Request $request)
    {
        $user = Auth::user();
        if (($user->software_category ?? '') !== 'offrole') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized. This feature is strictly restricted to offrole category.'
            ], 403);
        }

        $request->validate([
            'pipeline_id' => 'required|integer|exists:pipelines,id',
            'registration_code' => 'required|string|max:100',
        ]);

        $pipeline = Pipeline::with(['candidate', 'position', 'pco'])
            ->where('software_category', 'offrole')
            ->find($request->pipeline_id);

        if (!$pipeline) {
            return response()->json([
                'status' => false,
                'message' => 'Offrole pipeline record not found.'
            ], 404);
        }

        // Verify Lock Status
        $lockInfo = $pipeline->getRegistrationLockInfo();
        if ($lockInfo['is_locked'] && !$lockInfo['can_submit']) {
            return response()->json([
                'status' => false,
                'message' => $lockInfo['message'] . ' Please get it unlocked by General Manager or Admin first.'
            ], 403);
        }

        $cleanCode = strtoupper(trim($request->registration_code));

        $pipeline->registration_code = $cleanCode;
        $pipeline->save();

        return response()->json([
            'status' => true,
            'message' => 'Registration code updated successfully!',
            'registration_code' => $cleanCode,
            'pipeline_id' => $pipeline->id,
            'candidate_name' => $pipeline->candidate->name ?? 'Candidate'
        ]);
    }

    /**
     * Unlock a candidate for registration code entry
     * Rules:
     * - Only General Manager or Admin can unlock.
     * - General Manager can unlock only up to 5 days after lock (joining_date + 8 days).
     * - Admin can unlock anytime.
     */
    public function unlockCandidate(Request $request)
    {
        $user = Auth::user();
        if (($user->software_category ?? '') !== 'offrole') {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized software category.'
            ], 403);
        }

        $userRole = strtolower($user->role ?? '');
        $isAdmin = in_array($userRole, ['admin', 'superadmin']);
        $isGM = ($userRole === 'general_manager');

        if (!$isAdmin && !$isGM) {
            return response()->json([
                'status' => false,
                'message' => 'Access Denied. Only General Manager or Admin can unlock candidate registration.'
            ], 403);
        }

        $request->validate([
            'pipeline_id' => 'required|integer|exists:pipelines,id',
        ]);

        $pipeline = Pipeline::with(['candidate'])
            ->where('software_category', 'offrole')
            ->find($request->pipeline_id);

        if (!$pipeline) {
            return response()->json([
                'status' => false,
                'message' => 'Pipeline record not found.'
            ], 404);
        }

        $joiningDateRaw = $pipeline->joining_date ?? ($pipeline->created_at ? $pipeline->created_at->format('Y-m-d') : null);
        if ($joiningDateRaw && $isGM) {
            $now = Carbon::now()->startOfDay();
            $joiningDate = Carbon::parse($joiningDateRaw)->startOfDay();
            $lockDate = $joiningDate->copy()->addDays(3);
            $gmExpiryDate = $lockDate->copy()->addDays(5); // 5 days after lock

            if ($now->gt($gmExpiryDate)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Lock has exceeded 5 days (expired on ' . $gmExpiryDate->format('d M, Y') . '). Only Admin can unlock now.'
                ], 403);
            }
        }

        // Perform Unlock
        $pipeline->is_registration_unlocked = 1;
        $pipeline->registration_unlocked_by = $user->id;
        $pipeline->registration_unlocked_at = Carbon::now();
        $pipeline->save();

        return response()->json([
            'status' => true,
            'message' => 'Candidate registration unlocked successfully by ' . $user->name . '!',
            'pipeline_id' => $pipeline->id,
            'unlocked_by' => $user->name,
            'unlocked_at' => Carbon::now()->format('d M, Y H:i'),
            'candidate_name' => $pipeline->candidate->name ?? 'Candidate'
        ]);
    }

    /**
     * Re-lock candidate registration (Admin / GM only)
     */
    public function lockCandidate(Request $request)
    {
        $user = Auth::user();
        $userRole = strtolower($user->role ?? '');
        $isAdmin = in_array($userRole, ['admin', 'superadmin']);
        $isGM = ($userRole === 'general_manager');

        if (!$isAdmin && !$isGM) {
            return response()->json([
                'status' => false,
                'message' => 'Access Denied. Only General Manager or Admin can lock candidate registration.'
            ], 403);
        }

        $request->validate([
            'pipeline_id' => 'required|integer|exists:pipelines,id',
        ]);

        $pipeline = Pipeline::where('software_category', 'offrole')->find($request->pipeline_id);
        if (!$pipeline) {
            return response()->json(['status' => false, 'message' => 'Pipeline record not found.'], 404);
        }

        $pipeline->is_registration_unlocked = 0;
        $pipeline->save();

        return response()->json([
            'status' => true,
            'message' => 'Candidate registration locked successfully.',
            'pipeline_id' => $pipeline->id
        ]);
    }

    /**
     * Export Filtered Joined Candidates to Excel (Offrole Only)
     */
    public function export(Request $request)
    {
        $user = Auth::user();
        if (($user->software_category ?? '') !== 'offrole') {
            abort(403, 'This report is only available for offrole software category.');
        }

        $userCategory = 'offrole';
        $userRole = strtolower($user->role ?? '');

        $query = Pipeline::with(['candidate', 'position', 'pco.realparent'])
            ->where('software_category', 'offrole')
            ->where(function ($q) {
                $q->where('stage', 'joined')
                  ->orWhere('is_joined', 1);
            });

        $fromDate = $request->get('from_date', '2026-10-01');
        $toDate = $request->get('to_date', Carbon::now()->format('Y-m-d'));

        if (!empty($fromDate) && !empty($toDate)) {
            $query->where(function ($q) use ($fromDate, $toDate) {
                $q->where(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate)
                        ->whereDate('joining_date', '<=', $toDate);
                })->orWhere(function ($sub) use ($fromDate, $toDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate)
                        ->whereDate('created_at', '<=', $toDate);
                });
            });
        } elseif (!empty($fromDate)) {
            $query->where(function ($q) use ($fromDate) {
                $q->where(function ($sub) use ($fromDate) {
                    $sub->whereNotNull('joining_date')
                        ->whereDate('joining_date', '>=', $fromDate);
                })->orWhere(function ($sub) use ($fromDate) {
                    $sub->whereNull('joining_date')
                        ->whereDate('created_at', '>=', $fromDate);
                });
            });
        }

        $selectedParentId = $request->get('parent_id');
        $selectedChildId = $request->get('child_id');

        if (!empty($selectedParentId)) {
            $parent = User::find($selectedParentId);
            $allChilds = $parent ? $parent->descendantIds($userCategory) : [];
            array_unshift($allChilds, (int) $selectedParentId);

            if (!empty($selectedChildId) && $selectedChildId != '0') {
                $query->where('created_by', $selectedChildId);
            } else {
                $query->whereIn('created_by', $allChilds);
            }
        } elseif (!empty($selectedChildId) && $selectedChildId != '0') {
            $query->where('created_by', $selectedChildId);
        } else {
            if (!in_array($userRole, ['admin', 'superadmin'])) {
                $allowedUserIds = array_merge([$user->id], $user->descendantIds($userCategory) ?? []);
                $query->whereIn('created_by', $allowedUserIds);
            }
        }

        $codeStatus = $request->get('code_status', 'all');
        if ($codeStatus === 'added') {
            $query->whereNotNull('registration_code')->where('registration_code', '!=', '');
        } elseif ($codeStatus === 'pending') {
            $query->where(function ($q) {
                $q->whereNull('registration_code')->orWhere('registration_code', '');
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('registration_code', 'like', "%{$search}%")
                  ->orWhereHas('candidate', function ($sub) use ($search) {
                      $sub->where('name', 'like', "%{$search}%")
                          ->orWhere('mobile', 'like', "%{$search}%");
                  })
                  ->orWhereHas('position', function ($sub) use ($search) {
                      $sub->where('position_name', 'like', "%{$search}%");
                  });
            });
        }

        $collection = $query->orderBy('joining_date', 'desc')->orderBy('id', 'desc')->get();

        return Excel::download(
            new JoinedCandidateRegistrationExport($collection),
            'Offrole_Joined_Candidates_Registration_Report_' . date('d_M_Y') . '.xlsx'
        );
    }
}
