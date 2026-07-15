<?php

namespace Tests\Feature;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function fakeGoogleUser(string $email, string $id = 'google-123', string $name = 'Kofi Mensah'): void
    {
        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => $id,
            'name' => $name,
            'email' => $email,
        ]));
    }

    public function test_redirect_route_sends_user_to_google(): void
    {
        Socialite::fake('google');

        $response = $this->get('/auth/google');

        $response->assertRedirect();
    }

    public function test_existing_user_logs_in_via_google(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@ucc.edu.gh',
            'role' => 'staff',
        ]);
        $this->fakeGoogleUser('existing@ucc.edu.gh');

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('staff.dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('google-123', $user->fresh()->google_id);
    }

    public function test_google_login_provisions_account_for_known_staff(): void
    {
        $staff = Staff::factory()->create([
            'user_id' => null,
            'email' => 'newstaff@ucc.edu.gh',
            'fname' => 'Ama',
            'lname' => 'Boateng',
            'staff_no' => 'SN-500',
        ]);
        $this->fakeGoogleUser('newstaff@ucc.edu.gh');

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('staff.dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'newstaff@ucc.edu.gh',
            'staff_no' => 'SN-500',
            'role' => 'staff',
            'google_id' => 'google-123',
        ]);

        $user = User::where('email', 'newstaff@ucc.edu.gh')->firstOrFail();
        $this->assertTrue($user->hasRole('staff'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame($user->id, $staff->fresh()->user_id);
    }

    public function test_google_login_rejected_when_no_staff_record(): void
    {
        $this->fakeGoogleUser('stranger@gmail.com');

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'stranger@gmail.com']);
    }

    public function test_admin_is_redirected_to_hr_dashboard(): void
    {
        User::factory()->create(['email' => 'boss@ucc.edu.gh', 'role' => 'hr']);
        $this->fakeGoogleUser('boss@ucc.edu.gh');

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('hr.dashboard'));
    }
}
