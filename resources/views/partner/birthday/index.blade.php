@extends('partner_master.master')
@section('title', 'Birthday Wishes')
@section('content')
@include('partner.birthday._styles')

    <div class="bw-page">

        <div class="bw-hero">
            <div>
                <div class="bw-eyebrow">Birthday Wishes</div>
                <h1>Celebrate your people 🎉</h1>
                <p>Send birthday wishes by email and WhatsApp to client HRs and franchise partners. Missed wishes stay
                    visible for {{ $window }} days.</p>
            </div>
            <div class="bw-hero-actions">
                <a class="bw-btn bw-btn-white" href="{{ route('birthday.hr') }}">＋ Add HR Contact</a>
                <button type="button" class="bw-btn bw-btn-glass" onclick="location.reload()">⟳ Refresh</button>
            </div>
        </div>

        <div class="bw-stats">

            <div class="bw-tile" style="--c:#6366f1;--c2:#4338ca">
                <div>
                    <div class="lbl">Today</div>
                    <div class="num">{{ $stats['today'] }}</div>
                </div>
                <div class="ico">🎂</div>
            </div>

            <div class="bw-tile" style="--c:#f43f5e;--c2:#e11d48">
                <div>
                    <div class="lbl">Missed</div>
                    <div class="num">{{ $stats['missed'] }}</div>
                </div>
                <div class="ico">⏰</div>
            </div>

            <div class="bw-tile" style="--c:#14b8a6;--c2:#0d9488">
                <div>
                    <div class="lbl">Wished (recent)</div>
                    <div class="num">{{ $stats['wished'] }}</div>
                </div>
                <div class="ico">✅</div>
            </div>

            <div class="bw-tile" style="--c:#f59e0b;--c2:#d97706">
                <div>
                    <div class="lbl">Next 7 days</div>
                    <div class="num">{{ $stats['upcoming'] }}</div>
                </div>
                <div class="ico">📅</div>
            </div>

        </div>

        <div class="bw-card">
            <div class="bw-card-head">
                <div class="bw-tabs" id="bwTabs">

                    <button type="button" class="bw-tab {{ $tab === 'today' ? 'active' : '' }}" data-tab="today">Today
                        <span class="cnt">{{ $todayRows->count() }}</span></button>

                    <button type="button" class="bw-tab {{ $tab === 'missed' ? 'active' : '' }}" data-tab="missed">Missed
                        <span class="cnt">{{ $missedRows->count() }}</span></button>

                    <button type="button" class="bw-tab {{ $tab === 'upcoming' ? 'active' : '' }}"
                        data-tab="upcoming">Upcoming <span class="cnt">{{ $upcomingRows->count() }}</span></button>

                    <button type="button" class="bw-tab {{ $tab === 'wished' ? 'active' : '' }}"
                        data-tab="wished">All Already Wished <span class="cnt">{{ $wishedRows->count() }}</span></button>

                </div>
                <input type="text" id="bwSearch" class="bw-search" placeholder="Search name, company, email…">
            </div>

            <div class="bw-panel" data-panel="today" style="{{ $tab === 'today' ? '' : 'display:none' }}">
                @include('partner.birthday._table', [
                    'rows' => $todayRows,
                    'mode' => 'today',
                    'focus' => $focus,
                ])</div>
            <div class="bw-panel" data-panel="missed" style="{{ $tab === 'missed' ? '' : 'display:none' }}">
                @include('partner.birthday._table', [
                    'rows' => $missedRows,
                    'mode' => 'missed',
                    'focus' => $focus,
                ])</div>
            <div class="bw-panel" data-panel="upcoming" style="{{ $tab === 'upcoming' ? '' : 'display:none' }}">
                @include('partner.birthday._table', [
                    'rows' => $upcomingRows,
                    'mode' => 'upcoming',
                    'focus' => $focus,
                ])</div>
            <div class="bw-panel" data-panel="wished" style="{{ $tab === 'wished' ? '' : 'display:none' }}">
                @include('partner.birthday._table', [
                    'rows' => $wishedRows,
                    'mode' => 'wished',
                    'focus' => $focus,
                ])</div>
        </div>
    </div>

    <div class="bw-toast" id="bwToast"></div>

    <script>
        (function() {
            var SEND_URL = "{{ route('birthday.send') }}";
            var TOKEN = "{{ csrf_token() }}";
            var toastEl = document.getElementById('bwToast');
            var toastTimer = null;

            function toast(msg, ok) {
                toastEl.textContent = msg;
                toastEl.className = 'bw-toast show ' + (ok ? 'ok' : 'err');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(function() {
                    toastEl.className = 'bw-toast';
                }, 4500);
            }

            // Tabs
            var tabs = document.querySelectorAll('#bwTabs .bw-tab');
            var panels = document.querySelectorAll('.bw-panel');

            function openTab(name) {
                tabs.forEach(function(t) {
                    t.classList.toggle('active', t.getAttribute('data-tab') === name);
                });
                panels.forEach(function(p) {
                    p.style.display = p.getAttribute('data-panel') === name ? '' : 'none';
                });
            }

            tabs.forEach(function(t) {
                t.addEventListener('click', function() {
                    openTab(t.getAttribute('data-tab'));
                });
            });

            // Search
            document.getElementById('bwSearch').addEventListener('input', function() {
                var q = this.value.toLowerCase().trim();
                document.querySelectorAll('.bw-table tbody tr').forEach(function(tr) {
                    var hay = tr.getAttribute('data-search') || '';
                    tr.style.display = (q === '' || hay.indexOf(q) !== -1) ? '' : 'none';
                });
            });

            // Scroll to focused row (coming from popup link)
            var focused = document.querySelector('.bw-table tr.bw-focus');
            if (focused) {
                setTimeout(function() {
                    focused.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }, 250);
            }

            // Send wishes
            document.querySelectorAll('.bw-send').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    var name = btn.getAttribute('data-name');
                    var resend = btn.getAttribute('data-wished') === '1';

                    if (resend && !confirm(name + ' was already wished. Send again?')) {
                        return;
                    }

                    var label = btn.textContent;
                    btn.disabled = true;
                    btn.textContent = 'Sending…';

                    fetch(SEND_URL, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': TOKEN
                            },
                            body: JSON.stringify({
                                type: btn.getAttribute('data-type'),
                                id: btn.getAttribute('data-id'),
                                date: btn.getAttribute('data-date'),
                                resend: resend ? 1 : 0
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
                            toast(res.data.message || (res.ok ? 'Done' : 'Failed'), res.ok);
                            if (res.ok) {
                                setTimeout(function() {
                                    location.href =
                                        "{{ route('birthday.index') }}?tab=" +
                                        document.querySelector('#bwTabs .active')
                                        .getAttribute('data-tab');
                                }, 1300);
                            } else {
                                btn.disabled = false;
                                btn.textContent = label;
                            }
                        })
                        .catch(function() {
                            toast('Network error. Please try again.', false);
                            btn.disabled = false;
                            btn.textContent = label;
                        });
                });
            });
        })();
    </script>
@endsection
