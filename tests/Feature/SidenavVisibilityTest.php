<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidenavVisibilityTest extends TestCase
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
        Staff::factory()->create(['user_id' => $user->id]);

        return $user;
    }

    public function test_staff_sees_only_staff_group(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Leave Application')      // Staff group
            ->assertSee('Ward Registration')
            ->assertDontSee('HR Dashboard')       // HR group hidden
            ->assertDontSee('Management Dashboard')// Management group hidden
            ->assertDontSee('Job Management');     // Administration hidden
    }

    public function test_hr_sees_hr_group(): void
    {
        $this->actingAs($this->userWithRole('hr'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('HR Dashboard')
            ->assertSee('Reports')
            ->assertSee('Ward Verification')
            ->assertSee('Leave Application')       // still sees own self-service
            ->assertDontSee('Management Dashboard')
            ->assertDontSee('Job Management');
    }

    public function test_management_sees_management_group_only(): void
    {
        $this->actingAs($this->userWithRole('management'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Management Dashboard')
            ->assertDontSee('HR Dashboard')
            ->assertDontSee('Job Management');
    }

    public function test_hod_sees_only_hod_stage_links(): void
    {
        $this->actingAs($this->userWithRole('hod'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Promotion (HOD)')
            ->assertSee('Clearance')               // HOD is a clearance unit
            ->assertDontSee('Promotion (Dean)')
            ->assertDontSee('Promotion (Registrar)');
    }

    public function test_library_officer_sees_clearance_but_not_hr_admin_items(): void
    {
        $this->actingAs($this->userWithRole('library'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Clearance')               // clearance queue item (item-level role)
            ->assertDontSee('Add Staff')           // hr-only item
            ->assertDontSee('HR Dashboard');
    }

    public function test_admin_sees_administration_group(): void
    {
        $this->actingAs($this->userWithRole('admin'))->get('/staff/dashboard')
            ->assertOk()
            ->assertSee('Job Management')
            ->assertSee('HR Dashboard')            // admin sees everything
            ->assertSee('Management Dashboard');
    }
}
