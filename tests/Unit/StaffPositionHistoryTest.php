<?php

namespace Tests\Unit;

use App\Models\JobPosition;
use App\Models\Staff;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StaffPositionHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigning_a_position_sets_the_current_position_and_group(): void
    {
        $staff = Staff::factory()->create();
        $lecturer = JobPosition::factory()->seniorMember()->create();

        $staff->assignPosition($lecturer);

        $this->assertSame($lecturer->id, $staff->fresh()->currentPosition->job_position_id);
        $this->assertSame('SM', $staff->fresh()->staffGroup());
        $this->assertTrue($staff->fresh()->isSeniorMember());
    }

    public function test_promotion_closes_previous_assignment_and_logs_a_new_row(): void
    {
        $staff = Staff::factory()->create();
        $junior = JobPosition::factory()->juniorStaff()->create();
        $senior = JobPosition::factory()->seniorStaff()->create();

        $staff->assignPosition($junior, Carbon::parse('2023-01-01'));
        $staff->assignPosition($senior, Carbon::parse('2025-06-01'));

        $this->assertCount(2, $staff->positions);

        $previous = $staff->positions()->where('job_position_id', $junior->id)->first();
        $this->assertEquals('2025-06-01', $previous->end_date->toDateString());

        $current = $staff->fresh()->currentPosition;
        $this->assertSame($senior->id, $current->job_position_id);
        $this->assertNull($current->end_date);
        $this->assertSame('SS', $staff->fresh()->staffGroup());
    }

    public function test_reassigning_the_same_position_is_a_no_op(): void
    {
        $staff = Staff::factory()->create();
        $position = JobPosition::factory()->create();

        $staff->assignPosition($position);
        $staff->assignPosition($position);

        $this->assertCount(1, $staff->positions);
    }

    public function test_staff_with_no_position_has_no_group(): void
    {
        $staff = Staff::factory()->create();

        $this->assertNull($staff->staffGroup());
        $this->assertFalse($staff->isSeniorMember());
    }
}
