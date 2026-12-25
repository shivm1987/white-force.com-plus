@extends('master.master')

@section('title', 'Online Incentive Claim Application')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-gradient-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white"><i class="fa fa-money me-2"></i> Online Incentive Claim Application</h5>
                        <span class="badge bg-light text-dark font-weight-bold">Opening Balance: ₹{{ number_format($openingBalance, 2) }}</span>
                    </div>
                    <div class="card-body">
                        
                        <!-- Claim Cycle Selector Tabs -->
                        <ul class="nav nav-pills mb-4 nav-justified bg-light p-2 rounded border">
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold {{ ($claimCycle ?? 'monthly') === 'monthly' ? 'active bg-primary text-white shadow-sm' : 'text-secondary' }}" href="{{ route('incentive.claim_form', ['claim_cycle' => 'monthly', 'period' => $period]) }}">
                                    <i class="fa fa-calendar me-1"></i> 1. Monthly Incentive Claim
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold {{ ($claimCycle ?? '') === 'quarterly' ? 'active bg-success text-white shadow-sm' : 'text-secondary' }}" href="{{ route('incentive.claim_form', ['claim_cycle' => 'quarterly', 'period' => $period]) }}">
                                    <i class="fa fa-trophy me-1"></i> 2. Quarterly Claim (31+ Overflow)
                                </a>
                            </li>
                            @if(str_contains($department ?? '', 'onrole'))
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold {{ ($claimCycle ?? '') === 'retention_release' ? 'active bg-warning text-dark shadow-sm' : 'text-secondary' }}" href="{{ route('incentive.claim_form', ['claim_cycle' => 'retention_release', 'period' => $period]) }}">
                                    <i class="fa fa-unlock-alt me-1"></i> 3. Apply for 40% Hold Release
                                </a>
                            </li>
                            @endif
                        </ul>

                        <form id="claimCalcForm" action="{{ route('incentive.store_claim') }}" method="POST">
                            <input type="hidden" name="claim_cycle" value="{{ $claimCycle ?? 'monthly' }}">
                            @csrf
                            
                            <!-- Filters Header -->
                            <div class="row mb-4 bg-light p-3 rounded align-items-center">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <label class="form-label font-weight-bold text-dark">Active User Category</label>
                                    <input type="hidden" name="department" id="departmentSelect" value="{{ $department }}">
                                    <div class="form-control bg-white font-weight-bold text-primary border">
                                        <i class="fa fa-briefcase me-1"></i> {{ strtoupper(Auth::user()->software_category ?? 'onrole') }}
                                    </div>
                                </div>

                                <div class="col-md-4 mb-2 mb-md-0">
                                    <label class="form-label font-weight-bold text-dark">Claim Period (Month/Year)</label>
                                    <input type="month" name="period" id="periodSelect" value="{{ $period }}" class="form-control" onchange="triggerCalculation()">
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100 font-weight-bold shadow-sm" onclick="triggerCalculation()">
                                        <i class="fa fa-calculator me-1"></i> Calculate Incentive
                                    </button>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Joined Candidate List & Invoice Matcher with Realization & Duplication Check -->
                                <div class="col-lg-7">
                                    <div class="card border shadow-sm mb-4">
                                        <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                                            <span class="font-weight-bold text-dark">
                                                <i class="fa fa-check-square-o me-2 text-success"></i> Select Joined Candidates & Link Invoice
                                            </span>
                                            <!-- Self vs Team Filter Buttons -->
                                            <div class="btn-group btn-group-sm" role="group">
                                                <button type="button" class="btn btn-outline-secondary active" onclick="filterCandidates('all', this)">
                                                    All ({{ count($candidates) }})
                                                </button>
                                                <button type="button" class="btn btn-outline-success" onclick="filterCandidates('self', this)">
                                                    <i class="fa fa-user me-1"></i> Self ({{ $selfCandidateCount }})
                                                </button>
                                                <button type="button" class="btn btn-outline-info" onclick="filterCandidates('team', this)">
                                                    <i class="fa fa-users me-1"></i> Team ({{ $teamCandidateCount }})
                                                </button>
                                            </div>
                                        </div>
                                        <div class="card-body p-0">
                                            @if(($claimCycle ?? 'monthly') === 'retention_release')
                                                <!-- Retention Release Panel for 40% Hold -->
                                                <div class="p-3">
                                                    <h6 class="font-weight-bold text-dark border-bottom pb-2">
                                                        <i class="fa fa-lock text-warning me-1"></i> On-Role 40% Retention Hold Release Claims
                                                    </h6>
                                                    @if(empty($retentionHoldClaims) || $retentionHoldClaims->isEmpty())
                                                        <div class="text-center p-4 text-muted">
                                                            <i class="fa fa-info-circle fa-2x mb-2 text-info"></i>
                                                            <p class="mb-0">No past 40% hold retention balances available for release application.</p>
                                                        </div>
                                                    @else
                                                        <div class="table-responsive">
                                                            <table class="table table-bordered align-middle mb-0">
                                                                <thead class="table-light">
                                                                    <tr>
                                                                        <th>Claim Code</th>
                                                                        <th>Period</th>
                                                                        <th>Gross Claim</th>
                                                                        <th>40% Hold Amount</th>
                                                                        <th>Elapsed Time</th>
                                                                        <th>Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach($retentionHoldClaims as $rc)
                                                                    <tr>
                                                                        <td><strong>{{ $rc->claim_code }}</strong></td>
                                                                        <td>{{ $rc->period }}</td>
                                                                        <td>₹{{ number_format($rc->gross_claim_amount, 2) }}</td>
                                                                        <td><strong class="text-success">₹{{ number_format($rc->hold_balance_40_percent, 2) }}</strong></td>
                                                                        <td>
                                                                            @if($rc->is_eligible_for_release)
                                                                                <span class="badge bg-success"><i class="fa fa-check-circle me-1"></i> {{ $rc->days_elapsed }} Days (Eligible)</span>
                                                                            @else
                                                                                <span class="badge bg-warning text-dark"><i class="fa fa-clock-o me-1"></i> {{ $rc->days_elapsed }} / 30 Days</span>
                                                                            @endif
                                                                        </td>
                                                                        <td>
                                                                            @if($rc->is_eligible_for_release)
                                                                                <button type="submit" name="retention_claim_id" value="{{ $rc->id }}" class="btn btn-sm btn-success font-weight-bold shadow-sm">
                                                                                    <i class="fa fa-paper-plane me-1"></i> Apply for 40% Release
                                                                                </button>
                                                                            @else
                                                                                <button type="button" disabled class="btn btn-sm btn-secondary font-weight-bold" title="Available in {{ $rc->days_remaining }} days">
                                                                                    <i class="fa fa-lock me-1"></i> Available in {{ $rc->days_remaining }} Days
                                                                                </button>
                                                                            @endif
                                                                        </td>
                                                                    </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    @endif
                                                </div>
                                            @elseif($candidates->isEmpty())
                                                <div class="p-5 text-center text-muted">
                                                    <i class="fa fa-folder-open-o fa-3x mb-3 text-secondary" style="font-size: 48px; color: #a0aec0;"></i>
                                                    <h6 class="text-secondary font-weight-bold">No joined candidates found for Self or Team in the selected period.</h6>
                                                    <p class="small text-muted mb-0">Select a month where candidates have joining status confirmed.</p>
                                                </div>
                                            @else
                                                <div class="table-responsive">
                                                    <table class="table table-hover align-middle mb-0">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th width="40"><input type="checkbox" id="selectAll" onclick="toggleSelectAll(this)"></th>
                                                                <th>Ownership</th>
                                                                <th>Candidate Name</th>
                                                                <th>Company / CTC</th>
                                                                <th>Invoice No. & Realization Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($candidates as $c)
                                                            @php
                                                                $isSelf = ($c->owner == Auth::id());
                                                                $isEligible = !$c->is_already_claimed && ($c->payroll_eligible ?? true);
                                                            @endphp
                                                            <tr class="candidate-row {{ $isSelf ? 'row-self' : 'row-team' }}">
                                                                <td>
                                                                    @if(!$isEligible)
                                                                        <input type="checkbox" disabled class="candidate-check" title="{{ $c->payroll_status_reason ?? 'Ineligible' }}">
                                                                    @else
                                                                        <input type="checkbox" name="pipeline_ids[]" value="{{ $c->id }}" class="candidate-check" onchange="triggerCalculation()">
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if($isSelf)
                                                                        <span class="badge bg-success text-white"><i class="fa fa-user me-1"></i> Self Direct</span>
                                                                    @else
                                                                        <span class="badge bg-info text-white"><i class="fa fa-users me-1"></i> Team: {{ $c->ownerUser->name ?? 'Recruiter' }}</span>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    <strong class="text-dark">{{ $c->candidate->name ?? 'N/A' }}</strong>
                                                                    <div class="small text-muted">Aadhaar: {{ $c->candidate->aadhar_card ?? 'N/A' }}</div>
                                                                    @if(str_contains($department, 'offrole'))
                                                                        @if(!($c->payroll_onboarded ?? false))
                                                                            <div class="mt-1"><span class="badge bg-danger text-white" title="{{ $c->payroll_status_reason }}"><i class="fa fa-times-circle me-1"></i> Not Onboarded in Payroll</span></div>
                                                                        @elseif(!($c->payroll_eligible ?? false))
                                                                            <div class="mt-1"><span class="badge bg-secondary text-white" title="{{ $c->payroll_status_reason }}"><i class="fa fa-lock me-1"></i> Already Claimed</span></div>
                                                                        @else
                                                                            <div class="mt-1"><span class="badge bg-success text-white"><i class="fa fa-check-circle me-1"></i> Payroll Verified (UID Matched)</span></div>
                                                                        @endif
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    {{ $c->client->company_name ?? ($c->position->findClientGet->company_name ?? 'N/A') }}
                                                                    <div><span class="badge bg-light text-primary border">₹{{ number_format($c->offerd_ctc ?? 0) }}</span></div>
                                                                </td>
                                                                <td>
                                                                    @if($c->is_already_claimed)
                                                                        <span class="badge bg-secondary"><i class="fa fa-lock me-1"></i> Already Claimed</span>
                                                                    @elseif(str_contains($department, 'offrole'))
                                                                        <span class="badge bg-light text-success border font-weight-bold p-2"><i class="fa fa-check-circle me-1 text-success"></i> Exempt (Off-Role)</span>
                                                                    @else
                                                                        <div class="input-group input-group-sm mb-1">
                                                                            <input type="text" value="{{ $c->invoice_no }}" class="form-control invoice-input" placeholder="Enter Invoice #" onchange="saveInvoice({{ $c->id }}, this.value)">
                                                                            <button class="btn btn-outline-secondary" type="button" title="Saved automatically on edit"><i class="fa fa-save"></i></button>
                                                                        </div>
                                                                        <div id="status-badge-{{ $c->id }}">
                                                                            @if($c->invoice_no)
                                                                                @if($c->is_invoice_paid)
                                                                                    <span class="badge bg-success"><i class="fa fa-check-circle me-1"></i> Invoice Paid (0 Pending)</span>
                                                                                @else
                                                                                    <span class="badge bg-danger"><i class="fa fa-exclamation-triangle me-1"></i> Unpaid: ₹{{ number_format($c->invoice_pending_amount) }} Pending</span>
                                                                                @endif
                                                                            @else
                                                                                <span class="badge bg-light text-muted border">Enter Invoice #</span>
                                                                            @endif
                                                                        </div>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Real-time Calculation Panel with Realization & Eligibility Notice -->
                                <div class="col-lg-5">
                                    <div class="card border shadow-sm">
                                        <div class="card-header bg-white font-weight-bold text-dark border-bottom">
                                            <i class="fa fa-line-chart me-2 text-primary"></i> Incentive Calculation Preview
                                        </div>
                                        <div class="card-body">
                                            <div id="ineligibleAlert" class="alert alert-warning small p-2 mb-3" style="display: none;">
                                                <i class="fa fa-exclamation-circle me-1"></i> <span id="ineligibleMsg">Some candidates are ineligible due to unpaid invoices or previous claims.</span>
                                            </div>

                                            <div id="onroleCalcBox">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Opening Balance:</span>
                                                    <strong id="dispOpeningBal">₹{{ number_format($openingBalance, 2) }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Gross Calculated Claim:</span>
                                                    <strong id="dispGrossClaim" class="text-primary">₹0.00</strong>
                                                </div>
                                                
                                                <div class="bg-light p-2 rounded mb-3 border">
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <span><i class="fa fa-user text-success me-1"></i> Self Direct Incentive:</span>
                                                        <strong id="dispSelfIncentive" class="text-success">₹0.00</strong>
                                                    </div>
                                                    <div class="d-flex justify-content-between small">
                                                        <span><i class="fa fa-users text-info me-1"></i> Team Override Incentive:</span>
                                                        <strong id="dispTeamIncentive" class="text-info">₹0.00</strong>
                                                    </div>
                                                </div>

                                                <hr>
                                                <div class="d-flex justify-content-between mb-2 text-success font-weight-bold">
                                                    <span>60% Immediate Payout:</span>
                                                    <span id="dispPayout60">₹0.00</span>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2 text-warning font-weight-bold">
                                                    <span>40% Retention Balance (Hold):</span>
                                                    <span id="dispHold40">₹0.00</span>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between mb-3 bg-light p-3 rounded border">
                                                    <span class="font-weight-bold text-dark">Total Cash Disbursed:</span>
                                                    <h4 class="mb-0 text-success font-weight-bold" id="dispTotalDisbursed">₹{{ number_format($openingBalance, 2) }}</h4>
                                                </div>
                                            </div>

                                            <div id="offroleCalcBox" style="display: none;">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Self Closures Count:</span>
                                                    <strong id="dispOffroleSelfCount" class="text-success">0</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Team Closures Count:</span>
                                                    <strong id="dispOffroleTeamCount" class="text-info">0</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span class="text-muted">Matched Invoice Headcount:</span>
                                                    <strong id="dispMatchedCount" class="text-dark">0</strong>
                                                </div>
                                                <hr>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Monthly Slab Count (31 Cap):</span>
                                                    <strong id="dispMonthlyCount" class="badge bg-success">0</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Quarterly Overflow Count:</span>
                                                    <strong id="dispOverflowCount" class="badge bg-warning text-dark">0</strong>
                                                </div>
                                                <hr>
                                                <div class="bg-light p-3 rounded border mb-3">
                                                    <div class="small font-weight-bold text-muted mb-2">Payout Breakdown:</div>
                                                    <div class="d-flex justify-content-between small mb-1">
                                                        <span>Self Direct Payout (Full Rate):</span>
                                                        <strong id="dispOffroleSelfPayout" class="text-success">₹0.00</strong>
                                                    </div>
                                                    <div class="d-flex justify-content-between small">
                                                        <span>Team Override Payout (Manager Rate):</span>
                                                        <strong id="dispOffroleTeamPayout" class="text-info">₹0.00</strong>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label small font-weight-bold text-dark">Recruiter Remarks</label>
                                                <textarea name="recruiter_remarks" class="form-control" rows="2" placeholder="Add any claim notes or invoice details..."></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-success w-100 font-weight-bold btn-lg shadow-sm">
                                                <i class="fa fa-paper-plane me-1"></i> Submit Incentive Claim
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function saveInvoice(pipelineId, invoiceNo) {
    if (!invoiceNo.trim()) return;
    
    fetch('{{ route("incentive.update_pipeline_invoice") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            pipeline_id: pipelineId,
            invoice_no: invoiceNo
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const badgeContainer = document.getElementById('status-badge-' + pipelineId);
            if (data.is_paid) {
                badgeContainer.innerHTML = '<span class="badge bg-success"><i class="fa fa-check-circle me-1"></i> Invoice Paid (0 Pending)</span>';
            } else {
                badgeContainer.innerHTML = '<span class="badge bg-danger"><i class="fa fa-exclamation-triangle me-1"></i> Unpaid: ₹' + data.pending_amount.toLocaleString() + ' Pending</span>';
            }
            triggerCalculation();
        }
    })
    .catch(err => console.error('Save Invoice Error:', err));
}

