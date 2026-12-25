<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CvAlertController extends Controller
{
    /**
     * Overdue = franchise ko requirement pe tag kiya gaya (ya usne khud baat shuru ki),
     * deadline (default 48 ghante) nikal gayi, aur us franchise ne us position pe
     * ek bhi CV upload nahi kiya (pipelines.batch_header_file + batch_header_date).
     */
    // GET cv-alerts/overdue
    public function overdue()
    {
        $user  = Auth::user();
        $hours = max(1, (int) config('services.franchise_cv.deadline_hours'));

        $isSenior    = FranchiseRemarkController::isSenior($user);
        $isFranchise = FranchiseRemarkController::isFranchise($user);

        if (!$isSenior && !$isFranchise) {
            return response()->json(['success' => true, 'deadline_hours' => $hours, 'count' => 0, 'items' => []]);
        }

        $query = DB::table('position_franchise_threads as t')
            ->join('positions as pos', 'pos.id', '=', 't.position_id')
            ->leftJoin('users as f', 'f.id', '=', 't.franchise_user_id')
            // Sirf active requirement
            ->where(fn($q) => $q->whereNull('pos.is_close')->orWhere('pos.is_close', 0))
            ->where(fn($q) => $q->whereNull('pos.is_hold')->orWhere('pos.is_hold', 0))
            // Franchise ne khud hold/close bola ho to alert nahi
            ->whereNotIn('t.work_status', ['on_hold', 'closed'])
            ->where('t.created_at', '<=', now()->subHours($hours))
            ->whereNotExists(function ($q) {
                $q->from('pipelines as p')
                    ->whereColumn('p.position_id', 't.position_id')
                    ->whereColumn('p.created_by', 't.franchise_user_id')
                    ->whereNotNull('p.batch_header_file')
                    ->where('p.batch_header_file', '!=', '')
                    ->whereNotNull('p.batch_header_date');
            });

        // Franchise ko sirf apne alerts
        if (!$isSenior) {
            $query->where('t.franchise_user_id', $user->id);
        }

        $items = $query
            ->orderBy('t.created_at')
            ->limit(200)
            ->get([
                't.id as thread_id',
                't.position_id',
                't.work_status',
                't.created_at as assigned_at',
                'pos.position_name',
                'f.name as franchise_name',
            ])
            ->map(function ($r) use ($hours) {
                $assigned = Carbon::parse($r->assigned_at);
                $deadline = $assigned->copy()->addHours($hours);
                $overdue  = (int) $deadline->diffInHours(now());

                return [
                    'key'            => $r->thread_id . '-' . $deadline->timestamp,
                    'position_id'    => $r->position_id,
                    'position_name'  => $r->position_name ?: 'Position',
                    'franchise_name' => $r->franchise_name ?: 'Franchise',
                    'assigned_at'    => $assigned->setTimezone('Asia/Kolkata')->format('d M Y, h:i A'),
                    'deadline'       => $deadline->setTimezone('Asia/Kolkata')->format('d M Y, h:i A'),
                    'overdue_label'  => $overdue >= 24
                        ? floor($overdue / 24) . 'd ' . ($overdue % 24) . 'h overdue'
                        : $overdue . 'h overdue',
                ];
            });

        return response()->json([
            'success'        => true,
            'mode'           => $isSenior ? 'senior' : 'franchise',
            'deadline_hours' => $hours,
            'count'          => $items->count(),
            'items'          => $items->values(),
        ]);
    }
}
