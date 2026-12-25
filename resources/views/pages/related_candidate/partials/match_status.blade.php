{{-- Progress of the background candidate matching; polls until done.
     Polling also moves the build forward when no queue worker runs it. A routine refresh (results
     already shown) polls without showing anything. While a search runs for the first time a popup at
     the top tells the recruiter that better results follow; it turns into "ready" when the search ends. --}}
<div id="rc-toast" role="status" aria-live="polite"
    style="display: none; position: fixed; top: 84px; right: 16px; z-index: 1080; width: 380px; max-width: calc(100% - 32px);
        background: #ffffff; border-radius: 14px; box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18); border-left: 5px solid #4f46e5; padding: 14px 16px;">
    <div class="d-flex align-items-start">
        <i id="rc-toast-icon" class="fa fa-spinner fa-spin me-3 mt-1" style="font-size: 18px; color: #4f46e5;"></i>
        <div class="flex-grow-1">
            <div id="rc-toast-title" style="font-weight: 700; color: #1e1b4b; font-size: 14px;"></div>
            <div id="rc-toast-text" style="color: #475569; font-size: 13px; margin-top: 3px;"></div>
            <div id="rc-toast-progress" class="progress mt-2" style="height: 5px; background: #e0e7ff;">
                <div id="rc-toast-bar" class="progress-bar" style="width: 0%; background: #4f46e5;"></div>
            </div>
            <button type="button" id="rc-toast-btn" class="btn btn-sm btn-primary mt-2" style="display: none;"
                onclick="window.location.reload();">Show best results</button>
        </div>
        <button type="button" id="rc-toast-close" aria-label="Close"
            style="border: 0; background: transparent; color: #94a3b8; font-size: 20px; line-height: 1; margin-left: 8px;">&times;</button>
    </div>
</div>
<script>
    window.rcToast = function (state, title, text, progress) {
        var toast = document.getElementById('rc-toast');
        // Closed by the recruiter while the search runs: stays closed until the search ends
        if (!toast || (state === 'working' && toast.getAttribute('data-closed') === '1')) return;
        var done = state !== 'working';
        var color = done ? '#16a34a' : '#4f46e5';
        var icon = document.getElementById('rc-toast-icon');
        toast.style.borderLeftColor = color;
        icon.className = done ? 'fa fa-check-circle me-3 mt-1' : 'fa fa-spinner fa-spin me-3 mt-1';
        icon.style.color = color;
        document.getElementById('rc-toast-title').textContent = title;
        document.getElementById('rc-toast-text').textContent = text;
        document.getElementById('rc-toast-progress').style.display = done ? 'none' : '';
        document.getElementById('rc-toast-bar').style.width = (progress || 0) + '%';
        document.getElementById('rc-toast-btn').style.display = state === 'ready-reload' ? '' : 'none';
        toast.style.display = '';
    };
    (function () {
        var toast = document.getElementById('rc-toast');
        document.getElementById('rc-toast-close').addEventListener('click', function () {
            toast.style.display = 'none';
            toast.setAttribute('data-closed', '1');
        });
        // The page reloaded itself because the search finished
        var doneKey = 'rc_done_toast_' + window.location.pathname + window.location.search;
        try {
            var found = sessionStorage.getItem(doneKey);
            if (found !== null) {
                sessionStorage.removeItem(doneKey);
                window.rcToast('ready', 'Matching completed',
                    'Search finished. You are now seeing the best results from ' + Number(found).toLocaleString() + ' matching candidates.');
                setTimeout(function () { toast.style.display = 'none'; }, 8000);
            }
        } catch (e) {}
    })();
</script>

