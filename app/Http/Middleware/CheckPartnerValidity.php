<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\DB;
use Auth;

class CheckPartnerValidity
{
    public function handle($request, Closure $next)
    {
        if (Auth::user()->role === 'partner') {
            $valid = DB::table('partner_recharges')
                ->where('user_id', Auth::id())
                ->where('status', 'active')
                ->where('expires_at', '>=', now())
                ->exists();

            if (! $valid) {
                return redirect()->route('partner.recharge.expired')
                    ->with('error', 'Aapki access validity khatam ho gayi hai. Kripya recharge karwayein.');
            }
        }
        return $next($request);
    }
}
