<tbody>
    @forelse ($emails as $key => $email)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td><strong>{{ $email->getUser->name ?? '-' }}</strong></td>
            <td><strong>{{ $email->getUser->email ?? '-' }}</strong></td>
            <td>{{ $email->position->position_name ?? '-' }}</td>
            <td>{{ $email->total ?? '-' }}</td>
            @if ($email->is_send_whatsaap == 1)
                <td>msg send</td>
            @else
                <td>Mail send</td>
            @endif
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-danger">
                No records found
            </td>
        </tr>
    @endforelse
</tbody>
