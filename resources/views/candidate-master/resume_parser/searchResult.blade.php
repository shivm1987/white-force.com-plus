<div class="table-responsive">
    <table class="table table-hover align-middle mb-0" style="width: 100%; border-collapse: separate; border-spacing: 0;">
        <thead>
            <tr align="center">
                <th style="width: 50px; text-align: center;">S.no</th>
                <th>Upload By</th>
                <th style="text-align: left; padding-left: 20px;">Candidate Details</th>
                <th>Status</th>
                <th>Response / Action</th>
                <th>From <br> Parser(%)</th>
                <th>After<br> Edit(%)</th>
                <th>Created <br> Date</th>
                <th>Edited <br>Date</th>
            </tr>
        </thead>
        <tbody>

@php
    $currentPage = $all_resume_file->currentPage();
    $itemsPerPage = $all_resume_file->perPage();
    $serialNumber = ($currentPage - 1) * $itemsPerPage;
@endphp

        @forelse ($all_resume_file as $a => $resume_file)
            <tr align="center">
                <td style="font-weight: 600; color: #5B6478;">{{ ++$serialNumber }}</td>
                @php $uploaded_by = \App\Models\User::where('id', $resume_file->uploaded_by)->value('name'); @endphp
                <td>
                    <span class="badge" style="background: rgba(63, 62, 237, 0.08); color: #3F3EED; border: 1px solid rgba(63, 62, 237, 0.2); border-radius: 20px; font-weight: 600; padding: 5px 12px; font-size: 11.5px;">
                        <i class="fa fa-user me-1"></i> {{ ucwords(strtolower($uploaded_by ?? 'System')) }}
                    </span>
                </td>
                <td style="text-align: left; padding-left: 20px;">
                    @php
                        $candName = null;
                        if (!empty($resume_file->candidate_id)) {
                            $candName = \App\Models\Candidate::where('id', $resume_file->candidate_id)->value('name');
                        }
                        if (empty($candName) && !empty($resume_file->response)) {
                            $resp = json_decode($resume_file->response, true);
                            $candName = $resp['data']['name'] ?? ($resp['data']['full_name'] ?? null);
                        }
                        if (empty($candName)) {
                            $candName = str_replace(['Naukri_', '.pdf', '.PDF'], '', $resume_file->file_name);
                        }

                        $errMsg = strtolower($resume_file->error_message ?? '');
                        $isAlreadyAdded = str_contains($errMsg, 'already') || str_contains($errMsg, 'duplicate') || str_contains($errMsg, 'candidate updated');
                    @endphp
                    <div style="font-size: 14px; font-weight: 700; color: #1c1f2e; display: flex; align-items: center; gap: 6px;">
                        <i class="fa fa-user-circle" style="color: #3F3EED; font-size: 16px;"></i>
                        <span>{{ ucwords(strtolower($candName)) }}</span>
                    </div>
                    <small class="d-block mt-1">
                        <a href="{{ $resume_file->link }}" target="_blank" style="color: #5B6478; text-decoration: none; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;" title="Download Original Resume">
                            <i class="fa fa-file-pdf" style="color: #FF4C61; font-size: 13px;"></i>
                            <span style="max-width: 280px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: inline-block;">{{ $resume_file->file_name }}</span>
                        </a>
                    </small>
                </td>
                <td>
                    @if ($isAlreadyAdded)
                        <span class="badge" style="background: rgba(14, 165, 233, 0.12); color: #0284c7; border: 1px solid rgba(14, 165, 233, 0.3); font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;" title="Candidate already exists in database">
                            <i class="fa fa-user-check"></i> Already Added Candidate
                        </span>
                    @elseif ($resume_file->status == 0)
                        <span class="badge" style="background: rgba(246, 166, 9, 0.12); color: #d97706; border: 1px solid rgba(246, 166, 9, 0.3); font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa fa-hourglass-half"></i> Pending
                        </span>
                    @elseif ($resume_file->status == 1)
                        <span class="badge" style="background: rgba(37, 194, 66, 0.12); color: #16a34a; border: 1px solid rgba(37, 194, 66, 0.3); font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa fa-circle-check"></i> Success
                        </span>
                    @elseif ($resume_file->status == 2)
                        <span class="badge" style="background: rgba(255, 76, 97, 0.12); color: #e11d48; border: 1px solid rgba(255, 76, 97, 0.3); font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa fa-circle-xmark"></i> Failed
                        </span>
                    @elseif ($resume_file->status == 3)
                        <span class="badge" style="background: rgba(91, 100, 120, 0.12); color: #475569; border: 1px solid rgba(91, 100, 120, 0.3); font-size: 11px; padding: 5px 10px; border-radius: 20px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                            <i class="fa fa-clock"></i> Send To Queue
                        </span>
                    @endif
                </td>
                <td>
                    @if (!empty($resume_file->candidate_id))
                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                            <button type="button" class="btn btn-sm" onclick="openDetails({{ $resume_file->candidate_id }})" title="View Candidate Profile" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: rgba(63, 62, 237, 0.1); color: #3F3EED; border: 1px solid rgba(63, 62, 237, 0.25); cursor: pointer; padding: 0;">
                                <i class="fa fa-eye" style="font-size: 13px;"></i>
                            </button>
                            <a target="_blank" class="btn btn-sm" href="{{ route('candidate.edit', $resume_file->candidate_id ?? 0) }}" title="Edit Candidate" style="width: 32px; height: 32px; border-radius: 8px; display: inline-flex; align-items: center; justify-content: center; background: rgba(37, 194, 66, 0.1); color: #16a34a; border: 1px solid rgba(37, 194, 66, 0.25); text-decoration: none; padding: 0;">
                                <i class="fa fa-pen-to-square" style="font-size: 13px;"></i>
                            </a>
                        </div>
                        @if ($isAlreadyAdded)
                            <small class="d-block text-muted mt-1" style="font-size: 11px; font-weight: 500;">Already in Database</small>
                        @endif
                    @else
                        <small class="text-danger fw-bold" style="font-size: 12px;">{{ $resume_file->error_message ?: '-' }}</small>
                    @endif
                </td>
                @php
                    $pScore = $resume_file->parser_data_percentage;
                    if (empty($pScore) && !empty($resume_file->candidate_id) && function_exists('calculateCandidateDataPercentage')) {
                        $pScore = calculateCandidateDataPercentage($resume_file->candidate_id);
                    }
                @endphp
                <td>
                    @if (!empty($pScore))
                        <span class="badge" style="background: rgba(63, 62, 237, 0.08); color: #3F3EED; font-weight: 700; border-radius: 6px; padding: 4px 8px; font-family: 'JetBrains Mono', monospace;">{{ $pScore }}%</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    @if (!empty($resume_file->edited_data_percentage))
                        <span class="badge" style="background: rgba(91, 100, 120, 0.08); color: #475569; font-weight: 700; border-radius: 6px; padding: 4px 8px; font-family: 'JetBrains Mono', monospace;">{{ $resume_file->edited_data_percentage }}%</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td style="font-size: 12px; color: #5B6478; white-space: nowrap;">{{ date('M d, Y', strtotime($resume_file->created_at)) }}</td>
                <td style="font-size: 12px; color: #5B6478; white-space: nowrap;">{{ $resume_file->edit_date ? date('M d, Y', strtotime($resume_file->edit_date)) : '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center py-5" style="color: #5B6478;">
                    <i class="fa fa-folder-open mb-2" style="font-size: 32px; opacity: 0.4;"></i>
                    <p class="mb-0 fw-medium">No resume records found matching the filter.</p>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

<div class="p-3 d-flex justify-content-between align-items-center">
    {{ $all_resume_file->links() }}
</div>

<script>
    function updateCountValues(total, success, pending, failed, edit_resumes) {
        $('#totalCount').text(total);
        $('#successCount').text(success);
        $('#pendingCount').text(pending);
        $('#failedCount').text(failed);
        $('#edit_resumes').text(edit_resumes);
    }

    var total = {{ $all_resume_file->total() ?? 0 }};
    var success = {{ $success_all_resume_file->total() ?? 0 }};
    var pending = {{ $pending_all_resume_file->total() ?? 0 }};
    var failed = {{ $failed_all_resume_file->total() ?? 0 }};
    var edit_resumes = {{ !empty($edit_resumes) ? $edit_resumes->total() : 0 }};
    updateCountValues(total, success, pending, failed, edit_resumes);
</script>
