@extends('partner_master.master')
@section('title', 'Hr Add')
@section('content')
    @include('partner.birthday._styles')

    <style>
        .bw-modal {
            position: fixed;
            inset: 0;
            z-index: 9990;
            display: none;
            align-items: flex-start;
            justify-content: center;
            background: rgba(15, 23, 60, .55);
            backdrop-filter: blur(3px);
            padding: 3vh 16px;
            overflow: auto
        }

        .bw-modal.show {
            display: flex
        }


        .bw-modal-box {
            position: relative;
            width: min(90%, 100%);
            background: var(--bw-card);
            border-radius: 7px;
            overflow-y: auto;
            height: 93vh;
            padding: 0px 28px;
            box-shadow: 0 30px 70px -20px rgba(30, 27, 75, .7);
            animation: bwmIn .25s ease;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #16a34a var(--bw-card);
        }

        /* Chrome, Edge, Safari */
        .bw-modal-box::-webkit-scrollbar {
            width: 7px;
        }

        .bw-modal-box::-webkit-scrollbar-track {
            background: var(--bw-card);
            margin-block: 22px;
            border-radius: 10px;
        }

        .bw-modal-box::-webkit-scrollbar-thumb {
            background: #16a34a;
            border-radius: 10px;
            border: 2px solid var(--bw-card);
        }

        .bw-modal-box::-webkit-scrollbar-thumb:hover {
            background: #15803d;
        }

        @keyframes bwmIn {
            from {
                transform: translateY(16px);
                opacity: 0
            }

            to {
                transform: none;
                opacity: 1
            }
        }

        .bw-modal-x {
            position: absolute;
            right: 18px;
            top: 18px;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 50%;
            background: var(--bw-soft);
            color: var(--bw-ink);
            cursor: pointer;
            font-size: 15px;
            z-index: 99;
        }

        .bw-ss {
            position: relative
        }

        .bw-ss-list {
            display: none;
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 6px);
            max-height: 260px;
            overflow: auto;
            z-index: 60;
            background: var(--bw-card);
            border: 1px solid rgba(99, 102, 241, .25);
            border-radius: 14px;
            box-shadow: 0 18px 40px -12px rgba(30, 27, 75, .35);
            padding: 6px
        }

        .bw-ss.open .bw-ss-list {
            display: block
        }

        .bw-ss-item {
            padding: 9px 12px;
            border-radius: 10px;
            cursor: pointer;
            color: var(--bw-ink);
            font-size: 14px
        }

        .bw-ss-item:hover,
        .bw-ss-item.active {
            background: var(--bw-soft);
            color: #4338ca
        }

        .bw-ss-none {
            padding: 10px 12px;
            color: #94a3b8;
            font-size: 13px
        }
    </style>

    <div class="bw-page">

        <div class="bw-hero">
            <div>
                <div class="bw-eyebrow">Birthday Wishes</div>
                <h1>HR Contacts &amp; Dates of Birth</h1>
                <p>Add client HR contacts so their birthdays show up automatically, and fill in missing dates of birth for
                    franchise users.</p>
            </div>
            <div class="bw-hero-actions">
                <a class="bw-btn bw-btn-white" href="{{ route('birthday.index') }}">← Back to Wishes</a>
            </div>
        </div>

        @if (session('bw_success'))
            <div class="bw-alert bw-alert-ok">✓ {{ session('bw_success') }}</div>
        @endif

        <div class="bw-stats">
            <div class="bw-tile" style="--c:#6366f1;--c2:#4338ca">
                <div>
                    <div class="lbl">HR contacts</div>
                    <div class="num">{{ $stats['hr_total'] }}</div>
                </div>
                <div class="ico"><i class="fa-solid fa-user-group"></i></div>
            </div>
            <div class="bw-tile" style="--c:#14b8a6;--c2:#0d9488">
                <div>
                    <div class="lbl">HRs with DOB</div>
                    <div class="num">{{ $stats['hr_with_dob'] }}</div>
                </div>
                <div class="ico"><i class="fa-solid fa-cake-candles"></i></div>
            </div>
            <div class="bw-tile" style="--c:#f59e0b;--c2:#d97706">
                <div>
                    <div class="lbl">Franchise users</div>
                    <div class="num">{{ $stats['users_total'] }}</div>
                </div>
                <div class="ico"><i class="fa-solid fa-house"></i></div>
            </div>
            <div class="bw-tile" style="--c:#f43f5e;--c2:#e11d48">
                <div>
                    <div class="lbl">Users without DOB</div>
                    <div class="num">{{ $stats['users_no_dob'] }}</div>
                </div>
                <div class="ico">⚠️</div>
            </div>
        </div>

        {{-- Add HR --}}
        <div class="bw-card">
            <div class="bw-card-head">
                <div>
                    <h3>Add HR Contact</h3><small>Select the client and enter the HR's details.</small>
                </div>
            </div>
            <form method="POST" action="{{ route('birthday.hr.store') }}">
                @csrf
                <div class="bw-form-grid">
                    <div class="bw-field">
                        <label>Client *</label>
                        <div class="bw-ss" id="bwClientSS">
                            <input type="text" id="bwClientInput" placeholder="Type to search client…" autocomplete="off"
                                value="{{ optional($clients->firstWhere('id', old('client_id')))->name }}">
                            <input type="hidden" name="client_id" id="bwClientId" value="{{ old('client_id') }}">
                            <div class="bw-ss-list" id="bwClientList">
                                @foreach ($clients as $c)
                                    <div class="bw-ss-item" data-id="{{ $c->id }}" data-name="{{ trim($c->name) }}">
                                        {{ trim($c->name) }}</div>
                                @endforeach
                                <div class="bw-ss-none" style="display:none">No client found</div>
                            </div>
                        </div>
                        @error('client_id')
                            <div class="bw-err">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="bw-field">
                        <label>HR Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required maxlength="150">
                        @error('name')
                            <div class="bw-err">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="bw-field">
                        <label>Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="bw-err">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="bw-field">
                        <label>Mobile (WhatsApp)</label>
                        <input type="text" name="mobile" value="{{ old('mobile') }}" placeholder="10-digit number">
                        @error('mobile')
                            <div class="bw-err">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="bw-field">
                        <label>Date of Birth *</label>
                        <input type="date" name="dob" value="{{ old('dob') }}"
                            max="{{ now()->subDay()->toDateString() }}" required>
                        @error('dob')
                            <div class="bw-err">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="bw-field">
                        <label>Designation</label>
                        <input type="text" name="designation" value="{{ old('designation') }}" maxlength="150">
                    </div>
                    <div class="bw-field">
                        <label>Location</label>
                        <input type="text" name="location" value="{{ old('location') }}" maxlength="150">
                    </div>
                </div>
                <div style="margin-top:18px"><button type="submit" class="bw-btn bw-btn-primary">Save HR Contact</button>
                </div>
            </form>
        </div>

        {{-- Franchise users DOB --}}
        <div class="bw-card">
            <div class="bw-card-head">
                <div>
                    <h3>Franchise Users — Date of Birth</h3><small>Birthday wishes go to franchise-onrole users only after
                        their DOB is saved here.</small>
                </div>
                <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                    <input type="text" id="bwUserSearch" class="bw-search" placeholder="Search user…">
                    <button type="button" class="bw-btn bw-btn-primary" id="bwOpenHr">👥 View HR List
                        <span class="bw-badge"
                            style="background:rgba(255,255,255,.22);color:#fff">{{ $stats['hr_total'] }}</span>
                    </button>
                </div>
            </div>
            <div class="bw-table-wrap">
                <table class="bw-table" id="bwUserTable">
                    <thead>
                        <tr>
                            <th>S.No.</th>
                            <th>User</th>
                            <th>Email</th>
                            <th>Date of Birth</th>
                            <th style="text-align:right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($franchiseUsers as $u)
                            <tr data-search="{{ strtolower($u->name . ' ' . $u->email) }}">
                                <td>{{ $loop->iteration }}.</td>
                                <td>
                                    <div class="bw-person">
                                        <div class="bw-av">{{ strtoupper(mb_substr($u->name ?? '?', 0, 1)) }}</div>
                                        <div><b>{{ $u->name }}</b><span class="bw-sub">ID {{ $u->id }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $u->email ?: '—' }}</td>
                                <td><input type="date" class="bw-search bw-dob" value="{{ $u->dob }}"
                                        max="{{ now()->subDay()->toDateString() }}" style="min-width:0"></td>
                                <td style="text-align:right"><button type="button"
                                        class="bw-btn bw-btn-ghost bw-btn-sm bw-save-dob"
                                        data-id="{{ $u->id }}">Save</button></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="bw-empty">No franchise-onrole users found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- HR list --}}
        {{-- HR list (popup) --}}
        <div class="bw-modal" id="bwHrModal">
            <div class="bw-modal-box">
                <button type="button" class="bw-modal-x" id="bwCloseHr" aria-label="Close">✕</button>
                <div class="bw-card" style="box-shadow:none;margin:0;padding:0">
                    <div class="bw-card-head">
                        <div>
                            <h3>All HR Contacts</h3><small>{{ $hrs->total() }} records</small>
                        </div>
                        <form method="GET" style="display:flex;gap:8px;margin-right:44px">
                            <input type="hidden" name="hrlist" value="1">
                            <input type="text" name="q" value="{{ $q }}" class="bw-search"
                                placeholder="Search name, email, mobile…">
                            <button class="bw-btn bw-btn-primary bw-btn-sm" type="submit">Search</button>
                        </form>
                    </div>
                    <div class="bw-table-wrap">
                        <table class="bw-table">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>HR</th>
                                    <th>Client</th>
                                    <th>Contact</th>
                                    <th>DOB</th>
                                    <th>Status</th>
                                    <th style="text-align:right">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($hrs as $h)
                                    <tr>
                                        <td>{{ $hrs->firstItem() + $loop->index }}.</td>
                                        <td>
                                            <div class="bw-person">
                                                <div class="bw-av">{{ strtoupper(mb_substr($h->name ?? '?', 0, 1)) }}
                                                </div>
                                                <div><b>{{ $h->name }}</b><span
                                                        class="bw-sub">{{ $h->designation }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $h->client_name ?: '—' }}<div class="bw-sub">{{ $h->location }}</div>
                                        </td>
                                        <td>{{ $h->email }}<div class="bw-sub">{{ $h->mobile }}</div>
                                        </td>
                                        <td>
                                            <input type="date" class="bw-search bw-hr-dob"
                                                value="{{ $h->dob ? \Carbon\Carbon::parse($h->dob)->format('Y-m-d') : '' }}"
                                                max="{{ now()->subDay()->toDateString() }}" style="min-width:0">
                                        </td>
                                        <td><span
                                                class="bw-badge {{ $h->is_active ? 'bw-b-ok' : 'bw-b-bad' }}">{{ $h->is_active ? 'Active' : 'Inactive' }}</span>
                                        </td>
                                        <td style="text-align:right"><button type="button"
                                                class="bw-btn bw-btn-ghost bw-btn-sm bw-save-hr-dob"
                                                data-id="{{ $h->id }}">Save</button></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7">
                                            <div class="bw-empty">No HR contacts found.</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 14px; position: sticky; bottom: 0; background: white;
    padding: 12px 0;">
                        {{ $hrs->links() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="bw-toast" id="bwToast"></div>

    <script>
        (function() {
            var TOKEN = "{{ csrf_token() }}";
            var DOB_URL = "{{ route('birthday.user.dob') }}";
            var HR_DOB_URL = "{{ route('birthday.hr.dob') }}";
            var toastEl = document.getElementById('bwToast');
            var timer = null;

            // HR list popup
            var hrModal = document.getElementById('bwHrModal');

            function openHr() {
                hrModal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }

            function closeHr() {
                hrModal.classList.remove('show');
                document.body.style.overflow = '';
            }

            document.getElementById('bwOpenHr').addEventListener('click', openHr);
            document.getElementById('bwCloseHr').addEventListener('click', closeHr);
            hrModal.addEventListener('click', function(e) {
                if (e.target === hrModal) {
                    closeHr();
                }
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeHr();
                }
            });

            @if (request()->has('hrlist') || request()->has('page') || request()->filled('q'))
                openHr();
            @endif

            function toast(msg, ok) {
                toastEl.textContent = msg;
                toastEl.className = 'bw-toast show ' + (ok ? 'ok' : 'err');
                clearTimeout(timer);
                timer = setTimeout(function() {
                    toastEl.className = 'bw-toast';
                }, 3500);
            }

            document.getElementById('bwUserSearch').addEventListener('input', function() {
                var q = this.value.toLowerCase().trim();
                document.querySelectorAll('#bwUserTable tbody tr[data-search]').forEach(function(tr) {
                    tr.style.display = (q === '' || tr.getAttribute('data-search').indexOf(q) !== -1) ?
                        '' : 'none';
                });
            });

            document.querySelectorAll('.bw-save-dob').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var tr = btn.closest('tr');
                    var dob = tr.querySelector('.bw-dob').value;

                    if (!dob) {
                        toast('Please pick a date of birth first.', false);
                        return;
                    }

                    btn.disabled = true;
                    fetch(DOB_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': TOKEN
                            },
                            body: JSON.stringify({
                                user_id: btn.getAttribute('data-id'),
                                dob: dob
                            })
                        })
                        .then(function(r) {
                            return r.json().then(function(d) {
                                return {
                                    ok: r.ok,
                                    data: d
                                };
                            });
                        })
                        .then(function(res) {
                            var msg = res.data.message || (res.data.errors ? 'Invalid date.' :
                                'Failed');
                            toast(msg, res.ok && res.data.ok);
                            btn.disabled = false;
                        })
                        .catch(function() {
                            toast('Network error. Please try again.', false);
                            btn.disabled = false;
                        });
                });
            });

            // HR DOB save
            document.querySelectorAll('.bw-save-hr-dob').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var tr = btn.closest('tr');
                    var dob = tr.querySelector('.bw-hr-dob').value;

                    if (!dob) {
                        toast('Please pick a date of birth first.', false);
                        return;
                    }

                    btn.disabled = true;
                    fetch(HR_DOB_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': TOKEN
                            },
                            body: JSON.stringify({
                                hr_id: btn.getAttribute('data-id'),
                                dob: dob
                            })
                        })
                        .then(function(r) {
                            return r.json().then(function(d) {
                                return {
                                    ok: r.ok,
                                    data: d
                                };
                            });
                        })
                        .then(function(res) {
                            var msg = res.data.message || (res.data.errors ? 'Invalid date.' :
                                'Failed');
                            toast(msg, res.ok && res.data.ok);
                            btn.disabled = false;
                        })
                        .catch(function() {
                            toast('Network error. Please try again.', false);
                            btn.disabled = false;
                        });
                });
            });
        })();



        (function() {
            var box = document.getElementById('bwClientSS');
            var inp = document.getElementById('bwClientInput');
            var hid = document.getElementById('bwClientId');
            var list = document.getElementById('bwClientList');
            var none = list.querySelector('.bw-ss-none');
            var items = [].slice.call(list.querySelectorAll('.bw-ss-item'));
            var cur = -1;

            items.forEach(function(el, i) {
                el._i = i;
                el._n = el.getAttribute('data-name').toLowerCase();
            });

            function visible() {
                return items.filter(function(el) {
                    return el.style.display !== 'none';
                });
            }

            function setActive(idx) {
                var v = visible();
                items.forEach(function(el) {
                    el.classList.remove('active');
                });
                if (!v.length) {
                    cur = -1;
                    return;
                }
                cur = Math.max(0, Math.min(idx, v.length - 1));
                v[cur].classList.add('active');
                v[cur].scrollIntoView({
                    block: 'nearest'
                });
            }

            function render() {
                var q = inp.value.toLowerCase().trim();
                var hits = [];
                items.forEach(function(el) {
                    var pos = q === '' ? 0 : el._n.indexOf(q);
                    if (pos === -1) {
                        el.style.display = 'none';
                    } else {
                        el.style.display = '';
                        el._pos = pos;
                        hits.push(el);
                    }
                });
                // jo query se start ho wo top par, phir baaki original order me
                hits.sort(function(a, b) {
                    return ((a._pos === 0 ? 0 : 1) - (b._pos === 0 ? 0 : 1)) || (a._i - b._i);
                });
                hits.forEach(function(el) {
                    list.insertBefore(el, none);
                });
                none.style.display = hits.length ? 'none' : '';
                setActive(0);
            }

            function pick(el) {
                hid.value = el.getAttribute('data-id');
                inp.value = el.getAttribute('data-name');
                box.classList.remove('open');
            }

            inp.addEventListener('focus', function() {
                inp.select();
                render();
                box.classList.add('open');
            });
            inp.addEventListener('input', function() {
                hid.value = '';
                render();
                box.classList.add('open');
            });
            inp.addEventListener('keydown', function(e) {
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    box.classList.add('open');
                    setActive(cur + 1);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    setActive(cur - 1);
                } else if (e.key === 'Enter') {
                    var v = visible();
                    if (box.classList.contains('open') && v[cur]) {
                        e.preventDefault();
                        pick(v[cur]);
                    }
                } else if (e.key === 'Escape') {
                    box.classList.remove('open');
                }
            });
            list.addEventListener('mousedown', function(e) {
                var el = e.target.closest('.bw-ss-item');
                if (el) {
                    e.preventDefault();
                    pick(el);
                }
            });
            document.addEventListener('click', function(e) {
                if (!box.contains(e.target)) {
                    box.classList.remove('open');
                    if (!hid.value) {
                        inp.value = '';
                    }
                }
            });
            inp.closest('form').addEventListener('submit', function(e) {
                if (!hid.value) {
                    e.preventDefault();
                    inp.focus();
                }
            });
        })();
    </script>
@endsection
