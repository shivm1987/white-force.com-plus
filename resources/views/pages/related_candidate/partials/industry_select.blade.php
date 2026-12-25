{{-- Industry filter: only industries candidates actually have, so recruiters cannot type one that matches nobody --}}
@php
    $rcIndustry = (string) request('filter_industry');
    $rcIndustryListed = $rcIndustry === '' || array_key_exists($rcIndustry, $industryOptions ?? []);
@endphp
<select name="filter_industry" id="rc_filter_industry" class="{{ $inputClass ?? 'form-control modern-input-field' }}" style="width: 100%;">
    <option value="">All Industries</option>
    @if (! $rcIndustryListed)
        {{-- From an older link where the industry was typed --}}
        <option value="{{ $rcIndustry }}" selected>{{ $rcIndustry }}</option>
    @endif
    @foreach ($industryOptions ?? [] as $industryName => $industryCount)
        <option value="{{ $industryName }}" {{ $rcIndustry === (string) $industryName ? 'selected' : '' }}>
            {{ $industryName }} ({{ number_format($industryCount) }})
        </option>
    @endforeach
</select>
