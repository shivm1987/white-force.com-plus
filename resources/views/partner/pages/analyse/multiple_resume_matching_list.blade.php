@extends('partner_master.master')
@section('title', 'Resume Matching')
@section('content')

    {{-- ======================================================================
        RESUME MATCHING  —  OPENUP WHITE THEME
        - palette: primary #3F3EED, teal #33B89F, amber #F6A609, navy #083A5E,
          danger #FF4C61. Font: Space Grotesk.
        - Serial number is now PAGINATION-AWARE (continues past 15).
        - All logic preserved: status branches (0-5), View Result action,
          pagination links, master.404 empty state, session('model') loader
          carousel + closeLoader(). #example table id kept.
    ======================================================================= --}}

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap">

    <style>
        :root {
            --op-primary: #3F3EED;
            --op-teal: #33B89F;
            --op-amber: #F6A609;
            --op-navy: #083A5E;
            --op-body: #5A6574;
            --op-border: #E8E8FA;
            --op-soft: #F7F7FF;
            --op-success: #3EB75E;
            --op-danger: #FF4C61;
            --op-radius: 16px;
            --op-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
        }

        .op-rm,
        .op-rm * {
            font-family: "Space Grotesk", sans-serif !important;
        }

        .op-rm {
            padding-top: 5.5rem;
            color: var(--op-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
            min-height: 100%;
        }

        .op-rm h1,
        .op-rm h2,
        .op-rm h3,
        .op-rm h4,
        .op-rm h5 {
            color: var(--op-navy);
            font-weight: 600;
        }

        /* ---------- header card ---------- */
        .op-rm-head {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            padding: 26px 32px;
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            background:
                radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
            box-shadow: 0 24px 48px -28px rgba(63, 62, 237, .8);
        }

        .op-rm-head::after {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, .10) 1px, transparent 1px);
            background-size: 16px 16px;
            opacity: .5;
            mix-blend-mode: overlay;
        }

        .op-rm-head h4 {
            color: #fff;
            margin: 0 0 4px;
            font-size: 22px;
            position: relative;
            z-index: 2;
        }

        .op-rm-head p {
            color: rgba(255, 255, 255, .85);
            margin: 0;
            font-size: 13px;
            position: relative;
            z-index: 2;
        }

        .op-btn-new {
            position: relative;
            z-index: 2;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #fff;
            color: var(--op-primary);
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            transition: .3s;
            border: none;
        }

        .op-btn-new:hover {
            color: var(--op-primary);
            transform: translateY(-2px);
            box-shadow: 0 14px 24px -14px rgba(0, 0, 0, .4);
        }

        .op-btn-new i {
            font-style: normal;
        }

        /* ---------- table card ---------- */
        .op-table-card {
            background: #fff;
            border: 1px solid var(--op-border);
            border-radius: var(--op-radius);
            box-shadow: var(--op-shadow);
            overflow: hidden;
        }

        /* .op-table-scroll { overflow-x: auto; } */
        table#example.op-table {
            width: 100%;
            border-collapse: collapse;
            margin: 0;
        }

        .op-table thead th {
            background: #3736e4;
            color: #fff;
            font-weight: 500;
            font-size: 12.5px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 14px 18px;
            text-align: left;
            white-space: nowrap;
        }

        .op-table tbody td {
            padding: 14px 18px;
            font-size: 14px;
            color: var(--op-navy);
            border-bottom: 1px solid #eef0f7;
            font-weight: 400;
            vertical-align: middle;
        }

        .op-table tbody tr {
            transition: background .2s;
        }

        .op-table tbody tr:hover {
            background: var(--op-soft);
        }

        .op-table tbody tr:last-child td {
            border-bottom: none;
        }

        .op-sno {
            color: var(--op-body);
            font-weight: 600;
        }

        .op-name {
            font-weight: 600;
            color: var(--op-navy);
        }

        .op-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .op-pill-count {
            background: rgba(51, 184, 159, .14);
            color: #1f8e78;
        }

        .op-pill-success {
            background: rgba(62, 183, 94, .14);
            color: var(--op-success);
        }

        .op-pill-warning {
            background: rgba(246, 166, 9, .16);
            color: #c98605;
        }

        .op-pill-info {
            background: rgba(51, 184, 159, .14);
            color: #1f8e78;
        }

        .op-pill-danger {
            background: rgba(255, 76, 97, .14);
            color: var(--op-danger);
        }

        .op-pill-secondary {
            background: #eef0f7;
            color: #6b7787;
        }

        .op-pill-primary {
            background: rgba(63, 62, 237, .12);
            color: var(--op-primary);
        }

        .op-act {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            transition: .25s;
            background: rgba(63, 62, 237, .1);
            color: var(--op-primary);
            border: 1px solid transparent;
        }

        .op-act:hover {
            background: var(--op-primary);
            color: #fff;
        }

        .op-dash-cell {
            color: #b9c1cc;
        }

        /* ---------- pagination ---------- */
        .op-pagination {
            padding: 16px 18px;
        }

        .op-pagination .pagination {
            margin: 0;
            gap: 6px;
            display: flex;
            flex-wrap: wrap;
        }

        .op-pagination .page-item .page-link {
            border: 1px solid var(--op-border);
            color: var(--op-navy);
            border-radius: 8px !important;
            min-width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 500;
            background: #fff;
            box-shadow: none;
        }

        .op-pagination .page-item.active .page-link {
            background: var(--op-primary);
            border-color: var(--op-primary);
            color: #fff;
        }

        .op-pagination .page-item .page-link:hover {
            background: var(--op-soft);
            color: var(--op-primary);
        }

        .op-pagination .page-item.disabled .page-link {
            color: #c2c9d4;
            background: #fafbff;
        }

        /* ---------- loader modal (session('model')) ---------- */
        .op-loader-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(8, 58, 94, .35);
            backdrop-filter: blur(3px);
            z-index: 998;
        }

        .click {
            height: auto;
            min-height: 430px;
            border: 1px solid var(--op-border);
            border-radius: 18px;
            width: 90%;
            max-width: 560px;
            background: #fff;
            box-shadow: 0 30px 70px -30px rgba(8, 58, 94, .6);
            z-index: 999;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            padding: 16px 18px;
        }

        .click .fa-xmark {
            position: absolute;
            top: 14px;
            right: 16px;
            cursor: pointer;
            font-size: 20px;
            color: var(--op-body);
            z-index: 5;
        }

        .up {
            color: var(--op-navy);
            padding: 0.5rem;
            border-radius: 8px;
            text-align: center;
            font-size: 21px;
            font-weight: 600;
            margin: 24px auto 8px;
            width: 80%;
        }

        .gif {
            text-align: center;
        }

        .gif img {
            max-height: 15rem;
            left: 0 !important;
            position: static !important;
            margin: 0 auto;
        }

        #star {
            background-color: rgba(246, 166, 9, .28);
            border: 1px solid var(--op-border);
            border-radius: 8px;
            height: 40px;
            width: 40px;
        }
    </style>


    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $cls)
        @if (session($key))
            <div class="alert alert-{{ $cls }}">{{ session($key) }}</div>
        @endif
    @endforeach
    <div class="content-body op-rm">
        <div class="container-fluid">

            {{-- ============ HEADER ============ --}}
            <div class="op-rm-head">
                <div>
                    <h4>Resume Matching Request</h4>
                    <p>Track and review your bulk resume matching requests.</p>
                </div>
                <a href="{{ url('multiple_resume_matching') }}" class="op-btn-new">
                    <i>＋</i> New Matching Request
                </a>
            </div>

            @if (count($matching_requests))
                {{-- ============ TABLE ============ --}}
                <div class="op-table-card">
                    <div class="op-table-scroll">
                        <table id="example" class="op-table">
                            <thead>
                                <tr>
                                    <th scope="col">S.No</th>
                                    <th scope="col">Request Name</th>
                                    <th scope="col">Resume Count</th>
                                    <th scope="col">Created By</th>
                                    <th scope="col">Created Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($matching_requests as $item)
                                    @php
                                        // String + purane numeric dono status handle
                                        $statusMap = [
                                            'completed' => ['Completed', 'op-pill-success'],
                                            'processing' => ['Processing', 'op-pill-info'],
                                            'pending' => ['Pending', 'op-pill-warning'],
                                            'failed' => ['Failed', 'op-pill-danger'],
                                            '1' => ['Completed', 'op-pill-success'],
                                            '0' => ['Pending', 'op-pill-warning'],
                                            '2' => ['In Queue', 'op-pill-info'],
                                            '3' => ['Failed', 'op-pill-danger'],
                                            '4' => ['Time Out', 'op-pill-secondary'],
                                            '5' => ['Gateway Error', 'op-pill-primary'],
                                        ];
                                        [$statusLabel, $statusClass] = $statusMap[(string) $item->status] ?? [
                                            ucfirst((string) $item->status) ?: 'Unknown',
                                            'op-pill-secondary',
                                        ];
                                        $isDone = in_array((string) $item->status, ['completed', '1']);
                                        $isRunning = in_array((string) $item->status, [
                                            'pending',
                                            'processing',
                                            '0',
                                            '2',
                                        ]);
                                        $count = $item->requested_resume_count ?? $item->resume_count;
                                    @endphp
                                    <tr role="row">
                                        <td class="op-sno">{{ $matching_requests->firstItem() + $loop->index }}.</td>
                                        <td class="op-name">{{ $item->name }}</td>
                                        <td><span class="op-pill op-pill-count">{{ $count ?: '—' }}</span></td>
                                        <td>{{ $item->createdUser->name ?? '—' }}</td>
                                        <td>{{ date('M d, Y', strtotime($item->created_at)) }}</td>
                                        <td>
                                            <span class="op-pill {{ $statusClass }}"
                                                @if ($item->error_message) title="{{ $item->error_message }}" @endif>
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td>
                                            @if ($isDone)
                                                <a href="{{ url('partner/multiple_resume_matching/view_analysed_result/' . $item->id) }}"
                                                    target="_blank" class="op-act">View Result</a>
                                            @elseif ($isRunning)
                                                <a href="{{ url('partner/multiple_resume_matching/refresh/' . $item->id) }}"
                                                    class="op-act">Check Status</a>
                                            @else
                                                <span class="op-dash-cell">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="op-pagination pagination-gutter" style="background:none;">
                        {{ $matching_requests->appends(request()->except('page'))->links() }}
                    </div>
                </div>
            @else
                <div class="op-table-card">
                    @include('master.404')
                </div>
            @endif

            {{-- ============ PROCESSING LOADER ============ --}}
            @if (session('model'))
                <div class="op-loader-backdrop"></div>
                <div class="click" id="viewLoader">
                    <i class="fa-solid fa-xmark" style="cursor:pointer;" onclick="closeLoader()"></i>
                    <div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <h2 class="up">Server is working on your request</h2>
                                <div class="gif">
                                    <img src="https://media1.giphy.com/media/3o7btQ0NH6Kl8CxCfK/giphy.gif?cid=6c09b952v30fwzmsv1yy5az6nkb73r8d8rnmcj0epze4h9nd&ep=v1_internal_gif_by_id&rid=giphy.gif&ct=g"
                                        alt="" />
                                </div>
                            </div>
                            <div class="carousel-item">
                                <h2 class="up">Your request is processing in queue</h2>
                                <div class="gif">
                                    <img src="https://cdn.dribbble.com/users/4874/screenshots/1776423/inboxiconanimation_30.gif"
                                        alt="" />
                                </div>
                            </div>
                            <div class="carousel-item">
                                <h2 class="up">Till then you can continue your work</h2>
                                <div class="gif">
                                    <img src="https://user-images.githubusercontent.com/69011963/137184767-79a13ec7-1bb3-4341-a6da-3a149c9c159a.gif"
                                        alt="" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>

    <script>
        function closeLoader() {
            location.reload();
        }
    </script>

@endsection
