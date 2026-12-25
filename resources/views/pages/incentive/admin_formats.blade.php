@extends('master.master')

@section('title', 'Admin Incentive Slab Manager & Hierarchy Override')

@section('content')
<div class="content-body">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-lg">
                    <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-white"><i class="fa fa-sliders me-2"></i> Admin Incentive Formats & Hierarchy Manager</h5>
                        <div>
                            <span class="badge bg-light text-dark font-weight-bold p-2"><i class="fa fa-tag me-1 text-primary"></i> Active Category: {{ strtoupper($softwareCategory) }}</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Cycle Sub-Tabs (Monthly vs Quarterly vs Hierarchy) -->
                        <ul class="nav nav-tabs mb-4" id="formatCycleTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active font-weight-bold" id="monthly-tab" data-bs-toggle="tab" data-bs-target="#monthly-panel" type="button" role="tab">
                                    <i class="fa fa-calendar me-1 text-primary"></i> Monthly Incentive Slabs
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link font-weight-bold" id="quarterly-tab" data-bs-toggle="tab" data-bs-target="#quarterly-panel" type="button" role="tab">
                                    <i class="fa fa-calendar-check-o me-1 text-warning"></i> Quarterly Incentive Slabs (31+ Overflow)
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link font-weight-bold" id="hierarchy-tab" data-bs-toggle="tab" data-bs-target="#hierarchy-panel" type="button" role="tab">
                                    <i class="fa fa-sitemap me-1 text-success"></i> Recruiter Hierarchy Override
                                </button>
                            </li>
                        </ul>

                        <!-- Tab Content Panels -->
                        <div class="tab-content" id="formatCycleTabContent">
                            
                            <!-- 1. MONTHLY SLABS PANEL -->
                            <div class="tab-pane fade show active" id="monthly-panel" role="tabpanel">
                                @php
                                    $monthlyFormat = $formats->firstWhere('claim_cycle', 'monthly');
                                @endphp
                                @if($monthlyFormat)
                                    <div class="card border shadow-sm">
                                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong class="text-dark"><i class="fa fa-table me-2 text-primary"></i> {{ $monthlyFormat->name }}</strong>
                                                <span class="badge bg-primary ms-2">MONTHLY FORMAT</span>
                                            </div>
                                            <button class="btn btn-sm btn-primary font-weight-bold" onclick="openAddSlabModal({{ $monthlyFormat->id }}, 'monthly')">
                                                <i class="fa fa-plus me-1"></i> Add Monthly Slab
                                            </button>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Slab Type</th>
                                                            <th>Candidate Count / CTC Range</th>
                                                            <th>Recruiter Share</th>
                                                            <th>Manager Share</th>
                                                            <th>Sr. Manager Share</th>
                                                            <th>GM Share</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($monthlyFormat->slabs as $slab)
                                                        <tr class="{{ $slab->min_value >= 31 ? 'table-warning' : '' }}">
                                                            <td>
                                                                <span class="badge bg-soft-secondary text-dark text-capitalize">{{ $slab->slab_type }}</span>
                                                            </td>
                                                            <td>
                                                                <strong>{{ number_format($slab->min_value) }}</strong> - 
                                                                <strong>{{ $slab->max_value > 0 ? number_format($slab->max_value) : 'Infinity (31+ Cap)' }}</strong>
                                                            </td>
                                                            <td class="text-success font-weight-bold">
                                                                {{ $slab->rate_type == 'percentage' ? $slab->recruiter_payout . '%' : '₹' . number_format($slab->recruiter_payout) }}
                                                            </td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->manager_payout . '%' : '₹' . number_format($slab->manager_payout) }}</td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->sr_manager_payout . '%' : '₹' . number_format($slab->sr_manager_payout) }}</td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->gm_payout . '%' : '₹' . number_format($slab->gm_payout) }}</td>
                                                            <td>
                                                                <button class="btn btn-sm btn-outline-warning me-1" onclick='openEditSlabModal(@json($slab))'>
                                                                    <i class="fa fa-pencil"></i> Edit
                                                                </button>
                                                                <a href="{{ route('incentive.delete_slab', $slab->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this slab?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center py-4 text-muted">
                                                                No monthly slabs configured yet.
                                                            </td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- 2. QUARTERLY SLABS PANEL -->
                            <div class="tab-pane fade" id="quarterly-panel" role="tabpanel">
                                @php
                                    $quarterlyFormat = $formats->firstWhere('claim_cycle', 'quarterly');
                                @endphp
                                @if($quarterlyFormat)
                                    <div class="card border shadow-sm">
                                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong class="text-dark"><i class="fa fa-clock-o me-2 text-warning"></i> {{ $quarterlyFormat->name }}</strong>
                                                <span class="badge bg-warning text-dark ms-2">QUARTERLY FORMAT (31+ Spillover Slabs)</span>
                                            </div>
                                            <button class="btn btn-sm btn-warning font-weight-bold text-dark" onclick="openAddSlabModal({{ $quarterlyFormat->id }}, 'quarterly')">
                                                <i class="fa fa-plus me-1"></i> Add Quarterly Slab
                                            </button>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="table-responsive">
                                                <table class="table table-hover align-middle mb-0">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Slab Type</th>
                                                            <th>Quarterly Overflow Candidate Range</th>
                                                            <th>Recruiter Share</th>
                                                            <th>Manager Share</th>
                                                            <th>Sr. Manager Share</th>
                                                            <th>GM Share</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @forelse($quarterlyFormat->slabs as $slab)
                                                        <tr>
                                                            <td>
                                                                <span class="badge bg-warning text-dark text-capitalize">{{ $slab->slab_type }}</span>
                                                            </td>
                                                            <td>
                                                                <strong>{{ number_format($slab->min_value) }}</strong> - 
                                                                <strong>{{ $slab->max_value > 0 ? number_format($slab->max_value) : '100+ (Unlimited)' }}</strong>
                                                            </td>
                                                            <td class="text-success font-weight-bold">
                                                                {{ $slab->rate_type == 'percentage' ? $slab->recruiter_payout . '%' : '₹' . number_format($slab->recruiter_payout) }}
                                                            </td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->manager_payout . '%' : '₹' . number_format($slab->manager_payout) }}</td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->sr_manager_payout . '%' : '₹' . number_format($slab->sr_manager_payout) }}</td>
                                                            <td>{{ $slab->rate_type == 'percentage' ? $slab->gm_payout . '%' : '₹' . number_format($slab->gm_payout) }}</td>
                                                            <td>
                                                                <button class="btn btn-sm btn-outline-warning me-1" onclick='openEditSlabModal(@json($slab))'>
                                                                    <i class="fa fa-pencil"></i> Edit
                                                                </button>
                                                                <a href="{{ route('incentive.delete_slab', $slab->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this slab?')">
                                                                    <i class="fa fa-trash"></i>
                                                                </a>
                                                            </td>
                                                        </tr>
                                                        @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center py-4 text-muted">
                                                                No quarterly slabs configured yet. Click <strong>Add Quarterly Slab</strong> to create one.
                                                            </td>
                                                        </tr>
                                                        @endforelse
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- 3. RECRUITER HIERARCHY OVERRIDE PANEL -->
                            <div class="tab-pane fade" id="hierarchy-panel" role="tabpanel">
                                <div class="card border shadow-sm">
                                    <div class="card-header bg-white font-weight-bold text-dark border-bottom">
                                        <i class="fa fa-sitemap me-2 text-success"></i> Recruiter Hierarchy Reporting Override ({{ strtoupper($softwareCategory) }})
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="p-3 bg-light border-bottom small text-muted">
                                            <i class="fa fa-info-circle me-1"></i> Admin Recruiter ka <strong>Assistant Manager</strong> aur <strong>Senior Manager</strong> change kar sakta hai.
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Recruiter Name</th>
                                                        <th>Assigned Assistant Manager</th>
                                                        <th>Assigned Senior Manager</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($recruiters as $r)
                                                    <tr>
                                                        <td>
                                                            <strong class="text-dark">{{ $r->name }}</strong>
                                                            <div class="small text-muted">{{ $r->email }}</div>
                                                        </td>
                                                        <td>
                                                            <strong class="text-primary">{{ $r->parent->name ?? 'Not Assigned' }}</strong>
                                                        </td>
                                                        <td>
                                                            <strong class="text-info">{{ $r->parent && $r->parent->parent ? $r->parent->parent->name : 'Not Assigned' }}</strong>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-sm btn-outline-primary font-weight-bold" onclick='openHierarchyModal(@json($r))'>
                                                                <i class="fa fa-user-plus me-1"></i> Change Hierarchy
                                                            </button>
                                                        </td>
                                                    </tr>
                                                    @empty
                                                    <tr>
                                                        <td colspan="4" class="text-center py-4 text-muted">
                                                            No active recruiters found in {{ $softwareCategory }}.
                                                        </td>
                                                    </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Slab Modal -->
