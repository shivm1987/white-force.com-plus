<?php

namespace App\Http\Controllers;

use App\Models\PartnerRecharge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class PartnerRechargeController extends Controller
{

    function getRemainingCredits(int $userId): int
    {
        $totalCredits = DB::table('partner_recharges')
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->sum('credits');

        $totalAllocated = DB::table('franchise_allocations')
            ->where('user_id', $userId)
            ->count();

        return max(0, $totalCredits - $totalAllocated);
    }

    public function rechargePage(request $request)
    {
        $partners   = User::where('software_category', 'partner')->where('is_active', 1)->get();
        $franchisee = User::where('software_category', 'franchise-onrole')->where('is_active', 1)->get();
        $partnerRecharges = PartnerRecharge::where('user_id', $request->id)->orderBy('id', 'desc')->where('is_approved', 0)->paginate(10);
        return view('partner.recharge.recharge', compact('partners', 'franchisee', 'partnerRecharges'));
    }



    public function store(Request $request)
    {

        $request->validate([
            'partner_id'        => 'required|exists:users,id',
            'amount'            => 'required|numeric|min:1',
            'credits'           => 'required|integer|min:1',
            'valid_days'        => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $partner = DB::table('users')->where('id', $request->partner_id)->first();
            // if ($partner->wallet_balance < $request->amount) {
            //     abort(422, 'Low Wallet balance please recharge now.');
            // }
            DB::table('users')->where('id', $request->partner_id)
                ->update([
                    'wallet_balance' => $request->amount
                ]);

            DB::table('partner_recharges')->where('user_id', $request->partner_id)->where('is_approved', 0)
                ->update([
                    'valid_days'        => $request->valid_days,
                    'starts_at'         => now(),
                    'expires_at'        => now()->addDays($request->valid_days),
                    'status'            => 'active',
                    'recharged_by'      => Auth::user()->id,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                    'is_approved'        => 1,
                ]);
        });

        return redirect()->back()->with('success', 'Partner recharge successfull.');
    }


    public function index()
    {
        $positions = DB::table('positions')
            ->where('software_category', auth()->user()->software_category)
            ->whereIn('id', function ($q) {
                $q->select('data_id')->from('franchise_allocations')->where('user_id', auth()->id())
                    ->where('data_type', 'position');
            })
            ->get();

        return view('partner.positions.index', compact('positions'));
    }

    public function partnerRechargeInfo($partnerId)
    {
        $active = PartnerRecharge::where('user_id', $partnerId)->where('status', 'active')->latest()->first();
        $last = PartnerRecharge::where('user_id', $partnerId)->latest()->first();

        return response()->json([
            'last_amount'        => $last->amount ?? null,
            'last_credits'       => $last->credits ?? null,
            'last_validity_days' => $last ? \Carbon\Carbon::parse($last->created_at)->diffInDays($last->expires_at) : 30,
            'active_valid_until' => $active->expires_at ? \Carbon\Carbon::parse($active->expires_at)->format('d M Y') : null,
        ]);
    }

    protected function buildQuery(Request $request)
    {
        $query = DB::table('partner_recharges as pr')
            ->join('users as partner', 'partner.id', '=', 'pr.user_id')
            ->leftJoin('users as staff', 'staff.id', '=', 'pr.recharged_by')
            ->select(
                'pr.*',
                'partner.name as partner_name',
                'partner.email as partner_email',
                'staff.name as staff_name'
            );

        if ($request->filled('partner_id')) {
            $query->where('pr.user_id', $request->partner_id);
        }

        if ($request->filled('status')) {
            $query->where('pr.status', $request->status);
        }

        if ($request->filled('is_approved')) {
            $query->where('pr.is_approved', $request->is_approved);
        }

        if ($request->filled('recharged_by')) {
            $query->where('pr.recharged_by', $request->recharged_by);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('pr.created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('pr.created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('partner.name', 'like', "%{$search}%")
                    ->orWhere('partner.email', 'like', "%{$search}%");
            });
        }

        return $query;
    }

    public function reportIndex(Request $request)
    {
        $query = $this->buildQuery($request);
        $totalRecords = (clone $query)->count();

        $summary = [
            'total_recharges' => $totalRecords,
            'total_amount'    => (clone $this->buildQuery($request))->sum('pr.amount'),
            'active_count'    => (clone $this->buildQuery($request))->where('pr.status', 'active')->count(),
            'expired_count'   => (clone $this->buildQuery($request))->where('pr.status', 'expired')->count(),
        ];

        $perPage = 25;
        $page    = (int) $request->get('page', 1);

        $results = $query->orderBy('pr.created_at', 'desc')->forPage($page, $perPage)->get();

        $recharges = new LengthAwarePaginator(
            $results,
            $totalRecords,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $partners = DB::table('users')->where('software_category', 'partner')->orderBy('name')->get(['id', 'name']);
        $staffs   = DB::table('users')->whereIn('id', function ($q) {
            $q->select('recharged_by')->from('partner_recharges')->whereNotNull('recharged_by')->distinct();
        })->orderBy('name')->get(['id', 'name']);

        return view('partner.recharge.report', compact('recharges', 'summary', 'partners', 'staffs'));
    }

    public function export(Request $request)
    {
        $rows = $this->buildQuery($request)->orderBy('pr.created_at', 'desc')->get();

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Partner', 'Email', 'Recharged By', 'Amount', 'Credits', 'Valid Days', 'Starts At', 'Expires At', 'Status', 'Approved', 'Created At']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->id,
                    $row->partner_name,
                    $row->partner_email,
                    $row->staff_name,
                    $row->amount,
                    $row->credits,
                    $row->valid_days,
                    $row->starts_at,
                    $row->expires_at,
                    $row->status,
                    $row->is_approved ? 'Approved' : 'Pending',
                    $row->created_at,
                ]);
            }

            fclose($handle);
        }, 'partner-recharge-report.csv');
    }

    public function getPartnerRecharge($partnerId)
    {
        $recharge = DB::table('partner_recharges')
            ->where('user_id', $partnerId)
            ->latest('id') // latest recharge
            ->first();

        if (!$recharge) {
            return response()->json([
                'status' => false
            ]);
        }

        return response()->json([
            'status' => true,
            'data' => $recharge
        ]);
    }
}
