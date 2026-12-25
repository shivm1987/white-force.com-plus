@extends('master.master')

@section('title', 'Accounts Incentive Approval Panel')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-gradient-dark text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white"><i class="fa fa-check-circle me-2"></i> Accounts & Finance Incentive Approval Panel</h5>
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
                                        <th>Recruiter</th>
                                        <th>Dept / Period</th>
                                        <th>Candidates Billed</th>
                                        <th>60% Payout</th>
                                        <th>40% Retention</th>
                                        <th>Hierarchy Payouts</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($claims as $c)
                                    <tr>
                                        <td>
                                            <strong class="text-primary">{{ $c->claim_code }}</strong>
                                        </td>
                                        <td>
                                            <strong class="text-dark">{{ $c->user->name ?? 'N/A' }}</strong>
                                            <div class="small text-muted">{{ $c->user->email ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-soft-info text-dark text-uppercase">{{ $c->department }}</span>
                                            <div class="small text-muted">{{ $c->period }}</div>
                                        </td>
                                        <td>
                                            <span class="badge bg-primary">{{ $c->matched_invoice_candidate_count }} / {{ $c->claimed_candidate_count }} Billed</span>
                                        </td>
                                        <td class="text-success font-weight-bold">₹{{ number_format($c->immediate_payout_60_percent, 2) }}</td>
                                        <td class="text-warning font-weight-bold">₹{{ number_format($c->hold_balance_40_percent, 2) }}</td>
                                        <td>
                                            <button class="btn btn-outline-info btn-sm" data-bs-toggle="modal" data-bs-target="#hierarchyModal{{ $c->id }}">
                                                <i class="fa fa-sitemap me-1"></i> View Hierarchy
                                            </button>
                                        </td>
                                        <td>
                                            @if($c->status == 'submitted')
                                                <span class="badge bg-warning text-dark">Awaiting Approval</span>
                                            @elseif($c->status == 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($c->status) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($c->status == 'submitted')
                                                <form action="{{ route('incentive.approve', $c->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success btn-sm font-weight-bold" onclick="return confirm('Approve this incentive claim and release 60% payout?')">
                                                        <i class="fa fa-check me-1"></i> Approve
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">Completed</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Hierarchy Modal -->
                                    <div class="modal fade" id="hierarchyModal{{ $c->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-dark text-white">
                                                    <h5 class="modal-title text-white">Hierarchy Payout Audit: {{ $c->claim_code }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <ul class="list-group">
                                                        @forelse($c->payoutLogs as $log)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <strong>{{ $log->user->name ?? 'User #' . $log->user_id }}</strong>
                                                                    <span class="badge bg-secondary ms-1">{{ $log->role_name }}</span>
                                                                </div>
                                                                <strong class="text-success">₹{{ number_format($log->payout_amount, 2) }}</strong>
                                                            </li>
                                                        @empty
                                                            <li class="list-group-item text-muted text-center">No hierarchy logs generated.</li>
                                                        @endforelse
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">
                                            <i class="fa fa-check-square-o fa-2x mb-2 text-secondary"></i>
                                            <p class="mb-0">No pending incentive claims for approval.</p>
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
