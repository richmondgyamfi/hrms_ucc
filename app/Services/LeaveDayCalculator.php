<?php

namespace App\Services;

use Illuminate\Support\Carbon;

class LeaveDayCalculator
{
    /**
     * Count the number of leave days between two inclusive dates.
     *
     * Senior Members (staff group "SM") have weekends counted as leave days
     * (calendar days). Senior Staff (SS) and Junior Staff (JS) are counted in
     * working days only, excluding Saturdays and Sundays.
     *
     * @param  string|null  $staffGroup  One of JS, SS, SM (or null when unknown).
     */
    public function countDays(Carbon $start, Carbon $end, ?string $staffGroup): int
    {
        $start = $start->copy()->startOfDay();
        $end = $end->copy()->startOfDay();

        if ($end->lt($start)) {
            return 0;
        }

        if ($this->includesWeekends($staffGroup)) {
            return $start->diffInDays($end) + 1;
        }

        $days = 0;
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            if (! $cursor->isWeekend()) {
                $days++;
            }

            $cursor->addDay();
        }

        return $days;
    }

    /**
     * Whether the given staff group has weekends counted against their leave.
     */
    public function includesWeekends(?string $staffGroup): bool
    {
        return $staffGroup === 'SM';
    }
}
