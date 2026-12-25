<table class="table table-bordered" style="min-width: 845px">
    <thead>
        <tr>
            <th><strong>Candidate / Contact Info</strong></th>
            <th><strong>Total Joins</strong></th>
            <th><strong>Joined Positions History</strong></th>
        </tr>
    </thead>
    <tbody>
        @forelse($groupedPipelines as $mobile => $pipelines)
            @php
                $firstPipeline = $pipelines->first();
                $candidate = $firstPipeline->candidate;
            @endphp
            <tr>
                <td style="text-align: left; vertical-align: top; padding: 15px; width: 30%;">
                    <h5 class="text-dark font-w600 mb-1">{{ $candidate->name ?? 'N/A' }}</h5>
                    <p class="mb-1 text-muted"><i class="fa fa-phone me-1"></i> {{ $mobile }}</p>
                    <p class="mb-1 text-muted"><i class="fa fa-envelope me-1"></i> {{ $candidate->email ?? 'N/A' }}</p>
                    @if(!empty($candidate->aadhar_card))
                        <p class="mb-0 text-muted"><i class="fa fa-id-card me-1"></i> Aadhaar: {{ $candidate->aadhar_card }}</p>
                    @endif
                </td>
                <td style="vertical-align: top; padding: 15px; width: 15%;">
                    <span class="badge badge-lg light badge-danger font-w600" style="font-size: 14px;">
                        {{ $pipelines->count() }} Joined Stages
                    </span>
                </td>
                <td style="padding: 10px; width: 55%;">
                    <div class="table-responsive">
                        <table class="table table-sm nested-table mb-0">
                            <thead>
                                <tr>
                                    <th style="text-align: left !important;">Position</th>
                                    <th>Company / Client</th>
                                    <th>Recruiter (PCO)</th>
                                    <th>Joining Date</th>
                                    <th>Offered CTC</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pipelines as $pipeline)
                                    <tr>
                                        <td style="text-align: left !important; font-weight: 600;">
                                            {{ $pipeline->position->title ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $pipeline->position->findClientGet->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $pipeline->pco->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $pipeline->joining_date ? date('d-M-Y', strtotime($pipeline->joining_date)) : 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $pipeline->offerd_ctc ?? 'N/A' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-center p-5 text-muted">
                    No duplicate joined candidate records found matching the filters.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
