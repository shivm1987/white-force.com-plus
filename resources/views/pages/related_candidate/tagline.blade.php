@php
    $logged_in_user = Auth::user();
    if ($logged_in_user) {
        $childUsersList = $logged_in_user->descendantIds();
        array_unshift($childUsersList, $logged_in_user->id);
        $totalRevertsCount = \App\Models\RelatedCandidateToken::whereIn('mail_send_by_id', $childUsersList)->whereNotNull('is_interested')->count();
    } else {
        $totalRevertsCount = 0;
    }
@endphp
@if($totalRevertsCount > 0)
<div class=" mt-3 mb-2">
    <div class="d-flex align-items-center justify-content-between alert alert-info" style="border-radius: 12px; background: linear-gradient(135deg, #27266e 0%, #4e2657 100%); border: none; padding: 16px 24px; box-shadow: 0 4px 20px rgba(39, 38, 110, 0.15); transition: transform 0.2s;">
        <div class="d-flex align-items-center">
            <div style="background-color: rgba(255, 255, 255, 0.15); color: #fff; width: 42px; height: 42px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; font-size: 20px; font-weight: bold; margin-right: 15px;">
                📢
            </div>
            <div>
                <span style="font-size: 16px; font-weight: 600; color: #ffffff; font-family: 'Poppins', 'Plus Jakarta Sans', sans-serif; letter-spacing: 0.3px;">
                    Total Pre-Screening Reverts Received:
                </span>
                <span class="badge bg-danger ms-2" style="font-size: 16px; font-weight: 700; padding: 6px 12px; border-radius: 20px; background-color: #ff4c41 !important;">
                    {{ $totalRevertsCount }}
                </span>
            </div>
        </div>
        <a href="{{ url('all-mail-reverts') }}" class="btn btn-light btn-sm" style="border-radius: 20px; font-weight: 600; padding: 8px 20px; color: #27266e; text-transform: uppercase; font-size: 12px; letter-spacing: 0.5px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: none;">
            View Report &rarr;
        </a>
    </div>
</div>
@endif
