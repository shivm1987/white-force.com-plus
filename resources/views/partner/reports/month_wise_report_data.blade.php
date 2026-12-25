<tbody>
    @forelse($users as $key => $user)
    <tr>
        <td><span class="mw-sno">{{ str_pad($key + 1, 2, '0', STR_PAD_LEFT) }}</span></td>
        <td><span class="mw-name">{{ $user->name }}</span></td>
        <td>
            <div class="mw-detail-lbl approach"><i class="fa-solid fa-bullseye" style="font-size:8px"></i> Approach</div>
            <hr class="mw-detail-divider">
            <div class="mw-detail-lbl achieved"><i class="fa-solid fa-check" style="font-size:8px"></i> Achieved</div>
        </td>
        @foreach($months as $month => $month_name)
        <td>
            <div class="mw-metric-cell">
                <span class="mw-badge approach">
                    {{ (!empty($all_approach_array[$month]) && !empty($all_approach_array[$month][$user->id])) ? $all_approach_array[$month][$user->id] : 0 }}
                </span>
                <hr class="mw-detail-divider" style="width:60%;">
                <span class="mw-badge achieved">
                    {{ $currency }} {{ (!empty($all_achieved_array[$month]) && !empty($all_achieved_array[$month][$user->id])) ? $all_achieved_array[$month][$user->id] : 0 }}
                </span>
            </div>
        </td>
        @endforeach
    </tr>
    @empty
    <tr>
        <td colspan="{{ 3 + count($months) }}">
            <div class="mw-empty-state">
                <i class="fa-solid fa-chart-column"></i>
                <p style="margin:0; font-weight:500;">No data found for the selected parent &amp; year.</p>
            </div>
        </td>
    </tr>
    @endforelse
</tbody>
<tfoot>
    <tr>
        <td colspan="3">
            <div class="mw-total-label"><i class="fa-solid fa-square-root-variable" style="color:#3F3EED;font-size:12px"></i> Total</div>
        </td>
        @foreach($months as $month => $month_name)
        <td>
            <div class="mw-metric-cell">
                <span class="mw-badge approach">
                    {{ !empty($all_approach_array[$month]) ? array_sum($all_approach_array[$month]) : 0 }}
                </span>
                <hr class="mw-detail-divider" style="width:60%;">
                <span class="mw-badge achieved">
                    {{ $currency }} {{ !empty($all_achieved_array[$month]) ? array_sum($all_achieved_array[$month]) : 0 }}
                </span>
            </div>
        </td>
        @endforeach
    </tr>
</tfoot>