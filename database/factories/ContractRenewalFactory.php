<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Staff;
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
}
