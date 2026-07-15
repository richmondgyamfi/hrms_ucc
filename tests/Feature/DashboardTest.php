<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    public function test_staff_dashboard_renders_with_cards(): void
    {
        $user = $this->userWithRole('staff');
        Staff::factory()->create(['user_id' => $user->id, 'fname' => 'Ama']);

        $this->actingAs($user)->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Welcome, Ama')
            ->assertSee('Quick Actions');
    }

    public function test_hr_dashboard_shows_pending_counts(): void
    {
        Ward::factory()->create(['staff_id' => Staff::factory()->create()->id, 'status' => 'pending']);

        $this->actingAs($this->userWithRole('hr'))->get('/hrdashboard')
            ->assertOk()
            ->assertSee('HR Dashboard')
            ->assertSee('Wards to verify');
    }

    public function test_hr_dashboard_forbidden_for_staff(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/hrdashboard')->assertForbidden();
    }

    public function test_management_dashboard_renders_for_management(): void
    {
        $this->actingAs($this->userWithRole('management'))->get('/managementdashboard')
            ->assertOk()
            ->assertSee('Management Dashboard');
    }

    public function test_management_dashboard_forbidden_for_staff(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/managementdashboard')->assertForbidden();
    }

    public function test_guest_redirected_from_dashboards(): void
    {
        $this->get('/staff/dashboard')->assertRedirect(route('login'));
        $this->get('/hrdashboard')->assertRedirect(route('login'));
    }
}
