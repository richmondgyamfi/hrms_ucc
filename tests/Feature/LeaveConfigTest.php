<?php

namespace Tests\Feature;

use App\Models\Holiday;
use App\Models\LeaveApplication;
use App\Models\LeaveGroupRule;
use App\Models\LeaveType;
use App\Models\LeaveTypeEntitlement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsOrgTree;
use Tests\TestCase;

class LeaveConfigTest extends TestCase
{
    use BuildsOrgTree, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
    }

    private function hr(): User
    {
        return $this->userWithRole('hr');
    }

    public function test_hr_can_add_a_holiday(): void
    {
        $this->actingAs($this->hr())->post(route('leave.holidays.store'), [
            'name' => 'Christmas Day',
            'date' => '2026-12-25',
            'category' => 'statutory',
            'deduct_from_leave' => '1',
        ])->assertRedirect(route('leave.leaveconfig', ['year' => 2026]));

        $this->assertDatabaseHas('holidays', [
            'name' => 'Christmas Day',
            'deduct_from_leave' => true,
        ]);
    }

    public function test_two_holidays_cannot_share_a_date(): void
    {
        Holiday::factory()->on('2026-12-25')->create();

        $this->actingAs($this->hr())->post(route('leave.holidays.store'), [
            'name' => 'Another Christmas',
            'date' => '2026-12-25',
            'category' => 'statutory',
        ])->assertSessionHasErrors('date');
    }

    public function test_a_holiday_can_be_marked_as_not_deducted(): void
    {
        $this->actingAs($this->hr())->post(route('leave.holidays.store'), [
            'name' => 'Founders Day Observance',
            'date' => '2026-09-21',
            'category' => 'university',
            // checkbox unticked: absent from the request entirely
        ]);

        $this->assertDatabaseHas('holidays', [
            'name' => 'Founders Day Observance',
            'deduct_from_leave' => false,
        ]);
    }

    public function test_non_hr_cannot_reach_leave_config(): void
    {
        $this->actingAs($this->userWithRole('staff'))
            ->get(route('leave.leaveconfig'))
            ->assertForbidden();
    }

    public function test_config_page_renders_for_hr(): void
    {
        $this->seed(\Database\Seeders\LeaveTypeSeeder::class);
        Holiday::factory()->on('2026-12-25')->create(['name' => 'Christmas Day']);

        $this->actingAs($this->hr())->get(route('leave.leaveconfig', ['year' => 2026]))
            ->assertOk()
            ->assertSee('Holiday Calendar')
            ->assertSee('Christmas Day')
            ->assertSee('Entitlements by Staff Group')
            ->assertSee('How Days Are Counted')
            ->assertSee('Annual Leave');
    }

    public function test_hr_can_set_entitlements_per_staff_group(): void
    {
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        $this->actingAs($this->hr())->put(route('leave.entitlements.update'), [
            'entitlements' => [
                $type->id => ['SM' => 30, 'SS' => 22, 'JS' => 15],
            ],
        ])->assertRedirect(route('leave.leaveconfig'));

        $this->assertSame(30, $type->fresh()->entitlementFor('SM'));
        $this->assertSame(22, $type->fresh()->entitlementFor('SS'));
        $this->assertSame(15, $type->fresh()->entitlementFor('JS'));
    }

    public function test_a_group_with_no_figure_falls_back_to_the_types_default(): void
    {
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);
        LeaveTypeEntitlement::where('leave_type_id', $type->id)->delete();

        $this->assertSame(22, $type->fresh()->entitlementFor('SM'));
        $this->assertSame(22, $type->fresh()->entitlementFor(null));
    }

    public function test_hr_can_change_which_groups_are_charged_for_weekends(): void
    {
        $this->actingAs($this->hr())->put(route('leave.grouprules.update'), [
            'rules' => [
                'SM' => ['counts_weekends' => '1'],
                'SS' => ['counts_weekends' => '1'],
                // JS omitted: unticked checkboxes are not submitted
            ],
        ])->assertRedirect(route('leave.leaveconfig'));

        $this->assertTrue(LeaveGroupRule::countsWeekendsFor('SM'));
        $this->assertTrue(LeaveGroupRule::countsWeekendsFor('SS'));
        $this->assertFalse(LeaveGroupRule::countsWeekendsFor('JS'));
    }

    public function test_adding_a_holiday_recounts_pending_and_approved_leave(): void
    {
        $org = $this->headedAcademicTree();
        [$user, $staff] = $this->staffIn($org['tree']['department'], 'SS');
        $type = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        // Mon 1 to Fri 5 June 2026 = 5 working days.
        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
        ]);
        $pending = LeaveApplication::first();
        $this->assertSame(5, $pending->days);

        $approved = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
            'days' => 5,
            'status' => LeaveApplication::STATUS_APPROVED,
        ]);

        $rejected = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
            'days' => 5,
            'status' => LeaveApplication::STATUS_REJECTED,
        ]);

        $this->actingAs($this->hr())->post(route('leave.holidays.store'), [
            'name' => 'Mid-year Holiday',
            'date' => '2026-06-03',
            'category' => 'statutory',
            'deduct_from_leave' => '1',
        ]);

        $this->assertSame(4, $pending->fresh()->days, 'A pending application is re-counted.');
        $this->assertSame(4, $approved->fresh()->days, 'An approved application is re-counted too.');
        $this->assertSame(5, $rejected->fresh()->days, 'A rejected application never cost days, so it is left alone.');
    }

    public function test_a_holiday_that_is_not_deducted_leaves_existing_leave_alone(): void
    {
        $org = $this->headedAcademicTree();
        [, $staff] = $this->staffIn($org['tree']['department'], 'SS');
        $type = LeaveType::factory()->create();

        $application = LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
            'days' => 5,
            'status' => LeaveApplication::STATUS_APPROVED,
        ]);

        $this->actingAs($this->hr())->post(route('leave.holidays.store'), [
            'name' => 'Observance Only',
            'date' => '2026-06-03',
            'category' => 'university',
        ]);

        $this->assertSame(5, $application->fresh()->days);
    }

    public function test_removing_a_holiday_recounts_the_year_back(): void
    {
        $org = $this->headedAcademicTree();
        [$user] = $this->staffIn($org['tree']['department'], 'SS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);
        $holiday = Holiday::factory()->on('2026-06-03')->create();

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05',
        ]);
        $application = LeaveApplication::first();
        $this->assertSame(4, $application->days);

        $this->actingAs($this->hr())->delete(route('leave.holidays.destroy', $holiday));

        $this->assertSame(5, $application->fresh()->days, 'The day is charged again once the holiday goes.');
    }

    public function test_submitting_records_a_resumption_date_that_is_a_working_day(): void
    {
        $org = $this->headedAcademicTree();
        [$user] = $this->staffIn($org['tree']['department'], 'SS');
        $type = LeaveType::factory()->create(['annual_entitlement_days' => 22]);
        Holiday::factory()->on('2026-06-08')->create(); // the Monday after

        $this->actingAs($user)->post('/staff/leaveapplication', [
            'leave_type_id' => $type->id,
            'start_date' => '2026-06-01',
            'end_date' => '2026-06-05', // Friday
        ]);

        $this->assertSame(
            '2026-06-09',
            LeaveApplication::first()->resumption_date->toDateString(),
            'Friday end, Monday is a holiday, so resumption is the Tuesday.',
        );
    }
}
