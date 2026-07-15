<?php

namespace Database\Factories;

use App\Models\PartTimeClaim;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PartTimeClaim>
 */
class PartTimeClaimFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'title' => 'Part-time teaching '.fake()->randomElement(['Semester 1', 'Semester 2']),
            'period' => fake()->randomElement(['2025/2026 Sem 1', '2025/2026 Sem 2']),
            'department' => fake()->randomElement(['Mathematics', 'Computer Science', 'Economics']),
            'total_amount' => 0,
            'status' => PartTimeClaim::statusForStage('hod'),
        ];
    }

    public function atStage(string $stage): static
    {
        return $this->state(fn () => ['status' => PartTimeClaim::statusForStage($stage)]);
    }

    public function paid(): static
    {
        return $this->state(fn () => ['status' => PartTimeClaim::STATUS_PAID, 'paid_at' => now()]);
    }
}
