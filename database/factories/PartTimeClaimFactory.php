<?php

namespace Database\Factories;

use App\Models\PartTimeClaim;
use App\Models\Staff;
use App\Models\User;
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

    /**
     * Resolve and snapshot the approval chain, as submitting through the controller would.
     * A claim built without this has no chain and cannot be approved.
     */
    public function routed(): static
    {
        return $this->afterCreating(fn (PartTimeClaim $claim) => $claim->buildApprovalChain());
    }

    /**
     * Snapshot the chain, then wind it forward to the given stage by approving the earlier
     * steps — for tests that need a claim already partway through.
     */
    public function routedAtStage(string $stage): static
    {
        return $this->routed()->afterCreating(function (PartTimeClaim $claim) use ($stage) {
            if (! in_array($stage, $claim->stageChain(), true)) {
                throw new \InvalidArgumentException(
                    "Stage [{$stage}] is not in this claimant's chain (".implode(' → ', $claim->stageChain()).'). '
                    .'Give the org tree the heads this stage needs, or wind to a stage that exists.'
                );
            }

            while ($claim->currentStep()->stage !== $stage) {
                $claim->approveCurrentStage($claim->currentStep()->approver ?? User::factory()->create());
            }
        });
    }
}
