@php
    $total = (int) ($stats->total ?? 0);
    $pct = function ($n) use ($total) {
        return $total ? round((((int) $n) * 100) / $total) : 0;
    };

    $tiles = [
        [
            'status' => 'all',
            'label' => 'Total Positions',
            'val' => $total,
            'icon' => 'fa-briefcase',
            'c' => '#4f46e5',
            'cs' => 'rgba(79,70,229,.13)',
            'pct' => null,
        ],
        [
            'status' => 'active',
            'label' => 'Active',
            'val' => (int) $stats->active,
            'icon' => 'fa-check-circle',
            'c' => '#0d9488',
            'cs' => 'rgba(13,148,136,.13)',
            'pct' => $pct($stats->active),
        ],
        [
            'status' => 'inactive',
            'label' => 'Inactive',
            'val' => (int) $stats->inactive,
            'icon' => 'fa-power-off',
            'c' => '#64748b',
            'cs' => 'rgba(100,116,139,.15)',
            'pct' => $pct($stats->inactive),
        ],
        [
            'status' => 'hold',
            'label' => 'On Hold',
            'val' => (int) $stats->hold,
            'icon' => 'fa-pause-circle',
            'c' => '#f59e0b',
            'cs' => 'rgba(245,158,11,.15)',
            'pct' => $pct($stats->hold),
        ],
        [
            'status' => 'close',
            'label' => 'Closed',
            'val' => (int) $stats->closed,
            'icon' => 'fa-lock',
            'c' => '#e11d48',
            'cs' => 'rgba(225,29,72,.13)',
            'pct' => $pct($stats->closed),
        ],
        [
            'status' => null,
            'label' => 'Total Openings',
            'val' => (int) $stats->openings,
            'icon' => 'fa-users',
            'c' => '#7c3aed',
            'cs' => 'rgba(124,58,237,.13)',
            'pct' => null,
        ],
    ];
@endphp

{{-- ================= KPI TILES ================= --}}
<div class="psr-kpis">
    @foreach ($tiles as $t)
        <div class="psr-kpi {{ $t['status'] && $t['status'] === $currentStatus ? 'is-selected' : '' }}"
            @if ($t['status']) data-status="{{ $t['status'] }}" title="Show {{ $t['label'] }}" @endif
            style="--c:{{ $t['c'] }};--cs:{{ $t['cs'] }};">
            <div class="ic"><i class="fa {{ $t['icon'] }}"></i></div>
            @if (!is_null($t['pct']))
                <span class="pct psr-num">{{ $t['pct'] }}%</span>
            @endif
            <div class="lbl">{{ $t['label'] }}</div>
            <div class="val psr-num">{{ number_format($t['val']) }}</div>
            <div class="bar"><i style="width:{{ is_null($t['pct']) ? 100 : $t['pct'] }}%"></i></div>
        </div>
    @endforeach
</div>

{{-- ================= TABLE ================= --}}
<div class="psr-card">
    <div class="psr-toolbar">
        <div>
            <h5>Positions</h5>
            <small>Use the switches to change status. Select rows for bulk update.</small>
        </div>

        <div id="psr_bulk" class="psr-bulk mt-2 mt-md-0">
            <span class="cnt psr-num" id="psr_bulk_count">0 selected</span>
            <select id="psr_bulk_action">
                <option value="">Choose action</option>
                <option value="active">Mark Active</option>
                <option value="inactive">Mark Inactive</option>
                <option value="hold">Put On Hold</option>
                <option value="close">Close</option>
            </select>
            <button type="button" id="psr_bulk_apply" class="psr-btn psr-btn-primary">Apply</button>
        </div>
    </div>

    @if ($positions->count())
        <div class="psr-table-wrap">
            <table class="psr-table">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th style="width:36px;"><input type="checkbox" id="psr_check_all"></th>
                        <th>ID</th>
                        <th>Position</th>
                        <th>Created By</th>
                        <th class="text-center">Openings</th>
                        <th class="text-center">CVs</th>
                        <th>Created On</th>
                        <th>Status</th>
                        <th class="text-center">Active</th>
                        <th class="text-center">Hold</th>
                        <th class="text-center">Close</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($positions as $i => $p)
                        @php
                            if ($p->is_close) {
                                $st = ['close', 'Closed'];
                            } elseif ($p->is_hold) {
                                $st = ['hold', 'On Hold'];
                            } elseif ($p->is_active) {
                                $st = ['active', 'Active'];
                            } else {
                                $st = ['inactive', 'Inactive'];
                            }

                            // column names alag ho to yahan change karo
                            $posName = $p->position_name ?? ($p->job_title ?? 'Untitled Position');
                            $clientName = optional($p->client)->client_name ?? optional($p->client)->name;
                            $creator = optional($p->findUserData)->name ?? '—';
                        @endphp
                        <tr>
                            <td>{{ $positions->firstItem() + $i }}</td>
                            <td><input type="checkbox" class="psr-row-check" value="{{ $p->id }}"></td>
                            <td><span class="psr-id">{{ $p->id }}</span></td>
                            <td>
                                <div class="psr-pos-title">{{ $posName }}</div>
                                @if ($clientName)
                                    <div class="psr-sub"><i class="fa fa-building"></i> {{ $clientName }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="psr-user">
                                    <span class="psr-avatar">{{ strtoupper(mb_substr($creator, 0, 1)) }}</span>
                                    <span>{{ $creator }}</span>
                                </div>
                            </td>
                            <td class="text-center psr-num">{{ (int) $p->openings }}</td>
                            <td class="text-center psr-num">{{ (int) $p->PipelineCount }}</td>
                            <td>
                                <div>{{ optional($p->created_at)->format('d M Y') }}</div>
                                <div class="psr-sub">{{ optional($p->created_at)->diffForHumans() }}</div>
                            </td>
                            <td><span class="psr-pill {{ $st[0] }}">{{ $st[1] }}</span></td>

                            <td class="text-center">
                                <label class="psr-switch" style="--c:#0d9488;" title="Active / Inactive">
                                    <input type="checkbox" class="psr-toggle" data-id="{{ $p->id }}"
                                        data-field="active" {{ $st[0] === 'active' ? 'checked' : '' }}>
                                    <span></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <label class="psr-switch" style="--c:#f59e0b;" title="Hold">
                                    <input type="checkbox" class="psr-toggle" data-id="{{ $p->id }}"
                                        data-field="hold" {{ $st[0] === 'hold' ? 'checked' : '' }}>
                                    <span></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <label class="psr-switch" style="--c:#e11d48;" title="Close">
                                    <input type="checkbox" class="psr-toggle" data-id="{{ $p->id }}"
                                        data-field="close" {{ $st[0] === 'close' ? 'checked' : '' }}>
                                    <span></span>
                                </label>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="psr-foot">
            <div class="psr-sub">
                Showing <b class="psr-num">{{ $positions->firstItem() }}–{{ $positions->lastItem() }}</b>
                of <b class="psr-num">{{ $positions->total() }}</b> positions
            </div>
            <div>{{ $positions->links('pagination::bootstrap-4') }}</div>
        </div>
    @else
        <div class="psr-empty">
            <i class="fa fa-inbox"></i>
            <h5>No positions found</h5>
            <div>Try changing the member, status or date filters.</div>
        </div>
    @endif
</div>
