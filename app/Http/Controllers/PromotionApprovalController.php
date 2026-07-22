<?php

namespace App\Http\Controllers;

use App\Models\ApprovalStep;
use App\Models\PromotionApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Promotion approval queue.
 *
 * A queue holds the applications whose current step names this user (or names a principal who
 * has made them a sub-approver), rather than every application at a given stage university-wide.
 */
class PromotionApprovalController extends Controller
{
    public function queue(Request $request): View
    {
        $applications = PromotionApplication::with([
            'staff.departmentNode', 'currentJobPosition', 'targetJobPosition',
            'assessors', 'actions.actor', 'approvalSteps.approver',
        ])
            ->awaiting($request->user())
            ->latest()
            ->paginate(20);

        return view('promotion.approvalqueue', compact('applications'));
    }

    public function action(Request $request, PromotionApplication $application): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,return_applicant,return_stage'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject,return_applicant'],
        ]);

        $comment = $validated['comment'] ?? null;

        /**
         * An approver and their sub-approver share a queue, so lock the row and re-check inside
         * the transaction — otherwise two simultaneous decisions both pass the check.
         */
        $message = DB::transaction(function () use ($application, $user, $validated, $comment) {
            $application = PromotionApplication::whereKey($application->getKey())->lockForUpdate()->firstOrFail();

            abort_unless($application->isActionableBy($user), 403, 'This application is not awaiting your approval.');

            switch ($validated['decision']) {
                case 'approve':
                    $application->approveCurrentStage($user, $comment);

                    if ($application->isApproved()) {
                        return 'Promotion approved and new rank assigned.';
                    }

                    return 'Approved and forwarded to '.ApprovalStep::stageLabel($application->currentStep()->stage).'.';

                case 'reject':
                    $application->reject($user, $comment);

                    return 'Application rejected.';

                case 'return_applicant':
                    $application->returnToApplicant($user, $comment);

                    return 'Application returned to the applicant.';

                default:
                    abort_unless($application->hasPreviousStep(), 422, 'There is no earlier stage to return to.');
                    $application->returnToPreviousStage($user, $comment);

                    return 'Application returned to '.ApprovalStep::stageLabel($application->currentStep()->stage).'.';
            }
        });

        return redirect()->route('promotion.queue')->with('success', $message);
    }
}
