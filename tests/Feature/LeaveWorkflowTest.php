<?php

namespace Tests\Feature;

use App\Models\JobPosition;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function staffUser(string $group = 'SS'): array
    {
        $user = User::factory()->create(['role' => 'staff']);
        $staff = Staff::factory()->create(['user_id' => $user->id]);
        $staff->assignPosition(JobPosition::factory()->create(['staff_group' => $group]));

        return [$user, $staff];
    }

    private function userWithRole(string $slug): User
    {
        $user = User::factory()->create(['role' => $slug]);
        $user->roles()->attach(Role::where('slug', $slug)->first());

        return $user;
    }

    public function test_staff_can_submit_a_leave_application(): void
    {
        [$user, $staff] = $this->staffUser('SS');
        LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        $response = $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => LeaveType::first()->id,
            'start_date' => '2026-06-01', // Monday
            'end_date' => '2026-06-05',   // Friday => 5 working days
            'reason' => 'Vacation',
        ]);

        $response->assertRedirect(route('staff.leaveapplication'));

        $this->assertDatabaseHas('leave_applications', [
            'staff_id' => $staff->id,
            'days' => 5,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
    }

    public function test_senior_member_application_counts_weekends(): void
    {
        [$user, $staff] = $this->staffUser('SM');
        LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => LeaveType::first()->id,
            'start_date' => '2026-06-01', // Monday
            'end_date' => '2026-06-07',   // Sunday => 7 calendar days
        ]);

        $this->assertDatabaseHas('leave_applications', ['staff_id' => $staff->id, 'days' => 7]);
    }

    public function test_application_exceeding_balance_is_rejected(): void
    {
        [$user, $staff] = $this->staffUser('SS');
        LeaveType::factory()->create(['slug' => 'special', 'annual_entitlement_days' => 3]);

        $response = $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => LeaveType::first()->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05', // 5 working days > 3 entitlement
        ]);

        $response->assertSessionHasErrors('leave_type_id');
        $this->assertDatabaseCount('leave_applications', 0);
    }

    public function test_full_approval_chain_hod_then_hr(): void
    {
        [, $staff] = $this->staffUser('SS');
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);
        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);

        $hod = $this->userWithRole('hod');
        $hr = $this->userWithRole('hr');

        // HOD approves -> pending HR
        $this->actingAs($hod)->post(route('leave.hod.action', $application), ['decision' => 'approve'])
            ->assertRedirect(route('leave.hodapproval'));
        $this->assertSame(LeaveApplication::STATUS_PENDING_HR, $application->fresh()->status);
        $this->assertSame($hod->id, $application->fresh()->hod_id);

        // HR approves -> approved
        $this->actingAs($hr)->post(route('leave.hr.action', $application), ['decision' => 'approve'])
            ->assertRedirect(route('leave.hrleaveapproval'));
        $this->assertSame(LeaveApplication::STATUS_APPROVED, $application->fresh()->status);
        $this->assertSame($hr->id, $application->fresh()->hr_id);
    }

    public function test_hod_can_reject_with_reason(): void
    {
        [, $staff] = $this->staffUser('SS');
        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
        $hod = $this->userWithRole('hod');

        $this->actingAs($hod)->post(route('leave.hod.action', $application), [
            'decision' => 'reject',
            'rejection_reason' => 'Understaffed that week',
        ]);

        $fresh = $application->fresh();
        $this->assertSame(LeaveApplication::STATUS_REJECTED, $fresh->status);
        $this->assertSame('Understaffed that week', $fresh->rejection_reason);
    }

    public function test_hod_reject_requires_reason(): void
    {
        [, $staff] = $this->staffUser('SS');
        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
        $hod = $this->userWithRole('hod');

        $this->actingAs($hod)->post(route('leave.hod.action', $application), ['decision' => 'reject'])
            ->assertSessionHasErrors('rejection_reason');
        $this->assertSame(LeaveApplication::STATUS_PENDING_HOD, $application->fresh()->status);
    }

    public function test_non_hod_cannot_action_hod_stage(): void
    {
        [, $staff] = $this->staffUser('SS');
        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
        $randomStaff = $this->userWithRole('staff');

        $this->actingAs($randomStaff)->post(route('leave.hod.action', $application), ['decision' => 'approve'])
            ->assertForbidden();
    }

    public function test_hr_cannot_action_application_still_pending_hod(): void
    {
        [, $staff] = $this->staffUser('SS');
        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);
        $hr = $this->userWithRole('hr');

        $this->actingAs($hr)->post(route('leave.hr.action', $application), ['decision' => 'approve'])
            ->assertStatus(422);
    }

    public function test_guest_is_redirected_from_leave_pages(): void
    {
        $this->get('/staff/leaveapplication')->assertRedirect(route('login'));
    }

    public function test_staff_leave_page_renders_with_balances(): void
    {
        [$user] = $this->staffUser('SS');
        LeaveType::factory()->create(['slug' => 'annual', 'name' => 'Annual Leave', 'annual_entitlement_days' => 22]);

        $this->actingAs($user)->get('/staff/leaveapplication')
            ->assertOk()
            ->assertSee('Apply for Leave')
            ->assertSee('Annual Leave');
    }

    public function test_hod_and_hr_approval_pages_render(): void
    {
        [, $staff] = $this->staffUser('SS');
        LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => LeaveType::factory()->create()->id,
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ]);

        $this->actingAs($this->userWithRole('hod'))->get('/hodleaveapproval')
            ->assertOk()->assertSee('HOD Leave Approval');

        $this->actingAs($this->userWithRole('hr'))->get('/hrleaveapproval')
            ->assertOk()->assertSee('HR Leave Approval');
    }
}
