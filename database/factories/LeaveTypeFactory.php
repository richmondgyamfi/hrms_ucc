<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['Annual', 'Sick', 'Maternity', 'Compassionate', 'Special']).' Leave';

        return [
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
            'annual_entitlement_days' => fake()->numberBetween(5, 30),
            'active' => true,
        ];
    }
}
