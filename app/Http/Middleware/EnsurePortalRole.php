<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class EnsurePortalRole
{
    public function handle($request, Closure $next, string $portal)
    {
        $user = Auth::user();

        if (!$user || !$user->isPortalRole($portal)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route($portal . '.login');
        }

        return $next($request);
    }
}
