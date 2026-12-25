<link rel="stylesheet" href="{{ url('assets/css/chat_box.css') }}">

<div class="modal-dialog modal-xl">
    <div class="modal-content">
        <div class="modal-header" style="background-color: #696CFF;z-index:1000; ">
            <h5 class="modal-title" id="staticBackdropLabel" style="color:#fff;">{{ ucfirst($candidateName->name) }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="modal-body">
                <div id="response" style="overflow-x:hidden; overflow-y: auto;height: 400px;">
                    @foreach ($remarks as $remark)
                        <div class="row">
                            <div class="col-sm-5">
                                <div class="msg left-msg mt-3" style="margin-left:15px;">
                                    @if ($remark->created_by !== Auth::user()->id)
                                        <div class="msg-img">
                                            <img src="{{ url($remark->Getuser->image ?? 'NA') }}"
                                                class="avatar avatar-lg me-3" style="border-radius:50%; height:50px;" />
                                        </div>
                                        <div class="msg-bubble" style="margin-left:8px;">
                                            <div class="msg-info">
                                                <div class="msg-info-name">{{ ucfirst($remark->Getuser->name) }}
                                                </div>
                                                <div class="msg-info-time">
                                                    {{ $remark->created_at->format('d M,Y  h:i A') }}
                                                </div>
                                            </div>
                                            <div class="msg-text">
                                                <span>{{ $remark->remark ?? 'No Comments' }}</span><br>
                                                @if ($remark->next_follow_date)
                                                    <div style="margin-top:10px;"><b>FollowUp Date:</b>
                                                        {{ \Carbon\Carbon::parse($remark->next_follow_date)->format('M d,Y') }}
                                                    </div>
                                                @endif
                                                @if (!empty($remark->screenshort))
                                                    <?php $imgg = explode(',', $remark->screenshort); ?>
                                                    @foreach ($imgg as $img)
                                                        <?php $disk = Storage::disk('s3');
                                                        $image = $disk->temporaryUrl($img, now()->addMinutes(5)); ?>
                                                        <div class="tz-gallery">
                                                            <a class="lightbox" href="{{ $image }}"><img
                                                                    src="{{ $image }}"
                                                                    style="border-radius:10px;" width="110"
                                                                    height="90"></a>
                                                        </div>&nbsp;
                                                    @endforeach
                                                @endif

                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="msg right-msg mt-3">
                                @if ($remark->created_by == Auth::user()->id)
                                    <div class="msg-img" style="margin-right:15px;">
                                        <img src="{{ url($remark->Getuser->image ?? 'NA') }}"
                                            class="avatar avatar-lg me-3" height="60" width="60"
                                            style="border-radius:50%;" />
                                    </div>
                                    <div class="msg-bubble">
                                        <div class="msg-info">
                                            <div class="msg-info-name">{{ ucfirst($remark->GetUser->name) }}
                                            </div>
                                            <div class="msg-info-time">
                                                {{ $remark->created_at->format('d M,Y  h:i A') }}</div>
                                        </div>
                                        <div class="msg-text">
                                            <span>{{ $remark->remark ?? 'No Comments' }}</span><br>
                                            @if ($remark->next_follow_date)
                                                <div style="margin-top:10px;"><b>FollowUp Date:</b>
                                                    {{ \Carbon\Carbon::parse($remark->next_follow_date)->format('M d,Y') }}
                                                </div>
                                            @endif
                                            @if (!empty($remark->screenshort))
                                                <?php $imgg = explode(',', $remark->screenshort); ?>
                                                @foreach ($imgg as $img)
                                                    <?php $disk = Storage::disk('s3');
                                                    $image = $disk->temporaryUrl($img, now()->addMinutes(5)); ?>
                                                    <div class="tz-gallery">
                                                        <a class="lightbox" href="{{ $image }}"><img
                                                                src="{{ $image }}" style="border-radius:10px;"
                                                                width="110" height="90"></a>
                                                    </div>&nbsp;
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
                <form id="myForm" enctype="multipart/form-data" class="mt-3">
                    @csrf
                    <div class="row">
                        <div class="col-sm-8">
                            <textarea style="margin-left: 8px" id="manager_comments" name="manager_comments" class="form-control"
                                placeholder="Please Enter Comments..."></textarea>
                            <div class="image-input">
                                <input type="file" name="screenshort[]" id="imageInput" multiple accept="image/*">
                                <label for="imageInput" class="image-button"><i class="far fa-image"></i> Upload
                                    image</label>
                                <img src="" class="image-preview">
                                <span class="change-image">Upload different image</span>
                            </div>
                            <input type="hidden" value="{{ $enqId }}" name="enq_id" id="enq_id">
                        </div>

                        <div class="col-sm-2" style="padding: 0;">
                            <lable>&nbsp; Followup Date</lable>
                            <input style="width:90%;margin-left:5px;" type="date" name="next_follow_date"
                                value="{{ $enqs->next_follow_date ?? '-' }}" class="form-control">
                        </div>
                        <div class="col-sm-2" style="padding: 1px !important;">
                            <button type="submit" class="btn btn-primary" style="margin-top: 21px;"
                                id="submitButton">Send</button>

                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal"
                                style="margin-top: 21px;">Close</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>




<script>
    $('#imageInput').on('change', function() {
        $input = $(this);
        if ($input.val().length > 0) {
            fileReader = new FileReader();
            fileReader.onload = function(data) {
                $('.image-preview').attr('src', data.target.result);
            }
            fileReader.readAsDataURL($input.prop('files')[0]);
            $('.image-button').css('display', 'none');
            $('.image-preview').css('display', 'block');
            $('.change-image').css('display', 'block');
        }
    });

    $('.change-image').on('click', function() {
        $control = $(this);
        $('#imageInput').val('');
        $preview = $('.image-preview');
        $preview.attr('src', '');
        $preview.css('display', 'none');
        $control.css('display', 'none');
        $('.image-button').css('display', 'block');
    });
</script>


<script>
    $(document).ready(function() {
        $('#myForm').submit(function(e) {
            e.preventDefault();

            var managerComments = $("#manager_comments").val();
            var status = $("#status").val();
            var screenshot = $("#imageInput")[0].files[0];

            // Check if both fields are empty
            if (!managerComments && !screenshot) {
                alert("Comment field is empty. Please enter some data.");
                return;
            }

            var formData = new FormData(this);
            $.ajax({
                type: 'POST',
                url: "{{ url('comment-bymanager') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    let html = `
                        <div class="row">
                            <div class="msg right-msg mt-3">
                                <div class="msg-img">
                                    <img src="{{ url(Auth::user()->image) }}" class="avatar avatar-lg me-3" height="100" width="100" />
                                </div>
                                <div class="msg-bubble">
                                    <div class="msg-info">
                                        <div class="msg-info-name">{{ Auth::user()->name }}</div>
                                        <div class="msg-info-time">{{ date('d M, Y h:i A') }}</div>
                                    </div>
                                    <div class="msg-text">
                                        <p>${managerComments}</p>
                    `;

                    // Loop through images and append
                    if (response?.image) {
                        response.image.forEach(img => {
                            html += `
                                <div class="tz-gallery">
                                    <a class="lightbox" href="${img}">
                                        <img src="${img}" style="border-radius:10px;" width="110" height="90">
                                    </a>
                                </div>`;
                        });
                    }

                    html += `</div></div></div></div>`;

                    // Append new comment HTML and scroll to bottom
                    $("#response").append(html);
                    $(".change-image").click();
                    scrollBottom();

                    // Clear input fields
                    $("#myForm textarea").val("");
                    $("#imageInput").val("");
                },
                error: function(response) {
                    console.log(response);
                }
            });
        });
    });


    function scrollBottom() {
        var chatContainer = $("#response");
        chatContainer.scrollTop(chatContainer.prop("scrollHeight"));
    }
</script>
