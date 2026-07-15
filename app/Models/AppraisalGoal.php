<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppraisalGoal extends Model
{
    protected $fillable = [
        'appraisal_id',
        'description',
        'weight',
        'self_rating',
        'supervisor_rating',
    ];

    protected function casts(): array
    {
        return [
            'weight' => 'integer',
            'self_rating' => 'integer',
            'supervisor_rating' => 'integer',
        ];
    }

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class);
    }
}
