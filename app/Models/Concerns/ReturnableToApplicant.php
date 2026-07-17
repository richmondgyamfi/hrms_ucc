<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Adds "return to applicant" + "resubmit" to an ApprovalWorkflow model.
 *
 * Requires a nullable `stage_before_return` column and the ApprovalWorkflow trait.
 *
 * On a model that also uses RoutedApproval, the snapshotted chain is suspended and resumed
 * alongside the status. Without that, a returned application would keep a pending step and so
 * stay in its approver's queue while it sat with the applicant.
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

        if ($this->routesApprovals()) {
            $this->suspendChain();
        }

        $this->update(['status' => 'returned', 'stage_before_return' => $stage]);
    }

    public function resubmit(User $actor, ?string $comment = null): void
    {
        $this->recordAction('applicant', $actor, 'resubmit', $comment);

        if ($this->routesApprovals()) {
            $this->resumeChain();
        }

        $stage = $this->stage_before_return ?? $this->stageChain()[0];

        $this->update(['status' => self::statusForStage($stage), 'stage_before_return' => null]);
    }

    /**
     * Whether this model snapshots its chain into approval_steps. Modules are moving onto
     * RoutedApproval one at a time, so both shapes have to work meanwhile.
     */
    private function routesApprovals(): bool
    {
        return method_exists($this, 'suspendChain');
    }
}
