<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogRequestTime
{
    public function handle($request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $time = round((microtime(true) - $start) * 1000, 2); // ms

        if ($time > 2000) { 
            Log::warning('SLOW PAGE', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'time_ms' => $time,
                'user_id' => auth()->id(),
                'ip' => $request->ip()
            ]);
        }

        return $response;
    }
}
