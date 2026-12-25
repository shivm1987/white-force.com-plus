@extends('partner_master.master')
@section('title', 'Resume Upload')
@section('content')
    <style>
        .pru-wrap {
            --pru-primary: #3F3EED;
            --pru-teal: #0f8f78;
            --pru-amber: #b86e00;
            --pru-red: #d03050;
            --pru-card: #ffffff;
            --pru-soft: #f5f6fd;
            --pru-border: #e4e6f4;
            --pru-text: #1b1d3a;
            --pru-muted: #666b8a;
            --pru-shadow: 0 10px 30px rgba(40, 42, 120, .08);
            padding: 59px 00px 00px 80px;
            color: var(--pru-text);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
        }

        html[data-theme="dark"] .pru-wrap,
        [data-theme-version="dark"] .pru-wrap {
            --pru-primary: #8f8eff;
            --pru-teal: #3fcfb4;
            --pru-amber: #ffba4d;
            --pru-red: #ff7f98;
            --pru-card: #1c1f3a;
            --pru-soft: #252949;
            --pru-border: #343961;
            --pru-text: #eef0ff;
            --pru-muted: #a7acd0;
            --pru-shadow: 0 10px 30px rgba(0, 0, 0, .3);
        }

        .pru-wrap *,
        .pru-wrap *::before {
            box-sizing: border-box;
        }

        .pru-wrap [hidden] {
            display: none !important;
        }

        .pru-wrap h2,
        .pru-wrap h3 {
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 700;
            margin: 0;
            color: inherit;
        }

        .pru-wrap button {
            font-family: inherit;
            cursor: pointer;
        }

        .pru-wrap button:focus-visible,
        .pru-wrap input:focus-visible {
            outline: 3px solid #F6A609;
            outline-offset: 2px;
        }

        /* Hero */
        .pru-hero {
            position: relative;
            overflow: hidden;
            border-radius: 22px;
            padding: 30px 32px 74px;
            color: #fff;
            background: linear-gradient(120deg, #2a29b8 0%, #3F3EED 48%, #1f8fb5 100%);
        }

        .pru-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: .22;
            background-image: radial-gradient(#fff 1.2px, transparent 1.2px);
            background-size: 20px 20px;
            -webkit-mask-image: linear-gradient(100deg, transparent 45%, #000);
            mask-image: linear-gradient(100deg, transparent 45%, #000);
        }

        .pru-hero-in {
            position: relative;
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .pru-hero-ic {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            flex-shrink: 0;
            font-size: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #F6A609;
            color: #2b1d00;
        }

        .pru-hero h2 {
            font-size: 27px;
            line-height: 1.2;
            color: #fff;
        }

        .pru-hero p {
            margin: 5px 0 0;
            font-size: 14px;
            color: #e6e8ff;
            max-width: 620px;
        }

        /* Stats */
        .pru-stats {
            position: relative;
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin: -46px 20px 22px;
        }

        .pru-stat {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 17px 18px;
            border-radius: 18px;
            background: var(--pru-card);
            border: 1px solid var(--pru-border);
            box-shadow: var(--pru-shadow);
        }

        .pru-ic {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: #fff;
        }

        .pru-g-indigo {
            background: linear-gradient(135deg, #3F3EED, #6f6eff);
        }

        .pru-g-teal {
            background: linear-gradient(135deg, #0f8f78, #2bbf9f);
        }

        .pru-g-amber {
            background: linear-gradient(135deg, #e08a00, #F6A609);
        }

        .pru-g-red {
            background: linear-gradient(135deg, #c22548, #ee5f7c);
        }

        .pru-stat b {
            display: block;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 26px;
            line-height: 1.1;
            font-variant-numeric: tabular-nums;
        }

        .pru-stat span {
            font-size: 13px;
            color: var(--pru-muted);
        }

        /* Cards */
        .pru-main {
            display: grid;
            grid-template-columns: minmax(0, 390px) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }

        .pru-card {
            background: var(--pru-card);
            border: 1px solid var(--pru-border);
            border-radius: 20px;
            box-shadow: var(--pru-shadow);
        }

        .pru-up {
            padding: 22px;
        }

        .pru-card h3 {
            font-size: 17px;
        }

        .pru-help {
            margin: 4px 0 14px;
            font-size: 13px;
            color: var(--pru-muted);
        }

        .pru-srcs {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 9px;
            margin: 0 0 22px;
            padding: 0;
            border: 0;
        }

        .pru-src {
            position: relative;
            margin: 0;
            grid-column: span 2;
        }

        .pru-src:nth-child(-n+2) {
            grid-column: span 3;
        }

        .pru-src input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            margin: 0;
            cursor: pointer;
        }

        .pru-src span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 6px;
            border-radius: 12px;
            border: 1.5px solid var(--pru-border);
            background: var(--pru-soft);
            font-weight: 500;
            font-size: 13.5px;
        }

        .pru-src input:hover+span {
            border-color: var(--pru-primary);
        }

        .pru-src input:checked+span {
            background: #3F3EED;
            border-color: #3F3EED;
            color: #fff;
        }

        .pru-src input:focus-visible+span {
            outline: 3px solid #F6A609;
            outline-offset: 2px;
        }

        .pru-drop {
            position: relative;
            display: block;
            margin: 0;
            padding: 32px 18px 26px;
            text-align: center;
            border-radius: 18px;
            border: 2px dashed #9b9af7;
            background: var(--pru-soft);
            transition: border-color .2s, background .2s;
        }

        .pru-drop:hover,
        .pru-drop.is-over {
            border-color: #3F3EED;
            background: rgba(63, 62, 237, .1);
        }

        .pru-drop input {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            font-size: 0;
        }

        .pru-drop:focus-within {
            outline: 3px solid #F6A609;
            outline-offset: 2px;
        }

        .pru-drop .pru-ic {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            font-size: 25px;
            margin: 0 auto 14px;
            transition: transform .2s;
        }

        .pru-drop.is-over .pru-ic {
            transform: translateY(-6px);
        }

        .pru-drop strong {
            display: block;
            font-size: 15.5px;
            font-weight: 600;
        }

        .pru-drop small {
            display: block;
            margin-top: 4px;
            font-size: 12.5px;
            color: var(--pru-muted);
        }

        /* Results */
        .pru-res-h {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 20px 22px 16px;
        }

        .pru-bar {
            height: 5px;
            background: var(--pru-soft);
            overflow: hidden;
        }

        .pru-bar i {
            display: block;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #3F3EED, #2bbf9f);
            transition: width .4s;
        }

        .pru-empty {
            padding: 58px 24px 64px;
            text-align: center;
            color: var(--pru-muted);
        }

        .pru-empty i {
            font-size: 38px;
            color: #9b9af7;
            margin-bottom: 14px;
        }

        .pru-empty strong {
            display: block;
            color: var(--pru-text);
            font-size: 15.5px;
            font-weight: 600;
        }

        .pru-row {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding: 15px 22px;
            border-top: 1px solid var(--pru-border);
        }

        .pru-av {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 600;
            font-size: 14px;
        }

        .pru-av.wait {
            background: var(--pru-soft);
            color: var(--pru-muted);
        }

        .pru-who {
            flex: 1 1 210px;
            min-width: 0;
        }

        .pru-who strong {
            display: block;
            font-weight: 600;
            font-size: 14.5px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pru-who span {
            display: block;
            font-size: 12.5px;
            color: var(--pru-muted);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .pru-who span.pru-err {
            color: var(--pru-red);
            white-space: normal;
        }

        .pru-pct {
            width: 92px;
            font-size: 12px;
            color: var(--pru-muted);
        }

        .pru-pct div {
            height: 6px;
            border-radius: 6px;
            background: var(--pru-border);
            margin-top: 5px;
            overflow: hidden;
        }

        .pru-pct i {
            display: block;
            height: 100%;
            border-radius: 6px;
            background: #2bbf9f;
        }

        .pru-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .pru-t-ok {
            background: rgba(31, 158, 134, .14);
            color: var(--pru-teal);
        }

        .pru-t-dup {
            background: rgba(246, 166, 9, .16);
            color: var(--pru-amber);
        }

        .pru-t-bad {
            background: rgba(208, 48, 80, .12);
            color: var(--pru-red);
        }

        .pru-t-run {
            background: rgba(63, 62, 237, .12);
            color: var(--pru-primary);
        }

        .pru-t-wait {
            background: var(--pru-soft);
            color: var(--pru-muted);
        }

        .pru-btn {
            border: 1.5px solid var(--pru-border);
            background: var(--pru-card);
            color: var(--pru-text);
            border-radius: 11px;
            padding: 8px 14px;
            font-size: 13px;
            font-weight: 500;
            min-height: 38px;
        }

        .pru-btn:hover {
            border-color: var(--pru-primary);
            color: var(--pru-primary);
        }

        .pru-btn.solid {
            background: #3F3EED;
            border-color: #3F3EED;
            color: #fff;
        }

        .pru-btn.solid:hover {
            background: #2a29b8;
        }

        .pru-fix {
            flex: 1 1 100%;
            display: flex;
            gap: 8px;
            padding-left: 58px;
            flex-wrap: wrap;
        }

        .pru-fix input {
            flex: 0 1 230px;
            min-width: 0;
            height: 40px;
            padding: 0 13px;
            border-radius: 11px;
            border: 1.5px solid var(--pru-border);
            background: var(--pru-soft);
            color: var(--pru-text);
            font: inherit;
        }

        /* Details modal */
        .pru-modal {
            position: fixed;
            inset: 0;
            z-index: 10500;
            display: flex;
            justify-content: flex-end;
            background: rgba(14, 15, 45, .6);
        }

        .pru-panel {
            width: min(660px, 100%);
            height: 100%;
            overflow-y: auto;
            background: var(--pru-card);
        }

        .pru-ph {
            position: sticky;
            top: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 24px;
            color: #fff;
            background: linear-gradient(120deg, #2a29b8, #3F3EED 60%, #1f8fb5);
        }

        .pru-ph .pru-av {
            background: #F6A609;
            color: #2b1d00;
        }

        .pru-ph h3 {
            font-size: 18px;
            color: #fff;
            overflow-wrap: anywhere;
        }

        .pru-ph span {
            font-size: 13px;
            color: #e6e8ff;
        }

        .pru-x {
            margin-left: auto;
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            border: 0;
            border-radius: 12px;
            font-size: 17px;
            background: rgba(255, 255, 255, .18);
            color: #fff;
        }

        .pru-pb {
            padding: 6px 24px 30px;
        }

        .pru-pb h4 {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 700;
            margin: 24px 0 10px;
            color: var(--pru-primary);
        }

        .pru-dl {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 22px;
            margin: 0;
        }

        .pru-dl div {
            padding: 9px 0;
            border-bottom: 1px solid var(--pru-border);
        }

        .pru-dl div.wide {
            grid-column: 1 / -1;
        }

        .pru-dl dt {
            font-size: 12px;
            font-weight: 400;
            color: var(--pru-muted);
        }

        .pru-dl dd {
            margin: 1px 0 0;
            font-weight: 500;
            overflow-wrap: anywhere;
        }

        .pru-dl dd.none {
            font-weight: 400;
            color: var(--pru-muted);
        }

        .pru-li {
            padding: 11px 14px;
            border-radius: 12px;
            background: var(--pru-soft);
            margin-bottom: 8px;
        }

        .pru-li b {
            display: block;
            font-weight: 600;
        }

        .pru-li span {
            font-size: 13px;
            color: var(--pru-muted);
        }

        .pru-note {
            margin-top: 18px;
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 13px;
            background: rgba(246, 166, 9, .16);
            color: var(--pru-amber);
        }

        @media (max-width: 1100px) {
            .pru-main {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media (max-width: 860px) {
            .pru-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                margin: -46px 12px 20px;
            }
        }

        @media (max-width: 575px) {
            .pru-wrap {
                padding: 14px;
            }

            .pru-hero {
                padding: 22px 20px 66px;
            }

            .pru-hero-ic {
                display: none;
            }

            .pru-hero h2 {
                font-size: 22px;
            }

            .pru-stats {
                gap: 10px;
            }

            .pru-stat {
                padding: 13px;
                gap: 10px;
            }

            .pru-stat .pru-ic {
                width: 38px;
                height: 38px;
                font-size: 15px;
            }

            .pru-stat b {
                font-size: 21px;
            }

            .pru-row {
                padding: 14px 16px;
            }

            .pru-who {
                flex-basis: calc(100% - 60px);
            }

            .pru-fix {
                padding-left: 0;
            }

            .pru-dl {
                grid-template-columns: minmax(0, 1fr);
            }

            .pru-pb,
            .pru-ph {
                padding-left: 18px;
                padding-right: 18px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .pru-wrap * {
                transition: none !important;
                animation: none !important;
            }
        }
    </style>

    <div class="pru-wrap" id="pruApp">

        <div class="pru-hero">
            <div class="pru-hero-in">
                <div class="pru-hero-ic"><i class="fa-solid fa-file-arrow-up"></i></div>
                <div>
                    <h2>Resume Upload</h2>
                    <p>Upload resumes downloaded from Naukri, Apna or Shine. Each one is read and saved as a candidate
                        automatically.</p>
                </div>
            </div>
        </div>

        <div class="pru-stats">
            <div class="pru-stat">
                <div class="pru-ic pru-g-indigo"><i class="fa-solid fa-file-lines"></i></div>
                <div><b id="pruTotal">0</b><span>Resumes added</span></div>
            </div>
            <div class="pru-stat">
                <div class="pru-ic pru-g-teal"><i class="fa-solid fa-user-plus"></i></div>
                <div><b id="pruCreated">0</b><span>New candidates</span></div>
            </div>
            <div class="pru-stat">
                <div class="pru-ic pru-g-amber"><i class="fa-solid fa-user-check"></i></div>
                <div><b id="pruExisting">0</b><span>Already existed</span></div>
            </div>
            <div class="pru-stat">
                <div class="pru-ic pru-g-red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <div><b id="pruFailed">0</b><span>Need attention</span></div>
            </div>
        </div>

        <div class="pru-main">
            <div class="pru-card pru-up">
                <h3 id="pruSrcLabel">Where are these resumes from?</h3>
                <p class="pru-help">Auto reads the portal name from the file name.</p>
                <div class="pru-srcs" role="radiogroup" aria-labelledby="pruSrcLabel">
                    @foreach (['' => 'Auto', 'Naukri' => 'Naukri', 'Apna' => 'Apna', 'Shine' => 'Shine', 'Other' => 'Other'] as $value => $label)
                        <label class="pru-src">
                            <input type="radio" name="pru_source" value="{{ $value }}"
                                {{ $value === '' ? 'checked' : '' }}>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                <label class="pru-drop" id="pruDrop">
                    <input type="file" id="pruFiles" multiple accept=".pdf,.doc,.docx">
                    <div class="pru-ic pru-g-indigo"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                    <strong>Drop resumes here or click to choose</strong>
                    <small>PDF, DOC or DOCX, up to 10 MB each. You can select many files at once.</small>
                </label>
            </div>

            <div class="pru-card">
                <div class="pru-res-h">
                    <h3>Upload results</h3>
                    <span id="pruProgress" role="status" style="font-size:13px;color:var(--pru-muted)"></span>
                </div>
                <div class="pru-bar"><i id="pruBar"></i></div>
                <div id="pruList"></div>
                <div class="pru-empty" id="pruEmpty">
                    <i class="fa-regular fa-folder-open"></i>
                    <strong>No resumes uploaded yet</strong>
                    Saved candidates will appear here with the details found in each resume.
                </div>
            </div>
        </div>

        <div class="pru-modal" id="pruModal" hidden>
            <div class="pru-panel" role="dialog" aria-modal="true" aria-labelledby="pruMName">
                <div class="pru-ph">
                    <div class="pru-av" id="pruMAv"></div>
                    <div style="min-width:0">
                        <h3 id="pruMName"></h3><span id="pruMSub"></span>
                    </div>
                    <button type="button" class="pru-x" id="pruClose" aria-label="Close details"><i
                            class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="pru-pb" id="pruMBody"></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var STORE_URL = @json(route('partner.resume_upload.store'));
            var CSRF = @json(csrf_token());
            var PARALLEL = 2; // ek saath kitne resume parser ko jayenge
            var MAX_SIZE = 10 * 1024 * 1024;

            var items = [],
                running = 0,
                lastFocus = null;
            var $ = function(id) {
                return document.getElementById(id);
            };

            var GROUPS = [
                ['Personal', {
                    name: 'Name',
                    mobile: 'Mobile',
                    email: 'Email',
                    date_of_birth: 'Date of birth',
                    gender: 'Gender',
                    marital_status: 'Marital status',
                    languages: 'Languages'
                }],
                ['Work', {
                    current_title: 'Current title',
                    current_company: 'Current company',
                    last_company: 'Last company',
                    total_experience: 'Total experience',
                    total_relevent_experience: 'Relevant experience',
                    industry: 'Industry',
                    notice_period: 'Notice period',
                    current_salary: 'Current salary',
                    expected_salary: 'Expected salary',
                    last_ctc: 'Last CTC',
                    skills: 'Skills'
                }],
                ['Education', {
                    highest_qualification: 'Highest qualification',
                    highest_qualification_year: 'Passing year'
                }],
                ['Location', {
                    current_location: 'Current location',
                    preferred_location: 'Preferred location',
                    city: 'City',
                    state: 'State',
                    country: 'Country',
                    pin_code: 'PIN code',
                    address: 'Address'
                }]
            ];
            var WIDE = ['skills', 'address'];

            // Resume ka text kabhi HTML ki tarah nahi chalega, sirf text ki tarah dikhega
            function el(tag, cls, text) {
                var n = document.createElement(tag);
                if (cls) n.className = cls;
                if (text !== undefined && text !== null) n.textContent = text;
                return n;
            }

            function icon(cls) {
                var i = el('i', cls);
                i.setAttribute('aria-hidden', 'true');
                return i;
            }

            function initials(name) {
                return (name || '?').trim().split(/\s+/).slice(0, 2).map(function(w) {
                    return w.charAt(0);
                }).join('').toUpperCase();
            }

            function tag(cls, ic, text) {
                var t = el('span', 'pru-tag ' + cls);
                t.appendChild(icon(ic));
                t.appendChild(document.createTextNode(text));
                return t;
            }

            function button(text, cls, fn) {
                var b = el('button', 'pru-btn ' + (cls || ''), text);
                b.type = 'button';
                b.addEventListener('click', fn);
                return b;
            }

            function addFiles(list) {
                var source = document.querySelector('input[name="pru_source"]:checked').value;
                Array.prototype.forEach.call(list, function(file) {
                    var item = {
                        file: file,
                        source: source,
                        state: 'wait',
                        row: el('div', 'pru-row')
                    };
                    if (!/\.(pdf|docx?)$/i.test(file.name)) {
                        item.state = 'bad';
                        item.error = 'Only PDF, DOC and DOCX files are allowed.';
                        item.final = true;
                    } else if (file.size > MAX_SIZE) {
                        item.state = 'bad';
                        item.error = 'File is larger than 10 MB.';
                        item.final = true;
                    }
                    items.push(item);
                    $('pruList').appendChild(item.row);
                    draw(item);
                });
                next();
            }

            function next() {
                while (running < PARALLEL) {
                    var item = items.find(function(i) {
                        return i.state === 'wait';
                    });
                    if (!item) break;
                    send(item);
                }
                summary();
            }

            function send(item) {
                running++;
                item.state = 'run';
                draw(item);

                var fd = new FormData();
                fd.append('_token', CSRF);
                fd.append('resume', item.file);
                fd.append('source', item.source);
                if (item.mobile) fd.append('mobile', item.mobile);

                fetch(STORE_URL, {
                        method: 'POST',
                        body: fd,
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                    .then(function(res) {
                        return res.json().catch(function() {
                            return {};
                        }).then(function(data) {
                            if (res.status === 401 || res.status === 419) data = {
                                message: 'Your session has expired. Refresh the page and log in again.'
                            };
                            if (res.ok && data.status) {
                                item.state = data.mode === 'created' ? 'ok' : 'dup';
                                item.data = data;
                                return;
                            }
                            var first = data.errors ? data.errors[Object.keys(data.errors)[0]][0] :
                                null;
                            item.state = data.code === 'exists' ? 'other' : (data.code ===
                                'need_contact' ? 'contact' : 'bad');
                            item.name = data.name;
                            item.error = first || (res.status < 500 && data.message) ||
                                'Something went wrong on the server (' + res.status + ').';
                        });
                    })
                    .catch(function() {
                        item.state = 'bad';
                        item.error = 'Connection lost. Check your internet and retry.';
                    })
                    .then(function() {
                        running--;
                        draw(item);
                        next();
                    });
            }

            function retry(item) {
                item.state = 'wait';
                item.error = null;
                draw(item);
                next();
            }

            function draw(item) {
                var row = item.row,
                    d = item.data,
                    saved = item.state === 'ok' || item.state === 'dup';
                var name = saved ? d.fields.name : (item.name || item.file.name);
                row.textContent = '';

                var av = el('div', 'pru-av ' + ({
                    ok: 'pru-g-teal',
                    dup: 'pru-g-amber',
                    other: 'pru-g-amber',
                    bad: 'pru-g-red',
                    contact: 'pru-g-red',
                    run: 'pru-g-indigo'
                } [item.state] || 'wait'));
                if (saved) av.textContent = initials(name);
                else av.appendChild(icon(item.state === 'run' ? 'fa-solid fa-spinner fa-spin' :
                    'fa-solid fa-file-lines'));
                row.appendChild(av);

                var who = el('div', 'pru-who');
                who.appendChild(el('strong', '', name));
                if (saved) {
                    who.appendChild(el('span', '', [d.fields.mobile, d.fields.email].filter(Boolean).join(
                        '  |  ')));
                    who.appendChild(el('span', '', [d.fields.current_title, d.fields.current_company, d.fields
                        .total_experience
                    ].filter(Boolean).join(', ') || item.file.name));
                } else if (item.error) {
                    who.appendChild(el('span', 'pru-err', item.error));
                }
                row.appendChild(who);

                if (saved) {
                    var p = el('div', 'pru-pct', Math.round(d.percentage) + '% filled'),
                        bar = el('div'),
                        fill = el('i');
                    fill.style.width = d.percentage + '%';
                    bar.appendChild(fill);
                    p.appendChild(bar);
                    row.appendChild(p);
                }

                row.appendChild({
                    wait: function() {
                        return tag('pru-t-wait', 'fa-regular fa-clock', 'Waiting');
                    },
                    run: function() {
                        return tag('pru-t-run', 'fa-solid fa-wand-magic-sparkles', 'Reading resume');
                    },
                    ok: function() {
                        return tag('pru-t-ok', 'fa-solid fa-check', d.source === 'Other' ? 'Saved' :
                            'Saved from ' + d.source);
                    },
                    dup: function() {
                        return tag('pru-t-dup', 'fa-solid fa-user-check', d.new_fields.length ?
                            'Exists, ' + d.new_fields.length + ' blanks filled' : 'Already exists');
                    },
                    other: function() {
                        return tag('pru-t-dup', 'fa-solid fa-user-check', 'Already exists');
                    },
                    contact: function() {
                        return tag('pru-t-bad', 'fa-solid fa-phone-slash', 'Contact missing');
                    },
                    bad: function() {
                        return tag('pru-t-bad', 'fa-solid fa-xmark', 'Not saved');
                    }
                } [item.state]());

                if (saved) row.appendChild(button('View details', '', function() {
                    openDetails(item);
                }));
                if (item.state === 'bad' && !item.final) row.appendChild(button('Retry', '', function() {
                    retry(item);
                }));

                if (item.state === 'contact') {
                    var fix = el('form', 'pru-fix'),
                        input = el('input');
                    input.type = 'tel';
                    input.maxLength = 10;
                    input.placeholder = '10 digit mobile number';
                    input.setAttribute('aria-label', 'Mobile number for ' + name);
                    var save = el('button', 'pru-btn solid', 'Save candidate');
                    save.type = 'submit';
                    fix.appendChild(input);
                    fix.appendChild(save);
                    fix.addEventListener('submit', function(e) {
                        e.preventDefault();
                        if (!/^[6-9]\d{9}$/.test(input.value.trim())) {
                            row.querySelector('.pru-err').textContent =
                                'Enter a valid 10 digit mobile number.';
                            input.focus();
                            return;
                        }
                        item.mobile = input.value.trim();
                        retry(item);
                    });
                    row.appendChild(fix);
                }
            }

            function summary() {
                var c = {
                    ok: 0,
                    dup: 0,
                    other: 0,
                    bad: 0,
                    contact: 0,
                    wait: 0,
                    run: 0
                };
                items.forEach(function(i) {
                    c[i.state]++;
                });
                var left = c.wait + c.run,
                    done = items.length - left;
                $('pruTotal').textContent = items.length;
                $('pruCreated').textContent = c.ok;
                $('pruExisting').textContent = c.dup + c.other;
                $('pruFailed').textContent = c.bad + c.contact;
                $('pruEmpty').hidden = items.length > 0;
                $('pruBar').style.width = items.length ? (done / items.length * 100) + '%' : '0';
                $('pruProgress').textContent = !items.length ? '' : (left ? done + ' of ' + items.length +
                    ' done. Keep this page open.' : 'All ' + items.length + ' done');
            }

            function openDetails(item) {
                var d = item.data,
                    body = $('pruMBody');
                body.textContent = '';
                $('pruMAv').textContent = initials(d.fields.name);
                $('pruMName').textContent = d.fields.name;
                $('pruMSub').textContent = 'Candidate ID ' + d.candidate_id + ', ' + Math.round(d.percentage) +
                    '% filled';

                if (d.needs_review) body.appendChild(el('div', 'pru-note',
                    'This resume was hard to read. Please check the details before using them.'));

                GROUPS.forEach(function(g) {
                    body.appendChild(el('h4', '', g[0]));
                    var dl = el('dl', 'pru-dl');
                    Object.keys(g[1]).forEach(function(k) {
                        var box = el('div', WIDE.indexOf(k) > -1 ? 'wide' : ''),
                            v = d.fields[k];
                        box.appendChild(el('dt', '', g[1][k]));
                        box.appendChild(el('dd', v ? '' : 'none', v || 'Not in resume'));
                        dl.appendChild(box);
                    });
                    body.appendChild(dl);

                    var list = g[0] === 'Work' ? d.experience : (g[0] === 'Education' ? d.education : []);
                    list.forEach(function(x, i) {
                        var li = el('div', 'pru-li');
                        if (i === 0) li.style.marginTop = '14px';
                        var top = x.designation || x.title || x.degree || x.company_name || x
                            .company || '';
                        var sub = [x.company_name || x.company || x.institution || x.college || x
                            .university, x.duration || x.year
                        ].filter(function(s) {
                            return s && s !== top;
                        });
                        li.appendChild(el('b', '', top));
                        li.appendChild(el('span', '', sub.join(', ')));
                        body.appendChild(li);
                    });
                });

                lastFocus = document.activeElement;
                $('pruModal').hidden = false;
                document.body.style.overflow = 'hidden';
                $('pruModal').firstElementChild.scrollTop = 0;
                $('pruClose').focus();
            }

            function closeDetails() {
                $('pruModal').hidden = true;
                document.body.style.overflow = '';
                if (lastFocus) lastFocus.focus();
            }

            $('pruClose').addEventListener('click', closeDetails);
            $('pruModal').addEventListener('click', function(e) {
                if (e.target === this) closeDetails();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !$('pruModal').hidden) closeDetails();
            });

            $('pruFiles').addEventListener('change', function() {
                addFiles(this.files);
                this.value = '';
            });

            var drop = $('pruDrop');
            ['dragenter', 'dragover'].forEach(function(ev) {
                drop.addEventListener(ev, function(e) {
                    e.preventDefault();
                    drop.classList.add('is-over');
                });
            });
            ['dragleave', 'drop'].forEach(function(ev) {
                drop.addEventListener(ev, function(e) {
                    e.preventDefault();
                    drop.classList.remove('is-over');
                });
            });
            drop.addEventListener('drop', function(e) {
                addFiles(e.dataTransfer.files);
            });

            // Upload chalte waqt galti se page band na ho
            window.addEventListener('beforeunload', function(e) {
                if (items.some(function(i) {
                        return i.state === 'run' || i.state === 'wait';
                    })) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        });
    </script>
@endsection
