<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Consolidated "where did our candidates come from" report.
 *
 * Every entry point that writes a candidate leaves a different fingerprint
 * (added_from / added_by_type / source / created_by), so the channel is derived
 * from those columns in CHANNEL_SQL. Response and staging tables (applies, new
 * imports, NSDC) are counted separately.
 */
class CandidateSourceReportService
{
    // Order matters: the first matching rule wins.
    // The Shine night crawler writes these source values; they are one channel
    const SHINE_CRAWLER_SOURCES = "'shine_night_crawler', 'recruiter.shine.com', 'shine_night_crawler.com'";

    const CHANNEL_SQL = "CASE
        WHEN LOWER(TRIM(c.source)) IN (" . self::SHINE_CRAWLER_SOURCES . ") THEN 'shine_night_crawler'
        WHEN c.added_by_type = 'naukri_import' THEN 'naukri_excel'
        WHEN c.added_by_type = 'jobhai_import' THEN 'jobhai_excel'
        WHEN c.added_by_type = 'apna_import' THEN 'apna_excel'
        WHEN c.added_from = 'parser' THEN 'resume_parser'
        WHEN c.added_from = 'email' THEN 'email_sync'
        WHEN c.added_from = 'extension' THEN 'chrome_extension'
        WHEN c.added_from IN ('old', 'old_happiest') THEN 'old_migration'
        WHEN c.added_by_type IS NOT NULL AND c.added_by_type <> '' THEN 'shine'
        WHEN c.created_by IS NULL OR c.created_by = 0 THEN 'website_app'
        ELSE 'manual'
    END";

    const CHANNELS = [
        'naukri_excel'        => 'Naukri Excel Import',
        'jobhai_excel'        => 'Job Hai Excel Import',
        'apna_excel'          => 'Apna Excel Import',
        'resume_parser'       => 'Bulk Resume Upload (Candidates Master)',
        'shine_night_crawler' => 'Shine Night Crawler (Auto)',
        'manual'              => 'Manual Add (ATS)',
        'website_app'         => 'Website / App (Self Apply)',
        'email_sync'          => 'Email Attachment Sync',
        'chrome_extension'    => 'Chrome Extension',
        'shine'               => 'Shine Data',
        'old_migration'       => 'Old Data Migration',
    ];

    public $start;
    public $end;
    public $category;
    public $channel;
    public $userIds; // null = no user filter

    protected $usersById;

    public function __construct(Request $request)
    {
        $this->start = $request->filled('start_date') ? Carbon::parse($request->start_date)->startOfDay() : now()->startOfMonth();
        $this->end = $request->filled('end_date') ? Carbon::parse($request->end_date)->endOfDay() : now()->endOfDay();
        $this->category = $request->input('software_category') ?: null;
        $this->channel = array_key_exists($request->input('channel'), self::CHANNELS) ? $request->input('channel') : null;

        $this->usersById = User::select('id', 'name', 'role', 'parent_id', 'software_category', 'is_active')->get()->keyBy('id');

        if ($request->filled('user_id')) {
            $this->userIds = [(int) $request->user_id];
        } elseif ($request->filled('parent_id')) {
            $this->userIds = array_merge([(int) $request->parent_id], $this->descendantsOf((int) $request->parent_id));
        }
    }

    /**
     * Walks parent_id across every category (User::descendantIds() limits to the viewer's category).
     */
    public function descendantsOf(int $id): array
    {
        $childrenMap = $this->usersById->groupBy('parent_id');
        $ids = [];
        $queue = [$id];
        while ($queue) {
            $current = array_shift($queue);
            foreach ($childrenMap->get($current, collect()) as $child) {
                if (!in_array($child->id, $ids) && $child->id != $id) {
                    $ids[] = $child->id;
                    $queue[] = $child->id;
                }
            }
        }
        return $ids;
    }

    public function users()
    {
        return $this->usersById;
    }

    protected function candidatesQuery()
    {
        $q = DB::table('candidates as c')->whereBetween('c.created_at', [$this->start, $this->end]);
        if ($this->category) {
            $q->where('c.software_category', $this->category);
        }
        if ($this->userIds !== null) {
            $q->whereIn('c.created_by', $this->userIds);
        }
        if ($this->channel) {
            $q->whereRaw(self::CHANNEL_SQL . ' = ?', [$this->channel]);
        }
        return $q;
    }

    public function channelTotals(): array
    {
        $rows = $this->candidatesQuery()
            ->selectRaw(self::CHANNEL_SQL . ' as channel, COUNT(*) as total')
            ->groupBy('channel')
            ->pluck('total', 'channel')
            ->toArray();

        $result = [];
        foreach (self::CHANNELS as $key => $label) {
            $result[$key] = (int) ($rows[$key] ?? 0);
        }
        return $result;
    }

