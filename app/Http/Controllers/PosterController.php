<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PosterController extends Controller
{
    public function loadHtml(Request $request, $position_id)
    {
        $position = Position::with('client')->find($position_id);
        if (!$position) {
            return '<div class="p-4 text-center text-danger"><h5>Position not found.</h5></div>';
        }

        $user = Auth::user();

        // If AJAX request or explicitly requested partial
        if ($request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest' || $request->filled('partial')) {
            return view('poster.load', compact('position', 'user'));
        }

        return view('poster.load_standalone', compact('position', 'user'));
    }
}
