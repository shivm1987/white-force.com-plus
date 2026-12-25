{{-- Params: $rows (collection of arrays), $mode: today | missed | upcoming, $focus --}}
@if ($rows->isEmpty())
    <div class="bw-empty">
        <div class="big">{{ $mode === 'missed' ? '✅' : ($mode === 'today' ? '🎈' : '📅') }}</div>
        <b>
            @if ($mode === 'missed')
                No missed wishes. You're all caught up!
            @elseif ($mode === 'today')
                No birthdays today.
            @else
                No upcoming birthdays in the next 30 days.
            @endif
        </b>
    </div>
@else
    <div class="bw-table-wrap">
        <table class="bw-table">
            <thead>
                <tr>
                    <th>S.No.</th>
                    <th>Person</th>
                    <th>Company / Role</th>
                    <th>Contact</th>
                    <th>Birthday</th>
                    <th>Status</th>
                    <th style="text-align:right">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $i => $r)
                    <tr data-key="{{ $r['key'] }}"
                        data-search="{{ strtolower($r['name'] . ' ' . $r['org'] . ' ' . $r['email'] . ' ' . $r['mobile']) }}"
                        class="{{ $focus === $r['key'] ? 'bw-focus' : '' }}">
                        <td>{{ ++$i }}.</td>
                        <td>
                            <div class="bw-person">
                                <div class="bw-av">{{ strtoupper(mb_substr($r['name'], 0, 1)) }}</div>
                                <div>
                                    <b>{{ $r['name'] }}</b>
                                    <span
                                        class="bw-badge {{ $r['type'] === 'hr' ? 'bw-b-hr' : 'bw-b-user' }}">{{ $r['type'] === 'hr' ? 'Client HR' : 'Franchise User' }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <b>{{ $r['org'] }}</b>
                            <div class="bw-sub">{{ $r['designation'] }}</div>
                        </td>
                        <td>
                            <div>{{ $r['email'] ?: '—' }}</div>
                            <div class="bw-sub">{{ $r['mobile'] ?: 'No mobile' }}</div>
                        </td>
                        <td>
                            <b>{{ $r['date_label'] }}</b>
                            <div class="bw-sub">{{ $r['age'] ? 'Turning ' . $r['age'] : '' }}</div>
                        </td>
                        <td>
                            @if ($r['wished'])
                                <span class="bw-badge bw-b-ok">Wished ✓</span>
                                <div class="bw-chan">
                                    Email: <span class="s-{{ $r['email_status'] }}">{{ $r['email_status'] }}</span> ·
                                    WhatsApp: <span
                                        class="s-{{ $r['whatsapp_status'] }}">{{ $r['whatsapp_status'] }}</span>
                                    @if ($r['sent_at'])
                                        <br>{{ $r['sent_at'] }}
                                    @endif
                                </div>
                            @elseif ($r['diff'] < 0)
                                <span class="bw-badge bw-b-bad">Missed ·
                                    {{ $r['diff'] === -1 ? 'yesterday' : abs($r['diff']) . ' days ago' }}</span>
                                @if ($r['email_status'] === 'failed' || $r['whatsapp_status'] === 'failed')
                                    <div class="bw-chan"><span class="s-failed">Last attempt failed</span></div>
                                @endif
                            @elseif ($r['diff'] === 0)
                                <span class="bw-badge bw-b-warn">Pending · today</span>
                                @if ($r['email_status'] === 'failed' || $r['whatsapp_status'] === 'failed')
                                    <div class="bw-chan"><span class="s-failed">Last attempt failed</span></div>
                                @endif
                            @else
                                <span class="bw-badge bw-b-info">In {{ $r['diff'] }}
                                    day{{ $r['diff'] > 1 ? 's' : '' }}</span>
                            @endif
                        </td>
                        <td style="text-align:right">
                            @if ($r['diff'] <= 0)
                                <button type="button"
                                    class="bw-btn {{ $r['wished'] ? 'bw-btn-ghost' : 'bw-btn-primary' }} bw-btn-sm bw-send"
                                    data-type="{{ $r['type'] }}" data-id="{{ $r['id'] }}"
                                    data-date="{{ $r['date'] }}" data-name="{{ $r['name'] }}"
                                    data-wished="{{ $r['wished'] ? 1 : 0 }}">
                                    {{ $r['wished'] ? 'Resend' : '🎉 Send Wishes' }}
                                </button>
                            @else
                                <span class="bw-sub">—</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
