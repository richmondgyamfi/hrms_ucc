<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\ReturnableToApplicant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromotionApplication extends Model
{
    /** @use HasFactory<\Database\Factories\PromotionApplicationFactory> */
    use ApprovalWorkflow, HasFactory, ReturnableToApplicant;

    /** @var array<int, string> */
    public const ACADEMIC_CHAIN = ['hod', 'dean', 'provost', 'hr'];

    /** @var array<int, string> */
    public const NON_ACADEMIC_CHAIN = ['hod', 'director', 'registrar', 'hr'];

    /** @var array<int, string> */
    public const ALL_STAGES = ['hod', 'dean', 'director', 'provost', 'registrar', 'hr'];

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_RETURNED = 'returned';

    protected $fillable = [
        'staff_id',
        'academic',
        'current_job_position_id',
        'target_job_position_id',
        'justification',
        'document_path',
        'years_in_rank',
        'status',
        'stage_before_return',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'academic' => 'boolean',
            'years_in_rank' => 'integer',
            'decided_at' => 'datetime',
        ];
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class);
    }

    public function currentJobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class, 'current_job_position_id');
    }

    public function targetJobPosition(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class, 'target_job_position_id');
    }

    public function actions(): HasMany
    {
        return $this->hasMany(PromotionStageAction::class)->latest();
    }

    public function assessors(): HasMany
    {
        return $this->hasMany(PromotionAssessor::class);
    }

    /**
     * @return array<int, string>
     */
    public function stageChain(): array
    {
        return $this->academic ? self::ACADEMIC_CHAIN : self::NON_ACADEMIC_CHAIN;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending_hod' => 'Pending HOD',
            'pending_dean' => 'Pending Dean',
            'pending_director' => 'Pending Director',
            'pending_provost' => 'Pending Provost',
            'pending_registrar' => 'Pending Registrar',
            'pending_hr' => 'Pending HR',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_RETURNED => 'Returned to applicant',
            default => ucfirst($this->status),
        };
    }

    /**
     * Send the application back one stage (e.g. Provost → Dean).
     */
    public function returnToPreviousStage(User $actor, ?string $comment = null): void
    {
        $stage = $this->currentStage();
        $previous = $this->previousStage($stage);
        $this->recordAction($stage, $actor, 'return_stage', $comment);
        $this->update(['status' => self::statusForStage($previous)]);
    }

    /**
     * On final approval, assign the target rank (logging the promotion in position history).
     */
    protected function afterFinalApproval(User $actor): void
    {
        $this->staff->assignPosition($this->targetJobPosition);
    }
}
