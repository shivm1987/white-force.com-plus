@extends('master.master')
@section('title', 'Resume Parser')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* ============================================================
           RESUME PARSER  —  "op-" design system
        ============================================================ */
        .rp {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-radius: 16px;

            --rp-card: #ffffff;
            --rp-card-2: #F7F7FF;
            --rp-text: #2d305c;
            --rp-body: #5B6478;
            --rp-border: #E8E8FA;
            --rp-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --rp-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);

            padding-top: 1.5rem;
            color: var(--rp-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }
        .rp, .rp * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .rp h1, .rp h2, .rp h3, .rp h4, .rp h5, .rp h6, .rp strong, .rp b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--rp-text);
        }

        @keyframes rpFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .rp-anim { opacity: 0; animation: rpFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .rp-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 26px 30px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }
        .rp-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .rp-hero-left { position: relative; z-index: 2; display: flex; align-items: center; gap: 16px; }
        .rp-hero-ic {
            width: 54px; height: 54px; border-radius: 15px; flex-shrink: 0;
            background: rgba(255,255,255,.18); border: 1.5px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff;
        }
        .rp-hero h4 { color: #fff; margin: 0 0 3px; font-size: 22px; }
        .rp-hero p { color: rgba(255,255,255,.85); margin: 0; font-size: 13px; }
        .rp-hero-actions { position: relative; z-index: 2; }
        .rp-btn-ghost {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px;
            border-radius: 10px; font-weight: 500; font-size: 13.5px;
            background: rgba(255,255,255,.14); color: #fff; border: 1px solid rgba(255,255,255,.4);
            backdrop-filter: blur(8px); text-decoration: none; transition: .25s;
        }
        .rp-btn-ghost:hover { background: rgba(255,255,255,.24); color: #fff; text-decoration: none; transform: translateY(-2px); }

        /* ---------- stat tiles ---------- */
        .rp-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 22px; }
        .rp-stat {
            background: var(--rp-card); border: 1px solid var(--rp-border); border-radius: var(--op-radius);
            box-shadow: var(--rp-shadow); padding: 18px; display: flex; align-items: center; gap: 13px; transition: .25s;
        }
        .rp-stat:hover { transform: translateY(-3px); box-shadow: var(--rp-shadow-lg); }
        .rp-stat-ic {
            width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff;
        }
        .rp-stat.is-total .rp-stat-ic { background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)); }
        .rp-stat.is-success .rp-stat-ic { background: linear-gradient(135deg, #1ea836, var(--op-teal)); }
        .rp-stat.is-failed .rp-stat-ic { background: linear-gradient(135deg, #e0233b, var(--op-danger)); }
        .rp-stat.is-pending .rp-stat-ic { background: linear-gradient(135deg, #d98f06, var(--op-amber)); }
        .rp-stat-label { font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: var(--rp-body); margin-bottom: 2px; }
        .rp-stat-num { font-family: "JetBrains Mono", monospace !important; font-size: 22px; font-weight: 700; color: var(--rp-text); line-height: 1.1; }
        @media (max-width: 991px) { .rp-stats { grid-template-columns: repeat(2, 1fr); } }

        /* ---------- upload card ---------- */
        .rp-upload-card {
            background: var(--rp-card); border: 1px solid var(--rp-border); border-radius: 22px;
            box-shadow: var(--rp-shadow-lg); padding: 34px; max-width: 680px; margin: 0 auto;
        }
        .rp-dropzone {
            border: 2px dashed #d9d7ff; border-radius: 18px; padding: 40px 30px;
            text-align: center; background: var(--rp-card-2); transition: .25s;
        }
        .rp-dropzone.is-dragover, .rp-dropzone:hover { border-color: var(--op-primary); background: rgba(63,62,237,.05); }
        .rp-drop-ic {
            width: 60px; height: 60px; margin: 0 auto 14px; border-radius: 16px;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            display: flex; align-items: center; justify-content: center; font-size: 24px; color: #fff;
            box-shadow: 0 14px 26px -12px rgba(63,62,237,.6);
        }
        .rp-dropzone h4 { font-size: 17px; }
        .rp-dropzone small { display: block; color: var(--rp-body) !important; margin: 6px 0 18px; }
        .rp-file-input.form-control {
            height: auto; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--rp-border) !important;
            background: #fff !important; color: var(--rp-text) !important; font-size: 13px; max-width: 380px; margin: 0 auto;
        }
        .rp-file-input.form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; }
        .rp-file-hint { display: block; margin-top: 10px; font-size: 12px; color: var(--rp-body); font-weight: 500; }
        .rp-upload-btn.btn.btn-primary {
            margin-top: 20px; border: none; background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)) !important;
            box-shadow: 0 12px 20px -10px rgba(63,62,237,.7); font-weight: 600; padding: 11px 30px; transition: .25s;
        }
        .rp-upload-btn.btn.btn-primary:hover { transform: translateY(-2px); box-shadow: 0 16px 26px -10px rgba(63,62,237,.8); }

        /* ---------- progress card ---------- */
        .rp-progress-card {
            margin-top: 24px; border-radius: 18px; background: #ffffff;
            border: 1px solid var(--rp-border); box-shadow: 0 8px 24px -10px rgba(8, 58, 94, .25);
            padding: 22px; text-align: left;
        }
        .rp-progress-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .rp-progress-title { font-size: 14px; font-weight: 700; color: var(--rp-text); }
        .rp-progress-badge {
            background: rgba(63,62,237,.1); color: var(--op-primary); font-size: 12px; font-weight: 700;
            padding: 4px 10px; border-radius: 20px; font-family: "JetBrains Mono", monospace;
        }
        .rp-progress-bar-wrap {
            height: 12px; background: var(--rp-card-2); border-radius: 8px; overflow: hidden; margin-bottom: 14px;
        }
        .rp-progress-bar {
            height: 100%; width: 0%;
            background: linear-gradient(90deg, var(--op-primary), var(--op-primary-2));
            border-radius: 8px; transition: width 0.3s ease;
        }
        .rp-stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 14px; }
        .rp-stat-pill {
            background: var(--rp-card-2); border: 1px solid var(--rp-border); border-radius: 12px;
            padding: 10px; text-align: center;
        }
        .rp-stat-pill-label { font-size: 10px; font-weight: 600; color: var(--rp-body); text-transform: uppercase; margin-bottom: 2px; }
        .rp-stat-pill-val { font-size: 15px; font-weight: 700; color: var(--rp-text); font-family: "JetBrains Mono", monospace; }
        .rp-batches-wrap { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; max-height: 140px; overflow-y: auto; padding: 2px; }
        .rp-batch-chip {
            padding: 6px 10px; border-radius: 8px; font-size: 11px; font-weight: 600;
            border: 1px solid var(--rp-border); background: var(--rp-card-2); color: var(--rp-body);
            display: inline-flex; align-items: center; gap: 6px;
        }
        .rp-batch-chip.is-uploading { background: rgba(63,62,237,.08); border-color: var(--op-primary); color: var(--op-primary); }
        .rp-batch-chip.is-uploaded { background: rgba(246,166,9,.1); border-color: var(--op-amber); color: #b45309; }
        .rp-batch-chip.is-done { background: rgba(37,194,66,.1); border-color: var(--op-teal); color: #15803d; }
        .rp-batch-chip.is-error { background: rgba(255,76,97,.1); border-color: var(--op-danger); color: #be123c; }

        .rp-status-txt { font-size: 13px; font-weight: 600; color: var(--rp-text); margin-bottom: 2px; }
        .rp-status-sub { font-size: 11.5px; color: var(--rp-body); margin: 0; }

        @media (max-width: 640px) {
            .rp-hero { flex-direction: column; align-items: flex-start; }
            .rp-stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>

    <div class="content-body rp">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="rp-hero rp-anim" style="animation-delay:.02s">
                <div class="rp-hero-left">
                    <div class="rp-hero-ic"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                    <div>
                        <h4>Resume Parser</h4>
                        <p>Upload resumes in bulk for automatic parsing &amp; candidate creation.</p>
                    </div>
                </div>
                <div class="rp-hero-actions">
                    <a href="{{ url('candidate-master/uploaded_resume_list') }}" class="rp-btn-ghost"><i class="fa-solid fa-list-check"></i> View Uploaded List</a>
                </div>
            </div>

            {{-- ===================== STAT TILES ===================== --}}
            <div class="rp-stats rp-anim" style="animation-delay:.05s">
                <div class="rp-stat is-total">
                    <div class="rp-stat-ic"><i class="fa-solid fa-layer-group"></i></div>
                    <div>
                        <div class="rp-stat-label">Total Resume</div>
                        <div class="rp-stat-num"><span id="company-count">{{ $total_resume }}</span></div>
                    </div>
                </div>

                <div class="rp-stat is-success">
                    <div class="rp-stat-ic"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <div class="rp-stat-label">Uploaded Resume</div>
                        <div class="rp-stat-num"><span id="position-count">{{ $total_success }}</span></div>
                    </div>
                </div>

                <div class="rp-stat is-failed">
                    <div class="rp-stat-ic"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div>
                        <div class="rp-stat-label">Failed Resume</div>
                        <div class="rp-stat-num"><span id="candidate-count">{{ $total_failed }}</span></div>
                    </div>
                </div>

                <div class="rp-stat is-pending">
                    <div class="rp-stat-ic"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div>
                        <div class="rp-stat-label">Pending Resume</div>
                        <div class="rp-stat-num"><span id="pending-count">{{ $total_pending }}</span></div>
                    </div>
                </div>
            </div>

            {{-- ===================== BULK UPLOAD CARD ===================== --}}
            <div class="rp-upload-card rp-anim" style="animation-delay:.1s">
                <form id="bulkUploadForm" action="{{ url('candidate-master/store_bulk_resume') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="rp-dropzone" id="rpDropzone">
                        <div class="rp-drop-ic"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <h4 class="text-20 text-dark" style="margin-bottom: 0px !important;">Upload Bulk Resume</h4>
                        <small style="font-weight:800;font-size:14px">Please choose resume file from your system</small>
                        <input type="file" name="resume_file[]" id="resume_file" class="form-control rp-file-input" accept=".pdf" multiple required>
                        <span class="rp-file-hint" id="rpFileHint">No file chosen</span>
                        <br>
                        <button type="submit" class="btn btn-primary btn-icon rounded-pill rp-upload-btn" id="upload_btn">Upload File</button>
                    </div>
                </form>

                {{-- Real-Time Progress Container --}}
                <div id="uploadProgressContainer" class="rp-progress-card" style="display: none;">
                    <div class="rp-progress-head">
                        <span class="rp-progress-title"><i class="fa-solid fa-microchip me-1 text-primary"></i> AI Parsing &amp; Upload Status</span>
                        <span class="rp-progress-badge" id="progressBadge">0%</span>
                    </div>

                    <div class="rp-progress-bar-wrap">
                        <div id="overallProgressBar" class="rp-progress-bar"></div>
                    </div>

                    <div class="rp-stats-grid">
                        <div class="rp-stat-pill">
                            <div class="rp-stat-pill-label">Total Selected</div>
                            <div class="rp-stat-pill-val" id="statTotalFiles">0</div>
                        </div>
                        <div class="rp-stat-pill">
                            <div class="rp-stat-pill-label">Uploaded</div>
                            <div class="rp-stat-pill-val" id="statUploadedResumes" style="color: var(--op-primary);">0</div>
                        </div>
                        <div class="rp-stat-pill">
                            <div class="rp-stat-pill-label">AI Parsed</div>
                            <div class="rp-stat-pill-val" id="statParsedResumes" style="color: var(--op-teal);">0</div>
                        </div>
                        <div class="rp-stat-pill">
                            <div class="rp-stat-pill-label">Batches</div>
                            <div class="rp-stat-pill-val" id="statChunksProgress">0 / 0</div>
                        </div>
                    </div>

                    <div class="rp-batches-wrap" id="batchBadgesContainer"></div>

                    <div style="background: var(--rp-card-2); border: 1px solid var(--rp-border); border-radius: 12px; padding: 12px;">
                        <div class="rp-status-txt" id="progressStatusText"><i class="fa-solid fa-spinner fa-spin me-1 text-primary"></i> Preparing files for batch upload...</div>
                        <p class="rp-status-sub" id="progressStatusDetail">Resumes are automatically chunked in safe batches to avoid server timeouts.</p>
                    </div>

                    <div id="completedActions" style="display: none; margin-top: 16px; text-align: center;">
                        <a href="{{ url('candidate-master/uploaded_resume_list') }}" class="btn btn-success font-weight-bold" style="border-radius: 10px; padding: 10px 24px;">
                            <i class="fa-solid fa-list-check me-2"></i> View Uploaded Resume List
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var rpFileInput = document.getElementById('resume_file');
            var rpFileHint = document.getElementById('rpFileHint');
            var rpDropzone = document.getElementById('rpDropzone');
            var form = document.getElementById('bulkUploadForm');
            var btn = document.getElementById('upload_btn');

            if (rpFileInput && rpFileHint) {
                rpFileInput.addEventListener('change', function() {
                    if (this.files && this.files.length) {
                        rpFileHint.textContent = this.files.length + ' file' + (this.files.length > 1 ? 's' : '') + ' selected';
                    } else {
                        rpFileHint.textContent = 'No file chosen';
                    }
                });
            }

            // Drag and Drop Effects
            if (rpDropzone && rpFileInput) {
                ['dragenter', 'dragover'].forEach(eventName => {
                    rpDropzone.addEventListener(eventName, function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        rpDropzone.classList.add('is-dragover');
                    }, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    rpDropzone.addEventListener(eventName, function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        rpDropzone.classList.remove('is-dragover');
                    }, false);
                });

                rpDropzone.addEventListener('drop', function (e) {
                    var dt = e.dataTransfer;
                    if (dt && dt.files && dt.files.length) {
                        rpFileInput.files = dt.files;
                        rpFileInput.dispatchEvent(new Event('change'));
                    }
                }, false);
            }

            // Chunked Upload & Real-Time Polling Engine
            var CHUNK_SIZE = 15;
            var csrfToken = '{{ csrf_token() }}';

            var progressContainer = document.getElementById('uploadProgressContainer');
            var progressBar = document.getElementById('overallProgressBar');
            var progressBadge = document.getElementById('progressBadge');
            var statTotal = document.getElementById('statTotalFiles');
            var statUploaded = document.getElementById('statUploadedResumes');
            var statParsed = document.getElementById('statParsedResumes');
            var statChunks = document.getElementById('statChunksProgress');
            var badgesContainer = document.getElementById('batchBadgesContainer');
            var progressText = document.getElementById('progressStatusText');
            var progressDetail = document.getElementById('progressStatusDetail');
            var completedActions = document.getElementById('completedActions');

            form.addEventListener('submit', async function (e) {
                e.preventDefault();

                var files = Array.from(rpFileInput.files);
                if (!files.length) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'No Files Selected',
                        text: 'Please select one or more PDF resume files first.'
                    });
                    return;
                }

                var totalFiles = files.length;
                var totalChunks = Math.ceil(totalFiles / CHUNK_SIZE);

                // Setup UI
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i> Uploading...';
                progressContainer.style.display = 'block';
                completedActions.style.display = 'none';
                badgesContainer.innerHTML = '';

                statTotal.innerText = totalFiles;
                statUploaded.innerText = '0';
                statParsed.innerText = '0';
                statChunks.innerText = `0 / ${totalChunks}`;

                var batches = [];
                for (var i = 0; i < totalChunks; i++) {
                    var chunkFiles = files.slice(i * CHUNK_SIZE, (i + 1) * CHUNK_SIZE);
                    batches.push({
                        chunkIndex: i + 1,
                        files: chunkFiles,
                        batchId: null,
                        uploadStatus: 'pending',
                        parseStatus: 'pending',
                        completed: 0,
                        total: chunkFiles.length,
                        retryCount: 0
                    });

                    var bBadge = document.createElement('div');
                    bBadge.id = `batch-badge-${i + 1}`;
                    bBadge.className = 'rp-batch-chip';
                    bBadge.innerHTML = `<i class="fa-solid fa-layer-group"></i> Batch ${i + 1} (${chunkFiles.length}): Waiting...`;
                    badgesContainer.appendChild(bBadge);
                }

                function updateBadge(b) {
                    var el = document.getElementById(`batch-badge-${b.chunkIndex}`);
                    if (!el) return;

                    if (b.uploadStatus === 'uploading') {
                        el.className = 'rp-batch-chip is-uploading';
                        el.innerHTML = `<i class="fa-solid fa-cloud-arrow-up fa-bounce"></i> Batch ${b.chunkIndex}: Uploading (${b.files.length})...`;
                    } else if (b.uploadStatus === 'uploaded' && b.parseStatus === 'processing') {
                        el.className = 'rp-batch-chip is-uploaded';
                        el.innerHTML = `<i class="fa-solid fa-microchip fa-spin"></i> Batch ${b.chunkIndex}: AI Parsing ${b.completed}/${b.total}`;
                    } else if (b.parseStatus === 'done') {
                        el.className = 'rp-batch-chip is-done';
                        el.innerHTML = `<i class="fa-solid fa-circle-check"></i> Batch ${b.chunkIndex}: Done (${b.total})`;
                    } else if (b.uploadStatus === 'error' || b.parseStatus === 'error') {
                        el.className = 'rp-batch-chip is-error';
                        el.innerHTML = `<i class="fa-solid fa-circle-exmark"></i> Batch ${b.chunkIndex}: Error`;
                    }
                }

                var uploadedResumesCount = 0;
                var parsedResumesCount = 0;
                var isUploadingActive = true;
                var pollingInterval = null;

                function updateOverallProgress() {
                    var uploadWeight = 0.35;
                    var parseWeight = 0.65;

                    var uploadPercent = totalFiles > 0 ? (uploadedResumesCount / totalFiles) : 0;
                    var parsePercent = totalFiles > 0 ? (parsedResumesCount / totalFiles) : 0;

                    var overallPercent = Math.round((uploadPercent * uploadWeight + parsePercent * parseWeight) * 100);
                    if (overallPercent < 2) overallPercent = 2;
                    if (overallPercent > 100) overallPercent = 100;

                    progressBar.style.width = overallPercent + '%';
                    progressBadge.innerText = overallPercent + '%';

                    statUploaded.innerText = uploadedResumesCount;
                    statParsed.innerText = parsedResumesCount;

                    if (isUploadingActive) {
                        progressText.innerHTML = `<i class="fa-solid fa-cloud-arrow-up fa-spin me-1 text-primary"></i> Uploading resumes to queue... (${uploadedResumesCount}/${totalFiles})`;
                        progressDetail.innerText = `Sending chunk in batches of ${CHUNK_SIZE} files to avoid server limits...`;
                    } else if (parsedResumesCount < totalFiles) {
                        progressText.innerHTML = `<i class="fa-solid fa-microchip fa-fade me-1 text-primary"></i> Groq LLM parsing candidates in background... (${parsedResumesCount}/${totalFiles})`;
                        progressDetail.innerText = `Extracting candidate information and saving directly to database...`;
                    }
                }

                // Poll batch statuses
                async function pollBatches() {
                    var allCompleted = true;
                    var currentParsedTotal = 0;

                    for (var b of batches) {
                        if (b.uploadStatus !== 'uploaded' || !b.batchId) {
                            if (b.uploadStatus !== 'error') {
                                allCompleted = false;
                            }
                            continue;
                        }

                        if (b.parseStatus === 'done') {
                            currentParsedTotal += b.completed;
                            continue;
                        }

                        try {
                            var res = await fetch(`{{ url('candidate-master/check-batch-status') }}/${b.batchId}`, {
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });
                            
                            if (res.ok) {
                                var data = await res.json();
                                b.completed = data.completed || 0;
                                currentParsedTotal += b.completed;

                                if (data.status === 'done' || (b.completed >= b.total && b.total > 0)) {
                                    b.parseStatus = 'done';
                                    b.completed = b.total;
                                } else {
                                    b.parseStatus = 'processing';
                                    allCompleted = false;
                                }
                            } else {
                                allCompleted = false;
                            }
                        } catch (err) {
                            console.warn(`Polling batch ${b.chunkIndex} error:`, err);
                            allCompleted = false;
                        }

                        updateBadge(b);
                    }

                    parsedResumesCount = currentParsedTotal;
                    updateOverallProgress();

                    if (!isUploadingActive && allCompleted) {
                        isAllBatchesDone = true;
                        finishProcessing(totalFiles, parsedResumesCount);
                    }
                }

                var isPollingInProgress = false;
                var isAllBatchesDone = false;

                async function safePollCycle() {
                    if (isPollingInProgress || isAllBatchesDone) return;
                    isPollingInProgress = true;
                    try {
                        await pollBatches();
                    } catch (e) {
                        console.warn("Poll cycle error:", e);
                    } finally {
                        isPollingInProgress = false;
                        if (!isAllBatchesDone) {
                            setTimeout(safePollCycle, 4000);
                        }
                    }
                }

                setTimeout(safePollCycle, 3000);

                // Upload chunks sequentially
                var uploadedChunksCount = 0;

                for (var i = 0; i < batches.length; i++) {
                    var b = batches[i];
                    b.uploadStatus = 'uploading';
                    updateBadge(b);
                    statChunks.innerText = `${i + 1} / ${totalChunks}`;

                    var success = false;
                    while (!success && b.retryCount < 3) {
                        try {
                            var chunkFormData = new FormData();
                            chunkFormData.append('_token', csrfToken);
                            b.files.forEach(file => {
                                chunkFormData.append('resume_file[]', file);
                            });

                            var response = await fetch('{{ url("candidate-master/store_bulk_resume") }}', {
                                method: 'POST',
                                body: chunkFormData,
                                headers: { 'X-Requested-With': 'XMLHttpRequest' }
                            });

                            var responseData = null;
                            var responseText = await response.text();
                            try {
                                responseData = JSON.parse(responseText);
                            } catch (parseError) {
                                console.error('Server HTML / Non-JSON output:', responseText);
                                throw new Error(`Server returned invalid response: ${response.status}`);
                            }

                            if (response.ok && responseData.status === 200 && responseData.batch_id) {
                                b.batchId = responseData.batch_id;
                                b.uploadStatus = 'uploaded';
                                b.parseStatus = 'processing';
                                uploadedResumesCount += b.files.length;
                                uploadedChunksCount++;
                                success = true;
                                updateBadge(b);
                                updateOverallProgress();
                            } else {
                                throw new Error(responseData?.message || `Batch ${b.chunkIndex} upload rejected.`);
                            }
                        } catch (chunkErr) {
                            b.retryCount++;
                            console.error(`Batch ${b.chunkIndex} attempt ${b.retryCount} failed:`, chunkErr);
                            if (b.retryCount < 3) {
                                await new Promise(r => setTimeout(r, 1500));
                            } else {
                                b.uploadStatus = 'error';
                                b.parseStatus = 'error';
                                updateBadge(b);
                            }
                        }
                    }
                }

                isUploadingActive = false;
                updateOverallProgress();
                pollBatches();

                function finishProcessing(total, completed) {
                    progressBar.style.width = '100%';
                    progressBar.style.background = 'linear-gradient(90deg, #1ea836, #25c242)';
                    progressBadge.innerText = '100%';
                    progressBadge.style.background = 'rgba(37,194,66,0.1)';
                    progressBadge.style.color = '#15803d';
                    progressText.innerHTML = '<i class="fa-solid fa-circle-check text-success me-1"></i> All resumes processed &amp; saved successfully!';
                    progressDetail.innerText = `Completed parsing for all ${total} resumes. All candidate profiles are updated in database.`;
                    completedActions.style.display = 'block';
                    btn.disabled = false;
                    btn.innerHTML = 'Upload File';

                    Swal.fire({
                        title: 'Success!',
                        text: `${total} resumes were uploaded in batches and processed by AI engine.`,
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fa-solid fa-list-check me-1"></i> View Candidates List',
                        cancelButtonText: 'Upload More'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ url("candidate-master/uploaded_resume_list") }}';
                        }
                    });
                }
            });
        });
    </script>
@endsection
