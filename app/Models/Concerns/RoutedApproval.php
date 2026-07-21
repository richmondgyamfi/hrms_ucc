<?php

namespace App\Models\Concerns;

use App\Models\ApprovalStep;
use App\Models\Staff;
use App\Models\User;
use App\Services\ApprovalRouteResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Routes an application through a chain resolved from the org tree rather than a fixed list of
 * stages. The chain is snapshotted into approval_steps at submission, so amendments to the tree
 * or to HR's route rules never reshape a request that is already in flight.
 *
 * Exactly one step is `pending` at a time — the rest are `waiting` — which keeps "whose queue
 * is this in?" a plain indexed lookup and stops a later approver seeing a request early.
 *
 * Consuming models must provide:
 *   - routingModule(): string  — the module key HR's route rules are scoped by
 *   - staff()                  — the applicant
 * and may override terminalStages() when the chain does not simply end at HR.
 */
trait RoutedApproval
{
    public function approvalSteps(): MorphMany
    {
        return $this->morphMany(ApprovalStep::class, 'approvable')->orderBy('position');
    }

    /**
     * The university-wide stages closing every chain in this module, in order. These are held by
     * officers rather than by the head of a node, so they cannot be found in the applicant's
     * ancestry and are named here instead.
     *
     * @return array<int, string>
     */
    public function terminalStages(): array
    {
        return [ApprovalRouteResolver::STAGE_HR];
    }

    /**
     * Resolve and persist this application's chain, and set it sitting on the first stage.
     * Called once, at submission.
     *
     * @throws \App\Exceptions\UnroutableApplicationException
     */
    public function buildApprovalChain(?Staff $applicant = null): void
    {
        $applicant ??= $this->staff;

        $chain = app(ApprovalRouteResolver::class)->resolve(
            $applicant,
            $this->routingModule(),
            $this->terminalStages(),
        );

        $this->approvalSteps()->delete();

        foreach ($chain as $position => $step) {
            $this->approvalSteps()->create([
                'position' => $position,
                'stage' => $step['stage'],
                'approver_user_id' => $step['approver_user_id'],
                'department_id' => $step['department_id'],
                'status' => $position === 0 ? ApprovalStep::STATUS_PENDING : ApprovalStep::STATUS_WAITING,
            ]);
        }

        $this->update(['status' => self::statusForStage($chain[0]['stage'])]);
    }

    /**
     * The ordered stage slugs of the snapshotted chain. Satisfies ApprovalWorkflow::stageChain().
     *
     * @return array<int, string>
     */
    public function stageChain(): array
    {
        return $this->approvalSteps()->pluck('stage')->all();
    }

    /**
     * The step awaiting action, or null once the chain is finished.
     */
    public function currentStep(): ?ApprovalStep
    {
        return $this->approvalSteps()->pending()->first();
    }

    /**
     * Whether the user may act on this application right now — either they are the named
     * approver, they are that approver's sub-approver, or the step is role-wide and they hold
     * the role.
     */
    public function isActionableBy(User $user): bool
    {
        $step = $this->currentStep();

        if ($step === null) {
            return false;
        }

        return ApprovalStep::query()
            ->whereKey($step->getKey())
            ->actionableBy($user, $this->routingModule())
            ->exists();
    }

    /**
     * Approve the stage the chain is sitting on and move it to the next one, or finalise when
     * there is none left.
     *
     * Takes precedence over ApprovalWorkflow::approveCurrentStage (resolve with `insteadof`),
     * which advances the status column alone and would leave the snapshot behind.
     */
    public function approveCurrentStage(User $actor, ?string $comment = null): void
    {
        $this->recordAction($this->currentStage(), $actor, 'approve', $comment);
        $this->advanceStep($actor, ApprovalStep::STATUS_APPROVED, $comment);

        /**
         * The snapshot decides what comes next, not the stage slug: a chain may legitimately
         * hold the same stage twice (HR inserting a second approver against an anchor), which
         * a slug lookup could not tell apart.
         */
        $next = $this->currentStep();

        if ($next === null) {
            $this->finalizeApproval($actor);

            return;
        }

        $this->update(['status' => self::statusForStage($next->stage)]);
    }

    /**
     * Takes precedence over ApprovalWorkflow::reject (resolve with `insteadof`).
     */
    public function reject(User $actor, string $comment): void
    {
        $this->recordAction($this->currentStage(), $actor, 'reject', $comment);
        $this->advanceStep($actor, ApprovalStep::STATUS_REJECTED, $comment);

        $this->update(['status' => 'rejected', 'decided_at' => now()]);
    }

    /**
     * Close the current step and open the next one. The audit trail keeps both who was meant
     * to act and who actually did, which is how a sub-approver's decisions stay traceable.
     */
    protected function advanceStep(User $actor, string $status, ?string $comment): void
    {
        $current = $this->currentStep();

        if ($current === null) {
            return;
        }

        $current->update([
            'status' => $status,
            'acted_by_user_id' => $actor->id,
            'acted_at' => now(),
            'comment' => $comment,
        ]);

        if ($status !== ApprovalStep::STATUS_APPROVED) {
            return;
        }

        $next = $this->approvalSteps()
            ->where('position', '>', $current->position)
            ->where('status', ApprovalStep::STATUS_WAITING)
            ->first();

        $next?->update(['status' => ApprovalStep::STATUS_PENDING]);
    }

    /**
     * Whether an earlier stage has already approved and could be sent back to.
     */
    public function hasPreviousStep(): bool
    {
        return $this->previousApprovedStep() !== null;
    }

    private function previousApprovedStep(): ?ApprovalStep
    {
        $current = $this->currentStep();

        if ($current === null) {
            return null;
        }

        /**
         * reorder() first: the relation sorts by position ascending, and an added orderByDesc
         * would rank behind it — handing back the earliest approved stage instead of the latest.
         */
        return $this->approvalSteps()
            ->where('position', '<', $current->position)
            ->where('status', ApprovalStep::STATUS_APPROVED)
            ->reorder('position', 'desc')
            ->first();
    }

    /**
     * Take the chain out of everyone's queue without losing where it had reached — used while
     * an application sits with the applicant after being returned.
     */
    public function suspendChain(): void
    {
        $this->currentStep()?->update(['status' => ApprovalStep::STATUS_WAITING]);
    }

    /**
     * Put the chain back on the earliest stage still to act, which is where it was suspended.
     */
    public function resumeChain(): void
    {
        if ($this->currentStep() !== null) {
            return;
        }

        $this->approvalSteps()
            ->where('status', ApprovalStep::STATUS_WAITING)
            ->orderBy('position')
            ->first()
            ?->update(['status' => ApprovalStep::STATUS_PENDING]);
    }

    /**
     * Hand the application back to the stage before this one, clearing that stage's decision so
     * it has to be made again. The action log keeps the original decision.
     */
    public function reopenPreviousStep(): void
    {
        $previous = $this->previousApprovedStep();

        if ($previous === null) {
            return;
        }

        $this->currentStep()?->update(['status' => ApprovalStep::STATUS_WAITING]);

        $previous->update([
            'status' => ApprovalStep::STATUS_PENDING,
            'acted_by_user_id' => null,
            'acted_at' => null,
            'comment' => null,
        ]);
    }

    /**
     * Applications sitting on a step this user can act on.
     */
    public function scopeAwaiting(Builder $query, User $user): Builder
    {
        $module = $this->routingModule();

        return $query->whereHas(
            'approvalSteps',
            fn (Builder $step) => $step->pending()->actionableBy($user, $module)
        );
    }
}
