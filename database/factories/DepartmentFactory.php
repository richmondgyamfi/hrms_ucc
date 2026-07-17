<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Department>
 */
class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(2, true),
            'short_name' => fake()->unique()->lexify('???'),
            'type' => Department::TYPE_DEPARTMENT,
            'parent_id' => null,
            'head_staff_id' => null,
        ];
    }

    public function college(): static
    {
        return $this->state(fn () => ['type' => Department::TYPE_COLLEGE]);
    }

    public function faculty(): static
    {
        return $this->state(fn () => ['type' => Department::TYPE_FACULTY]);
    }

    public function registry(): static
    {
        return $this->state(fn () => ['type' => Department::TYPE_REGISTRY]);
    }

    public function directorate(): static
    {
        return $this->state(fn () => ['type' => Department::TYPE_DIRECTORATE]);
    }

    public function department(): static
    {
        return $this->state(fn () => ['type' => Department::TYPE_DEPARTMENT]);
    }

    public function under(Department $parent): static
    {
        return $this->state(fn () => ['parent_id' => $parent->id]);
    }

    public function headedBy(\App\Models\Staff $head): static
    {
        return $this->state(fn () => ['head_staff_id' => $head->id]);
    }
}
