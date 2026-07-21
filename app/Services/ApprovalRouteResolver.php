<?php

namespace App\Services;

use App\Exceptions\UnroutableApplicationException;
use App\Models\ApprovalRouteRule;
use App\Models\Department;
use App\Models\Staff;

/**
 * Derives an application's approval chain from the applicant's place in the org tree, then
 * applies HR's route rules on top.
 *
 * Academic:     Department(HOD) -> Faculty(Dean)      -> College(Provost) -> HR
 * Non-academic: Department(HOD) -> Directorate(Director)                  -> HR
 *
 * A staff member attached above the leaf simply has fewer ancestors, so someone sitting
 * directly under a Dean starts at the Dean with no special-casing. The Registrar is not in
 * the default non-academic chain; HR inserts it per department or job with a route rule.
 */
class ApprovalRouteResolver
{
    /** The terminal stage every chain ends on, unless a module overrides it. */
    public const STAGE_HR = 'hr';

    /**
     * Stages held by a university-wide officer rather than the head of a node. They are not
     * found by walking the applicant's ancestry, so a module names them as trailing stages.
     *
     * @var array<int, string>
     */
    public const UNIVERSITY_WIDE_STAGES = [self::STAGE_HR, 'provc', 'finance'];

    /**
     * Node types whose head is not part of the default chain.
     *
     * @var array<int, string>
     */
    private const EXCLUDED_FROM_DEFAULT_CHAIN = [Department::TYPE_REGISTRY];

    /**
     * The resolved chain for a staff member's application.
     *
     * @param  array<int, string>  $terminalStages  university-wide stages closing the chain, in order
     * @return array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>
     *
     * @throws UnroutableApplicationException
     */
    public function resolve(Staff $staff, string $module, array $terminalStages = [self::STAGE_HR]): array
    {
        $node = $staff->departmentNode;

        if ($node === null) {
            throw UnroutableApplicationException::staffHasNoDepartment($staff);
        }

        $chain = $this->deriveFromTree($staff, $node);

        /**
         * The terminal stages join the chain before rules are applied, so that a rule naming one
         * of them (replacing the HR approver, say) acts on it rather than appending a second
         * copy of it.
         */
        foreach ($terminalStages as $stage) {
            $chain[] = $this->terminalStep($stage);
        }

        $chain = $this->applyRouteRules($chain, $module, $node, $staff);

        return $this->dedupe($chain);
    }

    /**
     * Walk the applicant's node up to the root, collecting each head as a stage.
     *
     * @return array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>
     */
    private function deriveFromTree(Staff $staff, Department $node): array
    {
        $chain = [];

        foreach ($node->ancestryChain() as $ancestor) {
            $stage = $ancestor->headRole();

            if ($stage === null || in_array($ancestor->type, self::EXCLUDED_FROM_DEFAULT_CHAIN, true)) {
                continue;
            }

            $head = $ancestor->head;

            /**
             * A head with no login cannot be routed to. Treat the unit as headless and let the
             * request escalate, rather than leaving the stage unnamed — an unnamed stage falls
             * back to role-wide matching, which would hand the request to every holder of that
             * role in the university.
             */
            if ($head === null || $head->user_id === null) {
                continue;
            }

            /**
             * Nobody approves their own application: hand it to the head of a peer node at the
             * same level, and where there is no peer with a different head, drop the stage so
             * the request escalates to the next level up.
             */
            if ($head->id === $staff->id) {
                $peer = $this->peerNodeFor($ancestor, $staff);

                if ($peer === null) {
                    continue;
                }

                $chain[] = [
                    'stage' => $stage,
                    'approver_user_id' => $peer->head->user_id,
                    'department_id' => $peer->id,
                ];

                continue;
            }

            $chain[] = [
                'stage' => $stage,
                'approver_user_id' => $head->user_id,
                'department_id' => $ancestor->id,
            ];
        }

        return $chain;
    }

    /**
     * A sibling node whose head is someone other than the applicant, used when the applicant
     * heads the node themselves. One person heading several peer units is why the applicant
     * has to be excluded here and not only in the caller.
     */
    private function peerNodeFor(Department $node, Staff $staff): ?Department
    {
        return $node->peers()
            ->first(fn (Department $peer) => $peer->head !== null
                && $peer->head->user_id !== null
                && $peer->head->id !== $staff->id);
    }

    /**
     * @param  array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>  $chain
     * @return array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>
     */
    private function applyRouteRules(array $chain, string $module, Department $node, Staff $staff): array
    {
        /**
         * A rule may be scoped to any unit above the applicant as well as their own, so that
         * scoping one to a faculty covers every department beneath it.
         */
        $ancestorIds = array_map(fn (Department $ancestor) => $ancestor->id, $node->ancestryChain());

        $rules = ApprovalRouteRule::matching(
            $module,
            $ancestorIds,
            $staff->currentPosition?->job_position_id,
        );

        foreach ($this->orderByPrecedence($rules, $ancestorIds) as $rule) {
            $chain = $this->applyRule($chain, $rule, $node);
        }

        return $chain;
    }

