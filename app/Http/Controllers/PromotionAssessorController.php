<?php

namespace App\Http\Controllers;

use App\Mail\PromotionAssessorInvitation;
use App\Models\PromotionApplication;
use App\Models\PromotionAssessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class PromotionAssessorController extends Controller
{
    /**
     * Assign an assessor (Provost or HR only) and email them a review link.
     */
    public function store(Request $request, PromotionApplication $application): RedirectResponse
    {
        $user = $request->user();

        /**
         * Assessors are assigned by whoever the application is currently with, provided that
         * stage is senior enough — a role check alone would let any Provost in the university
         * assign assessors to an application that is nothing to do with them.
         */
        abort_unless($user !== null && $application->isActionableBy($user), 403);
        abort_unless(
            in_array($application->currentStep()?->stage, ['provost', 'registrar', 'hr'], true),
            403,
            'Assessors are assigned from the Provost stage onwards.',
        );

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $assessor = $application->assessors()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'assigned_by' => $user->id,
        ]);

        Mail::to($assessor->email)->send(new PromotionAssessorInvitation($assessor));

        return back()->with('success', "Assessor {$assessor->name} assigned and invited by email.");
    }

    /**
     * Public review form reached via a tokenised link (no authentication).
     */
    public function show(string $token): View
    {
        $assessor = PromotionAssessor::where('token', $token)
            ->with(['promotionApplication.staff', 'promotionApplication.targetJobPosition'])
            ->firstOrFail();

        return view('promotion.assessment', compact('assessor'));
    }

    public function submit(Request $request, string $token): View
    {
        $assessor = PromotionAssessor::where('token', $token)->firstOrFail();

        $validated = $request->validate([
            'recommendation' => ['required', 'in:recommend,not_recommend'],
            'review' => ['required', 'string', 'max:5000'],
        ]);

        $assessor->update([
            'recommendation' => $validated['recommendation'],
            'review' => $validated['review'],
            'reviewed_at' => now(),
        ]);

        return view('promotion.assessment', ['assessor' => $assessor->fresh(), 'submitted' => true]);
    }
}
