<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A staff member's leave balance for a year, in `weight` (days). `history` holds the movement
 * log; `flag_used` marks it spent.
 */
class LeaveBalance extends LegacyModel
{
    protected $table = 'leave_balance';

    protected function casts(): array
    {
        return [
            'weight' => 'integer',
            'year' => 'integer',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_no', 'staff_no');
    }

    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->where('year', $year);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', '1');
    }
}
