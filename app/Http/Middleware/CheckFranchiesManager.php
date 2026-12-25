<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class CheckFranchiesManager
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if(Auth::user()->software_category == "franchise-onrole"){
            $franchies_array = ["manager","assistant_manager","talent_acquisition"];
            if (in_array(Auth::user()->role, $franchies_array)){
                return back()->with("error","You Have No Autherization to Access this Page");
            }
        }
        return $next($request);
    }
}
