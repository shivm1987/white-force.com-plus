@extends('master.master')
@section('title', 'Uploaded Resume List')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap">

    <style>
        table,
        tbody,
        th {
           font-size: 13px !important;
    font-weight: 600 !important;
    color: #252543;
    font-family: "Space Grotesk", sans-serif !important;
        }

        .daterangepicker td.active {
    background-color: #2b3eeb;
    border-color: transparent;
    color: #fff;
}

        /* ============================================================
           UPLOADED RESUME LIST  —  "op-" design system
        ============================================================ */
        .ur {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-navy: #083A5E;
            --op-slate: #5B6478;
            --op-radius: 16px;

            --ur-card: #ffffff;
            --ur-card-2: #F7F7FF;
            --ur-text: #2d305c;
            --ur-body: #5B6478;
            --ur-border: #E8E8FA;
            --ur-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --ur-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);

            padding-top: 1.5rem;
            color: var(--ur-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }
        .ur, .ur * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .ur h1, .ur h2, .ur h3, .ur h4, .ur h5, .ur h6, .ur strong, .ur b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--ur-text);
        }

        @keyframes urFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .ur-anim { opacity: 0; animation: urFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .ur-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 26px 30px; margin-bottom: 22px;
            display: flex; align-items: center; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }
        .ur-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .ur-hero-ic {
            position: relative; z-index: 2;
            width: 54px; height: 54px; border-radius: 15px; flex-shrink: 0;
            background: rgba(255,255,255,.18); border: 1.5px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center; font-size: 22px; color: #fff;
        }
        .ur-hero-txt { position: relative; z-index: 2; }
        .ur-hero h4 { color: #fff; margin: 0 0 3px; font-size: 22px; }
        .ur-hero p { color: rgba(255,255,255,.85); margin: 0; font-size: 13px; }

        /* ---------- stat tiles ---------- */
        .ur-stats {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; margin-bottom: 22px;
        }
        .ur-stat {
            background: var(--ur-card); border: 1px solid var(--ur-border); border-radius: var(--op-radius);
            box-shadow: var(--ur-shadow); padding: 18px 18px; display: flex; align-items: center; gap: 13px;
            transition: .25s;
        }
        .ur-stat:hover { transform: translateY(-3px); box-shadow: var(--ur-shadow-lg); }
        .ur-stat-ic {
            width: 44px; height: 44px; border-radius: 12px; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 17px; color: #fff;
        }
        .ur-stat.is-total .ur-stat-ic { background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2)); }
        .ur-stat.is-success .ur-stat-ic { background: linear-gradient(135deg, #1ea836, var(--op-teal)); }
        .ur-stat.is-pending .ur-stat-ic { background: linear-gradient(135deg, #d98f06, var(--op-amber)); }
        .ur-stat.is-failed .ur-stat-ic { background: linear-gradient(135deg, #e0233b, var(--op-danger)); }
        .ur-stat.is-edit .ur-stat-ic { background: linear-gradient(135deg, #414a5e, var(--op-slate)); }
        .ur-stat-label { font-size: 11.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: var(--ur-body); margin-bottom: 2px; }
        .ur-stat-num { font-family: "JetBrains Mono", monospace !important; font-size: 22px; font-weight: 700; color: var(--ur-text); line-height: 1.1; }
        @media (max-width: 1200px) { .ur-stats { grid-template-columns: repeat(3, 1fr); } }
        @media (max-width: 640px) { .ur-stats { grid-template-columns: repeat(2, 1fr); } }

        /* ---------- filter panel ---------- */
        .ur-filter {
            background: var(--ur-card); border: 1px solid var(--ur-border); border-radius: var(--op-radius);
            box-shadow: var(--ur-shadow); padding: 22px 24px; margin-bottom: 22px;
        }
        .ur-filter-title {
            display: flex; align-items: center; gap: 8px; font-size: 14.5px; font-weight: 600;
            color: var(--ur-text); margin-bottom: 16px;
        }
        .ur-filter-title i { color: var(--op-primary); }
        .ur-filter-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 16px; align-items: end; }
        .ur-filter-grid.ur-row2 { grid-template-columns: repeat(3, 1fr) auto auto; margin-top: 16px; }
        .ur-field label {
           display: flex;
    align-items: center;
    gap: 6px;
    color: #3b36d4;
    font-size: 11.5px;
    font-weight: 500;
    letter-spacing: 0.3px;
    margin-bottom: 7px;
        }
        .ur-field label i { color: var(--op-primary); font-size: 11px; }
        .ur-field .form-control, .ur-field select.form-control {
            height: 44px; border-radius: 10px; border: 1px solid var(--ur-border) !important;
            background: var(--ur-card-2) !important; color: var(--ur-text) !important; font-size: 13px !important;
            font-weight: 500 !important; width: 100%;
        }
        .ur-field .form-control::placeholder { color: var(--ur-body); opacity: .7; }
        .ur-field .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; outline: none; }

        .ur-check-chip {
            display: inline-flex; align-items: center; gap: 9px; height: 44px; padding: 0 16px;
            border: 1px solid var(--ur-border); border-radius: 10px; background: var(--ur-card-2);
            cursor: pointer; transition: .25s; font-size: 13px; font-weight: 500; color: var(--ur-body);
            white-space: nowrap;
        }
        .ur-check-chip input { width: 16px; height: 16px; accent-color: var(--op-primary); cursor: pointer; flex-shrink: 0; }
        .ur-check-chip.is-checked { background: rgba(63,62,237,.08); border-color: var(--op-primary); color: var(--op-primary); }
        .ur-check-chip i { font-size: 12px; }

        .ur-search-btn {
            height: 44px; padding: 0 26px; border: none; border-radius: 10px; color: #fff; font-weight: 600; font-size: 13.5px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 12px 20px -10px rgba(63,62,237,.7); transition: .25s; cursor: pointer;
        }
        .ur-search-btn:hover { transform: translateY(-2px); box-shadow: 0 16px 26px -10px rgba(63,62,237,.8); color: #fff; }

        .ur-reset-btn {
            height: 44px; padding: 0 22px; border-radius: 10px; font-weight: 600; font-size: 13.5px;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px; white-space: nowrap;
            background: var(--ur-card-2); color: var(--ur-body); border: 1px solid var(--ur-border);
            text-decoration: none; transition: .25s;
        }
        .ur-reset-btn:hover { background: #fff; color: var(--op-danger); border-color: var(--op-danger); text-decoration: none; }

        @media (max-width: 1200px) {
            .ur-filter-grid { grid-template-columns: repeat(3, 1fr); }
            .ur-filter-grid.ur-row2 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 640px) {
            .ur-filter-grid, .ur-filter-grid.ur-row2 { grid-template-columns: 1fr; }
        }

        /* ---------- results panel ---------- */
        .ur-panel {
            background: var(--ur-card); border: 1px solid var(--ur-border); border-radius: var(--op-radius);
            overflow: hidden; box-shadow: var(--ur-shadow);
        }
        .ur-panel-hd {
            padding: 16px 22px; display: flex; align-items: center; gap: 8px;
            background: linear-gradient(90deg, var(--ur-card-2), var(--ur-card));
            border-bottom: 1px solid var(--ur-border);
            font-family: "Space Grotesk", sans-serif; font-size: 14.5px; font-weight: 600; color: var(--ur-text);
        }
        .ur-panel-hd i { color: var(--op-primary); }

        /* graceful default styling for whatever table the searchResult partial renders */
        #searchResult table { width: 100%; border-collapse: collapse; }
        #searchResult table thead th {
           background: #2b2d3c !important;
    color: #ffffff !important;
    border-bottom: 1px solid var(--ur-border) !important;
    padding: 13px 10px !important;
    font-family: "Space Grotesk", sans-serif !important;
        }
        #searchResult table tbody td {
           padding: 11px 10px !important;
    border-bottom: 1px solid var(--ur-border) !important;
    color: #232338 !important;
    vertical-align: middle;
        }
        #searchResult table tbody tr:hover { background: rgba(63,62,237,.04); }

        @media (max-width: 991px) { .ur-panel-body { overflow-x: auto; } }
    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <div class="content-body ur">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="ur-hero ur-anim" style="animation-delay:.02s">
                <div class="ur-hero-ic"><i class="fa-solid fa-file-import"></i></div>
                <div class="ur-hero-txt">
                    <h4>Uploaded Resume List</h4>
                    <p>Track candidate resume imports — success, pending &amp; failed at a glance.</p>
                </div>
            </div>

            {{-- ===================== STAT TILES ===================== --}}
            <div class="ur-stats ur-anim" style="animation-delay:.05s">
                <div class="ur-stat is-total">
                    <div class="ur-stat-ic"><i class="fa-solid fa-layer-group"></i></div>
                    <div>
                        <div class="ur-stat-label">Total</div>
                        <div class="ur-stat-num"><span id="totalCount">{{ $all_resume_file->total() ?? 0 }}</span></div>
                    </div>
                </div>

                <div class="ur-stat is-success">
                    <div class="ur-stat-ic"><i class="fa-solid fa-circle-check"></i></div>
                    <div>
                        <div class="ur-stat-label">Success</div>
                        <div class="ur-stat-num"><span id="successCount">{{ $success_all_resume_file->total() ?? 0 }}</span></div>
                    </div>
                </div>

                <div class="ur-stat is-pending">
                    <div class="ur-stat-ic"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div>
                        <div class="ur-stat-label">Pending</div>
                        <div class="ur-stat-num"><span id="pendingCount">{{ $pending_all_resume_file->total() ?? 0 }}</span></div>
                    </div>
                </div>

                <div class="ur-stat is-failed">
                    <div class="ur-stat-ic"><i class="fa-solid fa-circle-xmark"></i></div>
                    <div>
                        <div class="ur-stat-label">Failed</div>
                        <div class="ur-stat-num"><span id="failedCount">{{ $failed_all_resume_file->total() ?? 0 }}</span></div>
                    </div>
                </div>

                <div class="ur-stat is-edit">
                    <div class="ur-stat-ic"><i class="fa-solid fa-pen-to-square"></i></div>
                    <div>
                        <div class="ur-stat-label">Edit Resume</div>
                        <div class="ur-stat-num"><span id="edit_resumes">{{ !empty($edit_resumes) ? $edit_resumes->total() : 0 }}</span></div>
                    </div>
                </div>
            </div>

            {{-- ===================== FILTER ===================== --}}
            <div class="ur-filter ur-anim" style="animation-delay:.09s">
                <div class="ur-filter-title"><i class="fa-solid fa-sliders"></i> Filter Resumes</div>
                <form id="enqForm">
                    <div class="ur-filter-grid">
                        <div class="ur-field">
                            <label for="date_search"><i class="fa-solid fa-calendar-days"></i> Created Date</label>
                            <input name="date_search" id="date_search" class="form-control datepicker" autocomplete="off" placeholder="Created Date Range">
                        </div>

                        <div class="ur-field">
                            <label for="status"><i class="fa-solid fa-circle-half-stroke"></i> Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="">All</option>
                                <option value="1" {{ !empty($input['status']) && $input['status'] == 1 ? 'selected' : '' }}>
                                    Success</option>
                                <option value="0" {{ isset($input['status']) && $input['status'] == 0 ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="2" {{ !empty($input['status']) && $input['status'] == 2 ? 'selected' : '' }}>
                                    Failed</option>
                                <option value="3" {{ !empty($input['status']) && $input['status'] == 3 ? 'selected' : '' }}>
                                    Send To Queue</option>
                            </select>
                        </div>

                        <div class="ur-field">
                            <label for="uploaded_by"><i class="fa-solid fa-user"></i> Uploaded By</label>
                            <select name="uploaded_by" id="uploaded_by" class="form-control">
                                @if (Auth::user()->role == 'admin')
                                    <option value="">All</option>
                                    @foreach ($users as $uploaded_by)
                                        <option value="{{ $uploaded_by->id }}">{{ $uploaded_by->name }}</option>
                                    @endforeach
                                @else
                                    @foreach ($users as $uploaded_by)
                                        <option value="{{ $uploaded_by->id }}">{{ $uploaded_by->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="ur-field">
                            <label for="edit_date"><i class="fa-solid fa-calendar-days"></i> Edited Date</label>
                            <input name="edit_date" id="edit_date" class="form-control datepicker" autocomplete="off" placeholder="Edited Date Range">
                        </div>

                        <div class="ur-field">
                            <label for="error_message"><i class="fa-solid fa-triangle-exclamation"></i> Error</label>
                            <select name="error_message" id="error_message" class="form-control">
                                <option value="">-select-</option>
                                <option value="Candidate already exists in database">Candidate already exists in database</option>
                                <option value="Name and/or Email and/or Mobile Number is missing">Name and/or Email and/or Mobile Number is missing</option>
                            </select>
                        </div>
                    </div>

                    <div class="ur-filter-grid ur-row2">
                        <div class="ur-field" style="justify-content:flex-end; display:flex; flex-direction:column;">
                            <label class="ur-check-chip" id="editedResumeChip" for="check2">
                                <input type="checkbox" class="form-check-input" id="check2" name="edited_resume" value="editResume">
                                <i class="fa-regular fa-pen-to-square"></i> Edited Resume
                            </label>
                        </div>
                        <div></div>
                        <div></div>
                        <div class="ur-field">
                            <button type="submit" class="ur-search-btn"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                        </div>
                        <div class="ur-field">
                            <a href="{{ url('candidate-master/uploaded_resume_list') }}" class="ur-reset-btn"><i class="fa-solid fa-rotate-left"></i> Reset</a>
                        </div>
                    </div>
                </form>
            </div>

            {{-- ===================== RESULTS ===================== --}}
            <div class="ur-panel ur-anim" style="animation-delay:.13s">
                <div class="ur-panel-hd"><i class="fa-solid fa-table-list"></i> Search Results</div>
                <div class="ur-panel-body">
                    <div id="searchResult">
                        @include('candidate-master.resume_parser.searchResult')
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function openDetails(candidate_id) {
            $.ajax({
                type: 'POST',
                url: "{{ url('candidate/details') }}",
                data: {
                    _token: "{{ csrf_token() }}",
                    candidate_id: candidate_id,
                    display_action_button: 1
                },
                success: function(response) {
                    $('#modal-section').html(response);
                    $('#rightModal').modal('show');
                }
            })
        }
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script>
        $('.datepicker').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        $('.datepicker').on('apply.daterangepicker', function(ev, picker) {
            $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
        });

        $('.datepicker').on('cancel.daterangepicker', function(ev, picker) {
            $(this).val('');
        });
    </script>

    <script>
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            $('#enqForm').on('submit', function(e) {
                e.preventDefault();
                $.ajax({
                    type: 'POST',
                    url: "{{ url('candidate-master/search-resumes') }}",
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response && typeof response === 'string') {
                            $('#searchResult').html(response);
                        } else {
                            console.error('Invalid response:', response);
                        }
                    },
                    error: function(error) {
                        console.error('Error:', error);
                    }
                });
            });

            var $editedResumeCheckbox = $('#check2');
            $editedResumeCheckbox.on('change', function() {
                $('#editedResumeChip').toggleClass('is-checked', this.checked);
            }).trigger('change');
        });
    </script>
@endsection