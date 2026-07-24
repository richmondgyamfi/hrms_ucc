<?php

namespace Tests\Feature\Legacy;

use App\Models\Legacy\Staff;
use App\Models\Legacy\User;
use Illuminate\Support\Facades\Hash;
use Tests\LegacyTestCase;

/**
 * Login against the legacy `user` table, verifying the three stored password formats and forcing
 * the insecure ones (plaintext, MD5) to be upgraded. Fixtures are synthetic — never real accounts.
 */
class LegacyAuthTest extends LegacyTestCase
{
    private function account(string $password, array $overrides = []): User
    {
        return User::create(array_merge([
            'staff_no' => 910000 + random_int(1, 89999),
            'username' => (string) random_int(910000, 999999),
            'password' => $password,
            'role' => '03',
            'active' => '1',
        ], $overrides));
    }

    public function test_a_bcrypt_account_logs_straight_in(): void
    {
        $user = $this->account(password_hash('secret123', PASSWORD_BCRYPT));

        $this->post('/login', ['username' => $user->username, 'password' => 'secret123'])
            ->assertRedirect(route('legacy.home'));

        $this->assertAuthenticatedAs($user->fresh(), 'web');
    }

    public function test_a_plaintext_account_logs_in_but_is_forced_to_reset(): void
    {
        $user = $this->account('DNw4r85G');

        $this->post('/login', ['username' => $user->username, 'password' => 'DNw4r85G'])
            ->assertRedirect(route('password.change'));

        $this->assertAuthenticated('web');
    }

    public function test_an_md5_account_logs_in_but_is_forced_to_reset(): void
    {
        $user = $this->account(md5('oldpass'));

        $this->post('/login', ['username' => $user->username, 'password' => 'oldpass'])
            ->assertRedirect(route('password.change'));
    }

    public function test_a_wrong_password_is_rejected(): void
    {
        $user = $this->account('DNw4r85G');

        $this->post('/login', ['username' => $user->username, 'password' => 'nope'])
            ->assertSessionHasErrors('username');

        $this->assertGuest('web');
    }

    public function test_an_unknown_username_is_rejected(): void
    {
        $this->post('/login', ['username' => 'nobody', 'password' => 'x'])
            ->assertSessionHasErrors('username');

        $this->assertGuest('web');
    }

    public function test_an_inactive_account_cannot_log_in(): void
    {
        $user = $this->account('DNw4r85G', ['active' => '0']);

        $this->post('/login', ['username' => $user->username, 'password' => 'DNw4r85G'])
            ->assertSessionHasErrors('username');

        $this->assertGuest('web');
    }

    public function test_a_user_with_an_insecure_password_is_held_on_the_reset_screen(): void
    {
        $user = $this->account('DNw4r85G');
        Staff::create(['staff_no' => $user->staff_no, 'fname' => 'Kojo', 'lname' => 'Asante']);

        $this->actingAs($user, 'web');

        // Any other page bounces to change-password…
        $this->get(route('legacy.home'))->assertRedirect(route('password.change'));
        // …but the change-password screen itself is reachable.
        $this->get(route('password.change'))->assertOk()->assertSee('insecure password');
    }

    public function test_the_forced_change_upgrades_the_password_to_bcrypt(): void
    {
        $user = $this->account('DNw4r85G');
        $this->actingAs($user, 'web');

        $this->post(route('password.change.update'), [
            'password' => 'BrandNew99',
            'password_confirmation' => 'BrandNew99',
        ])->assertRedirect(route('legacy.home'));

        $fresh = $user->fresh();
        $this->assertTrue($fresh->hasSecurePassword(), 'The stored password is now bcrypt.');
        $this->assertTrue(Hash::check('BrandNew99', $fresh->password));

        // With a secure password, the app no longer holds them on the reset screen.
        $this->get(route('legacy.home'))->assertOk();
    }

    public function test_a_forced_reset_does_not_require_the_old_password(): void
    {
        $user = $this->account(md5('whatever'));
        $this->actingAs($user, 'web');

        $this->post(route('password.change.update'), [
            'password' => 'Fresh12345',
            'password_confirmation' => 'Fresh12345',
        ])->assertRedirect(route('legacy.home'));

        $this->assertTrue($user->fresh()->hasSecurePassword());
    }

    public function test_a_voluntary_change_checks_the_current_password(): void
    {
        $user = $this->account(password_hash('current99', PASSWORD_BCRYPT));
        $this->actingAs($user, 'web');

        // Wrong current password is refused.
        $this->post(route('password.change.update'), [
            'current_password' => 'wrong',
            'password' => 'Another123',
            'password_confirmation' => 'Another123',
        ])->assertSessionHasErrors('current_password');

        // Correct current password succeeds.
        $this->post(route('password.change.update'), [
            'current_password' => 'current99',
            'password' => 'Another123',
            'password_confirmation' => 'Another123',
        ])->assertRedirect(route('legacy.home'));

        $this->assertTrue(Hash::check('Another123', $user->fresh()->password));
    }

    public function test_new_passwords_must_be_confirmed_and_long_enough(): void
    {
        $user = $this->account('DNw4r85G');
        $this->actingAs($user, 'web');

        $this->post(route('password.change.update'), [
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors('password');

        $this->assertFalse($user->fresh()->hasSecurePassword());
    }
}
