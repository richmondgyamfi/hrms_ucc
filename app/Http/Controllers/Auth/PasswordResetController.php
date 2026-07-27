<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PasswordResetService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Completes a self-service reset from the emailed link. The new password is written as bcrypt,
 * which also clears the forced-reset state for a previously plaintext or MD5 account.
 */
class PasswordResetController extends Controller
{
    public function __construct(private readonly PasswordResetService $resets) {}

    public function edit(Request $request, string $token): View
    {
        return view('auth.passwordreset', [
            'token' => $token,
            'username' => (string) $request->query('username', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ]);

        $ok = $this->resets->reset($validated['username'], $validated['token'], $validated['password']);

        if (! $ok) {
            return back()
                ->withErrors(['username' => 'This reset link is invalid or has expired. Please request a new one.'])
                ->withInput($request->only('username'));
        }

        return redirect()->route('login')->with('status', 'Your password has been reset. You can now sign in.');
    }
}
