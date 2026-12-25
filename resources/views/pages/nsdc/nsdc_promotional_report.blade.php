@extends('master.master')
@section('title', 'Nsdc Enquiry List')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap">

    <style>
        .content-body {
            margin-right: 20px;
            min-height: max-content !important;
        }

        [data-sidebar-style="full"][data-layout="vertical"] .menu-toggle .content-body {
            margin-left: 7rem;
        }

        [data-header-position="fixed"] .content-body {
            margin-top: 4.5rem;
            padding-top: 0;
        }

        .pr-root {
            --p: #3F3EED;
            --p2: #6b6bff;
            --teal: #1f9e86;
            --amber: #F6A609;
            --red: #FF4C61;
            --bg: #f4f5fb;
            --card: #fff;
            --card2: #f6f7fd;
            --head: #1c1f2e;
            --text: #2b2e3f;
            --body: #6a7180;
            --bd: #e4e6f3;
            --sh: 0 1px 2px rgba(20, 25, 50, .04), 0 18px 40px -28px rgba(20, 25, 50, .35);
            background: var(--bg);
            font-family: "Poppins", sans-serif;
            color: var(--body);
        }

        html[data-theme="dark"] .pr-root,
        [data-theme-version="dark"] .pr-root {
            --bg: #0d111a;
            --card: #151A24;
            --card2: #1b2230;
            --head: #e8edf7;
            --text: #e8edf7;
            --body: #9aa6bb;
            --bd: #262c3c;
        }

        .pr-root h2,
        .pr-root h3,
        .pr-root b {
            font-family: "Space Grotesk", sans-serif;
        }

        .pr-wrap {
            max-width: 1360px;
            margin: 0 auto;
            padding: 22px clamp(14px, 2.2vw, 40px) 46px;
        }

        .pr-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 28px 34px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6, #3F3EED 60%, #6a6aff);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .65);
        }

        .pr-hero::after {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .55;
        }

        .pr-hero-in {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .pr-hero-ic {
            width: 58px;
            height: 58px;
            border-radius: 17px;
            background: rgba(255, 255, 255, .18);
            border: 1.5px solid rgba(255, 255, 255, .38);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #fff;
        }

        .pr-hero h2 {
            color: #fff;
            margin: 0;
            font-size: 25px;
            font-weight: 700;
        }

        .pr-hero p {
            color: rgba(255, 255, 255, .88);
            margin: 4px 0 0;
            font-size: 13px;
        }

        .pr-hero a.pr-back {
            position: relative;
            z-index: 2;
            color: #fff;
            border: 1px solid rgba(255, 255, 255, .4);
            background: rgba(255, 255, 255, .14);
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .pr-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .pr-tile {
            position: relative;
            overflow: hidden;
            background: var(--card);
            border: 1px solid var(--bd);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: var(--sh);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .pr-tile::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 5px;
            background: var(--c);
        }

        .pr-tile .ic {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
            background: var(--c);
            box-shadow: 0 12px 20px -12px var(--c);
        }

        .pr-tile b {
            display: block;
            font-size: 26px;
            line-height: 1.1;
            color: var(--head);
        }

        .pr-tile span {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .pr-card {
            background: var(--card);
            border: 1px solid var(--bd);
            border-radius: 20px;
            box-shadow: var(--sh);
            overflow: hidden;
        }

        .pr-card::before {
            content: "";
            display: block;
            height: 4px;
            background: linear-gradient(90deg, var(--p), var(--teal), var(--amber));
        }

        .pr-filter {
            display: grid;
            grid-template-columns: 1.6fr repeat(5, 1fr) auto;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px dashed var(--bd);
            align-items: end;
        }

        .pr-filter label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--head);
            margin: 0 0 6px;
        }

        .pr-filter input,
        .pr-filter select {
            width: 100%;
            height: 42px;
            border: 1px solid var(--bd);
            border-radius: 12px;
            padding: 0 12px;
            background: var(--card);
            color: var(--text);
            font-size: 13px;
            outline: none;
        }

        .pr-filter input:focus,
        .pr-filter select:focus {
            border-color: var(--p);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .15);
        }

        .pr-btn {
            height: 42px;
            padding: 0 20px;
            border: 0;
            border-radius: 12px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            background: linear-gradient(135deg, var(--p), var(--p2));
            box-shadow: 0 14px 24px -14px rgba(63, 62, 237, .95);
        }

        .pr-reset {
            display: inline-flex;
            align-items: center;
            height: 42px;
            padding: 0 14px;
            border-radius: 12px;
            border: 1px solid var(--bd);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            background: var(--card2);
        }

        .pr-tabs {
            display: flex;
            gap: 8px;
            padding: 14px 22px 0;
            flex-wrap: wrap;
        }

        .pr-tab {
            padding: 7px 16px;
            border-radius: 999px;
            border: 1px solid var(--bd);
            background: var(--card);
            color: var(--text);
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
        }

        .pr-tab.on {
            background: var(--p);
            border-color: var(--p);
            color: #fff;
        }

        .pr-tablewrap {
            overflow: auto;
            margin-top: 14px;
            border-top: 1px solid var(--bd);
        }

        .pr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin: 0;
        }

        .pr-table th {
            position: sticky;
            top: 0;
            padding: 12px 16px;
            background: var(--card2);
            border-bottom: 1px solid var(--bd);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: var(--body);
            text-align: left;
            white-space: nowrap;
        }

        .pr-table td {
            padding: 13px 16px;
            border-bottom: 1px solid var(--bd);
            font-size: 13px;
            color: var(--text);
            vertical-align: middle;
            background: var(--card);
        }

        .pr-table tbody tr:hover td {
            background: var(--card2);
        }

        .pr-name {
            font-weight: 600;
            color: var(--head);
        }

        .pr-sub {
            font-size: 11.5px;
            color: var(--body);
        }

        .pr-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pr-pill.sent {
            color: #1c7d3f;
            background: rgba(47, 170, 87, .13);
            border: 1px solid rgba(47, 170, 87, .35);
        }

        .pr-pill.no {
            color: #b4720a;
            background: rgba(246, 166, 9, .13);
            border: 1px solid rgba(246, 166, 9, .38);
        }

        .pr-pill.st {
            color: var(--p);
            background: rgba(63, 62, 237, .09);
            border: 1px solid rgba(63, 62, 237, .25);
        }

        .pr-empty {
            padding: 50px 20px;
            text-align: center;
            color: var(--body);
        }

        .pr-empty i {
            display: block;
            font-size: 30px;
            color: var(--p);
            margin-bottom: 10px;
        }

        .pr-foot {
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12px;
        }

        @media (max-width:1100px) {
            .pr-filter {
                grid-template-columns: repeat(2, 1fr);
            }

            .pr-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width:560px) {
            .pr-stats {
                grid-template-columns: 1fr;
            }

            .pr-filter {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="content-body pr-root">
        <div class="pr-wrap">

            <div class="pr-hero">
                <div class="pr-hero-in">
                    <div class="pr-hero-ic"><i class="fa-brands fa-whatsapp"></i></div>
                    <div>
                        <h2>Promotional Message Report</h2>
                        <p>Track which NSDC enquiries have received the WhatsApp promotional message.</p>
                    </div>
                </div>
            </div>

            <div class="pr-stats">
                <div class="pr-tile" style="--c:#3F3EED"><span class="ic"><i class="fa-solid fa-users"></i></span>
                    <div><b>{{ number_format($stats['total']) }}</b><span>Total enquiries</span></div>
                </div>
                <div class="pr-tile" style="--c:#2faa57"><span class="ic"><i class="fa-solid fa-paper-plane"></i></span>
                    <div><b>{{ number_format($stats['sent']) }}</b><span>Message sent</span></div>
                </div>
                <div class="pr-tile" style="--c:#F6A609"><span class="ic"><i
                            class="fa-solid fa-hourglass-half"></i></span>
                    <div><b>{{ number_format($stats['pending']) }}</b><span>Not sent yet</span></div>
                </div>
                <div class="pr-tile" style="--c:#1f9e86"><span class="ic"><i
                            class="fa-solid fa-calendar-day"></i></span>
                    <div><b>{{ number_format($stats['today']) }}</b><span>Sent today</span></div>
                </div>
            </div>

            <div class="pr-card">
                <div class="pr-tabs">
                    @php $qs = request()->except('sent', 'page'); @endphp
                    <a class="pr-tab {{ $sent === '1' ? 'on' : '' }}"
                        href="{{ url()->current() }}?{{ http_build_query($qs + ['sent' => '1']) }}"><i
                            class="fa-solid fa-check"></i> Sent</a>
                    <a class="pr-tab {{ $sent === '0' ? 'on' : '' }}"
                        href="{{ url()->current() }}?{{ http_build_query($qs + ['sent' => '0']) }}"><i
                            class="fa-regular fa-clock"></i> Not Sent</a>
                    <a class="pr-tab {{ $sent === 'all' ? 'on' : '' }}"
                        href="{{ url()->current() }}?{{ http_build_query($qs + ['sent' => 'all']) }}"><i
                            class="fa-solid fa-list"></i> All</a>
                </div>

                <form method="GET" action="{{ url()->current() }}" class="pr-filter">
                    <input type="hidden" name="sent" value="{{ $sent }}">
                    <div><label>Search</label><input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Name, contact or email"></div>
                    <div><label>Course</label>
                        <select name="course">
                            <option value="">All courses</option>
                            @foreach ($courses as $c)
                                <option value="{{ $c }}" {{ request('course') === $c ? 'selected' : '' }}>
                                    {{ $c }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label>Status</label>
                        <select name="status">
                            <option value="all">All</option>
                            @foreach ($statusLabels as $k => $v)
                                <option value="{{ $k }}"
                                    {{ (string) request('status') === (string) $k ? 'selected' : '' }}>{{ $v }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div><label>Sent from</label><input type="date" name="from" value="{{ request('from') }}"></div>
                    <div><label>Sent to</label><input type="date" name="to" value="{{ request('to') }}"></div>
                    <div></div>
                    <div style="display:flex; gap:8px;">
                        <button class="pr-btn" type="submit"><i class="fa-solid fa-filter"></i> Apply</button>
                        <a class="pr-reset" href="{{ url()->current() }}">Reset</a>
                    </div>
                </form>

                <div class="pr-tablewrap">
                    <table class="pr-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Candidate</th>
                                <th>Contact</th>
                                <th>Course</th>
                                <th>Education</th>
                                <th>Status</th>
                                <th>Promotional</th>
                                <th>Sent On</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rows as $i => $r)
                                <tr>
                                    <td>{{ $rows->firstItem() + $i }}</td>
                                    <td>
                                        <div class="pr-name">{{ $r->name }}</div>
                                        <div class="pr-sub">{{ $r->email ?: '—' }}</div>
                                    </td>
                                    <td>{{ $r->contact }}</td>
                                    <td>{{ $r->course ?: '—' }}</td>
                                    <td>{{ $r->education ?: '—' }}</td>
                                    <td><span
                                            class="pr-pill st">{{ $statusLabels[$r->status] ?? 'Status ' . $r->status }}</span>
                                    </td>
                                    <td>
                                        @if ($r->is_pramossional == 1)
                                            <span class="pr-pill sent"><i class="fa-solid fa-circle-check"></i> Sent</span>
                                        @else
                                            <span class="pr-pill no"><i class="fa-regular fa-clock"></i> Not sent</span>
                                        @endif
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="pr-empty"><i class="fa-regular fa-paper-plane"></i>No records found for
                                            the selected filters.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pr-foot">
                    <span>Showing {{ $rows->firstItem() ?? 0 }}–{{ $rows->lastItem() ?? 0 }} of {{ $rows->total() }}
                        records</span>
                    <div>{{ $rows->links() }}</div>
                </div>
            </div>

        </div>
    </div>

@endsection
