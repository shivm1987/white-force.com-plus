<style>
    .isc-modal {
        --op-primary: #3F3EED;
        --op-primary-2: #6b6bff;
        --op-teal: #33B89F;
        --op-danger: #FF4C61;
        --isc-card: #ffffff;
        --isc-card-2: #F7F7FF;
        --isc-text: #083A5E;
        --isc-body: #5A6574;
        --isc-border: #E8E8FA;
        --isc-shadow: 0 20px 50px -26px rgba(8, 58, 94, .4);
    }
    html[data-theme="dark"] .isc-modal {
        --isc-card: #151A24;
        --isc-card-2: #1b2230;
        --isc-text: #e8edf7;
        --isc-body: #9aa6bb;
        --isc-border: #262c3c;
        --isc-shadow: 0 20px 50px -26px rgba(0, 0, 0, .7);
    }
    .isc-modal, .isc-modal * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
    .isc-modal h1, .isc-modal h2, .isc-modal h3, .isc-modal h4, .isc-modal h5, .isc-modal h6 {
        font-family: "Space Grotesk", sans-serif !important; color: var(--isc-text); margin: 0;
    }

    /* ---------- header ---------- */
    .isc-header {
        position: relative; overflow: hidden;
        display: flex; align-items: center; justify-content: space-between; gap: 14px;
        padding: 20px 26px;
        background: radial-gradient(120% 160% at 0% 0%, #5b5bff 0%, transparent 45%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
    }
    .isc-header::after {
        content: ""; position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay; pointer-events: none;
    }
    .isc-header-l { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; }
    .isc-header-ic {
        width: 46px; height: 46px; border-radius: 14px; flex-shrink: 0;
        background: rgba(255,255,255,.16); border: 1.5px solid rgba(255,255,255,.35);
        display: flex; align-items: center; justify-content: center; font-size: 19px; color: #fff;
    }
    .isc-header h3 { color: #fff !important; margin: 0 0 3px; font-size: 18px; }
    .isc-header small { color: rgba(255,255,255,.82); font-size: 12.5px; }
    .isc-close {
        position: relative; z-index: 2;
        width: 38px; height: 38px; border-radius: 11px; flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.4); background: rgba(255,255,255,.16);
        color: #fff; cursor: pointer; display: grid; place-items: center; transition: .3s;
        backdrop-filter: blur(8px); font-size: 15px;
    }
    .isc-close:hover { background: var(--op-danger); border-color: var(--op-danger); transform: rotate(90deg); }

    /* ---------- body ---------- */
    .isc-body { background: var(--isc-card); padding: 30px 34px !important; }

    .isc-field { margin-bottom: 18px; }
    .isc-field label {
        font-size: 12.5px; font-weight: 600; color: var(--isc-body); margin-bottom: 7px; display: block;
    }
    .isc-field label .req { color: var(--op-danger); margin-left: 2px; }
    .isc-body .form-control {
        height: 44px; border-radius: 11px; border: 1px solid var(--isc-border) !important;
        background: var(--isc-card-2) !important; color: var(--isc-text) !important; font-size: 13.5px !important;
    }
    .isc-body .form-control:focus {
        border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; outline: none;
    }
    .isc-body select.form-control { cursor: pointer; }

    .isc-row-icon { display: flex; align-items: center; gap: 10px; }
    .isc-row-icon .isc-mini-ic {
        width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center; font-size: 15px; color: #fff;
        background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
    }
    .isc-time-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .isc-time-grid .isc-field { margin-bottom: 0; }

    label.error {
        color: var(--op-danger); font-size: 11.5px; font-weight: 500; margin-top: 5px; display: block;
    }

    /* ---------- footer ---------- */
    .isc-footer {
        background: var(--isc-card); border-top: 1px solid var(--isc-border);
        padding: 18px 26px !important;
    }
    .isc-schedule-btn {
        width: 100%; height: 48px; border: none; border-radius: 12px; color: #fff;
        font-weight: 600; font-size: 14.5px; letter-spacing: .3px; cursor: pointer;
        display: flex; align-items: center; justify-content: center; gap: 9px;
        background: linear-gradient(120deg, var(--op-primary) 0%, var(--op-primary-2) 100%);
        box-shadow: 0 14px 26px -14px rgba(63,62,237,.8); transition: .25s;
    }
    .isc-schedule-btn:hover { transform: translateY(-2px); box-shadow: 0 18px 32px -14px rgba(63,62,237,.85); color: #fff; }

    @media (max-width: 575px) {
        .isc-time-grid { grid-template-columns: 1fr; }
        .isc-body { padding: 22px 20px !important; }
    }


.modal.right.fade .modal-dialog {
    top: 50%;
    left: 54%;
    transform: translate(-50%, -50%);
}
.modal.right .modal-content {
    height: auto;
    border-radius: 20px;
}

</style>

<div class="isc-modal">

    {{-- ============ HEADER ============ --}}
    <div class="modal-header custom-modal-header isc-header" style="border:0;">
        <div class="isc-header-l">
            <div class="isc-header-ic"><i class="fa-solid fa-calendar-check"></i></div>
            <div>
                <h3>Interview Schedule</h3>
                <small>You can schedule interview by submitting the form below</small>
            </div>
        </div>
        <button type="button" class="isc-close" data-bs-dismiss="modal" data-dismiss="modal" title="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    {{-- ============ BODY ============ --}}
    <div class="modal-body custom-modal-body isc-body" id="modal-body">
        <form action="{{ url('set-interview') }}" method="post" id="setinterview">
            @csrf
            <input type="hidden" name="pipeline" value="{{ $pipeline }}">

            <div class="isc-field">
                <label>Interview Date<span class="req">*</span></label>
                <div class="isc-row-icon">
                    <span class="isc-mini-ic"><i class="fa-solid fa-calendar-days"></i></span>
                    <input type="date" class="form-control" name="interview_date"
                        value="{{ $interview_date ?? '' }}" placeholder="Interview Date"
                        min="{{ date('Y-m-d') }}" required>
                </div>
            </div>

            <div class="isc-time-grid" style="margin-bottom:18px;">
                <div class="isc-field">
                    <label>Time From<span class="req">*</span></label>
                    <select class="form-control" autocomplete="off" id="interview_time_from" name="interview_time_from" required
                        value="{{ $interview_time_from }}">
                        <option value="">Select Time</option>
                        <option>08.00 AM</option>
                        <option>08.30 AM</option>
                        <option>09.00 AM</option>
                        <option>09.30 AM</option>
                        <option>10.00 AM</option>
                        <option>10.30 AM</option>
                        <option>11.00 AM</option>
                        <option>11.30 AM</option>
                        <option>12.00 PM</option>
                        <option>12.30 PM</option>
                        <option>01.00 PM</option>
                        <option>01.30 PM</option>
                        <option>02.00 PM</option>
                        <option>02.30 PM</option>
                        <option>03.00 PM</option>
                        <option>03.30 PM</option>
                        <option>04.00 PM</option>
                        <option>04.30 PM</option>
                        <option>05.00 PM</option>
                        <option>05.30 PM</option>
                        <option>06.00 PM</option>
                        <option>06.30 PM</option>
                        <option>07.00 PM</option>
                        <option>07.30 PM</option>
                        <option>08.00 PM</option>
                        <option>08.30 PM</option>
                        <option>09.00 PM</option>
                        <option>09.30 PM</option>
                        <option>10.00 PM</option>
                        <option>10.30 PM</option>
                    </select>
                </div>

                <div class="isc-field">
                    <label>Time To<span class="req">*</span></label>
                    {{-- $interview_time_to --}}
                    <select class="form-control" autocomplete="off" id="interview_time_to" name="interview_time_to" required>
                        <option value="">Select Time</option>
                        <option>08.00 AM</option>
                        <option>08.30 AM</option>
                        <option>09.00 AM</option>
                        <option>09.30 AM</option>
                        <option>10.00 AM</option>
                        <option>10.30 AM</option>
                        <option>11.00 AM</option>
                        <option>11.30 AM</option>
                        <option>12.00 PM</option>
                        <option>12.30 PM</option>
                        <option>01.00 PM</option>
                        <option>01.30 PM</option>
                        <option>02.00 PM</option>
                        <option>02.30 PM</option>
                        <option>03.00 PM</option>
                        <option>03.30 PM</option>
                        <option>04.00 PM</option>
                        <option>04.30 PM</option>
                        <option>05.00 PM</option>
                        <option>05.30 PM</option>
                        <option>06.00 PM</option>
                        <option>06.30 PM</option>
                        <option>07.00 PM</option>
                        <option>07.30 PM</option>
                        <option>08.00 PM</option>
                        <option>08.30 PM</option>
                        <option>09.00 PM</option>
                        <option>09.30 PM</option>
                        <option>10.00 PM</option>
                        <option>10.30 PM</option>
                        <option>11.00 PM</option>
                        <option>11.30 PM</option>
                    </select>
                </div>
            </div>

            <div class="isc-field" style="margin-bottom:0;">
                <label>Venue / Place<span class="req">*</span></label>
                <div class="isc-row-icon">
                    <span class="isc-mini-ic"><i class="fa-solid fa-location-dot"></i></span>
                    <input type="text" class="form-control" name="interview_venue" placeholder="Enter Venue/Place"
                        value="{{ $venue }}" required>
                </div>
            </div>

            <!-- <div class="mb-3 row">
                <label class="col-sm-3 col-form-label"> Name </label>
                <div class="col-sm-9">
                    <input type="text" class="form-control" name="interviewer_name" placeholder="Enter Interviewer Name">
                </div>
            </div>
            <div class="mb-3 row">
                <label class="col-sm-3 col-form-label">
                    Email</label>
                <div class="col-sm-9">
                    <input type="email" class="form-control"
                        name="interviewer_email"placeholder="Enter Interviewer Email">
                </div>
            </div> -->

            {{-- <button style="display:none" id="scheduleInterviewBtn" type="submit"></button> --}}
        </form>
    </div>

    {{-- ============ FOOTER ============ --}}
    <div class="modal-footer isc-footer">
        <button class="isc-schedule-btn" onclick="scheduleInterviewSubmit()">
            <i class="fa-solid fa-paper-plane"></i> Schedule Interview
        </button>
    </div>
</div>

<script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
<script>
    $(function() {
        $('#interview_time_from').val("{{ $interview_time_from }}");
        $('#interview_time_to').val("{{ $interview_time_to }}");
        $("#setinterview").validate({
            rules: {
                interview_date: "required",
                interview_time_from: "required",
                interview_time_to: "required",
                interview_venue: "required",
            },
            messages: {
                interview_date: "Please select interview date",
                interview_time_from: "Please select interview time from",
                interview_time_to: "Please select interview time to",
                interview_venue: "Please enter interview venue",
            }
        });
    });
</script>