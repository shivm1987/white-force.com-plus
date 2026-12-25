<style>
    ::-webkit-scrollbar {
        width: 10px;
    }

    /* Track */
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Handle */
    ::-webkit-scrollbar-thumb {
        background: #888;
    }

    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .card {
        border: 1px dashed rgba(0, 0, 0, 0.125) !important;
    }


    .myCard {
        padding: 10px !important;
        border-radius: 6px !important;
        color: #ec815e !important;
        /* background: #fff; */
        background: #f2f7fa70 !important;

        height: auto !important;
        box-shadow: none;
        position: relative;
        transition: all 0.2s;

        &:hover {
            border-color: #c4d1e1;
            box-shadow: 0 4px 10px -4px rgba(0, 0, 0, 0.15);
            transform: translate(-4px, -4px);
        }
    }

    .card__image {
        border-radius: 0.25em;
        height: 6em;
        min-width: 6em;
    }

    .card__content {
        flex: auto;
        padding: 0 1em;
    }

    .card h2 {
        font-weight: 700;
        margin: 0;
    }

    .card p {
        color: #546e7a;
        margin: 0;
    }

    /* Checkbox Styles */

    .checkbox {
        -webkit-appearance: none;
        -moz-appearance: none;
        cursor: pointer;
        background: #e2ebf6;
        border-radius: 50%;
        height: 2em;
        margin: 0;
        margin-left: auto;
        flex: none;
        outline: none;
        position: relative;
        transition: all 0.2s;
        width: 2em;

        &:after {
            border: 2px solid #fff;
            border-top: 0;
            border-left: 0;
            content: "";
            display: block;
            height: 1em;
            left: 0.625em;
            position: absolute;
            top: 0.25em;
            transform: rotate(45deg);
            width: 0.5em;
        }

        &:focus {
            box-shadow: 0 0 0 2px rgba(100, 193, 117, 0.6);
        }

        &:checked {
            background: #64c175;
            border-color: #64c175;
        }
    }

    .checkbox-control__target {
        bottom: 0;
        cursor: pointer;
        left: 0;
        opacity: 0;
        position: absolute;
        right: 0;
        top: 0;
    }

    /* SVG Styles */

    .nude {
        fill: #f4f0ed;
    }

    .yellow {
        fill: #ffcb65;
    }

    .red {
        fill: #f96149;
    }

    .sunburn {
        fill: #fe9d7d;
    }

    .eggplant {
        fill: #422b42;
    }

    .blue {
        fill: #4473e9;
    }

    .flamingo {
        fill: #ffb3da;
    }

    .violet {
        fill: #4450c7;
    }

    .poppy {
        fill: #ffa128;
    }

    .orange {
        fill: #ff8e56;
    }

    /* label {
        position: absolute;
        right: 20px;
    } */

    .a14 {
        position: fixed;
        bottom: 15px;
        right: 20px;
        cursor: pointer;
        padding: 5px;
        z-index: 999;
    }

    .font-dark {
        color: #000 !important;
    }
</style>

<div class="col-sm-12 p-4">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,900"
        rel="stylesheet">
    <div id="can_search_sec">
        <div class="d-flex align-items-center justify-content-between mb-3 px-2">
            <h5 class="font-w700 mb-0 text-dark">
                @if(isset($hrFilterStatus) && $hrFilterStatus === 'sent')
                    <span class="badge badge-success px-3 py-2" style="font-size: 13px;"><i class="fa fa-check-circle me-1"></i> Sent to HR Candidates ({{ count($candidates) }})</span>
                @elseif(isset($hrFilterStatus) && $hrFilterStatus === 'not_sent')
                    <span class="badge badge-warning text-dark px-3 py-2" style="font-size: 13px;"><i class="fa fa-clock me-1"></i> Not Sent to HR Candidates ({{ count($candidates) }})</span>
                @else
                    <span class="badge badge-primary px-3 py-2" style="font-size: 13px;"><i class="fa fa-list me-1"></i> All Lineup Candidates ({{ count($candidates) }})</span>
                @endif
            </h5>
        </div>
        <ul class="grid">
            @if (count($candidates))
            @foreach ($candidates as $key => $candidate)
            <li class="card myCard">
                @if(Auth::user()->role != 'talent_acquisition' &&
                Auth::user()->role != 'assistant_manager')
                @if($candidate->is_varified == 1)
                <i class="fas fa-check-circle text-success" style="position:absolute;
