<tbody>
    @forelse ($enqs as $key => $enq)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td><strong>{{ $enq->name ?? '-' }}</strong></td>
            <td><strong>{{ $enq->email ?? '-' }}</strong></td>
            <td>{{ $enq->number ?? '-' }}</td>
            <td>{{ $enq->type ?? '-' }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center text-danger">
                No records found
            </td>
        </tr>
    @endforelse
</tbody>
