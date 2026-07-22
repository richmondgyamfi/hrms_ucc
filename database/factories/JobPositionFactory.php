<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JobPosition>
 */
class JobPositionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->unique()->jobTitle(),
            'type' => fake()->randomElement(['ACADEMIC', 'NON-ACADEMIC']),
            'staff_group' => fake()->randomElement(['JS', 'SS', 'SM']),
            // unit_id was dropped from the table; writing it here fails every insert.
            'rank_years' => fake()->numberBetween(0, 5),
        ];
    }

    public function seniorMember(): static
    {
        return $this->state(fn () => ['staff_group' => 'SM']);
    }

    public function seniorStaff(): static
    {
        return $this->state(fn () => ['staff_group' => 'SS']);
    }

    public function juniorStaff(): static
    {
        return $this->state(fn () => ['staff_group' => 'JS']);
    }
}
