<?php

namespace Database\Factories;

use App\Models\ApprovalRouteRule;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ApprovalRouteRule>
 */
class ApprovalRouteRuleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'module' => ApprovalRouteRule::MODULE_LEAVE,
            'department_id' => null,
            'job_position_id' => null,
            'stage' => 'hod',
            'approver_user_id' => null,
            'mode' => ApprovalRouteRule::MODE_REPLACE,
            'anchor_stage' => null,
            'active' => true,
            'notes' => null,
        ];
    }

    public function forModule(string $module): static
    {
        return $this->state(fn () => ['module' => $module]);
    }

    public function forDepartment(Department $department): static
    {
        return $this->state(fn () => ['department_id' => $department->id]);
    }

    public function forJobPosition(JobPosition $position): static
    {
        return $this->state(fn () => ['job_position_id' => $position->id]);
    }

    public function replacing(string $stage, ?User $approver = null): static
    {
        return $this->state(fn () => [
            'mode' => ApprovalRouteRule::MODE_REPLACE,
            'stage' => $stage,
            'approver_user_id' => $approver?->id,
        ]);
    }

    public function insertingAfter(string $stage, string $anchor, ?User $approver = null): static
    {
        return $this->state(fn () => [
            'mode' => ApprovalRouteRule::MODE_INSERT_AFTER,
            'stage' => $stage,
            'anchor_stage' => $anchor,
            'approver_user_id' => $approver?->id,
        ]);
    }

    public function insertingBefore(string $stage, string $anchor, ?User $approver = null): static
    {
        return $this->state(fn () => [
            'mode' => ApprovalRouteRule::MODE_INSERT_BEFORE,
            'stage' => $stage,
            'anchor_stage' => $anchor,
            'approver_user_id' => $approver?->id,
        ]);
    }
}
