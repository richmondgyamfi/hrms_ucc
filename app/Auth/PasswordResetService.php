<?php

namespace App\Auth;

use App\Models\Legacy\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Self-service password reset for the legacy `user` table, keyed by username (the staff number).
 *
 * Tokens are stored hashed; the raw token only ever exists in the emailed link. A stored token
 * is single-use and expires. The `user` table has no email, so the link is delivered to the
 * staff record's address.
 */
class PasswordResetService
{
    private const EXPIRY_MINUTES = 60;

    /**
     * Issue a reset token for the account and return it, or null if the account cannot receive a
     * link (unknown, inactive, or no email on file). The caller must not reveal which.
     */
    public function issueToken(string $username): ?string
    {
        $user = User::where('username', $username)->first();

        if ($user === null || ! $user->isActive() || blank($user->getEmailForPasswordReset())) {
            return null;
        }

        $token = Str::random(64);

        DB::connection('legacy')->table('password_reset_tokens')->updateOrInsert(
            ['username' => $username],
            ['token' => hash('sha256', $token), 'created_at' => now()],
        );

        return $token;
    }

    /**
     * Consume a token and set the new (bcrypt) password. Returns false if the token is missing,
     * wrong or expired. A used token is deleted whether or not the reset proceeds.
     */
    public function reset(string $username, string $token, string $newPassword): bool
    {
        $row = DB::connection('legacy')->table('password_reset_tokens')->where('username', $username)->first();

        if ($row === null || ! hash_equals($row->token, hash('sha256', $token))) {
            return false;
        }

        if (Carbon::parse($row->created_at)->addMinutes(self::EXPIRY_MINUTES)->isPast()) {
            $this->forget($username);

            return false;
        }

        $user = User::where('username', $username)->first();

        if ($user === null) {
            $this->forget($username);

            return false;
        }

        $user->forceFill(['password' => app(LegacyHasher::class)->make($newPassword)])->save();
        $this->forget($username);

        return true;
    }

    public function forget(string $username): void
    {
        DB::connection('legacy')->table('password_reset_tokens')->where('username', $username)->delete();
    }
}
