<?php

namespace App\Http\Controllers;

use App\Models\StudyLeaveApplication;
use App\Models\StudyLeaveIntention;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyLeaveApprovalController extends Controller
{
    /**
     * Resolve the model class for a workflow phase.
     *
     * @return class-string<\Illuminate\Database\Eloquent\Model>
     */
    private function modelClass(string $phase): string
    {
        return $phase === 'intention' ? StudyLeaveIntention::class : StudyLeaveApplication::class;
    }

    public function queue(Request $request, string $phase, string $stage): View
    {
        abort_unless($request->user()?->hasRole($stage), 403);

        $modelClass = $this->modelClass($phase);

        $records = $modelClass::query()
            ->with(['staff', 'actions.actor'])
            ->where('status', 'pending_'.$stage)
            ->latest()
            ->paginate(20);

        return view('studyleave.approvalqueue', compact('records', 'phase', 'stage'));
    }

    public function action(Request $request, string $phase, int $record): RedirectResponse
    {
        /** @var Model&\App\Models\Concerns\StudyLeaveWorkflow $model */
        $model = $this->modelClass($phase)::findOrFail($record);

        $stage = $model->currentStage();

        abort_if($stage === null, 422, 'This record is not awaiting approval.');
        abort_unless($request->user()->hasRole($stage), 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject'],
        ]);

        if ($validated['decision'] === 'approve') {
            $model->approveCurrentStage($request->user(), $validated['comment'] ?? null);
            $message = $model->isApproved() ? 'Final approval recorded.' : 'Approved and forwarded to the next stage.';
        } else {
            $model->reject($request->user(), $validated['comment']);
            $message = 'Rejected.';
        }

        return redirect()->route('studyleave.queue', [$phase, $stage])->with('success', $message);
    }
}
