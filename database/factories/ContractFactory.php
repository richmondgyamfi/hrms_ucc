<?php

namespace Database\Factories;

use App\Models\Contract;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contract>
 */
class ContractFactory extends Factory
{
    public function definition(): array
    {
        $start = Carbon::today()->subYears(2);

        return [
            'staff_id' => Staff::factory(),
            'start_date' => $start,
            'end_date' => $start->copy()->addYears(3),
            'term_years' => 3,
            'status' => Contract::STATUS_ACTIVE,
        ];
    }

    public function expiringInMonths(int $months): static
    {
        return $this->state(fn () => [
            'start_date' => Carbon::today()->subYears(1),
            'end_date' => Carbon::today()->addMonths($months),
        ]);
    }

    public function expiringInYears(int $years): static
    {
        return $this->state(fn () => [
            'start_date' => Carbon::today(),
            'end_date' => Carbon::today()->addYears($years),
        ]);
    }
}
