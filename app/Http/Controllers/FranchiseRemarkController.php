<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FranchiseRemarkController extends Controller
{
    // Senior team = ye roles + ye user IDs (380 = franchise-onrole admin)
    public const SENIOR_ROLES = ['admin', 'business_head', 'general_manager', 'senior_manager'];
    public const SENIOR_IDS   = [1031, 346, 374, 380];

    public const STATUSES = [
        'not_started' => 'Not Started',
        'working'     => 'Working',
        'cv_shared'   => 'CV Shared',
        'on_hold'     => 'On Hold',
        'closed'      => 'Closed',
    ];

    /* ================= Access helpers ================= */

    public static function isSenior($user): bool
    {
        return $user
            && (in_array($user->role, self::SENIOR_ROLES, true) || in_array((int) $user->id, self::SENIOR_IDS, true));
    }

    public static function isFranchise($user): bool
    {
        return $user && $user->software_category === 'franchise-onrole' && !self::isSenior($user);
    }

    /** Tag karne layak franchise users (senior wale bahar) */
    private static function franchiseUsers()
    {
        return DB::table('users')
            ->where('software_category', 'franchise-onrole')
            ->where('is_active', 1)
            ->whereNotIn('id', self::SENIOR_IDS)
            ->where(function ($q) {
                $q->whereNull('role')->orWhereNotIn('role', self::SENIOR_ROLES);
            });
    }

    /** Job card chip ke liye unread count (current user ke hisaab se) */
    public static function unreadCount(int $positionId): int
    {
        $user = Auth::user();

        $q = DB::table('position_franchise_messages as m')
            ->join('position_franchise_threads as t', 't.id', '=', 'm.thread_id')
            ->where('t.position_id', $positionId)
            ->whereNull('m.read_at');

        if (self::isSenior($user)) {
            return $q->where('m.sender_type', 'franchise')->count();
        }
        if (self::isFranchise($user)) {
            return $q->where('t.franchise_user_id', $user->id)->where('m.sender_type', 'senior')->count();
        }

        return 0;
    }

    /** Thread + permission: senior = sab, franchise = sirf apni */
    private function authorizedThread($threadId)
    {
        $user   = Auth::user();
        $thread = DB::table('position_franchise_threads')->where('id', $threadId)->first();

        if (!$thread) {
            return null;
        }
        if (self::isSenior($user)) {
            return $thread;
        }
        if (self::isFranchise($user) && (int) $thread->franchise_user_id === (int) $user->id) {
            return $thread;
        }

        return null;
    }

    /** Thread na ho to banao (unique index se race-safe), ID lautao */
    private function threadId(int $positionId, int $franchiseId): int
    {
        $now = now();

        DB::table('position_franchise_threads')->insertOrIgnore([
            'position_id'       => $positionId,
            'franchise_user_id' => $franchiseId,
            'work_status'       => 'not_started',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        return (int) DB::table('position_franchise_threads')
            ->where('position_id', $positionId)
            ->where('franchise_user_id', $franchiseId)
            ->value('id');
    }

    private function addMessage(int $threadId, string $senderType, string $text): void
    {
        $now = now();

        DB::table('position_franchise_messages')->insert([
            'thread_id'   => $threadId,
            'sender_id'   => Auth::id(),
            'sender_type' => $senderType,
            'message'     => $text,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        DB::table('position_franchise_threads')->where('id', $threadId)->update([
            'last_message_at' => $now,
            'updated_at'      => $now,
        ]);
    }

    private function fmt($date): string
    {
        return $date ? Carbon::parse($date)->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : '';
    }

    /** Messages + mark-as-read (sirf dusri side ke messages read hote hain) */
    private function threadPayload($thread): array
    {
        $user       = Auth::user();
        $viewerType = self::isSenior($user) ? 'senior' : 'franchise';

        DB::table('position_franchise_messages')
            ->where('thread_id', $thread->id)
            ->where('sender_type', '!=', $viewerType)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = DB::table('position_franchise_messages as m')
            ->leftJoin('users as u', 'u.id', '=', 'm.sender_id')
            ->where('m.thread_id', $thread->id)
            ->orderBy('m.id')
            ->get(['m.message', 'm.sender_type', 'm.sender_id', 'm.created_at', 'u.name'])
            ->map(fn($m) => [
                'text' => $m->message,
                'by'   => ($m->name ?: 'User') . ($m->sender_type === 'senior' ? ' (Senior Team)' : ''),
                'mine' => (int) $m->sender_id === (int) $user->id,
                'side' => $m->sender_type,
                'at'   => $this->fmt($m->created_at),
            ])
            ->all();

        return [
            'id'                => $thread->id,
            'franchise_user_id' => $thread->franchise_user_id,
            'franchise_name'    => DB::table('users')->where('id', $thread->franchise_user_id)->value('name'),
            'work_status'       => $thread->work_status,
            'messages'          => $messages,
        ];
    }

    /* ================= Endpoints ================= */

    // GET franchise-remarks/{position}
    public function index($positionId)
    {
        $user     = Auth::user();
        $position = DB::table('positions')->where('id', $positionId)->first(['id', 'position_name']);

        if (!$position) {
            return response()->json(['success' => false, 'message' => 'Position not found.'], 404);
        }

        if (self::isSenior($user)) {
            $threads = DB::table('position_franchise_threads as t')
                ->leftJoin('users as f', 'f.id', '=', 't.franchise_user_id')
                ->where('t.position_id', $position->id)
                ->select('t.id', 't.franchise_user_id', 't.work_status', 't.last_message_at', 'f.name')
                ->selectSub(function ($q) {
                    $q->from('position_franchise_messages as m')
                        ->selectRaw('COUNT(*)')
                        ->whereColumn('m.thread_id', 't.id')
                        ->where('m.sender_type', 'franchise')
                        ->whereNull('m.read_at');
                }, 'unread')
                ->orderByDesc('t.last_message_at')
                ->get()
                ->map(fn($t) => [
                    'id'                => $t->id,
                    'franchise_user_id' => $t->franchise_user_id,
                    'name'              => $t->name ?: 'Unknown',
                    'work_status'       => $t->work_status,
                    'unread'            => (int) $t->unread,
                    'last_at'           => $this->fmt($t->last_message_at),
                ]);

            return response()->json([
                'success'    => true,
                'mode'       => 'senior',
                'position'   => $position,
                'threads'    => $threads,
                'franchises' => self::franchiseUsers()->orderBy('name')->get(['id', 'name']),
                'statuses'   => self::STATUSES,
            ]);
        }

        if (self::isFranchise($user)) {
            $thread = DB::table('position_franchise_threads')
                ->where('position_id', $position->id)
                ->where('franchise_user_id', $user->id)
                ->first();

            return response()->json([
                'success'  => true,
                'mode'     => 'franchise',
                'position' => $position,
                'thread'   => $thread ? $this->threadPayload($thread) : null,
                'statuses' => self::STATUSES,
            ]);
        }

        return response()->json(['success' => false, 'message' => 'You are not allowed to view these remarks.'], 403);
    }

    // GET franchise-remarks/thread/{thread}
    public function thread($threadId)
    {
        $thread = $this->authorizedThread($threadId);

        if (!$thread) {
            return response()->json(['success' => false, 'message' => 'You are not allowed to view this conversation.'], 403);
        }

        return response()->json(['success' => true, 'thread' => $this->threadPayload($thread)]);
    }

    // POST franchise-remarks/{position}/send
    public function send(Request $request, $positionId)
    {
        $request->validate([
            'message'         => 'required|string|max:2000',
            'franchise_ids'   => 'nullable|array',
            'franchise_ids.*' => 'integer',
        ]);

        $user     = Auth::user();
        $text     = trim($request->message);
        $position = DB::table('positions')->where('id', $positionId)->first(['id']);

        if (!$position) {
            return response()->json(['success' => false, 'message' => 'Position not found.'], 404);
        }

        // Senior: chuni hui har franchise ki ALAG thread me ALAG copy
        if (self::isSenior($user)) {
            $ids = array_values(array_unique(array_map('intval', (array) $request->franchise_ids)));

            $validIds = $ids
                ? self::franchiseUsers()->whereIn('id', $ids)->pluck('id')->map(fn($i) => (int) $i)->all()
                : [];

            if (!$validIds) {
                return response()->json(['success' => false, 'message' => 'Please select at least one franchise.'], 422);
            }

            $threadIds = [];
            DB::transaction(function () use ($validIds, $position, $text, &$threadIds) {
                foreach ($validIds as $franchiseId) {
                    $threadId = $this->threadId($position->id, $franchiseId);
                    $this->addMessage($threadId, 'senior', $text);
                    $threadIds[] = $threadId;
                }
            });

            return response()->json([
                'success'    => true,
                'message'    => 'Remark sent to ' . count($validIds) . ' franchise(s).',
                'thread_ids' => $threadIds,
            ]);
        }

        // Franchise: sirf apni thread (bina tag hue bhi shuru kar sakti hai)
        if (self::isFranchise($user)) {
            $threadId = $this->threadId($position->id, (int) $user->id);
            $this->addMessage($threadId, 'franchise', $text);

            $thread = DB::table('position_franchise_threads')->where('id', $threadId)->first();

            return response()->json([
                'success' => true,
                'message' => 'Message sent to the senior team.',
                'thread'  => $this->threadPayload($thread),
            ]);
        }

        return response()->json(['success' => false, 'message' => 'You are not allowed to send remarks.'], 403);
    }

    // POST franchise-remarks/thread/{thread}/status
    public function status(Request $request, $threadId)
    {
        $request->validate([
            'work_status' => 'required|in:' . implode(',', array_keys(self::STATUSES)),
        ]);

        $thread = $this->authorizedThread($threadId);

        if (!$thread) {
            return response()->json(['success' => false, 'message' => 'You are not allowed to update this status.'], 403);
        }

        DB::table('position_franchise_threads')->where('id', $thread->id)->update([
            'work_status' => $request->work_status,
            'updated_at'  => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Working status updated.']);
    }
}