right: 10px;font-size: 24px;"></i>
                @else
                <i class="fa fa-times-circle text-danger" style="position:absolute;
right: 10px;font-size: 24px;cursor:pointer;" id="rep" data-toggle="tooltip"
                    data-placement="top" title="Manager Verify"
                    onclick="verifyByManager({{ $candidate->id }},this)"></i>
                @endif
                @endif
                <div class="project-info">

                    <div class="col-xl-8 my-2 col-lg-4 col-sm-6 row">

                        <div class="col-auto">
                            <p class="text-primary mb-1">Name </p>
                            <p class="text-primary mb-1">Email </p>
                            <p class="text-primary mb-1">Mobile </p>
                            <p class="text-primary mb-1">Sent to HR</p>
                            <p class="text-primary mb-1">Position(s) </p>
                        </div>
                        <div class="col-sm-1">
                            <p class="text-primary mb-1">-</p>
                            <p class="text-primary mb-1">-</p>
                            <p class="text-primary mb-1">-</p>
                            <p class="text-primary mb-1">-</p>
                            <p class="text-primary mb-1">-</p>
                        </div>
                        <div class="col-auto">
                            <p class="text-primary mb-1 font-dark">{{
                                ucwords($candidate->candidate->name) }} </p>
                            <p class="text-primary mb-1 font-dark">{{
                                ucwords($candidate->candidate->email) }} </p>
                            <p class="text-primary mb-1 font-dark">{{
                                ucwords($candidate->candidate->mobile) }} </p>
                            <p class="text-primary mb-1 font-dark">
                                @if($candidate->rejected_by_manager == 1)
                                        Rejected By Manager ({{ $candidate->rejected_reason }})
                                @else
                                    {{ $candidate->sent_to_hr ?
                                    \Carbon\Carbon::parse($candidate->sent_to_hr)->format('M d, Y') : 'Not Sent
                                    Yet'}}
                                @endif
                                </p>
                            @if(count($candidate->pipelineInfo))
                            @foreach($candidate->pipelineInfo as $position)
                            <a target="_blank"
                                href="{{ url('position/pipeline') }}/{{ $position->id }}">
                                <p class="text-primary mb-1 font-dark" style="color: rgb(130, 130, 241) !important;
    font-weight: 600!important;">{{
                                    ucwords($position->position_name) }} </p>
                            </a>
                            @endforeach
                            @else
                            <p class="text-primary mb-1 font-dark"> - </p>
                            @endif
                        </div>




                    </div>

                    <div class="col-xl-4 my-2 col-lg-4 col-sm-6">
                        <div class="d-flex align-items-center">
                            <div class="project-media">
                                <img src="{{ !empty($candidate->pco) ? $candidate->pco->thumb() : '' }}"
                                    alt="">
                            </div>

                            <div class="ms-2">
                                <span>Created By</span>
                                <h5 class="mb-0 pt-1 font-w500 text-black">
                                    {{ !empty($candidate->pco) ?
                                    $candidate->pco->name : '' }}
                                </h5>
                            </div>
                           <a href="javascript:void(0)" class="btn btn-primary btn-sm ms-auto"
                            onclick="managerRemark('{{ url('pipeline-candidate-remark') }}?id={{ $candidate->id }}&position_id={{ $candidate->position->id }}&report_type=pipeline')">
                            Remark
                        </a>
                        </div>
                    </div>

                    <!-- Pipeline Stage Remarks & Comments -->
                    @php
                        $pRemarks = $candidate->pipelineRemarks ? $candidate->pipelineRemarks->sortByDesc('id') : collect();
                        $reportRemarks = \App\Models\PipelineReportRemark::where('candidate_id', $candidate->candidate_id)
                            ->when($candidate->position_id, function($q) use ($candidate) {
                                $q->where('position_id', $candidate->position_id);
                            })
                            ->orderBy('id', 'desc')
                            ->get();
                    @endphp

                    @if($pRemarks->count() > 0 || $reportRemarks->count() > 0)
                        <div class="col-12 mt-2 pt-2 border-top text-start">
                            <strong class="d-block text-dark font-w600 fs-12 mb-1">
                                <i class="fa fa-comments text-primary me-1"></i> Pipeline Stage Remarks:
                            </strong>
                            @foreach($pRemarks->take(3) as $rem)
                                @php
                                    $remUser = \App\Models\User::find($rem->created_by);
                                    $rText = $rem->chat;
                                    $isLong = strlen($rText) > 100;
                                    $shortText = $isLong ? substr($rText, 0, 100) : $rText;
                                @endphp
                                <div class="p-2 mb-1 rounded fs-12 text-start" style="background: #f8fafc; border-left: 3px solid #3b82f6;">
                                    <span class="font-w600 text-dark">{{ $remUser->name ?? 'User' }}:</span>
                                    @if($isLong)
                                        <span class="remark-short">{{ $shortText }}...</span>
                                        <span class="remark-full d-none">{{ $rText }}</span>
                                        <a href="javascript:void(0)" class="text-primary font-w600 ms-1" style="font-size: 11px; text-decoration: underline;" onclick="toggleRemarkText(this)">See More</a>
                                    @else
                                        <span>{{ $rText }}</span>
                                    @endif
                                    <small class="text-muted ms-2 float-end">{{ \Carbon\Carbon::parse($rem->created_at)->format('d M Y, h:i A') }}</small>
                                </div>
                            @endforeach

                            @foreach($reportRemarks->take(3) as $rRem)
                                @php
                                    $rUser = \App\Models\User::find($rRem->user_id ?? $rRem->created_by);
                                    $rText = $rRem->remark;
                                    $isLong = strlen($rText) > 100;
                                    $shortText = $isLong ? substr($rText, 0, 100) : $rText;
                                @endphp
                                <div class="p-2 mb-1 rounded fs-12 text-start" style="background: #fff7ed; border-left: 3px solid #ea580c;">
                                    <span class="font-w600 text-dark">{{ $rUser->name ?? 'User' }}:</span>
                                    @if($isLong)
                                        <span class="remark-short">{{ $shortText }}...</span>
                                        <span class="remark-full d-none">{{ $rText }}</span>
                                        <a href="javascript:void(0)" class="text-primary font-w600 ms-1" style="font-size: 11px; text-decoration: underline;" onclick="toggleRemarkText(this)">See More</a>
                                    @else
                                        <span>{{ $rText }}</span>
                                    @endif
                                    <small class="text-muted ms-2 float-end">{{ \Carbon\Carbon::parse($rRem->created_at)->format('d M Y, h:i A') }}</small>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
              
            </li>
            @endforeach
            @endif
        </ul>

    </div>
    
</div>

<script>
    function toggleRemarkText(btn) {
        var parent = $(btn).parent();
        var shortSpan = parent.find('.remark-short');
        var fullSpan = parent.find('.remark-full');
        
        if (fullSpan.hasClass('d-none')) {
            fullSpan.removeClass('d-none');
            shortSpan.addClass('d-none');
            $(btn).text('See Less');
        } else {
            fullSpan.addClass('d-none');
            shortSpan.removeClass('d-none');
            $(btn).text('See More');
        }
    }
</script>
<div class="modal fade" id="remarkModal" tabindex="-1" aria-hidden="true"
    data-bs-backdrop="static" data-bs-keyboard="false">

    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content" id="remarkModalContent">
        </div>
    </div>

</div>
<script>
    function managerRemark(url)
    {
    $.ajax({
    url: url,
    type: 'GET',
    success: function(response)
    {
    $('#remarkModalContent').html(response);
    
    let modal = new bootstrap.Modal(
    document.getElementById('remarkModal')
    );
    
    modal.show();
    },
    error: function(xhr)
    {
    console.log(xhr.responseText);
    }
    });
    }
</script>