<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PositionStatusReportController extends Controller
{
    private function allowedUserIds()
    {
        $auth = Auth::user();
        $ids = $auth->descendantIds();
        array_unshift($ids, (int) $auth->id);
        return array_map('intval', $ids);
    }


    public function index()
    {  
        $auth = Auth::user();
        $teamMembers = User::whereIn('id', $auth->descendantIds())->select('id', 'name')->orderBy('name')->get();
        return view('partner.reports.n_report.position_status_report', compact('auth', 'teamMembers'));
    }


    public function data(Request $request)
    {
        $request->validate([
            'parent_id'       => 'required|integer|exists:users,id',
            'child_id'        => 'nullable|integer',
            'start_date'      => 'nullable|date',
            'end_date'        => 'nullable|date|after_or_equal:start_date',
            'position_status' => 'nullable|in:all,active,inactive,hold,close',
            'search'          => 'nullable|string|max:100',
        ]);

        abort_unless(in_array((int) $request->parent_id, $this->allowedUserIds()), 403);
        $parent = User::findOrFail($request->parent_id);
        $allChilds = $parent->descendantIds();
        array_unshift($allChilds, (int) $request->parent_id);
        $allChilds = array_map('intval', $allChilds);

        if ($request->child_id == 0 || empty($request->child_id)) {
            $users = $allChilds;
        } else {
            abort_unless(in_array((int) $request->child_id, $allChilds), 403);
            $users = [(int) $request->child_id];
        }

        $base = Position::query()->whereIn('created_by', $users);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $base->whereBetween('created_at', [$request->start_date . ' 00:00:00',$request->end_date . ' 23:59:59']);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $base->where(function ($q) use ($s) {
                $q->where('position_name', 'like', '%' . $s . '%')->orWhere('id', $s);
            });
        }

        $stats = (clone $base)->selectRaw('
            COUNT(*) AS total,
            SUM(CASE WHEN COALESCE(is_close,0) = 0 AND COALESCE(is_hold,0) = 0 AND is_active = 1 THEN 1 ELSE 0 END) AS active,
            SUM(CASE WHEN COALESCE(is_close,0) = 0 AND COALESCE(is_hold,0) = 0 AND COALESCE(is_active,0) = 0 THEN 1 ELSE 0 END) AS inactive,
            SUM(CASE WHEN COALESCE(is_close,0) = 0 AND is_hold = 1 THEN 1 ELSE 0 END) AS hold,
            SUM(CASE WHEN is_close = 1 THEN 1 ELSE 0 END) AS closed,
            COALESCE(SUM(openings), 0) AS openings
        ')->first();

        switch ($request->position_status) {
            case 'active':
                $base->whereRaw('COALESCE(is_close,0) = 0 AND COALESCE(is_hold,0) = 0 AND is_active = 1');
                break;
            case 'inactive':
                $base->whereRaw('COALESCE(is_close,0) = 0 AND COALESCE(is_hold,0) = 0 AND COALESCE(is_active,0) = 0');
                break;
            case 'hold':
                $base->whereRaw('COALESCE(is_close,0) = 0 AND is_hold = 1');
                break;
            case 'close':
                $base->where('is_close', 1);
                break;
        }

        $positions = $base->orderByDesc('id')->paginate(25)->appends($request->except('page'));
        $currentStatus = $request->position_status ?: 'all';
        return view('partner.reports.n_report.position_status_report_data', compact('positions', 'stats', 'currentStatus'));
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'position_ids'   => 'required|array|min:1',
            'position_ids.*' => 'integer',
            'status'         => 'required|in:active,inactive,hold,close',
        ]);

        $map = [
            'active'   => ['is_active' => 1, 'is_hold' => 0, 'is_close' => 0],
            'inactive' => ['is_active' => 0, 'is_hold' => 0, 'is_close' => 0],
            'hold'     => ['is_hold' => 1, 'is_close' => 0],
            'close'    => ['is_close' => 1, 'is_hold' => 0],
        ];

        $data = $map[$request->status];
        $data['updated_at'] = now();

        $updated = Position::whereIn('id', $request->position_ids)
            ->whereIn('created_by', $this->allowedUserIds())
            ->update($data);

        if ($updated === 0) {
            return response()->json([
                'status'  => false,
                'message' => 'No position was updated. You can update only your own or your team\'s positions.',
            ], 403);
        }

        return response()->json([
            'status'  => true,
            'updated' => $updated,
            'message' => $updated . ' position(s) updated successfully.',
        ]);
    }
}
