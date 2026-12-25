<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap">

<style>
    /* ============================================================
       MY PROFILE (modal)  —  op- design system (light + dark)
       Scoped entirely under .mp-header / .mp-body / .mp-footer so
       nothing here leaks onto any other modal on the site that may
       reuse plain class names like .geeks / .pimg / .changeImg.
    ============================================================ */
    :root {
        --mp-primary: #3F3EED;
        --mp-primary-2: #6b6bff;
        --mp-danger: #FF4C61;
        --mp-success: #16b981;
        --mp-card: #ffffff;
        --mp-card-2: #f6f7fd;
        --mp-head: #1c1f2e;
        --mp-text: #2b2e3f;
        --mp-body: #6a7180;
        --mp-border: #ecedf6;
    }
    html[data-theme="dark"] {
        --mp-card: #151A24;
        --mp-card-2: #1b2230;
        --mp-head: #e8edf7;
        --mp-text: #e8edf7;
        --mp-body: #9aa6bb;
        --mp-border: #262c3c;
    }

    .mp-header, .mp-body, .mp-footer,
    .mp-header h1, .mp-header h2, .mp-header h3, .mp-header h4, .mp-header h5, .mp-header h6,
    .mp-body h1, .mp-body h2, .mp-body h3, .mp-body h4, .mp-body h5, .mp-body h6 {
        font-family: "Poppins", sans-serif;
    }
    .mp-header h3, .mp-info-val, .mp-section-lbl, .mp-field label {
        font-family: "Space Grotesk", sans-serif;
    }

    /* ---------- header ---------- */
    .mp-header.custom-modal-header {
        position: relative; overflow: hidden; border: none; border-radius: 0;
        padding: 26px 28px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
        background: radial-gradient(120% 160% at 100% 0%, #5b5bff 0%, transparent 50%), linear-gradient(115deg, #2b2ad6 0%, #3F3EED 60%, #6a6aff 100%);
    }
    .mp-header.custom-modal-header::after {
        content: ""; position: absolute; inset: 0;
        background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
        background-size: 16px 16px; opacity: .55; mix-blend-mode: overlay; pointer-events: none;
    }
    .mp-header-inner { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; }
    .mp-header-ic {
        width: 46px; height: 46px; border-radius: 13px; flex-shrink: 0; background: rgba(255,255,255,.18);
        border: 1.5px solid rgba(255,255,255,.35); display: flex; align-items: center; justify-content: center; font-size: 18px; color: #fff;
    }
    .mp-header h3 { color: #fff; margin: 0; font-size: 19px; font-weight: 600; }
    .mp-header small { color: rgba(255,255,255,.88); font-size: 12.5px; }
    .mp-close-btn {
        position: relative; z-index: 2; width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
        border: 1px solid rgba(255,255,255,.35); background: rgba(255,255,255,.14); color: #fff;
        font-size: 18px; line-height: 1; display: flex; align-items: center; justify-content: center;
        cursor: pointer; transition: .2s;
    }
    .mp-close-btn:hover { background: rgba(255,255,255,.28); transform: rotate(90deg); }

    /* ---------- body ---------- */
    .mp-body.custom-modal-body { padding: 20px clamp(18px, 4vw, 40px); background: var(--mp-card); color: var(--mp-body);margin-bottom: 0;
    padding-bottom: 0; }

    .mp-profile-top { display: flex; gap: 28px; align-items: center; flex-wrap: wrap; padding-bottom: 22px; margin-bottom: 22px; border-bottom: 1px solid var(--mp-border); }

    .mp-avatar { position: relative; width: 108px; height: 108px; flex-shrink: 0; border-radius: 50%;
        box-shadow: 0 0 0 4px var(--mp-card), 0 0 0 7px rgba(63,62,237,.18), 0 14px 28px -14px rgba(63,62,237,.5);
        overflow: hidden; background: var(--mp-card-2);
    }
    .mp-avatar .pimg { width: 100%; height: 100%; object-fit: cover; display: block; }
    .mp-avatar .mp-avatar-edit {
        position: absolute; inset: 0; margin: 0; display: flex; align-items: center; justify-content: center;
        background: rgba(28,31,46,.55); opacity: 0; transition: opacity .2s; color: #fff; font-size: 17px; text-decoration: none;
    }
    .mp-avatar:hover .mp-avatar-edit { opacity: 1; }
    .mp-avatar .mp-avatar-edit:hover { color: #fff; }

    .mp-info-list { flex: 1 1 260px;
    min-width: 220px;
    display: flex;
    flex-wrap: wrap;
    gap: 4px; }
    .mp-info-row { display: flex; align-items: center; gap: 12px; padding: 9px 0; border-bottom: 1px solid var(--mp-border);width: 45%; }
    .mp-info-row:last-child { border-bottom: none; }
    .mp-info-ic {
        width: 32px; height: 32px; border-radius: 9px; flex-shrink: 0; background: rgba(63,62,237,.1);
        color: var(--mp-primary); display: flex; align-items: center; justify-content: center; font-size: 13px;
    }
    .mp-info-lbl { display: block; font-size: 10.5px; font-weight: 600; color: var(--mp-body); text-transform: uppercase; letter-spacing: .4px; }
    .mp-info-val { display: block; font-size: 13.5px; font-weight: 600; color: var(--mp-head); margin-top: 1px; word-break: break-word; }

    .mp-section-lbl {
        font-size: 11px; font-weight: 700; color: var(--mp-primary); text-transform: uppercase; letter-spacing: .5px;
        margin: 0 0 16px; display: flex; align-items: center; gap: 8px;
    }
    .mp-section-lbl::after { content: ""; flex: 1; height: 1px; background: var(--mp-border); }

    .mp-field { margin-bottom: 16px; }
    .mp-field label { display: block; font-size: 12.5px; font-weight: 600; color: var(--mp-head); margin-bottom: 7px; }
    .mp-field label .req { color: var(--mp-danger); margin-left: 2px; }
    .mp-pass-wrap { position: relative; }
    .mp-input.form-control {
        width: 100%; border: 1px solid var(--mp-border) !important; border-radius: 11px !important; padding: 11px 44px 11px 15px !important;
        font-size: 13.5px !important; color: var(--mp-text) !important; background: var(--mp-card-2) !important;
        outline: none; transition: border-color .2s, box-shadow .2s; height: auto; font-family: "Poppins", sans-serif;
    }
    .mp-input.form-control:focus { border-color: var(--mp-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.12); }
    .mp-eye-btn {
        position: absolute; top: 50%; right: 6px; transform: translateY(-50%); width: 32px; height: 32px; border-radius: 8px;
        border: none; background: transparent; color: var(--mp-body); display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 13.5px; transition: .2s;
    }
    .mp-eye-btn:hover { background: var(--mp-border); color: var(--mp-primary); }

    .mp-error { display: block; color: var(--mp-danger); font-size: 11.5px; font-weight: 600; margin-top: 6px; }

    #validate-status { display: inline-flex; align-items: center; gap: 6px; font-size: 11.5px; font-weight: 600; margin-top: 7px; }
    #validate-status.mp-match { color: var(--mp-success); }
    #validate-status.mp-mismatch { color: var(--mp-danger); }

    /* ---------- footer ---------- */
    .mp-footer.modal-footer { border: none; padding: 18px clamp(18px, 4vw, 40px) 26px; background: var(--mp-card);padding-top: 0;
    padding-bottom: 0;
    margin-bottom: 15px; }
    .mp-submit-btn {
        width: 100%; border: none; border-radius: 12px; padding: 13px; font-size: 14px; font-weight: 700; cursor: pointer;
        background: linear-gradient(135deg, var(--mp-primary), var(--mp-primary-2)); color: #fff;
        box-shadow: 0 14px 26px -12px rgba(63,62,237,.75), inset 0 1px 0 rgba(255,255,255,.3);
        transition: transform .2s, filter .2s, opacity .2s;
    }
    .mp-submit-btn:hover:not(:disabled) { color: #fff; transform: translateY(-2px); filter: brightness(1.05); }
    .mp-submit-btn:disabled { opacity: .55; cursor: not-allowed; transform: none; }

    @media (max-width: 560px) {
        .mp-profile-top { flex-direction: column; align-items: flex-start; }
        .mp-info-list { width: 100%; }
    }
    .custom-modal-header {
    height: 106px !important;
}
</style>

<div class="modal-header custom-modal-header mp-header">
    <div class="mp-header-inner">
        <div class="mp-header-ic"><i class="fa-solid fa-user"></i></div>
        <div>
            <h3>My Profile</h3>
            <small>You can check your details</small>
        </div>
    </div>
    <button type="button" class="mp-close-btn" data-bs-dismiss="modal" aria-label="Close">&times;</button>
</div>

<div class="modal-body custom-modal-body mp-body" id="modal-body">

    <div class="mp-profile-top">
        <div class="geeks mp-avatar">
            <img class="pimg" src="{{ auth()->user()->avtar() }}" alt="Geeks Image">
            <a href="{{ url('edit-profile') }}" class="changeImg mp-avatar-edit" title="Edit Photo">
                <span class="fa fa-pencil"></span>
            </a>
        </div>

        <div class="mp-info-list">
            <div class="mp-info-row">
                <div class="mp-info-ic"><i class="fa-regular fa-user"></i></div>
                <div>
                    <span class="mp-info-lbl">Name</span>
                    <span class="mp-info-val">{{ auth()->user()->name }}</span>
                </div>
            </div>
            <div class="mp-info-row boxborder">
                <div class="mp-info-ic"><i class="fa-regular fa-envelope"></i></div>
                <div>
                    <span class="mp-info-lbl">Email</span>
                    <span class="mp-info-val">{{ auth()->user()->email }}</span>
                </div>
            </div>
            <div class="mp-info-row boxborder">
                <div class="mp-info-ic"><i class="fa-solid fa-phone"></i></div>
                <div>
                    <span class="mp-info-lbl">Phone</span>
                    <span class="mp-info-val">{{ auth()->user()->contact }}</span>
                </div>
            </div>
            <div class="mp-info-row boxborder">
                <div class="mp-info-ic"><i class="fa-solid fa-user-tag"></i></div>
                <div>
                    <span class="mp-info-lbl">Role</span>
                    <span class="mp-info-val">{{ ucwords(auth()->user()->role) }}</span>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ url('updatepassword', [$Details->id]) }}" autocomplete="off" method="post">
        @csrf

        <div class="mp-section-lbl">Change Password</div>

        {{-- <div class="mb-3 row">
            <label class="col-sm-4 col-form-label">Old Password
                <small style="color:red">*</small></label>
            <div class="col-sm-8">
                <input type="password" class="form-control" name="old_password" placeholder="Enter Old Password"
                    required>
            </div>
            @error('old_password')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div> --}}

        <div class="mp-field">
            <label>New Password <span class="req">*</span></label>
            <div class="mp-pass-wrap">
                <input type="text" style="-webkit-text-security: disc; text-security: disc;"
                    id="password1" minlength="8" class="form-control mp-input" name="new_password"
                    placeholder="Enter New Password" required autocomplete="off">
                <button type="button" class="mp-eye-btn" data-target="password1" aria-label="Show/Hide password">
                    <i class="fa fa-eye"></i>
                </button>
            </div>
            @error('new_password')
                <span class="mp-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="mp-field">
            <label>Confirm Password <span class="req">*</span></label>
            <div class="mp-pass-wrap">
                <input type="text" style="-webkit-text-security: disc; text-security: disc;"
                    id="password2" class="form-control mp-input" name="new_password_confirmation"
                    placeholder="Confirm New Password" required autocomplete="off">
                <button type="button" class="mp-eye-btn" data-target="password2" aria-label="Show/Hide password">
                    <i class="fa fa-eye"></i>
                </button>
            </div>
            <small id="validate-status"></small>
        </div>

        <button style="display: none" id="changePasswordBtn">change</button>

    </form>

</div>

<div class="modal-footer mp-footer">
    <button id="change-password" onclick="changePassword();" class="mp-submit-btn" type="button">
        <i class="fa fa-key me-1"></i> Change Password
    </button>
</div>

<script>
    $("#change-password").prop("disabled", true);

    function changePassword() {
        $('#changePasswordBtn').click();
    }

    $(document).ready(function() {
        $("#password2").keyup(validate);
        $("#password1").keyup(validate);

        // ---- own addition: show/hide toggle for the masked password fields ----
        // These fields use type="text" + -webkit-text-security (not type="password"),
        // so toggling visibility just flips that CSS property — validate()/
        // changePassword() below are untouched by this.
        $('.mp-eye-btn').on('click', function() {
            var targetId = $(this).data('target');
            var el = document.getElementById(targetId);
            var icon = $(this).find('i');
            var hidden = el.style.webkitTextSecurity !== 'none';
            el.style.webkitTextSecurity = hidden ? 'none' : 'disc';
            icon.toggleClass('fa-eye', !hidden).toggleClass('fa-eye-slash', hidden);
        });
    });

    function validate() {
        var password1 = $("#password1").val();
        var password2 = $("#password2").val();

        if (password2.length === 0) {
            $("#validate-status").html('').removeClass('mp-match mp-mismatch');
            $("#change-password").prop("disabled", true);
        } else if (password1 == password2) {
            $("#validate-status").html('<i class="fa fa-check-circle"></i> Password Matched')
                .removeClass('mp-mismatch').addClass('mp-match');
            $("#change-password").prop("disabled", false);
        } else {
            $("#validate-status").html('<i class="fa fa-times-circle"></i> Password Mismatched')
                .removeClass('mp-match').addClass('mp-mismatch');
            $("#change-password").prop("disabled", true);
        }
    }
</script>