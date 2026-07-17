<?php

namespace App\Services;

use App\Models\LeaveAdjustment;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Models\Staff;
use Illuminate\Support\Carbon;

class LeaveBalanceService
{
    /**
     * The entitlement for a staff member and leave type: the figure HR set for their staff
     * group, falling back to the type's university-wide figure where no group figure exists.
     */
    public function entitlementDays(Staff $staff, LeaveType $type): int
    {
        return $type->entitlementFor($staff->staffGroup());
    }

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
     * Approved manual movements for the year: carry-over credits, excess-day debits. Pending
     * ones do not count — nothing moves a balance before HR has approved it.
     */
    public function adjustmentDays(Staff $staff, LeaveType $type, ?int $year = null): int
    {
        return LeaveAdjustment::netDaysFor($staff->id, $type->id, $year ?? Carbon::now()->year);
    }

    /**
     * Remaining entitlement for a staff member and leave type in a year.
     */
    public function remainingDays(Staff $staff, LeaveType $type, ?int $year = null): int
    {
        $allowance = $this->entitlementDays($staff, $type) + $this->adjustmentDays($staff, $type, $year);

        return max(0, $allowance - $this->usedDays($staff, $type, $year));
    }

    /**
     * A balance summary for every active leave type, keyed by type slug.
     *
     * @return array<string, array{type: LeaveType, entitlement: int, adjustments: int, used: int, remaining: int}>
     */
    public function summary(Staff $staff, ?int $year = null): array
    {
        return LeaveType::query()
            ->where('active', true)
            ->orderBy('name')
            ->get()
            ->mapWithKeys(function (LeaveType $type) use ($staff, $year) {
                $entitlement = $this->entitlementDays($staff, $type);
                $adjustments = $this->adjustmentDays($staff, $type, $year);
                $used = $this->usedDays($staff, $type, $year);

                return [
                    $type->slug => [
                        'type' => $type,
                        'entitlement' => $entitlement,
                        'adjustments' => $adjustments,
                        'used' => $used,
                        'remaining' => max(0, $entitlement + $adjustments - $used),
                    ],
                ];
            })
            ->all();
    }
}
