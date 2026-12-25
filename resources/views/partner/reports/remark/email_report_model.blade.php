<div class="modal-dialog modal-xl" style="margin-top:80px;">
    <div class="modal-content">
        <div class="modal-header">

            <h6 class="modal-title">Record</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
            <table class="table table-bordered table-striped" style="min-width: 845px" role="grid">
                <thead style="overflow: auto;">
                    <tr>
                        <th>
                            <h6>S.No.</h6>
                        </th>

                        <th>
                            <h6>Candidate Name</h6>
                        </th>

                        <th>
                            <h6>Candidate Email</h6>
                        </th>

                        <th>
                            <h6>Status</h6>
                        </th>

                        <th>
                            <h6>Date</h6>
                        </th>
                    </tr>
                </thead>
                <tbody id="myTable">
                    @foreach ($records as $record)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $record->candidate->name ?? '-' }}</td>
                            <td>{{ $record->candidate->email ?? '-' }}</td>
                            <td>{{ $record->mail_status ?? '-' }}</td>
                            <td>{{ $record->created_at->format('d,M,Y') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>
