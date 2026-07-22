<?php

namespace App\Services;

use App\Models\LeaveApplication;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Re-counts leave applications after HR changes the holiday calendar.
 *
 * HR adding a holiday mid-year has to reach applications that already exist, including approved
 * ones — a staff member should not be charged for a day the university has since declared a
 * holiday. Rejected applications are left alone: they were never charged.
 */
class LeaveRecalculationService
{
    public function __construct(private readonly LeaveDayCalculator $calculator) {}

    /**
     * Re-count every live application overlapping the given date.
     *
     * @return int the number of applications whose day count changed
     */
    public function recalculateForDate(CarbonInterface $date): int
    {
        $applications = LeaveApplication::query()
            ->whereIn('status', $this->recalculableStatuses())
            ->whereDate('start_date', '<=', $date->copy()->startOfDay())
            ->whereDate('end_date', '>=', $date->copy()->startOfDay())
            ->get();

        return $this->recalculate($applications);
    }

    /**
     * Re-count every live application in a year. Used when a holiday moves or is deleted, where
     * both the old and new dates matter.
     *
     * @return int the number of applications whose day count changed
     */
    public function recalculateYear(int $year): int
    {
        $applications = LeaveApplication::query()
            ->whereIn('status', $this->recalculableStatuses())
            ->forYear($year)
            ->get();

        return $this->recalculate($applications);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, LeaveApplication>  $applications
     */
    private function recalculate($applications): int
    {
        $changed = 0;

        DB::transaction(function () use ($applications, &$changed) {
            foreach ($applications as $application) {
                $days = $this->calculator->countDays(
                    $application->start_date,
                    $application->end_date,
                    $application->staff?->staffGroup(),
                );

                $resumption = $this->calculator->resumptionDate($application->end_date);

                if ($application->days === $days
                    && $application->resumption_date?->toDateString() === $resumption->toDateString()) {
                    continue;
                }

                $application->update([
                    'days' => $days,
                    'resumption_date' => $resumption,
                ]);

                $changed++;
            }
        });

        return $changed;
    }

    /**
     * Applications whose day count still means something. A rejected application never cost the
     * applicant any days, so re-counting it would only churn the record.
     *
     * @return array<int, string>
     */
    private function recalculableStatuses(): array
    {
        return array_merge(
            array_map(
                fn (string $stage) => LeaveApplication::statusForStage($stage),
                ['hod', 'dean', 'director', 'provost', 'registrar', 'hr'],
            ),
            [LeaveApplication::STATUS_APPROVED],
        );
    }
}
