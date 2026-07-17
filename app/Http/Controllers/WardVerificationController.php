<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Ward;
use App\Services\DependantRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WardVerificationController extends Controller
{
    public function __construct(private readonly DependantRegistry $registry) {}

    private function authorizeVerifier(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->hasRole('hr') || $user?->hasRole('admin'), 403);
    }

    public function queue(Request $request): View
    {
        $this->authorizeVerifier($request);

        $wards = Ward::with('staff')
            ->where('status', Ward::STATUS_PENDING)
            ->latest()
            ->paginate(20);

        return view('wardregistration.wardapproval', compact('wards'));
    }

    /**
     * Every dependant on one staff member's record, so HR can see the family, record a death and
     * print chits from one place.
     */
    public function register(Request $request, Staff $staff): View
    {
        $this->authorizeVerifier($request);

        return view('wardregistration.register', [
            'staff' => $staff,
            'wards' => $staff->wards()->with(['verifiedBy', 'deceasedRecordedBy'])->orderBy('dependant_no')->get(),
            'remaining' => $this->registry->remainingSlots($staff),
        ]);
    }

    public function verify(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorizeVerifier($request);
        abort_unless($ward->isPending(), 422, 'This ward has already been processed.');

        $ward->verify($request->user());

        return back()->with('success', "{$ward->full_name} verified as {$ward->dependant_no}. A chit can now be printed.");
    }

    public function reject(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorizeVerifier($request);
        abort_unless($ward->isPending(), 422, 'This ward has already been processed.');

        $validated = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $ward->reject($request->user(), $validated['reason']);

        return back()->with('success', 'Ward registration rejected. Its number has been released.');
    }

    /**
     * Record a dependant's death, which frees their slot so the staff member may register a
     * replacement. Their number stays with them and is never given to anyone else.
     */
    public function markDeceased(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorizeVerifier($request);

        abort_if($ward->isDeceased(), 422, 'This dependant is already recorded as deceased.');
        abort_if($ward->isRejected(), 422, 'A rejected registration is not a dependant.');

        $validated = $request->validate([
            'deceased_on' => ['required', 'date', 'before_or_equal:today', 'after_or_equal:'.$ward->date_of_birth->toDateString()],
        ], [
            'deceased_on.after_or_equal' => 'The date cannot be before the dependant was born.',
        ]);

        $ward->markDeceased($request->user(), $validated['deceased_on']);

        $noun = $ward->relationship === Ward::RELATIONSHIP_SPOUSE ? 'spouse' : 'dependant';

        return back()->with(
            'success',
            "{$ward->full_name} recorded as deceased. The staff member may now register another {$noun}.",
        );
    }

    public function chit(Request $request, Ward $ward): View
    {
        $this->authorizeVerifier($request);

        return StaffWardController::renderChit($ward);
    }
}
