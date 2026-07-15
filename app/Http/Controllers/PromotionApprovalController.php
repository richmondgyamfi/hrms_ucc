<?php

namespace App\Http\Controllers;

use App\Models\PromotionApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PromotionApprovalController extends Controller
{
    /**
     * List applications awaiting action at a given stage (stage slug == required role slug).
     */
    public function queue(Request $request, string $stage): View
    {
        abort_unless($request->user()?->hasRole($stage), 403);

        $applications = PromotionApplication::with([
            'staff', 'currentJobPosition', 'targetJobPosition', 'assessors', 'actions.actor',
        ])
            ->where('status', PromotionApplication::statusForStage($stage))
            ->latest()
            ->paginate(20);

        return view('promotion.approvalqueue', compact('applications', 'stage'));
    }

    public function action(Request $request, PromotionApplication $application): RedirectResponse
    {
        $stage = $application->currentStage();

        abort_if($stage === null, 422, 'This application is not awaiting approval.');
        abort_unless($request->user()->hasRole($stage), 403);

        $validated = $request->validate([
            'decision' => ['required', 'in:approve,reject,return_applicant,return_stage'],
            'comment' => ['nullable', 'string', 'max:2000', 'required_if:decision,reject,return_applicant'],
        ]);

        $user = $request->user();
        $comment = $validated['comment'] ?? null;

        switch ($validated['decision']) {
            case 'approve':
                $application->approveCurrentStage($user, $comment);
                $message = $application->isApproved() ? 'Promotion approved and new rank assigned.' : 'Approved and forwarded to the next stage.';
                break;
            case 'reject':
                $application->reject($user, $comment);
                $message = 'Application rejected.';
                break;
            case 'return_applicant':
                $application->returnToApplicant($user, $comment);
                $message = 'Application returned to the applicant.';
                break;
            case 'return_stage':
                abort_if($application->previousStage($stage) === null, 422, 'There is no earlier stage to return to.');
                $application->returnToPreviousStage($user, $comment);
                $message = 'Application returned to the previous stage.';
                break;
        }

        return redirect()->route('promotion.queue', $stage)->with('success', $message);
    }
}
