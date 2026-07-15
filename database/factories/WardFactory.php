<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\Ward;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ward>
 */
class WardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'full_name' => fake()->name(),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-1 year'),
            'relationship' => fake()->randomElement(Ward::RELATIONSHIPS),
            'gender' => fake()->randomElement(Ward::GENDERS),
            'status' => Ward::STATUS_PENDING,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['status' => Ward::STATUS_VERIFIED, 'verified_at' => now()]);
    }
}
