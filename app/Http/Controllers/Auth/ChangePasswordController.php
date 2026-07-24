<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Lets a signed-in user set a new password. This is where a plaintext or MD5 account is upgraded:
 * the new password is always written as bcrypt, which clears the forced-reset state.
 */
class ChangePasswordController extends Controller
{
    public function show(Request $request): View
    {
        return view('auth.changepassword', [
            'forced' => ! $request->user()->hasSecurePassword(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $forced = ! $user->hasSecurePassword();

        $rules = [
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ];

        // A voluntary change re-checks the current password; a forced upgrade cannot, since the
        // account is here precisely because its stored password is not trustworthy.
        if (! $forced) {
            $rules['current_password'] = ['required', 'string'];
        }

        $validated = $request->validate($rules);

        if (! $forced && ! Hash::check($validated['current_password'], (string) $user->password)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->forceFill(['password' => Hash::make($validated['password'])])->save();

        return redirect()->route('legacy.home')->with('success', 'Your password has been updated.');
    }
}
