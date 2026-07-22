<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Leave approval queues.
 *
 * A queue holds the applications whose current step names this user (or names a principal who
 * has made them a sub-approver), rather than every application at a given stage university-wide.
 */
class LeaveApprovalController extends Controller
{
    public function queue(Request $request): View
    {
        $user = $request->user();

        $applications = LeaveApplication::with(['staff.departmentNode', 'leaveType', 'approvalSteps.approver'])
            ->awaiting($user)
            ->latest()
            ->paginate(20);

        return view('leave.approvalqueue', compact('applications'));
    }

    public function action(Request $request, LeaveApplication $application): RedirectResponse
    {
        $user = $request->user();
        $data = $this->validateDecision($request);

        /**
         * An approver and their sub-approver share a queue, so two people can genuinely click
         * at the same moment. Lock the row and re-check inside the transaction, otherwise both
         * decisions pass the check and the chain advances twice on one approval.
         */
        $message = DB::transaction(function () use ($application, $user, $data) {
            $application = LeaveApplication::whereKey($application->getKey())->lockForUpdate()->firstOrFail();

            abort_unless($application->isActionableBy($user), 403, 'This application is not awaiting your approval.');

            if ($data['decision'] === 'reject') {
                $application->reject($user, $data['rejection_reason']);

                return 'Application rejected.';
            }

            $application->approveCurrentStage($user, $data['comment'] ?? null);

            $next = $application->currentStep();

            return $next === null
                ? 'Leave approved.'
                : 'Application approved and forwarded to '.LeaveApplication::stageLabel($next->stage).'.';
        });

        return redirect()->route('leave.queue')->with('success', $message);
    }

    /**
     * @return array{decision: string, rejection_reason: string|null, comment: string|null}
     */
    private function validateDecision(Request $request): array
    {
        return $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:decision,reject', 'nullable', 'string', 'max:1000'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
