@extends('partner_master.master')
@section('title', 'Pipeline')
@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/partner/pipeline_style.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap" rel="stylesheet">

<div id="loader-container" style="display:none;">
    <div class="three-bounce">
        <div class="sk-child sk-bounce1"></div>
        <div class="sk-child sk-bounce2"></div>
        <div class="sk-child sk-bounce3"></div>
    </div>
</div>
<div class="content-custom" style="min-height:634px !important;">

    <div class="row">
        <div class="pipelineDetails row justify-content-between align-items-center">
            <div class="positionTitle col-md-3">
                <div class="welcome-text" align="left">


                    <h4>
                        Position - <b class="processEx">{{ ucwords($position->position_name) }}</b>
                        <br>
                        <small class="client">Client/Company - <a
                                href="{{ url('position?id=' . $position->findClientGet->id) }}">{{ ucwords(
                                        !empty($position->findClientGet) && !empty($position->findClientGet->name) ? $position->findClientGet->name : '-',
                                    ) }}</a></small>
                    </h4>

                </div>

            </div>
            <div class="positionButtons col-md-9">

                <div class="allButtons">

                    <div class="btn-group" role="group" aria-label="Button group with nested dropdown"
                        style="margin-right: 15px;">


                        <button onclick="downloadTracker();" type="button" class="btn-sm btn btn-success">
                            Tracker&nbsp;&nbsp;&nbsp;
                            <span class="fa fa-download icons"></span>
                        </button>

                        <button onclick="bulkBatchHeaderDownload()"
                            type="button" class="btn-sm btn btn-light">Batch
                            Header&nbsp;&nbsp;&nbsp;<span
                                class="fa fa-download icons"></span></button>

                        <button onclick="bulkNewBatchHeaderDownload()" type="button" class="btn-sm btn btn-success">
                            New AI Batch Header&nbsp;&nbsp;&nbsp;
                            <span class="fa fa-download icons"></span>
                        </button>

                        <button onclick="showCandidateToAdd()" type="button" class="btn btn-sm btn-light">Add
                            &nbsp;&nbsp;&nbsp;<span class="fa fa-plus icons"></span></button>



                        <button onclick="AskToRescheduleInrerview()" type="button"
                            class="btn btn-sm btn-dark">Reschedule
                            Inrerview
                            <i class="fa-solid fa-alarm-clock"></i>
                        </button>
                        @if (Auth::user()->role == 'admin')
                        <button onclick="deleteCandidate()" type="button" class="btn btn-sm btn-danger">Remove
                            &nbsp;&nbsp;&nbsp;<span class="fa fa-trash"></span></button>
                        @endif
                        @php
                        $chats = DB::table('pipeline_remarks')->where('pipeline_id', $position->id)->first();
                        @endphp
                        @if (isset($chats))
                        <button onclick="openchat()" type="button" class="btn btn-sm btn-success">Remarke
                            &nbsp;&nbsp;&nbsp;<span class="mdi mdi-check-circle-outline"></span></button>
                        @else
                        <button onclick="openchat()" type="button" class="btn btn-sm btn-info">Remark
                            &nbsp;&nbsp;&nbsp;<span class="fas fa-comments"></span></button>
                        @endif


                    </div>


                </div>

            </div>
        </div>



        <div class="pipeline">

            @foreach ($stages as $key => $stage)
            <div class="col-md-3 position" id="{{ strtolower($stage) }}_section"
                style="{{ $key == 'Joined' ? 'background: #b8f400b0' : '' }}">

                <script>
                    $(function() {
                        var stage = "{{ $stage }}";
                        getCandidateAccordingStage(stage);
                    });
                </script>
                <div class="positionHeading d-flex justify-content-between">
                    <h5>{{ strtoupper($stage) }}</h5>

                    <p id="{{ $key }}_count"><span class="badge badge-primary"
                            style="    position: relative;top: -3px; border-radius:70px;"
                            id="{{ ucwords($stage) }}_count">{{ $$stage }}</span>
                    </p>
                </div>
                <div class="position-pipe" id="{{ strtolower($stage) }}_candidate_section">

                    @for ($i = 0; $i < 10; $i++)
                        <div class="skeleton">
                        <div class="skeleton-left">
                            <div class="line"></div>
                            <div class="line  w75"></div>
                        </div>
                        <div class="skeleton-right">
                            <div class="square circle"></div>
                        </div>
                </div>
                @endfor
            </div>
        </div>
        @endforeach
    </div>
