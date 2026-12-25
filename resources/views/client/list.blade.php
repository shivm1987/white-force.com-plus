@extends('master.master')
@section('title', 'Client List')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.css" />

    <style>
        .chatbox {
            width: 1260px;
            height: 100vh;
            position: fixed;
            right: -12600px;
            top: 0;
            z-index: 999;
            background: #fff;
            box-shadow: 0px 0px 30px 0px rgba(82, 63, 105, 0.15);
            -webkit-transition: all 0.8s;
            -ms-transition: all 0.8s;
            transition: all 0.8s;
        }

        .client_logoDiv {
            width: 65px;
            height: 65px;
            background: #f1f1f1;
            border-radius: 10px;
            margin: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px dashed #00000049;
            padding: 4px;
        }

        .client_logoDiv img {
            max-width: 100%;
            max-height: 100%;
            border-radius: 10px;
        }

        .pagination {
            margin-bottom: 0.25rem;
            display: flex;
            flex-wrap: nowrap;
            justify-content: center;
        }

        .pagination-gutter {
            background-color: white;
            width: auto;
            padding: 4px;
            border-radius: 5px;
            margin: auto;
        }
    </style>
    <div class="content-body">
        <div class="container-fluid">
            <div class="flex-wrap mb-3 form-head mb-sm-5 d-flex align-items-center">
                <div class="col-xl-12 col-lg-12">
                    <div class="row">
                        <div class="card col-10 offset-1">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div class="col-2">
                                    <h4>Client List View</h4>
                                    <!-- <span>Onrole Clients</span> -->
                                </div>
                                <div class="col-2">
                                    <div class="input-group ">
                                        <select class="default-select form-control wide" name="created_by" id="created_by"
                                            onchange="createdByClient();">
                                            <option selected value="0">All</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}"
                                                    {{ $selectedUser == $user->id ? 'selected' : '' }}>{{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-1">
                                    <span class="btn bgl-warning text-danger status-btn me-3"
                                        style="width:100px"><b>{{ $totalCount ?? '' }}</b></span>
                                </div>
                                <div class="input-group search-area right d-lg-inline-flex d-none col-2">
                                    <input type="search" class="form-control" placeholder="Search Clients here..."
                                        id="search" client="{{ $serch }}">
                                    <span class="input-group-text"><i class="flaticon-381-search-2" id="serchIcon"
                                            style="cursor: pointer;"></i></span>
                                </div>
                                <div class="col-2">
                                    <!-- <span class="btn bgl-warning text-danger status-btn me-3" style="width:100px"><b>{{ $clients->count() }}</b></span> -->
                                    <a href="{{ url('client?imp=true') }}">
                                        <button class="btn btn-primary"> Important Clients</button>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (count($clients))
                        @foreach ($clients as $client)
                            <div class="col-xl-10 col-xxl-10 col-sm-10 offset-1">
                                <div class="card me-auto" id="list">
                                    @if ($client->is_imp == 1)
                                        <span
                                            style="background: linear-gradient(90deg, rgba(13,4,168,1) 0%, rgba(0,212,255,1) 100%); padding: 3px 7px;   color: white;  font-size: 10px; width: 25px; position: absolute;text-align: center; /* rotate: 45deg; */ translate: 35px -35px; top:39px; right:60px; left:93.5%; border-radius: 5px;">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    @endif
                                    <div class="my-2 project-info">
                                        <div class="col-4">
                                            <div class="d-flex align-items-center">
                                                <div class="mx-2 mt-1 client_logoDiv" id="client_logoDiv">
                                                    <img class="" id="client_logo_img"
                                                        src="{{ Storage::disk('s3')->temporaryUrl('company/images/' . $client->image, now()->addMinutes(5)) }}"
                                                        alt="no image" />
                                                </div>
                                                <div>
                                                    <h5 class="mb-1 text-black name">{{ ucwords($client?->name) }}</h5>
                                                    <div class="text-dark"><i class="far fa-calendar me-2"
                                                            aria-hidden="true"></i>Updated At :
                                                        {{ $client?->updated_at->format('M d, Y') }}</div>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <div class="d-flex justify-content-around">
                                                <a href="{{ url('hr?client=' . $client->id) }}"><span
                                                        class="btn bgl-success text-dark status-btn me-3 "><b>HR :
                                                            {{ count($client?->hrs) }}</b></span></a>

                                                <a href="{{ url('position?id=' . $client->id) }}">
                                                    <span class="btn bgl-secondary text-secondary status-btn me-3"><b>Total
                                                            Positions :
                                                            {{ count($client?->position->where('is_active', 1)) }}</b></span>
                                                </a>
                                            </div>
                                        </div>
                                        @php
                                            $allAllotedUsers = getClientAllotedToNames($client->id, $childUsers);
                                        @endphp
                                        <div class="col-3">
                                            @if (!empty($client->owner))
                                                <h5 class="mb-2 title font-w600"><a href="" class="text-black">Added
                                                        By : {{ $client->owner?->name }}</a></h5>
                                            @else
                                                <h6 class="mb-2 title font-w600"><a href=""
                                                        class="text-black">Alloted By : {{ $client->alloted_by }}</a></h5>
                                                    <h6 class="mb-2 title font-w600"><a href=""
                                                            class="text-black">Alloted To :
                                                            {{ implode(',', $allAllotedUsers) }}</a></h5>
                                            @endif

                                        </div>
                                        <div class="text-center col-1">
                                            <div class="d-flex project-status align-items-center">
                                                <div class="dropdown">
                                                    <a href="javascript:void(0);" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        <svg width="24" height="24" viewBox="0 0 24 24"
                                                            fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path
                                                                d="M12 13C12.5523 13 13 12.5523 13 12C13 11.4477 12.5523 11 12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13Z"
                                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                            <path
                                                                d="M12 6C12.5523 6 13 5.55228 13 5C13 4.44772 12.5523 4 12 4C11.4477 4 11 4.44772 11 5C11 5.55228 11.4477 6 12 6Z"
                                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                            <path
                                                                d="M12 20C12.5523 20 13 19.5523 13 19C13 18.4477 12.5523 18 12 18C11.4477 18 11 18.4477 11 19C11 19.5523 11.4477 20 12 20Z"
                                                                stroke="#575757" stroke-width="2" stroke-linecap="round"
                                                                stroke-linejoin="round"></path>
                                                        </svg>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item" onclick="hrList({{ $client?->id }})">Hr
                                                            list</a>
                                                        @if ($client->bd_id)
                                                            <a class="nav-link bell bell-link" href="javascript:void(0);" style="    color: #858585;font-size: 16px;font-weight: 400;margin-left: 11px;"
                                                            onclick="openChatBox({{ $client->id }})">Remark Model</a>
                                                        @endif
                                                        <hr>
                                                        @if ($client->is_imp == 0)
                                                            <a class="dropdown-item"
                                                                onclick="impList({{ $client?->id }},1)"
                                                                style="cursor:pointer">Mark as Important</a>
                                                        @else
                                                            <a class="dropdown-item"
                                                                onclick="impList({{ $client?->id }},0)"
                                                                style="cursor:pointer">Remove from Important</a>
                                                        @endif
                                                        <a class="dropdown-item"
                                                            href="{{ route('client.edit', $client->id) }}"
                                                            id="edit">Edit</a>


                                                        @if ($currentUser == 'admin')
                                                            <form action="{{ route('client.destroy', $client?->id) }}"
                                                                method="post">
                                                                @csrf
                                                                @method('DELETE')
                                                                <input type="submit" value="Delete"
                                                                    class="dropdown-item">
                                                            </form>
                                                            <!-- <a class="dropdown-item" data-toggle="modal" data-target="#selectUser">
                                                            Allot</a> -->
                                                            <a class="dropdown-item" data-toggle="modal"
                                                                onclick="selectuserModal({{ $client->id }})">
                                                                Allot</a>
                                                        @else
                                                            <a class="dropdown-item" href="javascript:void(0);"
                                                                id="">Only admin can delete Clients</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="chatbox" id="viewRemarkModel{{ $client->id }}">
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
                                            <a class="nav-link active" data-bs-toggle="tab"
                                                onclick="closeChat({{ $client->id }})" style="cursor:pointer;"> x </a>
                                        </li>
                                    </ul>

                                    <div class="tab-content">
                                        <div class="tab-pane active show" id="chat" role="tabpanel">
                                            <div class="card chat dz-chat-history-box">
                                                <div class="text-center card-header chat-list-header">
                                                    <!-- <a href="#" class="dz-chat-history-back">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="18px" height="18px" viewBox="0 0 24 24" version="1.1"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><polygon points="0 0 24 0 24 24 0 24"></polygon><rect fill="#000000" opacity="0.3" transform="translate(15.000000, 12.000000) scale(-1, 1) rotate(-90.000000) translate(-15.000000, -12.000000) " x="14" y="7" width="2" height="10" rx="1"></rect><path d="M3.7071045,15.7071045 C3.3165802,16.0976288 2.68341522,16.0976288 2.29289093,15.7071045 C1.90236664,15.3165802 1.90236664,14.6834152 2.29289093,14.2928909 L8.29289093,8.29289093 C8.67146987,7.914312 9.28105631,7.90106637 9.67572234,8.26284357 L15.6757223,13.7628436 C16.0828413,14.136036 16.1103443,14.7686034 15.7371519,15.1757223 C15.3639594,15.5828413 14.7313921,15.6103443 14.3242731,15.2371519 L9.03007346,10.3841355 L3.7071045,15.7071045 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.000001, 11.999997) scale(-1, -1) rotate(90.000000) translate(-9.000001, -11.999997) "></path></g></svg>
                                                                            </a> -->
                                                    <div class="m-auto text-center">
                                                        <h6 class="mb-1">Company Allotment Chat History</h6>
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
                                                <div class="card-body msg_card_body dz-scroll ps"
                                                    id="DZ_W_Contacts_Body3-{{ $client->bd_id }}">
                                                    <div id="remarks-container-{{ $client->bd_id }}"
                                                        class="remarks-container"
                                                        style="height:380px; overflow-x: hidden;">
                                                        @if (isset($remarks[$client->bd_id]) && !empty($remarks[$client->bd_id]))
                                                        @foreach ($remarks[$client->bd_id] as $remark)
                                                        @if ($remark['sender_id'])
                                                            <div class="mb-4 d-flex justify-content-start">
                                                                <div class="img_cont_msg">
                                                                    <img style="width: 40px; height: 40px; translate: -4px 0;"
                                                                        src="https://white-force.com/BD/{{ $remark['recruiter_image'] }}"
                                                                        class="rounded-circle user_img_msg"
                                                                        alt="">
                                                                </div>
                                                                <div class="msg_cotainer">
                                                                    <div style="    display: flex;justify-content: space-between;">
                                                                        <b style="font-size: 0.8rem;">{{ $remark['recruiter_name'] }}</b>
                                                                        <b style="font-size: 0.5rem;line-height: 2;" class="badge bg-warning">BD</b>
                                                                    </div>
                                                                    <br>
                                                                    {{ $remark['remark'] }} <br>
                                                                    <span class="msg_time_send"
                                                                        style="font-size: 0.8rem;opacity: unset;font-weight: 500;">Posted
                                                                        Date -
                                                                        {{ \Carbon\Carbon::parse($remark['created_at'])->format('d M, Y') }}</span>
                                                                </div>
                                                            </div>
                                                        @elseif($remark['receiver_id'])
                                                            <div class="mb-4 d-flex justify-content-end">
                                                                <div class="msg_cotainer_send">
                                                                    <b>{{ $remark['recruiter_name'] }}</b><br>
                                                                    {{ $remark['remark'] }} <br>
                                                                    <span class="msg_time_send"
                                                                        style="font-size: 0.8rem;opacity: unset;font-weight: 500;">Posted
                                                                        Date -
                                                                        {{ \Carbon\Carbon::parse($remark['created_at'])->format('d M, Y') }}</span>
                                                                </div>
                                                                <div class="img_cont_msg">
                                                                    <img style="width: 40px; height: 40px; translate: -4px 0;"
                                                                        src="{{ asset($remark['recruiter_image']) }}"
                                                                        class="rounded-circle user_img_msg"
                                                                        alt="">
                                                                </div>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                        @endif
                                                    </div>
                                                    {{--  <div class="three-bounce" id="loader_preview">
                                                                                <div class="text-center">Wait For Response</div>
                                                                                <div class="sk-child sk-bounce1"></div>
                                                                                <div class="sk-child sk-bounce2"></div>
                                                                                <div class="sk-child sk-bounce3"></div>
                                                                            </div>  --}}
                                                    <div class="ps__rail-x" style="left: 0px; bottom: 0px;">
                                                        <div class="ps__thumb-x" tabindex="0"
                                                            style="left: 0px; width: 0px;"></div>
                                                    </div>
                                                    <div class="ps__rail-y" style="top: 0px; right: 0px;">
                                                        <div class="ps__thumb-y" tabindex="0"
                                                            style="top: 0px; height: 0px;"></div>
                                                    </div>
                                                </div>
                                                <div class="card-footer" style="padding:2px 0px;">
                                                    <div class="mt-3 input-group">
                                                        {{--  <div class="input-group-prepend">
                                                                        <span class="input-group-text " style="height:50px;" onclick="openfile()"  data-placement="top" title="Select Image" id="selected_file"><i class="fas fa-paperclip"></i></span>
                                                                        <input type="file" name="screenshot" id="file" hidden>
                                                                    </div>  --}}
                                                        &nbsp;&nbsp;&nbsp;&nbsp;
                                                        <input type="hidden" class="mt-1 form-control" name="bd_id"
                                                            id="bd_id_{{ $client->bd_id }}"
                                                            value ="{{ $client->bd_id }}">
                                                        <input type="hidden" class="mt-1 form-control"
                                                            name="receiver_id" id="receiver_id_{{ $client->bd_id }}"
                                                            value ="{{ Auth::user()->id }}">
                                                        <input type="hidden" class="mt-1 form-control"
                                                            name="recruiter_image"
                                                            id="recruiter_image_{{ $client->bd_id }}"
                                                            value ="{{ Auth::user()->profile_image }}">
                                                        <input type="hidden" class="mt-1 form-control"
                                                            name="recruiter_name"
                                                            id="recruiter_name_{{ $client->bd_id }}"
                                                            value ="{{ Auth::user()->name }}">
                                                        <input type="text" class="mt-1 form-control" name="message"
                                                            placeholder="Type your message..."
                                                            id="message_{{ $client->bd_id }}">
                                                        &nbsp;
                                                        <div class="input-group-append">
                                                            <button type="button" class="mt-1 btn btn-primary"
                                                                onclick="saveData({{ $client->bd_id }})"><i
                                                                    class="fa fa-location-arrow"></i></button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="">
                            {{ $clients->links() }}
                        </div>
                    @else
                        <div class="col-xl-10 col-xxl-10 col-sm-10 offset-1">
                            <div class="card">
                                @include('master.404')
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="selectUser" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ url('allotOldClients') }}" method="POST">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Allot Client To Other User</h5>
                    </div>
                    <div class="modal-body">

                        @csrf
                        <input type="hidden" name="client_id" id="client_id">
                        <label for="allot_user">Select User To Allot Client</label>
                        <select name="allot_user" id="allot_user" class="form-control">
                            @foreach ($manager_and_sm_list as $role => $users)
                                <optgroup label="{{ $role }}">
                                    @foreach ($users as $id => $user)
                                        <option value={{ $id }}>{{ $user }}</option>';
                                    @endforeach
                                </optgroup>;
                            @endforeach
                        </select>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Allot</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    function openChatBox(clientId) {
        document.getElementById('viewRemarkModel' + clientId).style.display = 'block';
    }

    function closeChat(clientId) {
        document.getElementById('viewRemarkModel' + clientId).style.display = 'none';
    }
    </script>

    <script>
        function selectuserModal(client_id) {
            $('#client_id').val(client_id);
            $('#selectUser').modal('toggle');
        }

        // serch in table //
        var serch = document.querySelector('#search');
        var serchIcon = document.querySelector('#serchIcon');
        serch.addEventListener('keypress', function(event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                var client = serch.value;
                var url = "{{ url('client') }}?serch=" + client;
                window.open(url, "_self");
            }
        });

        serchIcon.addEventListener('click', () => {
            var client = serch.value;
            var url = "{{ url('client') }}?serch=" + client;
            window.open(url, "_self");
        });


        // choose by manager function //

        function createdByClient() {

            var user = $('#created_by').val();
            var url = "{{ url('client') }}?user=" + user;
            window.open(url, "_self");
        }
        // client edit alert //
        var edit = document.querySelector('#edit');
        edit.addEventListener('click', () => {
            confirm('Are you sure to modify the Client ?');
        });

        // client delete alert  //
        var del = document.querySelector('#delete');
        del.addEventListener('click', () => {
            confirm('Are you sure to delete the Client ?');
        });

        // to see client according hr list //
        function hrList(e) {
            var url = "{{ url('hr') }}?client=" + e;
            window.open(url, "_self");
        }

        function impList(e, status) {
            var url = "{{ url('mark-as-important') }}" + "/" + e + "/" + status;
            //    window.open(url,"_self");
            $.ajax({
                url: url,
                type: "GET",
                success: (response) => {
                    // console.log(response);
                    if (response == 1) {
                        window.location.reload();
                    }
                },
                error: (error) => {
                    // console.log(error);
                }
            })
            // console.log(url);
        }

        function handleKeyPress(event) {
            $('#start_conversation').remove();
            if (event.key === 'Enter') {
                saveData();
            }
        }

        function closeChat(e) {
            var a = "viewRemarkModel" + e;
            var elements = document.getElementById(a);
            elements.classList.remove('active');
            document.body.style.overflow = "auto"
        }
    </script>
 <script>
    // Function to open the chatbox for the clicked client and close any other open chatboxes
    function openChatBox(clientId) {
        // Close any currently open chatboxes
        let chatboxes = document.querySelectorAll('.chatbox');
        chatboxes.forEach(function(chatbox) {
            chatbox.style.display = 'none';
        });

        // Open the specific chatbox for the clicked client
        document.getElementById('viewRemarkModel' + clientId).style.display = 'block';
    }

    // Function to close the specific chatbox
    function closeChat(clientId) {
        document.getElementById('viewRemarkModel' + clientId).style.display = 'none';
    }
