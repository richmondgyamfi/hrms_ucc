<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A minimal landing for a signed-in legacy user — enough to prove auth end to end while the rest
 * of the app is rebuilt onto the legacy schema.
 */
class LegacyHomeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('legacy.home', [
            'user' => $user,
            'staff' => $user->staff,
        ]);
    }
}