</div>
</div>


<div class="opc-drawer" id="chatbox">
    <div class="opc-backdrop" onclick="closeChat()"></div>

    <div class="opc-panel">
        {{-- Header --}}
        <div class="opc-head">
            <button type="button" class="opc-close" onclick="closeChat()" title="Close">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="opc-head-ic"><i class="fa-solid fa-comments"></i></div>
            <h6>Pipeline Chat History</h6>
            <p>Conversation &amp; updates for this pipeline</p>
        </div>

        {{-- Messages --}}
        <div class="opc-body dz-scroll" id="DZ_W_Contacts_Body3">
            <div class="opc-loader" id="loader_preview">
                <div>Wait for response</div>
                <div class="sk-child sk-bounce1"></div>
                <div class="sk-child sk-bounce2"></div>
                <div class="sk-child sk-bounce3"></div>
            </div>
        </div>

        {{-- Footer / input --}}
        <div class="opc-footer">
            <span class="opc-attach" onclick="openfile()" title="Select Image" id="selected_file">
                <i class="fas fa-paperclip"></i>
            </span>
            <input type="file" name="screenshot" id="file" hidden>
            <input type="text" class="opc-input" name="information" placeholder="Type your message..."
                id="textInfo" onkeypress="handleKeyPress(event)">
            <button type="button" class="opc-send" onclick="saveData()" title="Send">
                <i class="fa fa-location-arrow"></i>
            </button>
        </div>
    </div>
</div>

<form action="{{ url('batch-header/download-bulk-new') }}" id="bulk_new_batch_header_form" method="post"
    style="display:none">
    @csrf
    <input type="hidden" name="selected_pipeline_ids" id="selected_pipeline_ids_new" value="">
</form>
<form action="{{ url('download-bulk-batch-header') }}" id="bulk_batch_header_form" method="post"
    style="display:none">
    @csrf
    <input type="hidden" name="selected_pipeline_ids" id="selected_pipeline_ids" value=''>
</form>

<form action="{{ url('download-tracker') }}" id="tracker_form" method="post" style="display:none">
    @csrf
    <input type="hidden" name="selected_pipeline_ids" id="selected_pipeline_ids_tracker" value=''>
