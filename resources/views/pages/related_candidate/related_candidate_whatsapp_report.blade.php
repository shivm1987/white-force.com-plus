@extends('master.master')
@section('title', 'Related Candidate')
@section('content')
    <style>
        th {
            text-align: center;
            padding: 10px;
            font-size: 15px !important;
            color: black;
        }

        td {
            text-align: center;
            font-weight: 500 !important;
            font-size: 14px !important;
            color: black;
        }

        table.table tr {
            border-top: 1px solid #cfcfcf !important;
            border-bottom: 1px solid #cfcfcf !important;
        }

        table.table tr>td,
        table.table tr>th {
            border: 1px solid #cfcfcf !important;
        }

        .table-container {
            position: relative;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 1;
        }

        .table-scroll {
            max-height: 400px;
            overflow-y: scroll;
            border-top: 1px solid #ccc;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">

            <div class="card-header bg-primary">
                <h4 class="card-title" style="color: #fff;">Related Candidate Whatsapp Message Report -
                    {{ $report->total() }}</h4>
            </div>



            <div class="table-responsive table-scroll">
                <table id="interview_pannel_report_table" class="table table-bordered table-hover" style="min-width: 845px"
                    role="grid">
                    <thead>

                        <tr>
                            <th>Sl No</th>
                            <th>Candidate</th>
                            <th>Position</th>
                            <th>Times Sent</th>
                            <th>Successful</th>
                            <th>Failed</th>
                            <th>Position's</th>
                            <th>Last Sent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report as $row)
                            <tr>
                                <td>{{ $loop->iteration }}.</td>
                                <td>{{ $row->candidate_name ?? 'N/A' }} (#{{ $row->candidate_id }})</td>
                                <td>{{ $row->position_name ?? 'N/A' }}</td>
                                <td>
                                    <a href="#" class="badge bg-primary text-decoration-none view-detail"
                                        data-candidate="{{ $row->candidate_id }}" data-position="{{ $row->position_id }}">
                                        {{ $row->total_sent }}
                                    </a>
                                </td>
                                <td><span class="badge bg-success">{{ $row->success_count }}</span></td>
                                <td><span class="badge bg-danger">{{ $row->failed_count }}</span></td>
                                <td class="text-center">
                                    <span class="position-count-btn badge bg-warning text-dark" style="cursor:pointer;"
                                        data-candidate="{{ $row->candidate_id }}" data-sender="{{ $row->sender_id }}"
                                        data-candidate-name="{{ $row->candidate_name }}"
                                        data-sender-name="{{ $row->sender_name }}">
                                        {{ $row->position_count }}
                                    </span>
                                </td>
                                <td> {{ $row->last_sent ? \Carbon\Carbon::parse($row->last_sent)->format('d M, Y') : 'N/A' }}
                                </td>


                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No records found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>


                <!-- Detail modal -->
                <div class="modal fade" id="detailModal" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Send Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

                            </div>
                            <div class="modal-body">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Sender</th>
                                            <th>WhatsApp?</th>
                                            <th>Success</th>
                                            <th>Failed</th>
                                            <th>WATI Response</th>
                                            <th>Last Sent</th>
                                        </tr>
                                    </thead>
                                    <tbody id="detailBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="modal fade" id="positionListModal" tabindex="-1">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Positions — <span id="plCandidateName"></span></h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p class="mb-3"><strong>User:</strong> <span id="plSenderName"></span></p>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Position</th>
                                            <th>Successful</th>
                                            <th>Failed</th>
                                            <th>Last Sent</th>
                                        </tr>
                                    </thead>
                                    <tbody id="plBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Bootstrap JS (needed for the modal) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            document.querySelectorAll('.view-detail').forEach(function(el) {
                el.addEventListener('click', function(e) {
                    e.preventDefault();

                    const candidate = this.dataset.candidate;
                    const position = this.dataset.position;
                    const body = document.getElementById('detailBody');

                    body.innerHTML =
                        '<tr><td colspan="7" class="text-center">Loading...</td></tr>';

                    const url = "{{ route('related.candidate.report.detail') }}" +
                        "?candidate_id=" + candidate +
                        "&position_id=" + position;

                    fetch(url)
                        .then(r => r.json())
                        .then(res => {

                            if (!res.data.length) {
                                body.innerHTML =
                                    '<tr><td colspan="7" class="text-center">No records</td></tr>';
                                return;
                            }

                            body.innerHTML = res.data.map(d => {

                                let whatsappStatus =
                                    '<span class="badge bg-secondary">Unknown</span>';

                                try {
                                    if (d.wati_sms_response) {

                                        const response = JSON.parse(d.wati_sms_response);

                                        const status = response?.messages?.[0]
                                            ?.message_status ?? '';

                                        if (['accepted', 'sent', 'delivered']
                                            .includes(status.toLowerCase())) {

                                            whatsappStatus =
                                                '<span class="badge bg-success">Success</span>';

                                        } else if (status) {

                                            whatsappStatus =
                                                '<span class="badge bg-danger">Failed</span>';
                                        }
                                    }
                                } catch (e) {
                                    whatsappStatus =
                                        '<span class="badge bg-danger">Failed</span>';
                                }

                                return `
                        <tr>
                            <td>${d.id}</td>
                            <td>${d.sender_name ?? 'N/A'}</td>
                            <td>${d.is_send_whatsaap == 1 ? 'Yes' : 'No'}</td>
                            <td>${d.success_count ?? 0}</td>
                            <td>${d.failed_count ?? 0}</td>
                            <td>${whatsappStatus}</td>
                            <td>${d.last_sent ?? ''}</td>
                        </tr>
                    `;
                            }).join('');
                        })
                        .catch(() => {
                            body.innerHTML =
                                '<tr><td colspan="7" class="text-center text-danger">Failed to load</td></tr>';
                        });

                    new bootstrap.Modal(document.getElementById('detailModal')).show();
                });
            });
        </script>

        <script>
            $(document).on('click', '.position-count-btn', function() {
                let candidateId = $(this).data('candidate');
                let senderId = $(this).data('sender');

                $('#plCandidateName').text($(this).data('candidate-name'));
                $('#plSenderName').text($(this).data('sender-name'));
                $('#plBody').html('<tr><td colspan="5" class="text-center">Loading...</td></tr>');

                let modal = new bootstrap.Modal(document.getElementById('positionListModal'));
                modal.show();

                $.ajax({
                    url: "{{ route('related-candidate-position-list') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        candidate_id: candidateId,
                        sender_id: senderId
                    },
                    success: function(res) {
                        let rows = '';
                        if (res.data && res.data.length) {
                            res.data.forEach(function(d, i) {
                                rows += `<tr>
                        <td>${i + 1}</td>
                        <td>${d.position_name ?? '-'}</td>
                        <td>${d.success_count}</td>
                        <td>${d.failed_count}</td>
                        <td>${d.last_sent || '-'}</td>
                    </tr>`;
                            });
                        } else {
                            rows = '<tr><td colspan="5" class="text-center">No positions found.</td></tr>';
                        }
                        $('#plBody').html(rows);
                    },
                    error: function() {
                        $('#plBody').html(
                            '<tr><td colspan="5" class="text-center text-danger">Error loading data.</td></tr>'
                        );
                    }
                });
            });
        </script>


    @endsection
