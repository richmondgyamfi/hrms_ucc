<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use App\Models\ServiceRequest;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceRequest>
 */
class ServiceRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'staff_id' => Staff::factory(),
            'service_category_id' => ServiceCategory::factory(),
            'scope' => 'personal',
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'priority' => fake()->randomElement(ServiceRequest::PRIORITIES),
            'status' => ServiceRequest::STATUS_OPEN,
        ];
    }

    public function department(): static
    {
        return $this->state(fn () => ['scope' => 'department', 'department' => fake()->randomElement(['Mathematics', 'ICT Directorate'])]);
    }
}
