<div
    class="divrow containtg for {{ $position->is_close == 1 ? 'mwrapper' : '' }} {{ $position->is_hold == 1 ? 'mwrapper' : '' }}" style="width: 90%">
    <div class="containtgfor">
        <div data-posname="GM Exports" class="divCsearch divrow" style="position: relative;">
            @if(($hideOptions ?? 0) == 0)
            <div class="slide " align="left">
                <ul>
                    <!-- <li><a onclick='openLink("{{ url("position-details", $position->id) }}")' href="javascript::void(0);" style="color:#e66025">View Details
                    </li> -->

                        <li><a  style="color:#e66025" onclick="positionAction({{ $position->id  }},'position-hold')">Hold Position</a>
                        </li>
                        <li><a style="color:#e66025" onclick="positionAction({{ $position->id }},'position-close')">Close
                                Position</a></li>
                        <li><a href="{{ route('position.edit', [$position->id]) }}" style="color:#e66025">Edit
                                Position</a></li>
                        @if(Auth::user()->role == 'admin')
                        <li><a href="{{ route('position.destroy', [$position->id]) }}" style="color:#e66025">Delete
                                Position</a></li>
                        @endif
                        <li>
                            <a onclick='reCreatePosition({{  $position->id }})' href="javascript:void(0);" style="color:#e66025">Recreate Position
                        </li>


                </ul>


                <div class="col-sm-12 mt-2 mb-2" style="border-bottom: 1px dashed #00377130; ">

                </div>

                <ul>
                    @php
                    $appliedCount = \App\Models\CandidateResponse::where('job_id', $position->id)->first();
                    @endphp

                    <li ><a href="{{ url('all_responses', ['job_id' => $position->id, 'portal' => 'all', 'data' => 'response']) }}
                        " target="_blank" style="color:#e66025">Applied Candidate</a>
                        @if(isset($appliedCount))
                        <i class="las la-check-circle text-success mt-2"></i>
                        @endif
                    </li>
                    @if(Auth::user()->id == $position->created_by)
                    <li onclick="openManagerlist({{ $position->id }});">Share Position</li>
                    @endif
                    {{-- @if(Auth::user()->role == 'admin') --}}
                    <li><a href="{{ route('related_candidate', [$position->id]) }}"  target="_blank" style="color:#e66025">Related Candidate</a>
                    </li>
                    {{-- @endif --}}
                    <li onclick="openJobPostingReport({{ $position->id }});">Job Posting Report</li>
                    <li onclick="AddQuestionAnswer({{ $position->id }});">Add Interview Q&A</li>
                    <li onclick="portalReport({{ $position->id }});">Job Posting Status</li>
                    <li onclick="generatePoster({{ $position->id }},'{{ $position->position_name }}', '{{ $position->city }}', '{{ $position->max_year_exp }}', '{{ $position->max_salary }}', '{{ Auth::user()->contact }}', '{{ Auth::user()->email }}');">Generate Poster</li>
                    <li onclick="markAsGlobal({{ $position->id }})">Mark As Global</li>
                </ul>

                {{-- <div class="col-sm-12 mt-2 mb-2" style="border-bottom: 1px dashed #00377130; ">

                </div>

                <div align="center">
                    <span style="font-size: 18px; color:#8ccf24;" class="mdi mdi-checkbox-marked-circle"><b></b>10
                        &nbsp;</span>
                    <span style="font-size: 18px; color:#d11313" class="mdi mdi-close-circle">1 &nbsp;</span>
                    <span style="font-size: 18px; color:#b0bcaa" class="mdi mdi-alert-circle">10</span>
                </div> --}}

            </div>
            @endif


            <div class="parent c-position-div" style="position:relative;z-index: 3">
                @if ($position->is_close == 1)
                    <div class="overlay">
                    </div>
                    <div class="col-sm-12 hold" align="center">

                        <h2 > <b>This Position is
                                  <span style="color:#ff451b;">Closed</span> </b>
                        </h2>
                    </div>
                @endif
                @if ($position->is_hold == 1)
                    <div class="overlay">
                    </div>
                    <div class="col-sm-12 hold" align="center">

                        <h2 > <b>This Position is
                                on  <span style="color:#8ccf24;">Hold</span> </b>
                        </h2>
                    </div>
                @endif
                <div class="d-flex justify-content-between card-header" style="z-index: 999;">

                    <div class="d-flex" style="margin-top: 10px;" >
                        @php
                            $img_data = \App\Models\Client::where('id', $position->client_id)->first();
                        @endphp
                        <div class="client_logoDiv" id="client_logoDiv">
                            <img class="" id="client_logo_img" src="{{ Storage::disk('s3')->temporaryUrl('company/images/'.$img_data->image, now()->addMinutes(5)) }}"
                                alt="" />
                        </div>

                        <div class="positionHeading">
                            <h5>{{ ucwords($position->position_name) }}
                                <small
                                    style="color: #3e2828;
                            font-size: 11px;
                            margin-left: 4px;">
                                    {{-- ({{ ucwords($img_data->name ?? '') }}) --}}
                                    ({{ ucwords($position->clientname) }})
                                </small>
                                 </h5>
                            {{-- <h6>{{ \App\Models\User::where('id', $position->client_id)->value('name') }} --}}
                            </h6>
                            <div class="d-flex align-items-center ">
                                <h6 class="heading" style="color:#28044d !important;line-height: 16px;">
                                    Position Code :
                                    WFJOB_{{ $position->id }} &nbsp;

                                    Opening :
                                    {{ $position->openings }} &nbsp;

                                    Job Location :
                                    {{ $position->city }}
                                </h6>
                            </div>
                            <div class="d-flex align-items-center ">
                                <h6 class="postedDate">
                                    <i class="fa fa-user-o" aria-hidden="true"></i>&nbsp;
                                    {{ \App\Models\User::where('id', $position->created_by)->value('name') }}
                                </h6>
                                &nbsp;
                                &nbsp;
                                <h6 class="postedDate">
                                    <i class="fa fa-clock-o" aria-hidden="true"></i>
                                    Created on -
                                    {{ $position->created_at->format('M d, Y') }}
                                </h6>
                            </div>

                        </div>
                    </div>
                    <div style="position:relative;">
                        @php
                        $chats = DB::table('pipeline_remarks')->where('pipeline_id', $position->id)->first();
                        @endphp
                        @if(isset($chats))
                        <span style="position:absolute;top: -40px;
                        left: 125px;"class="badge badge-light badge-pill">Remarked </span>
                        @endif
                        <div class="dropdown">
                            <button onclick='openLink("{{ url("position-details", $position->id) }}")' class="btn btn-outline-primary btn-sm">Details</button>
                            <a href="{{ url('position/pipeline', [$position->id]) }}"><button class="btn btn-primary btn-sm">Pipeline &nbsp; <span class="badge badge-light badge-pill">{{ $position->PipelineCount }}</span></button></a>
                        </div>

                    </div>
                </div>

                <h5 class="heading"></h5>

                <div class="row mt-4">

                    <div class="col-xl-3">
                        <div class="alert alert-success fade show" style="overflow:hidden;background: #d3ffbad1">
                            <div class="media" style="align-items:center; justify-content:center;gap:7px">
                                <div class="" style="position: absolute;font-size: 120px;z-index: -1;right: -50px;">
                                    <span><i class="mdi mdi-check-circle-outline"></i></span>
                                </div>
                                <div class="media-body">
                                    @php
                                    $response = DB::table('portal_responses')->where('job_id', $position->id);

                                    $success = $response->where('is_success', 1)->count();
                                    $failed = $response->where('is_success', 0)->count();

                                    $left = total_portal() - $success - $failed;
                                    @endphp

                                    <div class="" style="text-align: center;">
                                        <h2 class="m-0 text-success" style="font-weight: 600;font-size: 40px;">
                                            {{ $success ?? '0' }}
                                        </h2>
                                    </div>
                                <p class="m-0 text-center" style="color: #3c3c3c;">Job Posted</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="alert alert-warning fade show" style="overflow:hidden;background: #fff2b3d1">
                            <div class="media" style="align-items:center; justify-content:center;gap:7px">
                                <div class="" style="position: absolute;font-size: 120px;z-index: -1;right: -50px;">
                                    <span><i class="mdi mdi-alert-circle-outline"></i></span>
                                </div>
                                <div class="media-body">

                                    <div class="" style="text-align: center;">
                                        <h2 class="m-0 text-warning" style="font-weight: 600;font-size: 40px;">
                                            {{ $left ?? '0' }}
                                        </h2>
                                    </div>
                                <p class="m-0 text-center" style="color: #3c3c3c;">Not Selected</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="alert alert-danger fade show" style="overflow:hidden;background: #ffbebad1">
                            <div class="media" style="align-items:center; justify-content:center;gap:7px">
                                <div class="" style="position: absolute;font-size: 120px;z-index: -1;right: -50px;">
                                    <span><i class="mdi mdi-close-circle-outline"></i></span>
                                </div>
                                <div class="media-body">

                                    <div class="" style="text-align: center;">
                                        <h2 class="m-0 text-danger" style="font-weight: 600;font-size: 40px;">
                                            {{ $failed ?? '0' }}
                                        </h2>
                                    </div>
                                <p class="m-0 text-center" style="color: #3c3c3c;">Job Failed</p></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3">
                        <div class="alert alert-info fade show" style="overflow:hidden;background: #b8ddffd1">
                            <div class="media" style="align-items:center; justify-content:center;gap:7px">
                                <div class="" style="position: absolute;font-size: 120px;z-index: -1;right: -50px;">
                                    <span><i class="mdi mdi-help-circle-outline"></i></span>
                                </div>
                                <div class="media-body">
                                    @php
                                    $qa = \App\Models\InterviewQuestions::where('position_id', $position->id)->first();
                                    @endphp
                                    <div class="" style="text-align: center;">
                                        <h2 class="m-0 text-danger" style="font-weight: 600;font-size: 40px;">
                                        @if(isset($qa))
                                        <a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-info" target="_blank">
                                        Yes</a>
                                        @else
                                        <a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-danger" target="_blank">No</a>
                                        <!-- <h5 class="mt-1 mb-2">Question & Answer <b ><a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-danger" target="_blank">Not Added</a></b></h5> -->
                                        @endif
                                    </h2>
                                    </div>
                                <p class="m-0 text-center" style="color: #3c3c3c;">Q&A Added</p></div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-xl-3">
                        <div class="alert alert-info left-icon-big alert-dismissible fade show">
                            <div class="media">
                                <div class="alert-left-icon-big">
                                    <span><i class="mdi mdi-help-circle-outline"></i></span>
                                </div>
                                @php
                                $qa = \App\Models\InterviewQuestions::where('position_id', $position->id)->first();
                                @endphp
                                <div class="media-body">
                                    <h5 class="m-0">Q&A<b >
                                    @if(isset($qa))
                                        <a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-info" target="_blank">
                                        Added</a>
                                    @else
                                    <a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-danger" target="_blank">Not Added</a>
                                    <h5 class="mt-1 mb-2">Question & Answer <b ><a href="https://www.white-force.com/jobs/interview-question-answer/{{$position->id}}" class="text-danger" target="_blank">Not Added</a></b></h5>
                                    @endif
                                </b>
                                </h5>
                                </div>
                            </div>
                        </div>
                    </div> -->
                    <div class="col-sm-12" style="border-bottom: 1px dashed #00377130; margin: 12px 0px;">
                    </div>
                </div>
                <div class="d-flex justify-content-around" align="center">
                    <p>
                        Parent <br>
                        <span style="font-weight: 500; font-size: 14px;"
                            class="ps">{{ $position->findUserData->realparent->name ?? $position->findUserData->name }}</span>
                    </p>
                    <p>
                        Alloted To <br> <span style="font-weight: 500; font-size: 14px;" class="ps">{{ $position->findUserData->name ?? $position->findUserData->name }}
                        </span>
                    </p>
                    <p>
                        Date Created <br> <span style="font-weight: 500; font-size: 14px;" class="ps">{{ modDate($position->created_at, 'Y, d M') }}</span>
                    </p>
                    <p>
                        Position Closed Date <br> <span style="font-weight: 500; font-size: 14px;" class="ps">{{ modDate($position->close_date, 'Y, d M') }}</span>
                    </p>
                    <p>
                        Timeline <br> <span style="font-weight: 500; font-size: 14px;" class="ps">{{ diffWithDate($position->created_at) }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function relatedCount(e){
        return e;
    }

    function preventFun(e){
        console.log(e)
    }
    function positionAction(id,url){
       let confirmation = confirm("Are you sure to perform this action")
      if(confirmation){
        var path = `{{ url('${url}') }}` + "/" + id;
        window.open(path,"_self");
      }
    }
</script>

