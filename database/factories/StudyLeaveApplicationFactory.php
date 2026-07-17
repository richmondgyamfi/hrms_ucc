<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use App\Models\User;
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

    /**
     * Resolve and snapshot the approval chain, as submitting through the controller would.
     * A record built without this has no chain and cannot be approved.
     */
    public function routed(): static
    {
        return $this->afterCreating(fn (StudyLeaveApplication $application) => $application->buildApprovalChain());
    }

    /**
     * Snapshot the chain, then wind it forward to the given stage by approving the earlier steps.
     */
    public function routedAtStage(string $stage): static
    {
        return $this->routed()->afterCreating(function (StudyLeaveApplication $application) use ($stage) {
            if (! in_array($stage, $application->stageChain(), true)) {
                throw new \InvalidArgumentException(
                    "Stage [{$stage}] is not in this applicant's chain (".implode(' → ', $application->stageChain()).').'
                );
            }

            while ($application->currentStep()->stage !== $stage) {
                $application->approveCurrentStage($application->currentStep()->approver ?? User::factory()->create());
            }
        });
    }
}
