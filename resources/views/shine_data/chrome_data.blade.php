@extends('master.master')
@section('title', 'Crome Extention data')
@section('content')


    <style>
        .deznav .metismenu {
            padding-top: 25px;
            padding-bottom: 15px;
        }
    </style>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', system-ui, sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #075e54 0%, #128c7e 55%, #25d366 100%);
            color: #fff;
            border-radius: 20px;
            padding: 32px 36px;
            box-shadow: 0 18px 40px rgba(7, 94, 84, .28);
            position: relative;
            overflow: hidden;
            margin-top: 40px;
        }

        .hero::after {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
        }

        .hero h2 {
            font-weight: 800;
            margin: 0 0 6px;
        }

        .hero p {
            margin: 0;
            opacity: .9;
        }

        .stat {
            background: #fff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .08);
            display: flex;
            align-items: center;
            gap: 16px;
            height: 100%;
            border: 1px solid #e8eef5;
        }

        .stat .ico {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #fff;
        }

        .stat .num {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
            line-height: 1;
        }

        .stat .lbl {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #64748b;
            margin-top: 4px;
        }

        .g1 {
            background: linear-gradient(135deg, #128c7e, #25d366);
        }

        .g2 {
            background: linear-gradient(135deg, #4f46e5, #818cf8);
        }

        .g3 {
            background: linear-gradient(135deg, #0ea5e9, #38bdf8);
        }

        .g4 {
            background: linear-gradient(135deg, #ef4444, #f87171);
        }

        .card-x {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 10px 26px rgba(15, 23, 42, .08);
            border: 1px solid #e8eef5;
        }

        .card-x .card-head {
            padding: 18px 24px;
            border-bottom: 1px solid #eef2f7;
            font-weight: 700;
            color: #0f172a;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #475569;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            border: 1px solid #dbe3ec;
            padding: 10px 14px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #128c7e;
            box-shadow: 0 0 0 .2rem rgba(18, 140, 126, .15);
        }

        .btn-wa {
            background: linear-gradient(135deg, #128c7e, #25d366);
            color: #fff;
            border: 0;
            border-radius: 12px;
            padding: 10px 22px;
            font-weight: 700;
            box-shadow: 0 8px 18px rgba(18, 140, 126, .3);
        }

        .btn-wa:hover {
            color: #fff;
            filter: brightness(1.05);
        }

        thead th {
            background: #f8fafc;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #475569;
            border-bottom: 2px solid #e2e8f0;
            white-space: nowrap;
        }

        tbody td {
            vertical-align: middle;
            font-size: 14px;
        }

        .badge-s {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
        }

        .s-ok {
            background: #dcfce7;
            color: #166534;
        }

        .s-read {
            background: #dbeafe;
            color: #1e40af;
        }

        .s-fail {
            background: #fee2e2;
            color: #991b1b;
        }

        .s-def {
            background: #f1f5f9;
            color: #475569;
        }

        .mono {
            font-family: ui-monospace, Menlo, monospace;
            font-size: 12px;
            color: #64748b;
        }
    </style>
    </head>


    <div class="container-fluid py-4 px-lg-5" style="margin-left:40px !important;">

        <div class="hero mb-4">
            <h2><i class="fa-brands fa-whatsapp me-2"></i>Candidate WhatsApp Report</h2>
            <p>Chrome extensions to track data on who received WhatsApp messages</p>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <div class="ico g1"><i class="fa-solid fa-paper-plane"></i></div>
                    <div>
                        <div class="num">{{ number_format($summary['total_sent']) }}</div>
                        <div class="lbl">Total Sent</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <div class="ico g2"><i class="fa-solid fa-users"></i></div>
                    <div>
                        <div class="num">{{ number_format($summary['unique']) }}</div>
                        <div class="lbl">Unique Numbers</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <div class="ico g3"><i class="fa-solid fa-check-double"></i></div>
                    <div>
                        <div class="num">{{ number_format($summary['delivered']) }}</div>
                        <div class="lbl">Delivered / Read</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="stat">
                    <div class="ico g4"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div>
                        <div class="num">{{ number_format($summary['failed']) }}</div>
                        <div class="lbl">Failed</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-x mb-4">
            <div class="card-head"><i class="fa-solid fa-filter me-2 text-success"></i>Filters</div>
            <form method="GET" class="p-4">
                <div class="row g-3">
                    <div class="col-md-2"><label class="form-label">From Date</label>
                        <input type="date" name="from" value="{{ request('from') }}" class="form-control">
                    </div>
                    <div class="col-md-2"><label class="form-label">To Date</label>
                        <input type="date" name="to" value="{{ request('to') }}" class="form-control">
                    </div>
                    <div class="col-md-2"><label class="form-label">Candidate ID</label>
                        <input type="text" name="candidate_id" value="{{ request('candidate_id') }}" class="form-control"
                            placeholder="e.g. 73975">
                    </div>
                    <div class="col-md-3"><label class="form-label">Mobile</label>
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                            placeholder="Mobile number">
                    </div>
                    <div class="col-md-3"><label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All</option>
                            @foreach (['sent' => 'Sent', 'delivered' => 'Delivered / Read', 'failed' => 'Failed'] as $k => $v)
                                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if ($senders->count())
                        <div class="col-md-3"><label class="form-label">Sent By</label>
                            <select name="sender" class="form-select">
                                <option value="">All</option>
                                @foreach ($senders as $s)
                                    <option value="{{ $s->id }}" @selected((string) request('sender') === (string) $s->id)>
                                        {{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-md-4"><label class="form-label">Search (name / email / message ID)</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Search...">
                    </div>
                    <div class="col-md-5 d-flex align-items-end gap-2">
                        <button class="btn btn-wa"><i class="fa-solid fa-magnifying-glass me-1"></i> Apply
                            Filters</button>
                        <a href="{{ route('candidate.whatsapp.report') }}" class="btn btn-light border"
                            style="border-radius:12px;padding:10px 22px">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-x">
            <div class="card-head d-flex justify-content-between align-items-center">
                <span><i class="fa-solid fa-table-list me-2 text-success"></i>Message Log</span>
                <span class="text-muted" style="font-size:13px">{{ $reports->total() }} record(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date & Time</th>
                            <th>Candidate ID</th>
                            <th>Candidate</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Sent By</th>
                            <th>Status</th>
                            <th>Message ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reports as $i => $r)
                            @php
                                $cls = in_array($r->status, ['sent', 'delivered'])
                                    ? 's-ok'
                                    : ($r->status === 'read'
                                        ? 's-read'
                                        : ($r->status === 'failed'
                                            ? 's-fail'
                                            : 's-def'));
                            @endphp
                            <tr>
                                <td>{{ $reports->firstItem() + $i }}</td>
                                <td>{{ $r->sent_at ? \Carbon\Carbon::parse($r->sent_at)->timezone('Asia/Kolkata')->format('d M Y, h:i A') : '-' }}
                                </td>
                                <td><b>{{ $r->candidate_id ?: '-' }}</b></td>
                                <td>{{ $r->name ?: '-' }}</td>
                                <td>{{ $r->email ?: '-' }}</td>
                                <td>{{ $r->recipient }}</td>
                                <td>{{ $r->sender_name ?: '-' }}</td>
                                <td>
                                    <span
                                        class="badge-s {{ $cls }}">{{ ucfirst($r->status ?: 'unknown') }}</span>
                                    @if ($r->error)
                                        <div class="text-danger" style="font-size:11px">
                                            {{ \Illuminate\Support\Str::limit($r->error, 60) }}</div>
                                    @endif
                                </td>
                                <td class="mono">{{ \Illuminate\Support\Str::limit($r->message_id, 22) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">Selected filters me koi message
                                    nahi mila.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">{{ $reports->links('pagination::bootstrap-5') }}</div>
        </div>

    </div>


@endsection