@if (! empty($matchStatus) && ($matchStatus['building'] || $matchStatus['failed']))
    @php $rcVisible = $matchStatus['first_build'] || $matchStatus['failed']; @endphp
    <div class="col-12 mb-3 {{ $rcVisible ? '' : 'd-none' }}" id="rc-match-status"
        data-url="{{ route('related_candidate.match_status', $position->id) }}?set_id={{ $matchStatus['set_id'] }}"
        data-first="{{ $matchStatus['first_build'] ? 1 : 0 }}"
        data-shown="{{ (int) ($total_candidate_count ?? 0) }}">
        <div class="d-flex align-items-center p-3"
            style="border-radius: 12px; background: #eef2ff; border: 1px solid #c7d2fe; color: #3730a3;">
            <i class="fa fa-spinner fa-spin me-3" id="rc-match-icon" style="font-size: 18px;"></i>
            <div class="flex-grow-1">
                <strong id="rc-match-text">
                    @if ($matchStatus['failed'])
                        Matching hit an error, it will retry automatically in a few minutes. Showing results found so far.
                    @elseif ($matchStatus['first_build'])
                        Searching the full database for this position. Best matches are shown first, more are being added...
                    @else
                        Checking newly added candidates...
                    @endif
                </strong>
                <div class="progress mt-2" style="height: 6px; background: #e0e7ff;">
                    <div class="progress-bar" id="rc-match-bar" role="progressbar"
                        style="width: {{ $matchStatus['progress'] }}%; background: #4f46e5;"></div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-primary ms-3 d-none" id="rc-match-reload"
                onclick="window.location.reload();">Show updated results</button>
        </div>
    </div>

    <script>
        (function () {
            var box = document.getElementById('rc-match-status');
            if (!box) return;
            var url = box.getAttribute('data-url');
            var firstBuild = box.getAttribute('data-first') === '1';
            var text = document.getElementById('rc-match-text');
            var bar = document.getElementById('rc-match-bar');
            var icon = document.getElementById('rc-match-icon');
            var reloadBtn = document.getElementById('rc-match-reload');
            var shown = parseInt(box.getAttribute('data-shown'), 10) || 0;
            // One automatic reload per search, for a page that opened before any match was found
            var reloadKey = 'rc_first_reload_' + url + '|' + window.location.search;
            var errors = 0;
            var doneKey = 'rc_done_toast_' + window.location.pathname + window.location.search;

            if (firstBuild) {
                window.rcToast('working', 'Finding the best candidates for you...',
                    'The search is still running. Once it completes, you will get more and better matching candidates.',
                    {{ (int) $matchStatus['progress'] }});
            }

            function reloadOnce() {
                try {
                    if (sessionStorage.getItem(reloadKey)) return false;
                    sessionStorage.setItem(reloadKey, '1');
                } catch (e) {
                    return false;
                }
                window.location.reload();
                return true;
            }

            function anySelected() {
                return document.querySelectorAll('#candidates-list-container input[type=checkbox]:checked').length > 0;
            }

            function poll() {
                fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
                    .then(function (s) {
                        errors = 0;
                        bar.style.width = s.progress + '%';
                        if (s.status === 'building') {
                            text.textContent = 'Checked ' + s.scanned.toLocaleString() + ' of ~' + s.to_scan.toLocaleString()
                                + ' candidates (' + s.progress + '%), ' + s.found.toLocaleString() + ' matches so far. Newest candidates are checked first.';
                            if (firstBuild) {
                                window.rcToast('working', 'Finding the best candidates for you... ' + s.progress + '%',
                                    s.found.toLocaleString() + ' matches found so far. Once the process completes, you will get more and better results.',
                                    s.progress);
                            }
                            if (firstBuild && s.found > shown) {
                                if (!(shown === 0 && !anySelected() && reloadOnce())) {
                                    reloadBtn.textContent = 'Show updated results (' + s.found.toLocaleString() + ' matches so far)';
                                    reloadBtn.classList.remove('d-none');
                                }
                            }
                            setTimeout(poll, 5000);
                            return;
                        }
                        icon.className = 'fa fa-check-circle me-3';
                        if (s.status === 'failed') {
                            box.classList.remove('d-none');
                            document.getElementById('rc-toast').style.display = 'none';
                            text.textContent = 'Matching hit an error, it will retry automatically in a few minutes.';
                            return;
                        }
                        if (!firstBuild) return;
                        text.textContent = 'Done: ' + s.found.toLocaleString() + ' matching candidates found.';
                        bar.style.width = '100%';
                        if (!anySelected() && window.scrollY < 300) {
                            try { sessionStorage.setItem(doneKey, String(s.found)); } catch (e) {}
                            window.location.reload();
                        } else {
                            reloadBtn.classList.remove('d-none');
                            window.rcToast('ready-reload', 'Matching completed',
                                s.found.toLocaleString() + ' matching candidates found. Click below to see the best results.');
                        }
                    })
                    .catch(function () {
                        if (++errors < 5) setTimeout(poll, 6000);
                    });
            }

            setTimeout(poll, 2000);
        })();
    </script>
@endif
