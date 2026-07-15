<?php

namespace Database\Factories;

use App\Models\JobPosition;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffPosition>
 */
class StaffPositionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'job_position_id' => JobPosition::factory(),
            'start_date' => fake()->dateTimeBetween('-3 years', '-1 month'),
            'end_date' => null,
        ];
    }
}