    /** Raw `source` values inside each channel, e.g. naukri.com vs linkedin.com for the extension. */
    public function channelSourceBreakdown(): array
    {
        $rows = $this->candidatesQuery()
            ->selectRaw(self::CHANNEL_SQL . " as channel, COALESCE(NULLIF(TRIM(c.source), ''), '(blank)') as src, COUNT(*) as total")
            ->groupBy('channel', 'src')
            ->orderByDesc('total')
            ->get();

        $sourceNames = Schema::hasTable('sources') ? DB::table('sources')->pluck('source', 'id')->toArray() : [];

        $result = [];
        foreach ($rows as $row) {
            // Some forms post the sources.id instead of its name
            $label = (is_numeric($row->src) && isset($sourceNames[$row->src])) ? $sourceNames[$row->src] : $row->src;
            $result[$row->channel][$label] = ($result[$row->channel][$label] ?? 0) + (int) $row->total;
        }
        return $result;
    }

    public function categoryChannelMatrix(): array
    {
        $rows = $this->candidatesQuery()
            ->selectRaw(self::CHANNEL_SQL . " as channel, COALESCE(NULLIF(c.software_category, ''), '(blank)') as cat, COUNT(*) as total")
            ->groupBy('channel', 'cat')
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $result[$row->cat][$row->channel] = (int) $row->total;
        }
        ksort($result);
        return $result;
    }

    public function dateChannelMatrix(): array
    {
        $rows = $this->candidatesQuery()
            ->selectRaw(self::CHANNEL_SQL . ' as channel, DATE(c.created_at) as day, COUNT(*) as total')
            ->groupBy('channel', 'day')
            ->get();

        $result = [];
        foreach ($rows as $row) {
            $result[$row->day][$row->channel] = (int) $row->total;
        }
        krsort($result);
        return $result;
    }

    /**
     * One row per user: candidates per channel + new imports + NSDC.
     */
    public function userMatrix(): array
    {
        $result = [];
        $touch = function ($userId) use (&$result) {
            if (!isset($result[$userId])) {
                $user = $this->usersById->get($userId);
                $parent = $user ? $this->usersById->get($user->parent_id) : null;
                $result[$userId] = [
                    'name'     => $user->name ?? ('User #' . $userId),
                    'role'     => $user->role ?? '-',
                    'category' => $user->software_category ?? '-',
                    'parent'   => $parent->name ?? '-',
                    'active'   => $user ? (int) $user->is_active : 0,
                    'channels' => [],
                    'new_import' => 0,
                    'nsdc' => 0,
                    'first_at' => null,
                    'last_at' => null,
                ];
            }
        };
        $span = function ($userId, $first, $last) use (&$result) {
            if ($first && (!$result[$userId]['first_at'] || $first < $result[$userId]['first_at'])) {
                $result[$userId]['first_at'] = $first;
            }
            if ($last && (!$result[$userId]['last_at'] || $last > $result[$userId]['last_at'])) {
                $result[$userId]['last_at'] = $last;
            }
        };

        $rows = $this->candidatesQuery()
            ->whereNotNull('c.created_by')->where('c.created_by', '<>', 0)
            ->selectRaw(self::CHANNEL_SQL . ' as channel, c.created_by as uid, COUNT(*) as total, MIN(c.created_at) as first_at, MAX(c.created_at) as last_at')
            ->groupBy('channel', 'uid')
            ->get();
        foreach ($rows as $row) {
            $touch($row->uid);
            $result[$row->uid]['channels'][$row->channel] = (int) $row->total;
            $span($row->uid, $row->first_at, $row->last_at);
        }

        // The channel filter is about the candidates table only
        if (!$this->channel) {
            foreach (['new_import' => 'new_import_candidates', 'nsdc' => 'nsdc_candidate_data'] as $key => $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }
                foreach ($this->createdByTableQuery($table)->whereNotNull('created_by')
                    ->selectRaw('created_by as uid, COUNT(*) as total, MIN(created_at) as first_at, MAX(created_at) as last_at')
                    ->groupBy('uid')->get() as $row) {
                    $touch($row->uid);
                    $result[$row->uid][$key] = (int) $row->total;
                    $span($row->uid, $row->first_at, $row->last_at);
                }
            }
        }

        foreach ($result as &$row) {
            $row['candidates_total'] = array_sum($row['channels']);
            $row['grand_total'] = $row['candidates_total'] + $row['new_import'] + $row['nsdc'];
        }
        unset($row);

        uasort($result, function ($a, $b) {
            return $b['grand_total'] <=> $a['grand_total'];
        });
        return $result;
    }

    protected function createdByTableQuery(string $table)
    {
        $q = DB::table($table)->whereBetween('created_at', [$this->start, $this->end]);
        if ($this->userIds !== null) {
            $q->whereIn('created_by', $this->userIds);
        }
        if ($this->category) {
            $q->whereIn('created_by', $this->usersById->where('software_category', $this->category)->keys());
        }
        return $q;
    }

    /** Job applies from website / app / portals, recorded in the response tables. */
    public function responseStats(): array
    {
        $applyQuery = function ($table, $alias, $hasCategory) {
            $q = DB::table("$table as $alias")->whereBetween("$alias.created_at", [$this->start, $this->end]);
            if ($this->category && $hasCategory) {
                $q->where("$alias.software_category", $this->category);
            }
            if ($this->userIds !== null) {
                // Credit an apply to whoever owns the job
                $q->join('positions as p', 'p.id', '=', "$alias.job_id")->whereIn('p.created_by', $this->userIds);
            }
            return $q;
        };

        $result = ['by_portal' => [], 'by_day' => [], 'total' => 0, 'unique_candidates' => 0, 'new_candidates' => 0];

        foreach ($applyQuery('candidate_response_master', 'r', true)
            ->selectRaw("COALESCE(NULLIF(TRIM(r.publish_to), ''), '(blank)') as portal, COUNT(*) as total, COUNT(DISTINCT r.candidate_id) as uniq")
            ->groupBy('portal')->orderByDesc('total')->get() as $row) {
            $result['by_portal'][] = ['table' => 'Candidate Response (Website/App)', 'portal' => $row->portal, 'total' => (int) $row->total, 'unique' => (int) $row->uniq];
        }

        // No job_id or category on this table, so it can only be shown unfiltered
        if (Schema::hasTable('linkedin_jobs_response') && !$this->category && $this->userIds === null) {
            foreach ($applyQuery('linkedin_jobs_response', 'l', false)
                ->selectRaw("COALESCE(NULLIF(TRIM(l.publish_to), ''), 'LinkedIn') as portal, COUNT(*) as total, COUNT(DISTINCT l.candidate_id) as uniq")
                ->groupBy('portal')->orderByDesc('total')->get() as $row) {
                $result['by_portal'][] = ['table' => 'LinkedIn Job Apply', 'portal' => $row->portal, 'total' => (int) $row->total, 'unique' => (int) $row->uniq];
            }
        }

        if (Schema::hasTable('response_candidates')) {
            foreach ($applyQuery('response_candidates', 'rc', true)
                ->selectRaw("COALESCE(NULLIF(TRIM(rc.publish_to), ''), '(blank)') as portal, COUNT(*) as total, COUNT(DISTINCT rc.user_email) as uniq")
                ->groupBy('portal')->orderByDesc('total')->get() as $row) {
                $result['by_portal'][] = ['table' => 'Portal Response (Shine/TimesJobs)', 'portal' => $row->portal, 'total' => (int) $row->total, 'unique' => (int) $row->uniq];
            }
        }

        $result['total'] = array_sum(array_column($result['by_portal'], 'total'));

        $main = $applyQuery('candidate_response_master', 'r', true)
            ->leftJoin('candidates as c', 'c.id', '=', 'r.candidate_id')
            ->selectRaw('COUNT(DISTINCT r.candidate_id) as uniq,
                COUNT(DISTINCT CASE WHEN c.created_at BETWEEN DATE_SUB(r.created_at, INTERVAL 10 MINUTE) AND DATE_ADD(r.created_at, INTERVAL 10 MINUTE) THEN r.candidate_id END) as new_cands')
            ->first();
        $result['unique_candidates'] = (int) ($main->uniq ?? 0);
        $result['new_candidates'] = (int) ($main->new_cands ?? 0);

        foreach ($applyQuery('candidate_response_master', 'r', true)
            ->selectRaw('DATE(r.created_at) as day, COUNT(*) as total')
            ->groupBy('day')->orderByDesc('day')->get() as $row) {
            $result['by_day'][$row->day] = (int) $row->total;
        }

        return $result;
    }

    public function tableTotal(string $table): ?int
    {
        if (!Schema::hasTable($table)) {
            return null;
        }
        return $this->createdByTableQuery($table)->count();
    }

    /** Lifetime size of every candidate store, ignoring filters. */
    public function lifetimeTotals(): array
    {
        $tables = [
            'candidates'                => 'Candidates (Master Table)',
            'candidate_response_master' => 'Candidate Responses (Applied)',
            'linkedin_jobs_response'    => 'LinkedIn Job Applies',
            'response_candidates'       => 'Portal Responses (Shine/TimesJobs)',
            'new_import_candidates'     => 'New Import Candidates',
            'nsdc_candidate_data'       => 'NSDC Candidate Data',
        ];
        $result = [];
        foreach ($tables as $table => $label) {
            if (Schema::hasTable($table)) {
                $result[$label] = DB::table($table)->count();
            }
        }
        return $result;
    }
}
