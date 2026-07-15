<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppraisalCycle>
 */
class AppraisalCycleFactory extends Factory
{
    public function definition(): array
    {
        $year = fake()->numberBetween(2024, 2026);

        return [
            'name' => 'Annual Appraisal '.$year.'/'.($year + 1),
            'period' => $year.'/'.($year + 1),
            'starts_on' => Carbon::create($year, 9, 1),
            'ends_on' => Carbon::create($year + 1, 8, 31),
            'open' => true,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn () => ['open' => false]);
    }
}
