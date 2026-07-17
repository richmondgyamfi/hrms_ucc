<?php

namespace Database\Factories;

use App\Models\Holiday;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Holiday>
 */
class HolidayFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true).' Day',
            'date' => Carbon::instance(fake()->dateTimeBetween('-6 months', '+6 months'))->startOfDay(),
            'category' => Holiday::CATEGORY_STATUTORY,
            'deduct_from_leave' => true,
            'note' => null,
            'created_by' => null,
        ];
    }

    public function on(string|Carbon $date): static
    {
        return $this->state(fn () => ['date' => Carbon::parse($date)->startOfDay()]);
    }

    /** A day the university marks but which is still charged against leave. */
    public function notDeducted(): static
    {
        return $this->state(fn () => ['deduct_from_leave' => false]);
    }
}
