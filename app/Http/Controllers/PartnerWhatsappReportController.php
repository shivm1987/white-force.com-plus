<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PartnerWhatsappReportController extends Controller
{
    private string $template  = 'partner_position';
    private string $timezone  = 'Asia/Kolkata';
    private int $perPage      = 25;
    private int $apiLimit     = 200;
    private int $maxApiPages  = 20;

    public function index(Request $request)
    {
        $request->validate([
            'from'     => 'nullable|date',
            'to'       => 'nullable|date',
            'status'   => 'nullable|in:pending,delivered,read,failed',
            'position' => 'nullable|string|max:255',
            'sender'   => 'nullable|string|max:100',
            'q'        => 'nullable|string|max:100',
        ]);

        $from = $request->input('from') ?: now($this->timezone)->subDays(29)->toDateString();
        $to   = $request->input('to') ?: now($this->timezone)->toDateString();

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $data = $this->loadRows($from, $to, (bool) $request->input('refresh'));
        $scoped = $this->applyFilters($data['rows'], $request);
        $rows   = $this->applyStatusFilter($scoped, (string) $request->input('status'));
        $page = max(1, (int) $request->input('page', 1));
        $logs = new LengthAwarePaginator(
            $rows->forPage($page, $this->perPage)->values(),
            $rows->count(),
            $this->perPage,
            $page,
            [
                'path'  => $request->url(),
                'query' => $request->except(['page', 'refresh', 'export']),
            ]
        );

        return view('partner.reports.whats_app.partner_whatsapp_report', [
            'logs'            => $logs,
            'stats'           => $this->buildStats($scoped),
            'daily'           => $this->buildDaily($scoped),
            'positions'       => $this->buildPositions($scoped),
            'positionOptions' => $data['rows']->pluck('position')->filter(fn($p) => $p !== '—')->unique()->sort()->values(),
            'senderOptions'   => $data['rows']->filter(fn($r) => $r['sender_id'] !== '')->unique('sender_id')->pluck('sender_name', 'sender_id')->sort(),
            'from'            => $from,
            'to'              => $to,
            'apiError'        => $data['error'],
            'truncated'       => $data['truncated'],
        ]);
    }

    private function loadRows(string $from, string $to, bool $refresh): array
    {
        $cacheKey = 'wa_partner_report:' . md5($this->template . '|' . $from . '|' . $to);

        if (!$refresh) {
            $cached = Cache::get($cacheKey);
            if ($cached) {
                return $cached;
            }
        }

        // Report API root domain par hai (/api/v1 nahi) aur purani internal key leti hai, v1 wali wfk_ key nahi
        $baseUrl = rtrim((string) config('services.wf_whatsapp.report_base_url'), '/');
        $apiKey  = (string) config('services.wf_whatsapp.report_api_key');

        if ($baseUrl === '' || $apiKey === '') {
            return ['rows' => collect(), 'error' => 'WhatsApp tracking API configuration is missing.', 'truncated' => false];
        }

        // Hub UTC mein ho sakta hai, isliye range ek din wide rakhi hai. Exact IST filter neeche lagta hai.
        $hubFrom = Carbon::parse($from)->subDay()->toDateString();
        $hubTo   = Carbon::parse($to)->addDay()->toDateString();

        $messages   = collect();
        $error      = null;
        $apiPage    = 1;
        $totalPages = 1;

        do {
            try {
                $response = Http::withHeaders(['x-internal-api-key' => $apiKey])
                    ->timeout(30)
                    ->get($baseUrl . '/api/whatsapp/external/messages', [
                        'source_app'    => 'franchise-onrole',
                        'template_name' => $this->template,
                        'from'          => $hubFrom,
                        'to'            => $hubTo,
                        'page'          => $apiPage,
                        'limit'         => $this->apiLimit,
                    ]);
            } catch (\Throwable $e) {
                Log::warning('Partner WhatsApp report fetch failed', ['error' => $e->getMessage()]);
                $error = 'The WhatsApp tracking service could not be reached.';
                break;
            }

            if (!$response->successful()) {
                Log::warning('Partner WhatsApp report API error', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                $error = 'The WhatsApp tracking service returned an error (' . $response->status() . ').';
                break;
            }

            $json       = $response->json();
            $messages   = $messages->concat($json['messages'] ?? []);
            $totalPages = (int) ($json['totalPages'] ?? 1);
            $apiPage++;
        } while ($apiPage <= $totalPages && $apiPage <= $this->maxApiPages);

        $partnerNames = $this->partnerNames();

        // Reference "position-31962" se positions table ka naam
        $positionIds = $messages
            ->map(fn($m) => preg_match('/(\d+)$/', (string) ($m['source_reference_id'] ?? ''), $x) ? (int) $x[1] : null)
            ->filter()->unique()->values();

        $positionNames = $positionIds->isEmpty() ? [] : DB::table('positions')
            ->whereIn('id', $positionIds)
            ->pluck('position_name', 'id')
            ->all();

        $rows = $messages
            ->filter(fn($m) => ($m['direction'] ?? 'outgoing') === 'outgoing')
            ->filter(fn($m) => ($m['template_name'] ?? '') === $this->template)
            ->map(fn($m) => $this->mapRow($m, $partnerNames, $positionNames))
            ->filter(fn($r) => $r['date'] !== '' && $r['date'] >= $from && $r['date'] <= $to)
            ->sortByDesc('sent_at')
            ->values();

        $data = [
            'rows'      => $rows,
            'error'     => $error,
            'truncated' => $totalPages > $this->maxApiPages,
        ];

        // Failed API response cache nahi karni
        if ($error === null) {
            Cache::put($cacheKey, $data, now()->addMinutes(2));
        }

        return $data;
    }

    private function partnerNames(): array
    {
        return DB::table('users')
            ->where('software_category', 'franchise-onrole')
            ->whereNotNull('contact')
            ->where('contact', '!=', '')
            ->get(['name', 'contact'])
            ->mapWithKeys(fn($u) => [substr(preg_replace('/\D/', '', (string) $u->contact), -10) => $u->name])
            ->all();
    }

    private function mapRow(array $message, array $partnerNames, array $positionNames = []): array
    {
        $positionId = preg_match('/(\d+)$/', (string) ($message['source_reference_id'] ?? ''), $x) ? (int) $x[1] : 0;
        $params = $message['template_params_json'] ?? ($message['template_params'] ?? []);
        if (is_string($params)) {
            $params = json_decode($params, true) ?: [];
        }
        $params = is_array($params) ? $params : [];

        $number = preg_replace('/\D/', '', (string) ($message['recipient_number'] ?? ''));
        $sentAt = !empty($message['sent_at'])
            ? Carbon::parse($message['sent_at'])->setTimezone($this->timezone)
            : null;

        return [
            'sent_at'     => $sentAt ? $sentAt->format('Y-m-d H:i:s') : '',
            'date'        => $sentAt ? $sentAt->format('Y-m-d') : '',
            'date_label'  => $sentAt ? $sentAt->format('d M Y') : '—',
            'time_label'  => $sentAt ? $sentAt->format('h:i A') : '',
            'partner'     => trim((string) ($params['name'] ?? '')) ?: ($partnerNames[substr($number, -10)] ?? 'Unknown partner'),
            'number'      => $number,
            'position'    => trim((string) ($params['position_name'] ?? '')) ?: (trim((string) ($positionNames[$positionId] ?? '')) ?: '—'),
            'reference'   => (string) ($message['source_reference_id'] ?? ''),
            'status'      => $this->normaliseStatus((string) ($message['status'] ?? '')),
            'error'       => (string) ($message['error_message'] ?? ''),
            'sender_id'   => (string) ($message['source_user_id'] ?? ''),
            'sender_name' => trim((string) ($message['source_user_name'] ?? '')) ?: 'System',
            'message_id'  => (string) ($message['message_id'] ?? ''),
        ];
    }

    private function normaliseStatus(string $status): string
    {
        $status = strtolower(trim($status));

        return in_array($status, ['delivered', 'read', 'failed'], true) ? $status : 'pending';
    }

    private function applyFilters(Collection $rows, Request $request): Collection
    {
        if ($request->filled('position')) {
            $rows = $rows->where('position', $request->input('position'));
        }

        if ($request->filled('sender')) {
            $rows = $rows->where('sender_id', (string) $request->input('sender'));
        }

        if ($request->filled('q')) {
            $text   = mb_strtolower(trim((string) $request->input('q')));
            $digits = preg_replace('/\D/', '', $text);

            $rows = $rows->filter(function ($row) use ($text, $digits) {
                return mb_strpos(mb_strtolower($row['partner']), $text) !== false
                    || mb_strpos(mb_strtolower($row['position']), $text) !== false
                    || ($digits !== '' && strpos($row['number'], $digits) !== false);
            });
        }

        return $rows->values();
    }

    private function applyStatusFilter(Collection $rows, string $status): Collection
    {
        if ($status === '') {
            return $rows;
        }

        if ($status === 'delivered') {
            return $rows->whereIn('status', ['delivered', 'read'])->values();
        }

        return $rows->where('status', $status)->values();
    }

    private function buildStats(Collection $rows): array
    {
        $total     = $rows->count();
        $read      = $rows->where('status', 'read')->count();
        $delivered = $rows->where('status', 'delivered')->count() + $read;
        $failed    = $rows->where('status', 'failed')->count();
        $pending   = $rows->where('status', 'pending')->count();

        return [
            'total'         => $total,
            'delivered'     => $delivered,
            'read'          => $read,
            'failed'        => $failed,
            'pending'       => $pending,
            'delivery_rate' => $total ? round(($delivered / $total) * 100, 1) : 0,
            'read_rate'     => $delivered ? round(($read / $delivered) * 100, 1) : 0,
            'partners'      => $rows->pluck('number')->unique()->count(),
        ];
    }

    private function buildDaily(Collection $rows): array
    {
        $daily = $rows->groupBy('date')
            ->sortKeys()
            ->map(function ($items, $date) {
                return [
                    'label'     => Carbon::parse($date)->format('d M'),
                    'total'     => $items->count(),
                    'delivered' => $items->whereIn('status', ['delivered', 'read'])->count(),
                    'failed'    => $items->where('status', 'failed')->count(),
                ];
            })
            ->take(-14)
            ->values();

        $max = max(1, (int) $daily->max('total'));

        return $daily->map(function ($day) use ($max) {
            $day['height'] = max(6, (int) round(($day['total'] / $max) * 100));

            return $day;
        })->all();
    }

    private function buildPositions(Collection $rows): array
    {
        return $rows->groupBy('position')
            ->map(function ($items, $position) {
                $total     = $items->count();
                $delivered = $items->whereIn('status', ['delivered', 'read'])->count();

                return [
                    'position'  => $position,
                    'total'     => $total,
                    'delivered' => $delivered,
                    'read'      => $items->where('status', 'read')->count(),
                    'failed'    => $items->where('status', 'failed')->count(),
                    'rate'      => $total ? (int) round(($delivered / $total) * 100) : 0,
                ];
            })
            ->sortByDesc('total')
            ->take(5)
            ->values()
            ->all();
    }
}
