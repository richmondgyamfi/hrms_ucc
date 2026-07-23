<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A node in the university org tree. `level` is 1 (College/Directorate), 2 (Faculty/Division),
 * 3 (Department/Unit), 4. The current head is held on `unit_head` as a staff number — the
 * separate `unit_head` table is unused in the dump.
 */
class Unit extends LegacyModel
{
    protected $table = 'unit';

    protected function casts(): array
    {
        return [
            'is_hall' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * The staff member currently heading this unit, joined on their staff number.
     */
    public function head(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'unit_head', 'staff_no');
    }

    /**
     * Staff affiliated to this unit.
     */
    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class, 'unit_id');
    }

    public function isActive(): bool
    {
        return $this->active === '1';
    }
}
