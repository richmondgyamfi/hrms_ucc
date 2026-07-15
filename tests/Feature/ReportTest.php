<?php

namespace Tests\Feature;

use App\Models\PartTimeClaim;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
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

    public function test_hr_sees_report_with_real_counts(): void
    {
        Staff::factory()->count(3)->create(['status' => 'Active']);
        Staff::factory()->create(['status' => 'Retired']);

        $this->actingAs($this->userWithRole('hr'))->get('/report')
            ->assertOk()
            ->assertSee('HR Reports')
            ->assertSee('Total Staff')
            ->assertSee('4'); // 4 staff total
    }

    public function test_management_can_view_reports(): void
    {
        $this->actingAs($this->userWithRole('management'))->get('/report')->assertOk();
    }

    public function test_staff_cannot_view_reports(): void
    {
        $this->actingAs($this->userWithRole('staff'))->get('/report')->assertForbidden();
    }

    public function test_staff_csv_export_downloads(): void
    {
        Staff::factory()->create(['staff_no' => 'EXP001', 'fname' => 'Csv', 'lname' => 'Person']);

        $response = $this->actingAs($this->userWithRole('hr'))->get('/report/staff.csv');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString('EXP001', $response->streamedContent());
    }

    public function test_paid_claims_total_reflected(): void
    {
        PartTimeClaim::factory()->paid()->create(['total_amount' => 1500, 'staff_id' => Staff::factory()->create()->id]);

        $this->actingAs($this->userWithRole('hr'))->get('/report')
            ->assertOk()
            ->assertSee('1,500.00');
    }
}
