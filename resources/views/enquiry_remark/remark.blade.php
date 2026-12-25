<link rel="stylesheet" href="{{ asset('assets/css/enquiry_remark.css') }}">
<div class="modal-dialog modal-xl" style="max-height:calc(100vh - 56px);">
    <div class="modal-content" style="max-height:calc(100vh - 56px);">
        <div class="modal-header">
            <h6 class="modal-title">{{ ucfirst($enquiry->name) }}</h6>
            <button type="button" class="btn-close" data-bs-dismiss="modal">
            </button>

        </div>
        <div class="modal-body" id="response" style="overflow-x:hidden; overflow-y: auto;height: 700px;">
            @foreach ($remarks as $i => $remark)
                <div class="row">
                    <div class="col-sm-5">
                        <div class="msg left-msg mt-3">
                            @if ($remark->created_by !== Auth::user()->id)
                                <div class="msg-img">
                                    <img src="{{ url($remark->getUser->profile_image ?? '-') }}"
                                        class="avatar avatar-lg me-3" height="100" width="100" />
                                </div>
                                <div class="msg-bubble" style="margin-left:8px;">
                                    <div class="msg-info">
                                        <div class="msg-info-name">{{ ucfirst($remark->getUser->name ?? '-') }}</div>
                                        <div class="msg-info-time">{{ $remark->created_at->format('dM, Y / h:i A') }}
                                        </div>
                                    </div>
                                    <div class="msg-text">
                                        <pre style="color:#000;">{{ $remark->remark ?? 'No Comments' }}</pre><br>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="msg right-msg mt-3">
                        @if ($remark->created_by == Auth::user()->id)
                            <div class="msg-img">
                                <img src="{{ url($remark->getUser->profile_image ?? '-') }}"
                                    class="avatar avatar-lg me-3" height="100" width="100" />
                            </div>
                            <div class="msg-bubble">
                                <div class="msg-info">
                                    <div class="msg-info-name">{{ ucfirst($remark->GetUser->name ?? '-') }}</div>
                                    <div class="msg-info-time">{{ $remark->created_at->format('dM, Y / h:i A') }}</div>
                                </div>
                                <div class="msg-text">
                                    <pre>{{ $remark->remark ?? 'No Comments' }}</pre><br>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <form id="myForm" enctype="multipart/form-data" style="padding:25px;">
            @csrf
            <div class="row">
                <div class="col-sm-8">
                    <textarea id="remark" name="remark" id="remark" class="form-control"></textarea>
                </div>
                <div class="col-sm-2">
                    <select class="form-control" name="status" id="status">
                        <option value="">select</option>
                        @foreach ($statuss as $status)
                            <option value="{{ $status->id }}">{{ ucfirst($status->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <input name="enquiry_id" value="{{ $enquiry_id }}" type="hidden">
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary" id="submitButton">Send</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- jQuery -->

<script>
    $(document).ready(function() {
        $('#myForm').submit(function(e) {
            e.preventDefault();

            let remark = $("#remark").val();
            let status = $("#status").val();

            if (remark === "") {
                alert("Comment field is empty. Please enter some data.");
                return;
            }

            var formData = new FormData(this);

            $.ajax({
                type: 'POST',
                url: "{{ url('store-remark') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {

                    let html = `
                            <div class="msg right-msg mt-3">

                                <div class="msg-img">
                                    <img src="${response.image}" class="avatar avatar-lg me-3" height="100" width="100" />
                                </div>

                                <div class="msg-bubble">
                                    <div class="msg-info">
                                        <div class="msg-info-name">${response.user}</div>
                                        <div class="msg-info-time">${response.time}</div>
                                    </div>
                                    <div class="msg-text">
                                        <pre>${response.remark}</pre>
                                    </div>
                                </div>

                            </div>`;

                    $("#response").append(html);
                    scrollBottom();
                },
                error: function(response) {
                    console.log(response);
                }
            });

            $("#remark").val("");
        });
    });
</script>

<script>
    function scrollBottom() {
        setTimeout(() => {
            $("#response")[0].scrollTo({
                top: $("#response")[0].scrollHeight
            })
        }, 100);
    }

    $('#openStatusModal').on('hidden.bs.modal', function() {
        location.reload();
    });
</script>
