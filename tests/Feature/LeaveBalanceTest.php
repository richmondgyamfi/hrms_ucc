<?php

namespace Tests\Feature;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Staff;
use App\Services\LeaveBalanceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LeaveBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_remaining_balance_subtracts_approved_days_in_the_year(): void
    {
        $staff = Staff::factory()->create();
        $annual = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        LeaveApplication::factory()->approved()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $annual->id,
            'start_date' => Carbon::parse('2026-02-01'),
            'end_date' => Carbon::parse('2026-02-05'),
            'days' => 5,
        ]);

        $service = new LeaveBalanceService;

        $this->assertSame(5, $service->usedDays($staff, $annual, 2026));
        $this->assertSame(17, $service->remainingDays($staff, $annual, 2026));
    }

    public function test_pending_applications_do_not_reduce_balance(): void
    {
        $staff = Staff::factory()->create();
        $annual = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        LeaveApplication::factory()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $annual->id,
            'days' => 5,
            'start_date' => Carbon::parse('2026-02-01'),
            'end_date' => Carbon::parse('2026-02-05'),
        ]);

        $service = new LeaveBalanceService;

        $this->assertSame(0, $service->usedDays($staff, $annual, 2026));
        $this->assertSame(22, $service->remainingDays($staff, $annual, 2026));
    }

    public function test_approved_days_in_a_different_year_are_ignored(): void
    {
        $staff = Staff::factory()->create();
        $annual = LeaveType::factory()->create(['slug' => 'annual', 'annual_entitlement_days' => 22]);

        LeaveApplication::factory()->approved()->create([
            'staff_id' => $staff->id,
            'leave_type_id' => $annual->id,
            'start_date' => Carbon::parse('2025-02-01'),
            'end_date' => Carbon::parse('2025-02-05'),
            'days' => 5,
        ]);

        $service = new LeaveBalanceService;

        $this->assertSame(22, $service->remainingDays($staff, $annual, 2026));
    }
}