</form>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    showPipelineData();

    var addCandidateModal = `
    <div class="modal-header custom-modal-header">
  
                <div class="col-sm-12">
                    <input type="text" id="searchQuery"
                        placeholder="Serach Candidate By Name, Email or Contact Number" class="form-control"
                        onkeyup="getCandidateBySearch()" checked>

                    <div class="m-2 d-flex justify-content-between">
                        <small>Checked Candidates will see you
                            after clicking</small>


                        <a href="javascript::void(0)" ><small style="position:relative;"><input style="position: absolute; top: 2px; right: 114px;"  type="checkbox" id="created_by_me" onclick="getCandidateBySearch()"> Created by <b> Others </b></small></a>

                    </div>
               
                    <div id="sel-can-section" class="ccscroll">


                    </div>
                </div>
                <button type="button" class="opa-close" id="closePopup" title="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>

            </div>

            <div class="modal-body custom-modal-body" id="modal-body">

            </div>
    `;
    var cardLoading = `
    <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                            <div class="skeleton">
                                <div class="skeleton-left">
                                    <div class="line"></div>
                                    <div class="line  w75"></div>
                                </div>
                                <div class="skeleton-right">
                                    <div class="square circle"></div>
                                </div>
                            </div>
                `;
    $(function() {
        $('[data-toggle="tooltip"]').tooltip();
    })

    function addCandidate(id) {
        $.get("{{ url('add_candidate_to_pipeline') }}", {
            id: id,
        }, function(response) {
            $('#commonModalBody').html(response);
            $('#rightModal').modal('show');
            // $('#commonModal').modal('show');
        });
    }


    function scheduleInterview(pipeline) {
        $('#modal-section').html('');
        $.get("{{ url('open-schedule-interview-modal') }}" + "/" + pipeline, function(response) {
            $('#modal-section').html(response);
            $('#rightModal').modal('show');
        });

    }

    function showInterviewReminderCalls(pipeline) {
        $('#modal-section').html('');
        $.get("{{ url('pipeline-interview-reminder-calls') }}" + "/" + pipeline, function(response) {
            $('#modal-section').html(response);
            $('#rightModal').modal('show');
        });
    }

    function rejectedByManager(pipeline) {
        $('#modal-section').html('');
        $.get("{{ url('reject-by-manager-model') }}" + "/" + pipeline, function(response) {
            $('#modal-section').html(response);
            $('#rightModal').modal('show');
        });

    }

    function sendJd(pipeline) {
        $.ajax({
            url: "{{ url('send-jd') }}" + "/" + pipeline,
            type: "POST",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
                console.log(response);
            },
            error: function(error) {
                console.log(error);
            }
        });

    }

    function showPipelineData() {
        var owners = $('#owners');
        if (owners.length === 0) { // owners filter comment-out hai
            $('.allCandidate').show();
            return;
        }
        var user = owners.val();
        if (user == 0) {
            $('.allCandidate').show();
        } else {
            $('.allCandidate').hide();
            $('.pco-user' + user).show();
        }
    }


    $("#setinterview").click(function(e) {
        e.preventDefault(); // avoid to execute the actual submit of the form.

        var form = $(this);
        var actionUrl = form.attr('action');

        $.ajax({
            type: "POST",
            url: actionUrl,
            data: form.serialize(), // serializes the form's elements.
            success: function(data) {
                alert(data); // show response from the php script.
            }
        });

    });

    function scheduleInterviewSubmit(e) {

        var isValid = $("#setinterview").valid();
        if (!isValid) {
            return false;
        }

        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ];
        $.ajax({
            type: "POST",
            url: "{{ url('set-interview') }}",
            data: $('#setinterview').serialize(),
            success: function(result) {
                if (result == 1) {
                    $('#rightModal').modal('hide');
                    $.each(stages, function(index, stage) {
                        $('#' + stage + '_candidate_section').html(cardLoading);
                        getCandidateAccordingStage(stage);
                    });
                }
            }
        });
    }


    function scheduleInterviewBulkSubmit(e) {

        var isValid = $("#setinterview").valid();
        if (!isValid) {
            return false;
        }

        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ];
        $.ajax({
            type: "POST",
            url: "{{ url('set-interview-multiple') }}",
            data: $('#setinterview').serialize(),
            success: function(result) {
                if (result == 1) {
                    $('#rightModal').modal('hide');
                    $.each(stages, function(index, stage) {
                        $('#' + stage + '_candidate_section').html(cardLoading);
                        getCandidateAccordingStage(stage);
                    });
                }
            }
        });
    }

    function offerDetailsSubmit(e) {

        var isValid = $("#offerForm").valid();
        if (!isValid) {
            return false;
        }
        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ];
        $.ajax({
            type: "POST",
            url: "{{ url('set-offer-detail') }}",
            data: $('#offerForm').serialize(),
            success: function(result) {
                if (result == 1) {
                    $('#rightModal').modal('hide');
                    $.each(stages, function(index, stage) {
                        $('#' + stage + '_candidate_section').html(cardLoading);
                        getCandidateAccordingStage(stage);
                    });
                }

            }
        });
    }





    function getCandidateAccordingStage(stage) {
        var position = "{{ $position->id }}";

        $.ajax({
            type: "get",
            url: "{{ url('get-candidate-accroding-stage') }}",
            data: {
                stage: stage,
                position: position
            },
            success: function(data) {
                setTimeout(function() {
                    $('#' + stage + '_candidate_section').html(data);
                    showPipelineData();
                }, 200);
            }
        });
    }


    function changeStatus(pipeline, stage, previousStage) {
        var position = "{{ $position->id }}";
        var stage = stage;

        if (stage == 'offered') {
            $.get("{{ url('open-offerd-interview-modal') }}" + "/" + pipeline,
                function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                });

        } else if (stage == 'joined') {
            $.get("{{ url('open-joined-modal') }}" + "/" + pipeline,
                function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                });
        } else {
            $.ajax({
                type: "get",
                url: "{{ url('pipeline-stage-update') }}",
                data: {
                    pipeline: pipeline,
                    stage: stage
                },
                success: function(data) {

                    $('#' + stage + '_candidate_section').html(cardLoading);
                    $('#' + previousStage + '_candidate_section').html(cardLoading);
                    getCandidateAccordingStage(stage);
                    getCandidateAccordingStage(previousStage);
                }
            });
        }
    }


    function showCandidateToAdd() {
        $.get("{{ url('add-candidate-to-pipeline', [$position->id]) }}", function(data) {
            $('#modal-section').html('');
            $('#modal-section').html(addCandidateModal);
            $('#modal-body').html(data);
            $('#rightModal').modal('show');
        });
    }

    function deleteCandidate() {
        var candidates = [];
        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ];
        $('.allcanididates:checked').each(function() {
            candidates.push($(this).val());
        });

        $.get("{{ url('remove-candidate-from-pipeline') }}", {
            candidates
        }, function(data) {
            if (data == 1) {

                $.each(stages, function(index, stage) {
                    $('#' + stage + '_candidate_section').html(cardLoading);
                    getCandidateAccordingStage(stage);
                });

            }
        });
    }
