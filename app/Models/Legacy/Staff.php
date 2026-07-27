<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A member of staff. The business key across the schema is the integer `staff_no` (not `id`),
 * so relations to accounts, relatives and leave balances join on it.
 */
class Staff extends LegacyModel
{
    protected $table = 'staff';

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'first_appoint_date' => 'date',
            'appoint_date' => 'date',
            'assume_date' => 'date',
            'confirm_date' => 'date',
            'exit_date' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function primaryUnit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'p_unit_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(Job::class, 'job_id');
    }

    public function scale(): BelongsTo
    {
        return $this->belongsTo(Scale::class, 'scale_id');
    }

    public function titleRef(): BelongsTo
    {
        return $this->belongsTo(Title::class, 'title_id');
    }

    /**
     * The login account, joined on staff number.
     */
    public function account(): HasOne
    {
        return $this->hasOne(User::class, 'staff_no', 'staff_no');
    }

    /**
     * Registered relatives and next of kin.
     */
    public function relatives(): HasMany
    {
        return $this->hasMany(StaffRelative::class, 'staff_no', 'staff_no');
    }

    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class, 'staff_no', 'staff_no');
    }

    /**
     * Units this staff member currently heads, joined on their staff number.
     */
    public function headedUnits(): HasMany
    {
        return $this->hasMany(Unit::class, 'unit_head', 'staff_no');
    }

    public function fullName(): string
    {
        return trim(implode(' ', array_filter([$this->fname, $this->mname, $this->lname])));
    }

    public function isDeleted(): bool
    {
        return (int) $this->flag_delete === 1;
    }

    /**
     * Staff not soft-deleted in the legacy sense (flag_delete).
     */
    public function scopeNotDeleted(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where(fn ($q) => $q->whereNull('flag_delete')->orWhere('flag_delete', '!=', 1));
    }
}
