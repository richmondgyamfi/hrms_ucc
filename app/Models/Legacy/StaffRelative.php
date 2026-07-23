<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A staff member's relative or next of kin, joined on staff number. `relation` describes the
 * relationship; `kin` marks next of kin and `alive` whether they are living.
 */
class StaffRelative extends LegacyModel
{
    protected $table = 'staff_rel';

    protected function casts(): array
    {
        return [
            'dob' => 'date',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_no', 'staff_no');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('active', '1');
    }

    public function isNextOfKin(): bool
    {
        return $this->kin === '1';
    }

    public function fullName(): string
    {
        return trim(implode(' ', array_filter([$this->fname, $this->mname, $this->lname])));
    }
}
