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
                                        <p>{{ $remark->remark }}</p><br>
                                        @if (!empty($remark->images))
                                            @php
                                                $imgg = is_array($remark->images)
                                                    ? $remark->images
                                                    : json_decode($remark->images, true);
                                            @endphp

                                            @if (!empty($imgg))
                                                <div class="d-flex flex-wrap gap-1 mt-1">
                                                    @foreach ($imgg as $img)
                                                        @php
                                                            $image = Storage::disk('s3')->temporaryUrl(
                                                                $img,
                                                                now()->addMinutes(5),
                                                            );
                                                        @endphp
                                                        <div class="tz-gallery">
                                                            <a class="lightbox" href="{{ $image }}">
                                                                <img src="{{ $image }}"
                                                                    style="border-radius:10px;" width="110"
                                                                    height="90">
                                                            </a>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                        @endif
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

            {{-- Image preview strip --}}
            <div id="imagePreviewStrip" style="display:none; margin: 6px 10px 0; gap:8px; flex-wrap:wrap;"
                class="d-flex">
            </div>

            <div class="row" style="margin-bottom: 9px; margin-left: 7px; margin-top:10px;">
                <div class="col-sm-10" style="width: 91%; position: relative;">
                    <textarea id="remark" name="remark" class="form-control" placeholder="Please enter your message"></textarea>
                    <input type="file" id="imageInput" name="images[]" multiple accept="image/*"
                        style="display:none;">
                </div>

                <div class="col-sm-2"
                    style="width: 7%; margin-right:10px; display:flex; flex-direction:column; gap:6px;">
                    {{-- Image attach button --}}
                    <button type="button" class="btn btn-secondary btn-sm"
                        onclick="document.getElementById('imageInput').click();" title="Attach image"
                        style="margin-top:5px;">
                        <i class="bi bi-image"></i> 📷
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">Send</button>
                </div>
            </div>
        </form>


    </div>
</div>

