<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\StudyLeaveIntention;
use App\Models\User;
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

    /**
     * Resolve and snapshot the approval chain, as submitting through the controller would.
     * A record built without this has no chain and cannot be approved.
     */
    public function routed(): static
    {
        return $this->afterCreating(fn (StudyLeaveIntention $intention) => $intention->buildApprovalChain());
    }

    /**
     * Snapshot the chain, then wind it forward to the given stage by approving the earlier steps.
     */
    public function routedAtStage(string $stage): static
    {
        return $this->routed()->afterCreating(function (StudyLeaveIntention $intention) use ($stage) {
            if (! in_array($stage, $intention->stageChain(), true)) {
                throw new \InvalidArgumentException(
                    "Stage [{$stage}] is not in this applicant's chain (".implode(' → ', $intention->stageChain()).').'
                );
            }

            while ($intention->currentStep()->stage !== $stage) {
                $intention->approveCurrentStage($intention->currentStep()->approver ?? User::factory()->create());
            }
        });
    }
}
