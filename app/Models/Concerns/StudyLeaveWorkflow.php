<?php

namespace App\Models\Concerns;

use App\Models\ApprovalRouteRule;
use App\Models\ApprovalStep;
use App\Models\StudyLeaveAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Study-leave approval workflow, shared by the intention and the formal application.
 *
 * Builds on the shared ApprovalWorkflow state machine, adding a polymorphic action log and
 * routing through the org tree (see RoutedApproval): academic HOD → Dean → Provost → HR,
 * non-academic HOD → Director → HR, decided by where the applicant actually sits rather than
 * by the `academic` flag.
 */
trait StudyLeaveWorkflow
{
    use ApprovalWorkflow, RoutedApproval {
        RoutedApproval::approveCurrentStage insteadof ApprovalWorkflow;
        RoutedApproval::reject insteadof ApprovalWorkflow;
    }

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    /**
     * Every stage a record can sit at. The chain an individual applicant gets is derived from
     * the tree and is usually shorter; this exists so the "already in progress" check cannot
     * miss a stage — including one HR has inserted, such as the Registrar.
     *
     * @var array<int, string>
     */
    public const ALL_STAGES = ['hod', 'dean', 'director', 'provost', 'registrar', 'hr'];

    /**
     * @return array<int, string>
     */
    public static function openStatuses(): array
    {
        return array_map(fn (string $stage) => self::statusForStage($stage), self::ALL_STAGES);
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', self::openStatuses());
    }

    /**
     * Both phases share one module key, so an HR route rule or a delegation covers a member of
     * staff's intention and their formal application alike.
     */
    public function routingModule(): string
    {
        return ApprovalRouteRule::MODULE_STUDY_LEAVE;
    }

    public function actions(): MorphMany
    {
        return $this->morphMany(StudyLeaveAction::class, 'subject')->latest();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Pending '.ApprovalStep::stageLabel((string) $this->currentStage()),
        };
    }
}
