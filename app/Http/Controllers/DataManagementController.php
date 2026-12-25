<?php

namespace App\Http\Controllers;

use App\Models\BulkSendReport;
use App\Models\Pipeline;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataManagementController extends Controller
{

    public function index(Request $request)
    {
        $sources = ['happiest_resume', 'six_month_rejected_candidates'];

        $selectedSource = $request->input('source');
        $activeSources  = in_array($selectedSource, $sources, true)
            ? [$selectedSource]
            : $sources;

        $baseQuery = BulkSendReport::query()
            ->where('channel', 'email')
            ->whereIn('source', $activeSources);

        // View ke dropdown ke liye (array)
        $source = $sources;

        // Stats
        $statusCounts = (clone $baseQuery)
            ->select('status', DB::raw('COUNT(*) as c'))
            ->groupBy('status')
            ->pluck('c', 'status');

        $stats = [
            'total'      => (int) $statusCounts->sum(),
            'sent'       => (int) ($statusCounts['sent'] ?? 0),
            'failed'     => (int) ($statusCounts['failed'] ?? 0),
            'queued'     => (int) ($statusCounts['queued'] ?? 0),
            'processing' => (int) ($statusCounts['processing'] ?? 0),
        ];
        $stats['recipients']   = (clone $baseQuery)->distinct()->count('recipient');
        // $stats['success_rate'] = $stats['total'] ? ($stats['sent'] / $stats['total']) * 100 : 0;

        $stats['success_rate'] = $stats['total'] ? ($stats['sent'] / $stats['total']) * 100 : 0;

        // Kitne logo ne profile me changes kiye (unique recipients, edited % > 0)
        // Sent emails me se unique recipients (is case me candidates)
        $stats['sent_recipients'] = (clone $baseQuery)
            ->where('status', 'sent')
            ->distinct()
            ->count('recipient');

        // In me se kitno ne data insert/change kiya (edited_data_percentage > 0)
        $stats['changed'] = (clone $baseQuery)
            ->where('status', 'sent')
            ->whereHas('getCandidate', function ($q) {
                $q->where('edited_data_percentage', '>', 0);
            })
            ->distinct()
            ->count('recipient');

        $stats['changed_rate'] = $stats['sent_recipients']
            ? round(($stats['changed'] / $stats['sent_recipients']) * 100, 1)
            : 0;

        // Stuck (queued/processing > 15 min)
        $stuck = (clone $baseQuery)
            ->whereIn('status', ['queued', 'processing'])
            ->where('created_at', '<', now()->subMinutes(15))
            ->count();

        // Daily activity (latest 14 active days)
        $dailyRaw = (clone $baseQuery)
            ->selectRaw("DATE(created_at) as d,
            COUNT(*) as total,
            SUM(status = 'sent') as sent,
            SUM(status = 'failed') as failed")
            ->groupBy('d')
            ->orderByDesc('d')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        $maxDay = max(1, (int) $dailyRaw->max('total'));
        $daily = $dailyRaw->map(fn($r) => [
            'label'  => \Carbon\Carbon::parse($r->d)->format('d M'),
            'total'  => (int) $r->total,
            'sent'   => (int) $r->sent,
            'failed' => (int) $r->failed,
            'height' => max(6, round(($r->total / $maxDay) * 100, 2)),
        ])->all();

        // Top templates
        $templates = (clone $baseQuery)
            ->selectRaw("COALESCE(template_name,'—') as template,
            COUNT(*) as total,
            SUM(status = 'sent') as sent,
            SUM(status = 'queued' OR status = 'processing') as queued,
            SUM(status = 'failed') as failed")
            ->groupBy('template_name')
            ->orderByDesc('total')
            ->limit(6)
            ->get()
            ->map(fn($t) => [
                'template' => $t->template,
                'total'    => (int) $t->total,
                'queued'   => (int) $t->queued,
                'failed'   => (int) $t->failed,
                'rate'     => $t->total ? round(($t->sent / $t->total) * 100, 1) : 0,
            ])->all();

        // Filters
        $from   = $request->input('from_date');
        $to     = $request->input('to_date');
        $status = $request->input('status');
        $search = $request->input('search');

        $query = clone $baseQuery;

        if ($request->filled('status'))    $query->where('status', $status);
        if ($request->filled('from_date')) $query->whereDate('created_at', '>=', $from);
        if ($request->filled('to_date'))   $query->whereDate('created_at', '<=', $to);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('recipient', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('contact_person', 'like', "%{$search}%")
                    ->orWhere('source_reference_id', 'like', "%{$search}%")
                    ->orWhere('error', 'like', "%{$search}%");
            });
        }

        $changedOnly = $request->boolean('changed');
        if ($changedOnly) {
            $query->where('status', 'sent')
                ->whereHas('getCandidate', function ($q) {
                    $q->where('edited_data_percentage', '>', 0);
                });
        }

        $reports = $this->attachProfilePct(
            $query->orderByDesc('id')->paginate(25)->withQueryString()
        );

        return view('6month_old_candidates.6month_old_candidates', compact(
            'reports',
            'stats',
            'stuck',
            'daily',
            'templates',
            'from',
            'to',
            'source',
            'changedOnly'
        ));
    }

    private function attachProfilePct($rows)
    {

        $items = $rows instanceof \Illuminate\Pagination\AbstractPaginator
            ? $rows->getCollection()
            : $rows;

        $ids = $items->pluck('source_reference_id')->filter()->unique()->values();

        $cands = DB::table('candidates')
            ->whereIn('id', $ids)
            ->select('id', 'parser_data_percentage', 'edited_data_percentage', 'updated_at')
            ->get()
            ->keyBy('id');

        $items->transform(function ($r) use ($cands) {
            $c = $cands[$r->source_reference_id] ?? null;
            $init = $c->parser_data_percentage ?? null;
            $curr = $c->edited_data_percentage ?? null;

            $r->initial_pct        = $init;
            $r->current_pct        = $curr;
            $r->change_pct         = ($init !== null && $curr !== null) ? round($curr - $init, 2) : null;
            $r->profile_updated_at = $c->updated_at ?? null;
            return $r;
        });

        return $rows;
    }
}
