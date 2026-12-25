<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionEmailReportController extends Controller
{
    private const ALLOWED_ROLES = ['admin', 'business_head', 'general_manager', 'senior_manager'];


    public function index(Request $request)
    {
        $authUser = auth()->user();

        abort_unless(in_array($authUser->role, self::ALLOWED_ROLES, true), 403);

        $request->validate([
            'type'        => 'nullable|in:position_created,allocated_position',
            'from_date'   => 'nullable|date_format:Y-m-d',
            'to_date'     => 'nullable|date_format:Y-m-d',
            'status'      => 'nullable|in:queued,sent,failed',
            'position_id' => 'nullable|integer',
            'search'      => 'nullable|string|max:100',
        ]);

        $type         = $request->input('type') ?: 'position_created';
        $isAllocation = $type === 'allocated_position';

        $fromDate = $request->input('from_date') ?: now()->subDays(6)->toDateString();
        $toDate   = $request->input('to_date') ?: now()->toDateString();

        // position_created => position wise, allocated_position => partner wise
        $refCol  = $isAllocation ? 'l.user_id' : 'l.ref_id';
        $nameCol = $isAllocation ? 'u.name' : 'p.position_name';

        $baseQuery = DB::table('email_send_logs as l')
            ->where('l.context', $type)
            ->where('l.created_at', '>=', $fromDate . ' 00:00:00')
            ->where('l.created_at', '<=', $toDate . ' 23:59:59')
            ->when(
                $isAllocation,
                fn($query) => $query->join('users as u', 'u.id', '=', 'l.user_id')
                    ->where('l.tag', 'partner_allocation')
                    ->where('u.software_category', 'partner'),
                fn($query) => $query->join('positions as p', 'p.id', '=', 'l.ref_id')
                    ->where('l.tag', 'partner_position')
                    ->where('p.software_category', $authUser->software_category)
            )
            ->when($request->position_id, fn($query, $id) => $query->where($refCol, $id))
            ->when($request->search, function ($query, $search) use ($nameCol) {
                $query->where(function ($inner) use ($search, $nameCol) {
                    $inner->where('l.to_email', 'like', '%' . $search . '%')
                        ->orWhere('l.from_email', 'like', '%' . $search . '%')
                        ->orWhere($nameCol, 'like', '%' . $search . '%');
                });
            });

        // Popup: ek position / partner ke saare emails (AJAX)
        if ($request->boolean('details') && $request->filled('position_id')) {
            $rows = (clone $baseQuery)
                ->when($request->status, fn($query, $status) => $query->where('l.status', $status))
                ->orderByDesc('l.id')
                ->limit(2000)
                ->get(['l.id', 'l.from_email', 'l.to_email', 'l.subject', 'l.status', 'l.error', 'l.created_at', 'l.updated_at']);

            return response()->json([
                'rows' => $rows->map(fn($r) => [
                    'from'    => $r->from_email,
                    'to'      => $r->to_email,
                    'subject' => $r->subject,
                    'status'  => $r->status,
                    'error'   => $r->error,
                    'queued'  => date('d M Y, h:i A', strtotime($r->created_at)),
                    'updated' => date('d M Y, h:i A', strtotime($r->updated_at)),
                ])->values(),
            ]);
        }

        $stats = (clone $baseQuery)
            ->selectRaw("COUNT(*) AS total")
            ->selectRaw("SUM(l.status = 'sent') AS sent")
            ->selectRaw("SUM(l.status = 'queued') AS queued")
            ->selectRaw("SUM(l.status = 'failed') AS failed")
            ->first();

        $positions = (clone $baseQuery)
            ->when($request->status, fn($query, $status) => $query->where('l.status', $status))
            ->groupBy($refCol, $nameCol)
            ->select([
                DB::raw($refCol . ' AS position_id'),
                DB::raw($nameCol . ' AS position_name'),
                DB::raw('COUNT(*) AS total'),
                DB::raw("SUM(l.status = 'sent') AS sent"),
                DB::raw("SUM(l.status = 'queued') AS queued"),
                DB::raw("SUM(l.status = 'failed') AS failed"),
                DB::raw('MAX(l.created_at) AS last_at'),
            ])
            ->orderByDesc('last_at')
            ->paginate(25)
            ->withQueryString();

        return view('partner.reports.whats_app.position_email_report', compact('positions', 'stats', 'fromDate', 'toDate', 'type'));
    }


    public function index1(Request $request)
    {
        $authUser = auth()->user();

        abort_unless(in_array($authUser->role, self::ALLOWED_ROLES, true), 403);

        $request->validate([
            'from_date'   => 'nullable|date_format:Y-m-d',
            'to_date'     => 'nullable|date_format:Y-m-d',
            'status'      => 'nullable|in:queued,sent,failed',
            'position_id' => 'nullable|integer',
            'search'      => 'nullable|string|max:100',
        ]);

        $fromDate = $request->input('from_date') ?: now()->subDays(6)->toDateString();
        $toDate = $request->input('to_date') ?: now()->toDateString();

        $baseQuery = DB::table('email_send_logs as l')
            ->join('positions as p', 'p.id', '=', 'l.ref_id')
            ->where('l.tag', 'partner_position')
            ->where('l.context', 'position_created')
            ->where('p.software_category', $authUser->software_category)
            ->where('l.created_at', '>=', $fromDate . ' 00:00:00')
            ->where('l.created_at', '<=', $toDate . ' 23:59:59')
            ->when($request->position_id, fn($query, $id) => $query->where('l.ref_id', $id))
            ->when($request->search, function ($query, $search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('l.to_email', 'like', '%' . $search . '%')
                        ->orWhere('l.from_email', 'like', '%' . $search . '%')
                        ->orWhere('p.position_name', 'like', '%' . $search . '%');
                });
            });

                // Popup: all emails of one position (AJAX)
        if ($request->boolean('details') && $request->filled('position_id')) {
            $rows = (clone $baseQuery)
                ->when($request->status, fn($query, $status) => $query->where('l.status', $status))
                ->orderByDesc('l.id')
                ->limit(2000)
                ->get(['l.id', 'l.from_email', 'l.to_email', 'l.status', 'l.error', 'l.created_at', 'l.updated_at']);

            return response()->json([
                'rows' => $rows->map(fn($r) => [
                    'from'    => $r->from_email,
                    'to'      => $r->to_email,
                    'status'  => $r->status,
                    'error'   => $r->error,
                    'queued'  => date('d M Y, h:i A', strtotime($r->created_at)),
                    'updated' => date('d M Y, h:i A', strtotime($r->updated_at)),
                ])->values(),
            ]);
        }

        $stats = (clone $baseQuery)
            ->selectRaw("COUNT(*) AS total")
            ->selectRaw("SUM(l.status = 'sent') AS sent")
            ->selectRaw("SUM(l.status = 'queued') AS queued")
            ->selectRaw("SUM(l.status = 'failed') AS failed")
            ->first();

        $positions = (clone $baseQuery)
            ->when($request->status, fn($query, $status) => $query->where('l.status', $status))
            ->groupBy('l.ref_id', 'p.position_name')
            ->select([
                'l.ref_id as position_id',
                'p.position_name',
                DB::raw('COUNT(*) AS total'),
                DB::raw("SUM(l.status = 'sent') AS sent"),
                DB::raw("SUM(l.status = 'queued') AS queued"),
                DB::raw("SUM(l.status = 'failed') AS failed"),
                DB::raw('MAX(l.created_at) AS last_at'),
            ])
            ->orderByDesc('last_at')
            ->paginate(25)
            ->withQueryString();

        return view('partner.reports.whats_app.position_email_report', compact('positions', 'stats', 'fromDate', 'toDate'));
    }
}
