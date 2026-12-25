@extends('Master.master')
@section('title', 'Hot Status Report')
@section('content')

    {{-- Styles for this page only (every class starts with hr-) --}}
<style>
        .hr-card { background:#fff; border-radius:15px; box-shadow:2px 0px 15px -5px rgb(156,165,172); margin-bottom:18px; overflow:hidden; font-family:Poppins, sans-serif; }
        .hr-head { display:flex; justify-content:space-between; align-items:center; padding:14px 20px; background:#f2f7fa; border-bottom:1px solid #e4e9ee; }
        .hr-who  { display:flex; align-items:center; gap:12px; }
        .hr-avatar { width:40px; height:40px; border-radius:50%; background:#3d4465; color:#fff; display:flex; align-items:center; justify-content:center; font-weight:600; }
        .hr-title { font-size:14px; color:#383e45; }
        .hr-sub   { font-size:12px; color:#7a7f87; }
        .hr-time  { text-align:right; font-size:13px; color:#383e45; font-weight:500; }
        .hr-time small { display:block; color:#7a7f87; font-weight:400; }
        .hr-table { width:100%; border-collapse:collapse; }
        .hr-table th { font-size:12px; text-transform:uppercase; color:#7a7f87; padding:10px 20px; border-bottom:1px solid #eef0f3; text-align:left; font-weight:600; }
        .hr-table td { padding:10px 20px; font-size:13px; vertical-align:middle; border-bottom:1px solid #f3f4f6; }
        .hr-table tr:last-child td { border-bottom:none; }
        .hr-key-row { background:#fffbea; }
        .hr-tag { background:#f79009; color:#fff; font-size:10px; padding:2px 7px; border-radius:10px; margin-left:6px; font-weight:500; }
        .hr-sno { background:#eef2ff; color:#3d4465; font-size:13px; font-weight:600; padding:4px 10px; border-radius:15px; white-space:nowrap; }
        .hr-dot { font-size:10px; margin-right:6px; }
        .hr-flow { display:inline-flex; align-items:center; gap:8px; background:#fff; border:1px solid #e4e9ee; border-radius:15px; padding:4px 12px; font-size:12px; color:#383e45; font-weight:500; }
        .hr-right { display:flex; align-items:center; gap:15px; }
</style>

    {{-- small helper: gives the dot colour of a status id --}}
    @php
        $dot = function ($id) use ($statusColors) {
            return $statusColors[$id] ?? '#667085';
        };
    @endphp

    <div class="content-body" style="background-color: #f2f6ff;">
        <div class="container-fluid" style="background-color: #f6f8fa;">

            {{-- Top bar --}}
            <div class="card m-0 br-10" style="border-radius:15px; border:none; box-shadow:2px 0px 15px -5px rgb(156,165,172); margin-bottom:18px !important;">
                <div class="card-body py-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <i class="fa-solid fa-fire" style="color:#f04438; font-size:1.4rem;"></i>
                        <h3 class="mb-0 font-w600" style="font-size:1.05rem; color:#383e45; padding-left:15px;">
                            Hot Status Report (Hot &rarr; Process / Cold / Hold / Positive, never Break) - Total {{ $rows->total() }} enquiries
                        </h3>
                    </div>
                </div>
            </div>

            {{-- Filters --}}
            <div class="card" style="border-radius:15px; border:none; box-shadow:2px 0px 15px -5px rgb(156,165,172); margin-top:18px;">
                <div class="card-body">
                    <form method="GET" action="{{ url('hot-status-report') }}">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Enquiry</label>
                                <input type="text" name="enquiry" class="form-control"
                                    placeholder="Company name or contact person" value="{{ request('enquiry') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Enquiry Owner (Created By)</label>
                                <select name="owner" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($activeUsers as $u)
                                        <option value="{{ $u->id }}" {{ request('owner') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Moved By</label>
                                <select name="moved_by" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($activeUsers as $u)
                                        <option value="{{ $u->id }}" {{ request('moved_by') == $u->id ? 'selected' : '' }}>
                                            {{ $u->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Moved To (Status)</label>
                                <select name="moved_to" class="form-control">
                                    <option value="">All</option>
                                    @foreach ($movedToOptions as $id => $name)
                                        <option value="{{ $id }}" {{ request('moved_to') == $id ? 'selected' : '' }}>
                                            {{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Moved Date From</label>
                                <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Moved Date To</label>
                                <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 d-flex justify-content-center align-items-center">
                                <button style="width:20%;" class="btn btn-primary btn-block" type="submit">Search</button>
                                <a href="{{ url('hot-status-report') }}" class="btn btn-light" style="margin-left:10px;">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div style="margin-top:18px;"></div>

            {{-- Results: ONE CARD for each enquiry --}}
            @forelse ($rows as $row)
                @php
                    $hist      = $history[$row->id] ?? collect();
                    $moverName = $userNames[$row->moved_by] ?? 'System';
                    $ownerName = $userNames[$row->created_by] ?? 'N/A';
                    $movedAt   = \Carbon\Carbon::parse($row->moved_at);
                    $toName    = $statusNames[$row->moved_status_id] ?? 'Status #' . $row->moved_status_id;
                @endphp

                <div class="hr-card">
                    <div class="hr-head">
                        <div class="hr-who">
                            {{-- S.No keeps counting across pages: page 1 = 1..15, page 2 = 16..30 --}}
                            <span class="hr-sno">S.No {{ $rows->firstItem() + $loop->index }}</span>
                            <div class="hr-avatar">{{ strtoupper(substr($moverName, 0, 1)) }}</div>
                            <div>
                                <div class="hr-title">
                                    <strong>{{ $row->company_name ?? 'N/A' }}</strong>
                                    &nbsp;
                                    <span class="hr-flow">
                                        <span><i class="fa fa-circle hr-dot" style="color: {{ $dot(10) }}"></i>Hot</span>
                                        &rarr;
                                        <span><i class="fa fa-circle hr-dot" style="color: {{ $dot($row->moved_status_id) }}"></i>{{ $toName }}</span>
                                    </span>
                                </div>
                                <div class="hr-sub">
                                    Enquiry #{{ $row->id }}
                                    &middot; {{ $row->contact_person ?? 'N/A' }}
                                    &middot; {{ $row->contact ?? 'N/A' }}
                                    &middot;
                                    <strong style="color: #3d444b;">Created By: {{ $ownerName }}</strong>
                                    &middot; Moved by {{ $moverName }}
                                    &middot;
                                    <a href="{{ url('enquiry-change-logs?enquiry_id=' . $row->id) }}">
                                        all changes of this enquiry</a>
                                </div>
                            </div>
                        </div>
                        <div class="hr-right">
                            <div class="hr-time">
                                {{ $movedAt->format('d M Y, h:i A') }}
                                <small>{{ $movedAt->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>

                    {{-- Full status history of this enquiry (Hot row and the move row are highlighted) --}}
                    <table class="hr-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Status</th>
                                <th>Updated Date</th>
                                <th>Updated By</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hist as $h)
                                @php
                                    $isHotRow  = $h->id == $row->hot_id;
                                    $isMoveRow = $h->id == $row->move_id;
                                    $hName     = $statusNames[$h->status_id] ?? 'Status #' . $h->status_id;
                                @endphp
                                <tr class="{{ ($isHotRow || $isMoveRow) ? 'hr-key-row' : '' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <i class="fa fa-circle hr-dot" style="color: {{ $dot($h->status_id) }}"></i>{{ $hName }}
                                        @if ($isHotRow)<span class="hr-tag">Hot started</span>@endif
                                        @if ($isMoveRow)<span class="hr-tag">Moved from Hot</span>@endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($h->created_at)->format('d M Y, h:i A') }}</td>
                                    <td>{{ $userNames[$h->user_id] ?? 'System' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @empty
                <div class="hr-card" style="padding:40px; text-align:center; color:#7a7f87;">
                    No enquiries found.
                </div>
            @endforelse

            {{ $rows->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection