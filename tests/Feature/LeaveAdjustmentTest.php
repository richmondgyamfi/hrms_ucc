<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\LeaveAdjustment;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\User;
use App\Services\LeaveBalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class LeaveAdjustmentTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    /** @var array{college: Department, faculty: Department, department: Department} */
    private array $tree;

    private User $hodUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $org = $this->headedAcademicTree();
        $this->tree = $org['tree'];
        $this->hodUser = $org['hod'];
    }

    private function hr(): User
    {
        return $this->userWithRole('hr');
    }

    private function balances(): LeaveBalanceService
    {
        return app(LeaveBalanceService::class);
    }

    public function test_hr_can_carry_days_into_a_year_and_the_balance_grows(): void
    {
        [, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);

        $this->assertSame(22, $this->balances()->remainingDays($staff, $type, 2026));

        $this->actingAs($this->hr())->post(route('leave.adjustments.carryover'), [
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
            'days' => 5,
            'reference' => 'REG/LTR/2026/114',
        ])->assertRedirect(route('leave.adjustments', ['year' => 2026]));

        $this->assertSame(27, $this->balances()->remainingDays($staff, $type, 2026));
    }

    public function test_a_carry_over_needs_the_letter_reference(): void
    {
        [, $staff] = $this->staffIn($this->tree['department']);
        $type = LeaveType::factory()->create();

        $this->actingAs($this->hr())->post(route('leave.adjustments.carryover'), [
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
            'days' => 5,
        ])->assertSessionHasErrors('reference');

        $this->assertDatabaseCount('leave_adjustments', 0);
    }

    public function test_only_hr_can_record_a_carry_over(): void
    {
        [, $staff] = $this->staffIn($this->tree['department']);
        $type = LeaveType::factory()->create();

        $this->actingAs($this->hodUser)->post(route('leave.adjustments.carryover'), [
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
            'days' => 5,
            'reference' => 'X',
        ])->assertForbidden();
    }

    public function test_a_hods_excess_notice_moves_nothing_until_hr_approves(): void
    {
        [, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);
        $nextYear = Carbon::now()->year + 1;

        $this->actingAs($this->hodUser)->post(route('leave.adjustments.excess'), [
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'days' => 3,
            'reason' => 'Took three days past entitlement over the vacation.',
        ]);

        $adjustment = LeaveAdjustment::firstOrFail();
        $this->assertSame(LeaveAdjustment::STATUS_PENDING_HR, $adjustment->status);
        $this->assertSame(-3, $adjustment->days, 'The notice is stored as a debit.');
        $this->assertSame($nextYear, $adjustment->year, 'Excess days come off the following year.');
        $this->assertSame(
            22,
            $this->balances()->remainingDays($staff, $type, $nextYear),
            'A pending notice must not move the balance.',
        );

        $this->actingAs($this->hr())->post(route('leave.adjustments.decide', $adjustment), [
            'decision' => 'approve',
        ])->assertRedirect(route('leave.adjustments'));

        $this->assertSame(19, $this->balances()->remainingDays($staff, $type, $nextYear));
    }

    public function test_a_rejected_notice_deducts_nothing_but_is_kept(): void
    {
        [, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);
        $adjustment = LeaveAdjustment::factory()->pendingExcess(4)->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2027,
        ]);

        $this->actingAs($this->hr())->post(route('leave.adjustments.decide', $adjustment), [
            'decision' => 'reject',
            'decision_note' => 'Approved absence, not excess leave.',
        ]);

        $fresh = $adjustment->fresh();
        $this->assertSame(LeaveAdjustment::STATUS_REJECTED, $fresh->status);
        $this->assertSame('Approved absence, not excess leave.', $fresh->decision_note);
        $this->assertSame(22, $this->balances()->remainingDays($staff, $type, 2027));
        // The rejected notice stays on file for reporting rather than being deleted.
        $this->assertDatabaseCount('leave_adjustments', 1);
    }

    public function test_rejecting_a_notice_requires_a_note(): void
    {
        $adjustment = LeaveAdjustment::factory()->pendingExcess()->create();

        $this->actingAs($this->hr())->post(route('leave.adjustments.decide', $adjustment), [
            'decision' => 'reject',
        ])->assertSessionHasErrors('decision_note');
    }

    public function test_a_notice_cannot_be_decided_twice(): void
    {
        $adjustment = LeaveAdjustment::factory()->approvedExcess()->create();

        $this->actingAs($this->hr())->post(route('leave.adjustments.decide', $adjustment), [
            'decision' => 'approve',
        ])->assertStatus(422);
    }

    public function test_a_hod_cannot_raise_a_notice_for_another_units_staff(): void
    {
        $otherDepartment = Department::factory()->department()->under($this->tree['faculty'])->create();
        [, $otherStaff] = $this->staffIn($otherDepartment, 'SS');
        $type = LeaveType::factory()->create();

        $this->actingAs($this->hodUser)->post(route('leave.adjustments.excess'), [
            'staff_id' => $otherStaff->id,
            'leave_type_id' => $type->id,
            'days' => 2,
            'reason' => 'Not my department.',
        ])->assertForbidden();

        $this->assertDatabaseCount('leave_adjustments', 0);
    }

    public function test_a_plain_staff_member_cannot_raise_a_notice(): void
    {
        [, $staff] = $this->staffIn($this->tree['department']);
        $type = LeaveType::factory()->create();

        $this->actingAs($this->userWithRole('staff'))->post(route('leave.adjustments.excess'), [
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'days' => 2,
            'reason' => 'Trying it on.',
        ])->assertForbidden();
    }

    public function test_carried_days_let_a_staff_member_apply_beyond_the_base_entitlement(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 3]);

        LeaveAdjustment::factory()->carryOver(5)->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
        ]);

        // 5 working days: over the base 3, but within 3 + 5 carried.
        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
        ])->assertRedirect(route('staff.leaveapplication'));

        $this->assertDatabaseHas('leave_applications', ['staff_id' => $staff->id, 'days' => 5]);
    }

    public function test_an_approved_deduction_reduces_what_can_be_applied_for(): void
    {
        [$user, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 6]);

        LeaveAdjustment::factory()->approvedExcess(4)->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
        ]);

        // 6 − 4 deducted = 2 days left, so a 5-day request must be refused.
        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
        ])->assertSessionHasErrors('leave_type_id');

        $this->assertDatabaseCount('leave_applications', 0);
    }

    public function test_the_balance_summary_reports_adjustments_separately(): void
    {
        [, $staff] = $this->staffIn($this->tree['department'], 'SS');
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);
        LeaveAdjustment::factory()->carryOver(5)->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
        ]);
        LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-02',
            'days' => 2,
            'status' => LeaveApplication::STATUS_APPROVED,
        ]);

        $summary = $this->balances()->summary($staff, 2026)['annual'];

        $this->assertSame(22, $summary['entitlement']);
        $this->assertSame(5, $summary['adjustments']);
        $this->assertSame(2, $summary['used']);
        $this->assertSame(25, $summary['remaining']);
    }

    public function test_entitlement_follows_the_staff_group(): void
    {
        [, $senior] = $this->staffIn($this->tree['department'], 'SM');
        [, $junior] = $this->staffIn($this->tree['department'], 'JS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);

        $this->actingAs($this->hr())->put(route('leave.entitlements.update'), [
            'entitlements' => [$type->id => ['SM' => 30, 'SS' => 22, 'JS' => 15]],
        ]);

        $this->assertSame(30, $this->balances()->entitlementDays($senior, $type->fresh()));
        $this->assertSame(15, $this->balances()->entitlementDays($junior, $type->fresh()));
    }

    public function test_adjustments_page_renders_for_hr(): void
    {
        LeaveAdjustment::factory()->pendingExcess()->create();

        $this->actingAs($this->hr())->get(route('leave.adjustments'))
            ->assertOk()
            ->assertSee('Notices Awaiting HR')
            ->assertSee('Record a Carry-over');
    }

    public function test_non_hr_cannot_see_the_adjustments_page(): void
    {
        $this->actingAs($this->userWithRole('staff'))
            ->get(route('leave.adjustments'))
            ->assertForbidden();
    }
}
