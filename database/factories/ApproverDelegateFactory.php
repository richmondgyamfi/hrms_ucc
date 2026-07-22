<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApproverDelegate>
 */
class ApproverDelegateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'principal_user_id' => User::factory(),
            'delegate_user_id' => User::factory(),
            'module' => null,
            'active' => true,
        ];
    }

    public function forModule(string $module): static
    {
        return $this->state(fn () => ['module' => $module]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['active' => false]);
    }
}
