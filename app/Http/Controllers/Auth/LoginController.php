<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Legacy\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Login against the legacy `user` table by username (the staff number). Passwords are verified
 * in whatever format they are stored (bcrypt, MD5 or plaintext) via LegacyHasher; an account
 * whose password is not yet bcrypt is sent to the forced change-password flow so it is upgraded.
 */
class LoginController extends Controller
{
    public function showLogin(): View
    {
        return view('auth/login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $validated['username'])->first();

        // Authenticate by hand rather than Auth::attempt so no framework auto-rehash can quietly
        // replace a plaintext password before the forced-reset flow has seen it.
        if ($user === null || ! Hash::check($validated['password'], (string) $user->password)) {
            return back()
                ->withErrors(['username' => 'The provided credentials do not match our records.'])
                ->withInput($request->except('password'));
        }

        if (! $user->isActive()) {
            return back()
                ->withErrors(['username' => 'This account is inactive. Please contact HR.'])
                ->withInput($request->except('password'));
        }

        Auth::login($user);
        $request->session()->regenerate();

        if (! $user->hasSecurePassword()) {
            return redirect()->route('password.change');
        }

        return redirect()->intended(route('legacy.home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
