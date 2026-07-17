<?php

namespace Database\Factories;

use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Models\Staff;
use App\Models\User;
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

    /**
     * Resolve and snapshot the approval chain, as submitting through the controller would.
     * An application built without this has no chain and cannot be approved.
     */
    public function routed(): static
    {
        return $this->afterCreating(function (PromotionApplication $application) {
            $application->buildApprovalChain();
        });
    }

    /**
     * Snapshot the chain, then wind it forward to the given stage by marking the earlier steps
     * approved — for tests that need an application already partway through.
     */
    public function routedAtStage(string $stage): static
    {
        return $this->routed()->afterCreating(function (PromotionApplication $application) use ($stage) {
            if (! in_array($stage, $application->stageChain(), true)) {
                throw new \InvalidArgumentException(
                    "Stage [{$stage}] is not in this applicant's chain (".implode(' → ', $application->stageChain()).'). '
                    .'Give the org tree the heads this stage needs, or wind to a stage that exists.'
                );
            }

            while ($application->currentStep()->stage !== $stage) {
                $application->approveCurrentStage(
                    $application->currentStep()->approver ?? User::factory()->create(),
                );
            }
        });
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => PromotionApplication::STATUS_APPROVED,
            'decided_at' => now(),
        ]);
    }
}
