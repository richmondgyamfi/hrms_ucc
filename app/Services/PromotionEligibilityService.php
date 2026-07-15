<?php

namespace App\Services;

use App\Models\JobPosition;
use App\Models\Staff;
use Illuminate\Support\Carbon;

class PromotionEligibilityService
{
    /**
     * Completed years the staff member has served in their current rank, or null
     * when they hold no current position.
     */
    public function yearsInCurrentRank(Staff $staff): ?int
    {
        $current = $staff->currentPosition;

        if ($current === null) {
            return null;
        }

        return (int) $current->start_date->diffInYears(Carbon::now());
    }

    /**
     * Evaluate whether a staff member meets the years-in-rank requirement for a target position.
     *
     * @return array{eligible: bool, years_in_rank: int|null, required_years: int, reason: string|null}
     */
    public function evaluate(Staff $staff, JobPosition $target): array
    {
        $required = (int) ($target->rank_years ?? 0);
        $years = $this->yearsInCurrentRank($staff);

        if ($years === null) {
            return [
                'eligible' => false,
                'years_in_rank' => null,
                'required_years' => $required,
                'reason' => 'You have no current position on record. Contact HR to set your rank before applying.',
            ];
        }

        if ($years < $required) {
            return [
                'eligible' => false,
                'years_in_rank' => $years,
                'required_years' => $required,
                'reason' => "You have served {$years} year(s) in your current rank; {$required} are required for this position.",
            ];
        }

        return [
            'eligible' => true,
            'years_in_rank' => $years,
            'required_years' => $required,
            'reason' => null,
        ];
    }
}
