@extends('master.master') @section('title', 'Company Report')
@section('content')
<!-- Example file paths for DataTables CSS and JavaScript -->
<link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css"
/>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>

<style>
    .client_logoDiv {
        width: 85px;
        height: 85px;
        background: #f1f1f1;
        border-radius: 10px;
        margin: 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        border: 1px dashed #00000049;
        padding: 8px;
    }

    .client_logoDiv img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 10px;
    }

    th {
        text-align: center;
        padding: 10px;
        font-weight: 700 !important;
        font-size: 16px !important;
    }

    td {
        text-align: center;
        font-weight: 600 !important;
        font-size: 15px !important;
    }

    thead {
        position: sticky;
        top: 0;
        background-color: #f2f2f2;
    }

    tfoot {
        position: sticky;
        bottom: 0;
        background-color: #f2f2f2;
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
<!-- Example file paths for DataTables CSS and JavaScript -->
<link
    rel="stylesheet"
    href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css"
/>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>

<div id="loader-container" style="display: none">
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
                    <h4 class="card-title" style="color: #fff">
                        Company Report
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row col-md-12">
                        <div class="col-md-3">
                            <label for="">Select Parent</label>
                            <select
                                name="parent_id"
                                id="parent_id"
                                class="form-control"
                                onchange="getChild(this.value)"
                            >
                                <option value="">Select</option>
                                @foreach($allParents as $role => $users)
                                @if(count($users))
                                <optgroup label="{{ $role }}">
                                    @foreach($users as $id => $user)
                                    <option value="{{ $id }}">
                                        {{ $user }}
                                    </option>
                                    @endforeach
                                </optgroup>
                                @endif @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="">Select Child</label>
                            <select
                                name="child_id"
                                id="child_id"
                                class="form-control"
                            >
                                <option value="">Select</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for="">Status</label>
                            <select
                                name="status"
                                id="status"
                                class="form-control"
                            >
                                <option value="all">All Clients</option>
                                <option value="hot">Hot Clients</option>
                                <option value="cold">Cold Clients</option>
                                <option value="dead">Dead Clients</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label for=""></label>
                            <button
                                class="btn btn-info col-md-12"
                                onclick="getReport()"
                            >
                                Search
                            </button>
                        </div>
                        {{--  <div class="col-md-2">
                            <label for=""></label>
                            <button class="btn btn-success col-md-12" onclick="exportReport()">Download
                                Excel</button>
                        </div>  --}}
                    </div>
                    <hr />
                    <div
                        class="table-responsive card table-scroll"
                        id="company_report_table"
                    >
                        @include('master.404')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="chatbox" id="chatbox">
    <!-- <div class="chatbox-close" style="right:500px;"></div> -->
     <input type="text" hidden id="recent_id">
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
        <div class="tab-content" >
            <div class="tab-pane active show" id="chat" role="tabpanel" >

                <div class="card chat dz-chat-history-box">
                    <div class="card-header chat-list-header text-center">

                        <div class="text-center m-auto">
                            <h6 class="mb-1">Client-Company Chat History</h6>
                            <p class="mb-0 text-success"></p>
                        </div>

                    </div>
                    <div class="card-body msg_card_body dz-scroll ps" id="DZ_W_Contacts_Body3" style="height: 0px;" >

                        <div class="three-bounce" id="loader_preview">
                            <div class="text-center">Wait For Response</div>
                            <div class="sk-child sk-bounce1"></div>
                            <div class="sk-child sk-bounce2"></div>
                            <div class="sk-child sk-bounce3"></div>
                        </div>
                    <div class="ps__rail-x" style="left: 0px; bottom: 0px;"><div class="ps__thumb-x" tabindex="0" style="left: 0px; width: 0px;"></div></div><div class="ps__rail-y" style="top: 0px; right: 0px;"><div class="ps__thumb-y" tabindex="0" style="top: 0px; height: 0px;"></div></div></div>
                    <div class="card-footer" style="padding:2px 0px;">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text " style="height:50px;" onclick="openfile()"  data-placement="top" title="Select Image" id="selected_file"><i class="fas fa-paperclip"></i></span>
                                <input type="file" name="screenshot" id="file" hidden>
                            </div>
                            &nbsp;
                            <input type="text"class="form-control mt-1" name="information" placeholder="Type your message..." id="textInfo" onkeypress="handleKeyPress(event)" ></i>
                            &nbsp;
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary mt-1" onclick="saveData()"><i class="fa fa-location-arrow" ></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>

    function getChild(id) {
        $.ajax({
            type: "POST",
            url: "{{ url('reports/get-user-child') }}",
            data: {
                _token: "{{ csrf_token() }}",
                parent_id: id,
            },
            success: function (response) {
                $("#child_id").html(response);
            },
        });
    }
    var res;
    function getReport() {
        document.querySelector("#loader-container").style.display = "block";
        $.ajax({
            type: "POST",
            url: "{{ url('reports/company-report') }}",
            data: {
                _token: "{{ csrf_token() }}",
                parent_id: $("#parent_id").val(),
                child_id: $("#child_id").val(),
                status: $("#status").val(),
            },
            success: function (response) {
                console.log(response);
                document.querySelector("#loader-container").style.display =
                    "none";
                $("#company_report_table").empty();
                $("#company_report_table").html(response);
            },
        });
    }

    function exportReport() {
        $.ajax({
        type: "POST",
        url: "{{ url('reports/company-report-export') }}",
        xhrFields: {
        responseType: 'blob'
        },
        data: {
        _token: "{{ csrf_token() }}",
        parent_id: $("#parent_id").val(),
        child_id: $("#child_id").val(),
        status: $("#status").val()
        },
        success: function (data) {
        var blob = new Blob([data], { type: "application/vnd.ms-excel" });
        var link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = "company_report.xlsx";
        link.click();
        }
        });
    }
    let cPrev = -1; // global var saves the previous c, used to
    // determine if the same column is clicked again

    // function sortBy(c) {
    //     rows = document.getElementById("sortable").rows.length; // num of rows
    //     columns = document.getElementById("sortable").rows[0].cells.length; // num of columns
    //     arrTable = [...Array(rows)].map(e => Array(columns)); // create an empty 2d array

    //     for (ro=0; ro<rows; ro++) { // cycle through rows
    //         for (co=0; co<columns; co++) { // cycle through columns
    //             // assign the value in each row-column to a 2d array by row-column
    //             arrTable[ro][co] = document.getElementById("sortable").rows[ro].cells[co].innerHTML;
    //         }
    //     }

    //     th = arrTable.shift(); // remove the header row from the array, and save it

    //     if (c !== cPrev) { // different column is clicked, so sort by the new column
    //         arrTable.sort(
    //             function (a, b) {
    //                 if (a[c] === b[c]) {
    //                     return 0;
    //                 } else {
    //                     return (a[c] < b[c]) ? -1 : 1;
    //                 }
    //             }
    //         );
    //     } else { // if the same column is clicked then reverse the array
    //         arrTable.reverse();
    //     }

    //     cPrev = c; // save in previous c

    //     arrTable.unshift(th); // put the header back in to the array

    //     // cycle through rows-columns placing values from the array back into the html table
    //     for (ro=0; ro<rows; ro++) {
    //         for (co=0; co<columns; co++) {
    //             document.getElementById("sortable").rows[ro].cells[co].innerHTML = arrTable[ro][co];
    //         }
    //     }
    // }

    // variable to store the previously sorted column index

    function sortBy(c) {
        const table = document.getElementById("sortable");
        const rows = table.rows.length; // num of rows
        const columns = table.rows[0].cells.length; // num of columns
        const arrTable = [...Array(rows)].map((e) => Array(columns)); // create an empty 2d array

        for (let ro = 0; ro < rows; ro++) {
            // cycle through rows
            for (let co = 0; co < columns; co++) {
                // cycle through columns
                // assign the value in each row-column to a 2d array by row-column
                arrTable[ro][co] = table.rows[ro].cells[co].innerHTML.trim();
            }
        }

        const th = arrTable.shift(); // remove the header row from the array, and save it

        if (c !== cPrev) {
            // different column is clicked, so sort by the new column
            arrTable.sort((a, b) => {
                // Use localeCompare for string comparison to handle special characters and different languages
                return a[c].localeCompare(b[c], undefined, {
                    sensitivity: "base",
                });
            });
        } else {
            // if the same column is clicked then reverse the array
            arrTable.reverse();
        }

        cPrev = c; // save in previous c

        arrTable.unshift(th); // put the header back into the array

        // cycle through rows-columns placing values from the array back into the HTML table
        for (let ro = 0; ro < rows; ro++) {
            for (let co = 0; co < columns; co++) {
                table.rows[ro].cells[co].innerHTML = arrTable[ro][co];
            }
        }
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
                    getReport();
                }
            },
            error: (error) => {
                // console.log(error);
            },
        });
        // console.log(url);
    }

    function openchat(id){
        $('#chatbox').css('width', '94%');
        $('#chatbox').addClass('active');
        $('#recent_id').val(id)
        console.log(id);
        $.ajax({
            url:"{{ url('reports/client-previous-chat') }}",
            type:"GET",
            data:{
                id:id,
            },
            success:function(response){
                console.log(response);
                $('#DZ_W_Contacts_Body3').empty();
                $('#DZ_W_Contacts_Body3').append(response);
            },
            error:function(error){
                console.log(error);
            }
        })
    }

    function closeChat(){
        $('#chatbox').css('width', '0%');
        $('#chatbox').remove('active');
    }

    $('#selected_file').tooltip('show');
    function saveData() {
        var inputText = document.getElementById('textInfo').value;
        //const textValue = document.getElementById('textInfo').value;
        const textValue =  inputText.replace(/\n/g, '<br>');
        const fileInput = document.getElementById('file');
        const file = fileInput.files[0];
        //console.log(file);

        const id =  $('#recent_id').val();
        //console.log(id);

        const formData = new FormData();
        formData.append('_token', "{{ csrf_token() }}");
        formData.append('text', textValue);
        formData.append('file', file);
        formData.append('company_id', id);

        $.ajax({
            url: "{{ url('reports/store-company-chat') }}",
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                //console.log( response);

        const successData = (response.success && response.success.chat !== null) ? response.success.chat : '';
        const date = response.success.created_at;
        const image = response.success.image_path;
        let id = response.success.id;
        if(response.success.image_path){
            $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">
                <div class="msg_cotainer_send text-black" style="background: #e4e3e8c2 !important;width:40%">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>`+successData+`
                    <br>
                    <div>
                        <a href="https://white-force.com/plus/pipeline_chats/${image}" target="_blank">
                       <img src="https://white-force.com/plus/pipeline_chats/${image}" width="100%" alt="not found" style="border-radius: 5px;">
                        </a>
                   </div>
                    <span class="msg_time_send">`+date+`&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
                </div>
                <div class="img_cont_msg">
                    <img src="{{ Auth::user()->thumb() }}" class="rounded-circle user_img_msg" alt="">
                </div>
            </div>
        `);
        }else{
            $('#DZ_W_Contacts_Body3').append(`
            <div class="d-flex justify-content-end mb-4 chat-start">

                <div class="msg_cotainer_send text-black" style="background: #e4e3e8c2 !important;">
                    <div style=" position: absolute; right: 3px;top: -8px; cursor: pointer;"  data-bs-toggle="dropdown">...</div>
                    <div class="dropdown-menu" style="">
                                            <a class="dropdown-item" onclick ="deleteChat(${id},this)">Delete</a>
                                        </div>`+successData+`
                    <br>
                    <span class="msg_time_send">`+date+`&nbsp;| <span class="text-primary">&nbsp; {{ Auth::user()->name }}</span></span>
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
                formData.delete('company_id');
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

    function openfile(){
        var a = document.querySelector('#file');
        a.click();
    }
    document.querySelector('#file').addEventListener('change',(event)=>{
        const inputFile = event.target;

        if (inputFile.files.length > 0) {
            var a = document.querySelector('#file').value;
            a=a.split('\\').pop().split('/').pop();
            document.querySelector('#selected_file').classList.add('bg-primary');
            $("#selected_file").attr('title', a)
            $("#selected_file").attr('data-original-title', a)
        } else {

            $("#selected_file").attr('title', 'Select Image')
            $("#selected_file").attr('data-original-title', 'Select Image')

            document.querySelector('#selected_file').classList.remove('bg-primary');
        }
    });
</script>

@endsection
