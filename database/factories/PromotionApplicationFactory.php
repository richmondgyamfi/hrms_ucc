<?php

namespace Database\Factories;

use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PromotionApplication>
 */
class PromotionApplicationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'academic' => true,
            'current_job_position_id' => JobPosition::factory(),
            'target_job_position_id' => JobPosition::factory(),
            'justification' => fake()->paragraph(),
            'years_in_rank' => fake()->numberBetween(3, 10),
            'status' => PromotionApplication::statusForStage('hod'),
        ];
    }

    public function nonAcademic(): static
    {
        return $this->state(fn () => ['academic' => false]);
    }

    public function atStage(string $stage): static
    {
        return $this->state(fn () => ['status' => PromotionApplication::statusForStage($stage)]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => PromotionApplication::STATUS_APPROVED,
            'decided_at' => now(),
        ]);
    }
}
