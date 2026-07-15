<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromotionStageAction extends Model
{
    protected $fillable = [
        'promotion_application_id',
        'stage',
        'actor_id',
        'action',
        'comment',
    ];

    public function promotionApplication(): BelongsTo
    {
        return $this->belongsTo(PromotionApplication::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
