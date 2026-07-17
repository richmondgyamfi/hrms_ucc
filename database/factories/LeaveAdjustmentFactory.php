<?php

namespace Database\Factories;

use App\Models\LeaveAdjustment;
use App\Models\LeaveType;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaveAdjustment>
 */
class LeaveAdjustmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'leave_type_id' => LeaveType::factory(),
            'year' => Carbon::now()->year,
            'days' => 5,
            'type' => LeaveAdjustment::TYPE_CARRY_OVER,
            'status' => LeaveAdjustment::STATUS_APPROVED,
            'reference' => 'REG/LTR/'.fake()->numberBetween(100, 999),
            'reason' => null,
            'requested_by' => User::factory(),
            'decided_by' => User::factory(),
            'decided_at' => now(),
        ];
    }

    public function carryOver(int $days = 5): static
    {
        return $this->state(fn () => [
            'type' => LeaveAdjustment::TYPE_CARRY_OVER,
            'days' => abs($days),
        ]);
    }

    /** A HOD's notice, not yet decided by HR — so it moves no balance. */
    public function pendingExcess(int $days = 3): static
    {
        return $this->state(fn () => [
            'type' => LeaveAdjustment::TYPE_EXCESS_DEDUCTION,
            'days' => -abs($days),
            'status' => LeaveAdjustment::STATUS_PENDING_HR,
            'reference' => null,
            'reason' => 'Took extra days over the vacation period.',
            'decided_by' => null,
            'decided_at' => null,
        ]);
    }

    public function approvedExcess(int $days = 3): static
    {
        return $this->pendingExcess($days)->state(fn () => [
            'status' => LeaveAdjustment::STATUS_APPROVED,
            'decided_by' => User::factory(),
            'decided_at' => now(),
        ]);
    }

    public function forYear(int $year): static
    {
        return $this->state(fn () => ['year' => $year]);
    }
}
