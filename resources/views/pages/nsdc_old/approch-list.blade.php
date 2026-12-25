<div class="modal-dialog modal-xl" style="margin-top:80px;">
    <div class="modal-content" style="board-radius:15px !important; padding:15px 15px; border-radius:15px !important;">

        <div class="modal-header">
            <h6 class="modal-title">Approached History</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body" id="response" style="overflow-x:hidden; overflow-y: auto; height:400px;">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Added By</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approchList as $i => $approch)
                        <tr>
                            <td>{{ ++$i }}.</td>
                            <td>{{ $approch->name }}</td>
                            <td>{{ $approch->contact }}</td>
                            <td>{{ $approch->findUserGet->name ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($approch->created_at)->format('d-m-Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
