<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * The default role assigned to staff who self-provision via Google login.
     */
    private const DEFAULT_ROLE = 'staff';

    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')
            ->with(['hd' => 'ucc.edu.gh'])
            ->redirect();
    }

    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')->with('error', 'Google sign-in failed. Please try again.');
        }

        $email = $googleUser->getEmail();

        if (! $email) {
            return redirect()->route('login')->with('error', 'Google did not return an email address.');
        }

        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        if (! $user) {
            $user = $this->provisionFromStaffRecord($email, $googleUser->getId());

            if (! $user) {
                return redirect()->route('login')->with('error', 'No staff record was found for this Google account. Please contact HR.');
            }
        } elseif (! $user->google_id) {
            $user->update(['google_id' => $googleUser->getId()]);
        }

        Auth::login($user, remember: true);

        return redirect()->intended(route($user->homeRoute()));
    }

    /**
     * Create a login account for a known staff member the first time they sign in with Google.
     */
    private function provisionFromStaffRecord(string $email, string $googleId): ?User
    {
        $staff = Staff::where('email', $email)->first();

        if (! $staff) {
            return null;
        }

        if ($staff->user_id && $staff->user) {
            $staff->user->update(['google_id' => $googleId]);

            return $staff->user;
        }

        $user = User::create([
            'name' => trim("{$staff->fname} {$staff->lname}"),
            'email' => $email,
            'staff_no' => $staff->staff_no,
            'role' => self::DEFAULT_ROLE,
            'google_id' => $googleId,
            'password' => Str::random(32),
        ]);

        $user->assignRole(self::DEFAULT_ROLE);

        $staff->update(['user_id' => $user->id]);

        return $user;
    }
}
