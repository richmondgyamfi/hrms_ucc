<?php

namespace App\Http\Controllers;

use App\Models\ApprovalStep;
use App\Models\PartTimeClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Part-time claim approval queue.
 *
 * A queue holds the claims whose current step names this user (or names a principal who has
 * made them a sub-approver), rather than every claim at a given stage university-wide.
 */
class ClaimApprovalController extends Controller
{
    public function queue(Request $request): View
    {
        $claims = PartTimeClaim::with(['staff.departmentNode', 'items', 'actions.actor', 'approvalSteps.approver'])
            ->awaiting($request->user())
            ->latest()
            ->paginate(20);

        return view('parttimeclaim.approvalqueue', compact('claims'));
    }

    public function action(Request $request, PartTimeClaim $claim): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject'],
        ]);

        /**
         * An approver and their sub-approver share a queue, so lock the row and re-check inside
         * the transaction — otherwise two simultaneous decisions both pass the check.
         */
        $message = DB::transaction(function () use ($claim, $user, $validated) {
            $claim = PartTimeClaim::whereKey($claim->getKey())->lockForUpdate()->firstOrFail();

            abort_unless($claim->isActionableBy($user), 403, 'This claim is not awaiting your approval.');

            if ($validated['decision'] === 'reject') {
                $claim->reject($user, $validated['comment']);

                return 'Claim rejected.';
            }

            $claim->approveCurrentStage($user, $validated['comment'] ?? null);

            return $claim->isPaid()
                ? 'Claim approved and payment authorised.'
                : 'Approved and forwarded to '.ApprovalStep::stageLabel($claim->currentStep()->stage).'.';
        });

        return redirect()->route('claim.queue')->with('success', $message);
    }
}
