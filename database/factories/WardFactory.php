<?php

namespace Database\Factories;

use App\Models\Staff;
use App\Models\Ward;
use App\Services\DependantRegistry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ward>
 */
class WardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'full_name' => fake()->name(),
            'date_of_birth' => fake()->dateTimeBetween('-18 years', '-1 year'),
            'relationship' => fake()->randomElement(Ward::RELATIONSHIPS),
            'gender' => fake()->randomElement(Ward::GENDERS),
            'status' => Ward::STATUS_PENDING,
        ];
    }

    public function verified(): static
    {
        return $this->state(fn () => ['status' => Ward::STATUS_VERIFIED, 'verified_at' => now()]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => Ward::STATUS_REJECTED,
            'dependant_no' => null,
            'rejection_reason' => 'Insufficient documentation.',
        ]);
    }

    public function deceased(?string $on = null): static
    {
        return $this->state(fn () => ['deceased_on' => $on ?? now()->subMonth()->toDateString()]);
    }

    public function relationship(string $relationship): static
    {
        return $this->state(fn () => ['relationship' => $relationship]);
    }

    public function spouse(): static
    {
        return $this->relationship(Ward::RELATIONSHIP_SPOUSE);
    }

    public function child(): static
    {
        return $this->relationship(Ward::RELATIONSHIP_CHILD);
    }

    public function legalWard(): static
    {
        return $this->relationship(Ward::RELATIONSHIP_WARD);
    }

    /**
     * Give the dependant the number the registry would assign, as registering through the form
     * would. A record built without this holds no number.
     */
    public function numbered(): static
    {
        return $this->afterCreating(function (Ward $ward) {
            $ward->update([
                'dependant_no' => app(DependantRegistry::class)->nextNumberFor($ward->staff, $ward->relationship),
            ]);
        });
    }
}
