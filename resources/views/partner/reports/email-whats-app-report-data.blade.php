<tbody>
    @forelse ($emails as $key => $email)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td><strong>{{ $email->getUser->name ?? '-' }}</strong></td>
            <td><strong>{{ $email->getUser->email ?? '-' }}</strong></td>
            <td>{{ $email->position->position_name ?? '-' }}</td>
            <td>{{ $email->app_password ?? '-' }}
            <td>
                <a onclick="totalCount(
    '{{ url('total-count') }}',
    '{{ $email->mail_send_by_id }}',
    '{{ $email->position_id }}',
    '{{ $email->is_send_whatsaap }}'
)"
                    href="javascript:;">
                    {{ $email->total ?? '-' }}
                </a>
            </td>

        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-danger">
                No records found
            </td>
        </tr>
    @endforelse
</tbody>








<script>
    function totalCount(baseUrl, userId, positionId, isWhatsapp) {
        var url = baseUrl + '?user_id=' + userId +
            '&position_id=' + positionId +
            '&is_whatsapp=' + isWhatsapp;

        $.get(url, function(rs) {
            $('#myModal4').html(rs);
            $('#myModal4').modal('show');
        });
    }
</script>
