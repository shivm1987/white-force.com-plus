<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerLoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check() && Auth::user()->software_category === 'partner') {
            return redirect()->route('partner.dashboard');
        }
        return view('partner.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->has('remember');

        if (!Auth::attempt([
            'email' => $request->email,
            'password' => $request->password,
        ], $remember)) {
            return back()->withErrors([
                'email' => 'Invalid email or password.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('partner.dashboard'));
    }



    public function logout(Request $request)
    {
        Auth::logout(); // remember cookie bhi invalidate ho jayegi

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('partner.login');
    }
}
