@extends('master.master')
@section('title', 'Reports')
@section('content')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap');

        .is-report-wrap {
            --indigo: #4f46e5;
            --indigo-dark: #4338ca;
            --teal: #0d9488;
            --ink: #1e293b;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg-soft: #f8fafc;
            font-family: 'Space Grotesk', sans-serif;
            max-width: 1200px;
            margin: 0 auto;
            padding: 28px 20px;
            color: var(--ink);
        }

        /* Page head */
        .is-page-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .is-title {
            font-size: 26px;
            font-weight: 700;
            margin: 0;
            letter-spacing: -0.5px;
            background: linear-gradient(90deg, var(--indigo), var(--teal));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .is-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .is-count-badge {
            background: linear-gradient(135deg, var(--indigo), var(--indigo-dark));
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        }

        /* Filter card */
        .is-filter-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 22px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .is-filter-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 16px;
            align-items: end;
        }

        .is-field {
            display: flex;
            flex-direction: column;
        }

        .is-field label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .is-field input,
        .is-field select {
            height: 44px;
            border: 1.5px solid var(--line);
            border-radius: 10px;
            padding: 0 14px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink);
            background: var(--bg-soft);
            transition: border-color .15s, box-shadow .15s, background .15s;
            outline: none;
        }

        .is-field input:focus,
        .is-field select:focus {
            border-color: var(--indigo);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .is-actions {
            flex-direction: row;
            gap: 10px;
        }

        .is-btn {
            height: 44px;
            padding: 0 22px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            border: none;
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            transition: transform .1s, box-shadow .15s, background .15s;
        }

        .is-btn-apply {
            background: linear-gradient(135deg, var(--indigo), var(--indigo-dark));
            color: #fff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.28);
        }

        .is-btn-apply:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        }

        .is-btn-reset {
            background: #fff;
            color: var(--muted);
            border: 1.5px solid var(--line);
        }

        .is-btn-reset:hover {
            background: var(--bg-soft);
            color: var(--ink);
        }

        /* Table */
        .is-table-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
        }

        .is-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .is-table thead th {
            text-align: left;
            padding: 14px 18px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--muted);
            background: var(--bg-soft);
            border-bottom: 1px solid var(--line);
        }

        .is-table tbody td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .is-table tbody tr:last-child td {
            border-bottom: none;
        }

        .is-table tbody tr:hover {
            background: #fafaff;
        }

        .is-name {
            font-weight: 600;
            color: var(--ink);
        }

        .is-muted {
            color: var(--muted);
            font-size: 13px;
        }

        .is-msg {
            max-width: 260px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Type tags */
        .is-tag {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .is-tag-teal {
            background: #ccfbf1;
            color: #0f766e;
        }

        .is-tag-amber {
            background: #fef3c7;
            color: #b45309;
        }

        .is-tag-gray {
            background: #f1f5f9;
            color: #64748b;
        }

        /* Empty */
        .is-empty {
            text-align: center;
            padding: 40px 18px !important;
            color: var(--muted);
            font-size: 14px;
        }

        /* Pagination */
        .is-pagination {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .is-filter-grid {
                grid-template-columns: 1fr;
            }

            .is-actions {
                flex-direction: row;
            }

            .is-msg {
                max-width: 140px;
            }
        }
    </style>
    <div class="is-report-wrap mt-5">

        {{-- ===== Page Heading ===== --}}
        <div class="is-page-head">
            <div>
                <h1 class="is-title">Interview Schedule Report</h1>
                <p class="is-subtitle">Filter by name, mobile number ya message type</p>
            </div>
            <div class="is-count-badge">
                {{ $records->total() }} records
            </div>
        </div>

        {{-- ===== Filter Card ===== --}}
        <form method="post" action="{{ url('interview-schedule-report') }}" class="is-filter-card">@csrf
            <div class="is-filter-grid">

                <div class="is-field">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ request('name') }}"
                        placeholder="e.g. Kalpesh">
                </div>


                <div class="is-field">
                    <label for="mobile">Mobile</label>
                    <input type="text" id="mobile" name="mobile" value="{{ request('mobile') }}"
                        placeholder="e.g. 9189938...">
                </div>

                <div class="is-field">
                    <label for="type">Type</label>
                    <select id="type" name="type">
                        <option value="">All Types</option>
                        @foreach ($types as $t)
                            <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $t)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="is-field is-actions">
                    <button type="submit" class="is-btn is-btn-apply">Apply</button>
                    <a href="{{ url('interview-schedule-report') }}" class="is-btn is-btn-reset">Reset</a>
                </div>

            </div>
        </form>

        {{-- ===== Results Table ===== --}}
        <div class="is-table-card">
            <table class="is-table">
                <thead>
                    <tr>
                        <th style="width:60px;">S.No.</th>
                        <th>Name</th>
                        <th>Mobile</th>
                        <th>Type</th>
                        <th>Message Response</th>
                        <th style="width:170px;">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($records as $row)
                        <tr>
                            <td class="is-muted">{{ $records->firstItem() + $loop->index }}.</td>
                            <td class="is-name">{{ $row->name }}</td>
                            <td>{{ $row->mobile }}</td>
                            <td>
                                @php
                                    $type = $row->type ?? '';
                                    $cls = match ($type) {
                                        'reminder' => 'is-tag is-tag-amber',
                                        'interview_schedule' => 'is-tag is-tag-teal',
                                        default => 'is-tag is-tag-gray',
                                    };
                                @endphp
                                @if ($type)
                                    <span class="{{ $cls }}">{{ ucwords(str_replace('_', ' ', $type)) }}</span>
                                @else
                                    <span class="is-tag is-tag-gray">—</span>
                                @endif
                            </td>
                            <td class="is-msg" title="{{ $row->message_response }}">
                                {{ \Illuminate\Support\Str::limit($row->message_response, 40) }}
                            </td>
                            <td class="is-muted">
                                {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y, h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="is-empty">
                                No record found . please change filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ===== Pagination ===== --}}
        <div class="is-pagination">
            {{ $records->links() }}
        </div>

    </div>

    {{-- ===== Styles ===== --}}

@endsection
