<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AppraisalCycle extends Model
{
    /** @use HasFactory<\Database\Factories\AppraisalCycleFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'period',
        'starts_on',
        'ends_on',
        'open',
    ];

    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
            'open' => 'boolean',
        ];
    }

    public function appraisals(): HasMany
    {
        return $this->hasMany(Appraisal::class);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('open', true);
    }
}