</script>


<script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
<script>
    $("#setinterview").validate({
        rules: {
            interview_date: "required",
            interview_time_from: "required",
            interview_time_to: "required",
            interview_venue: "required",
        },
        messages: {
            interview_date: "Please select interview date",
            interview_time_from: "Please select interview time from",
            interview_time_to: "Please select interview time to",
            interview_venue: "Please enter interview venue",
        }
    });



    function generateBatchHeader(pipeline_id, position_id, candidate_id) {
        var loader = document.querySelector('#loader-container');
        loader.style.display = "block";
        $.ajax({
            type: "get",
            url: "{{ url('candidate-batch-header') }}/" + pipeline_id + '/' + position_id +
                '/' + candidate_id,
            success: function(response) {
                loader.style.display = "none";
                if (response.status === false) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Resume Missing',
                        text: response.message
                    });
                    return;
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message
                }).then(() => {
                    location.reload();
                });
            },
            error: function(xhr) {
                loader.style.display = "none";
                Swal.fire({
                    icon: 'error',
                    title: 'Something went wrong',
                    text: 'Unable to generate batch header.'
                });
            }
        });
    }

    function bulkBatchHeaderDownload() {
        var selected_pipeline_ids = new Array();
        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });
        if (selected_pipeline_ids.length == 0) {
            errorMsg("Please select candidates");
            return false;
        }
        $("#selected_pipeline_ids").val(selected_pipeline_ids);
        $("#bulk_batch_header_form").submit();
    }

    function saveJoinedDetails() {

        var isValid = $("#joiningdetailsform").valid();
        if (!isValid) {
            return false;
        }

        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ];
        var formData = new FormData();
        $('#joiningdetailsform :input').each(function() {
            var element = $(this);
            var fieldName = element.attr('name');
            var fieldType = element.attr('type');
            if (fieldType === 'file') {
                var file = element[0].files[0];
                formData.append(fieldName, file);
            } else {
                var fieldValue = element.val();
                formData.append(fieldName, fieldValue);
            }
        });
        $.ajax({
            method: 'POST',
            url: "{{ url('saved-joined-details') }}",
            data: formData,
            dataType: 'json',
            processData: false,
            contentType: false,
            success: function(response) {
                $('#rightModal').modal('hide');
                if (response == 1) {
                    $.each(stages, function(index, stage) {
                        $('#' + stage + '_candidate_section').html(cardLoading);
                        getCandidateAccordingStage(stage);
                    });
                } else {
                    errorMsg('Target Not Assigned!!')
                }

            }

        });
    }


    function downloadTracker() {
        var selected_pipeline_ids = new Array();
        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });
        if (selected_pipeline_ids.length == 0) {
            errorMsg("Please select candidates");
            return false;
        }

        $("#selected_pipeline_ids_tracker").val(selected_pipeline_ids);
        $("#tracker_form").submit();
    }


    function setBulkInterview() {
        var candidates = [];
        $('.allcanididates:checked').each(function() {
            candidates.push($(this).val());
        });

        if (candidates.length == 0) {
            errorMsg("Please select candidates");
            return false;
        }


        $('#modal-section').html('');
        $.get("{{ url('open-schedule-interview-modal-multiple') }}", {
            candidates
        }, function(response) {
            $('#modal-section').html(response);
            $('#rightModal').modal('show');
        });
    }


    function openfile() {
        var a = document.querySelector('#file');
        a.click();
    }

    document.querySelector('#file').addEventListener('change', (event) => {
        const inputFile = event.target;

        if (inputFile.files.length > 0) {
            var a = document.querySelector('#file').value;
            a = a.split('\\').pop().split('/').pop();
            document.querySelector('#selected_file').classList.add('bg-primary');
            $("#selected_file").attr('title', a)
            $("#selected_file").attr('data-original-title', a)
        } else {

            $("#selected_file").attr('title', 'Select Image')
            $("#selected_file").attr('data-original-title', 'Select Image')

            document.querySelector('#selected_file').classList.remove('bg-primary');
        }
    });

    function openchat() {
        $('#chatbox').addClass('active');
        const url = window.location.href;
        const parts = url.split('/');
        const id = parts[parts.length - 1];
        $.ajax({
            url: "{{ url('pipeline-previous-chat') }}",
            type: "GET",
            data: {
                id: id
            },
            success: function(response) {
                $('#DZ_W_Contacts_Body3').empty();
                $('#DZ_W_Contacts_Body3').append(response);
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    function closeChat() {
        $('#chatbox').removeClass('active');
    }

    $('#selected_file').tooltip('show');

    function saveData() {
        var inputText = document.getElementById('textInfo').value;
        const textValue = inputText.replace(/\n/g, '<br>');
        const fileInput = document.getElementById('file');
        const file = fileInput.files[0];
        const url = window.location.href;
        const parts = url.split('/');
        const id = parts[parts.length - 1];

        const formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}");
        formData.append('text', textValue);
        formData.append('file', file);
        formData.append('pipeline_id', id);

        $.ajax({
            url: "{{ url('store-pipeline-chat') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {

                const successData = (response.success && response.success.chat !== null) ? response.success
                    .chat : '';
                const date = response.success.created_at;
                const image = response.success.image_path;
                let id = response.success.id;
                if (response.success.image_path) {
                    $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">
               <div class="msg_cotainer_send" style="width:60%">
                    <div style="position: absolute;right: 12px;top: -6px;cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>` + successData + `
                    <br>
                    <div>
                        <a href="https://white-force.com/plus/pipeline_chats/${image}" target="_blank">
                       <img src="https://white-force.com/plus/pipeline_chats/${image}" width="100%" alt="not found" style="border-radius: 5px;">
                        </a>
                   </div>
                    <span class="msg_time_send">` + date + `&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
                </div>
                <div class="img_cont_msg">
                   <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt=""
                   onerror="this.onerror=null;this.src='https://static.vecteezy.com/system/resources/thumbnails/005/346/410/small_2x/close-up-portrait-of-smiling-handsome-young-caucasian-man-face-looking-at-camera-on-isolated-light-gray-studio-background-photo.jpg';">
                </div>
            </div>
        `);
                } else {
                    $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">

            <div class="msg_cotainer_send">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>` + successData + `
                    <br>
                    <span class="msg_time_send">` + date + `&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
                </div>
                <div class="img_cont_msg">
                  <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt=""
     onerror="this.onerror=null;this.src='https://static.vecteezy.com/system/resources/thumbnails/005/346/410/small_2x/close-up-portrait-of-smiling-handsome-young-caucasian-man-face-looking-at-camera-on-isolated-light-gray-studio-background-photo.jpg';">
                </div>
            </div>
        `);
                }
                formData.delete('_token');
                formData.delete('text');
                formData.delete('file');
                formData.delete('pipeline_id');
                fileInput.value = '';
                document.getElementById('textInfo').value = '';
            },
            error: function(error) {
                console.log(error);
            }
        });
    }

    function handleKeyPress(event) {
        $('#start_conversation').remove();
        if (event.key === 'Enter') {
            saveData();
        }
    }



    function deleteChat(id, e) {
        $.ajax({
            url: "{{ url('delete-pipeline-chat') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                chat_id: id,
            },
            success: (response) => {
                console.log(response);
                if (response.success == true) {
                    var parentDiv = e.closest('.chat-start');
                    parentDiv.remove();
                    alert("The message has been deleted successfully.");
                } else {
                    alert("You are not authorized to delete this chat");
                }
            },
            error: (error) => {
                console.log(error);
            }
        })
    }

    function bulkStageChange() {
        var selected_pipeline_ids = new Array();

        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });
        // console.log(selected_pipeline_ids);
        if (selected_pipeline_ids.length == 0) {
            errorMsg("Please select candidates");
            return false;

        }
        var stages = [
            'sourcing',
            'telephonic',
            'f2f',
            'not_attend',
            'rejected',
            'hot',
            'hold',
            'selected',
            'backout',
            'offered',
            'joined',
        ]

        const {
            value: stage
        } = Swal.fire({
            title: "Select Stage",
            input: "select",
            inputOptions: {
                Stage: {
                    sourcing: "sourcing",
                    telephonic: "telephonic",
                    f2f: "f2f",
                    not_attend: "not_attend",
                    rejected: "rejected",
                    hot: "hot",
                    hold: "hold",
                    backout: "backout",
                },
            },
            inputPlaceholder: "Select Stage",
            showCancelButton: true,
            inputValidator: (value) => {
                return new Promise((resolve) => {
                    if (value) {
                        $.ajax({
                            type: "POST",
                            url: "{{ url('bulk-stage-change') }}",
                            data: {
                                _token: "{{ csrf_token() }}",
                                pipeline: selected_pipeline_ids,
                                stage: value,
                            },
                            success: function(result) {
                                // console.log(result);
                                if (result == 1) {
                                    resolve(Swal.fire(
                                        `<h4>Bulk Stage Change on :<b class="text-success"> ${value}</b></h4>`
                                    ));
                                    $.each(stages, function(index, stage) {
                                        $('#' + stage + '_candidate_section')
                                            .html(cardLoading);
                                        getCandidateAccordingStage(stage);
                                    });
                                } else if (result == 2) {
                                    resolve(Swal.fire(
                                        `<h4>One of your selected Candidate in Offered List <b class="text-danger">Can't Change Stage </b></h4>`
                                    ));
                                    $.each(stages, function(index, stage) {
                                        $('#' + stage + '_candidate_section')
                                            .html(cardLoading);
                                        getCandidateAccordingStage(stage);
                                    });
                                } else {
                                    resolve(Swal.fire(
                                        `<h4>Something Went Wrong :<b class="text-danger">Can't Change Stage </b></h4>`
                                    ));
                                    $.each(stages, function(index, stage) {
                                        $('#' + stage + '_candidate_section')
                                            .html(cardLoading);
                                        getCandidateAccordingStage(stage);
                                    });
                                }
                            }
                        })
                    } else {
                        resolve("You need to select Stage :)");
                    }
                });
            }
        });

    }

    function sendToHrMark(e) {

        $.ajax({
            type: "POST",
            url: "{{ url('send-to-hrMark') }}",
            data: {
                _token: "{{ csrf_token() }}",
                id: e
            },
            success: function(result) {
                // console.log(result);
                var stages = [
                    'sourcing',
                    'telephonic',
                    'f2f',
                    'not_attend',
                    'rejected',
                    'hot',
                    'hold',
                    'selected',
                    'backout',
                    'offered',
                    'joined',
                ]
                if (result == "1") {
                    $.each(stages, function(index, stage) {
                        $('#' + stage + '_candidate_section').html(cardLoading);
                        getCandidateAccordingStage(stage);
                    });
                }
            }
        });
    }

    function bulkSendtoHR() {
        var selected_pipeline_ids = [];
        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });

        if (selected_pipeline_ids.length == 0) {
            errorMsg("Please select candidates");
            return false;
        }

        Swal.fire({
            title: "Are you sure?",
            text: "You want to send selected candidates to HR?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Send",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    type: "POST",
                    url: "{{ url('bulk-send-to-hr') }}",
                    data: {
                        _token: "{{ csrf_token() }}",
                        pipeline_ids: selected_pipeline_ids
                    },
                    success: function(response) {
                        if (response == "1") {
                            Swal.fire("Sent!", "Candidates marked as sent to HR.", "success");
                        } else {
                            Swal.fire("Failed", "Something went wrong.", "error");
                        }

                        var stages = [
                            'sourcing', 'telephonic', 'f2f', 'not_attend', 'rejected',
                            'hot', 'hold', 'selected', 'backout', 'offered', 'joined',
                        ];
                        $.each(stages, function(index, stage) {
                            $('#' + stage + '_candidate_section').html(cardLoading);
                            getCandidateAccordingStage(stage);
                        });
                    }
                });
            }
        });
    }

    function AskToRescheduleInrerview() {
        var selected_pipeline_ids = [];
        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });

        if (selected_pipeline_ids.length === 0) {
            alert("Please select candidates");
            return false;
        }

        $.ajax({
            url: "{{ url('send-whatsapp-to-not-attend') }}",
            type: "GET",
            data: {
                pipelineIds: selected_pipeline_ids,
            },
            success: function(response) {
                if (response.message) {
                    alert(response.message);
                }

                if (response.warning) {
                    alert(response.warning);
                }
            },
            error: function(xhr) {
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    alert(xhr.responseJSON.message);
                } else {
                    alert("Something went wrong. Please try again.");
                }
            }
        });
    }
