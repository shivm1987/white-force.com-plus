@extends('master.master')
@section('title', 'WIRA Call Report Allotted')
@section('content')
    <style>
        .ac-wrap {
            --ac-primary: #3f3eed;
            --ac-purple: #7c3aed;
            --ac-text: #172033;
            --ac-muted: #667085;
            --ac-border: #e6e9f2;
            padding: 70px 6px 16px 83px !important;
            color: var(--ac-text);
            width: 96%;
            margin: 12px auto;
        }

        .ac-hero {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 30px 34px;
            margin-bottom: 22px;
            overflow: hidden;
            color: #fff;
            border-radius: 20px;
            background: linear-gradient(120deg, #2523b8 0%, #3f3eed 45%, #7c3aed 100%);
            box-shadow: 0 16px 36px rgba(63, 62, 237, .28);
        }

        .ac-hero::after {
            position: absolute;
            top: -90px;
            right: -50px;
            width: 260px;
            height: 260px;
            content: "";
            border-radius: 50%;
            background: rgba(255, 255, 255, .1);
        }

        .ac-hero h2 {
            margin: 0 0 6px;
            font-size: 26px;
            font-weight: 700;
            color: #fff;
        }

        .ac-hero p {
            margin: 0;
            font-size: 14px;
            color: rgba(255, 255, 255, .85);
        }

        .ac-hero-count {
            position: relative;
            z-index: 1;
            flex: none;
            min-width: 130px;
            padding: 12px 18px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 14px;
            background: rgba(255, 255, 255, .15);
        }

        .ac-hero-count strong {
            display: block;
            font-size: 26px;
            line-height: 1.1;
        }

        .ac-hero-count span {
            font-size: 12px;
        }

        .ac-stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 22px;
        }

        .ac-stat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 19px;
            border: 1px solid var(--ac-border);
            border-top: 4px solid var(--ac-color);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 24px rgba(23, 32, 51, .07);
        }

        .ac-stat-label {
            margin-bottom: 7px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ac-muted);
            text-wrap: nowrap;
        }

        .ac-stat-value {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
            color: var(--ac-text);
        }

        .ac-stat-icon {
            display: grid;
            flex: none;
            width: 46px;
            height: 46px;
            place-items: center;
            font-size: 18px;
            color: #fff;
            border-radius: 13px;
            background: var(--ac-color);
            box-shadow: 0 8px 16px rgba(23, 32, 51, .16);
        }

        .ac-card {
            margin-bottom: 22px;
            border: 1px solid var(--ac-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 12px 28px rgba(23, 32, 51, .08);
        }

        .ac-filter {
            padding: 22px;
        }

        .ac-filter-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 14px;
        }

        .ac-filter label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--ac-muted);
        }

        .ac-input {
            width: 100%;
            height: 42px;
            padding: 0 12px;
            font-size: 13.5px;
            color: var(--ac-text);
            border: 1px solid #d7dbe7;
            border-radius: 10px;
            outline: none;
            background: #fff;
        }

        .ac-input:focus {
            border-color: var(--ac-primary);
            box-shadow: 0 0 0 3px rgba(63, 62, 237, .13);
        }

        .ac-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 16px;
        }

        .ac-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 42px;
            padding: 0 18px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #d7dbe7;
            border-radius: 10px;
            color: var(--ac-text);
            background: #fff;
        }

        .ac-btn--primary {
            color: #fff;
            border: 0;
            background: linear-gradient(120deg, var(--ac-primary), var(--ac-purple));
            box-shadow: 0 8px 18px rgba(63, 62, 237, .26);
        }

        .ac-table-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 22px;
            border-bottom: 1px solid var(--ac-border);
        }

        .ac-table-head h4 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: var(--ac-text);
        }

        .ac-table-head span {
            font-size: 13px;
            color: var(--ac-muted);
        }

        .ac-table-scroll {
            max-height: 65vh;
            overflow: auto;
        }

        .ac-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .ac-table th {
            position: sticky;
            top: 0;
            z-index: 2;
            padding: 13px 0px;
            font-size: 12.5px;
            font-weight: 700;
            color: #fff;
            white-space: nowrap;
            background: #2f2fc7;
        }

        .ac-table td {
            padding: 13px 0px;
            font-size: 13px;
            vertical-align: middle;
            border-bottom: 1px solid #eef0f6;
        }

        .ac-table tbody tr:hover td {
            background: #f6f6ff;
        }

        .ac-name {
            font-weight: 600;
            text-transform: capitalize;
            white-space: nowrap;
        }

        .ac-user {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 10px;
            font-weight: 600;
            color: #3433c9;
            white-space: nowrap;
            border-radius: 999px;
            background: #ecebff;
        }

        .ac-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            border-radius: 999px;
        }

        .ac-badge--success {
            color: #087443;
            background: #dcfce7;
        }

        .ac-badge--warning {
            color: #92400e;
            background: #fef3c7;
        }

        .ac-badge--danger {
            color: #b42318;
            background: #fee4e2;
        }

        .ac-badge--info {
            color: #075985;
            background: #e0f2fe;
        }

        .ac-badge--muted {
            color: #475467;
            background: #eef0f4;
        }

        .ac-remark {
            display: block;
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .ac-empty {
            padding: 46px 16px !important;
            text-align: center;
            color: var(--ac-muted);
        }

        .ac-empty i {
            display: block;
            margin-bottom: 10px;
            font-size: 30px;
            color: #a5a8bd;
        }

        .ac-footer {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 22px;
            font-size: 13px;
            color: var(--ac-muted);
        }

        @media (max-width: 1200px) {
            .ac-stats {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .ac-filter-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 680px) {
            .ac-hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px;
            }

            .ac-stats,
            .ac-filter-grid {
                grid-template-columns: 1fr;
            }

            .ac-actions {
                flex-direction: column;
            }

            .ac-table-head {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>

    <div class="ac-wrap">
        <div class="ac-hero">
            <div>
                <h2><i class="fa fa-user-check"></i> Alloted Calls Report</h2>
                <p>Track Wira AI calls allotted to your team members.</p>
            </div>
            <div class="ac-hero-count">
                <strong>{{ number_format($calls->total()) }}</strong>
                <span>Matching Calls</span>
            </div>
        </div>

        <div class="ac-stats">
            <div class="ac-stat" style="--ac-color:#3f3eed;">
                <div>
                    <div class="ac-stat-label">Total Alloted</div>
                    <h3 class="ac-stat-value">{{ number_format((int) ($stats->total ?? 0)) }}</h3>
                </div>
                <span class="ac-stat-icon"><i class="fa fa-phone"></i></span>
            </div>
            <div class="ac-stat" style="--ac-color:#12a150;">
                <div>
                    <div class="ac-stat-label">Completed</div>
                    <h3 class="ac-stat-value">{{ number_format((int) ($stats->completed ?? 0)) }}</h3>
                </div>
                <span class="ac-stat-icon"><i class="fa fa-check-circle"></i></span>
            </div>
            <div class="ac-stat" style="--ac-color:#7c3aed;">
                <div>
                    <div class="ac-stat-label">High / Medium Interest</div>
                    <h3 class="ac-stat-value">{{ number_format((int) ($stats->interested ?? 0)) }}</h3>
                </div>
                <span class="ac-stat-icon"><i class="fa fa-heart"></i></span>
            </div>
            <div class="ac-stat" style="--ac-color:#f59e0b;">
                <div>
                    <div class="ac-stat-label">Average Score</div>
                    <h3 class="ac-stat-value">{{ round((float) ($stats->avg_score ?? 0)) }}%</h3>
                </div>
                <span class="ac-stat-icon"><i class="fa fa-star"></i></span>
            </div>
            <div class="ac-stat" style="--ac-color:#0284c7;">
                <div>
                    <div class="ac-stat-label">Alloted Users</div>
                    <h3 class="ac-stat-value">{{ number_format((int) ($stats->alloted_users ?? 0)) }}</h3>
                </div>
                <span class="ac-stat-icon"><i class="fa fa-users"></i></span>
            </div>
        </div>

        <form method="GET" action="{{ route('wira.ai.alloted_calls') }}" class="ac-card ac-filter">
            <div class="ac-filter-grid">
                <div>
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" class="ac-input"
                        value="{{ request('start_date') }}">
                </div>
                <div>
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" class="ac-input" value="{{ request('end_date') }}">
                </div>
                <div>
                    <label for="alloted_to">Alloted To</label>
                    <select id="alloted_to" name="alloted_to" class="ac-input">
                        <option value="">All Users</option>
                        @foreach ($allotedUsers as $allotedUser)
                            <option value="{{ $allotedUser->id }}"
                                {{ (string) request('alloted_to') === (string) $allotedUser->id ? 'selected' : '' }}>
                                {{ $allotedUser->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="user_id">Called By</label>
                    <select id="user_id" name="user_id" class="ac-input">
                        <option value="">All Recruiters</option>
                        @foreach ($recruiters as $recruiter)
                            <option value="{{ $recruiter->id }}"
                                {{ (string) request('user_id') === (string) $recruiter->id ? 'selected' : '' }}>
                                {{ $recruiter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="status">Call Status</label>
                    <select id="status" name="status" class="ac-input">
                        <option value="">All Statuses</option>
                        @foreach ($statusOptions as $statusValue => $statusLabel)
                            <option value="{{ $statusValue }}"
                                {{ request('status') === $statusValue ? 'selected' : '' }}>
                                {{ $statusLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="interest">Interest</label>
                    <select id="interest" name="interest" class="ac-input">
                        <option value="">All Candidates</option>
                        <option value="HIGH" {{ request('interest') === 'HIGH' ? 'selected' : '' }}>High</option>
                        <option value="MED" {{ request('interest') === 'MED' ? 'selected' : '' }}>Medium</option>
                        <option value="LOW" {{ request('interest') === 'LOW' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
            </div>

            <div class="ac-actions">
                <a href="{{ route('wira.ai.alloted_calls') }}" class="ac-btn">Reset Filters</a>
                <button type="submit" class="ac-btn ac-btn--primary">
                    <i class="fa fa-filter"></i> Apply Filters
                </button>
            </div>
        </form>

        <div class="ac-card">
            <div class="ac-table-head">
                <h4>Alloted Call List</h4>
                <span>The date filters use the call date.</span>
            </div>

            <div class="ac-table-scroll">
                <table class="ac-table text-center">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Candidate</th>
                            <th>Phone Number</th>
                            <th>Job Position</th>
                            <th>Called By</th>
                            <th>Alloted To</th>
                            <th>Score</th>
                            <th>Interest</th>
                            <th>Status</th>
                            <th>Duration</th>
                            {{-- <th>Recruiter Remark</th> --}}
                            <th>Call Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($calls as $call)
                            @php
                                $candidateName =
                                    $call->candidate->name ?? ($call->callingSheet->candidate_name ?? 'N/A');
                                $positionName =
                                    $call->position->position_name ??
                                    ($call->job_title ??
                                        ($call->candidate->apply_for ?? ($call->callingSheet->position ?? 'N/A')));

                                $interestValue = strtoupper(trim($call->job_interest ?: ($call->interest ?: '')));
                                $interestLabel = match (true) {
                                    in_array($interestValue, ['HIGH', 'HI', 'H']) => 'High',
                                    in_array($interestValue, ['MED', 'MEDIUM', 'M']) => 'Medium',
                                    in_array($interestValue, ['LOW', 'LO', 'L', 'NOT_INTERESTED']) => 'Low',
                                    default => '-',
                                };
                                $interestClass = match ($interestLabel) {
                                    'High' => 'ac-badge--success',
                                    'Medium' => 'ac-badge--warning',
                                    'Low' => 'ac-badge--danger',
                                    default => 'ac-badge--muted',
                                };

                                $isBusy = $call->status === 'busy' || $call->hangup_cause === 'candidate_busy';
                                $statusLabel = $isBusy ? 'Busy' : ucwords(str_replace(['_', '-'], ' ', $call->status));
                                $statusClass = match (true) {
                                    $call->status === 'completed' => 'ac-badge--success',
                                    $isBusy || $call->status === 'initiated' => 'ac-badge--warning',
                                    in_array($call->status, ['in_progress', 'finalizing']) => 'ac-badge--info',
                                    in_array($call->status, ['failed', 'canceled']) => 'ac-badge--danger',
                                    default => 'ac-badge--muted',
                                };

                                $duration = $call->duration;
                                $durationLabel =
                                    $duration !== null
                                        ? (floor($duration / 60) > 0 ? floor($duration / 60) . 'm ' : '') .
                                            $duration % 60 .
                                            's'
                                        : '-';
                            @endphp
                            <tr>
                                <td>{{ $calls->firstItem() + $loop->index }}</td>
                                <td class="ac-name">{{ strtolower(trim($candidateName)) }}</td>
                                <td>{{ $call->phone_number ?? '-' }}</td>
                                <td><span class="ac-badge ac-badge--muted">{{ $positionName }}</span></td>
                                <td>{{ $call->user->name ?? 'Unknown' }}</td>
                                <td>
                                    <span class="ac-user">
                                        <i class="fa fa-user"></i>
                                        {{ $call->allotedUser->name ?? 'Unknown User' }}
                                    </span>
                                </td>
                                <td><strong>{{ $call->score !== null ? $call->score . '%' : '-' }}</strong></td>
                                <td><span class="ac-badge {{ $interestClass }}">{{ $interestLabel }}</span></td>
                                <td><span class="ac-badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                <td>{{ $durationLabel }}</td>
                                {{-- <td>
                                    <span class="ac-remark" title="{{ $call->recruiter_remark }}">
                                        {{ $call->recruiter_remark ?: '-' }}
                                    </span>
                                </td> --}}
                                <td style="white-space:nowrap;">
                                    {{ $call->created_at ? $call->created_at->copy()->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : 'N/A' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="ac-empty">
                                    <i class="fa fa-folder-open"></i>
                                    No alloted calls found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($calls->total() > 0)
                <div class="ac-footer">
                    <span>Showing {{ $calls->firstItem() }} to {{ $calls->lastItem() }} of {{ $calls->total() }}
                        calls</span>
                    <div>{{ $calls->links() }}</div>
                </div>
            @endif
        </div>
    </div>
    
    <script>
        function openWiraRemarkModal(callId, currentRemarkOrEl) {
            $('#wira_remark_call_id').val(callId);
            var remarkVal = '';
            if (typeof currentRemarkOrEl === 'string') {
                remarkVal = currentRemarkOrEl;
            } else if (currentRemarkOrEl && $(currentRemarkOrEl).attr('data-remark') !== undefined) {
                remarkVal = $(currentRemarkOrEl).attr('data-remark') || '';
            } else {
                remarkVal = $('#wira-row-' + callId).attr('data-remark') || $('#remark-edit-btn-' + callId).attr(
                    'data-remark') || '';
            }
            $('#wira_remark_text').val(remarkVal);
            $('#wiraRemarkModal').modal('show');
        }
    </script>

@endsection
