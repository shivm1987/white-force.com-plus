@extends('partner_master.master')
@section('title', 'Interview Pannel Report')
@section('content')
    <style>
        th {
            text-align: center;
            padding: 10px;
            font-size: 15px !important;
            color: black;
        }

        td {
            text-align: center;
            font-weight: 500 !important;
            font-size: 14px !important;
            color: black;
        }

        table.table tr {
            border-top: 1px solid #cfcfcf !important;
            border-bottom: 1px solid #cfcfcf !important;
        }

        table.table tr>td,
        table.table tr>th {
            border: 1px solid #cfcfcf !important;
        }

        .table-container {
            position: relative;

        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            position: sticky;
            top: 0;
            background-color: white;
            z-index: 1;
        }

        .table-scroll {
            max-height: 400px;
            overflow-y: scroll;
            border-top: 1px solid #ccc;
        }
    </style>
    <style>
        #loader-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(8px);
        }

        .three-bounce {
            margin: 0;
            width: 100%;
            height: 100%;
            text-align: center;
        }

        .three-bounce .sk-child {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            width: 20px;
            height: 20px;
            background-color: var(--primary);
            border-radius: 100%;
            display: inline-block;
            -webkit-animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
            animation: sk-three-bounce 1.4s ease-in-out 0s infinite both;
        }

        .three-bounce .sk-bounce1 {
            -webkit-animation-delay: -0.32s;
            animation-delay: -0.32s;
        }

        .three-bounce .sk-bounce2 {
            -webkit-animation-delay: -0.16s;
            animation-delay: -0.16s;
        }
    </style>
    <div id="loader-container" style="display:none;">
        <div class="three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div class="content-body">
        <div class="container-fluid">
            <div class="col-xl-12 col-lg-12">
                <div class="card alljobPortals">
                    <div class="card-header bg-primary">
                        <h4 class="card-title" style="color: #fff;">Interview Pannel Report</h4>
                    </div>
                    <div class="card-body">
                        <div class="row col-md-12">
                            <div class="col-md-3">
                                <label for="from_date">Select From Date</label>
                                <input type="date" name="from_date" id="from_date" value="{{ $from_date }}"
                                    class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label for="to_date">Select To Date</label>
                                <input type="date" name="to_date" id="to_date" value="{{ $to_date }}"
                                    class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label for="parent">Select Parent</label>
                                <select name="parent" id="parent" class="form-control"
                                    onchange="getChildrens(this.value)">
                                    <option value="">Select</option>
                                    @foreach ($allParents as $role => $users)
                                        @if (count($users))
                                            <optgroup label="{{ $role }}">
                                                @foreach ($users as $id => $user)
                                                    <option value="{{ $id }}">{{ $user }}</option>
                                                @endforeach
                                            </optgroup>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="">Select User</label>
                                <select name="team" id="team" class="form-control">

                                </select>
                            </div>
                            <div class="col-md-3" style="padding-top:15px">
                                <label for="">Select Stage</label>
                                <select name="stage" id="stage" class="form-control">
                                    <option value="">All</option>
                                    @foreach (stagesArr() as $stage)
                                        <option value="{{ $stage }}">{{ ucwords(strtolower($stage)) }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3" style="padding-top:15px">
                                <label for="">Client Name <small>(optional)</small></label>
                                <input type="text" class="form-control" id="client">
                            </div>
                            <div class="col-md-3" style="padding-top:15px">
                                <label for=""></label>
                                <button class="btn btn-info col-md-12" onclick="getReport()">Get Report</button>
                            </div>
                            <div class="col-md-3" style="padding-top:15px">
                                <label for=""></label>
                                <button class="btn btn-success col-md-12" onclick="exportExcel()">Export to
                                    Excel</button>
                            </div>
                        </div>
                        <hr>
                        <div class="table-responsive table-scroll">
                            <table id="interview_pannel_report_table" class="table table-bordered table-hover"
                                style="min-width: 845px" role="grid">
                                <thead>
                                    <tr role="row">
                                        <th><strong>S. No</strong></th>
                                        <th><strong>Client</strong></th>
                                        <th><strong>Position</strong></th>
                                        <th><strong>Candidate Name</strong></th>
                                        <th><strong>Mobile</strong></th>
                                        <th><strong>Interview Date</strong></th>
                                        <th><strong>Current Stage</strong></th>
                                        <th><strong>Position Created By</strong></th>
                                        <th><strong>Candiate Sourced By</strong></th>
                                        <th><strong>Location</strong></th>
                                        <th><strong>Action</strong></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="chatbox" id="chatbox">
        <!-- <div class="chatbox-close" style="right:500px;"></div> -->
        <div class="custom-tab-1">
            <ul class="nav nav-tabs bg-primary">
                <!-- <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#notes">Notes</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#alerts">Alerts</a>
                </li> -->
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" onclick="closeChat()" style="cursor:pointer;"> x </a>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane active show" id="chat" role="tabpanel">

                    <div class="card chat dz-chat-history-box">
                        <div class="card-header chat-list-header text-center">
                            <!-- <a href="#" class="dz-chat-history-back">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><polygon points="0 0 24 0 24 24 0 24"></polygon><rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1"></rect><path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) "></path></g></svg>
                            </a> -->
                            <div class="text-center m-auto">
                                <h6 class="mb-1">Pipeline Chat History</h6>
                                <p class="mb-0 text-success"></p>
                            </div>
                            <!-- <div class="dropdown">
                                <a href="#" data-bs-toggle="dropdown" aria-expanded="false"><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><rect x="0" y="0" width="24" height="24"></rect><circle fill="#000000" cx="5" cy="12" r="2"></circle><circle fill="#000000" cx="12" cy="12" r="2"></circle><circle fill="#000000" cx="19" cy="12" r="2"></circle></g></svg></a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li class="dropdown-item"><i class="fa fa-user-circle text-primary me-2"></i> View profile</li>
                                    <li class="dropdown-item"><i class="fa fa-users text-primary me-2"></i> Add to close friends</li>
                                    <li class="dropdown-item"><i class="fa fa-plus text-primary me-2"></i> Add to group</li>
                                    <li class="dropdown-item"><i class="fa fa-ban text-primary me-2"></i> Block</li>
                                </ul>
                            </div> -->
                        </div>
                        <div class="card-body msg_card_body dz-scroll ps" id="DZ_W_Contacts_Body3" style="height: 0px;">

                            <div class="three-bounce" id="loader_preview">
                                <div class="text-center">Wait For Response</div>
                                <div class="sk-child sk-bounce1"></div>
                                <div class="sk-child sk-bounce2"></div>
                                <div class="sk-child sk-bounce3"></div>
                            </div>
                            <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                <div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div>
                            </div>
                            <div class="ps__rail-y" style="top: 0px; right: 0px;">
                                <div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div>
                            </div>
                        </div>
                        <div class="card-footer" style="padding:2px;0px;">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text " style="height:50px;" onclick="openfile()"
                                        data-placement="top" title="Select Image" id="selected_file"><i
                                            class="fas fa-paperclip"></i></span>
                                    <input type="file" name="screenshot" id="file" hidden>
                                </div>
                                &nbsp;
                                <input type="text"class="form-control mt-1" name="information"
                                    placeholder="Type your message..." id="textInfo"
                                    onkeypress="handleKeyPress(event)"></i>
                                &nbsp;
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-primary mt-1" onclick="saveData()"><i
                                            class="fa fa-location-arrow"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function getChildrens(id) {
            $.ajax({
                url: "{{ url('getChildrenRollWiseWithParent') }}" + '/' + id,
                success: function(reponse) {
                    $('#team').html(reponse);
                }
            })
        }

        function getReport() {
            document.querySelector('#loader-container').style.display = "block";
            if ($("#from_date").val() == '' || $("#to_date").val() == '') {
                return errorMsg('Please select date range to display report');
            }
            if ($("#parent").val() == '') {
                return errorMsg('Please select Parent to display report');
            }
            $.ajax({
                type: 'POST',
                url: "{{ url('reports/interview-pannel-report') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    parent: $("#parent").val(),
                    team: $("#team").val(),
                    from_date: $("#from_date").val(),
                    to_date: $("#to_date").val(),
                    stage: $("#stage").val(),
                    client: $("#client").val()
                },
                success: function(response) {
                    document.querySelector('#loader-container').style.display = "none";
                    $('#interview_pannel_report_table tbody').empty();
                    $('#interview_pannel_report_table tfoot').empty();
                    $("#interview_pannel_report_table").append(response);
                }

            })
        }

        function exportExcel() {
            if ($("#from_date").val() == '' || $("#to_date").val() == '') {
                return errorMsg('Please select date range to export report');
            }
            if ($("#parent").val() == '') {
                return errorMsg('Please select Parent to export report');
            }

            var form = $('<form>', {
                action: "{{ route('interview.report.export') }}",
                method: "POST"
            }).append($('<input>', {
                type: "hidden",
                name: "_token",
                value: "{{ csrf_token() }}"
            })).append($('<input>', {
                type: "hidden",
                name: "parent",
                value: $("#parent").val()
            })).append($('<input>', {
                type: "hidden",
                name: "team",
                value: $("#team").val()
            })).append($('<input>', {
                type: "hidden",
                name: "from_date",
                value: $("#from_date").val()
            })).append($('<input>', {
                type: "hidden",
                name: "to_date",
                value: $("#to_date").val()
            })).append($('<input>', {
                type: "hidden",
                name: "stage",
                value: $("#stage").val()
            })).append($('<input>', {
                type: "hidden",
                name: "client",
                value: $("#client").val()
            }));

            $('body').append(form);
            form.submit();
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


        function openchat(id) {
            $('#chatbox').css('width', '94%');
            $('#chatbox').addClass('active');
            localStorage.clear();
            localStorage.setItem('id', id);
            console.log(id);
            $.ajax({
                url: "{{ url('pipeline-previous-chat') }}",
                type: "GET",
                data: {
                    id: id,
                },
                success: function(response) {
                    console.log(response);
                    $('#DZ_W_Contacts_Body3').empty();
                    $('#DZ_W_Contacts_Body3').append(response);
                },
                error: function(error) {
                    console.log(error);
                }
            })
        }

        function saveData() {
            var inputText = document.getElementById('textInfo').value;
            //const textValue = document.getElementById('textInfo').value;
            const textValue = inputText.replace(/\n/g, '<br>');
            const fileInput = document.getElementById('file');
            const file = fileInput.files[0];
            //console.log(file);

            const id = localStorage.getItem('id');
            //console.log(id);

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
                    //console.log( response);

                    const successData = (response.success && response.success.chat !== null) ? response.success
                        .chat : '';
                    const date = response.success.created_at;
                    const image = response.success.image_path;
                    let id = response.success.id;
                    if (response.success.image_path) {
                        $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">
                <div class="msg_cotainer_send text-black" style="background: #e4e3e8c2 !important;">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>` + successData + `
                    <br>
                    <div>
                        <a href="https://white-force.com/plus/pipeline_chats/${image}" target="_blank">
                       <img src="https://white-force.com/plus/pipeline_chats/${image}" width="50%" alt="not found" style="border-radius: 5px;">
                        </a>
                   </div>
                    <span class="msg_time_send">` + date + `&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
                </div>
                <div class="img_cont_msg">
                    <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt="">
                </div>
            </div>
        `);
                    } else {
                        $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">
                <div class="msg_cotainer_send text-black" style="background: #e4e3e8c2 !important;">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>` + successData + `
                    <br>
                    <span class="msg_time_send">` + date + `&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
                </div>
                <div class="img_cont_msg">
                    <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt="">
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

        function closeChat() {
            localStorage.clear();
            $('#chatbox').css('width', '0%');
            $('#chatbox').remove('active');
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
    </script>
@endsection
