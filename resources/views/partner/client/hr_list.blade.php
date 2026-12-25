@extends('partner_master.master')
@section('title', 'HR List')
@section('content')

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap">

    <style>
        /* ============================================================
           HR LIST  —  "op-" design system (dual theme)
        ============================================================ */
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
        .hrl-hero-right { position: relative; z-index: 2; display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
        .hrl-count-chip {
            display: inline-flex; align-items: center; gap: 8px; height: 42px; padding: 0 18px;
            border-radius: 10px; font-weight: 700; font-size: 15px; font-family: "JetBrains Mono", monospace;
            background: rgba(255,255,255,.18); color: #fff; border: 1px solid rgba(255,255,255,.35);
        }
        .hrl-btn-white {
            display: inline-flex; align-items: center; gap: 8px; padding: 10px 18px;
            border-radius: 10px; font-weight: 600; font-size: 13.5px; background: #fff; color: var(--op-primary);
            border: none; transition: .25s; text-decoration: none; cursor: pointer;
        }
        .hrl-btn-white:hover { color: var(--op-primary); transform: translateY(-2px); box-shadow: 0 14px 24px -14px rgba(0,0,0,.4); }

        /* ---------- table panel ---------- */
        .hrl-panel {
            background: var(--hrl-card); border: 1px solid var(--hrl-border); border-radius: var(--op-radius);
            box-shadow: var(--hrl-shadow); overflow: hidden;
        }
        .hrl-table-scroll { overflow-x: auto; }
        .hrl-table { width: 100%; border-collapse: collapse; min-width: 880px; margin: 0 !important; }
        .hrl-table thead th {
            background: var(--hrl-card-2) !important; color: var(--hrl-text) !important;
            font-family: "Space Grotesk", sans-serif !important; font-size: 12px !important; font-weight: 600 !important;
            letter-spacing: .3px; text-transform: uppercase; padding: 14px 14px !important;
            border-bottom: 1px solid var(--hrl-border) !important; border-top: none !important; text-align: left;
        }
        .hrl-table tbody td {
            padding: 13px 14px !important; font-size: 13.5px !important; color: var(--hrl-body) !important;
            border-bottom: 1px solid var(--hrl-border) !important; border-top: none !important; vertical-align: middle;
        }
        .hrl-table tbody tr:last-child td { border-bottom: none !important; }
        .hrl-table tbody tr:nth-of-type(even) { background: var(--hrl-card-2); }
        .hrl-table tbody tr:hover { background: rgba(63,62,237,.06); }
        .hrl-table .sno { font-family: "JetBrains Mono", monospace; font-weight: 700; color: var(--hrl-body); }
        .hrl-table h6 { margin: 0; font-size: 13.5px; }

        .hrl-client-cell { display: flex; align-items: center; gap: 10px; }
        .hrl-client-cell img {
            width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 2px solid var(--hrl-border); flex-shrink: 0;
        }
        .hrl-client-cell span { font-weight: 600; color: var(--hrl-text); font-family: "Space Grotesk", sans-serif; font-size: 13.5px; }

        .hrl-dob { color: var(--op-primary) !important; font-weight: 600; }

        .hrl-action-group { display: inline-flex; align-items: center; gap: 8px; }
        .hrl-icon-btn {
            width: 32px; height: 32px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center;
            border: none; transition: .2s; text-decoration: none;
        }
        .hrl-icon-btn.is-edit { background: rgba(63,62,237,.1); color: var(--op-primary); }
        .hrl-icon-btn.is-edit:hover { background: var(--op-primary); color: #fff; transform: translateY(-2px); }
        .hrl-icon-btn.is-delete { background: rgba(255,76,97,.1); color: var(--op-danger); }
        .hrl-icon-btn.is-delete:hover { background: var(--op-danger); color: #fff; transform: translateY(-2px); }

        .hrl-empty-wrap {
            background: var(--hrl-card); border: 1px solid var(--hrl-border); border-radius: var(--op-radius);
            box-shadow: var(--hrl-shadow); padding: 10px;
        }
    </style>

    <div class="content-body hrl">
        <div class="container-fluid">

            {{-- ===================== HERO ===================== --}}
            <div class="hrl-hero hrl-anim" style="animation-delay:.02s">
                <div class="hrl-hero-left">
                    <div class="hrl-hero-ic"><i class="fa-solid fa-user-tie"></i></div>
                    <div>
                        <h4>HR List View</h4>
                        <p>All HR contacts across clients.</p>
                    </div>
                </div>
                <div class="hrl-hero-right">
                    <div class="hrl-count-chip"><i class="fa-solid fa-users"></i>{{ count($list)
                            }}</div>
                    <a href="{{ route('hr.create') }}" class="hrl-btn-white"><i class="fa-solid fa-plus"></i> Add HR</a>
                </div>
            </div>

            @if($list->count()==0)
                <div class="hrl-empty-wrap hrl-anim" style="animation-delay:.06s">
                    @include('master.404')
                </div>
            @else

                <div class="hrl-panel hrl-anim" style="animation-delay:.06s">
                    <div class="hrl-table-scroll">
                        <table class="hrl-table">
                            <thead>
                                <tr>
                                    <th>S.No.</th>
                                    <th>CLIENT NAME</th>
                                    <th>HR NAME</th>
                                    <th>EMAIL</th>
                                    <th>MOBILE</th>
                                    <th>DATE OF BIRTH</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($list as $key => $value)
                                <tr align="left">
                                    <td>
                                        <div>
                                            <h6 class="sno">{{ ++$key }}.</h6>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="hrl-client-cell">
                                            <img src="{{ $value->thumb() }}"
                                                class="rounded-circle" alt="">
                                            <span>{{ ucwords($value->clientName->name ?? '-') }}</span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <h6>{{ucwords($value->name) }}</h6>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <h6>{{ $value->email }}</h6>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <h6>{{ $value->mobile }}</h6>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <h6 class="hrl-dob">{{ modDate($value->dob, 'Y, d M') }}</h6>
                                        </div>
                                    </td>


                                    <td>
                                        <div class="hrl-action-group">

                                            <a href="{{ route('hr.edit',$value->id) }}"
                                                class="hrl-icon-btn is-edit">
                                                <i data-feather="edit-2"></i>
                                            </a>
                                            @if(Auth::user()->role == "admin")
                                            <a class="hrl-icon-btn is-delete"
                                                href="{{ route('hr.destroy',$value->id) }}" onclick='event.preventDefault();
                                                     document.getElementById("hr-delete-{{ $value->id }}").submit();'>
                                                <i data-feather="trash-2"></i>
                                            </a>

                                            <form id="hr-delete-{{ $value->id }}"
                                                action="{{ route('hr.destroy',$value->id) }}" method="POST"
                                                class="d-none">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection