<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->randomElement(['IT Support', 'Procurement', 'Maintenance', 'HR Services']);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'handler_role' => fake()->randomElement(['it', 'procurement', 'maintenance', 'hr']),
            'active' => true,
        ];
    }

    public function withHandler(string $role): static
    {
        return $this->state(fn () => ['handler_role' => $role]);
    }
}
