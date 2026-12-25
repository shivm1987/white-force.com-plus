{{-- How long the candidate has been in the database --}}
@php
    $rcDays = $candidate->days_in_database ?? null;
    $rcDaysText = $rcDays === null ? 'N/A' : ($rcDays === 0 ? 'Today' : ($rcDays === 1 ? '1 day ago' : $rcDays . ' days ago'));
    $rcDaysColor = $rcDays === null ? '#64748b' : ($rcDays <= 7 ? '#16a34a' : ($rcDays <= 30 ? '#0284c7' : '#64748b'));
@endphp
<div class="{{ $itemClass ?? 'pref-item' }} text-truncate"
    title="Added to database: {{ $candidate->created_at ? $candidate->created_at->format('d M Y') : 'N/A' }}">
    <i class="fa-regular fa-calendar-plus" style="color: {{ $rcDaysColor }};"></i>
    <span class="text-truncate">Added:
        <strong style="color: {{ $rcDaysColor }};">{{ $rcDaysText }}</strong></span>
</div>
