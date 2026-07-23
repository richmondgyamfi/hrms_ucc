<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Builder;

/**
 * A category of leave (CASUAL, ANNUAL, MATERNITY, SICK, EXAMINATION, SPECIAL, STUDY, ABSENCE).
 */
class LeaveType extends LegacyModel
{
    protected $table = 'leave_type';

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', 1);
    }
}