    /**
     * Least specific first, so the most specific rule is applied last and therefore wins.
     * Within equally specific rules, one scoped to the applicant's own unit beats one scoped
     * to a unit further up the tree.
     *
     * @param  \Illuminate\Database\Eloquent\Collection<int, ApprovalRouteRule>  $rules
     * @param  array<int, int>  $ancestorIds  leaf-first
     * @return array<int, ApprovalRouteRule>
     */
    private function orderByPrecedence(\Illuminate\Database\Eloquent\Collection $rules, array $ancestorIds): array
    {
        $depth = function (ApprovalRouteRule $rule) use ($ancestorIds): int {
            if ($rule->department_id === null) {
                return -1;
            }

            $index = array_search($rule->department_id, $ancestorIds, true);

            return $index === false ? -1 : count($ancestorIds) - (int) $index;
        };

        return $rules
            ->sortBy(fn (ApprovalRouteRule $rule) => [$rule->specificity(), $depth($rule)])
            ->values()
            ->all();
    }

    /**
     * @param  array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>  $chain
     * @return array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>
     */
    private function applyRule(array $chain, ApprovalRouteRule $rule, Department $node): array
    {
        $step = [
            'stage' => $rule->stage,
            'approver_user_id' => $rule->approver_user_id ?? $this->derivedApproverFor($rule->stage, $node),
            'department_id' => null,
        ];

        if ($rule->mode === ApprovalRouteRule::MODE_REPLACE) {
            foreach ($chain as $index => $existing) {
                if ($existing['stage'] === $rule->stage) {
                    $step['department_id'] = $existing['department_id'];
                    $chain[$index] = $step;

                    return array_values($chain);
                }
            }

            /** Nothing to replace — the stage is absent from this applicant's chain, so add it. */
            array_splice($chain, $this->beforeTerminal($chain), 0, [$step]);

            return array_values($chain);
        }

        $anchorIndex = $this->indexOfStage($chain, $rule->anchor_stage);

        if ($anchorIndex === null) {
            /** The anchor is not in this applicant's chain; keep the approver rather than silently drop the rule. */
            array_splice($chain, $this->beforeTerminal($chain), 0, [$step]);

            return array_values($chain);
        }

        $offset = $rule->mode === ApprovalRouteRule::MODE_INSERT_AFTER ? $anchorIndex + 1 : $anchorIndex;
        array_splice($chain, $offset, 0, [$step]);

        return array_values($chain);
    }

    /**
     * Where a step with nowhere else to go belongs: after the heads drawn from the org tree but
     * before the university-wide stages that close the chain. Those must stay last — an inserted
     * approver has to be seen before Finance authorises payment, not after.
     *
     * @param  array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>  $chain
     */
    private function beforeTerminal(array $chain): int
    {
        $index = count($chain);

        while ($index > 0 && in_array($chain[$index - 1]['stage'], self::UNIVERSITY_WIDE_STAGES, true)) {
            $index--;
        }

        return $index;
    }

    /**
     * The person a rule's stage resolves to when the rule does not pin one: the nearest
     * ancestor of the applicant's node whose head holds that stage.
     */
    private function derivedApproverFor(string $stage, Department $node): ?int
    {
        foreach ($node->ancestryChain() as $ancestor) {
            if ($ancestor->headRole() === $stage && $ancestor->head?->user_id !== null) {
                return $ancestor->head->user_id;
            }
        }

        /**
         * The stage's node is outside the applicant's ancestry — a Registrar inserted for a
         * department in the academic tree, say. Fall back to the sole node of that type.
         */
        $type = array_search($stage, Department::HEAD_ROLES, true);

        if ($type === false) {
            return null;
        }

        $candidates = Department::query()->where('type', $type)->whereNotNull('head_staff_id')->get();

        return $candidates->count() === 1
            ? $candidates->first()->head?->user_id
            : null;
    }

    /**
     * @param  array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>  $chain
     */
    private function indexOfStage(array $chain, ?string $stage): ?int
    {
        if ($stage === null) {
            return null;
        }

        foreach ($chain as $index => $step) {
            if ($step['stage'] === $stage) {
                return $index;
            }
        }

        return null;
    }

    /**
     * @return array{stage: string, approver_user_id: int|null, department_id: int|null}
     */
    private function terminalStep(string $stage): array
    {
        return ['stage' => $stage, 'approver_user_id' => null, 'department_id' => null];
    }

    /**
     * Collapse a stage that resolves to the same person twice in a row, which happens when one
     * person heads both a department and its faculty.
     *
     * @param  array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>  $chain
     * @return array<int, array{stage: string, approver_user_id: int|null, department_id: int|null}>
     */
    private function dedupe(array $chain): array
    {
        $result = [];

        foreach ($chain as $step) {
            $previous = end($result);

            if ($previous !== false
                && $previous['approver_user_id'] !== null
                && $previous['approver_user_id'] === $step['approver_user_id']) {
                continue;
            }

            $result[] = $step;
        }

        return array_values($result);
    }
}
