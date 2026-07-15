<?php

namespace App\Models;

use App\Models\Concerns\StudyLeaveWorkflow;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudyLeaveApplication extends Model
{
    /** @use HasFactory<\Database\Factories\StudyLeaveApplicationFactory> */
    use HasFactory, StudyLeaveWorkflow;

    public const FUNDING_TYPES = ['full', 'partial', 'sabbatical', 'self'];

    protected $fillable = [
        'staff_id',
        'study_leave_intention_id',
        'academic',
        'program',
        'institution',
        'start_date',
        'end_date',
        'funding_type',
        'sponsor',
        'bond_years',
        'status',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'academic' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
            'bond_years' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function intention(): BelongsTo
    {
        return $this->belongsTo(StudyLeaveIntention::class, 'study_leave_intention_id');
    }

    public function fundingLabel(): string
    {
        return match ($this->funding_type) {
            'full' => 'Full Funding (100%)',
            'partial' => 'Partial Funding (50%)',
            'sabbatical' => 'Sabbatical Salary Only',
            'self' => 'Self-Funded',
            default => ucfirst((string) $this->funding_type),
        };
    }
}
