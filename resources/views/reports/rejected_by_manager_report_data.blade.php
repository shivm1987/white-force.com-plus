@if($candidates->count() == 0)
    @include('master.404')
@else
<div class="d-flex my-2" style="justify-content:space-between; align-items: center;">
    <div>
        <h3 class="text-dark">Total Rejected Candidates</h3>
    </div>
    <div>
        <span class="btn bgl-danger text-danger status-btn me-3" style="font-size: 16px;">
            <b>{{ $candidates->count() }}</b>
        </span>
    </div>
</div>

<table class="table no-footer" id="sortable">
    <thead style="overflow: auto;">
        <tr>
            <th><h6 style="cursor:pointer" onclick="sortBy(0)">S.No ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(1)">Recruiter ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(2)">Team Leader ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(3)">Candidate Name ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(4)">Company ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(5)">Job Profile ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(6)">Rejection Date ↑</h6></th>
            <th><h6 style="cursor:pointer" onclick="sortBy(7)">Rejected Reason ↑</h6></th>
        </tr>
    </thead>
    <tbody>
        @foreach($candidates as $key => $candidate)
        <tr role="row" class="odd">
            <td><h6>{{ ++$key }}.</h6></td>
            <td><h6>{{ $candidate->pco->name ?? "" }}</h6></td>
            <td>
                <h6>{{ $candidate->pco->realparent->name ?? "" }}</h6>
            </td>
            <td>
                <div>
                    <h6>{{ $candidate->candidate->name ?? "" }}</h6>
                    <span>{{ $candidate->candidate->email ?? "" }}</span>
                    @if(!empty($candidate->candidate->mobile))
                        <br><small class="text-muted">{{ $candidate->candidate->mobile }}</small>
                    @endif
                </div>
            </td>
            <td>
                <h6 class="text-primary">{{ ucwords($candidate->position->clientname ?? "") }}</h6>
            </td>
            <td>
                <h6 class="text-primary">{{ ucwords($candidate->position->position_name ?? "") }}</h6>
            </td>
            <td>
                <h6>{{ modDate($candidate->updated_at, 'd F, Y') ?? "" }}</h6>
            </td>
            <td>
                <span class="text-danger"><b>{{ $candidate->rejected_reason ?? "-" }}</b></span>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif
