<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\ContractRenewal;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContractRenewal>
 */
class ContractRenewalFactory extends Factory
{
    public function definition(): array
    {
        $staff = Staff::factory();

        return [
            'staff_id' => $staff,
            'contract_id' => Contract::factory(),
            'academic' => true,
            'requested_term_years' => 2,
            'justification' => fake()->paragraph(),
            'status' => 'pending_hod',
        ];
    }

    public function nonAcademic(): static
    {
        return $this->state(fn () => ['academic' => false]);
    }

    /**
     * Resolve and snapshot the approval chain, as submitting through the controller would.
     * A renewal built without this has no chain and cannot be approved.
     */
    public function routed(): static
    {
        return $this->afterCreating(fn (ContractRenewal $renewal) => $renewal->buildApprovalChain());
    }

    /**
     * Snapshot the chain, then wind it forward to the given stage by approving the earlier steps.
     */
    public function routedAtStage(string $stage): static
    {
        return $this->routed()->afterCreating(function (ContractRenewal $renewal) use ($stage) {
            if (! in_array($stage, $renewal->stageChain(), true)) {
                throw new \InvalidArgumentException(
                    "Stage [{$stage}] is not in this applicant's chain (".implode(' → ', $renewal->stageChain()).').'
                );
            }

            while ($renewal->currentStep()->stage !== $stage) {
                $renewal->approveCurrentStage($renewal->currentStep()->approver ?? User::factory()->create());
            }
        });
    }
}
