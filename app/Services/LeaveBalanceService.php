<?php

namespace App\Services;

use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Staff;
use Illuminate\Support\Carbon;

class LeaveBalanceService
{
    /**
     * Number of approved leave days a staff member has taken of a given type in a year.
     */
    public function usedDays(Staff $staff, LeaveType $type, ?int $year = null): int
    {
        $year ??= Carbon::now()->year;

        return (int) LeaveApplication::query()
            ->where('staff_id', $staff->id)
            ->where('leave_type_id', $type->id)
            ->approved()
            ->forYear($year)
            ->sum('days');
    }

    /**
     * Remaining entitlement for a staff member and leave type in a year.
     */
    public function remainingDays(Staff $staff, LeaveType $type, ?int $year = null): int
    {
        return max(0, $type->annual_entitlement_days - $this->usedDays($staff, $type, $year));
    }

    /**
     * A balance summary for every active leave type, keyed by type slug.
     *
     * @return array<string, array{type: LeaveType, entitlement: int, used: int, remaining: int}>
     */
    public function summary(Staff $staff, ?int $year = null): array
    {
        return LeaveType::query()
            ->where('active', true)
            ->orderBy('name')
            ->get()
            ->mapWithKeys(fn (LeaveType $type) => [
                $type->slug => [
                    'type' => $type,
                    'entitlement' => $type->annual_entitlement_days,
                    'used' => $used = $this->usedDays($staff, $type, $year),
                    'remaining' => max(0, $type->annual_entitlement_days - $used),
                ],
            ])
            ->all();
    }
}
