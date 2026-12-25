
<style>
[data-header-position="fixed"] .header {
    position: static !important;
}
</style>
<div class="modal-dialog modal-xl" id="bulkEmailModal">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title">Bulk Email Status</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class=" modal-header">
            <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names.."
                class="form-control" title="Type in a name">
        </div>
        <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-y: auto; border-radius:10px;">

            <table class="table table-bordered" id="myTable">
                <thead>
                    <tr class="header">
                        <th class="fw-bold">Client</th>
                        <th class="fw-bold">Position</th>
                        <th class="fw-bold">Subject</th>
                        <th class="fw-bold">To Email</th>
                        <th class="fw-bold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emails as $email)
                        <tr>
                            <td>{{ $email->client_name }}</td>
                            <td>{{ $email->position_name }}</td>
                            <td>{{ $email->subject }}</td>
                            <td>{{ $email->email_to }} </td>
                            <td>
                                @if ($email->status == 1)
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($email->status == 2)
                                    <span class="badge bg-success">Completed</span>
                                @else
                                    <span class="badge bg-secondary">Unknown</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">No emails found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">Close</button>

        </div>
    </div>
</div>
<script>
    function myFunction() {
        var input, filter, table, tr, td, i, txtValue;
        input = document.getElementById("myInput");
        filter = input.value.toUpperCase();
        table = document.getElementById("myTable");
        tr = table.getElementsByTagName("tr");
        for (i = 0; i < tr.length; i++) {
            td = tr[i].getElementsByTagName("td")[0];
            if (td) {
                txtValue = td.textContent || td.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    }
</script>
