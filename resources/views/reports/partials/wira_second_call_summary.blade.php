{{-- ============ SECOND AI CALL (INTERVIEW CONFIRMATION) SUMMARY ============ --}}
@if (!empty($secondCall))
    @php
        $secondCallCards = [
            ['key' => 'eligible', 'label' => 'Eligible for 2nd Call', 'color' => '#7c5cff', 'icon' => 'fa-user-check'],
            ['key' => 'scheduled', 'label' => '2nd Call Scheduled', 'color' => '#0284c7', 'icon' => 'fa-calendar-check'],
            ['key' => 'completed', 'label' => '2nd Call Completed', 'color' => '#2faa57', 'icon' => 'fa-phone'],
            ['key' => 'interested', 'label' => 'Interested for Interview', 'color' => '#10b981', 'icon' => 'fa-thumbs-up'],
            ['key' => 'rescheduled', 'label' => 'Rescheduled', 'color' => '#F6A609', 'icon' => 'fa-clock'],
            ['key' => 'declined', 'label' => 'Declined', 'color' => '#dc2626', 'icon' => 'fa-thumbs-down'],
        ];
        $secondCallValue = function ($key) use ($secondCall) {
            if ($key === 'interested') {
                return ($secondCall['confirmed'] ?? 0) + ($secondCall['rescheduled'] ?? 0);
            }
            return $secondCall[$key] ?? 0;
        };
    @endphp
    <style>
        .rc-sc-card { background: var(--rc-card); border: 1px solid var(--rc-border); border-radius: 16px; box-shadow: var(--rc-shadow); padding: 18px 20px 16px; }
        .rc-sc-hd { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
        .rc-sc-hd h4 { margin: 0 0 4px; font-size: 17px; font-weight: 600; color: var(--rc-head); display: flex; align-items: center; gap: 8px; }
        .rc-sc-hd h4 i { color: #7c5cff; }
        .rc-sc-hd p { margin: 0; font-size: 12.5px; color: #6b7280; }
        .rc-sc-clear { font-size: 12.5px; color: #dc2626; border: 1px solid #fecaca; border-radius: 8px; padding: 5px 12px; text-decoration: none; white-space: nowrap; }
        .rc-sc-clear:hover { background: #fef2f2; color: #b91c1c; }
        .rc-sc-col { flex: 0 0 16.666%; max-width: 16.666%; padding: 0 6px; }
        @media (max-width: 1200px) { .rc-sc-col { flex: 0 0 33.333%; max-width: 33.333%; margin-bottom: 12px; } }
        @media (max-width: 768px) { .rc-sc-col { flex: 0 0 50%; max-width: 50%; } }
    </style>
    <div class="rc-sc-card rc-anim mb-4" style="animation-delay:.06s">
        <div class="rc-sc-hd">
            <div>
                <h4><i class="fa fa-phone-volume"></i> Interview Confirmation (2nd AI Call)</h4>
                <p>Only interested candidates are called — On-role: score above 50%; other categories: job interest
                    MEDIUM / HIGH. Click a card to filter the call list.</p>
            </div>
            @if (request('second_call'))
                <a href="{{ request()->fullUrlWithQuery(['second_call' => null, 'page' => null]) }}" class="rc-sc-clear"><i
                        class="fa fa-times"></i> Clear 2nd Call Filter</a>
            @endif
        </div>
        <div class="row g-0">
            @foreach ($secondCallCards as $card)
                <div class="rc-sc-col">
                    <a href="{{ request()->fullUrlWithQuery(['second_call' => $card['key'], 'page' => null]) }}"
                        style="text-decoration: none;">
                        <div class="rc-kpi"
                            style="--kpi-c:{{ $card['color'] }}; cursor: pointer; {{ request('second_call') === $card['key'] ? 'outline: 2px solid ' . $card['color'] . ';' : '' }}">
                            <div>
                                <div class="rc-kpi-title">{{ $card['label'] }}</div>
                                <h3 class="rc-kpi-value">{{ $secondCallValue($card['key']) }}</h3>
                            </div>
                            <div class="rc-kpi-ic"><i class="fa {{ $card['icon'] }}"></i></div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif
