<?php

namespace App\Http\Controllers;

use App\Models\StudyLeaveApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class StaffStudyLeaveController extends Controller
{
    /**
     * Statuses that mean a record is still moving through the workflow.
     *
     * @return array<int, string>
     */
    private function openStatuses(): array
    {
        return ['pending_hod', 'pending_dean', 'pending_director', 'pending_provost', 'pending_hr'];
    }

    private function staffOrFail(Request $request)
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        return $staff;
    }

    // ---- Phase 1: Intention ----

    public function intentionIndex(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $intentions = $staff->studyLeaveIntentions()->with('actions.actor')->latest()->get();

        return view('staff.studyleaveintension', compact('staff', 'intentions'));
    }

    public function storeIntention(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $validated = $request->validate([
            'research_area' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:120'],
            'rationale' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($staff->studyLeaveIntentions()->whereIn('status', $this->openStatuses())->exists()) {
            return back()->withInput()->withErrors(['research_area' => 'You already have a study leave intention in progress.']);
        }

        $staff->studyLeaveIntentions()->create([
            'academic' => $staff->isAcademic(),
            'research_area' => $validated['research_area'],
            'institution' => $validated['institution'],
            'duration_months' => $validated['duration_months'],
            'rationale' => $validated['rationale'] ?? null,
            'status' => 'pending_hod',
        ]);

        return redirect()->route('staff.studyleaveintension')->with('success', 'Study leave intention submitted. Awaiting approval.');
    }

    // ---- Phase 2: Formal application ----

    public function applicationIndex(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $approvedIntention = $staff->studyLeaveIntentions()
            ->where('status', 'approved')
            ->whereDoesntHave('application')
            ->latest()
            ->first();

        $applications = $staff->studyLeaveApplications()->with(['intention', 'actions.actor'])->latest()->get();
        $fundingTypes = StudyLeaveApplication::FUNDING_TYPES;

        return view('staff.studyleaveform', compact('staff', 'approvedIntention', 'applications', 'fundingTypes'));
    }

    public function storeApplication(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $intention = $staff->studyLeaveIntentions()
            ->where('status', 'approved')
            ->whereDoesntHave('application')
            ->latest()
            ->first();

        if ($intention === null) {
            return back()->withErrors(['program' => 'You need an approved study leave intention before submitting a formal application.']);
        }

        $validated = $request->validate([
            'program' => ['required', 'string', 'max:255'],
            'institution' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'funding_type' => ['required', 'in:'.implode(',', StudyLeaveApplication::FUNDING_TYPES)],
            'sponsor' => ['nullable', 'string', 'max:255'],
        ]);

        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);
        $studyYears = (int) ceil($start->diffInMonths($end) / 12);
        $bondYears = max(1, $studyYears) * 2;

        $staff->studyLeaveApplications()->create([
            'study_leave_intention_id' => $intention->id,
            'academic' => $intention->academic,
            'program' => $validated['program'],
            'institution' => $validated['institution'],
            'start_date' => $start,
            'end_date' => $end,
            'funding_type' => $validated['funding_type'],
            'sponsor' => $validated['sponsor'] ?? null,
            'bond_years' => $bondYears,
            'status' => 'pending_hod',
        ]);

        return redirect()->route('staff.studyleaveform')->with('success', "Study leave application submitted (bond: {$bondYears} years). Awaiting approval.");
    }
}
