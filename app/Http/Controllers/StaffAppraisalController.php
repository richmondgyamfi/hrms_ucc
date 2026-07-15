<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\AppraisalCompetency;
use App\Models\AppraisalCycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffAppraisalController extends Controller
{
    private function staffOrFail(Request $request)
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        return $staff;
    }

    public function index(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $openCycle = AppraisalCycle::open()->latest()->first();
        $current = $openCycle
            ? $staff->appraisals()->with(['goals', 'competencyRatings.competency', 'supervisor'])->where('appraisal_cycle_id', $openCycle->id)->first()
            : null;

        $competencies = AppraisalCompetency::where('active', true)->orderBy('name')->get();
        $history = $staff->appraisals()->with('cycle')->where('status', Appraisal::STATUS_COMPLETED)->latest()->get();

        return view('staff.staffappraisal', compact('staff', 'openCycle', 'current', 'competencies', 'history'));
    }

    public function start(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $openCycle = AppraisalCycle::open()->latest()->firstOrFail();

        $staff->appraisals()->firstOrCreate(
            ['appraisal_cycle_id' => $openCycle->id],
            ['status' => Appraisal::STATUS_SELF],
        );

        return redirect()->route('staff.staffappraisal')->with('success', 'Self-assessment started.');
    }

    public function submitSelf(Request $request, Appraisal $appraisal): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($appraisal->staff_id !== $staff->id, 403);
        abort_unless($appraisal->isSelfAssessment(), 422, 'This appraisal is not in the self-assessment stage.');

        $validated = $request->validate([
            'self_overall_comment' => ['nullable', 'string', 'max:5000'],
            'goals' => ['required', 'array', 'min:1'],
            'goals.*.description' => ['required', 'string', 'max:255'],
            'goals.*.weight' => ['required', 'integer', 'min:0', 'max:100'],
            'goals.*.self_rating' => ['required', 'integer', 'min:1', 'max:5'],
            'competencies' => ['array'],
            'competencies.*.self_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
        ]);

        DB::transaction(function () use ($appraisal, $validated) {
            $appraisal->goals()->delete();
            foreach ($validated['goals'] as $goal) {
                $appraisal->goals()->create([
                    'description' => $goal['description'],
                    'weight' => $goal['weight'],
                    'self_rating' => $goal['self_rating'],
                ]);
            }

            foreach ($validated['competencies'] ?? [] as $competencyId => $data) {
                if (($data['self_rating'] ?? null) === null) {
                    continue;
                }
                $appraisal->competencyRatings()->updateOrCreate(
                    ['appraisal_competency_id' => $competencyId],
                    ['self_rating' => $data['self_rating']],
                );
            }

            $appraisal->update(['self_overall_comment' => $validated['self_overall_comment'] ?? null]);
            $appraisal->load('goals', 'competencyRatings');
            $appraisal->submitSelf();
        });

        return redirect()->route('staff.staffappraisal')->with('success', 'Self-assessment submitted to your supervisor.');
    }

    public function submitStaffComment(Request $request, Appraisal $appraisal): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($appraisal->staff_id !== $staff->id, 403);
        abort_unless($appraisal->isStaffComment(), 422, 'This appraisal is not awaiting your comment.');

        $validated = $request->validate(['staff_final_comment' => ['nullable', 'string', 'max:5000']]);
        $appraisal->submitStaffComment($validated['staff_final_comment'] ?? null);

        return redirect()->route('staff.staffappraisal')->with('success', 'Appraisal completed.');
    }
}
