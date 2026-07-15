<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class PromotionAssessor extends Model
{
    protected $fillable = [
        'promotion_application_id',
        'name',
        'email',
        'token',
        'assigned_by',
        'recommendation',
        'review',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (PromotionAssessor $assessor): void {
            $assessor->token ??= Str::random(48);
        });
    }

    public function promotionApplication(): BelongsTo
    {
        return $this->belongsTo(PromotionApplication::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function hasReviewed(): bool
    {
        return $this->reviewed_at !== null;
    }
}
