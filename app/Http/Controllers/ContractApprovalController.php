<?php

namespace App\Http\Controllers;

use App\Models\ContractRenewal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContractApprovalController extends Controller
{
    public function queue(Request $request, string $stage): View
    {
        abort_unless($request->user()?->hasRole($stage), 403);

        $renewals = ContractRenewal::with(['staff', 'contract', 'actions.actor'])
            ->where('status', ContractRenewal::statusForStage($stage))
            ->latest()
            ->paginate(20);

        return view('contract.approvalqueue', compact('renewals', 'stage'));
    }

    public function action(Request $request, ContractRenewal $renewal): RedirectResponse
    {
        $stage = $renewal->currentStage();

        abort_if($stage === null, 422, 'This application is not awaiting approval.');
        abort_unless($request->user()->hasRole($stage), 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,return_applicant'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject,return_applicant'],
        ]);

        $user = $request->user();
        $comment = $validated['comment'] ?? null;

        switch ($validated['decision']) {
            case 'approve':
                $renewal->approveCurrentStage($user, $comment);
                $message = $renewal->isApproved() ? 'Renewal approved and contract extended.' : 'Approved and forwarded to the next stage.';
                break;
            case 'reject':
                $renewal->reject($user, $comment);
                $message = 'Application rejected.';
                break;
            case 'return_applicant':
                $renewal->returnToApplicant($user, $comment);
                $message = 'Application returned to the applicant.';
                break;
        }

        return redirect()->route('contract.queue', $stage)->with('success', $message);
    }
}
