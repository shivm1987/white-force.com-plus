@extends('partner_master.master')
@section('title', 'Franchise Users Report')
@section('content')
    <style>
        .fur-wrap {
            padding: 70px 11px 0 90px;
        }

        .fur-hero {
            position: relative;
            overflow: hidden;
            padding: 30px 32px;
            border-radius: 20px;
            color: #fff;
            background: linear-gradient(135deg, #06b6d4 0%, #2563eb 55%, #7c3aed 100%);
            box-shadow: 0 18px 40px rgba(37, 99, 235, .28);
        }

        .fur-hero::after {
            content: "";
            position: absolute;
            right: -60px;
            top: -60px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .12);
        }

        .fur-hero h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            color: #fff;
        }

        .fur-hero p {
            margin: 6px 0 0;
            opacity: .9;
            max-width: 760px;
        }

        .fur-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-top: -22px;
            padding: 0 16px;
            position: relative;
            z-index: 2;
        }

        .fur-tile {
            display: block;
            padding: 18px 20px;
            border-radius: 16px;
            background: #fff;
            border-top: 4px solid;
            box-shadow: 0 12px 30px rgba(15, 23, 42, .1);
            text-decoration: none !important;
            transition: transform .18s ease;
        }

        .fur-tile:hover {
            transform: translateY(-3px);
        }

        .fur-tile span {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .fur-tile small {
            display: block;
            font-size: 11.5px;
            color: #94a3b8;
            margin-top: 2px;
        }

        .fur-tile strong {
            display: block;
            margin-top: 6px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .fur-tile.total {
            border-color: #2563eb;
        }

        .fur-tile.active {
            border-color: #10b981;
        }

        .fur-tile.inactive {
            border-color: #f59e0b;
        }

        .fur-tile.deactive {
            border-color: #ef4444;
        }

        .fur-tile.non_active {
            border-color: #64748b;
        }

        .fur-card {
            margin-top: 22px;
            padding: 20px;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(15, 23, 42, .08);
        }

        .fur-filters {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
            gap: 14px;
            align-items: end;
        }

        .fur-filters label {
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
        }

        .fur-filters input,
        .fur-filters select {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
        }

        .fur-btns {
            display: flex;
            gap: 10px;
        }

        .fur-btn {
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

        .fur-btn.reset {
            background: #e2e8f0;
            color: #334155;
        }

        .fur-btn:hover {
            color: #fff;
            opacity: .92;
            text-decoration: none;
        }

        .fur-btn.reset:hover {
            color: #334155;
        }

        .fur-table-wrap {
            overflow-x: auto;
        }

        .fur-table {
            width: 100%;
            min-width: 1050px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .fur-table th {
            padding: 13px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
        }

        .fur-table th:first-child {
            border-radius: 12px 0 0 0;
        }

        .fur-table th:last-child {
            border-radius: 0 12px 0 0;
        }

        .fur-table td {
            padding: 13px 14px;
            font-size: 14px;
            color: #334155;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .fur-table tr:hover td {
            background: #f0f9ff;
        }

        .fur-person {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 180px;
        }

        .fur-av {
            flex: none;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            color: #fff;
            font-weight: 800;
            background: linear-gradient(135deg, #06b6d4, #2563eb);
        }

        .fur-name {
            font-weight: 700;
            color: #0f172a;
        }

        .fur-sub {
            font-size: 12px;
            color: #94a3b8;
        }

        .fur-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .fur-badge::before {
            content: '';
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: currentColor;
        }

        .fur-badge.active,
        .fur-badge.working {
            background: #d1fae5;
            color: #047857;
        }

        .fur-badge.inactive {
            background: #fef3c7;
            color: #b45309;
        }

        .fur-badge.deactive {
            background: #fee2e2;
            color: #b91c1c;
        }

        .fur-badge.non_active {
            background: #e2e8f0;
            color: #475569;
        }

        .fur-empty {
            padding: 40px;
            text-align: center;
            color: #94a3b8;
        }

        .fur-pagination {
            margin-top: 18px;
        }
    </style>

    @php
        $labels = [
            'active' => 'Active',
            'inactive' => 'Inactive',
            'deactive' => 'Deactive',
            'non_active' => 'Non-active',
        ];
    @endphp

    <div class="fur-wrap">
        <div class="fur-hero">
            <h2>Franchise Users Report</h2>
            <p>Active = account on · Non-active = account off · Inactive / Deactive = active accounts with no batch
                header work (pipelines) for 3–6 months / 6+ months or never.
                @if ($fromDate || $toDate)
                    <br>{{ $dateBy === 'last_active' ? 'Last activity' : 'Joined' }}:
                    {{ $fromDate ? date('d M Y', strtotime($fromDate)) : 'start' }} to
                    {{ $toDate ? date('d M Y', strtotime($toDate)) : 'today' }}
                @endif
            </p>
        </div>

        <div class="fur-stats">
            <a class="fur-tile total" href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}">
                <span>Total Users</span><strong>{{ number_format((int) $stats->total) }}</strong>
            </a>
            <a class="fur-tile active" href="{{ request()->fullUrlWithQuery(['status' => 'active', 'page' => null]) }}">
                <span>Active</span><small>worked in last 3 months</small>
                <strong>{{ number_format((int) $stats->active) }}</strong>
            </a>
            <a class="fur-tile inactive" href="{{ request()->fullUrlWithQuery(['status' => 'inactive', 'page' => null]) }}">
                <span>Inactive</span><small>no work 3–6 months</small>
                <strong>{{ number_format((int) $stats->inactive) }}</strong>
            </a>
            <a class="fur-tile deactive" href="{{ request()->fullUrlWithQuery(['status' => 'deactive', 'page' => null]) }}">
                <span>Deactive</span><small>no work 6+ months</small>
                <strong>{{ number_format((int) $stats->deactive) }}</strong>
            </a>
            <a class="fur-tile non_active"
                href="{{ request()->fullUrlWithQuery(['status' => 'non_active', 'page' => null]) }}">
                <span>Non-active</span><small>account is_active = 0</small>
                <strong>{{ number_format((int) $stats->non_active) }}</strong>
            </a>
        </div>

        <div class="fur-card">
            <form method="GET" action="{{ route('franchise.user.report') }}" class="fur-filters">
                <div>
                    <label>Date On</label>
                    <select name="date_by">
                        <option value="created_at" @selected($dateBy === 'created_at')>Joined date</option>
                        <option value="last_work" @selected($dateBy === 'last_work')>Last work date</option>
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
                        @foreach ($labels as $val => $label)
                            <option value="{{ $val }}" @selected(request('status') === $val)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label>Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Name, email or contact">
                </div>
                <div class="fur-btns">
                    <button type="submit" class="fur-btn">Filter</button>
                    <a href="{{ route('franchise.user.report') }}" class="fur-btn reset">Reset</a>
                </div>
            </form>
        </div>

        <div class="fur-card">
            <div class="fur-table-wrap">
                <table class="fur-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Designation</th>
                            <th>Work</th>
                            <th>Last Work Date</th>
                            <th>Idle</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $u)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}.</td>
                                <td>
                                    <div class="fur-person">
                                        <span class="fur-av">{{ strtoupper(mb_substr($u->name ?: '?', 0, 1)) }}</span>
                                        <div>
                                            <div class="fur-name">{{ $u->name ?: 'Unnamed' }}</div>
                                            <div class="fur-sub">ID: {{ $u->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $u->email }}</td>
                                <td>{{ $u->contact ?: '—' }}</td>
                                <td>{{ $u->designation ?: '—' }}</td>
                                <td>
                                    @if ($u->work_status)
                                        <span
                                            class="fur-badge {{ $u->work_status }}">{{ $u->work_status === 'Active' ? 'Active' : $labels[$u->work_status] }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $u->last_work_date ? date('d M Y', strtotime($u->last_work_date)) : 'Never' }}</td>
                                <td>{{ $u->idle_days === null ? '—' : $u->idle_days . ($u->idle_days === 1 ? ' day' : ' days') }}
                                </td>
                                <td>{{ $u->created_at ? date('d M Y', strtotime($u->created_at)) : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="fur-empty">No users found for the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="fur-pagination">
                {{ $users->links() }}
            </div>
        </div>
    </div>
@endsection
