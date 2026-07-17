<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Staff>
 */
class StaffFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $staffNo = fake()->unique()->numerify('##########');

        return [
            'staff_no' => $staffNo,
            'user_id' => User::factory(),
            'fname' => fake()->firstName(),
            'lname' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'department' => fake()->randomElement(['HR', 'Finance', 'IT', 'Academic', 'Admin']),
            'position' => fake()->jobTitle(),
            'employment_type' => fake()->randomElement(['Permanent', 'Contract', 'Part-time']),
            'hire_date' => fake()->date(),
            'status' => fake()->randomElement(['Active', 'Inactive', 'Retired', 'Resigned', 'Dead']),
            'photo_path' => null,
        ];
    }

    /**
     * Place the staff member on a node of the org tree. Approval chains are derived from this,
     * so any test that submits an application for approval needs it.
     */
    public function inDepartment(Department $department): static
    {
        return $this->state(fn () => [
            'department_id' => $department->id,
            'department' => $department->name,
        ]);
    }
}
