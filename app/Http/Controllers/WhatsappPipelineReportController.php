<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsappPipelineLog;

class WhatsappPipelineReportController extends Controller
{
    public function index(Request $request)
    {
        $query = WhatsappPipelineLog::query()->orderByRaw('CAST(id AS UNSIGNED) DESC')->orderByDesc('created_at');

        // ---- Filters ----
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('template_name')) {
            $query->where('template_name', $request->template_name);
        }
        if ($request->filled('source_user_id')) {
            $query->where('source_user_id', $request->source_user_id);
        }
        if ($request->filled('search')) {
            $q = '%' . $request->search . '%';
            $query->where(function ($sub) use ($q) {
                $sub->where('recipient_number', 'like', $q)
                    ->orWhereJsonContains('template_params->name', $request->search)
                    ->orWhere(function ($j) use ($q) {
                        $j->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(template_params, '$.name')) LIKE ?", [$q]);
                    });
            });
        }


        if ($request->get('export') === 'csv') {
            $allLogs = (clone $query)->get();

            return response()->stream(function () use ($allLogs) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['#', 'Date', 'Candidate', 'Mobile', 'Job Title', 'Template', 'Status', 'Sent By', 'Message ID']);
                foreach ($allLogs as $i => $log) {
                    fputcsv($out, [
                        $i + 1,
                        optional($log->created_at)->format('d-m-Y H:i'),
                        data_get($log->template_params, 'name', ''),
                        $log->recipient_number,
                        data_get($log->template_params, 'job_title', ''),
                        $log->template_name,
                        $log->status,
                        $log->source_user_name,
                        $log->message_id,
                    ]);
                }
                fclose($out);
            }, 200, [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => 'attachment; filename="whatsapp_pipeline_' . now()->format('Ymd_His') . '.csv"',
            ]);
        }

        $logs = $query->paginate(25)->withQueryString();

        // ---- Stats (filtered scope) ----
        $statsQuery = WhatsappPipelineLog::query();
        if ($request->filled('date_from')) $statsQuery->whereDate('created_at', '>=', $request->date_from);
        if ($request->filled('date_to'))   $statsQuery->whereDate('created_at', '<=', $request->date_to);

        $stats = [
            'total'     => (clone $statsQuery)->count(),
            'sent'      => (clone $statsQuery)->where('status', 'sent')->count(),
            'delivered' => (clone $statsQuery)->where('status', 'delivered')->count(),
            'failed'    => (clone $statsQuery)->where('status', 'failed')->count(),
        ];

        // ---- Dropdown data ----
        $templates = WhatsappPipelineLog::select('template_name')->distinct()->pluck('template_name');
        $users     = WhatsappPipelineLog::select('source_user_id', 'source_user_name')
            ->whereNotNull('source_user_name')
            ->distinct()
            ->get();



        return view('reports.whatsapp_pipeline_report', compact('logs', 'stats', 'templates', 'users'));
    }

    /** Webhook: update delivery status from Meta */
    public function updateStatus(Request $request)
    {
        $data = $request->all();

        // Meta sends nested: entry[0].changes[0].value.statuses[0]
        $statuses = data_get($data, 'entry.0.changes.0.value.statuses', []);
        foreach ($statuses as $s) {
            $msgId  = $s['id']     ?? null;
            $status = $s['status'] ?? null;   // sent / delivered / read / failed
            if ($msgId && in_array($status, ['sent', 'delivered', 'read', 'failed'])) {
                WhatsappPipelineLog::where('message_id', $msgId)->update(['status' => $status]);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
