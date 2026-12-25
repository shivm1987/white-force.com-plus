@extends('master.master')
@section('title', 'Whiteforce Job Posters')
@section('content')

<style>
    .poster-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
        background: #fff;
    }
    .poster-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.12) !important;
    }
    .poster-img-wrap {
        position: relative;
        height: 290px;
        background: #f8f9fa;
        overflow: hidden;
        cursor: pointer;
    }
    .poster-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .poster-card:hover .poster-img-wrap img {
        transform: scale(1.04);
    }
    .poster-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(15, 23, 42, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .poster-card:hover .poster-overlay {
        opacity: 1;
    }
    .badge-pos {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: #fff;
        font-weight: 600;
        font-size: 11px;
        padding: 5px 10px;
        border-radius: 6px;
        letter-spacing: 0.3px;
    }
    .badge-loc {
        background: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        font-weight: 600;
        font-size: 11px;
        padding: 4px 9px;
        border-radius: 6px;
    }
    .btn-download-poster {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff !important;
        border: none;
        font-weight: 600;
        border-radius: 6px;
        transition: opacity 0.2s;
    }
    .btn-download-poster:hover {
        background: linear-gradient(135deg, #059669, #047857);
        color: #fff !important;
    }
    .btn-copy-jd {
        background: #f1f5f9;
        color: #334155 !important;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        border-radius: 6px;
        transition: all 0.2s;
    }
    .btn-copy-jd:hover {
        background: #e2e8f0;
        color: #0f172a !important;
    }
    .toast-copy-notify {
        position: fixed;
        bottom: 25px;
        right: 25px;
        background: #0f172a;
        color: #fff;
        padding: 12px 24px;
        border-radius: 8px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.25);
        z-index: 99999;
        display: none;
        font-weight: 500;
    }
</style>

<div class="content-body">
    <div class="container-fluid">

        <!-- Top Header & Meta Sync Info -->
        <div class="row align-items-center mb-4">
            <div class="col-md-7">
                <div class="d-flex align-items-center">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px; font-size: 24px;">
                        <i class="fa fa-facebook"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 text-dark fw-bold">Whiteforce Official Job Posters</h3>
                        <p class="text-muted mb-0 small">
                            <i class="fa fa-check-circle text-primary me-1"></i> Connected to Meta Graph API <strong>v25.0</strong> (Page ID: 100158924961655)
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-5 d-flex justify-content-md-end align-items-center mt-3 mt-md-0">
                <span class="badge badge-light border text-dark fs-14 py-2 px-3 me-2">
                    <i class="fa fa-picture-o text-primary me-1"></i> Total Posters: <strong>{{ $totalCount ?? 0 }}</strong>
                </span>
                <a href="{{ url('whiteforce-posters?refresh=1') }}" class="btn btn-outline-primary btn-sm px-3" title="Sync latest posters from Facebook">
                    <i class="fa fa-refresh me-1"></i> Sync from Facebook
                </a>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
            <div class="card-body p-3">
                <form action="{{ url('whiteforce-posters') }}" method="get">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1 fw-bold">Position / Role</label>
                            <select name="position" class="form-control form-select">
                                <option value="">All Positions ({{ count($positions) }})</option>
                                @foreach ($positions as $pos)
                                    <option value="{{ $pos }}" {{ request('position') == $pos ? 'selected' : '' }}>
                                        {{ $pos }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted mb-1 fw-bold">Location</label>
                            <select name="location" class="form-control form-select">
                                <option value="">All Locations ({{ count($locations) }})</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                        {{ $loc }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small text-muted mb-1 fw-bold">Search (Keyword / JD / Skill)</label>
                            <input type="text" name="search" class="form-control" placeholder="Search role, skills, keywords..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 d-flex gap-1">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fa fa-search me-1"></i> Filter
                            </button>
                            @if(request()->hasAny(['position', 'location', 'search']))
                                <a href="{{ url('whiteforce-posters') }}" class="btn btn-outline-secondary" title="Reset Filters">
                                    <i class="fa fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Posters Gallery Grid -->
        <div class="row g-4">
            @forelse ($posters as $item)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-12">
                    <div class="poster-card h-100 d-flex flex-column shadow-sm">
                        
                        <!-- Poster Image with Hover Overlay -->
                        <div class="poster-img-wrap open-modal-btn" data-poster='@json($item)'>
                            <img src="{{ $item['image_url'] }}" alt="{{ $item['position'] }}" loading="lazy">
                            <div class="poster-overlay">
                                <button type="button" class="btn btn-light btn-sm rounded-circle p-2" title="View Full Poster">
                                    <i class="fa fa-expand text-dark"></i>
                                </button>
                                <a href="{{ route('whiteforce.posters.download', ['url' => $item['image_url'], 'position' => $item['position']]) }}" 
                                   class="btn btn-success btn-sm rounded-circle p-2" 
                                   title="Download Poster"
                                   onclick="event.stopPropagation();">
                                    <i class="fa fa-download text-white"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <!-- Badges -->
                            <div class="d-flex flex-wrap gap-1 align-items-center justify-content-between mb-2">
                                <span class="badge-pos" title="{{ $item['position'] }}">
                                    {{ Str::limit($item['position'], 24) }}
                                </span>
                                <span class="badge-loc" title="{{ $item['location'] }}">
                                    <i class="fa fa-map-marker me-1"></i>{{ Str::limit($item['location'], 14) }}
                                </span>
                            </div>

                            <!-- Date Posted -->
                            <div class="text-muted small mb-2">
                                <i class="fa fa-calendar-o me-1"></i>{{ $item['created_time'] }}
                            </div>

                            <!-- Short Description -->
                            <p class="text-secondary small mb-3 flex-grow-1" style="line-height: 1.45;">
                                {{ $item['short_msg'] ?: 'Click view details to read full job description and requirements.' }}
                            </p>

                            <!-- Action Buttons -->
                            <div class="mt-auto pt-2 border-top">
                                <div class="row g-2">
                                    <div class="col-7">
                                        <a href="{{ route('whiteforce.posters.download', ['url' => $item['image_url'], 'position' => $item['position']]) }}" 
                                           class="btn btn-download-poster btn-sm w-100 py-2 d-flex align-items-center justify-content-center"
                                           title="Download Poster directly">
                                            <i class="fa fa-download me-1"></i> Download
                                        </a>
                                    </div>
                                    <div class="col-5">
                                        <button type="button" 
                                                class="btn btn-copy-jd btn-sm w-100 py-2 copy-caption-btn" 
                                                data-caption="{{ $item['message'] }}"
                                                title="Copy Job Description to clipboard">
                                            <i class="fa fa-copy me-1"></i> Copy
                                        </button>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1">
                                    <button type="button" class="btn btn-link p-0 text-primary small text-decoration-none open-modal-btn" data-poster='@json($item)'>
                                        <i class="fa fa-eye me-1"></i> View Full Details
                                    </button>
                                    <a href="{{ $item['permalink'] }}" target="_blank" rel="noopener noreferrer" class="text-muted small text-decoration-none" title="Open post on Facebook">
                                        <i class="fa fa-external-link me-1"></i> Facebook
                                    </a>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 py-5 text-center">
                    <div class="p-5 bg-white rounded-3 shadow-sm">
                        <i class="fa fa-image fa-3x text-muted mb-3 d-block"></i>
                        <h5 class="text-dark">No Job Posters Found</h5>
                        <p class="text-muted">No posters matched your selected position or location filter.</p>
                        <a href="{{ url('whiteforce-posters') }}" class="btn btn-primary btn-sm px-4">
                            Clear All Filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if ($posters->hasPages())
            <div class="d-flex justify-content-end mt-4 mb-5">
                {{ $posters->links() }}
            </div>
        @endif

    </div>
</div>

<!-- ============================================================== -->
<!-- MODAL: Fullsize Poster Preview & Complete Job Description     -->
<!-- ============================================================== -->
<div class="modal fade" id="posterDetailModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content shadow border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-primary text-white py-3">
                <div class="d-flex align-items-center">
                    <i class="fa fa-picture-o fa-lg me-2"></i>
                    <h5 class="modal-title text-white mb-0" id="pv_title">Job Poster Preview</h5>
                </div>
                <button type="button" class="btn-close btn-close-white close text-white" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">&times;</button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Left: Full High-Res Poster Image -->
                    <div class="col-lg-6 bg-dark d-flex align-items-center justify-content-center p-3" style="min-height: 480px;">
                        <img id="pv_image" src="" alt="Poster" class="img-fluid rounded shadow" style="max-height: 520px; object-fit: contain;">
                    </div>
                    <!-- Right: Full JD & Action Buttons -->
                    <div class="col-lg-6 p-4 d-flex flex-column" style="max-height: 600px; overflow-y: auto;">
                        <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                            <span class="badge-pos fs-12 px-3 py-1" id="pv_position"></span>
                            <span class="badge-loc fs-12 px-3 py-1" id="pv_location"></span>
                            <span class="text-muted small ms-auto" id="pv_date"></span>
                        </div>

                        <h6 class="text-muted small fw-bold mb-2">COMPLETE JOB DESCRIPTION / CAPTION:</h6>
                        <div class="p-3 bg-light rounded border flex-grow-1 mb-3" style="white-space: pre-wrap; font-size: 13px; line-height: 1.6; max-height: 330px; overflow-y: auto;" id="pv_message">
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <div class="row g-2">
                                <div class="col-6">
                                    <a id="pv_download_btn" href="#" class="btn btn-download-poster w-100 py-2">
                                        <i class="fa fa-download me-1"></i> Download Poster
                                    </a>
                                </div>
                                <div class="col-6">
                                    <button type="button" id="pv_copy_btn" class="btn btn-copy-jd w-100 py-2">
                                        <i class="fa fa-copy me-1"></i> Copy Caption
                                    </button>
                                </div>
                            </div>
                            <div class="text-center mt-2">
                                <a id="pv_fb_link" href="#" target="_blank" rel="noopener noreferrer" class="text-primary small text-decoration-none">
                                    <i class="fa fa-facebook-official me-1"></i> View original post on Facebook
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Floating Toast Notification for Copy -->
<div class="toast-copy-notify" id="copyToast">
    <i class="fa fa-check-circle text-success me-2"></i> Caption copied to clipboard!
</div>

<script>
$(document).ready(function() {
    let currentCaption = '';

    // Open Modal
    $(document).on('click', '.open-modal-btn', function() {
        let poster = $(this).data('poster');
        if (!poster) return;

        currentCaption = poster.message || '';

        $('#pv_title').text(poster.position || 'Job Poster');
        $('#pv_position').text(poster.position || 'Job Opening');
        $('#pv_location').html('<i class="fa fa-map-marker me-1"></i>' + (poster.location || 'Pan India'));
        $('#pv_date').text(poster.created_time || '');
        $('#pv_image').attr('src', poster.image_url);
        $('#pv_message').text(poster.message || 'No description provided.');
        $('#pv_fb_link').attr('href', poster.permalink || '#');

        let downloadUrl = "{{ route('whiteforce.posters.download') }}?url=" + encodeURIComponent(poster.image_url) + "&position=" + encodeURIComponent(poster.position);
        $('#pv_download_btn').attr('href', downloadUrl);

        $('#posterDetailModal').modal('show');
    });

    // Copy Caption from Card
    $(document).on('click', '.copy-caption-btn', function(e) {
        e.stopPropagation();
        let text = $(this).data('caption') || '';
        copyToClipboard(text);
    });

    // Copy Caption from Modal
    $('#pv_copy_btn').on('click', function() {
        copyToClipboard(currentCaption);
    });

    function copyToClipboard(text) {
        if (!text) return;

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(showToast);
        } else {
            // Fallback for non-https or older browsers
            let tempTextArea = document.createElement("textarea");
            tempTextArea.value = text;
            tempTextArea.style.position = "fixed";
            tempTextArea.style.left = "-999999px";
            tempTextArea.style.top = "-999999px";
            document.body.appendChild(tempTextArea);
            tempTextArea.focus();
            tempTextArea.select();
            try {
                document.execCommand('copy');
                showToast();
            } catch (err) {
                console.error('Fallback copy error', err);
            }
            document.body.removeChild(tempTextArea);
        }
    }

    function showToast() {
        $('#copyToast').fadeIn(200);
        setTimeout(function() {
            $('#copyToast').fadeOut(400);
        }, 2200);
    }
});
</script>

@endsection
