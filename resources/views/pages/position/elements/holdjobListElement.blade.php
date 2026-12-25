{{-- <div
    class="divrow containtg for {{ $position->is_close == 1 ? 'mwrapper' : '' }} {{ $position->is_hold == 1 ? 'mwrapper' : '' }}" style="width: 90%"> --}}
    <div class="containtgfor">
        <div data-posname="GM Exports" class="divCsearch divrow" style="position: relative;">

            <div class="slide " align="left">
                <ul>
                    <li><a onclick='openLink("{{ url("position-details", $position->id) }}")' href="javascript::void(0);" style="color:#e66025">View Details
                    </li>
                    <li><a href="{{ url('position-unhold', [$position->id]) }}" style="color:#e66025">Un-hold Position</a>
                    </li>
                    {{-- <li><a href="{{ url('position-close', [$position->id]) }}" style="color:#e66025">Close
                            Position</a></li> --}}
                    <li><a href="{{ route('position.edit', [$position->id]) }}" style="color:#e66025">Edit
                            Position</a></li>
                    <li><a href="{{ route('position.destroy', [$position->id]) }}" style="color:#e66025">Delete
                            Position</a></li>
                </ul>

                <div class="col-sm-12 mt-2 mb-2" style="border-bottom: 1px dashed #00377130; ">

                </div>

                <ul>
                    <li >Applied Candidate</li>
                    <li>Share Position</li>
                    <li><a href="{{ route('related_candidate', [$position->id]) }}"  target="_blank" style="color:#e66025">Related Candidate</a></li>
                    <li onclick="openJobPostingReport({{ $position->id }});">Job Posting Report</li>
                </ul>

                 {{-- <div class="col-sm-12 mt-2 mb-2" style="border-bottom: 1px dashed #00377130; ">

                </div> --}}

                {{-- <div align="center">
                    <span style="font-size: 18px; color:#8ccf24;" class="mdi mdi-checkbox-marked-circle"><b></b>10
                        &nbsp;</span>
                    <span style="font-size: 18px; color:#d11313" class="mdi mdi-close-circle">1 &nbsp;</span>
                    <span style="font-size: 18px; color:#b0bcaa" class="mdi mdi-alert-circle">10</span>
                </div> --}}


            </div>


            <div class="parent c-position-div" style="position:relative;z-index: 3;width:90%;">

                <div class="d-flex justify-content-between card-header" style="z-index: 999;">

                    <div class="d-flex" style="margin-top: 10px;" >
                        @php
                            $img_data = \App\Models\Client::where('id', $position->client_id)->first();
                        @endphp
                        <div class="client_logoDiv" id="client_logoDiv">
                            <img class="" id="client_logo_img" src="{{ url($img_data->image ?? '') }}"
                                alt="" />
                        </div>

                        <div class="positionHeading">
                            <h5>{{ ucwords($position->position_name) }}
                                <small
                                    style="color: #3e2828;
                            font-size: 11px;
                            margin-left: 4px;">
                                    ({{ ucwords($img_data?->name) }})</small>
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
                    <div>

                        <div class="dropdown">
                            <button onclick='openLink("{{ url("position-details", $position->id) }}")' class="btn btn-outline-primary btn-sm">Details</button>
                            <a href="{{ url('position/pipeline', [$position->id]) }}"><button class="btn btn-primary btn-sm">Pipeline &nbsp; <span class="badge badge-light badge-pill">{{ $position->pipeline_count }}</span></button></a>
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

                                    $success = $position->success_portal_count;
                                    $failed = $position->failed_portal_count;
                                    $left = total_portal() - $success + $failed ;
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
                        Parent <br> <span style="font-weight: 500; font-size: 14px;"
                            class="ps">{{ $position->findUserData->realparent->name ?? $position->findUserData->name }}</span>
                    </p>
                    <p>
                        Alloted To <br> <span style="font-weight: 500; font-size: 14px;" class="ps">Not
                            Alloted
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
{{-- </div> --}}


