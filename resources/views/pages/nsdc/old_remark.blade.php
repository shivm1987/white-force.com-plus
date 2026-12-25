<link rel="stylesheet" href="{{ url('assets/css/chatbox.css') }}" />

<div class="modal-dialog modal-xl" style="margin-top:80px;">
    <div class="modal-content" style="board-radius:15px !important; padding:15px 15px; border-radius:15px !important;">
        <div class="modal-header">
            <img src="{{ url('assets/images/dummy.jpg') }}" alt="image" height="40px;" width="auto"
                style="border-radius:10px;">&nbsp;&nbsp;&nbsp;&nbsp;
            <h6 class="modal-title">{{ ucfirst(Auth::user()->name) }} </h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="response" style="overflow-x:hidden; overflow-y: auto; height:350px;">
            @foreach ($remarks as $i => $remark)
                @php $userData = \App\Models\User::where('id', $remark->nsdc_user_id)->first(); @endphp
                <div class="row">
                    @if ($remark->nsdc_user_id != Auth()->user()->id)
                        <div class="col-sm-5">
                            <div class="msg left-msg mt-3">
                                <div class="msg-img">
                                    <img src="{{ url('assets/images/dummy.jpg') }}" class="avatar avatar-lg me-3"
                                        height="100" width="100" />
                                </div>
                                <div class="msg-bubble" style="margin-left:8px;">
                                    <div class="msg-info">
                                        <div class="msg-info-name">{{ ucfirst($userData->name) }}</div>
                                        <div class="msg-info-time">
                                            {{ $remark->created_at->format('dM, Y / h:i A') }}
                                        </div>
                                    </div>
                                    <div class="msg-text">
                                        <p style="color:#000;">{{ $remark->remark }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        @if ($remark->nsdc_user_id == Auth::user()->id)
                            <div class="msg right-msg mt-3">
                                <div class="msg-img">
                                    <img src="{{ url('assets/images/1.jpg') }}" class="avatar avatar-lg me-3"
                                        height="100" width="100" />
                                </div>
                                <div class="msg-bubble">
                                    <div class="msg-info">
                                        <div class="msg-info-name">{{ ucfirst(Auth::user()->name ?? '-') }}</div>
                                        <div class="msg-info-time">{{ $remark->created_at->format('dM, Y / h:i A') }}
                                        </div>
                                    </div>
                                    <div class="msg-text">
                                        <p>{{ $remark->remark }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>

        <form id="myForm" enctype="multipart/form-data" onsubmit="remarkSave(event, {{ $nsdcEnquiryId }});">
            @csrf
            <div class="row" style="margin-bottom: 9px;margin-left: 7px; margin-top:10px;">
                <div class="col-sm-10" style="width: 91%; position: relative;">
                    <textarea id="remark" name="remark" class="form-control" placeholder="Please enter your message "></textarea>
                </div>

                {{-- <div class="col-sm-2">
                    <select name="status" id="status" class="form-control" style="margin-top: 5px;">
                        <option value="">Select</option>
                        @foreach ($nsdc_status as $status)
                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                        @endforeach
                    </select>
                </div> --}}

                <div class="col-sm-2" style="width: 7%;  margin-right:10px;">
                    <button type="submit" class="btn btn-primary" style="margin-top: 5px;">Send</button>
                </div>
            </div>
        </form>

    </div>
</div>

<script>
    function remarkSave(event, nsdcEnquiryId) {
        event.preventDefault();

        let formData = new FormData(document.getElementById('myForm'));

        $.ajax({
            url: `{{ url('nsdc/remark-save') }}/${nsdcEnquiryId}`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log(response);

                let remark = $('#remark').val();

                let date = new Date();
                let formattedDate = new Intl.DateTimeFormat('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }).format(date);

                let html = `<div class="msg right-msg mt-3">
                <div class="msg-img">
                    <img src="{{ auth()->user()->avtar() ?? asset('user_image/nsdc.png') }}"
                        class="avatar avatar-lg me-3" height="100" width="100" />
                </div>
                <div class="msg-bubble">
                    <div class="msg-info">
                        <div class="msg-info-name">{{ auth()->user()->name }}</div>
                        <div class="msg-info-time">${formattedDate}</div>
                    </div>
                    <div class="msg-text">
                        <p>${remark}</p>
                    </div>
                </div>
            </div>`;

                $("#response").append(html);

                $('#remark').val("");
                $('#status').val("");

                scrollBottom("#response");
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }
</script>
