<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\StudyLeaveIntention;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudyLeaveIntention>
 */
class StudyLeaveIntentionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'academic' => true,
            'research_area' => fake()->sentence(4),
            'institution' => fake()->company().' University',
            'duration_months' => fake()->randomElement([6, 12, 24, 36]),
            'rationale' => fake()->paragraph(),
            'status' => 'pending_hod',
        ];
    }

    public function nonAcademic(): static
    {
        return $this->state(fn () => ['academic' => false]);
    }

    public function approved(): static
    {
        return $this->state(fn () => ['status' => StudyLeaveIntention::STATUS_APPROVED, 'decided_at' => now()]);
    }
}
