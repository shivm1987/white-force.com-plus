@extends('master.master')

@section('title', 'My Incentive Claims')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-gradient-info text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white"><i class="fa fa-list-alt me-2"></i> My Incentive Claims & Balance History</h5>
                        <a href="{{ route('incentive.claim_form') }}" class="btn btn-light btn-sm font-weight-bold">
                            <i class="fa fa-plus me-1"></i> Apply New Claim
                        </a>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Claim Code</th>
                                        <th>Dept / Period</th>
                                        <th>Candidate Count</th>
                                        <th>Gross Claim</th>
                                        <th>60% Immediate Payout</th>
                                        <th>40% Retention Balance</th>
                                        <th>Status</th>
                                        <th>Submitted On</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($claims as $c)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $c->claim_code }}</strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-soft-secondary text-dark text-uppercase">{{ $c->department }}</span>
                                            <div class="small text-muted">{{ $c->period }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $c->claimed_candidate_count }} Candidates</span>
                                            @if($c->department == 'offrole' && $c->quarterly_overflow_candidate_count > 0)
                                                <div class="small text-warning font-weight-bold">+{{ $c->quarterly_overflow_candidate_count }} Overflow to Quarter</div>
                                            @endif
                                        </td>
                                        <td>₹{{ number_format($c->gross_claim_amount, 2) }}</td>
                                        <td class="text-success font-weight-bold">₹{{ number_format($c->immediate_payout_60_percent, 2) }}</td>
                                        <td class="text-warning font-weight-bold">₹{{ number_format($c->hold_balance_40_percent, 2) }}</td>
                                        <td>
                                            @if($c->status == 'submitted')
                                                <span class="badge bg-warning text-dark">Pending Review</span>
                                            @elseif($c->status == 'approved')
                                                <span class="badge bg-success">Approved / Disbursed</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($c->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $c->created_at->format('d M Y, h:i A') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">
                                            <i class="fa fa-inbox fa-2x mb-2 text-secondary"></i>
                                            <p class="mb-0">No incentive claims submitted yet.</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end mt-3">
                            {{ $claims->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
