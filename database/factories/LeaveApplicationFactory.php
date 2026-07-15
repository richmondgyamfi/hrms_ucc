<?php

namespace Database\Factories;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaveApplication>
 */
class LeaveApplicationFactory extends Factory
{
    public function definition(): array
    {
        $start = Carbon::instance(fake()->dateTimeBetween('-2 months', '+2 months'));
        $end = $start->copy()->addDays(2);

        return [
            'staff_id' => Staff::factory(),
            'leave_type_id' => LeaveType::factory(),
            'start_date' => $start,
            'end_date' => $end,
            'days' => 3,
            'reason' => fake()->sentence(),
            'status' => LeaveApplication::STATUS_PENDING_HOD,
        ];
    }

    public function pendingHr(): static
    {
        return $this->state(fn () => ['status' => LeaveApplication::STATUS_PENDING_HR]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => LeaveApplication::STATUS_APPROVED,
            'hod_acted_at' => now(),
            'hr_acted_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => LeaveApplication::STATUS_REJECTED,
            'rejection_reason' => fake()->sentence(),
        ]);
    }
}
