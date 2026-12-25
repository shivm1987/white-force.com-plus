<div class="modal-dialog modal-xl" style="margin-top:80px;">
    <div class="modal-content">
        <div class="modal-header">

            <h6 class="modal-title">Status History</h6>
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
                            <h6>Enquiry Name</h6>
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
                    <tr>
                        <td>
                            <h6>1.</h6>
                        </td>

                        <td>
                            <h6>{{ $status->name ?? '-' }}</h6>
                        </td>

                        <td>
                            <h6 style="color: green;">Pending</h6>
                        </td>

                        <td class="text-black font-w600">
                            {{ $status->created_at->format('j M Y, h:i A') ?? '-' }}
                        </td>

                    </tr>
                    @foreach ($statusHistory as $key => $status)
                        <tr>

                            <td>
                                <h6>{{ $key + 1 }}.</h6>
                            </td>

                            <td>
                                <h6>{{ $status->enquiryGet->name ?? '-' }}</h6>
                            </td>

                            <td>
                                <h6 style="color: green;">{{ $status->getStatus->name ?? '-' }}</h6>
                            </td>

                            <td class="text-black font-w600">
                                {{ $status->created_at->format('j M Y, h:i A') }}
                            </td>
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
