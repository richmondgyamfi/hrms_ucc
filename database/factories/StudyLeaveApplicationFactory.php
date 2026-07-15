<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\StudyLeaveIntention;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudyLeaveApplication>
 */
class StudyLeaveApplicationFactory extends Factory
{
    public function definition(): array
    {
        $start = Carbon::now()->addMonth();

        return [
            'staff_id' => Staff::factory(),
            'study_leave_intention_id' => StudyLeaveIntention::factory()->approved(),
            'academic' => true,
            'program' => 'PhD in '.fake()->words(2, true),
            'institution' => fake()->company().' University',
            'start_date' => $start,
            'end_date' => $start->copy()->addYears(2),
            'funding_type' => 'full',
            'sponsor' => null,
            'bond_years' => 4,
            'status' => 'pending_hod',
        ];
    }

    public function nonAcademic(): static
    {
        return $this->state(fn () => ['academic' => false]);
    }
}
