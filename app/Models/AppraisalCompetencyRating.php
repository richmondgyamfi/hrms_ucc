<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppraisalCompetencyRating extends Model
{
    protected $fillable = [
        'appraisal_id',
        'appraisal_competency_id',
        'self_rating',
        'supervisor_rating',
    ];

    protected function casts(): array
    {
        return [
            'self_rating' => 'integer',
            'supervisor_rating' => 'integer',
        ];
    }

    public function appraisal(): BelongsTo
    {
        return $this->belongsTo(Appraisal::class);
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(AppraisalCompetency::class, 'appraisal_competency_id');
    }
}
