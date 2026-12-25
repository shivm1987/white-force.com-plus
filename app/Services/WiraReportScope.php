<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Which WIRA calls the logged-in user may see: only calls of their own software category,
 * and (for non-admins) only their own calls or their team's.
 */
class WiraReportScope
{
    const TEAM_ROLES = ['general_manager', 'senior_manager', 'manager', 'assistant_manager', 'team_leader', 'tl', 'branch_head', 'recruiter_lead'];

    public static function category(): string
    {
        return strtolower(trim((string) (Auth::user()->software_category ?? ''))) ?: 'onrole';
    }

    /**
     * The logged-in user plus everyone below them in the same software category.
     */
    public static function teamUserIds(): array
    {
        $currentUser = User::find(Auth::id());
        $ids = $currentUser
            ? User::whereIn('id', $currentUser->descendantIds())->where('software_category', self::category())->pluck('id')->toArray()
            : [];
        $ids[] = Auth::id();

        return $ids;
    }

    public static function isAdmin(): bool
    {
        return in_array(Auth::user()->role ?? '', ['admin', 'superadmin']);
    }

    /**
     * Restrict a wira_call_histories query to what the logged-in user may see.
     */
    public static function apply($query, ?array $teamUserIds = null): void
    {
        $query->where('software_category', self::category());

        if (self::isAdmin()) {
            return;
        }

        $teamUserIds = $teamUserIds ?? self::teamUserIds();
        if (count($teamUserIds) > 1 || in_array(Auth::user()->role, self::TEAM_ROLES)) {
            $query->whereIn('user_id', $teamUserIds);
        } else {
            $query->where('user_id', Auth::id());
        }
    }
}
