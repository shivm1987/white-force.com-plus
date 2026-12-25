<style>
    .card1.candidateCard .cent-to-hr {
    position: absolute;
    top: -57px !important;
    right: 30px !important;
    transform: scale(0.8);
    transition: all 0.25s 
ease-in-out;
}
.cent-to-hr {
    width: 22px;
    height: 22px;
    background: #e5e9eb;
    border-radius: 50%;
    display: grid;
    place-content: center;
    position: absolute;
    top: -15px !important;
    right: 8px;
    font-size: 12px;
    font-weight: 700;
}
</style>
@if (count($candidates)) @foreach ($candidates as $key => $pipeCandidate)

<label
    class="pipeCan {{ 'pco-user'.$pipeCandidate->pco->id }} allCandidate"
    for="pipeline_{{ $pipeCandidate->id }}"
    style=""
>
    <div class="card-dropdown col-md-2">
        <div class="dropdown">
            <button
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                <i class="bi bi-three-dots" aria-hidden="true"></i>
            </button>
            <ul class="dropdown-menu">
                <h6 class="dropdown-header">Change Stage</h6>

                <li
                    class="li {{ 'sourcing' == $currentStage ? 'd-none' : '' }}"
                >
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;sourcing&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("sourcing") }}</a
                    >
                </li>
                <li
                    class="li {{
                        'telephonic' == $currentStage ? 'd-none' : ''
                    }}"
                >
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;telephonic&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("telephonic") }}</a
                    >
                </li>
                <li class="li {{ 'f2f' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;f2f&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("f2f") }}</a
                    >
                </li>
                <li
                    class="li {{
                        'not_attend' == $currentStage ? 'd-none' : ''
                    }}"
                >
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;not_attend&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("not_attend") }}</a
                    >
                </li>
                <li
                    class="li {{ 'rejected' == $currentStage ? 'd-none' : '' }}"
                >
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;rejected&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("rejected") }}</a
                    >
                </li>
                <li class="li {{ 'hot' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;hot&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("hot") }}</a
                    >
                </li>
                <li class="li {{ 'hold' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;hold&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("hold") }}</a
                    >
                </li>
                @if ($pipeCandidate->interview_date !== null)
                <li
                    class="li {{ 'selected' == $currentStage ? 'd-none' : '' }}"
                >
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;selected&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("selected") }}</a
                    >
                </li>
                <li class="li {{ 'backout' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;backout&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("backout") }}</a
                    >
                </li>
                @if($currentStage != 'joined')
                <li class="li {{ 'offered' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;offered&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("offered") }}</a
                    >
                </li>
                @endif @if($currentStage == 'offered')
                <li class="li {{ 'joined' == $currentStage ? 'd-none' : '' }}">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="changeStatus({{ $pipeCandidate->id }}, &quot;joined&quot;, &quot;{{
                            $currentStage
                        }}&quot;)"
                        >- {{ ucwords("joined") }}</a
                    >
                </li>
                @endif @endif

                <h6 class="dropdown-header">For Interview</h6>
                <li class="li">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="scheduleInterview({{ $pipeCandidate->id }})"
                    >
                        - Set Interview</a
                    >
                </li>
                <li class="li">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="rejectedByManager({{ $pipeCandidate->id }})"
                    >
                        - Reject By Manager</a
                    >
                </li>
                <li class="li">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="sendToHrMark({{ $pipeCandidate->id }})"
                    >
                        - Mark as Send to HR</a
                    >
                </li>

                <h6 class="dropdown-header">For Candidate</h6>
                {{--  <li class="li">
                    @if(!empty($pipeCandidate->batch_header_file))
                    <a
                        class="dropdown-item"
                        href="{{ url('download-single-batch-header/').'/'.$pipeCandidate->batch_header_file }}"
                        >- Download Batch Header</a
                    >
                    @else
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="generateBatchHeader({{ $pipeCandidate->id }},{{ $pipeCandidate->position_id }},{{$pipeCandidate->candidate_id}})"
                        >- Generate Batch Header</a
                    >
                    @endif
                </li>  --}}

                <li class="li">
                
                 @if(!empty($pipeCandidate->batch_header_file))
                   @if($pipeCandidate->batch_header_date == '2026-09-18')
                   <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="generateBatchHeader({{ $pipeCandidate->id }},{{ $pipeCandidate->position_id }},{{$pipeCandidate->candidate_id}})"
                        >- Generate Batch Header</a
                    >
                    @else
                    <a class="dropdown-item"
                        href="{{ url('batch-header/download-new-2026').'/'.$pipeCandidate->batch_header_file }}">
                        - Download Batch Header
                    </a>
                    @endif
                    @else
                    <a class="dropdown-item" href="javascript:void(0)" onclick="generateBatchHeader(
                                {{ $pipeCandidate->id }},
                                {{ $pipeCandidate->position_id }},
                                {{ $pipeCandidate->candidate_id }}
                            )">
                        - Generate Batch Header
                    </a>
                    @endif
                
                </li>
                <li class="li">
                
                    @if(!empty($pipeCandidate->new_batch_header_file))
                    <a class="dropdown-item"
                        href="{{ url('batch-header/download-new').'/'.$pipeCandidate->new_batch_header_file }}">
                        - Download New AI Batch Header
                    </a>
                    @else
                    <a class="dropdown-item" href="javascript:void(0)"
                        onclick="generateNewBatchHeader({{ $pipeCandidate->id }},{{ $pipeCandidate->position_id }},{{$pipeCandidate->candidate_id}})">
                        - Generate New AI Batch Header
                    </a>
                    @endif
                </li>
                @php // $question =
                \App\Models\InterviewQuestions::where('position_id',
                $position->id)->first();
                 $w_name =  $pipeCandidate->candidate->name ?? '';
                $w_contact =
                $pipeCandidate->candidate->mobile;
                 $w_p_name =
                $position->position_name ?? '-'; $qna = "Hey $w_name , This is
                an interview question and answer regarding $w_p_name
                (position).%0aLink -
                https://www.white-force.com/jobs/interview-question-answer/$position->id";
                $api = "
                https://api.whatsapp.com/send/?phone=91$w_contact&text=$qna&type=phone_number&app_absent=0"
                @endphp
                <li class="li">
                    <a class="dropdown-item" href="{{ $api }}" target="_blank"
                        >- Send Q&A Via Whatsapp</a
                    >
                </li>
                <li class="li">
                    <a
                        class="dropdown-item"
                        href="javascript:void(0)"
                        onclick="sendJd({{ $pipeCandidate->id }})"
                        >- Send JD</a
                    >
                </li>
            </ul>
        </div>
    </div>
    <div class="card1 candidateCard" draggable="true">
        <div class="card-head row">
            <div class="candidate-name col-md-10 d-flex align-items-top">
                <div
                    class="form-check custom-checkbox mb-3 check-xs pipelineChkBox"
                >
                    <input type="checkbox" value="{{ $pipeCandidate->id }}"
                    class="form-check-input sourceCheckBox allcanididates"
                    id="pipeline_{{ $pipeCandidate->id }}"
                    {{ $currentStage == "joined" ? "disabled" : "" }}> {{--
                    <label
                        class="form-check-label"
                        for="pipeline_{{ $pipeCandidate->id }}"
                    ></label>
                    --}}
                </div>
                <div>
                    <div style="margin-left: 15px; position: relative">
                        @if (strlen($pipeCandidate->candidate->name) > 12)

                        <h6 title="{{ $pipeCandidate->candidate->name }}">
                            {{ substr($pipeCandidate->candidate->name, 0, 12) . '...' }}
                            @if($pipeCandidate->is_reapproached)
                            <span class="badge badge-xs badge-info text-white ms-1" style="font-size: 8px; padding: 1px 3px; background-color: #3f51b5;">Reapproached</span>
                            @endif
                        </h6>
                        @else
                        <h6>
                            {{ $pipeCandidate->candidate->name ?? ''}}
                            @if($pipeCandidate->is_reapproached)
                            <span class="badge badge-xs badge-info text-white ms-1" style="font-size: 8px; padding: 1px 3px; background-color: #3f51b5;">Reapproached</span>
                            @endif
                        </h6>
                        @endif @if($pipeCandidate->joining_date) @php
                        $joinedDate = modDate($pipeCandidate->joining_date, 'M
                        d, Y'); $ctc = ucwords($pipeCandidate->offerd_ctc);
                        $string = "Date of Joining - $joinedDate, CTC -
                        ".inc_format($ctc ?? 0); @endphp
                        <p style="color: #eb8153">
                            <marquee
                                onmouseover="this.stop();"
                                onmouseout="this.start();"
                                scrollamount="3.5"
                            >
                                {{ $string }}
                            </marquee>
                        </p>
                        @elseif ($pipeCandidate->interview_date) @php $date =
                        modDate($pipeCandidate->interview_date, 'M d, Y');
                        $place = ucwords($pipeCandidate->interview_venue);
                        $string = "Interview Date - $date, Venue - $place, Time
                        - $pipeCandidate->interview_time_from -
                        $pipeCandidate->interview_time_to"; @endphp

                        <p style="color: green">
                            <marquee
                                onmouseover="this.stop();"
                                onmouseout="this.start();"
                                scrollamount="3.5"
                            >
                                {{ $string }}
                            </marquee>
                        </p>
                        @else
                        <p style="color: rgb(255, 0, 0)">
                            Interview not scheduled.
                        </p>

                        @endif
                        @php
                        $percent = 46;
                        @endphp
                        
                    </div>
                </div>
            </div>
        </div>

        <div class="inside">
            <div class="card-content">
                <div class="candidate-details">
                    <div class="details-title">
                        <i class="bi bi-telephone" aria-hidden="true"></i>
                        {{ $pipeCandidate->candidate->mobile ?? '00000-00000' }}
                    </div>
                </div>
                <div class="candidate-details">
                    <div class="details-title">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        {{ $pipeCandidate->candidate->email ?? 'Email Not Found' }}
                    </div>
                </div>
                <div class="candidate-details">
                    <div class="details-title">
                        <i class="bi bi-stopwatch" aria-hidden="true"></i>
                        {{ modDate($pipeCandidate->created_at, 'M d , Y H:i A') }}
                    </div>
                </div>
                @include('pages.position.pipeline._interview_reminder_badge')
                @php $percent = $pipeCandidate->matching_percentage ?? 0;
                @endphp
                 <div class="cent-to-hr">
                        @if($pipeCandidate->rejected_by_manager == 1)
                   
                       <span class="my-tooltip" style="font-size: 25px; color: #0074ff"
                            data-placement="top" id="tooltip-{{ $pipeCandidate->id }}"
                            title="Reason : {{ $pipeCandidate->rejected_reason }}"
                            data-html="true"> <i style="font-size: 22px;color: red;" class="fa-solid fa-triangle-exclamation"></i></span>
                        @else
                        @if(isset($pipeCandidate->sent_to_hr) || !empty($pipeCandidate->software_sent_to_hr))
                        @php
                        $sentDate = !empty($pipeCandidate->software_sent_to_hr) ? $pipeCandidate->software_sent_to_hr : $pipeCandidate->sent_to_hr;
                        @endphp
                        <span class="my-tooltip" style="font-size: 16px; color: #0074ff"
                            data-placement="top" id="tooltip-{{ $pipeCandidate->id }}"
                            title="To HR: {{ modDate($sentDate, 'M, d Y h:i A') }}<br>Added: {{ modDate($pipeCandidate->created_at, 'M, d Y h:i A') }}"
                            data-html="true">
                            ★
                        </span>
                        
                        @else
                        <span style="font-size: 16px"> ★ </span>
                        @endif
                    @endif
                    </div>
                <div class="percentage-score">
                  
                    {{-- @php
                        $percent = 30 ?? 0;
                        $radius = 35;
                        $circumference = 2 * pi() * $radius;
                        $offset = $circumference - ($percent / 100 * $circumference);
                    @endphp --}}
                    @php
                        // Use candidate's matching percent if available
                        $percent = $pipeCandidate->matching_percentage ?? 0;
                        $radius = 35;
                        $cx = 40;
                        $cy = 40;
                        $startAngle = -90;
                        $endAngle = ($percent / 100) * 360 + $startAngle;
                        $start = [
                            'x' => $cx + $radius * cos(deg2rad($startAngle)),
                            'y' => $cy + $radius * sin(deg2rad($startAngle))
                        ];
                        $end = [
                            'x' => $cx + $radius * cos(deg2rad($endAngle)),
                            'y' => $cy + $radius * sin(deg2rad($endAngle))
                        ];
                        $largeArcFlag = $percent > 50 ? 1 : 0;
                    @endphp
                    @php
                        // Decide progress color based on percent
                        if ($percent < 50) {
                            $progressColor = '#ff4d4f'; // red
                        } elseif ($percent < 80) {
                            $progressColor = '#ffc107'; // yellow
                        } else {
                            $progressColor = '#33c959'; // green
                        }
                    @endphp
                    <style>
                        @keyframes pulse {
                            0% {
                                box-shadow: 0 0 0 0 rgba(255,77,79, 0.5);
                            }
                            70% {
                                box-shadow: 0 0 0 10px rgba(255,77,79, 0.0);
                            }
                            100% {
                                box-shadow: 0 0 0 0 rgba(255,77,79, 0.0);
                            }
                        }
                        .pulse-effect {
                            animation: pulse 1.5s infinite;
                            border-radius: 50%;
                            /* on SVG, outline the area */
                            display: inline-block;
                        }
                    </style>
                    <span @if($percent < 50) class="pulse-effect" @endif style="display:inline-block;">
                        <svg
                            class="progress"
                            width="80"
                            height="80"
                            viewBox="0 0 80 80"
                            data-progress="{{ $percent }}"
                        >
                            <!-- Draw full background circle (for base) -->
                            <circle
                                cx="40"
                                cy="40"
                                r="35"
                                stroke="#eee"
                                stroke-width="8"
                                fill="none"
                            />
                            <!-- Draw perfect circular progress using stroke-dasharray and stroke-dashoffset -->
                            @php
                                $circumference = 2 * M_PI * $radius;
                                $offset = $circumference * (1 - $percent / 100);
                            @endphp
                            @if($percent > 0)
                            <circle
                                cx="40"
                                cy="40"
                                r="35"
                                stroke="{{ $progressColor }}"
                                stroke-width="8"
                                fill="none"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $offset }}"
                                transform="rotate(-90 40 40)"
                                style="transition: stroke-dashoffset 0.6s ease;"
                            />
                            @endif
                            <text
                                x="50%"
                                y="55%"
                                style="font-size: 15px;"
                                text-anchor="middle"
                                dominant-baseline="middle"
                            >
                                {{ $percent }}%
                            </text>
                        </svg>
                    </span>
                </div>
            </div>
            <div class="score-status">
                <p class="badge bg-badge-danger" style="padding: 4px">
                    {{ modDate($pipeCandidate->candidate->created_at, 'M, d Y H:i A') }}
                </p>
            </div>
            <div class="pipeline-Added">
                <div class="details-title justify-content-between">
                    {{ ucwords($pipeCandidate->candidate->createdBy->name ?? 'user') }}
                    |
                    {{ ucwords($pipeCandidate->pco->name ?? 'User') }}
                    <div class="d-flex">
                        <div class="added-co" style="position: relative">
                            <img
                                src="{{ (!empty($pipeCandidate->candidate) && !empty($pipeCandidate->candidate->createdBy) && !empty($pipeCandidate->candidate->createdBy->thumb())) ? $pipeCandidate->candidate->createdBy->thumb() : '' }}"
                                alt=""
                            />
                        </div>
                        <div
                            class="added-pco"
                            style="position: relative; right: 0px"
                        >
                            <img
                                src="{{ (!empty($pipeCandidate->pco) && !empty($pipeCandidate->pco->thumb())) ? $pipeCandidate->pco->thumb() : '' }}"
                                alt=""
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</label>
@endforeach @else
<div align="center">
    <img
        style="width: 180px; opacity: 1; margin: 45px"
        src="https://i.pinimg.com/originals/6b/60/14/6b6014a6ea8d146062de5714bb1b2666.png"
        alt=""
    />
    <hr />
    <small style="opacity: 0.6">No Candidate available</small>
</div>
@endif

<script>
    var currentStage = "{{ ucfirst($currentStage) }}";
    var counts = "{{ count($candidates) }}";
    $("#" + currentStage + "_count").html(counts);

    $(document).ready(function () {
      $('.my-tooltip').tooltip({
            html: true
        });
    });
    
</script>
