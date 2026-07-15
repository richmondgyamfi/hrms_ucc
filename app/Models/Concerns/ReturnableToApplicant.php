<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Adds "return to applicant" + "resubmit" to an ApprovalWorkflow model.
 *
 * Requires a nullable `stage_before_return` column and the ApprovalWorkflow trait.
 */
trait ReturnableToApplicant
{
    public function isReturned(): bool
    {
        return $this->status === 'returned';
    }

    public function returnToApplicant(User $actor, string $comment): void
    {
        $stage = $this->currentStage();
        $this->recordAction($stage, $actor, 'return_applicant', $comment);
        $this->update(['status' => 'returned', 'stage_before_return' => $stage]);
    }

    public function resubmit(User $actor, ?string $comment = null): void
    {
        $stage = $this->stage_before_return ?? $this->stageChain()[0];
        $this->recordAction('applicant', $actor, 'resubmit', $comment);
        $this->update(['status' => self::statusForStage($stage), 'stage_before_return' => null]);
    }
}
