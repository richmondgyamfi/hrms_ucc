<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Holds a signed-in user on the change-password screen until their password is stored as bcrypt.
 * This is what forces the 90.8% of accounts still on plaintext (and the 8% on MD5) to choose a
 * fresh, properly hashed password before they can use the rest of the app.
 */
class ForcePasswordReset
{
    /**
     * Routes reachable while a reset is outstanding, so the user can complete it or leave.
     *
     * @var array<int, string>
     */
    private const ALLOWED = ['password.change', 'password.change.update', 'logout'];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null
            && method_exists($user, 'hasSecurePassword')
            && ! $user->hasSecurePassword()
            && ! in_array($request->route()?->getName(), self::ALLOWED, true)) {
            return redirect()->route('password.change')
                ->with('warning', 'Your password must be updated before you continue.');
        }

        return $next($request);
    }
}
