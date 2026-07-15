<?php

namespace App\Http\Controllers;

use App\Models\Clearance;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffClearanceController extends Controller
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

        $active = $staff->clearances()
            ->with(['items.unit', 'items.actor'])
            ->where('status', Clearance::STATUS_IN_PROGRESS)
            ->latest()
            ->first();

        $completed = $staff->clearances()->where('status', Clearance::STATUS_COMPLETED)->latest()->get();

        return view('staff.staffclearance', compact('staff', 'active', 'completed'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        if ($staff->clearances()->where('status', Clearance::STATUS_IN_PROGRESS)->exists()) {
            return back()->withErrors(['type' => 'You already have a clearance in progress.']);
        }

        $validated = $request->validate([
            'type' => ['required', 'in:'.implode(',', Clearance::TYPES)],
            'reason' => ['nullable', 'string', 'max:2000'],
            'forwarding_address' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($staff, $validated) {
            $clearance = $staff->clearances()->create([
                'type' => $validated['type'],
                'reason' => $validated['reason'] ?? null,
                'forwarding_address' => $validated['forwarding_address'] ?? null,
                'status' => Clearance::STATUS_IN_PROGRESS,
            ]);

            $clearance->seedItems();
        });

        return redirect()->route('staff.staffclearance')->with('success', 'Clearance initiated. Unit endorsements are now pending.');
    }

    public function certificate(Request $request, Clearance $clearance): View
    {
        $staff = $this->staffOrFail($request);

        abort_if($clearance->staff_id !== $staff->id, 403);
        abort_unless($clearance->isCompleted(), 404, 'Certificate not yet available.');

        $clearance->load(['staff', 'items.unit', 'items.actor']);

        return view('clearance.certificate', compact('clearance'));
    }
}
