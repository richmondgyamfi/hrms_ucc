<?php

namespace App\Services;

use App\Models\Holiday;
use App\Models\LeaveGroupRule;
use Carbon\CarbonInterface;

class LeaveDayCalculator
{
    /**
     * How far past the end of a leave period to look for a working day before giving up. Long
     * enough for any run of weekend plus holidays, short enough not to loop on bad data.
     */
    private const MAX_RESUMPTION_SEARCH_DAYS = 60;

    /**
     * Count the leave days between two inclusive dates.
     *
     * Whether weekends are charged is HR's per-group setting (see LeaveGroupRule). Public
     * holidays HR has marked deductible are never charged, for any group.
     *
     * Dates are typed against CarbonInterface because the app runs on CarbonImmutable, so the
     * cursor is reassigned rather than mutated in place.
     *
     * @param  string|null  $staffGroup  One of JS, SS, SM (or null when unknown).
     */
    public function countDays(CarbonInterface $start, CarbonInterface $end, ?string $staffGroup): int
    {
        $start = $start->copy()->startOfDay();
        $end = $end->copy()->startOfDay();

        if ($end->lt($start)) {
            return 0;
        }

        $countsWeekends = $this->includesWeekends($staffGroup);
        $holidays = Holiday::deductibleDatesBetween($start, $end);

        $days = 0;
        $cursor = $start->copy();

        while ($cursor->lte($end)) {
            if ($this->isChargeable($cursor, $countsWeekends, $holidays)) {
                $days++;
            }

            $cursor = $cursor->addDay();
        }

        return $days;
    }

    /**
     * The first working day on or after the day the leave period ends — never a weekend and
     * never a deductible public holiday, whichever group the applicant is in. A Senior Member
     * has weekends charged against their leave but still does not resume on a Saturday.
     */
    public function resumptionDate(CarbonInterface $end): CarbonInterface
    {
        $cursor = $end->copy()->startOfDay()->addDay();
        $limit = $cursor->copy()->addDays(self::MAX_RESUMPTION_SEARCH_DAYS);
        $holidays = Holiday::deductibleDatesBetween($cursor, $limit);

        while ($cursor->lt($limit)) {
            if (! $cursor->isWeekend() && ! in_array($cursor->toDateString(), $holidays, true)) {
                return $cursor;
            }

            $cursor = $cursor->addDay();
        }

        return $cursor;
    }

    /**
     * Whether the given staff group has weekends charged against their leave.
     */
    public function includesWeekends(?string $staffGroup): bool
    {
        return LeaveGroupRule::countsWeekendsFor($staffGroup);
    }

    /**
     * @param  array<int, string>  $holidays  Y-m-d strings.
     */
    private function isChargeable(CarbonInterface $day, bool $countsWeekends, array $holidays): bool
    {
        if (in_array($day->toDateString(), $holidays, true)) {
            return false;
        }

        return $countsWeekends || ! $day->isWeekend();
    }
}
