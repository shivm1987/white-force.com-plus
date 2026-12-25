<div class="modal-dialog modal-xl modal-dialog-centered" style="max-width: 95vw; max-height: 95vh;">
    <div class="modal-content" style="height: 90vh;">
        <div class="modal-header">
            <h5 class="modal-title">Update Batch Header</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body d-flex" style="height: calc(90vh - 120px); padding: 0;">
            <div class="col-3 p-3" style="overflow-y: auto; background-color: #f8f9fa; border-right: 1px solid #dee2e6;">
                <h6 class="mb-3 text-primary">Select Candidate</h6>
                <table class="table table-hover table-sm">
                   
                    <tbody id="previewCandidateList">
                        @foreach($pipelinedata as $data)
                        <tr data-batch-id="{{ $data->id }}" data-updated="{{ $data->batch_header_updated ?? 0 }}" class="candidate-row" style="cursor: pointer;">
                            <td class="py-2">{{ $data->candidate->name }}</td>
                            <td class="py-2">
                                @if(($data->batch_header_updated ?? 0) == 1)
                                <span class="badge bg-success">Updated</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div id="batch-data" style="display:none;">
                    @foreach($pipelinedata as $data)
                    <div data-id="{{ $data->id }}" data-key="{{ $data->batch_header_file }}" data-updated="{{ $data->batch_header_updated ?? 0 }}"></div>
                    @endforeach
                </div>
            </div>
            <div class="col-9 p-3 d-flex flex-column">
                <div class="mb-3">
                    <label for="headerFileInput" class="form-label fw-bold">Update Batch Header File</label>
                    <input type="file" id="headerFileInput" accept=".html,.htm,.pdf,.txt" onchange="uploadAndUpdate(this)" class="form-control" />
                </div>
                <div class="flex-grow-1 border rounded p-2 bg-light">
                    <iframe id="headerIframe" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button class="btn btn-success" onclick="bulkEmailToHr()">Confirm and Proceed</button>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
.candidate-row.selected {
    background-color: #eb8153 !important;
    color: white !important;
}
.candidate-row:hover {
    background-color: #ffffffff;
}
</style>

<script>
let batchKeys = {};
document.querySelectorAll('#batch-data > div').forEach(div => {
    batchKeys[div.dataset.id] = div.dataset.key;
});

const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
let currentBatchId = null;

function loadHeader(batchId) {
    const key = batchKeys[batchId];
    if (!key) { alert('Batch header file not found'); return; }
    currentBatchId = batchId;
    // Remove selected from all
    document.querySelectorAll('.candidate-row').forEach(row => row.classList.remove('selected'));
    // Add selected to current
    const selectedRow = document.querySelector(`[data-batch-id="${batchId}"]`);
    if (selectedRow) selectedRow.classList.add('selected');
    fetch('{{ url("/batch/header-url") }}?key=' + encodeURIComponent(key), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.url) {
            document.getElementById('headerIframe').src = data.url;
        } else {
            alert(data.error || 'Could not get header URL');
        }
    })
    .catch(()=> alert('Error fetching header URL'));
}

function uploadAndUpdate(fileInput) {
    const file = fileInput.files[0];
    if (!file || !currentBatchId) { alert('Select a file and ensure a batch is selected'); return; }

    const fd = new FormData();
    fd.append('file', file);
    fd.append('batch_id', currentBatchId);

    fetch('{{ url("/batch/header-upload") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        body: fd
    })
    .then(r => r.json())
    .then(data => {
        if (data.key) {
            batchKeys[currentBatchId] = data.key;
            document.getElementById('headerIframe').src = data.url;
            fileInput.value = ''; // Clear the input
            // Mark as updated
            const selectedRow = document.querySelector(`[data-batch-id="${currentBatchId}"]`);
            if (selectedRow) {
                selectedRow.setAttribute('data-updated', '1');
                const statusTd = selectedRow.querySelector('td:last-child');
                if (statusTd && !statusTd.querySelector('.badge')) {
                    statusTd.innerHTML = '<span class="badge bg-success">Updated</span>';
                }
            }
        } else {
            alert(data.error || 'Upload failed');
        }
    })
    .catch(()=> alert('Upload failed'));
}

document.querySelectorAll('#previewCandidateList tr').forEach(tr => {
    tr.addEventListener('click', () => {
        const batchId = tr.getAttribute('data-batch-id');
        loadHeader(batchId);
    });
});

// Load first candidate by default
const firstRow = document.querySelector('#previewCandidateList tr');
if (firstRow) {
    const firstBatchId = firstRow.getAttribute('data-batch-id');
    loadHeader(firstBatchId);
}
</script>