<div class="modal fade" id="slabModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('incentive.save_slab') }}" method="POST">
            @csrf
            <input type="hidden" name="slab_id" id="slab_id">
            <input type="hidden" name="incentive_format_id" id="modal_format_id">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title text-white" id="slabModalTitle">Add / Edit Incentive Slab</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Slab Cycle / Type</label>
                            <select name="slab_type" id="modal_slab_type" class="form-select" required>
                                <option value="monthly">Monthly Slab</option>
                                <option value="quarterly">Quarterly Slab</option>
                                <option value="ctc_range">CTC Range Slab (On-Role)</option>
                                <option value="transfer">Transfer Incentive Slab</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Rate Type</label>
                            <select name="rate_type" id="modal_rate_type" class="form-select" required>
                                <option value="fixed">Fixed Amount (₹)</option>
                                <option value="percentage">Percentage (%)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Min Value (Count / CTC)</label>
                            <input type="number" step="0.01" name="min_value" id="modal_min_value" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Max Value (0 for Unlimited)</label>
                            <input type="number" step="0.01" name="max_value" id="modal_max_value" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-success">Recruiter Payout</label>
                            <input type="number" step="0.01" name="recruiter_payout" id="modal_recruiter_payout" class="form-control" placeholder="1500" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-primary">Assistant Manager / Manager Share</label>
                            <input type="number" step="0.01" name="manager_payout" id="modal_manager_payout" class="form-control" placeholder="500">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-info">Senior Manager Share</label>
                            <input type="number" step="0.01" name="sr_manager_payout" id="modal_sr_manager_payout" class="form-control" placeholder="200">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold text-warning">General Manager (GM) Share</label>
                            <input type="number" step="0.01" name="gm_payout" id="modal_gm_payout" class="form-control" placeholder="100">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Save Slab</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Change Hierarchy Modal -->
