<style>
    .daily-lineup-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .daily-lineup-table th {
        background: #1e1b4b;
        color: #ffffff;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px 10px;
        text-align: center;
        border: none;
        vertical-align: middle;
    }

    .daily-lineup-table th.th-summary {
        background: linear-gradient(135deg, #312e81 0%, #4338ca 100%);
        border-left: 2px solid #818cf8;
    }

    .daily-lineup-table td {
        padding: 10px 8px;
        vertical-align: middle;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        background: #ffffff;
    }

    .daily-lineup-table tbody tr:hover td {
        background-color: #f8fafc;
    }

    .daily-lineup-table td.td-summary {
        background: linear-gradient(135deg, #f5f7ff 0%, #eef2ff 100%) !important;
        border-left: 2px solid #6366f1;
    }

    /* Clean Number Pills (No repeated text) */
    .number-pill {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 32px;
        height: 24px;
        padding: 0 8px;
        border-radius: 12px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none !important;
        transition: all 0.2s ease;
        margin: 2px 1px;
    }

    .number-pill:hover {
        transform: scale(1.18);
        box-shadow: 0 4px 10px rgba(0,0,0,0.18);
    }

    .pill-total {
        background: #4f46e5;
        color: #ffffff;
    }

    .pill-sent {
        background: #10b981;
        color: #ffffff;
    }

    .pill-notsent {
        background: #f59e0b;
        color: #ffffff;
    }

    .pill-rejected {
        background: #ef4444;
        color: #ffffff;
    }

    /* Summary Column Number Pills */
    .pill-total-summary {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        color: #ffffff;
        min-width: 44px;
        height: 28px;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(30, 27, 75, 0.25);
    }

    .pill-sent-summary {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: #ffffff;
        min-width: 44px;
        height: 28px;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(5, 150, 105, 0.25);
    }

    .pill-notsent-summary {
        background: linear-gradient(135deg, #d97706 0%, #f59e0b 100%);
        color: #ffffff;
        min-width: 44px;
        height: 28px;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(217, 119, 6, 0.25);
    }

    .pill-rejected-summary {
        background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
        color: #ffffff;
        min-width: 44px;
        height: 28px;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(220, 38, 38, 0.25);
    }

    .recruiter-cell-title {
        font-weight: 700;
        color: #0f172a;
        font-size: 13.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>

<!-- Single Metrics Legend Bar at top -->
<div class="d-flex flex-wrap align-items-center justify-content-between mb-3 px-3 py-2 rounded shadow-sm" style="background: #ffffff; border: 1px solid #e2e8f0;">
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="font-w700 text-dark fs-13"><i class="fa fa-layer-group text-primary me-1"></i> Metrics Key:</span>
        <span class="badge" style="background: #4f46e5; color: #fff; font-size: 11.5px; padding: 6px 12px; border-radius: 20px;"><i class="fa fa-list me-1"></i> Blue = Total Lineups</span>
        <span class="badge" style="background: #10b981; color: #fff; font-size: 11.5px; padding: 6px 12px; border-radius: 20px;"><i class="fa fa-check-circle me-1"></i> Green = Sent to HR</span>
        <span class="badge" style="background: #f59e0b; color: #fff; font-size: 11.5px; padding: 6px 12px; border-radius: 20px;"><i class="fa fa-clock me-1"></i> Orange = Not Sent to HR</span>
        <span class="badge" style="background: #ef4444; color: #fff; font-size: 11.5px; padding: 6px 12px; border-radius: 20px;"><i class="fa fa-times-circle me-1"></i> Red = Rejected by Manager</span>
    </div>
    <div class="text-muted fs-12 font-w500">
        <i class="fa fa-info-circle text-info me-1"></i> Click any number count to view candidate details
    </div>
</div>

<table class="daily-lineup-table" role="grid">
    <thead>
        <tr>
            <th class="text-start ps-3" style="min-width: 180px;">
                <i class="fa fa-users me-2"></i>Recruiter / Manager
            </th>
            @foreach($dates as $date)
            <th style="min-width: 90px;">
                {{ \Carbon\Carbon::parse($date)->format('d M') }}
            </th>
            @endforeach
            <th class="th-summary" style="min-width: 140px;">
                <i class="fa fa-crown me-1 text-warning"></i>Overall Range Total
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach($combine as $key => $data)
        <tr>
            <td class="ps-3">
                <div class="recruiter-cell-title">
                    <div class="avatar-icon bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 30px; height: 30px; font-size: 12px; font-weight: 700;">
                        {{ strtoupper(substr($data["name"], 0, 1)) }}
                    </div>
                    <div>
                        <span class="d-block">{{ $data["name"] }}</span>
                        @if($key > 0)
                            <small class="text-primary font-w600" style="font-size: 10.5px; cursor: pointer;" onclick='showChild("{{ $data["id"] }}")'>
                                <i class="fa fa-sitemap me-1"></i>Sub-Team
                            </small>
                        @endif
                    </div>
                </div>
            </td>
            @foreach($data["counts"] as $ckey => $count)
            @php
            $dateStr = $dates[$ckey].' '.date('Y');
            $date = \Carbon\Carbon::parse($dateStr)->format('Y-m-d');
            $sentCount = $data['countsSent'][$ckey] ?? 0;
            $notSentCount = $data['countsNotSent'][$ckey] ?? 0;
            $rejectedCount = $data['countsR'][$ckey] ?? 0;
            @endphp
            <td class="text-center">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <!-- Total Lineups Count Only -->
                    <a href="javascript:void(0)" onclick='showByDate("{{ $data["id"] }}", "{{ $date }}", "all")' class="number-pill pill-total" title="Total Lineups: {{ $count }}">
                        {{ $count }}
                    </a>
                    <!-- Sent to HR Count Only -->
                    <a href="javascript:void(0)" onclick='showByDate("{{ $data["id"] }}", "{{ $date }}", "sent")' class="number-pill pill-sent" title="Sent to HR: {{ $sentCount }}">
                        {{ $sentCount }}
                    </a>
                    <!-- Not Sent to HR Count Only -->
                    <a href="javascript:void(0)" onclick='showByDate("{{ $data["id"] }}", "{{ $date }}", "not_sent")' class="number-pill pill-notsent" title="Not Sent to HR: {{ $notSentCount }}">
                        {{ $notSentCount }}
                    </a>
                    <!-- Rejected by Manager Count Only -->
                    <a href="javascript:void(0)" onclick='showByDate("{{ $data["id"] }}", "{{ $date }}", "rejected")' class="number-pill pill-rejected" title="Rejected by Manager: {{ $rejectedCount }}">
                        {{ $rejectedCount }}
                    </a>
                </div>
            </td>
            @endforeach

            <!-- Overall Summary Column (Clean Numbers Only) -->
            <td class="td-summary text-center">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <!-- Overall Total Count Only -->
                    <a href="javascript:void(0)" onclick='showByRange("{{ $data["id"] }}", "all")' class="number-pill pill-total-summary" title="Overall Total Lineups: {{ $data["total"] }}">
                        {{ $data["total"] }}
                    </a>
                    <!-- Overall Sent to HR Count Only -->
                    <a href="javascript:void(0)" onclick='showByRange("{{ $data["id"] }}", "sent")' class="number-pill pill-sent-summary" title="Overall Sent to HR: {{ $data["totalSent"] }}">
                        {{ $data["totalSent"] }}
                    </a>
                    <!-- Overall Not Sent Count Only -->
                    <a href="javascript:void(0)" onclick='showByRange("{{ $data["id"] }}", "not_sent")' class="number-pill pill-notsent-summary" title="Overall Not Sent: {{ $data["totalNotSent"] }}">
                        {{ $data["totalNotSent"] }}
                    </a>
                    <!-- Overall Rejected by Manager Count Only -->
                    <a href="javascript:void(0)" onclick='showByRange("{{ $data["id"] }}", "rejected")' class="number-pill pill-rejected-summary" title="Overall Rejected by Manager: {{ $data["totalR"] }}">
                        {{ $data["totalR"] }}
                    </a>
                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    function showChild(id) {
        $('#parent_id').val(id);
        getReport();
    }

    function showByDate(id, date, hrStatus) {
        hrStatus = hrStatus || 'all';
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/get-lineup-report') }}",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: id,
                date: date,
                hr_status: hrStatus
            },
            success: function (response) {
                $('#can_search_sec').html(response);
                $('#candidates').modal('show');
            }
        });
    }

    function showByRange(id, hrStatus) {
        hrStatus = hrStatus || 'all';
        $.ajax({
            type: 'POST',
            url: "{{ url('reports/get-lineup-report') }}",
            data: {
                _token: "{{ csrf_token() }}",
                user_id: id,
                start_date: $("#startDate").val(),
                end_date: $("#endDate").val(),
                hr_status: hrStatus
            },
            success: function (response) {
                $('#can_search_sec').html(response);
                $('#candidates').modal('show');
            }
        });
    }
</script>
