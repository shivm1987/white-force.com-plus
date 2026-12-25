@extends('partner_master.master')
@section('title', 'Add HR')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.3.0/css/all.min.css"
        integrity="sha512-SzlrxWUlpfuzQ+pcUCosxcglQRNAq/DZjVsC0lE40xsADsfeQoEypE+enwcOiGjk/bSuGGKHEyjSoQ1zVisanQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&display=swap">

    <style>
        /* ============================================================
           ADD HR  —  "op-" design system (dual theme)
        ============================================================ */
        .c {
            color: black;
        }
        .hrl {
            --op-primary: #3F3EED;
            --op-primary-2: #6b6bff;
            --op-teal: #25c242;
            --op-amber: #F6A609;
            --op-danger: #FF4C61;
            --op-radius: 16px;

            --hrl-card: #ffffff;
            --hrl-card-2: #F7F7FF;
            --hrl-text: #2d305c;
            --hrl-body: #5B6478;
            --hrl-border: #E8E8FA;
            --hrl-shadow: 0 12px 34px -26px rgba(8, 58, 94, .55);
            --hrl-shadow-lg: 0 24px 50px -28px rgba(8, 58, 94, .55);

            padding-top: 1.5rem;
            color: var(--hrl-body);
            background:
                radial-gradient(circle at 1px 1px, rgba(63, 62, 237, .05) 1px, transparent 0) 0 0 / 26px 26px,
                #fbfbff;
        }
        html[data-theme="dark"] .hrl {
            --hrl-card: #151A24;
            --hrl-card-2: #1b2230;
            --hrl-text: #e8edf7;
            --hrl-body: #9aa6bb;
            --hrl-border: #2a3344;
            --hrl-shadow: 0 14px 40px -26px rgba(0, 0, 0, .7);
            --hrl-shadow-lg: 0 22px 50px -22px rgba(0, 0, 0, .75);
            background: radial-gradient(circle at 1px 1px, rgba(99, 102, 241, .06) 1px, transparent 0) 0 0 / 26px 26px, #0c0f17;
        }
        html[data-theme="dark"] .hrl .c { color: var(--hrl-text); }
        .hrl, .hrl * { box-sizing: border-box; font-family: "Poppins", sans-serif; }
        .hrl h1, .hrl h2, .hrl h3, .hrl h4, .hrl h5, .hrl h6, .hrl strong, .hrl b {
            font-family: "Space Grotesk", sans-serif !important;
            color: var(--hrl-text);
        }

        @keyframes hrlFade { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        .hrl-anim { opacity: 0; animation: hrlFade .5s cubic-bezier(.2,.7,.3,1) forwards; }

        /* ---------- hero ---------- */
        .hrl-hero {
            position: relative; overflow: hidden; border-radius: 20px;
            padding: 24px 28px; margin-bottom: 22px;
            display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            background:
                radial-gradient(120% 140% at 0% 0%, #5b5bff 0%, transparent 45%),
                radial-gradient(120% 160% at 100% 100%, #2018b8 0%, transparent 50%),
                linear-gradient(115deg, #2b2ad6 0%, #3F3EED 55%, #6a6aff 100%);
            box-shadow: 0 26px 50px -28px rgba(63, 62, 237, .8);
        }
        html[data-theme="dark"] .hrl-hero { box-shadow: none; }
        .hrl-hero::after {
            content: ""; position: absolute; inset: 0;
            background-image: radial-gradient(rgba(255,255,255,.10) 1px, transparent 1px);
            background-size: 16px 16px; opacity: .5; mix-blend-mode: overlay;
        }
        .hrl-hero-left { position: relative; z-index: 2; display: flex; align-items: center; gap: 14px; }
        .hrl-hero-ic {
            width: 50px; height: 50px; border-radius: 14px; flex-shrink: 0;
            background: rgba(255,255,255,.18); border: 1.5px solid rgba(255,255,255,.4);
            display: flex; align-items: center; justify-content: center; font-size: 20px; color: #fff;
        }
        .hrl-hero h4 { color: #fff; margin: 0 0 2px; font-size: 20px; }
        .hrl-hero p { color: rgba(255,255,255,.85); margin: 0; font-size: 12.5px; }
        .hrl-hero-actions { position: relative; z-index: 2; }
        .hrl-btn-white {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;
            border-radius: 10px; font-weight: 600; font-size: 13.5px; background: #fff; color: var(--op-primary);
            border: none; transition: .25s; text-decoration: none; cursor: pointer;
        }
        .hrl-btn-white:hover { color: var(--op-primary); transform: translateY(-2px); box-shadow: 0 14px 24px -14px rgba(0,0,0,.4); text-decoration: none; }

        /* ---------- form card ---------- */
        .hrl-form-card {
            background: var(--hrl-card); border: 1px solid var(--hrl-border); border-radius: var(--op-radius);
            box-shadow: var(--hrl-shadow); padding: 30px 34px; margin-bottom: 22px; width: 100%;
        }
        .hrl-field-row { display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 20px;
    flex-wrap: wrap;
    width: 45%; }
        .hrl-field-row > label {
           flex: 0 0 170px;
    font-size: 13px;
    font-weight: 600;
    padding-top: 11px;
    max-width: 115px;
        }
        .hrl-field-row > label small { display: block; font-weight: 400; color: var(--hrl-body); margin-top: 2px; }
        .hrl-field-row > .hrl-field-input { flex: 1 1 260px; max-width: 420px; }

        .hrl .form-control {
            height: 44px; border-radius: 10px; border: 1px solid var(--hrl-border) !important;
            background: var(--hrl-card-2) !important; color: var(--hrl-text) !important; font-size: 13.5px !important;
        }
        .hrl .form-control:focus { border-color: var(--op-primary) !important; box-shadow: 0 0 0 3px rgba(63,62,237,.15) !important; outline: none; }
        .hrl .form-control::placeholder { color: var(--hrl-body); opacity: .7; }

        /* validation error text (jquery-validate appends a <label class="error">) */
        .hrl label.error { color: var(--op-danger) !important; font-size: 12px; font-weight: 500; display: block; margin-top: 5px; flex: none; padding-top: 0; }

        .hrl-submit-row { margin-top: 8px; }
        .hrl-submit-btn {
            height: 46px; padding: 0 34px; border: none; border-radius: 11px; color: #fff; font-weight: 600; font-size: 14px;
            display: inline-flex; align-items: center; gap: 9px; width: 100%; justify-content: center;
            background: linear-gradient(135deg, var(--op-primary), var(--op-primary-2));
            box-shadow: 0 14px 24px -10px rgba(63,62,237,.7); transition: .25s; cursor: pointer;
        }
        .hrl-submit-btn:hover { transform: translateY(-2px); box-shadow: 0 18px 30px -10px rgba(63,62,237,.8); color: #fff; }

        @media (max-width: 767px) {
            .hrl-field-row { flex-direction: column; }
            .hrl-field-row > label { flex: none; padding-top: 0; }
        }
    </style>

    <div class="hrl" style="width: 89%;
    margin-left: 8%;
    background: transparent;
    margin-top: 4%;">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="hrl-hero hrl-anim" style="animation-delay:.02s">
                <div class="hrl-hero-left">
                    <div class="hrl-hero-ic"><i class="fa-solid fa-user-plus"></i></div>
                    <div>
                        <h4>Add HR</h4>
                        <p>Add a new HR contact for a client.</p>
                    </div>
                </div>
                <div class="hrl-hero-actions">
                    <a href="{{ url('https://white-force.com/plus/tutorial/#addhrdiv') }}" target="_blank" class="hrl-btn-white"><i class="fa-solid fa-circle-question"></i> Help</a>
                </div>
            </div>

            {{-- ===================== FORM ===================== --}}
            <div class="hrl-form-card hrl-anim" style="animation-delay:.06s">
                <div class="basic-form">
                    <form action="{{ route('hr.store') }}" method="post"
                        id="addHr" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap;  align-items: center;  justify-content: space-between;">
                        @csrf
                        <div class="hrl-field-row">
                            <label class="col-form-label c">Client Name</label>
                            <div class="hrl-field-input">
                                <select class="default-select form-control wide single-select"
                                    name="client_name" placeholder="Select client name">
                                    <option value="">Select Client</option>
                                    @foreach ($clients as $client)
                                        <option value="{{ $client->id }}">{{ ucwords($client->name) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="hrl-field-row">
                            <label class="col-form-label c">Name</label>
                            <div class="hrl-field-input">
                                <input type="text" class="form-control" placeholder="Hr Name" name="hr_name">
                            </div>
                        </div>

                        <div class="hrl-field-row">
                            <label class="col-form-label c">Email</label>
                            <div class="hrl-field-input">
                                <input type="text" class="form-control" placeholder="Hr Email"
                                    name="hr_email">
                            </div>
                        </div>

                        <div class="hrl-field-row">
                            <label class="col-form-label c">DOB <br> <small
                                    style="font-size: 8px;">(For Birthday mail)</small></label>
                            <div class="hrl-field-input">
                                <input type="date" class="form-control" placeholder="Hr Birthday"
                                    name="birthday">

                            </div>
                        </div>

                        <div class="hrl-field-row">
                            <label class="col-form-label c">Mobile</label>
                            <div class="hrl-field-input">
                                <input type="number" class="form-control" placeholder="Hr Mobile"
                                    name="hr_mobile">
                            </div>
                        </div>
                        <div class="hrl-field-row">
                            <label class="col-form-label c">Location</label>
                            <div class="hrl-field-input">
                                <input type="text" class="form-control" placeholder="Hr Location"
                                    name="hr_location">
                            </div>
                        </div>
                        <div class="hrl-field-row">
                            <label class="col-form-label c">Designation</label>
                            <div class="hrl-field-input">
                                <input type="text" class="form-control" placeholder="Hr Designation"
                                    name="hr_designation">
                            </div>
                        </div>
                        <div class="hrl-field-row hrl-submit-row">
                            <label class="col-form-label c"></label>
                            <div class="hrl-field-input">
                                <button class="hrl-submit-btn" type="submit"><i class="fa-solid fa-user-plus"></i> Add HR</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.3/dist/jquery.slim.min.js"></script>
    <script src="{{ url('assets') }}/vendor/jquery-validation/jquery.validate.min.js"></script>
    <script>
        // Form validation //
        $(document).ready(function($) {

            $("#addHr").validate({
                rules: {
                    client_name: 'required',
                    hr_name: 'required',
                    // birthday: 'required',
                    hr_mobile: 'required',
                    hr_location: 'required',
                    hr_email: {
                        required: true,
                        email: true,
                    },
                    hr_designation: 'required',

                },
                messages: {

                    client_name: '*Please enter client name',
                    hr_name: '*Please enter HR name',
                    //birthday: '*Please enter birthday',
                    hr_mobile: '*Please enter mobile number',
                    hr_location: '*Please enter location',
                    hr_email: {
                        required: '*Please enter email',
                        email: '*Please enter valid email',
                    },
                    hr_designation: '*Please select designation',
                },
                errorPlacement: function(error, element) {

                    error.insertAfter(element);

                },
                submitHandler: function(form) {
                    form.submit();
                }

            });
        });
    </script>
@endsection