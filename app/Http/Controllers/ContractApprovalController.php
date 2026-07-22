<?php

namespace App\Http\Controllers;

use App\Models\ApprovalStep;
use App\Models\ContractRenewal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Contract renewal approval queue.
 *
 * A queue holds the renewals whose current step names this user (or names a principal who has
 * made them a sub-approver), rather than every renewal at a given stage university-wide.
 */
class ContractApprovalController extends Controller
{
    public function queue(Request $request): View
    {
        $renewals = ContractRenewal::with(['staff.departmentNode', 'contract', 'actions.actor', 'approvalSteps.approver'])
            ->awaiting($request->user())
            ->latest()
            ->paginate(20);

        return view('contract.approvalqueue', compact('renewals'));
    }

    public function action(Request $request, ContractRenewal $renewal): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,return_applicant'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject,return_applicant'],
        ]);

        $comment = $validated['comment'] ?? null;

        /**
         * An approver and their sub-approver share a queue, so lock the row and re-check inside
         * the transaction — otherwise two simultaneous decisions both pass the check, and this
         * chain ends by extending a contract.
         */
        $message = DB::transaction(function () use ($renewal, $user, $validated, $comment) {
            $renewal = ContractRenewal::whereKey($renewal->getKey())->lockForUpdate()->firstOrFail();

            abort_unless($renewal->isActionableBy($user), 403, 'This application is not awaiting your approval.');

            switch ($validated['decision']) {
                case 'reject':
                    $renewal->reject($user, $comment);

                    return 'Application rejected.';

                case 'return_applicant':
                    $renewal->returnToApplicant($user, $comment);

                    return 'Application returned to the applicant.';

                default:
                    $renewal->approveCurrentStage($user, $comment);

                    return $renewal->isApproved()
                        ? 'Renewal approved and contract extended.'
                        : 'Approved and forwarded to '.ApprovalStep::stageLabel($renewal->currentStep()->stage).'.';
            }
        });

        return redirect()->route('contract.queue')->with('success', $message);
    }
}
