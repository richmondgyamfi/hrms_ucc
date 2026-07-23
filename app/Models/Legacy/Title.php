<?php

namespace App\Models\Legacy;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An honorific (Prof., Dr., Mr., …) with a weight used for ordering.
 */
class Title extends LegacyModel
{
    protected $table = 'titles';

    protected function casts(): array
    {
        return [
            'title_weight' => 'integer',
        ];
    }

    public function staff(): HasMany
    {
        return $this->hasMany(Staff::class, 'title_id');
    }
}
