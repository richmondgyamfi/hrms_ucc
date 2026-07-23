<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A salary scale: grade + notch, with the notch amount, keyed by staff group.
 */
class Scale extends LegacyModel
{
    protected $table = 'scale';

    protected function casts(): array
    {
        return [
            'notch' => 'integer',
            'grade_num' => 'integer',
            'notch_amount' => 'float',
        ];
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class, 'scale_id');
    }
}