</script>
    <script>
        function saveData(bd_id) {
            const bdId = document.getElementById('bd_id_' + bd_id).value;
            const receiverId = document.getElementById('receiver_id_' + bd_id).value;
            const recruiterImage = document.getElementById('recruiter_image_' + bd_id).value;
            const recruiterName = document.getElementById('recruiter_name_' + bd_id).value;
            const message = document.getElementById('message_' + bd_id).value;

            const data = {
                bd_id: bdId,
                receiver_id: receiverId,
                recruiter_image: recruiterImage,
                recruiter_name: recruiterName,
                message: message
            };

            fetch('https://white-force.com/BD/api/save-recruiter-remark', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {

                        document.getElementById('message_' + bd_id).value = '';
                        const currentDateTime = new Date();
                        const formattedDate = currentDateTime.toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit',
                            hour12: true
                        });

                        const newRemarkHtml = `
                    <div class="mb-4 d-flex justify-content-end">
                        <div class="msg_cotainer_send">
                            <b>${recruiterName}</b><br>
                            ${message}<br>
                            <span class="msg_time_send" style="font-size: 0.9rem; opacity: unset;">Posted Date - ${formattedDate}</span>
                        </div>
                        <div class="img_cont_msg">
                            <img style="width: 40px; height: 40px; translate: -4px 0;" src="https://white-force.com/plus/${recruiterImage}" class="rounded-circle user_img_msg" alt="${recruiterName}">
                        </div>
                    </div>
                `;

                        const remarksContainer = document.getElementById('remarks-container-' + bd_id);
                        remarksContainer.insertAdjacentHTML('beforeend', newRemarkHtml);
                    } else {
                        alert(data.error);
                    }
                })
                .catch((error) => {
                    console.error('Error:', error);
                    alert('An error occurred while saving the remark.');
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dz-scroll.ps').forEach(function(element) {
                new SimpleBar(element);
            });
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
@endsection
