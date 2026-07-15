<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PartTimeClaimAction extends Model
{
    protected $fillable = [
        'part_time_claim_id',
        'stage',
        'actor_id',
        'action',
        'comment',
    ];

    public function claim(): BelongsTo
    {
        return $this->belongsTo(PartTimeClaim::class, 'part_time_claim_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
