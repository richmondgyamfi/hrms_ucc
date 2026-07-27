<?php

namespace App\Http\Controllers\Auth;

use App\Auth\PasswordResetService;
use App\Http\Controllers\Controller;
use App\Mail\LegacyPasswordResetMail;
use App\Models\Legacy\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

/**
 * Self-service reset request. The user supplies their staff number; if the account exists, is
 * active and has an email on file, a one-time reset link is mailed to that address. The response
 * is the same either way, so it never reveals whether a staff number is registered.
 */
class PasswordRecoveryController extends Controller
{
    public function __construct(private readonly PasswordResetService $resets) {}

    public function showRecovery(): View
    {
        return view('auth.passwordrecovery');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string'],
        ]);

        $username = $validated['username'];
        $token = $this->resets->issueToken($username);

        if ($token !== null) {
            $user = User::where('username', $username)->first();
            $url = route('password.reset', ['token' => $token, 'username' => $username]);

            Mail::to($user->getEmailForPasswordReset())->send(
                new LegacyPasswordResetMail($user->staff?->fullName() ?? $username, $url),
            );
        }

        return back()->with('status', 'If that staff number has an email on file, a reset link has been sent to it.');
    }
}
