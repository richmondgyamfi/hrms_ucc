<?php

namespace Tests\Feature\Legacy;

use App\Mail\LegacyPasswordResetMail;
use App\Models\Legacy\Staff;
use App\Models\Legacy\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\LegacyTestCase;

/**
 * Self-service password reset for the legacy `user` table: request by staff number, reset from
 * the emailed link. Fixtures are synthetic — never real accounts.
 */
class LegacyPasswordResetTest extends LegacyTestCase
{
    /**
     * @return array{0: User, 1: Staff}
     */
    private function accountWithEmail(string $password = 'DNw4r85G'): array
    {
        $no = 920000 + random_int(1, 79999);
        $user = User::create(['staff_no' => $no, 'username' => (string) $no, 'password' => $password, 'active' => '1']);
        $staff = Staff::create(['staff_no' => $no, 'fname' => 'Nana', 'lname' => 'Owusu', 'email' => 'nana@ucc.edu.gh']);

        return [$user, $staff];
    }

    public function test_requesting_a_reset_emails_a_link_and_stores_a_token(): void
    {
        Mail::fake();
        [$user, $staff] = $this->accountWithEmail();

        $this->post(route('password.recovery.send'), ['username' => $user->username])
            ->assertSessionHas('status');

        Mail::assertSent(LegacyPasswordResetMail::class, fn ($mail) => $mail->hasTo($staff->email));
        $this->assertDatabaseHas('password_reset_tokens', ['username' => $user->username], 'legacy');
    }

    public function test_an_unknown_staff_number_sends_nothing_but_says_the_same(): void
    {
        Mail::fake();

        $this->post(route('password.recovery.send'), ['username' => 'nobody-here'])
            ->assertSessionHas('status'); // identical response — no account enumeration

        Mail::assertNothingSent();
        $this->assertDatabaseMissing('password_reset_tokens', ['username' => 'nobody-here'], 'legacy');
    }

    public function test_an_account_with_no_email_gets_no_link(): void
    {
        Mail::fake();
        $no = 923000;
        User::create(['staff_no' => $no, 'username' => (string) $no, 'password' => 'DNw4r85G', 'active' => '1']);
        Staff::create(['staff_no' => $no, 'fname' => 'No', 'lname' => 'Email', 'email' => null]);

        $this->post(route('password.recovery.send'), ['username' => (string) $no])
            ->assertSessionHas('status');

        Mail::assertNothingSent();
    }

    public function test_an_inactive_account_gets_no_link(): void
    {
        Mail::fake();
        $no = 924000;
        User::create(['staff_no' => $no, 'username' => (string) $no, 'password' => 'DNw4r85G', 'active' => '0']);
        Staff::create(['staff_no' => $no, 'fname' => 'In', 'lname' => 'Active', 'email' => 'ia@ucc.edu.gh']);

        $this->post(route('password.recovery.send'), ['username' => (string) $no]);

        Mail::assertNothingSent();
    }

    public function test_a_valid_token_resets_the_password_to_bcrypt(): void
    {
        Mail::fake();
        [$user] = $this->accountWithEmail('DNw4r85G');

        // Capture the token from the emailed link rather than reaching into storage.
        $this->post(route('password.recovery.send'), ['username' => $user->username]);
        $token = $this->tokenFromSentMail();

        $this->post(route('password.reset.confirm'), [
            'username' => $user->username,
            'token' => $token,
            'password' => 'BrandNew12',
            'password_confirmation' => 'BrandNew12',
        ])->assertRedirect(route('login'));

        $fresh = $user->fresh();
        $this->assertTrue(Hash::check('BrandNew12', $fresh->password));
        $this->assertTrue($fresh->hasSecurePassword(), 'A reset also fixes a previously insecure account.');
        $this->assertDatabaseMissing('password_reset_tokens', ['username' => $user->username], 'legacy');
    }

    public function test_a_wrong_token_is_rejected(): void
    {
        [$user] = $this->accountWithEmail();
        app(\App\Auth\PasswordResetService::class)->issueToken($user->username);

        $this->post(route('password.reset.confirm'), [
            'username' => $user->username,
            'token' => 'not-the-real-token',
            'password' => 'BrandNew12',
            'password_confirmation' => 'BrandNew12',
        ])->assertSessionHasErrors('username');

        $this->assertFalse($user->fresh()->hasSecurePassword());
    }

    public function test_an_expired_token_is_rejected_and_cleared(): void
    {
        [$user] = $this->accountWithEmail();
        $token = 'expired-token-value';

        DB::connection('legacy')->table('password_reset_tokens')->insert([
            'username' => $user->username,
            'token' => hash('sha256', $token),
            'created_at' => now()->subMinutes(61),
        ]);

        $this->post(route('password.reset.confirm'), [
            'username' => $user->username,
            'token' => $token,
            'password' => 'BrandNew12',
            'password_confirmation' => 'BrandNew12',
        ])->assertSessionHasErrors('username');

        $this->assertDatabaseMissing('password_reset_tokens', ['username' => $user->username], 'legacy');
    }

    public function test_the_reset_form_renders_with_the_token_and_username(): void
    {
        $this->get(route('password.reset', ['token' => 'abc123', 'username' => '12345']))
            ->assertOk()
            ->assertSee('abc123', false)
            ->assertSee('12345', false);
    }

    private function tokenFromSentMail(): string
    {
        $token = null;
        Mail::assertSent(LegacyPasswordResetMail::class, function ($mail) use (&$token) {
            // The token is the path segment: /password-reset/{token}?username=...
            preg_match('#/password-reset/([^/?]+)#', $mail->resetUrl, $m);
            $token = urldecode($m[1] ?? '');

            return true;
        });

        return $token;
    }
}
