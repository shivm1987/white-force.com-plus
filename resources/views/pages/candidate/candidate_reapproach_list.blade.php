@extends('master.master')
@section('title', 'Reapproach Candidate List')
@section('content')
<style>
    th {
        text-align: center;
        padding: 12px 10px;
        font-size: 14px !important;
        color: black;
        font-weight: bold !important;
        background-color: #f8f9fa;
    }

    td {
        text-align: center;
        font-weight: 500 !important;
        font-size: 13px !important;
        color: black;
    }

    .table-scroll {
        max-height: 600px; 
        overflow-y: auto;
        border: 1px solid #e9ecef; 
        border-radius: 4px;
    }

    .right-Modal {
        background: rgb(98 98 98 / 59%);
    }

    .modal.right .modal-dialog {
        position: fixed;
        margin: auto;
        width: 642px;
        max-width: 642px;
        height: 100%;
        right: 0;
        -webkit-transition: opacity 0.3s linear, right 0.3s ease-out;
        -moz-transition: opacity 0.3s linear, right 0.3s ease-out;
        -o-transition: opacity 0.3s linear, right 0.3s ease-out;
        transition: opacity 0.3s linear, right 0.3s ease-out;
    }

    .modal.right .modal-content {
        height: 100%;
        overflow-y: auto;
    }

    .custom-modal-header {
        border-bottom-color: #EEEEEE;
        background-color: #F2F7FA;
        padding: 20px;
    }

    .grid {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .myCard {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        margin-bottom: 10px;
        padding: 15px;
        background: #fff;
    }

    .project-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .font-dark {
        color: #1a202c !important;
        font-weight: 600;
    }

    .a14 {
        text-align: center;
        margin-top: 20px;
        cursor: pointer;
    }
</style>

<div class="content-body">
    <div class="container-fluid">
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-header bg-primary">
                    <h4 class="card-title" style="color: #fff; display: flex; align-items: center; justify-content: space-between; width: 100%;">
                        <span>Reapproach Candidate List (Joined > 120 Days)</span>
                        <span class="badge badge-sm badge-light text-primary" style="font-size: 14px;">Total Candidates: {{ $pipelines->total() }}</span>
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ url('candidate-reapproach-list') }}" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4 col-sm-12">
                            <label class="form-label font-w600 text-dark mb-1">Search Candidate</label>
                            <input type="text" name="search" class="form-control" placeholder="Search by Candidate Name, Phone, or Email..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark mb-1">Position</label>
                            <select name="position" class="form-control default-select" data-live-search="true">
                                <option value="">All Positions</option>
                                @foreach($distinctPositions as $pos)
                                    <option value="{{ $pos }}" {{ request('position') == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label font-w600 text-dark mb-1">Location</label>
                            <select name="location" class="form-control default-select" data-live-search="true">
                                <option value="">All Locations</option>
                                @foreach($distinctLocations as $loc)
                                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>{{ $loc }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-12 d-flex gap-2">
                            <button type="submit" class="btn btn-info flex-grow-1">Filter</button>
                            <a href="{{ url('candidate-reapproach-list') }}" class="btn btn-secondary">Clear</a>
                        </div>
                    </form>
                    <hr>
                    <div class="table-responsive table-scroll mt-4">
                        <table class="table table-bordered table-striped" style="min-width: 845px">
                            <thead>
                                <tr>
                                    <th>Candidate Name</th>
                                    <th>Contact Information</th>
                                    <th>Joined Company</th>
                                    <th>Joined Position</th>
                                    <th>Joined Location</th>
                                    <th>Joining Date</th>
                                    <th>Days Since Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pipelines as $pipe)
                                    @php
                                        $joinedDate = \Carbon\Carbon::parse($pipe->joining_date);
                                        $daysSince = $joinedDate->diffInDays(now());
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $pipe->candidate->name ?? 'N/A' }}</strong></td>
                                        <td style="text-align: left;">
                                            <p class="mb-1"><i class="fa fa-phone me-1"></i> {{ $pipe->candidate->mobile ?? 'N/A' }}</p>
                                            <p class="mb-0"><i class="fa fa-envelope me-1"></i> {{ $pipe->candidate->email ?? 'N/A' }}</p>
                                        </td>
                                        <td>{{ $pipe->position->findClientGet->name ?? 'N/A' }}</td>
                                        <td>{{ $pipe->position->position_name ?? 'N/A' }}</td>
                                        <td><span class="badge light badge-info"><i class="fa fa-map-marker-alt me-1 text-primary"></i> {{ $pipe->position->city ?? 'N/A' }}</span></td>
                                        <td>{{ $joinedDate->format('d-M-Y') }}</td>
                                        <td>
                                            <span class="badge light badge-danger">{{ $daysSince }} Days</span>
                                        </td>
                                        <td>
                                            <button class="btn btn-xs btn-primary shadow" 
                                                    onclick="reapproachCandidate({{ $pipe->candidate_id }}, {{ $pipe->position->client_id ?? 0 }}, '{{ addslashes($pipe->candidate->name ?? '') }}')">
                                                Reapproach
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center p-5 text-muted">
                                            No candidates found who joined more than 120 days ago under your software category.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        {{ $pipelines->appends(request()->except('page'))->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reapproach Positions Modal (Right side draw modal) -->
<div class="modal right fade right-Modal" id="reapproachModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header custom-modal-header">
                <div class="d-flex flex-wrap align-items-center w-100 justify-content-between">
                    <div class="col-12 mb-2">
                        <h4 class="modal-title font-w600 text-dark">Reapproaching: <span id="modalCandidateName" class="text-primary"></span></h4>
                        <small class="text-muted">Select positions to add this candidate (excludes current joined client)</small>
                    </div>
                    <div class="col-md-8 col-sm-12 mb-1">
                        <input type="search" id="searchQuery" placeholder="Search Position Name or Location..." class="form-control" onkeyup="fetchReapproachPositions()">
                    </div>
                    <div class="col-md-4 col-sm-12 mb-1">
                        <input type="text" id="position_id" class="form-control" placeholder="Position ID" onkeyup="fetchReapproachPositions()">
                    </div>
                </div>
            </div>
            <div class="modal-body">
                <div class="custom-tab-1">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" role="tabpanel">
                            <div>
                                <ul class="grid" style="max-height: 65vh; overflow-y: auto;">
                                    <!-- Dynamic list of positions injected here -->
                                </ul>

                                <div class="a14" id="btnAddToPipeline" onclick="addCandidateToReapproachPipeline();">
                                    <span style="font-size:80px; color: coral" class="mdi mdi-checkbox-marked-circle"></span>
                                    <p class="text-dark font-w600">Add to Pipeline</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    var currentCandidateId = null;
    var currentClientId = null;

    function reapproachCandidate(candidateId, clientId, candidateName) {
        currentCandidateId = candidateId;
        currentClientId = clientId;
        $("#modalCandidateName").text(candidateName);
        
        // Reset search inputs
        $("#searchQuery").val('');
        $("#position_id").val('');
        
        // Fetch matching other-client positions
        fetchReapproachPositions();
        
        // Open modal
        $("#reapproachModal").modal('show');
    }

    function fetchReapproachPositions() {
        var query = $("#searchQuery").val();
        var posId = $("#position_id").val();
        
        $(".grid").html('<div class="text-center p-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Loading positions...</p></div>');
        
        $.ajax({
            url: "{{ url('get-reapproach-positions') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                candidate_id: currentCandidateId,
                current_client_id: currentClientId,
                query: query,
                position_id: posId
            },
            success: function(response) {
                if (response.trim() !== '') {
                    $(".grid").html(response);
                } else {
                    $(".grid").html('<div class="text-center p-5 text-muted">No other active positions found.</div>');
                }
            },
            error: function(error) {
                console.log(error);
                $(".grid").html('<div class="alert alert-danger m-3">Failed to load positions.</div>');
            }
        });
    }

    function addCandidateToReapproachPipeline() {
        var selectedPositions = [];
        $('.positionId:checked').each(function() {
            selectedPositions.push($(this).val());
        });
        
        if (selectedPositions.length === 0) {
            Swal.fire('Warning', 'Please select at least one position.', 'warning');
            return;
        }
        
        $.ajax({
            url: "{{ url('add-reapproach-pipeline') }}",
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                candidateId: currentCandidateId,
                positionIds: selectedPositions
            },
            success: function(response) {
                if (response.status) {
                    Swal.fire(
                        'Success',
                        'Candidate successfully added to pipeline as Reapproached.',
                        'success'
                    ).then(() => {
                        $("#reapproachModal").modal('hide');
                        location.reload(true);
                    });
                } else {
                    Swal.fire('Error', response.message || 'Failed to add candidate.', 'error');
                }
            },
            error: function(error) {
                Swal.fire('Error', 'An error occurred while adding the candidate to pipelines.', 'error');
            }
        });
    }

    // Helper function for live searching inside the local popup positions list
    function searchPosition(val) {
        // Map original search keys to input and run lookup
        fetchReapproachPositions();
    }
</script>
@endsection
