<?php

namespace App\Http\Controllers;

use App\Models\Appraisal;
use App\Models\AppraisalCycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppraisalOversightController extends Controller
{
    private function authorizeViewer(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->hasRole('hr') || $user?->hasRole('dapqa') || $user?->hasRole('admin'), 403);
    }

    private function canManageCycles(Request $request): bool
    {
        $user = $request->user();

        return (bool) ($user?->hasRole('hr') || $user?->hasRole('admin'));
    }

    public function index(Request $request): View
    {
        $this->authorizeViewer($request);

        $appraisals = Appraisal::with(['staff', 'cycle', 'supervisor'])->latest()->paginate(20);
        $cycles = AppraisalCycle::latest()->get();
        $canManageCycles = $this->canManageCycles($request);

        return view('appraisal.hrstaffappraisal', compact('appraisals', 'cycles', 'canManageCycles'));
    }

    public function show(Request $request, Appraisal $appraisal): View
    {
        $this->authorizeViewer($request);

        $appraisal->load(['staff', 'cycle', 'supervisor', 'goals', 'competencyRatings.competency']);

        return view('appraisal.detail', compact('appraisal'));
    }

    public function storeCycle(Request $request): RedirectResponse
    {
        abort_unless($this->canManageCycles($request), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:50', 'unique:appraisal_cycles,period'],
            'starts_on' => ['nullable', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
        ]);

        AppraisalCycle::create([
            'name' => $validated['name'],
            'period' => $validated['period'],
            'starts_on' => $validated['starts_on'] ?? null,
            'ends_on' => $validated['ends_on'] ?? null,
            'open' => true,
        ]);

        return back()->with('success', 'Appraisal cycle created and opened.');
    }

    public function toggleCycle(Request $request, AppraisalCycle $cycle): RedirectResponse
    {
        abort_unless($this->canManageCycles($request), 403);

        $cycle->update(['open' => ! $cycle->open]);

        return back()->with('success', 'Cycle '.($cycle->open ? 'opened' : 'closed').'.');
    }
}
