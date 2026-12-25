<style>
    /* Chrome, Edge, Safari */
    .popup-text::-webkit-scrollbar,
    .updatePopup-text::-webkit-scrollbar {
        width: 2px;
    }

    .popup-text::-webkit-scrollbar-track,
    .updatePopup-text::-webkit-scrollbar-track {
        background: rgba(0, 0, 0, 0.2);
    }

    .popup-text::-webkit-scrollbar-thumb,
    .updatePopup-text::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.2);
        border-radius: 10px;
    }

    .popup-text:hover::-webkit-scrollbar-thumb,
    .updatePopup-text:hover::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.4);
    }

    .update-popup {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgb(0 0 0 / 50%);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999999;
    }

    .popup-content {
        overflow: hidden;
        background: #fff;
        width: 950px;
        height: 520px;
        border-radius: 10px;
        position: relative;
        animation: popupFade 0.4s ease;
        box-shadow: rgb(24 25 27 / 20%) 0px 12px 40px 0px;
    }

    .popup-text,
    .updatePopup-text {
        padding: 10px 25px;
        padding-bottom: 25px !important;
        overflow-y: auto;
        height: calc(100% - 70px);
    }

    .popup-heading {
        padding: 18px 25px;
        background: #111B25;
        position: relative;
        width: 100%;
    }

    .popup-heading h3 {
        width: max-content;
        margin: 0;
        color: white;
        font-size: 20px;
        font-weight: 500;
    }

    @keyframes popupFade {
        from {
            transform: scale(0.8);
            opacity: 0;
        }

        to {
            transform: scale(1);
            opacity: 1;
        }
    }

    .close-btn {
        position: absolute;
        right: 15px;
        top: 10px;
        font-size: 30px;
        cursor: pointer;
        color: white;
    }

    .popup-text p,
    .updatePopup-text p {
        font-size: 13px;
        color: #1a1c25;
        font-weight: 400;
        padding-left: 0;
        margin: 0;
    }

    .popup-text h4 {
        width: max-content;
        margin-bottom: 4px;
        font-size: 14px;
        font-weight: 600;
    }

    .updatePopup-text h4 {
        width: max-content;
        font-size: 14px;
        font-weight: 600;
        padding-bottom: 5px;
        border-bottom: 2px solid;
        border-image: linear-gradient(to right, #8f5f06, #ffcc70, #ffe1aa) 1;
    }

    .update-date {
        background: #1f2745;
        color: white !important;
        padding: 3px 20px !important;
        font-weight: 400 !important;
        border-radius: 30px;
        width: 110px !important;
        font-size: 12px !important;
        text-align: center;
    }

    .text-block {
        margin-top: 13px;
        padding: 10px 15px;
        border-radius: 9px;
        border: 1px solid #e7e7e7;
        align-items: center !important;
    }

    .send-btn {
        font-size: 12px;
        padding: 5px 15px;
        background: #ffffff;
        color: black;
        border: 1px solid gray;
        width: 130px;
        border-radius: 43px;
        font-weight: 400;
        text-align: center;
    }

    .send-btn:hover {
        color: white;
        font-weight: 500;
        text-decoration: none;
        background: #232323;
        border: 1.5px solid #232323;
    }

    .update-block {
        margin-top: 15px;
        border: 1px solid #d3d3d3;
        padding: 10px 5px;
        border-radius: 10px;
        border-left: 4px solid #1f2745;
    }

    .table-img-container {
        position: relative;
        padding-top: 50%;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .table-img {
        position: absolute;
        top: 15%;
        left: 18%;
        width: 67%;
    }

    .table-img2 {
        transform: rotate(9deg);
    }

    .table-img3 {
        transform: rotate(-9deg);
    }

    .img-lightbox {
        display: none;
        position: fixed;
        inset: 0;
        background: rgb(0 0 0 / 48%);
        z-index: 999999999;
        margin: 0;
        justify-content: center;
        align-items: center;
        cursor: zoom-out;
    }

    .img-lightbox.open {
        display: flex;
    }

    .img-lightbox img {
        max-width: 70%;
        max-height: 88vh;
        border-radius: 10px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, .5);
    }

    .img-lightbox-close {
        position: absolute;
        top: 20px;
        right: 30px;
        color: #fff;
        font-size: 38px;
        cursor: pointer;
        line-height: 1;
    }

    .img-lightbox-close:hover {
        color: #ffd2c2;
    }

    .img-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        font-size: 40px;
        color: #fff;
        cursor: pointer;
        padding: 10px;
        user-select: none;
    }

    .img-nav.prev {
        left: 20px;
    }

    .img-nav.next {
        right: 20px;
    }

    .img-nav:hover {
        color: #ffd2c2;
    }

    /* Quill description content (lists etc.) */
    .updatePopup-text ol,
    .updatePopup-text ul {
        margin-left: 25px;
        padding-left: 20px;
    }

    .updatePopup-text li {
        margin-bottom: 5px;
    }

    .updatePopup-text li[data-list="ordered"] {
        list-style-type: decimal;
    }

    .updatePopup-text li[data-list="bullet"] {
        list-style-type: disc;
        margin-left: 10px;
    }

    /* ===================== SEND STATS POPUP (new) ===================== */
    .sst-tabs {
        display: flex;
        position: sticky;
        flex-wrap: wrap;
        gap: 6px;
        padding: to;
        padding: 21px 0;
        padding-top: 12px;
        background: white;
        top: 0;
    }

    .limit-btn {
        display: inline-block;
        width: 65px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sst-tab-btn {
        border: 1px solid #d3d3d3;
        background: #fff;
        color: #1a1c25;
        font-size: 12.5px;
        font-weight: 500;
        padding: 6px 10px;
        border-radius: 30px;
        cursor: pointer;
        transition: .2s;
        display: flex;
    }

    .sst-tab-btn:hover {
        background: #f4f5fc;
    }

    .sst-tab-btn.active {
        background: #1f2745;
        color: #fff;
        border-color: #1f2745;
    }

    .sst-tab-count {
        background: rgba(0, 0, 0, .08);
        border-radius: 999px;
        padding: 1px 7px;
        margin-left: 4px;
        font-size: 11px;
    }

    .sst-tab-btn.active .sst-tab-count {
        background: rgba(255, 255, 255, .25);
    }

    .sst-pane {
        display: none;
    }

    .sst-pane.active {
        display: block;
    }

    .sst-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .sst-table thead th {
        background: #1f2745;
        color: #fff;
        font-weight: 500;
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 10px 12px;
        text-align: left;
    }

    .sst-table thead th.center,
    .sst-table tbody td.center,
    .sst-table tfoot td.center {
        text-align: center;
    }

    .sst-table tbody td {
        padding: 10px 12px;
        border-bottom: 1px solid #eee;
        color: #1a1c25;
    }

    .sst-table tbody tr:hover {
        background: #fafafe;
    }

    .sst-lead-badge {
        font-size: 9px;
        background: #1f2745;
        color: #fff;
        padding: 2px 7px;
        border-radius: 999px;
        margin-left: 6px;
        vertical-align: middle;
    }

    .sst-table tfoot td {
        background: #f4f5fc;
        font-weight: 700;
        padding: 10px 12px;
    }

    .sst-empty {
        padding: 16px;
        text-align: center;
        color: #6c757d;
    }
</style>

{{-- =================== BIRTHDAY POPUP =================== --}}
<div id="BirthdayPopup" class="update-popup">
    <div class="popup-content">
        <div class="d-flex justify-content-between align-items-center popup-heading">
            <div class="d-flex align-items-center gap-3">
                <img src="https://cdn3d.iconscout.com/3d/premium/thumb/birthday-presents-3d-icon-png-download-12093641.png"
                    width="40" style="background-color: white; border-radius: 50%;" />
                <h3>Upcoming Birthdays</h3>
            </div>
            <span class="close-btn">&times;</span>
        </div>

        <div class="popup-text">
            @forelse($birthdays as $index => $birthday)
                @php
                    $dobDate = \Carbon\Carbon::parse($birthday->dob);

                    $colors = ['#39778D', '#37711b', '#3d1b71', '#711b1b', '#711b52', '#291b71'];

                    if ($dobDate->format('m-d') === now()->format('m-d')) {
                        $label = 'Today';
                        $color = $colors[$index % count($colors)];
                    } elseif ($dobDate->format('m-d') === now()->addDay()->format('m-d')) {
                        $label = 'Tomorrow';
                        $color = $colors[$index % count($colors)];
                    } else {
                        $label = $dobDate->format('d-M');
                        $color = $colors[$index % count($colors)];
                    }

                    $showCake = in_array($label, ['Today', 'Tomorrow']);
                @endphp

                <div class="text-block d-flex justify-content-between align-items-end"
                    style="border-left: 3px solid {{ $color }} !important;">
                    <div class="col-8 p-0">
                        <h4 style="font-size: 14px;">{{ $birthday->contact_person }} <span
                                style="font-weight: 400; font-size: 13px;">( HR Name )</span></h4>
                        <p class="col-10">{{ $birthday->company_name }}</p>
                    </div>
                    <div class="col-4 d-flex justify-content-end align-items-start gap-2">
                        <p class="update-date d-flex gap-1 align-items-center justify-content-center"
                            style="background: {{ $color }};">
                            @if ($showCake)
                                <i class="fa-solid fa-cake-candles"
                                    style="color: rgb(255, 255, 255); font-size: 14px;"></i>
                            @endif
                            {{ $label }}
                        </p>
                        <a href="{{ url('viewHbdReport') }}" class="send-btn">Send Message</a>
                    </div>
                </div>
            @empty
                <div class="text-block text-center text-muted" style="border-left: 3px solid #6c757d !important;">
                    <p class="m-0">No upcoming birthdays.</p>
                </div>
            @endforelse
        </div>
        
    </div>
</div>

{{-- =================== UPDATE POPUP =================== --}}
<div id="updatePopup" class="update-popup" style="background: rgb(0 0 0 / 5%);">
    <div class="popup-content">
        <div class="d-flex justify-content-between align-items-center popup-heading">
            <div class="d-flex align-items-center gap-3">
                <img src="https://static.vecteezy.com/system/resources/thumbnails/069/444/507/small/3d-render-refresh-png.png"
                    width="40" />
                <h3>New Update Available</h3>
            </div>
            <span class="close-btn">&times;</span>
        </div>

        @php
            $updateColors = [
                'normal' => '#6c757d',
                'minor_update' => '#855050',
                'feature_release' => '#934b16',
                'platform_enhancement' => '#476d55',
                'performance_upgrade' => '#17607d',
                'critical_fix' => '#dc3545',
            ];
            $rotationClasses = ['table-img1', 'table-img2', 'table-img3'];
            $todayDate = date('Y-m-d');
            $yesterdayDate = date('Y-m-d', strtotime('-1 day'));
        @endphp

        <div class="updatePopup-text">
            @forelse($updates as $update)
                @php
                    $tagColor = $updateColors[$update->color_tag] ?? '#6c757d';
                    $images = $update->image ?? [];

                    $updateTimestamp = strtotime($update->update_date);
                    $updateDateOnly = date('Y-m-d', $updateTimestamp);

                    $isToday = $updateDateOnly === $todayDate;
                    $isYesterday = $updateDateOnly === $yesterdayDate;
                    $isRecent = $isToday || $isYesterday;

                    $dateLabel = $isToday ? 'Today' : ($isYesterday ? 'Yesterday' : date('d-m-Y', $updateTimestamp));
                @endphp

                <div class="update-block" style="border-left-color: {{ $tagColor }};">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="col-lg-9">
                            <h4 class="d-flex gap-2 align-items-center">
                                {{ $update->title }}
                                @if ($isRecent)
                                    <img src="{{ asset('assets/img/new.png') }}" width="40" height="auto" />
                                @endif
                            </h4>
                            <div class="w-full">{!! $update->description !!}</div>
                        </div>

                        <div class="col-lg-3 d-flex flex-column align-items-center justify-content-center gap-2">
                            @if (count($images))
                                <div class="table-img-container">
                                    @foreach ($images as $i => $img)
                                        <img src="{{ Storage::disk('s3')->url($img) }}"
                                            class="table-img {{ $rotationClasses[$i] ?? '' }}"
                                            style="cursor: pointer; box-shadow: rgb(91 91 91 / 33%) 0px 2px 8px 1px;" />
                                    @endforeach
                                </div>
                            @endif
                            <p class="text-center update-date"
                                style="background: {{ $tagColor }}; width: auto !important;">
                                <i class="fa-solid fa-calendar" style="color: rgb(255, 255, 255);"></i>
                                {{ $dateLabel }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="update-block text-center text-muted" style="border-left-color: #6c757d;">
                    <p class="m-0">No updates posted yet.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div id="imgLightbox" class="img-lightbox">
        <span class="img-lightbox-close">&times;</span>
        <span class="img-nav prev">&#10094;</span>
        <span class="img-nav next">&#10095;</span>
        <img id="imgLightboxPic" src="" alt="Preview" />
    </div>
</div>

{{-- =================== SEND STATS POPUP (Yesterday's Email/WhatsApp) — Admin/Manager only =================== --}}
@if (!empty($sendStats) && !empty($sendStats['groups']))
    <div id="sendStatsPopup" class="update-popup">
        <div class="popup-content">
            <div class="d-flex justify-content-between align-items-center popup-heading">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ url('assets/img/bulk-img.png') }}" width="34"
                        style="background-color: white; border-radius: 50%; padding:3px;" />
                    <h3>Yesterday's Send Report <span
                            style="font-weight:400; font-size:13px; opacity:.7;">({{ \Carbon\Carbon::yesterday()->format('d M Y') }})</span>
                    </h3>
                </div>
                <span class="close-btn">&times;</span>
            </div>

            <div class="popup-text">
                @if (count($sendStats['groups']) > 1)

                    <div class="sst-tabs">
                        @foreach ($sendStats['groups'] as $i => $group)
                            <button type="button " class="sst-tab-btn {{ $i === 0 ? 'active' : '' }}"
                                data-sst-target="sst-pane-{{ $i }}">
                                <span class="limit-btn ">{{ $group['leader_name'] }}</span> <span
                                    class="sst-tab-count">{{ $group['totals']['total'] }}</span>
                            </button>
                        @endforeach
                    </div>

                    @foreach ($sendStats['groups'] as $i => $group)
                        <div class="sst-pane {{ $i === 0 ? 'active' : '' }}" id="sst-pane-{{ $i }}">
                            @include('partials._send_stats_table', ['group' => $group])
                        </div>
                    @endforeach
                @else
                    {{-- Manager, or Admin with just one team: no tabs needed --}}
                    @include('partials._send_stats_table', ['group' => $sendStats['groups'][0]])
                @endif
            </div>
        </div>
    </div>
@endif




<script>
    (function() {
        @if (!$isFreshLogin)
            return; // not a fresh login (just a refresh/navigation) — skip popups entirely
        @endif

        const POPUP_ORDER = ["BirthdayPopup", "updatePopup", "sendStatsPopup"];
        const queue = POPUP_ORDER.map(id => document.getElementById(id)).filter(Boolean);

        function showNextPopup() {
            const next = queue.shift();
            if (next) {
                next.style.display = "flex";
                document.body.style.overflow = "hidden";
            } else {
                document.body.style.overflow = "auto";
            }
        }

        function closePopup(popup) {
            popup.style.display = "none";
            showNextPopup();
        }

        // Wire up each popup's close button + "click outside the box closes it",
        // before any popup is actually shown.
        POPUP_ORDER.forEach(id => {
            const popup = document.getElementById(id);
            if (!popup) return; // not rendered for this user

            const closeBtn = popup.querySelector(".close-btn");
            if (closeBtn) {
                closeBtn.onclick = () => closePopup(popup);
            }

            window.addEventListener('click', (e) => {
                if (e.target === popup) {
                    closePopup(popup);
                }
            });
        });

        // Start the queue after the same short delay as before.
        setTimeout(showNextPopup, 1000);

        // ------------------------------------------------------------
        // SEND STATS POPUP — plain-JS tab switching (only matters for
        // Admin with more than one Manager's team). No Bootstrap/jQuery
        // needed here, matches the plain-CSS style this file already uses.
        // ------------------------------------------------------------
        document.querySelectorAll('#sendStatsPopup .sst-tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const targetId = this.getAttribute('data-sst-target');

                document.querySelectorAll('#sendStatsPopup .sst-tab-btn').forEach(b => b.classList
                    .remove('active'));
                document.querySelectorAll('#sendStatsPopup .sst-pane').forEach(p => p.classList
                    .remove('active'));

                this.classList.add('active');
                document.getElementById(targetId).classList.add('active');
            });
        });

        // ---- Image lightbox (for update popup screenshots) ----
        let lightboxImages = [];
        let currentIndex = 0;

        $(document).on('click', '#updatePopup .table-img', function() {
            const container = $(this).closest('.table-img-container');
            lightboxImages = container.find('.table-img').map(function() {
                return $(this).attr('src');
            }).get();

            currentIndex = container.find('.table-img').index(this);
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
            $('#imgLightbox').addClass('open');
        });

        $('#updatePopup .next').on('click', function(e) {
            e.stopPropagation();
            currentIndex = (currentIndex + 1) % lightboxImages.length;
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
        });

        $('#updatePopup .prev').on('click', function(e) {
            e.stopPropagation();
            currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
        });

        $('#imgLightbox, .img-lightbox-close').on('click', function() {
            $('#imgLightbox').removeClass('open');
        });

        $('#imgLightboxPic').on('click', function(e) {
            e.stopPropagation();
        });

        $(document).on('keydown', function(e) {
            if (!$('#imgLightbox').hasClass('open')) return;

            if (e.key === 'ArrowRight') {
                currentIndex = (currentIndex + 1) % lightboxImages.length;
            } else if (e.key === 'ArrowLeft') {
                currentIndex = (currentIndex - 1 + lightboxImages.length) % lightboxImages.length;
            } else if (e.key === 'Escape') {
                $('#imgLightbox').removeClass('open');
                return;
            }

            $('#imgLightboxPic').attr('src', lightboxImages[currentIndex]);
        });
    })();
</script>
