@extends('partner_master.master')
@section('title', 'Partner WhatsApp Report')
@section('content')
    @php
        $isAlloc  = $type === 'allocated_position';
        $refLabel = $isAlloc ? 'Partner' : 'Position';
    @endphp
    <style>
        .per-wrap {
            padding: 70px 11px 0px 90px;
        }

        .per-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            box-shadow: 0 18px 40px rgba(37, 99, 235, .28);
        }

        .per-hero::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
        }

        .per-hero h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
        }

        .per-hero p {
            margin: 6px 0 0;
            opacity: .9;
        }

        .per-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 16px;
            margin-top: -22px;
            padding: 0 16px;
            position: relative;
            z-index: 2;
        }

        .per-tile {
            padding: 18px 20px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .1);
            border-top: 4px solid;
        }

        .per-tile span {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .per-tile strong {
            display: block;
            margin-top: 6px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .per-tile.total {
            border-color: #2563eb;
        }

        .per-tile.sent {
            border-color: #10b981;
        }

        .per-tile.queued {
            border-color: #f59e0b;
        }

        .per-tile.failed {
            border-color: #ef4444;
        }

        .per-card {
            margin-top: 22px;
            padding: 20px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .08);
        }

        .per-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .per-filters label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .per-filters input,
        .per-filters select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
        }

        .per-btns {
            display: flex;
            gap: 10px;
        }

        .per-btn {
            height: 42px;
            padding: 0 20px;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .per-btn.reset {
            background: #e2e8f0;
            color: #334155;
        }

        .per-btn:hover {
            color: #fff;
            opacity: .92;
            text-decoration: none;
        }

        .per-btn.reset:hover {
            color: #334155;
        }

        .per-table-wrap {
            overflow-x: auto;
        }

        .per-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .per-table th {
            padding: 13px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            white-space: nowrap;
        }

        .per-table th:first-child {
            border-radius: 12px 0 0 0;
        }

        .per-table th:last-child {
            border-radius: 0 12px 0 0;
        }

        .per-table td {
            padding: 13px 14px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }

        .per-table tr:hover td {
            background: #f0f9ff;
        }

        .per-pos {
            font-weight: 700;
            color: #0f172a;
        }

        .per-sub {
            font-size: 12px;
            color: #94a3b8;
        }

        .per-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: capitalize;
        }

        .per-badge.sent {
            background: #d1fae5;
            color: #047857;
        }

        .per-badge.queued {
            background: #fef3c7;
            color: #b45309;
        }

        .per-badge.failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .per-error {
            max-width: 280px;
            font-size: 12px;
            color: #b91c1c;
            word-break: break-word;
        }

        .per-empty {
            padding: 40px;
            text-align: center;
            color: #94a3b8;
        }

        .per-pagination {
            margin-top: 18px;
        }

        .per-num {
            display: inline-block;
            min-width: 44px;
            padding: 5px 12px;
            border-radius: 10px;
            font-weight: 800;
            text-align: center;
        }

        .per-num.total {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .per-num.sent {
            background: #d1fae5;
            color: #047857;
        }

        .per-num.queued {
            background: #fef3c7;
            color: #b45309;
        }

        .per-num.failed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .per-num.zero {
            background: #f1f5f9;
            color: #94a3b8;
        }

        .per-table tr.per-click {
            cursor: pointer;
        }

        .per-view {
            height: 36px;
            padding: 0 16px;
            border: 0;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13px;
            color: #fff;
            cursor: pointer;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
            white-space: nowrap;
        }

        .per-modal {
            position: fixed;
            inset: 0;
            z-index: 9990;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 60, .55);
            backdrop-filter: blur(3px);
            padding: 16px;
        }

        .per-modal.show {
            display: flex;
        }

        .per-modal-box {
            width: min(1100px, 100%);
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 30px 70px -20px rgba(30, 27, 75, .7);
        }

        .per-modal-head {
            position: relative;
            padding: 22px 26px;
            color: #fff;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
        }

        .per-modal-head h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #fff;
        }

        .per-modal-head p {
            margin: 4px 0 0;
            font-size: 13px;
            opacity: .9;
        }

        .per-modal-x {
            position: absolute;
            right: 16px;
            top: 16px;
            width: 32px;
            height: 32px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .22);
            color: #fff;
            cursor: pointer;
            font-size: 15px;
        }

        .per-modal-tools {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .per-modal-tools input {
            height: 40px;
            min-width: 260px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #fff;
        }

        .per-modal-body {
            overflow: auto;
            padding: 0 20px 20px;
        }

        .per-modal-body .per-table th {
            position: sticky;
            top: 0;
            z-index: 1;
        }
    </style>

    <div class="per-wrap">
        <div class="per-hero">
            <h2>{{ $isAlloc ? 'Allocation Email Report' : 'Position Email Report' }}</h2>
            <p>Delivery status of {{ $isAlloc ? 'data allocation' : 'new position' }} notification emails from {{ date('d M Y', strtotime($fromDate)) }} to
                {{ date('d M Y', strtotime($toDate)) }}</p>
        </div>

        <div class="per-stats">
            <div class="per-tile total">
                <span>Total Emails</span>
                <strong>{{ number_format((int) $stats->total) }}</strong>
            </div>
            <div class="per-tile sent">
                <span>Sent</span>
                <strong>{{ number_format((int) $stats->sent) }}</strong>
            </div>
            <div class="per-tile queued">
                <span>Queued</span>
                <strong>{{ number_format((int) $stats->queued) }}</strong>
            </div>
            <div class="per-tile failed">
                <span>Failed</span>
                <strong>{{ number_format((int) $stats->failed) }}</strong>
            </div>
        </div>

        <div class="per-card">
            <form method="GET" action="{{ route('position.email.report') }}" class="per-filters">
                <div>
                    <label>Email Type</label>
                    <select name="type" onchange="this.form.position_id.value=''; this.form.submit();">
                        <option value="position_created" @selected(!$isAlloc)>Position Created</option>
                        <option value="allocated_position" @selected($isAlloc)>Allocated Position</option>
                    </select>
                </div>
                <div>
                    <label>From Date</label>
                    <input type="date" name="from_date" value="{{ $fromDate }}">
                </div>
                <div>
                    <label>To Date</label>
                    <input type="date" name="to_date" value="{{ $toDate }}">
                </div>
                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">All</option>
                        @foreach (['sent', 'queued', 'failed'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>{{ $refLabel }} ID</label>
                    <input type="number" name="position_id" value="{{ request('position_id') }}" placeholder="e.g. {{ $isAlloc ? '1060' : '1250' }}">
                </div>
                <div>
                    <label>Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Email or {{ strtolower($refLabel) }}">
                </div>
                <div class="per-btns">
                    <button type="submit" class="per-btn">Filter</button>
                    <a href="{{ route('position.email.report') }}" class="per-btn reset">Reset</a>
                </div>
            </form>
        </div>

                <div class="per-card">
            <div class="per-table-wrap">
                <table class="per-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ $refLabel }}</th>
                            <th>Total Emails</th>
                            <th>Sent</th>
                            <th>Queued</th>
                            <th>Failed</th>
                            <th>Last Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($positions as $pos)
                            <tr class="per-click" data-id="{{ $pos->position_id }}"
                                data-name="{{ $pos->position_name }}">
                                <td>{{ $positions->firstItem() + $loop->index }}.</td>
                                <td>
                                    <div class="per-pos">{{ $pos->position_name }}</div>
                                    <div class="per-sub">ID: {{ $pos->position_id }}</div>
                                </td>
                                <td><span class="per-num total">{{ number_format((int) $pos->total) }}</span></td>
                                <td><span
                                        class="per-num {{ $pos->sent > 0 ? 'sent' : 'zero' }}">{{ number_format((int) $pos->sent) }}</span>
                                </td>
                                <td><span
                                        class="per-num {{ $pos->queued > 0 ? 'queued' : 'zero' }}">{{ number_format((int) $pos->queued) }}</span>
                                </td>
                                <td><span
                                        class="per-num {{ $pos->failed > 0 ? 'failed' : 'zero' }}">{{ number_format((int) $pos->failed) }}</span>
                                </td>
                                <td>{{ date('d M Y, h:i A', strtotime($pos->last_at)) }}</td>
                                <td><button type="button" class="per-view">View Details</button></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="per-empty">No email records found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="per-pagination">
                {{ $positions->links() }}
            </div>
        </div>

        {{-- Position details popup --}}
        <div class="per-modal" id="perModal">
            <div class="per-modal-box">
                <div class="per-modal-head">
                    <button type="button" class="per-modal-x" id="perClose" aria-label="Close">✕</button>
                    <h3 id="perTitle">Position</h3>
                    <p id="perSub"></p>
                </div>
                <div class="per-modal-tools">
                    <input type="text" id="perSearch" placeholder="Search email or status…">
                    <div id="perCounts"></div>
                </div>
                <div class="per-modal-body">
                    <table class="per-table" id="perDetailTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>To</th>
                                <th>From</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Error</th>
                                <th>Queued At</th>
                                <th>Last Update</th>
                            </tr>
                        </thead>
                        <tbody id="perDetailBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
    <script>
        (function() {
            var URL_ = "{{ route('position.email.report') }}";
            var FROM = "{{ $fromDate }}";
            var TO = "{{ $toDate }}";
            var STATUS = "{{ request('status') }}";
            var TYPE = "{{ $type }}";
            var REF_LABEL = "{{ $refLabel }}";

            var modal = document.getElementById('perModal');
            var body = document.getElementById('perDetailBody');
            var title = document.getElementById('perTitle');
            var sub = document.getElementById('perSub');
            var counts = document.getElementById('perCounts');
            var search = document.getElementById('perSearch');

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function closeModal() {
                modal.classList.remove('show');
                document.body.style.overflow = '';
            }

            function openModal(id, name) {
                title.textContent = name;
                sub.textContent = REF_LABEL + ' ID: ' + id + ' · ' + FROM + ' to ' + TO;
                counts.innerHTML = '';
                search.value = '';
                body.innerHTML = '<tr><td colspan="7" class="per-empty">Loading…</td></tr>';
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';

                var url = URL_ + '?details=1&position_id=' + encodeURIComponent(id) +
                    '&from_date=' + FROM + '&to_date=' + TO + '&type=' + TYPE + (STATUS ? '&status=' + STATUS : '');

                fetch(url, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(function(r) {
                        return r.json();
                    })
                    .then(function(d) {
                        var rows = d.rows || [];
                        var c = {
                            sent: 0,
                            queued: 0,
                            failed: 0
                        };
                        var html = '';
                        rows.forEach(function(r, i) {
                            if (c[r.status] !== undefined) {
                                c[r.status]++;
                            }
                            html += '<tr data-s="' + esc((r.to + ' ' + r.from + ' ' + (r.subject || '') + ' ' + r.status).toLowerCase()) + '">' +
                                '<td>' + (i + 1) + '.</td>' +
                                '<td>' + esc(r.to) + '</td>' +
                                '<td>' + esc(r.from) + '</td>' +
                                '<td>' + esc(r.subject || '-') + '</td>' +
                                '<td><span class="per-badge ' + esc(r.status) + '">' + esc(r.status) + '</span></td>' +
                                '<td><div class="per-error">' + esc(r.error || '-') + '</div></td>' +
                                '<td>' + esc(r.queued) + '</td>' +
                                '<td>' + esc(r.updated) + '</td></tr>';
                        });
                        body.innerHTML = html ||
                            '<tr><td colspan="7" class="per-empty">No emails found.</td></tr>';
                        counts.innerHTML =
                            '<span class="per-num total">Total ' + rows.length + '</span> ' +
                            '<span class="per-num sent">Sent ' + c.sent + '</span> ' +
                            '<span class="per-num queued">Queued ' + c.queued + '</span> ' +
                            '<span class="per-num failed">Failed ' + c.failed + '</span>';
                    })
                    .catch(function() {
                        body.innerHTML =
                            '<tr><td colspan="7" class="per-empty">Could not load details. Please try again.</td></tr>';
                    });
            }

            document.querySelectorAll('tr.per-click').forEach(function(tr) {
                tr.addEventListener('click', function() {
                    openModal(tr.getAttribute('data-id'), tr.getAttribute('data-name'));
                });
            });

            search.addEventListener('input', function() {
                var q = this.value.toLowerCase().trim();
                body.querySelectorAll('tr[data-s]').forEach(function(tr) {
                    tr.style.display = (q === '' || tr.getAttribute('data-s').indexOf(q) !== -1) ? '' : 'none';
                });
            });

            document.getElementById('perClose').addEventListener('click', closeModal);
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    closeModal();
                }
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        })();
    </script>

        {{-- <div class="per-card">
            <div class="per-table-wrap">
                <table class="per-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Position</th>
                            <th>From</th>
                            <th>To</th>
                            <th>Status</th>
                            <th>Error</th>
                            <th>Queued At</th>
                            <th>Last Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td>{{ $logs->firstitem() + $loop->index }}.</td>
                                <td>
                                    <div class="per-pos">{{ $log->position_name }}</div>
                                    <div class="per-sub">ID: {{ $log->position_id }}</div>
                                </td>
                                <td>{{ $log->from_email }}</td>
                                <td>{{ $log->to_email }}</td>
                                <td><span class="per-badge {{ $log->status }}">{{ $log->status }}</span></td>
                                <td>
                                    <div class="per-error">{{ $log->error ?: '-' }}</div>
                                </td>
                                <td>{{ date('d M Y, h:i A', strtotime($log->created_at)) }}</td>
                                <td>{{ date('d M Y, h:i A', strtotime($log->updated_at)) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="per-empty">No email records found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="per-pagination">
                {{ $logs->links() }}
            </div>
        </div> --}}
    
@endsection
