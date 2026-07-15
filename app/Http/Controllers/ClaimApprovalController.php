<?php

namespace App\Http\Controllers;

use App\Models\PartTimeClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClaimApprovalController extends Controller
{
    /**
     * List claims awaiting action at a given stage (stage slug == required role slug).
     */
    public function queue(Request $request, string $stage): View
    {
        abort_unless($request->user()?->hasRole($stage), 403);

        $claims = PartTimeClaim::with(['staff', 'items', 'actions.actor'])
            ->where('status', PartTimeClaim::statusForStage($stage))
            ->latest()
            ->paginate(20);

        return view('parttimeclaim.approvalqueue', compact('claims', 'stage'));
    }

    public function action(Request $request, PartTimeClaim $claim): RedirectResponse
    {
        $stage = $claim->currentStage();

        abort_if($stage === null, 422, 'This claim is not awaiting approval.');
        abort_unless($request->user()->hasRole($stage), 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject'],
        ]);

        if ($validated['decision'] === 'approve') {
            $claim->approveCurrentStage($request->user(), $validated['comment'] ?? null);
            $message = $claim->isPaid() ? 'Claim approved and payment authorised.' : 'Approved and forwarded to the next stage.';
        } else {
            $claim->reject($request->user(), $validated['comment']);
            $message = 'Claim rejected.';
        }

        return redirect()->route('claim.queue', $stage)->with('success', $message);
    }
}
