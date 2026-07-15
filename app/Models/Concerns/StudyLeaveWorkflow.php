<?php

namespace App\Models\Concerns;

use App\Models\StudyLeaveAction;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Study-leave approval workflow. Builds on the shared ApprovalWorkflow state machine, adding a
 * polymorphic action log and the category-dependent chain (academic HOD → Dean → Provost → HR,
 * non-academic HOD → Director → HR). Consuming models must expose a boolean `academic` attribute.
 */
trait StudyLeaveWorkflow
{
    use ApprovalWorkflow;

    /** @var array<int, string> */
    public const ACADEMIC_CHAIN = ['hod', 'dean', 'provost', 'hr'];

    /** @var array<int, string> */
    public const NON_ACADEMIC_CHAIN = ['hod', 'director', 'hr'];

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public function actions(): MorphMany
    {
        return $this->morphMany(StudyLeaveAction::class, 'subject')->latest();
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
            'pending_provost' => 'Pending Provost/Registrar',
            'pending_hr' => 'Pending HR',
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_REJECTED => 'Rejected',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }
}
