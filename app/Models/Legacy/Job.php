<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A designation. `type` is ACADEMIC or NON-ACADEMIC and `staff_group` one of JS/SS/SM.
 */
class Job extends LegacyModel
{
    protected $table = 'job';

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class, 'job_id');
    }

    public function isAcademic(): bool
    {
        return $this->type === 'ACADEMIC';
    }
}
