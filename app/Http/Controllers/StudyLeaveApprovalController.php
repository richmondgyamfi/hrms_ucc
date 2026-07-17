<?php

namespace App\Http\Controllers;

use App\Models\ApprovalStep;
use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Study-leave approval queues.
 *
 * The phase stays in the URL because an intention and a formal application are different things
 * to review. The stage does not: which stage a user acts at is decided by the applicant's place
 * in the org tree, so each approver has one personal queue per phase.
 */
class StudyLeaveApprovalController extends Controller
{
    /**
     * Resolve the model class for a workflow phase.
     *
     * @return class-string<Model>
     */
    private function modelClass(string $phase): string
    {
        return $phase === 'intention' ? StudyLeaveIntention::class : StudyLeaveApplication::class;
    }

    public function queue(Request $request, string $phase): View
    {
        $modelClass = $this->modelClass($phase);

        $records = $modelClass::query()
            ->with(['staff.departmentNode', 'actions.actor', 'approvalSteps.approver'])
            ->awaiting($request->user())
            ->latest()
            ->paginate(20);

        return view('studyleave.approvalqueue', compact('records', 'phase'));
    }

    public function action(Request $request, string $phase, int $record): RedirectResponse
    {
        $user = $request->user();
        $modelClass = $this->modelClass($phase);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject'],
        ]);

        /**
         * An approver and their sub-approver share a queue, so lock the row and re-check inside
         * the transaction — otherwise two simultaneous decisions both pass the check.
         */
        $message = DB::transaction(function () use ($modelClass, $record, $user, $validated) {
            /** @var Model&\App\Models\Concerns\StudyLeaveWorkflow $model */
            $model = $modelClass::whereKey($record)->lockForUpdate()->firstOrFail();

            abort_unless($model->isActionableBy($user), 403, 'This record is not awaiting your approval.');

            if ($validated['decision'] === 'reject') {
                $model->reject($user, $validated['comment']);

                return 'Rejected.';
            }

            $model->approveCurrentStage($user, $validated['comment'] ?? null);

            return $model->isApproved()
                ? 'Final approval recorded.'
                : 'Approved and forwarded to '.ApprovalStep::stageLabel($model->currentStep()->stage).'.';
        });

        return redirect()->route('studyleave.queue', $phase)->with('success', $message);
    }
}
