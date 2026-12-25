
<thead>
    <tr>
        <th><strong>S.No.</strong></th>
        <th><strong>Position Name</strong></th>
        <th><strong>Client Name</strong></th>
        <th><strong>Created By</strong></th>
        <th><strong>Total</strong></th>
        <th><strong>Sourcing</strong></th>
        <th><strong>Interview Scheduled</strong></th>
        <th><strong>Sent to HR</strong></th>
        <th><strong>Hot</strong></th>
        <th><strong>Rejected</strong></th>
        <th><strong>Rejected by Manager</strong></th>
        <th><strong>Backout</strong></th>
        <th><strong>Hold</strong></th>
        <th><strong>Selected</strong></th>
        <th><strong>Offered</strong></th>
        <th><strong>Joined</strong></th>
    </tr>
</thead>
<tbody>
    @php($key = 1)
    @foreach($pipelineData as $pipeline)
    <tr>
        <td>{{$key++}}</td>
        <td>{{ $pipeline->position->position_name ?? '-' }}</td>
        <td>{{ $pipeline->position->findClientGet->name }}</td>
        <td>{{ $pipeline->position->findUserData->name }}</td>
        <td><span class="{{$pipeline->total_pipelines ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_pipelines }}</span></td>
        <td><span class="{{$pipeline->total_sourcing ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_sourcing }}</span></td>
        <td><span class="{{$pipeline->total_interview_scheduled ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_interview_scheduled }}</span></td>
            <td>
                <span class="{{ $pipeline->total_sent_to_hr ? 'badge badge-primary sent-to-hr-badge' : 'badge badge-secondary sent-to-hr-badge'}}"
                    role="button" data-pipeline-id="{{ $pipeline->id }}">{{ $pipeline->total_sent_to_hr }}</span>
            </td>
        <td><span class="{{$pipeline->total_hot ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_hot }}</span></td>
        <td><span class="{{$pipeline->total_rejected ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_rejected }}</span></td>
        <td><span class="{{$pipeline->total_rejected_by_manager ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_rejected_by_manager }}</span></td>
        <td><span class="{{$pipeline->total_backout ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_backout }}</span></td>
        <td><span class="{{$pipeline->total_hold ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_hold }}</span></td>
        <td><span class="{{$pipeline->total_selected ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_selected }}</span></td>
        <td><span class="{{$pipeline->total_offered ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_offered }}</span></td>
        <td><span class="{{$pipeline->total_joined ? 'badge badge-primary' : 'badge badge-secondary'}}">{{ $pipeline->total_joined }}</span></td>
    </tr>
    @endforeach
</tbody>

<!-- Sent to HR details modal -->
<div class="modal fade" id="sentToHrModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Sent to HR - Candidates</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="sentToHrModalBody">
                    <div class="text-center py-4" id="sentToHrLoading">Loading...</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function(){
        // Event delegation for sent-to-hr badges
        document.addEventListener('click', function (e) {
            const target = e.target.closest('.sent-to-hr-badge');
            if (!target) return;
            const pipelineId = target.getAttribute('data-pipeline-id');
            if (!pipelineId) return;

            const modalEl = document.getElementById('sentToHrModal');
            const modalBody = document.getElementById('sentToHrModalBody');
            const loadingEl = document.getElementById('sentToHrLoading');

            // Show loading
            if (modalBody) modalBody.innerHTML = '<div class="text-center py-4">Loading...</div>';

            // Fetch data from the server
            fetch('/reports/send-to-hr-candidaite-details?pipeline_id=' + encodeURIComponent(pipelineId), {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(function(response){
                if (!response.ok) throw new Error('Network response was not ok');
                return response.json();
            })
            .then(function(data){
                // Expecting JSON array of candidates or HTML fragment depending on backend
                let html = '';
                if (Array.isArray(data)) {
                    if (data.length === 0) {
                        html = '<div class="p-3">No candidates found.</div>';
                    } else {
                        html = '<div class="table-responsive"><table class="table table-sm table-striped"><thead><tr><th>#</th><th>Candidate</th><th>Email</th><th>Phone</th><th>Status</th></tr></thead><tbody>';
                        data.forEach(function(item, idx){
                            const name = item.name || item.candidate_name || '-';
                            const email = item.email || item.candidate_email || '-';
                            const phone = item.phone || item.contact_no || '-';
                            const status = item.status || '-';
                            html += '<tr><td>' + (idx+1) + '</td><td>' + escapeHtml(name) + '</td><td>' + escapeHtml(email) + '</td><td>' + escapeHtml(phone) + '</td><td>' + escapeHtml(status) + '</td></tr>';
                        });
                        html += '</tbody></table></div>';
                    }
                } else if (typeof data === 'object' && data !== null && data.html) {
                    // Backend may return rendered HTML in `html` key
                    html = data.html;
                } else if (typeof data === 'string') {
                    html = data;
                } else {
                    html = '<div class="p-3">Unexpected response format.</div>';
                }
                if (modalBody) modalBody.innerHTML = html;
            })
            .catch(function(err){
                if (modalBody) modalBody.innerHTML = '<div class="text-danger p-3">Error loading data: ' + escapeHtml(err.message) + '</div>';
            })
            .finally(function(){
                // show modal (Bootstrap 5)
                try {
                    const bsModal = new bootstrap.Modal(modalEl);
                    bsModal.show();
                } catch (err) {
                    // fallback: ensure modal is visible
                    modalEl.style.display = 'block';
                }
            });
        });

        function escapeHtml(unsafe) {
            if (unsafe === null || unsafe === undefined) return '';
            return String(unsafe).replace(/[&<>\"'`]/g, function (s) {
                return ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                    '`': '&#96;'
                })[s];
            });
        }
    })();
</script>
