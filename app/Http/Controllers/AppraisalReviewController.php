<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AppraisalReviewController extends Controller
{
    public function queue(Request $request): View
    {
        abort_unless($request->user()?->hasRole('hod'), 403);

        $appraisals = Appraisal::with(['staff', 'cycle'])
            ->where('status', Appraisal::STATUS_SUPERVISOR)
            ->latest()
            ->paginate(20);

        return view('appraisal.staffappraisal', compact('appraisals'));
    }

    public function review(Request $request, Appraisal $appraisal): View
    {
        abort_unless($request->user()?->hasRole('hod'), 403);
        abort_unless($appraisal->isSupervisorReview(), 422, 'This appraisal is not awaiting supervisor review.');

        $appraisal->load(['staff', 'cycle', 'goals', 'competencyRatings.competency']);

        return view('appraisal.review', compact('appraisal'));
    }

    public function submitReview(Request $request, Appraisal $appraisal): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('hod'), 403);
        abort_unless($appraisal->isSupervisorReview(), 422, 'This appraisal is not awaiting supervisor review.');

        $validated = $request->validate([
            'supervisor_comment' => ['nullable', 'string', 'max:5000'],
            'goals' => ['array'],
            'goals.*.supervisor_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'competencies' => ['array'],
            'competencies.*.supervisor_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        DB::transaction(function () use ($appraisal, $validated, $request) {
            foreach ($validated['goals'] ?? [] as $goalId => $data) {
                $appraisal->goals()->whereKey($goalId)->update(['supervisor_rating' => $data['supervisor_rating']]);
            }

            foreach ($validated['competencies'] ?? [] as $competencyId => $data) {
                if (($data['supervisor_rating'] ?? null) === null) {
                    continue;
                }
                $appraisal->competencyRatings()->updateOrCreate(
                    ['appraisal_competency_id' => $competencyId],
                    ['supervisor_rating' => $data['supervisor_rating']],
                );
            }

            $appraisal->load('goals', 'competencyRatings');
            $appraisal->submitSupervisorReview($request->user(), $validated['supervisor_comment'] ?? null);
        });

        return redirect()->route('appraisal.staffappraisal')->with('success', 'Review submitted; returned to staff for their comment.');
    }
}
