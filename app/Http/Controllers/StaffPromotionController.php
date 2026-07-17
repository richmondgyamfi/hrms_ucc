<?php

namespace App\Http\Controllers;

use App\Exceptions\UnroutableApplicationException;
use App\Models\ApprovalStep;
use App\Models\JobPosition;
use App\Models\PromotionApplication;
use App\Services\PromotionEligibilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffPromotionController extends Controller
{
    public function __construct(private readonly PromotionEligibilityService $eligibility) {}

    public function create(Request $request): View
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $current = $staff->currentPosition?->jobPosition;
        $targetPositions = JobPosition::when($current, fn ($q) => $q->whereKeyNot($current->id))
            ->orderBy('title')
            ->get();

        $yearsInRank = $this->eligibility->yearsInCurrentRank($staff);

        return view('staff.applypromotion', compact('staff', 'current', 'targetPositions', 'yearsInRank'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $validated = $request->validate([
            'target_job_position_id' => ['required', 'integer', 'exists:job_positions,id'],
            'justification' => ['nullable', 'string', 'max:5000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        $current = $staff->currentPosition?->jobPosition;

        if ($current && (int) $validated['target_job_position_id'] === $current->id) {
            return back()->withInput()->withErrors(['target_job_position_id' => 'The target rank must differ from your current rank.']);
        }

        if ($staff->promotionApplications()->open()->exists()) {
            return back()->withInput()->withErrors(['target_job_position_id' => 'You already have a promotion application in progress.']);
        }

        $target = JobPosition::findOrFail($validated['target_job_position_id']);
        $evaluation = $this->eligibility->evaluate($staff, $target);

        if (! $evaluation['eligible']) {
            return back()->withInput()->withErrors(['target_job_position_id' => $evaluation['reason']]);
        }

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('promotion_documents', 'public');
        }

        try {
            $application = DB::transaction(function () use ($staff, $current, $target, $validated, $documentPath, $evaluation) {
                $application = $staff->promotionApplications()->create([
                    'academic' => $staff->isAcademic(),
                    'current_job_position_id' => $current?->id,
                    'target_job_position_id' => $target->id,
                    'justification' => $validated['justification'] ?? null,
                    'document_path' => $documentPath,
                    'years_in_rank' => $evaluation['years_in_rank'] ?? 0,
                    'status' => PromotionApplication::statusForStage('hod'),
                ]);

                $application->buildApprovalChain($staff);

                return $application;
            });
        } catch (UnroutableApplicationException $e) {
            return back()->withInput()->withErrors(['target_job_position_id' => $e->userMessage()]);
        }

        $stage = ApprovalStep::stageLabel($application->currentStep()?->stage ?? '');

        return redirect()->route('staff.promotiontracking')
            ->with('success', "Promotion application submitted. Awaiting {$stage} approval.");
    }

    public function resubmit(Request $request, PromotionApplication $application): RedirectResponse
    {
        $staff = $request->user()->staff;

        abort_if($staff === null || $application->staff_id !== $staff->id, 403);
        abort_unless($application->isReturned(), 422, 'Only a returned application can be resubmitted.');

        $validated = $request->validate([
            'justification' => ['nullable', 'string', 'max:5000'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
        ]);

        if (array_key_exists('justification', $validated) && $validated['justification'] !== null) {
            $application->justification = $validated['justification'];
        }

        if ($request->hasFile('document')) {
            $application->document_path = $request->file('document')->store('promotion_documents', 'public');
        }

        $application->save();
        $application->resubmit($request->user());

        return redirect()->route('staff.promotiontracking')->with('success', 'Application resubmitted.');
    }

    public function tracking(Request $request): View
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $applications = $staff->promotionApplications()
            ->with(['currentJobPosition', 'targetJobPosition', 'actions.actor', 'assessors'])
            ->latest()
            ->get();

        return view('staff.promotiontracking', compact('staff', 'applications'));
    }
}
