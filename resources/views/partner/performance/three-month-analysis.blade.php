@extends('partner_master.master')
@section('title', '3 Month Analysis')
@section('content')
    <style>
        .tma-wrap {
            padding: 90px 140px;
            background: #f1f4fb;
            min-height: 100vh;
        }

        /* Header */
        .tma-title {
            font-size: 19px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 2px;
        }

        .tma-sub {
            font-size: 12.5px;
            color: #6b7280;
            margin: 0;
        }

        /* Card */
        .tma-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, .05);
            overflow: hidden;
        }

        /* Card header */
        .tma-card-hdr {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 13px 20px;
            background: linear-gradient(135deg, #f5f3ff 0%, #faf8ff 100%);
            border-bottom: 1.5px solid #ede9fe;
        }

        .tma-hdr-left {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }

        .tma-hdr-ico {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #ede9fe;
            color: #7c3aed;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
        }

        .tma-badge {
            display: inline-block;
            border-radius: 6px;
            padding: 3px 11px;
            font-size: 12px;
            font-weight: 700;
            background: #ede9fe;
            color: #7c3aed;
        }

        /* Table wrapper — horizontal scroll */
        .tma-table-wrap {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Table */
        .tma-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px;
        }

        /* thead row 1 — month group headers */
        .tma-table thead tr.row1 {
            background: #f8faff;
            border-bottom: 1px solid #e9ecf5;
        }

        .tma-table thead tr.row1 th {
            padding: 11px 14px;
            font-size: 12px;
            font-weight: 700;
            color: #374151;
            border: none;
            white-space: nowrap;
            text-align: center;
        }

        .tma-table thead tr.row1 th.franchise-th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #9ca3af;
            vertical-align: middle;
            min-width: 200px;
        }

        .tma-table thead tr.row1 th.month-th {
            border-left: 2px solid #e9ecf5;
            background: #f0f4ff;
            color: #4338ca;
            border-radius: 0;
        }

        .tma-table thead tr.row1 th.total-th {
            border-left: 2px solid #e9ecf5;
            background: #f0fdf4;
            color: #059669;
        }

        /* thead row 2 — Pos/Join sub-headers */
        .tma-table thead tr.row2 {
            background: #f9fafb;
            border-bottom: 2px solid #e9ecf5;
        }

        .tma-table thead tr.row2 th {
            padding: 6px 14px;
            font-size: 10.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            border: none;
            text-align: center;
            white-space: nowrap;
        }

        .tma-table thead tr.row2 th.pos-sub {
            color: #4f46e5;
            border-left: 2px solid #e9ecf5;
        }

        .tma-table thead tr.row2 th.join-sub {
            color: #059669;
        }

        .tma-table thead tr.row2 th.tot-pos {
            color: #4f46e5;
            border-left: 2px solid #e9ecf5;
        }

        .tma-table thead tr.row2 th.tot-join {
            color: #059669;
        }

        /* tbody */
        .tma-table tbody tr {
            border-bottom: 1px solid #f3f4f6;
            transition: background .12s;
        }

        .tma-table tbody tr:last-child {
            border-bottom: none;
        }

        .tma-table tbody tr:hover {
            background: #f8faff;
        }

        .tma-table tbody td {
            padding: 11px 14px;
            vertical-align: middle;
            border: none;
        }

        .tma-table tbody td.month-sep {
            border-left: 2px solid #f0f0f5;
        }

        .tma-table tbody td.total-sep {
            border-left: 2px solid #e9ecf5;
            background: #fafbff;
        }

        /* Franchise name cell */
        .tma-name-cell {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        /* Rank */
        .tma-rank {
            display: inline-flex;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .tma-rank.r1 {
            background: #fef9c3;
            color: #78350f;
            box-shadow: 0 0 0 2px #fde68a;
        }

        .tma-rank.r2 {
            background: #f1f5f9;
            color: #475569;
            box-shadow: 0 0 0 2px #cbd5e1;
        }

        .tma-rank.r3 {
            background: #fef3c7;
            color: #92400e;
            box-shadow: 0 0 0 2px #fcd34d;
        }

        .tma-rank.rn {
            background: transparent;
            color: #9ca3af;
            font-size: 12px;
            box-shadow: none;
            width: auto;
            height: auto;
        }

        /* Avatar */
        .tma-av {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 12px;
            flex-shrink: 0;
        }

        .tma-av.gld {
            background: #fef9c3;
            color: #b45309;
        }

        .tma-av.ind {
            background: #eef2ff;
            color: #4f46e5;
        }

        /* Number cells */
        .tma-num {
            font-size: 13.5px;
            display: block;
            text-align: center;
        }

        .tma-num.pos-val {
            font-weight: 700;
            color: #4338ca;
        }

        .tma-num.join-val {
            font-weight: 700;
            color: #059669;
        }

        .tma-num.zero {
            font-weight: 400;
            color: #d1d5db;
        }

        /* Total pills */
        .tma-pill {
            display: inline-block;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .tma-pill.blue {
            background: #eef2ff;
            color: #4338ca;
        }

        .tma-pill.green {
            background: #ecfdf5;
            color: #059669;
        }

        /* Empty */
        .tma-empty {
            text-align: center;
            padding: 52px 20px;
            color: #9ca3af;
        }

        .tma-empty i {
            font-size: 38px;
            display: block;
            margin-bottom: 10px;
            opacity: .3;
        }

        .tma-empty p {
            font-size: 13.5px;
            margin: 0;
        }

        @media(max-width: 768px) {
            .tma-wrap {
                padding: 14px 12px;
            }
        }
    </style>

    <div class="tma-wrap">

        {{-- Header --}}
        <div style="margin-bottom:22px">
            <h4 class="tma-title">
                <i class="fa-solid fa-calendar-days" style="color:#7c3aed;margin-right:8px"></i>3 Month Analysis
            </h4>
            <p class="tma-sub">Franchise performance &mdash;
                @foreach ($monthLabels as $idx => $label)
                    {{ $label }}{{ !$loop->last ? ' · ' : '' }}
                @endforeach
            </p>
        </div>

        {{-- Main Card --}}
        <div class="tma-card">
            <div class="tma-card-hdr">
                <div class="tma-hdr-left">
                    <div class="tma-hdr-ico"><i class="fa-solid fa-chart-bar"></i></div>
                    Franchise Wise Breakdown
                </div>
                <span class="tma-badge">{{ $analysis->count() }} franchises</span>
            </div>

            <div class="tma-table-wrap">
                <table class="tma-table">
                    <thead>
                        {{-- Row 1: Month group labels --}}
                        <tr class="row1">
                            <th class="franchise-th" rowspan="2" style="vertical-align:middle">Franchise</th>
                            @foreach ($monthLabels as $label)
                                <th class="month-th" colspan="2">{{ $label }}</th>
                            @endforeach
                            <th class="total-th" colspan="2">Total</th>
                        </tr>
                        {{-- Row 2: Pos / Join sub-labels --}}
                        <tr class="row2">
                            @foreach ($monthLabels as $label)
                                <th class="pos-sub">Pos</th>
                                <th class="join-sub">Join</th>
                            @endforeach
                            <th class="tot-pos">Pos</th>
                            <th class="tot-join">Join</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($analysis as $i => $row)
                            <tr>
                                {{-- Franchise name --}}
                                <td>
                                    <div class="tma-name-cell">
                                        @if ($i === 0)
                                            <span class="tma-rank r1">1</span>
                                        @elseif($i === 1)
                                            <span class="tma-rank r2">2</span>
                                        @elseif($i === 2)
                                            <span class="tma-rank r3">3</span>
                                        @else<span class="tma-rank rn">{{ $i + 1 }}</span>
                                        @endif
                                        <div class="tma-av {{ $i < 3 ? 'gld' : 'ind' }}">
                                            {{ strtoupper(substr($row['franchise']->name, 0, 1)) }}
                                        </div>
                                        <span style="font-weight:600;font-size:13px;color:#111827">
                                            {{ $row['franchise']->name }}
                                        </span>
                                    </div>
                                </td>

                                {{-- Monthly data --}}
                                @foreach ($row['monthly'] as $md)
                                    <td class="month-sep" style="text-align:center">
                                        @if ($md['positions'] > 0)
                                            <span class="tma-num pos-val">{{ $md['positions'] }}</span>
                                        @else
                                            <span class="tma-num zero">–</span>
                                        @endif
                                    </td>
                                    <td style="text-align:center">
                                        @if ($md['joined'] > 0)
                                            <span class="tma-num join-val">{{ $md['joined'] }}</span>
                                        @else
                                            <span class="tma-num zero">–</span>
                                        @endif
                                    </td>
                                @endforeach

                                {{-- Totals --}}
                                <td class="total-sep" style="text-align:center">
                                    <span class="tma-pill blue">{{ $row['total_pos'] }}</span>
                                </td>
                                <td class="total-sep" style="text-align:center">
                                    <span class="tma-pill green">{{ $row['total_join'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="99">
                                    <div class="tma-empty">
                                        <i class="fa-solid fa-chart-simple"></i>
                                        <p>No franchise data found for last 3 months.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
@endsection