<script>
    let selectedFiles = [];
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('imagePreviewStrip');

    // File picker change
    imageInput.addEventListener('change', function() {
        Array.from(this.files).forEach(file => {
            selectedFiles.push(file);
            previewImage(file);
        });
        this.value = '';
    });

    // Ctrl+V paste
    document.addEventListener('paste', function(e) {
        Array.from((e.clipboardData || e.originalEvent.clipboardData).items).forEach(function(item) {
            if (item.kind === 'file' && item.type.startsWith('image/')) {
                let file = item.getAsFile();
                selectedFiles.push(file);
                previewImage(file);
            }
        });
    });

    function previewImage(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewContainer.style.display = 'flex';

            const wrap = document.createElement('div');
            wrap.style.cssText = 'position:relative; display:inline-block;';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText =
                'height:60px; width:60px; object-fit:cover; border-radius:6px; border:1px solid #ccc;';

            const del = document.createElement('span');
            del.innerHTML = '&times;';
            del.style.cssText =
                'position:absolute; top:-6px; right:-6px; background:#dc3545; color:#fff; border-radius:50%; width:16px; height:16px; font-size:11px; text-align:center; line-height:16px; cursor:pointer;';
            del.onclick = function() {
                selectedFiles = selectedFiles.filter(f => f !== file);
                updateInputFiles();
                wrap.remove();
                if (previewContainer.querySelectorAll('div').length === 0) {
                    previewContainer.style.display = 'none';
                }
            };

            wrap.appendChild(img);
            wrap.appendChild(del);
            previewContainer.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    }

    function updateInputFiles() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => dataTransfer.items.add(file));
        imageInput.files = dataTransfer.files;
    }

    function scrollBottom() {
        const container = document.getElementById('response');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    }

    function remarkSave(event, nsdcEnquiryId) {
        event.preventDefault();

        let remark = $('#remark').val().trim();
        if (!remark && selectedFiles.length === 0) return;

        let formData = new FormData(document.getElementById('myForm'));
        formData.delete('images[]');
        selectedFiles.forEach(function(file) {
            formData.append('images[]', file);
        });

        $.ajax({
            url: `{{ url('nsdc/remark-save') }}/${nsdcEnquiryId}`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                let date = new Date();
                let formattedDate = new Intl.DateTimeFormat('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }).format(date);

                let imagesHtml = '';
                if (response.image_urls && response.image_urls.length) {
                    response.image_urls.forEach(function(url) {
                        imagesHtml += `<a href="${url}" target="_blank">
                            <img src="${url}" style="max-height:100px; border-radius:6px; margin:3px;" />
                        </a>`;
                    });
                }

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
                            ${remark ? `<p>${remark}</p>` : ''}
                            ${imagesHtml}
                        </div>
                    </div>
                </div>`;

                $("#response").append(html);
                scrollBottom();

                // Reset
                selectedFiles = [];
                updateInputFiles();
                $('#myForm')[0].reset();
                previewContainer.innerHTML = '';
                previewContainer.style.display = 'none';
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }
</script>

{{-- <script>
    // ── Attached images array ──────────────────────────────
    let attachedFiles = [];

    // File picker change
    document.getElementById('imageInput').addEventListener('change', function() {
        Array.from(this.files).forEach(addImageFile);
        this.value = ''; // reset so same file can re-select
    });

    // Ctrl+V / paste anywhere on the modal body
    document.addEventListener('paste', function(e) {
        let items = (e.clipboardData || e.originalEvent.clipboardData).items;
        Array.from(items).forEach(function(item) {
            if (item.kind === 'file' && item.type.startsWith('image/')) {
                let file = item.getAsFile();
                addImageFile(file);
            }
        });
    });

    // Add image to preview strip + attachedFiles array
    function addImageFile(file) {
        let idx = attachedFiles.length;
        attachedFiles.push(file);

        let reader = new FileReader();
        reader.onload = function(e) {
            let strip = document.getElementById('imagePreviewStrip');
            strip.style.display = 'flex';

            let wrap = document.createElement('div');
            wrap.style.cssText = 'position:relative; display:inline-block;';
            wrap.dataset.idx = idx;

            let img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText =
                'height:60px; width:60px; object-fit:cover; border-radius:6px; border:1px solid #ccc;';

            let del = document.createElement('span');
            del.innerHTML = '&times;';
            del.style.cssText =
                'position:absolute; top:-6px; right:-6px; background:#dc3545; color:#fff; border-radius:50%; width:16px; height:16px; font-size:11px; text-align:center; line-height:16px; cursor:pointer;';
            del.onclick = function() {
                attachedFiles[idx] = null; // nullify, keep indexes intact
                wrap.remove();
                if (document.querySelectorAll('#imagePreviewStrip div').length === 0)
                    document.getElementById('imagePreviewStrip').style.display = 'none';
            };

            wrap.appendChild(img);
            wrap.appendChild(del);
            strip.appendChild(wrap);
        };
        reader.readAsDataURL(file);
    }

    // ── Send remark ───────────────────────────────────────
    function remarkSave(event, nsdcEnquiryId) {
        event.preventDefault();
        let remark = $('#remark').val().trim();
        let files = attachedFiles.filter(f => f !== null);
        if (!remark && files.length === 0) return; // nothing to send
        let formData = new FormData(document.getElementById('myForm'));
        // Remove default input[name="images[]"] entries (empty) and add real files
        formData.delete('images[]');
        files.forEach(function(file) {
            formData.append('images[]', file);
        });

        $.ajax({
            url: `{{ url('nsdc/remark-save') }}/${nsdcEnquiryId}`,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                let date = new Date();
                let formattedDate = new Intl.DateTimeFormat('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                }).format(date);

                // Build image HTML if any
                let imagesHtml = '';
                if (response.image_urls && response.image_urls.length) {
                    response.image_urls.forEach(function(url) {
                        imagesHtml += `<a href="${url}" target="_blank">
                            <img src="${url}" style="max-height:100px; border-radius:6px; margin:3px;" />
                        </a>`;
                    });
                }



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
                        ${remark ? `<p>${remark}</p>` : ''}
                            ${imagesHtml}
                    </div>
                </div>
            </div>`;

                $("#response").append(html);
                scrollBottom("#response");

                // Reset everything
                attachedFiles = [];
                let strip = document.getElementById('imagePreviewStrip');
                strip.innerHTML = '';
                strip.style.display = 'none';
                document.getElementById('myForm').reset();
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }
</script> --}}
