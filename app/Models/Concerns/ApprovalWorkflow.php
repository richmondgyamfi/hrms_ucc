<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Shared multi-stage approval state machine.
 *
 * A status is either "pending_<stage>" or a terminal value. A stage slug doubles as the
 * role slug allowed to action it. Consuming models must provide:
 *   - stageChain(): array<int,string>  — the ordered stages (fixed or category-dependent)
 *   - actions()                        — a HasMany/MorphMany relation of stage-action records
 *   - a nullable `decided_at` column
 * and may override afterFinalApproval() (side-effect on final approval) or finalizeApproval()
 * (to change the terminal status entirely, e.g. "paid").
 */
trait ApprovalWorkflow
{
    public static function statusForStage(string $stage): string
    {
        return 'pending_'.$stage;
    }

    /**
     * The stage currently awaiting action, or null in a terminal/returned state.
     */
    public function currentStage(): ?string
    {
        if (! str_starts_with($this->status, 'pending_')) {
            return null;
        }

        return substr($this->status, strlen('pending_'));
    }

    public function nextStage(string $stage): ?string
    {
        $chain = $this->stageChain();
        $index = array_search($stage, $chain, true);

        return ($index === false || $index === count($chain) - 1) ? null : $chain[$index + 1];
    }

    public function previousStage(string $stage): ?string
    {
        $chain = $this->stageChain();
        $index = array_search($stage, $chain, true);

        return ($index === false || $index === 0) ? null : $chain[$index - 1];
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    protected function recordAction(string $stage, User $actor, string $action, ?string $comment): void
    {
        $this->actions()->create([
            'stage' => $stage,
            'actor_id' => $actor->id,
            'action' => $action,
            'comment' => $comment,
        ]);
    }

    /**
     * Approve the current stage: advance to the next stage, or finalise when the last stage approves.
     */
    public function approveCurrentStage(User $actor, ?string $comment = null): void
    {
        $stage = $this->currentStage();
        $this->recordAction($stage, $actor, 'approve', $comment);

        $next = $this->nextStage($stage);

        if ($next === null) {
            $this->finalizeApproval($actor);

            return;
        }

        $this->update(['status' => self::statusForStage($next)]);
    }

    /**
     * Terminal state reached when the final stage approves. Override to change the terminal
     * status (e.g. "paid"); otherwise override afterFinalApproval() for a side-effect only.
     */
    protected function finalizeApproval(User $actor): void
    {
        $this->update(['status' => 'approved', 'decided_at' => now()]);
        $this->afterFinalApproval($actor);
    }

    /**
     * Hook for a side-effect on final approval (assign a rank, extend a contract, …).
     */
    protected function afterFinalApproval(User $actor): void
    {
        //
    }

    public function reject(User $actor, string $comment): void
    {
        $this->recordAction($this->currentStage(), $actor, 'reject', $comment);
        $this->update(['status' => 'rejected', 'decided_at' => now()]);
    }
}
