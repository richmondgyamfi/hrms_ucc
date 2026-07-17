<?php

namespace App\Models;

use App\Models\Concerns\ApprovalWorkflow;
use App\Models\Concerns\ReturnableToApplicant;
use App\Models\Concerns\RoutedApproval;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A promotion application. The chain is resolved from the applicant's place in the org tree at
 * submission (see RoutedApproval), not from a fixed list of stages — so who approves depends on
 * which department, faculty and college the applicant actually sits in.
 */
class PromotionApplication extends Model
{
    /** @use HasFactory<\Database\Factories\PromotionApplicationFactory> */
    use ApprovalWorkflow, HasFactory, ReturnableToApplicant, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
    }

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
     * The key HR's route rules and delegations are scoped by for this module.
     */
    public function routingModule(): string
    {
        return ApprovalRouteRule::MODULE_PROMOTION;
    }

    /**
     * Statuses that mean the application is still moving through the workflow. Derived from
     * ALL_STAGES so that a stage can never be left out of the "already applied" check.
     *
     * @return array<int, string>
     */
    public static function openStatuses(): array
    {
        return array_merge(
            array_map(fn (string $stage) => self::statusForStage($stage), self::ALL_STAGES),
            [self::STATUS_RETURNED],
        );
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::openStatuses());
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_RETURNED => 'Returned to applicant',
            default => 'Pending '.ApprovalStep::stageLabel((string) $this->currentStage()),
        };
    }

    /**
     * Send the application back one stage (e.g. Provost → Dean). The snapshot decides which
     * stage that is, since a chain may hold the same stage twice once HR has inserted an
     * approver against it.
     */
    public function returnToPreviousStage(User $actor, ?string $comment = null): void
    {
        $this->recordAction($this->currentStage(), $actor, 'return_stage', $comment);
        $this->reopenPreviousStep();

        $this->update(['status' => self::statusForStage($this->currentStep()->stage)]);
    }

    /**
     * On final approval, assign the target rank (logging the promotion in position history).
     */
    protected function afterFinalApproval(User $actor): void
    {
        $this->staff->assignPosition($this->targetJobPosition);
    }
}
