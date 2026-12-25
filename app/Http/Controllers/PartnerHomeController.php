<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Client;
use App\Models\FranchiseAllocation;
use App\Models\Pipeline;
use App\Models\Position;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerHomeController extends Controller
{


    public function index()
    {

        $currentUser = Auth::user();
        $date = Carbon::now();
        $currentMonth = $date->format('F');
        $currentDate = $date->format('Y-m-d');
        $pastDate = $date->subDays(90);
        $pastDate = $pastDate->format('Y-m-d');

        $authUser    = Auth::user();
        $softCat     = $authUser->software_category;
        $currentDate = now()->format('Y-m-d');
        $pastDate    = now()->subDays(90)->format('Y-m-d');

        // ── Team IDs (ek baar compute) ────────────────────────
        $teamIds = null;

        if ($softCat !== 'partner') {
            if ($authUser->role === 'admin') {
                $teamIds = null;
            } elseif (in_array($authUser->role, ['business_head', 'general_manager', 'senior_manager'])) {
                $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
            } elseif ($authUser->role === 'assistant_manager') {
                $manager = getParent($authUser->id, 1);
                $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'talent_acquisition') {
                $manager = getParent($authUser->id, 2);
                $teamIds = array_unique([$manager->parent->id, $manager->id, ...$manager->descendantIds()]);
            } elseif ($authUser->role === 'manager') {
                $teamIds = array_unique([$authUser->parent->id, $authUser->id, ...$authUser->descendantIds()]);
            } else {
                $teamIds = array_unique([$authUser->id, ...$authUser->descendantIds()]);
            }
        }

        // ── Partner: allocated IDs ek query me ────────────────
        if ($softCat === 'partner') {
            $allocations = FranchiseAllocation::where('user_id', $authUser->id)
                ->whereIn('data_type', ['candidate', 'position'])
                ->get(['data_type', 'data_id']);

            $allocatedCandidateIds = $allocations->where('data_type', 'candidate')->pluck('data_id');
            $allocatedPositionIds  = $allocations->where('data_type', 'position')->pluck('data_id');
        }

        // ── Sab counts ek saath DB::select se ─────────────────
        // Positions: IT + non-IT ek query me
        $positionCounts = Position::query()
            ->where('is_active', 1)
            ->where('is_close', 0)
            ->where('is_hold', 0)
            ->when($softCat !== 'partner', fn($q) => $q->where('software_category', $softCat))
            ->when($softCat === 'partner', fn($q) => $q->whereIn('id', $allocatedPositionIds ?? []))
            ->when($teamIds !== null, fn($q) => $q->whereIn('created_by', $teamIds))
            ->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN industry = 'IT-Software / Software Services' THEN 1 ELSE 0 END) as it_count,
            SUM(CASE WHEN industry != 'IT-Software / Software Services' THEN 1 ELSE 0 END) as non_it_count
        ")
            ->first();

        $positions  = $positionCounts->total    ?? 0;
        $itCount    = $positionCounts->it_count    ?? 0;
        $nonItCount = $positionCounts->non_it_count ?? 0;

        // ── Baaki counts parallel-style (sab simple queries) ──
        $candidates = Candidate::query()
            ->when($softCat !== 'partner', fn($q) => $q->where('software_category', $softCat))
            ->when($softCat === 'partner', fn($q) => $q->whereIn('id', $allocatedCandidateIds ?? []))
            ->when($teamIds !== null, fn($q) => $q->whereIn('created_by', $teamIds))
            ->count();

        $closer = Pipeline::where('is_joined', 1)
            ->where('software_category', $softCat)
            ->when($softCat === 'partner', fn($q) => $q->whereIn('candidate_id', $allocatedCandidateIds ?? []))
            ->when($teamIds !== null, fn($q) => $q->whereIn('created_by', $teamIds))
            ->count();

        $clients = Client::where('software_category', $softCat)->count();

        $users = User::where('is_active', 1)
            ->where('software_category', $softCat)
            ->when($softCat === 'partner', fn($q) => $q->where('id', $authUser->id))
            ->when($teamIds !== null, fn($q) => $q->whereIn('id', $teamIds))
            ->select('id', 'name', 'email', 'role')
            ->get();

        $updates = session()->pull('show_updates_popup')
            ? \App\Models\NewUpdate::where('software_category', $softCat)->orderBy('id', 'Desc')->limit(10)->get()
            : collect();

        return view('partner.pages.partner_dashboard', compact('updates', 'pastDate', 'currentDate', 'authUser', 'closer', 'nonItCount', 'itCount', 'candidates', 'positions', 'clients', 'users', 'currentUser'));
    }


    public function getOffered(Request $request)
    {
        $manager_id = $request->id;
        $currentUser = User::findOrFail($manager_id);
        $childUsers = $currentUser->descendantIds();
        $childUsers[] = $currentUser->id;

        $candidates = Pipeline::with(['candidate', 'position', 'pco'])
            ->whereNotNull('offerd_ctc')
            ->whereIn('created_by', $childUsers)
            ->where('software_category', Auth::user()->software_category)
            ->orderBy('id', 'DESC')
            ->get();

        $html = view('partner.pages.cards.offered_candidate_card', compact('candidates'))->render();

        return response()->json([
            'count' => $candidates->count(),
            'html' => $html
        ]);
    }
}
