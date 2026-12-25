<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PartnerPositionEmailReportController extends Controller
{
    private const TAG = 'partner_position';

    public function index(Request $request)
    {
        $request->validate([
            'from'     => 'nullable|date',
            'to'       => 'nullable|date',
            'status'   => 'nullable|in:queued,sent,failed',
            'position' => 'nullable|integer',
            'q'        => 'nullable|string|max:100',
        ]);

        $from = $request->input('from') ?: now()->subDays(29)->toDateString();
        $to   = $request->input('to') ?: now()->toDateString();

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $dateScope = $this->baseQuery($from, $to);
        $scoped    = $this->applyFilters(clone $dateScope, $request);
        $rowsQuery = clone $scoped;

        if ($request->filled('status')) {
            $rowsQuery->where('l.status', $request->input('status'));
        }

        if ($request->input('export') === 'csv') {
            return $this->exportCsv($rowsQuery, $from, $to);
        }

        $logs = $this->selectRows($rowsQuery)
            ->orderByDesc('l.id')
            ->paginate(25)
            ->appends($request->except(['page', 'export']));

        $emails     = collect($logs->items())->pluck('to_email')->filter()->unique()->values()->all();
        $recipients = DB::table('users')->whereIn('email', $emails)->pluck('name', 'email')->all();

        return view('partner.reports.whats_app.partner_position_email_report', [
            'logs'            => $logs,
            'recipients'      => $recipients,
            'stats'           => $this->buildStats($scoped),
            'daily'           => $this->buildDaily($scoped),
            'positions'       => $this->buildPositions($scoped),
            'positionOptions' => $this->positionOptions($dateScope),
            'stuck'           => (clone $scoped)
                ->where('l.status', 'queued')
                ->where('l.created_at', '<', now()->subMinutes(15))
                ->count(),
            'from'            => $from,
            'to'              => $to,
        ]);
    }

    private function baseQuery(string $from, string $to)
    {
        return DB::table('email_send_logs as l')
            ->leftJoin('positions as p', 'p.id', '=', 'l.ref_id')
            ->leftJoin('users as cb', 'cb.id', '=', 'p.created_by')
            ->where('l.tag', self::TAG)
            ->whereBetween('l.created_at', [$from . ' 00:00:00', $to . ' 23:59:59']);
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('position')) {
            $query->where('l.ref_id', (int) $request->input('position'));
        }

        if ($request->filled('q')) {
            $term = '%' . trim((string) $request->input('q')) . '%';

            $query->where(function ($sub) use ($term) {
                $sub->where('l.to_email', 'like', $term)
                    ->orWhere('p.position_name', 'like', $term)
                    ->orWhereIn('l.to_email', function ($users) use ($term) {
                        $users->select('email')->from('users')->where('name', 'like', $term);
                    });
            });
        }

        return $query;
    }

    private function selectRows($query)
    {
        return $query->select(
            'l.id',
            'l.from_email',
            'l.to_email',
            'l.subject',
            'l.status',
            'l.error',
            'l.ref_id',
            'l.created_at',
            'p.position_name',
            'p.clientname',
            'cb.name as created_by_name'
        );
    }

    private function statusCounts()
    {
        return "COUNT(*) as total,
            SUM(CASE WHEN l.status = 'sent' THEN 1 ELSE 0 END) as sent,
            SUM(CASE WHEN l.status = 'queued' THEN 1 ELSE 0 END) as queued,
            SUM(CASE WHEN l.status = 'failed' THEN 1 ELSE 0 END) as failed";
    }

    private function buildStats($query): array
    {
        $row = (clone $query)
            ->selectRaw($this->statusCounts() . ', COUNT(DISTINCT l.to_email) as recipients, COUNT(DISTINCT l.ref_id) as positions')
            ->first();

        $total = (int) ($row->total ?? 0);
        $sent  = (int) ($row->sent ?? 0);

        return [
            'total'        => $total,
            'sent'         => $sent,
            'queued'       => (int) ($row->queued ?? 0),
            'failed'       => (int) ($row->failed ?? 0),
            'recipients'   => (int) ($row->recipients ?? 0),
            'positions'    => (int) ($row->positions ?? 0),
            'success_rate' => $total ? round(($sent / $total) * 100, 1) : 0,
        ];
    }

    private function buildDaily($query): array
    {
        $days = (clone $query)
            ->selectRaw('DATE(l.created_at) as day, ' . $this->statusCounts())
            ->groupBy('day')
            ->orderByDesc('day')
            ->limit(14)
            ->get()
            ->reverse()
            ->values();

        $max = max(1, (int) $days->max('total'));

        return $days->map(function ($day) use ($max) {
            return [
                'label'  => Carbon::parse($day->day)->format('d M'),
                'total'  => (int) $day->total,
                'sent'   => (int) $day->sent,
                'failed' => (int) $day->failed,
                'height' => max(6, (int) round(($day->total / $max) * 100)),
            ];
        })->all();
    }

    private function buildPositions($query): array
    {
        return (clone $query)
            ->selectRaw('l.ref_id, p.position_name, ' . $this->statusCounts())
            ->groupBy('l.ref_id', 'p.position_name')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                $total = (int) $row->total;

                return [
                    'position' => $row->position_name ?: 'Position #' . $row->ref_id,
                    'total'    => $total,
                    'sent'     => (int) $row->sent,
                    'queued'   => (int) $row->queued,
                    'failed'   => (int) $row->failed,
                    'rate'     => $total ? (int) round(($row->sent / $total) * 100) : 0,
                ];
            })
            ->all();
    }

    private function positionOptions($query)
    {
        return (clone $query)
            ->whereNotNull('l.ref_id')
            ->select('l.ref_id', 'p.position_name')
            ->distinct()
            ->orderBy('p.position_name')
            ->get();
    }

    private function exportCsv($query, string $from, string $to)
    {
        $filename = "partner_position_email_report_{$from}_to_{$to}.csv";
        $rows     = $this->selectRows($query)->orderByDesc('l.id')->cursor();

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Date', 'Time', 'Recipient Email', 'Position ID', 'Position', 'Client', 'Created By', 'From Email', 'Status', 'Error']);

            foreach ($rows as $row) {
                $createdAt = Carbon::parse($row->created_at);

                fputcsv($output, [
                    $createdAt->format('d M Y'),
                    $createdAt->format('h:i A'),
                    $this->safeCsv((string) $row->to_email),
                    $row->ref_id,
                    $this->safeCsv((string) $row->position_name),
                    $this->safeCsv((string) $row->clientname),
                    $this->safeCsv((string) $row->created_by_name),
                    $this->safeCsv((string) $row->from_email),
                    ucfirst($row->status),
                    $this->safeCsv((string) $row->error),
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // Excel mein text formula ki tarah run na ho
    private function safeCsv(string $value): string
    {
        return preg_match('/^[=+\-@]/', $value) ? "'" . $value : $value;
    }
}
