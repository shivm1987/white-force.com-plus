<div class="table-responsive table-scroll">
    <table id="interview_pannel_report_table" class="table table-bordered table-hover" style="min-width: 845px">

        <thead>
            <tr>
                <th><strong>S.No</strong></th>
                <th><strong>Name</strong></th>
                <th><strong>Email</strong></th>
                <th><strong>Mobile</strong></th>
                <th><strong>Type</strong></th>
                <th><strong>Date</strong></th>
                <th><strong>From</strong></th>
                <th><strong>Website</strong></th>
                <th><strong>Action</strong></th>
                <th><strong>Status</strong></th>
            </tr>
        </thead>

        <tbody>
            @forelse ($enqs as $key => $enq)
                <tr>
                    <td>{{ $enqs->firstItem() + $key }}</td>
                    <td><strong>{{ $enq->name ?? '-' }}</strong></td>
                    <td><strong>{{ $enq->email ?? '-' }}</strong></td>
                    <td>{{ $enq->number ?? '-' }}</td>
                    <td>{{ $enq->type ?? '-' }}</td>
                    <td>{{ $enq->created_at->format('d M, Y') }}</td>
                    <td>{{ $enq->enquiry_type ?? '-' }}</td>
                    <td>{{ $enq->website ?? '-' }}</td>
                    <td>
                        <a href="javascript:void(0);"
                            class="badge status-badge {{ $enq->status == 0 ? 'not-attended' : 'attended' }}"
                            onclick="openStatusModal('{{ url('enquiry-change-status?id=' . $enq->id) }}')">
                            {{ $enq->status == 0 ? '✗ Not Attended' : '✓ Attended' }}
                        </a>
                    </td>
                    <td>{{ ucfirst($enq->EnquiryStatus->name ?? '-') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-danger fw-bold">
                        No records found
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>
</div>
{{ $enqs->links() }}
<script>
    function openStatusModal(url, id) {
        $.get(url, id, function(rs) {
            $('#openStatusModal').html(rs);
            $('#openStatusModal').modal('show');
        });
    }

    $(document).on('click', '.pagination a', function(e) {
        if (!searchMode) {
            return true;
        }
        e.preventDefault();

        let pageUrl = $(this).attr('href');
        let page = pageUrl.split('page=')[1];

        getReport(page);
    });
</script>
