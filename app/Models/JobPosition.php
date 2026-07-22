<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosition extends Model
{
    /** @use HasFactory<\Database\Factories\JobPositionFactory> */
    use HasFactory;

    protected $table = 'job_positions';

    protected $fillable = [
        'title',
        'type',
        'staff_group',
        // 'unit_id',
        'rank_years',
        'is_active',
    ];

    public function staffPositions(): HasMany
    {
        return $this->hasMany(StaffPosition::class);
    }
}
