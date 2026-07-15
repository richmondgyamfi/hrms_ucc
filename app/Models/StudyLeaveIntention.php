<?php

namespace App\Models;

use App\Models\Concerns\StudyLeaveWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StudyLeaveIntention extends Model
{
    /** @use HasFactory<\Database\Factories\StudyLeaveIntentionFactory> */
    use HasFactory, StudyLeaveWorkflow;

    protected $fillable = [
        'staff_id',
        'academic',
        'research_area',
        'institution',
        'duration_months',
        'rationale',
        'status',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'academic' => 'boolean',
            'duration_months' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function application(): HasOne
    {
        return $this->hasOne(StudyLeaveApplication::class);
    }
}
