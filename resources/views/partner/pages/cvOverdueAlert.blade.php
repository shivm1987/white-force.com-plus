{{-- ============ CV UPLOAD OVERDUE ALERT (Dashboard me include karo) ============ --}}
<div class="cva-card" id="cvaCard">
    <div class="cva-head">
        <div class="cva-head-left">
            <div class="cva-bell" id="cvaBell"><i class="fa-solid fa-bell"></i></div>
            <div>
                <div class="cva-eyebrow">CV Upload Alerts</div>
                <h4 class="cva-title" id="cvaTitle">Checking requirements...</h4>
                <div class="cva-sub" id="cvaSub">Franchises that have not uploaded a CV within the deadline.</div>
            </div>
        </div>
        <div class="cva-head-right">
            <div class="cva-count" id="cvaCount">0</div>
            <button type="button" class="cva-sound-btn" id="cvaSoundBtn" onclick="cvaToggleSound()">
                <i class="fa-solid fa-volume-xmark"></i> Enable Sound
            </button>
        </div>
    </div>

    <div class="cva-list" id="cvaList">
        <div class="cva-empty"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
    </div>
</div>

<style>
    .cva-card,
    .cva-card * {
        font-family: "Poppins", sans-serif;
        box-sizing: border-box;
    }

    .cva-card {
        background: #fff;
        border: 1px solid #E8E8FA;
        border-radius: 22px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 20px 46px -30px rgba(8, 58, 94, .5);
    }

    .cva-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        padding: 20px 20px 20px 80px;
        /* padding: 20px 24px; */
        background: linear-gradient(120deg, #b91c1c 0%, #dc2626 45%, #f97316 100%);
        color: #fff;
        position: relative;
    }

    .cva-card.cva-ok .cva-head {
        background: linear-gradient(120deg, #047857 0%, #16a34a 60%, #22c55e 100%);
    }

    .cva-head-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .cva-head-right {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .cva-bell {
        width: 52px;
        height: 52px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        background: rgba(255, 255, 255, .2);
        border: 1px solid rgba(255, 255, 255, .4);
    }

    .cva-bell.cva-ring i {
        animation: cvaRing 1s ease-in-out 3;
        transform-origin: top center;
    }

    @keyframes cvaRing {

        0%,
        100% {
            transform: rotate(0);
        }

        20% {
            transform: rotate(18deg);
        }

        40% {
            transform: rotate(-16deg);
        }

        60% {
            transform: rotate(10deg);
        }

        80% {
            transform: rotate(-6deg);
        }
    }

    .cva-eyebrow {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        opacity: .85;
    }

    .cva-title {
        margin: 2px 0 0;
        font-size: 19px;
        font-weight: 700;
        color: #fff;
    }

    .cva-sub {
        font-size: 12.5px;
        opacity: .9;
        margin-top: 2px;
    }

    .cva-count {
        min-width: 58px;
        height: 58px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        font-weight: 800;
        background: #fff;
        color: #dc2626;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, .4);
    }

    .cva-card.cva-ok .cva-count {
        color: #16a34a;
    }

    .cva-sound-btn {
        border: 1px solid rgba(255, 255, 255, .55);
        background: rgba(255, 255, 255, .18);
        color: #fff;
        border-radius: 12px;
        padding: 9px 14px;
        font-weight: 600;
        font-size: 12.5px;
        cursor: pointer;
        white-space: nowrap;
    }

    .cva-sound-btn.on {
        background: #fff;
        color: #b91c1c;
    }

    .cva-list {
        max-height: 360px;
        overflow-y: auto;
        padding: 0px 0px 0px 65px;
        background: #fff7f7;
    }

    .cva-card.cva-ok .cva-list {
        background: #f0fdf4;
    }

    .cva-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        flex-wrap: wrap;
        background: #fff;
        border: 1px solid #fecaca;
        border-left: 5px solid #dc2626;
        border-radius: 14px;
        padding: 12px 16px;
        margin-bottom: 10px;
        box-shadow: 0 8px 18px -14px rgba(185, 28, 28, .45);
    }

    .cva-item.cva-new {
        animation: cvaFlash 1.2s ease-in-out 3;
    }

    @keyframes cvaFlash {
        50% {
            background: #fee2e2;
        }
    }

    .cva-pos {
        font-weight: 700;
        color: #1f2937;
        font-size: 14.5px;
        text-transform: capitalize;
    }

    .cva-meta {
        font-size: 12px;
        color: #64748b;
        margin-top: 3px;
    }

    .cva-meta b {
        color: #334155;
        font-weight: 600;
    }

    .cva-overdue {
        background: #fee2e2;
        color: #b91c1c;
        font-weight: 700;
        font-size: 12px;
        border-radius: 999px;
        padding: 5px 12px;
        white-space: nowrap;
    }

    .cva-empty {
        text-align: center;
        color: #64748b;
        padding: 26px 0;
        font-size: 13.5px;
    }

    .cva-empty i.fa-circle-check {
        color: #16a34a;
        font-size: 28px;
        display: block;
        margin-bottom: 8px;
    }

    html[data-theme="dark"] .cva-card {
        background: #151a24;
        border-color: #24272d;
    }

    html[data-theme="dark"] .cva-list {
        background: #10141c;
    }

    html[data-theme="dark"] .cva-item {
        background: #151a24;
        border-color: #4b1d1d;
    }

    html[data-theme="dark"] .cva-pos {
        color: #eef0f6;
    }
</style>

<script>
    (function() {
        var url = "{{ route('cv.alerts.overdue') }}";
        var SEEN_KEY = 'cvaSeen_{{ auth()->id() }}';
        var SOUND_KEY = 'cvaSound_{{ auth()->id() }}';
        var audioCtx = null;

        // localStorage kabhi-kabhi block hota hai, isliye try/catch
        function store(key, val) {
            try {
                if (val === undefined) return localStorage.getItem(key);
                localStorage.setItem(key, val);
            } catch (e) {
                return null;
            }
        }

        function soundOn() {
            return store(SOUND_KEY) === '1';
        }

        function renderSoundBtn() {
            var btn = $('#cvaSoundBtn');
            if (soundOn()) {
                btn.addClass('on').html('<i class="fa-solid fa-volume-high"></i> Sound On');
            } else {
                btn.removeClass('on').html('<i class="fa-solid fa-volume-xmark"></i> Enable Sound');
            }
        }

        // Browser bina user click ke awaaz nahi chalne deta, isliye ek baar button dabana padta hai
        window.cvaToggleSound = function() {
            var turnOn = !soundOn();
            store(SOUND_KEY, turnOn ? '1' : '0');
            renderSoundBtn();
            if (turnOn) {
                unlockAudio();
                beep();
            }
        };

        function unlockAudio() {
            try {
                if (!audioCtx) audioCtx = new(window.AudioContext || window.webkitAudioContext)();
                if (audioCtx.state === 'suspended') audioCtx.resume();
            } catch (e) {}
        }

        // Koi audio file nahi chahiye: 3 tone ka alert Web Audio se
        function beep() {
            if (!soundOn()) return;
            unlockAudio();
            if (!audioCtx) return;
            [0, 0.25, 0.5].forEach(function(t, i) {
                var osc = audioCtx.createOscillator();
                var gain = audioCtx.createGain();
                osc.type = 'sine';
                osc.frequency.value = i === 2 ? 1046 : 880;
                gain.gain.setValueAtTime(0.0001, audioCtx.currentTime + t);
                gain.gain.exponentialRampToValueAtTime(0.35, audioCtx.currentTime + t + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + t + 0.22);
                osc.connect(gain).connect(audioCtx.destination);
                osc.start(audioCtx.currentTime + t);
                osc.stop(audioCtx.currentTime + t + 0.24);
            });
        }

        // Pehle page click pe audio unlock (sound already on ho to)
        document.addEventListener('click', function() {
            if (soundOn()) unlockAudio();
        }, {
            once: true
        });

        function toast(msg) {
            if (window.toastr) {
                toastr.error(msg);
                return;
            }
            if (window.Swal) {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'warning',
                    title: msg,
                    timer: 5000,
                    showConfirmButton: false
                });
            }
        }

        function render(res) {
            var items = res.items || [];
            var card = $('#cvaCard').toggleClass('cva-ok', items.length === 0);
            $('#cvaCount').text(items.length);
            $('#cvaSub').text('Deadline: CV must be uploaded within ' + res.deadline_hours +
                ' hours of being tagged on a requirement.');

            var seen = [];
            try {
                seen = JSON.parse(store(SEEN_KEY) || '[]');
            } catch (e) {
                seen = [];
            }
            var newOnes = items.filter(function(i) {
                return seen.indexOf(i.key) === -1;
            });

            if (!items.length) {
                $('#cvaTitle').text('All franchises are on track');
                $('#cvaList').html(
                    '<div class="cva-empty"><i class="fa-solid fa-circle-check"></i>No overdue CV uploads right now.</div>'
                );
            } else {
                $('#cvaTitle').text(items.length + (items.length === 1 ? ' requirement is' : ' requirements are') +
                    ' waiting for a CV');
                var list = $('#cvaList').empty();
                items.forEach(function(i) {
                    var meta = $('<div class="cva-meta">');
                    if (res.mode === 'senior') meta.append('Franchise: ', $('<b>').text(i.franchise_name),
                        ' · ');
                    meta.append('Tagged: ', $('<b>').text(i.assigned_at), ' · Deadline: ', $('<b>').text(i
                        .deadline));

                    list.append(
                        $('<div class="cva-item">').toggleClass('cva-new', newOnes.indexOf(i) !== -1)
                        .append(
                            $('<div>').append($('<div class="cva-pos">').text(i.position_name), meta),
                            $('<span class="cva-overdue">').text(i.overdue_label)
                        )
                    );
                });
            }

            // Naye overdue item aaye to hi awaaz + bell
            if (newOnes.length) {
                beep();
                $('#cvaBell').removeClass('cva-ring');
                setTimeout(function() {
                    $('#cvaBell').addClass('cva-ring');
                }, 20);
                toast(newOnes.length + ' new CV upload alert(s).');
            }

            store(SEEN_KEY, JSON.stringify(items.map(function(i) {
                return i.key;
            })));
        }

        function load() {
            $.get(url).done(render).fail(function(xhr) {
                if (xhr.status === 401 || xhr.status === 419) {
                    $('#cvaList').html(
                        '<div class="cva-empty">Your session has expired. Please log in again.</div>');
                }
            });
        }

        $(function() {
            renderSoundBtn();
            load();
            setInterval(load, 60000); // har 1 minute check
        });
    })();
</script>
