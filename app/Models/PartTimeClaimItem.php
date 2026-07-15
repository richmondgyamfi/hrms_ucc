<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartTimeClaimItem extends Model
{
    protected $fillable = [
        'part_time_claim_id',
        'description',
        'hours',
        'rate',
        'amount',
    ];

    protected function casts(): array
    {
        return [
            'hours' => 'decimal:2',
            'rate' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function claim(): BelongsTo
    {
        return $this->belongsTo(PartTimeClaim::class, 'part_time_claim_id');
    }
}
