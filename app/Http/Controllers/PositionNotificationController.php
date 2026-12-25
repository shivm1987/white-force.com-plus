<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class PositionNotificationController extends Controller
{
    public function unseen()
    {
        $query = DB::table('position_notifications as pn')
            ->join('positions as p', 'p.id', '=', 'pn.position_id')
            ->where('pn.user_id', auth()->id())
            ->whereNull('pn.seen_at');

        $total = (clone $query)->count();

        $positions = $query->orderByDesc('pn.id')
            ->limit(5)
            ->get(['p.position_name as title', 'p.industry', 'p.skill_set']);

        return response()->json([
            'total'     => $total,
            'positions' => $positions,
        ]);
    }

    public function markSeen()
    {
        DB::table('position_notifications')
            ->where('user_id', auth()->id())
            ->whereNull('seen_at')
            ->update(['seen_at' => now(), 'updated_at' => now()]);

        return response()->json(['success' => true]);
    }
}
