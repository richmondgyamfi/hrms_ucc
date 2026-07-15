<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Contract extends Model
{
    /** @use HasFactory<\Database\Factories\ContractFactory> */
    use HasFactory;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_RENEWED = 'renewed';

    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'staff_id',
        'start_date',
        'end_date',
        'term_years',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'term_years' => 'integer',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function renewals(): HasMany
    {
        return $this->hasMany(ContractRenewal::class);
    }

    public function daysUntilExpiry(): int
    {
        return (int) Carbon::today()->diffInDays($this->end_date, false);
    }

    public function isExpiringWithinMonths(int $months): bool
    {
        return $this->end_date->lessThanOrEqualTo(Carbon::today()->addMonths($months));
    }
}
