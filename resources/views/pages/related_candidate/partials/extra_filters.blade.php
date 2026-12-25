{{-- State / City / Added in database / Sort filters of the Related Candidate page --}}
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-map me-1 text-primary"></i> State</label>
    <select name="filter_state" id="rc_filter_state" class="{{ $inputClass ?? 'form-control modern-input-field' }}">
        <option value="">All States</option>
        @foreach ($indiaStates ?? [] as $stateName)
            <option value="{{ $stateName }}" {{ request('filter_state') == $stateName ? 'selected' : '' }}>{{ $stateName }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-city me-1 text-danger"></i> City</label>
    <select name="filter_city" id="rc_filter_city" class="{{ $inputClass ?? 'form-control modern-input-field' }}"
        data-selected="{{ request('filter_city') }}" data-url="{{ route('related_candidate.state_cities') }}">
        <option value="">{{ request('filter_state') ? 'All Cities' : 'Select state first' }}</option>
        @if (request('filter_city'))
            <option value="{{ request('filter_city') }}" selected>{{ request('filter_city') }}</option>
        @endif
    </select>
</div>
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-calendar-plus me-1 text-success"></i> Added in Database</label>
    <select name="added_within" class="{{ $inputClass ?? 'form-control modern-input-field' }}">
        <option value="">Any Time</option>
        @foreach ($addedWithinOptions ?? [] as $days => $label)
            <option value="{{ $days }}" {{ (string) request('added_within') === (string) $days ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-sort me-1 text-warning"></i> Sort By</label>
    <select name="sort_by" class="{{ $inputClass ?? 'form-control modern-input-field' }}">
        <option value="">Best Match</option>
        <option value="newest" {{ request('sort_by') == 'newest' ? 'selected' : '' }}>Newest Added First</option>
        <option value="oldest" {{ request('sort_by') == 'oldest' ? 'selected' : '' }}>Oldest Added First</option>
    </select>
</div>
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-cake-candles me-1 text-danger"></i> Age (Years)</label>
    <div class="d-flex align-items-center gap-1">
        <input type="number" name="min_age" class="{{ $inputClass ?? 'form-control modern-input-field' }} text-center"
            placeholder="Min" min="14" max="80" value="{{ request('min_age') }}">
        <span class="text-muted">-</span>
        <input type="number" name="max_age" class="{{ $inputClass ?? 'form-control modern-input-field' }} text-center"
            placeholder="Max" min="14" max="80" value="{{ request('max_age') }}">
    </div>
</div>
<div class="col-md-3">
    <label class="{{ $labelClass ?? 'filter-label' }}"><i class="fa fa-venus-mars me-1 text-primary"></i> Gender</label>
    <select name="gender" class="{{ $inputClass ?? 'form-control modern-input-field' }}">
        <option value="">Any</option>
        <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
        <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
        <option value="other" {{ request('gender') == 'other' ? 'selected' : '' }}>Other</option>
    </select>
</div>

<script>
    (function () {
        var stateSel = document.getElementById('rc_filter_state');
        var citySel = document.getElementById('rc_filter_city');
        if (!stateSel || !citySel) return;

        function loadCities(keepSelected) {
            var state = stateSel.value;
            var selected = keepSelected ? citySel.getAttribute('data-selected') : '';
            citySel.innerHTML = '<option value="">' + (state ? 'Loading...' : 'Select state first') + '</option>';
            if (!state) return;
            fetch(citySel.getAttribute('data-url') + '?state=' + encodeURIComponent(state), { headers: { 'Accept': 'application/json' } })
                .then(function (r) { return r.json(); })
                .then(function (cities) {
                    var html = '<option value="">All Cities</option>';
                    cities.forEach(function (city) {
                        var opt = document.createElement('option');
                        opt.value = city;
                        opt.textContent = city;
                        if (selected && city.toLowerCase() === selected.toLowerCase()) opt.selected = true;
                        html += opt.outerHTML;
                    });
                    citySel.innerHTML = html;
                })
                .catch(function () { citySel.innerHTML = '<option value="">All Cities</option>'; });
        }

        stateSel.addEventListener('change', function () { loadCities(false); });
        if (stateSel.value) loadCities(true);
    })();
</script>