</script>

<script>
    function bulkNewBatchHeaderDownload() {
        var selected_pipeline_ids = [];
        $(".candidateCard input[type=checkbox]:checked").each(function() {
            selected_pipeline_ids.push(this.value);
        });
        if (selected_pipeline_ids.length == 0) {
            errorMsg("Please select candidates");
            return false;
        }
        $("#selected_pipeline_ids_new").val(selected_pipeline_ids);
        $("#bulk_new_batch_header_form").submit();
    }
</script>

<script>
    function generateNewBatchHeader(pipeline_id, position_id, candidate_id) {
        Swal.fire({
            title: 'Include Contact Details?',
            text: "Do you want to show candidate contact details in resume?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes',
            cancelButtonText: 'No'
        }).then((result) => {

            let allowCredentials = result.isConfirmed ? true : false;

            var loader = document.querySelector('#loader-container');
            loader.style.display = "block";

            $.ajax({
                type: "GET",
                url: "{{ url('batch-header/generate-new') }}/" + pipeline_id + '/' + position_id +
                    '/' + candidate_id,
                data: {
                    allowCredentials: allowCredentials
                },
                success: function(response) {
                    loader.style.display = "none";
                    if (response.status === false) {
                        Swal.fire('Error', response.message, 'error');
                        return;
                    }
                    Swal.fire({
                        icon: 'success',
                        title: 'Started 🚀',
                        text: response.message
                    });
                    setTimeout(() => {
                        location.reload();
                    }, 4000);
                },

                error: function() {
                    loader.style.display = "none";
                    Swal.fire('Error', 'Something went wrong', 'error');
                }
            });

        });
    }
</script>
@endsection