@php
    $totalSentSum = 0;
    $totalRevertSum = 0;
    foreach ($emails as $email) {
        $totalSentSum += $email->total ?? 0;
        $sendDate = \Carbon\Carbon::parse($email->created_at)->format('Y-m-d');
        $isWhatsapp = ($email->is_send_whatsaap == 1) ? 1 : 0;
        $revertKey = $email->mail_send_by_id . '_' . $email->position_id . '_' . $isWhatsapp . '_' . $sendDate;
        $totalRevertSum += $emailReverts[$revertKey]->revert_count ?? 0;
    }
@endphp

<tbody>
    <tr style="display: none;">
        <td colspan="9">
            <input type="hidden" id="hidden-total-sent" value="{{ $totalSentSum }}">
            <input type="hidden" id="hidden-total-revert" value="{{ $totalRevertSum }}">
        </td>
    </tr>
    @forelse ($emails as $key => $email)
    @php
    $sendDate = \Carbon\Carbon::parse($email->created_at)->format('Y-m-d');
    $isWhatsapp = ($email->is_send_whatsaap == 1) ? 1 : 0;
    $revertKey = $email->mail_send_by_id . '_' . $email->position_id . '_' . $isWhatsapp . '_' . $sendDate;
    
    $revertCount = $emailReverts[$revertKey]->revert_count ?? 0;
    @endphp
    <tr>
        <td class="sr">{{ $key + 1 }}</td>
        <td><strong>{{ $email->getUser->name ?? '-' }}</strong></td>
        <td class="email-cell">{{ $email->getUser->email ?? '-' }}</td>
        <td>
            @if($email->position)
            <span class="position-pill">{{
                $email->position->position_name }}</span>
            @else
            -
            @endif
        </td>
        <td>
            @if($email->is_send_whatsaap == 1)
            <span class="badge badge-success" style="background-color: #25d366; color: #fff; padding: 4px 8px; border-radius: 4px;">WhatsApp</span>
            @else
            <span class="badge badge-info" style="background-color: #17a2b8; color: #fff; padding: 4px 8px; border-radius: 4px;">Email</span>
            @endif
        </td>
        <td>
            @if($email->is_send_whatsaap == 1)
            <span class="text-muted">-</span>
            @else
            <span class="password-cell">{{ $email->app_password ?? '-' }}</span>
            @endif
        </td>
        <td>
            <a onclick="totalCount('{{ url('total-count') }}','{{ $email->mail_send_by_id }}','{{ $email->position_id }}','{{ $email->is_send_whatsaap ?? 0 }}','{{ $sendDate }}')"
                href="javascript:;" class="count-link">
                {{ $email->total ?? '-' }} <i class="bi bi-arrow-right"></i>
            </a>
        </td>
        <td>
            <a 
                href="{{ url('related_candidate/view-mail-revert',$email->position_id) }}" class="count-link">
                {{ $revertCount }} <i class="bi bi-arrow-right"></i>
            </a>
        </td>
        <td><strong>{{ \Carbon\Carbon::parse($email->created_at)->format('d-m-Y') ?? '-'  }}</strong></td>
    </tr>
    @empty
    <tr class="empty-row">
        <td colspan="9">No records found</td>
    </tr>
    @endforelse
</tbody>

<script>
    function totalCount(baseUrl, userId, positionId, isWhatsapp, sendDate) {
        var url = baseUrl + '?user_id=' + userId +
            '&position_id=' + positionId +
            '&is_whatsapp=' + (isWhatsapp !== undefined ? isWhatsapp : 0) +
            '&date=' + (sendDate || '');

        $.get(url, function(rs) {
            $('#myModal4').html(rs);
            $('#myModal4').modal('show');
        });
    }
</script>
