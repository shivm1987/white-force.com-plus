@if($candidates->count()==0)
                <div class="col-xl-12 col-xxl-12 col-sm-12 card">
                    @include('master.404')
                </div>
                @endif
                <div class="col-lg-12 ">
                    <div class="badge badge-primary ">Total Candidates :{{ $total ?? 0 }}</div>
                    @foreach($candidates as $candidate)
                    <div class="col-lg-12 ">
                        <div class="card">
                            <div class="d-flex justify-content-between card-header">
                                <div class="d-flex" style="margin-top: 5px;">
                                    <div class="client_logoDiv" id="client_logoDiv">
                                        <img class="" id="client_logo_img"
                                            src="{{ url('assets/user-placeholder.png') }}"
                                            alt="no image" />
                                    </div>

                                    <div class="positionHeading mx-2">
                                        <h5>{{ucwords($candidate->candidate?->name ?? $candidate->user_name)}}
                                            @if(($candidate->candidate?->added_from ?? '') == 'extension')
                                            <small style="color: #3e2828; font-size: 11px; margin-left: 4px;">
                                                <span class="badge badge-success">Extension({{ $candidate->publish_to }})</span>
                                            </small>
                                            @elseif(($candidate->candidate?->added_from ?? '') == 'email')
                                            <small style="color: #3e2828; font-size: 11px; margin-left: 4px;">
                                                <span class="badge badge-info">Email Parsing</span>
                                            </small>
                                            @endif
                                        </h5>

                                        <div class="d-flex align-items-center">
                                            <h6 class="heading" style="color:#28044d !important; line-height: 16px;">
                                                Mobile:
                                                <span class="text-primary">{{ $candidate->candidate?->mobile ?? $candidate->user_mobile }}</span> &nbsp;
                                                Email:
                                                <span class="text-primary">{{ $candidate->candidate?->email ?? $candidate->user_email }}</span>
                                                &nbsp;
                                            </h6>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <h6 class="heading" style="color:#28044d !important; line-height: 16px; margin-bottom: 0;">
                                                Applied For: <strong class="text-black">{{ $candidate->positionDetails->position_name ?? '' }}</strong>
                                            </h6>
                                            &nbsp;&nbsp;
                                            <h6 class="postedDate" style="margin-bottom: 0;">
                                                <i class="fa fa-clock-o" aria-hidden="true"></i>
                                                Created on - {{ $candidate?->created_at->format('M d, Y') }}
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex flex-column align-items-end" style="gap: 12px; margin-top: 5px;">
                                    <div>
                                        <span class="badge badge-info" style="
                                            border-radius: 5px;
                                            text-align: center;
                                            padding: 6px 12px;
                                            color: #f5efef;
                                            font-size: 12px;
                                            font-weight: 600;
                                            background-color: #3a8df3;
                                        ">({{ ucwords($candidate->publish_to ?? 'Wf_app') }})</span>
                                    </div>
                                    <div class="d-flex align-items-center" style="gap: 8px;">
                                        <a href="javascript:void(0)">
                                            <span class="btn px-3 py-1 btn-xs font-w600"
                                                style="background-color: #7f00ff; border-color: #7f00ff; color: #fff; border-radius: 4px;"
                                                data-toggle="modal"
                                                data-target="#myModal2{{ $candidate->candidate_id }}"
                                                onclick="openDetails({{ $candidate->candidate_id }})">View</span>
                                        </a>
                                        <a href="javascript:void(0)">
                                            <span class="btn px-3 py-1 btn-success btn-xs font-w600"
                                                style="background-color: #22c55e; border-color: #22c55e; color: #fff; border-radius: 4px;"
                                                data-toggle="modal"
                                                data-target="#pipeline{{ $candidate->candidate_id }}"
                                                onclick="showPositionList({{ $candidate->candidate_id }})">Pipeline</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-info me-3">
                                            <strong><i
                                                    class="flaticon-032-briefcase text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Current
                                                Company</h6>
                                            <p
                                                class="mb-0 pt-1 font-w500 text-black">
                                                {{ $candidate->candidate?->current_company
                                                }} </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-danger">

                                            <strong><i
                                                    class="flaticon-055-cube text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Current
                                                Designation</h6>
                                            <p
                                                class="mb-0 pt-1 font-w500 text-black">
                                                {{ $candidate->candidate?->current_title }}
                                            </p>
                                        </div>

                                    </div>
                                    <div class="col-sm-4 mb-sm-0 mb-3 d-flex">
                                        <div class="dt-icon bgl-primary me-3">
                                            <strong><i
                                                    class="flaticon-381-location text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Preffered
                                                Location</h6>
                                            <p
                                                class="mb-0 pt-1 font-w500 text-black">
                                                {{
                                                $candidate->candidate?->preferred_location
                                                }}</p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4  mb-3 d-flex">
                                        <div class="dt-icon me-3 bgl-success">

                                            <strong><i
                                                    class="flaticon-068-pencil text-black"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Total
                                                Experience</h6>
                                            <p
                                                class="mb-0 pt-1 font-w500 text-black">
                                                {{ $candidate->candidate?->total_experience
                                                }} Years
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-3  d-flex ">
                                        <div class="dt-icon bgl-secondary me-3">
                                            <strong><i
                                                    class="flaticon-147-medal text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Education</h6>
                                            <p
                                                class="mb-0 pt-1 font-w500 text-black">
                                                {{
                                                $candidate->candidate?->highest_qualification
                                                }} </p>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 mb-sm-0 d-flex ">
                                        <div class="dt-icon bgl-warning me-3">
                                            <strong><i
                                                    class="flaticon-381-notepad-2 text-black"
                                                    style="font-size: larger;"></i></strong>
                                        </div>
                                        <div>
                                            <h6 class="text-dark">Skills</h6>
                                            <p>
                                                @php
                                                $array=explode(",",$candidate->candidate?->skills ?? '');
                                                @endphp
                                                @if(!empty($array))
                                                @if(count($array)>3)
                                                @for($i=0;$i<=2;$i++) <span
                                                    class="mb-0 pt-1 font-w500 text-black ">
                                                    {{ ucwords($array[$i])
                                                    }},</span>
                                                    @endfor
                                                    @else
                                                    @for($i=0;$i<count($array);$i++) <span
                                                        class="mb-0 pt-1 font-w500 text-black ">
                                                        {{ ucwords($array[$i])
                                                        }},</span>
                                                        @endfor
                                                        @endif
                                                        @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal right fade right-Modal"
                        id="pipeline{{ $candidate->candidate_id }}" tabindex="-1"
                        role="dialog" aria-labelledby="myModalLabel2">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header custom-modal-header">
                                    <div
                                        class="d-flex flex-wrap align-items-center w-100 justify-content-between">
                                        <div
                                            class="position_Information d-flex flex-wrap align-items-center">
                                            <input type="search"
                                                id="searchQuery"
                                                placeholder="Serach Position By Name, Client Name or Number Of Position"
                                                class="form-control"
                                                onchange="searchPosition(this.value)">
                                            <div class="m-2 d-flex between">
                                                <small>Checked Position will see
                                                    you
                                                    after clicking the
                                                    button</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-body custom-modal-body">
                                    <div class="custom-tab-1">
                                        <div
                                            class="tab-content custom-tab-content">
                                            <div id="details-tab"
                                                class="tab-pane fade active show"
                                                role="tabpanel">
                                                <div id="can_search_sec">
                                                    <ul class="grid">

                                                    </ul>

                                                    <div class="a14"
                                                        onclick="addToPipeline({{ $candidate->candidate_id }});">
                                                        <span
                                                            style="font-size:80px; color: coral"
                                                            class="mdi mdi-checkbox-marked-circle"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>