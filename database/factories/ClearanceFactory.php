<?php

namespace Database\Factories;

use App\Models\Clearance;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Clearance>
 */
class ClearanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'type' => fake()->randomElement(Clearance::TYPES),
            'reason' => fake()->sentence(),
            'forwarding_address' => fake()->address(),
            'status' => Clearance::STATUS_IN_PROGRESS,
        ];
    }
}
