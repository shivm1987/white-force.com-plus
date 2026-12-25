@if (in_array((int) auth()->id(), config('birthday.operators', []), true))
    <style>
        #bwPop {
            position: fixed;
            inset: 0;
            z-index: 99998;
            display: none;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 60, .55);
            backdrop-filter: blur(3px);
            font-family: 'Poppins', 'Space Grotesk', system-ui, sans-serif
        }

        #bwPop.show {
            display: flex
        }

        #bwPop .bwp-box {
            width: min(630px, 92vw);
            max-height: 86vh;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 30px 70px -20px rgba(30, 27, 75, .7);
            animation: bwpIn .3s ease
        }

        @keyframes bwpIn {
            from {
                transform: translateY(18px) scale(.97);
                opacity: 0
            }

            to {
                transform: none;
                opacity: 1
            }
        }

        #bwPop .bwp-head {
            background: linear-gradient(135deg, #6366f1, #4338ca 60%, #312e81);
            color: #fff;
            padding: 22px 26px;
            position: relative
        }

        #bwPop .bwp-head h3 {
            margin: 0 0 4px;
            font-size: 19px;
            font-weight: 700;
            color: #fff
        }

        #bwPop .bwp-head p {
            margin: 0;
            font-size: 13px;
            opacity: .85
        }

        #bwPop .bwp-x {
            position: absolute;
            right: 16px;
            top: 14px;
            border: 0;
            background: rgba(255, 255, 255, .18);
            color: #fff;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 16px
        }

        #bwPop .bwp-list {
            padding: 14px 18px;
            overflow: auto;
            background: #f3f5fc
        }

        #bwPop .bwp-item {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #fff;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 10px;
            box-shadow: 0 6px 16px -10px rgba(30, 41, 90, .35)
        }

        #bwPop .bwp-sno {
            flex: 0 0 26px;
            font-size: 13px;
            font-weight: 700;
            color: #6b7a99;
            text-align: right
        }

        #bwPop .bwp-av {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 40px
        }

        #bwPop .bwp-info {
            flex: 1;
            min-width: 0
        }

        #bwPop .bwp-info b {
            display: block;
            font-size: 14px;
            color: #0f2547;
            white-space: nowrap;
            overflow: hidden;
            margin-bottom: 4px;
            font-weight: 600;
            text-overflow: ellipsis;
        }

        #bwPop .bwp-info span {
          font-size: 11.5px;
    color: #34384b;
    font-weight: 500;
        }

        #bwPop .bwp-tag {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            margin-right: 6px
        }

        #bwPop .bwp-tag.miss {
            background: #ffe4e6;
            color: #be123c
        }

        #bwPop .bwp-tag.today {
            background: #fef3c7;
            color: #b45309
        }

                #bwPop .bwp-type {
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            white-space: nowrap;
            border: 1px solid #bbf7d0;
        }

        #bwPop .bwp-go {
            background: linear-gradient(135deg, #6366f1, #4338ca);
            color: #fff !important;
            text-decoration: none !important;
            font-size: 12.5px;
            font-weight: 600;
            padding: 8px 13px;
            border-radius: 10px;
            white-space: nowrap
        }

        #bwPop .bwp-foot {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 20px;
            background: #fff;
            border-top: 1px solid #e8ecf6
        }

        #bwPop .bwp-btn {
            border: 0;
            border-radius: 11px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none !important
        }

        #bwPop .bwp-btn.ghost {
            background: #eef0fb;
            color: #0f2547
        }

        #bwPop .bwp-btn.main {
            background: linear-gradient(135deg, #6366f1, #4338ca);
            color: #fff !important
        }
    </style>

    <div id="bwPop" role="dialog" aria-modal="true" aria-labelledby="bwpTitle">
        <div class="bwp-box">
            <div class="bwp-head">
                <button type="button" class="bwp-x" id="bwpClose" aria-label="Close">✕</button>
                <h3 id="bwpTitle">🎂 Birthday wishes pending</h3>
                <p id="bwpSub">You haven't wished these people yet.</p>
            </div>
            <div class="bwp-list" id="bwpList"></div>
            <div class="bwp-foot">
                <button type="button" class="bwp-btn ghost" id="bwpLater">Remind me next login</button>
                <a class="bwp-btn main" id="bwpAll" href="{{ route('birthday.index') }}">Open Birthday Wishes →</a>
            </div>
        </div>
    </div>

    <script>
        (function() {
            if (location.pathname.indexOf('birthday-wishes') !== -1) {
                return;
            }

            var pop = document.getElementById('bwPop');
            var list = document.getElementById('bwpList');

            function esc(s) {
                var d = document.createElement('div');
                d.textContent = s == null ? '' : s;
                return d.innerHTML;
            }

            function close() {
                pop.classList.remove('show');
                fetch("{{ route('birthday.dismiss') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'Accept': 'application/json'
                    }
                });
            }

            list.addEventListener('click', function(e) {
                if (e.target.closest('.bwp-go')) {
                    fetch("{{ route('birthday.dismiss') }}", {
                        method: 'POST',
                        keepalive: true,
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Accept': 'application/json'
                        }
                    });
                }
            });

            document.getElementById('bwpClose').addEventListener('click', close);
            document.getElementById('bwpLater').addEventListener('click', close);

            fetch("{{ route('birthday.reminders') }}", {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(function(r) {
                    return r.json();
                })
                .then(function(d) {
                    if (!d.show) {
                        return;
                    }

                    var html = '';
                    d.items.forEach(function(it, idx) {
                        var isToday = it.diff === 0;
                        html += '<div class="bwp-item">' +
                            '<div class="bwp-sno">' + (idx + 1) + '.</div>' +
                            '<div class="bwp-av">' + esc((it.name || '?').charAt(0).toUpperCase()) +
                            '</div>' +
                            '<div class="bwp-info"><b>' + esc(it.name) + '</b>' +
                            '<span><span class="bwp-tag ' + (isToday ? 'today' : 'miss') + '">' + (isToday ?
                                'TODAY' : 'MISSED · ' + esc(it.when)) + '</span>' + esc(it.org) +
                            '</span></div>' +
                            '<span class="bwp-type">' + (it.type === 'user' ? 'Franchise' : 'HR') + '</span>' +
                            '<a class="bwp-go" href="' + esc(it.link) + '">Send Wishes</a>' +
                            '</div>';
                    });

                    list.innerHTML = html;
                    document.getElementById('bwpSub').textContent =
                        'You have not wished ' + d.items.length + ' ' + (d.items.length === 1 ? 'person' :
                            'people') + ' yet.';
                    pop.classList.add('show');
                })
                .catch(function() {});
        })();
    </script>
@endif
