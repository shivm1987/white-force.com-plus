{{-- Old Not Attend Candidates: button styles + modal + JS (PositionList me ek hi baar @include karo) --}}
<style>
    .ocp-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 38px;
        padding: 0 14px;
        border-radius: 8px;
        border: 1px solid #f3c784;
        background: linear-gradient(135deg, #fff8ec, #fff1db);
        color: #9a5b00;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: transform .15s, box-shadow .15s;
    }

    .ocp-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 18px -10px rgba(214, 138, 0, .8);
    }

    .ocp-btn i {
        color: #d68a00;
    }

    .ocp-count {
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 999px;
        background: #d68a00;
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .ocp-btn.is-empty {
        border-color: #e5e7eb;
        background: #f8fafc;
        color: #94a3b8;
        cursor: default;
        box-shadow: none;
        transform: none;
    }

    .ocp-btn.is-empty i {
        color: #94a3b8;
    }

    .ocp-btn.is-empty .ocp-count {
        background: #cbd5e1;
    }

    html[data-theme="dark"] .ocp-btn {
        background: #2a2214;
        border-color: #6b4a12;
        color: #f6c56b;
    }

    html[data-theme="dark"] .ocp-btn.is-empty {
        background: #1b2230;
        border-color: #262c3c;
        color: #64748b;
    }

    /* ── modal ── */
    .ocp-overlay {
        position: fixed;
        inset: 0;
        z-index: 9999;
        background: rgba(15, 18, 40, .55);
        display: none;
        align-items: flex-start;
        justify-content: center;
        padding: 40px 16px;
        overflow-y: auto;
    }

    .ocp-overlay.open {
        display: flex;
    }

    .ocp-box {
        width: 100%;
        max-width: 1080px;
        background: #fff;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 40px 80px -30px rgba(15, 18, 40, .6);
        animation: ocpIn .25s ease;
        font-family: "Poppins", sans-serif;
    }

    @keyframes ocpIn {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .ocp-head {
        padding: 22px 26px;
        color: #fff;
        background: linear-gradient(120deg, #7c2d12 0%, #b45309 45%, #3730a3 100%);
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
    }

    .ocp-eyebrow {
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
        opacity: .85;
    }

    .ocp-head h3 {
        color: #fff;
        margin: 4px 0 2px;
        font-size: 21px;
        font-weight: 700;
    }

    .ocp-head small {
        opacity: .9;
        font-size: 12.5px;
    }

    .ocp-close {
        width: 38px;
        height: 38px;
        flex-shrink: 0;
        border: 0;
        border-radius: 11px;
        background: rgba(255, 255, 255, .18);
        color: #fff;
        font-size: 22px;
        line-height: 1;
        cursor: pointer;
    }

    .ocp-close:hover {
        background: rgba(255, 255, 255, .3);
    }

    .ocp-body {
        padding: 18px 24px 24px;
    }

    .ocp-tools {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        margin-bottom: 12px;
    }

    .ocp-search {
        flex: 1 1 260px;
        height: 40px;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 14px;
        font-size: 13px;
        outline: none;
    }

    .ocp-search:focus {
        border-color: #b45309;
        box-shadow: 0 0 0 3px rgba(180, 83, 9, .12);
    }

    .ocp-bulk {
        height: 40px;
        border: 0;
        border-radius: 10px;
        padding: 0 18px;
        font-size: 13px;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, #b45309, #3730a3);
        box-shadow: 0 10px 20px -10px rgba(180, 83, 9, .8);
        cursor: pointer;
        white-space: nowrap;
    }

    .ocp-bulk:disabled {
        opacity: .45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .ocp-msg {
        font-size: 12.5px;
        font-weight: 600;
        margin-bottom: 10px;
        min-height: 18px;
    }

    .ocp-msg.ok {
        color: #0a8a1f;
    }

    .ocp-msg.err {
        color: #dc3c3d;
    }

    .ocp-scroll {
        max-height: 55vh;
        overflow: auto;
        border: 1px solid #eef0f6;
        border-radius: 12px;
    }

    .ocp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .ocp-table thead th {
        position: sticky;
        top: 0;
        z-index: 1;
        background: linear-gradient(115deg, #1c1f4a, #3730a3);
        color: #fff;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 11px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .ocp-table tbody td {
        padding: 11px 12px;
        border-bottom: 1px solid #f1f3f9;
        vertical-align: middle;
        color: #1f2937;
    }

    .ocp-table tbody tr:hover {
        background: #fffaf1;
    }

    .ocp-table input[type=checkbox] {
        width: 16px;
        height: 16px;
        accent-color: #b45309;
        cursor: pointer;
    }

    .ocp-strong {
        font-weight: 600;
        color: #111827;
    }

    .ocp-sub {
        font-size: 11.5px;
        color: #6b7280;
        margin-top: 2px;
    }

    .ocp-table a {
        color: #111827;
        font-weight: 600;
        text-decoration: none;
    }

    .ocp-table a:hover {
        color: #b45309;
        text-decoration: underline;
    }

    .ocp-na {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 11.5px;
        font-weight: 600;
        color: #dc3c3d;
        background: #fdecec;
        white-space: nowrap;
    }

    .ocp-add {
        height: 32px;
        border: 1px solid #b45309;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 12px;
        font-weight: 600;
        color: #b45309;
        background: #fff;
        cursor: pointer;
        white-space: nowrap;
    }

    .ocp-add:hover {
        color: #fff;
        background: #b45309;
    }

    .ocp-add:disabled {
        opacity: .5;
        cursor: wait;
    }

    .ocp-empty {
        text-align: center;
        padding: 46px 12px !important;
        color: #6b7280;
    }
</style>

<div class="ocp-overlay" id="ocpModal" role="dialog" aria-modal="true" aria-labelledby="ocpTitle">
    <div class="ocp-box">
        <div class="ocp-head">
            <div>
                <div class="ocp-eyebrow"><i class="fa fa-history"></i> Old Not Attend Candidates</div>
                <h3 id="ocpTitle">Position</h3>
                <small id="ocpSub">Same position and same city, last stage Not Attend</small>
            </div>
            <button type="button" class="ocp-close" id="ocpClose" aria-label="Close">&times;</button>
        </div>
        <div class="ocp-body">
            <div class="ocp-tools">
                <input type="text" class="ocp-search" id="ocpSearch"
                    placeholder="Search candidate, mobile, old position, client or recruiter">
                <button type="button" class="ocp-bulk" id="ocpBulk" disabled>
                    <i class="fa fa-plus"></i> Add Selected to Sourcing (<span id="ocpSelCount">0</span>)
                </button>
            </div>
            <div class="ocp-msg" id="ocpMsg"></div>
            <div class="ocp-scroll">
                <table class="ocp-table">
                    <thead>
                        <tr>
                            <th style="width:40px"><input type="checkbox" id="ocpAll" title="Select all"></th>
                            <th style="width:50px">#</th>
                            <th>Candidate</th>
                            <th>Old Position</th>
                            <th>Location</th>
                            <th>Recruiter</th>
                            <th>Not Attend</th>
                            <th style="width:110px">Action</th>
                        </tr>
                    </thead>
                    <tbody id="ocpRows"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    (function()
    {
        var COUNTS_URL = "{{ route('old.candidates.counts') }}";
        var BASE_URL = "{{ url('old-candidates') }}";
        var PIPELINE_URL = "{{ url('position/pipeline') }}";
        var CSRF = "{{ csrf_token() }}";

        var modal = document.getElementById('ocpModal');
        var rowsEl = document.getElementById('ocpRows');
        var searchEl = document.getElementById('ocpSearch');
        var allEl = document.getElementById('ocpAll');
        var bulkEl = document.getElementById('ocpBulk');
        var msgEl = document.getElementById('ocpMsg');
        var current = null; // { id, btn }
        var list = [];
        var picked = {};

        function el(tag, cls, text)
        {
            var e = document.createElement(tag);
            if (cls) e.className = cls;
            if (text !== undefined && text !== null) e.textContent = text;
            return e;
        }

        function setCount(btn, n)
        {
            btn.querySelector('.ocp-count').textContent = n;
            btn.classList.toggle('is-empty', !n);
            btn.title = n ? n + ' old Not Attend candidate(s) for this position and city' :
                'No old Not Attend candidates for this position and city';
        }

        function say(text, ok)
        {
            msgEl.textContent = text || '';
            msgEl.className = 'ocp-msg' + (text ? (ok ? ' ok' : ' err') : '');
        }

        // ── Cards par counts ek hi request me ──
        function loadCounts()
        {
            var btns = document.querySelectorAll('[data-ocp-position]');
            if (!btns.length) return;

            var params = new URLSearchParams();
            btns.forEach(function(b)
            {
                params.append('ids[]', b.getAttribute('data-ocp-position'));
            });

            fetch(COUNTS_URL + '?' + params.toString(), {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(function(r)
                {
                    return r.ok ? r.json() : {};
                })
                .then(function(counts)
                {
                    btns.forEach(function(b)
                    {
                        setCount(b, counts[b.getAttribute('data-ocp-position')] || 0);
                    });
                })
                .catch(function()
                {
                    btns.forEach(function(b)
                    {
                        b.querySelector('.ocp-count').textContent = '!';
                    });
                });
        }

        function visible()
        {
            var q = searchEl.value.trim().toLowerCase();
            if (!q) return list;
            return list.filter(function(r)
            {
                return [r.name, r.mobile, r.old_position, r.client, r.city, r.added_by].join(' ').toLowerCase()
                    .indexOf(q) !== -1;
            });
        }

        function refreshBulk()
        {
            var n = Object.keys(picked).length;
            document.getElementById('ocpSelCount').textContent = n;
            bulkEl.disabled = n === 0;

            var vis = visible();
            allEl.checked = vis.length > 0 && vis.every(function(r)
            {
                return picked[r.candidate_id];
            });
        }

        function render()
        {
            var vis = visible();
            rowsEl.innerHTML = '';

            if (!vis.length)
            {
                var tr = el('tr'),
                    td = el('td', 'ocp-empty', list.length ? 'No candidates match your search.' :
                        'No old Not Attend candidates for this position and city.');
                td.colSpan = 8;
                tr.appendChild(td);
                rowsEl.appendChild(tr);
                refreshBulk();
                return;
            }

            vis.forEach(function(r, i)
            {
                var tr = el('tr');

                var c0 = el('td');
                var cb = el('input');
                cb.type = 'checkbox';
                cb.checked = !!picked[r.candidate_id];
                cb.addEventListener('change', function()
                {
                    if (cb.checked) picked[r.candidate_id] = true;
                    else delete picked[r.candidate_id];
                    refreshBulk();
                });
                c0.appendChild(cb);
                tr.appendChild(c0);

                tr.appendChild(el('td', null, i + 1));

                var c1 = el('td');
                var ca = el('a', null, r.name);
                ca.href = '/candidates/' + r.candidate_id;
                ca.target = '_blank';
                c1.appendChild(ca);
                c1.appendChild(el('div', 'ocp-sub', r.mobile || '—'));
                tr.appendChild(c1);

                var c2 = el('td');
                var pa = el('a', null, r.old_position);
                pa.href = PIPELINE_URL + '/' + r.old_position_id;
                pa.target = '_blank';
                c2.appendChild(pa);
                c2.appendChild(el('div', 'ocp-sub', '#' + r.old_position_id + (r.client ? ' · ' + r.client : '')));
                tr.appendChild(c2);

                tr.appendChild(el('td', null, r.city || '—'));
                tr.appendChild(el('td', null, r.added_by));

                var c5 = el('td');
                c5.appendChild(el('span', 'ocp-na', 'Not Attend'));
                c5.appendChild(el('div', 'ocp-sub', (r.not_attend_on ? 'Updated ' + r.not_attend_on : '') +
                    (r.interview_date ? ' · Interview ' + r.interview_date : '')));
                tr.appendChild(c5);

                var c6 = el('td');
                var add = el('button', 'ocp-add', '+ Add');
                add.type = 'button';
                add.addEventListener('click', function()
                {
                    addCandidates([r.candidate_id], add);
                });
                c6.appendChild(add);
                tr.appendChild(c6);

                rowsEl.appendChild(tr);
            });

            refreshBulk();
        }

        function msgRow(text)
        {
            rowsEl.innerHTML = '';
            var tr = el('tr'),
                td = el('td', 'ocp-empty', text);
            td.colSpan = 8;
            tr.appendChild(td);
            rowsEl.appendChild(tr);
        }

        function open(btn)
        {
            current = {
                id: btn.getAttribute('data-ocp-position'),
                btn: btn
            };
            list = [];
            picked = {};
            searchEl.value = '';
            say('');
            document.getElementById('ocpTitle').textContent = btn.getAttribute('data-ocp-name') || 'Position';
            document.getElementById('ocpSub').textContent = 'Same position and same city' +
                (btn.getAttribute('data-ocp-city') ? ' (' + btn.getAttribute('data-ocp-city') + ')' : '') +
                ', last stage Not Attend';
            refreshBulk();
            msgRow('Loading...');
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';

            fetch(BASE_URL + '/' + current.id, {
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(function(r)
                {
                    if (!r.ok) throw new Error(r.status === 401 || r.status === 419 ?
                        'Your session has expired. Please log in again.' : 'Unable to load candidates.');
                    return r.json();
                })
                .then(function(res)
                {
                    list = res.rows || [];
                    setCount(btn, list.length);
                    render();
                })
                .catch(function(e)
                {
                    msgRow(e.message);
                });
        }

        function close()
        {
            modal.classList.remove('open');
            document.body.style.overflow = '';
            current = null;
        }

        function addCandidates(ids, btn)
        {
            if (!current || !ids.length) return;
            if (ids.length > 1 && !confirm('Add ' + ids.length + ' candidates to Sourcing of this position?')) return;

            if (btn) btn.disabled = true;
            bulkEl.disabled = true;
            say('Adding...', true);

            var body = new URLSearchParams();
            body.append('_token', CSRF);
            ids.forEach(function(id)
            {
                body.append('candidate_ids[]', id);
            });

            fetch(BASE_URL + '/' + current.id + '/add', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF
                    },
                    body: body
                })
                .then(function(r)
                {
                    return r.json().then(function(j)
                    {
                        if (!r.ok) throw new Error(j.message || 'Could not add candidates.');
                        return j;
                    });
                })
                .then(function(res)
                {
                    var done = {};
                    (res.added || []).forEach(function(id)
                    {
                        done[id] = true;
                        delete picked[id];
                    });
                    // jo add ho gaye ya ab pool me nahi rahe unhe list se hatao
                    list = list.filter(function(r)
                    {
                        return !done[r.candidate_id] && ids.indexOf(r.candidate_id) === -1;
                    });
                    ids.forEach(function(id)
                    {
                        delete picked[id];
                    });
                    setCount(current.btn, res.remaining);
                    say(res.message, (res.added || []).length > 0);
                    render();
                })
                .catch(function(e)
                {
                    say(e.message, false);
                    if (btn) btn.disabled = false;
                    refreshBulk();
                });
        }

        document.addEventListener('click', function(e)
        {
            var btn = e.target.closest('[data-ocp-position]');
            if (btn && !btn.classList.contains('is-empty')) open(btn);
        });

        allEl.addEventListener('change', function()
        {
            visible().forEach(function(r)
            {
                if (allEl.checked) picked[r.candidate_id] = true;
                else delete picked[r.candidate_id];
            });
            render();
        });

        bulkEl.addEventListener('click', function()
        {
            addCandidates(Object.keys(picked).map(Number), null);
        });

        searchEl.addEventListener('input', render);
        document.getElementById('ocpClose').addEventListener('click', close);
        modal.addEventListener('click', function(e)
        {
            if (e.target === modal) close();
        });
        document.addEventListener('keydown', function(e)
        {
            if (e.key === 'Escape' && modal.classList.contains('open')) close();
        });

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', loadCounts);
        else loadCounts();
    })();
</script>
