<?php

namespace Database\Factories;

use App\Models\Appraisal;
use App\Models\AppraisalCycle;
use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appraisal>
 */
class AppraisalFactory extends Factory
{
    public function definition(): array
    {
        return [
            'appraisal_cycle_id' => AppraisalCycle::factory(),
            'staff_id' => Staff::factory(),
            'status' => Appraisal::STATUS_SELF,
        ];
    }

    public function atStatus(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