function filterCandidates(type, btn) {
    const btnGroup = btn.parentElement.querySelectorAll('.btn');
    btnGroup.forEach(b => b.classList.remove('active', 'btn-secondary', 'btn-success', 'btn-info'));
    
    btn.classList.add('active');
    if (type === 'self') btn.classList.add('btn-success');
    else if (type === 'team') btn.classList.add('btn-info');
    else btn.classList.add('btn-secondary');

    const rows = document.querySelectorAll('.candidate-row');
    rows.forEach(r => {
        if (type === 'all') {
            r.style.display = '';
        } else if (type === 'self') {
            r.style.display = r.classList.contains('row-self') ? '' : 'none';
        } else if (type === 'team') {
            r.style.display = r.classList.contains('row-team') ? '' : 'none';
        }
    });
}

function toggleSelectAll(master) {
    const visibleChecks = Array.from(document.querySelectorAll('.candidate-row'))
        .filter(r => r.style.display !== 'none')
        .map(r => r.querySelector('.candidate-check'))
        .filter(c => !c.disabled);

    visibleChecks.forEach(c => c.checked = master.checked);
    triggerCalculation();
}

function triggerCalculation() {
    const dept = document.getElementById('departmentSelect').value;
    const period = document.getElementById('periodSelect').value;
    
    if (dept === 'offrole') {
        document.getElementById('onroleCalcBox').style.display = 'none';
        document.getElementById('offroleCalcBox').style.display = 'block';
    } else {
        document.getElementById('onroleCalcBox').style.display = 'block';
        document.getElementById('offroleCalcBox').style.display = 'none';
    }

    const selectedIds = Array.from(document.querySelectorAll('.candidate-check:checked')).map(c => c.value);
    const invoiceInputs = Array.from(document.querySelectorAll('.invoice-input')).map(i => i.value).filter(v => v.trim() !== '');

    fetch('{{ route("incentive.calculate") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            department: dept,
            period: period,
            pipeline_ids: selectedIds,
            invoice_numbers: invoiceInputs
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === 'success') {
            const alertBox = document.getElementById('ineligibleAlert');
            if (data.ineligible_count && data.ineligible_count > 0) {
                alertBox.style.display = 'block';
                document.getElementById('ineligibleMsg').innerText = data.ineligible_count + ' candidate(s) are excluded due to unpaid invoices (pending amount > 0) or previous claims.';
            } else {
                alertBox.style.display = 'none';
            }

            if (dept === 'onrole') {
                document.getElementById('dispGrossClaim').innerText = '₹' + data.gross_claim.toFixed(2);
                document.getElementById('dispSelfIncentive').innerText = '₹' + (data.self_incentive_total || 0).toFixed(2);
                document.getElementById('dispTeamIncentive').innerText = '₹' + (data.team_incentive_total || 0).toFixed(2);
                document.getElementById('dispPayout60').innerText = '₹' + data.immediate_payout_60.toFixed(2);
                document.getElementById('dispHold40').innerText = '₹' + data.hold_balance_40.toFixed(2);
                document.getElementById('dispTotalDisbursed').innerText = '₹' + data.total_cash_disbursed.toFixed(2);
            } else {
                document.getElementById('dispOffroleSelfCount').innerText = data.self_count || 0;
                document.getElementById('dispOffroleTeamCount').innerText = data.team_count || 0;
                document.getElementById('dispMatchedCount').innerText = data.matched_invoice_count;
                document.getElementById('dispMonthlyCount').innerText = data.monthly_slab_candidate_count;
                document.getElementById('dispOverflowCount').innerText = data.quarterly_overflow_count;
                document.getElementById('dispOffroleSelfPayout').innerText = '₹' + (data.self_payout || 0).toFixed(2);
                document.getElementById('dispOffroleTeamPayout').innerText = '₹' + (data.team_payout || 0).toFixed(2);
            }
        }
    })
    .catch(err => console.error('Calculation Error:', err));
}
</script>
@endsection