<div class="modal fade" id="hierarchyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('incentive.update_user_hierarchy') }}" method="POST">
            @csrf
            <input type="hidden" name="user_id" id="hier_user_id">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title text-white">Update Reporting Hierarchy</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Recruiter Name</label>
                        <input type="text" id="hier_user_name" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Select Assistant Manager / Team Lead (Parent)</label>
                        <select name="parent_id" id="hier_parent_id" class="form-select">
                            <option value="">-- No Assistant Manager --</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->role ?? 'User' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label font-weight-bold">Select Senior Manager (Grandparent)</label>
                        <select name="senior_manager_id" id="hier_senior_manager_id" class="form-select">
                            <option value="">-- No Senior Manager --</option>
                            @foreach($managers as $m)
                                <option value="{{ $m->id }}">{{ $m->name }} ({{ $m->role ?? 'User' }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success font-weight-bold">Save Hierarchy Mapping</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openAddSlabModal(formatId, claimCycle) {
    document.getElementById('slab_id').value = '';
    document.getElementById('modal_format_id').value = formatId;
    document.getElementById('slabModalTitle').innerText = 'Add New ' + (claimCycle.charAt(0).toUpperCase() + claimCycle.slice(1)) + ' Incentive Slab';
    document.getElementById('modal_slab_type').value = (claimCycle === 'quarterly') ? 'quarterly' : 'monthly';
    document.getElementById('modal_min_value').value = '0';
    document.getElementById('modal_max_value').value = '0';
    document.getElementById('modal_recruiter_payout').value = '0';
    document.getElementById('modal_manager_payout').value = '0';
    document.getElementById('modal_sr_manager_payout').value = '0';
    document.getElementById('modal_gm_payout').value = '0';
    
    var modal = new bootstrap.Modal(document.getElementById('slabModal'));
    modal.show();
}

function openEditSlabModal(slab) {
    document.getElementById('slab_id').value = slab.id;
    document.getElementById('modal_format_id').value = slab.incentive_format_id;
    document.getElementById('slabModalTitle').innerText = 'Edit Incentive Slab';
    document.getElementById('modal_slab_type').value = slab.slab_type;
    document.getElementById('modal_rate_type').value = slab.rate_type;
    document.getElementById('modal_min_value').value = slab.min_value;
    document.getElementById('modal_max_value').value = slab.max_value;
    document.getElementById('modal_recruiter_payout').value = slab.recruiter_payout;
    document.getElementById('modal_manager_payout').value = slab.manager_payout;
    document.getElementById('modal_sr_manager_payout').value = slab.sr_manager_payout;
    document.getElementById('modal_gm_payout').value = slab.gm_payout;

    var modal = new bootstrap.Modal(document.getElementById('slabModal'));
    modal.show();
}

function openHierarchyModal(user) {
    document.getElementById('hier_user_id').value = user.id;
    document.getElementById('hier_user_name').value = user.name;
    document.getElementById('hier_parent_id').value = user.parent_id || '';
    document.getElementById('hier_senior_manager_id').value = (user.parent && user.parent.parent_id) ? user.parent.parent_id : '';

    var modal = new bootstrap.Modal(document.getElementById('hierarchyModal'));
    modal.show();
}
</script>
@endsection
