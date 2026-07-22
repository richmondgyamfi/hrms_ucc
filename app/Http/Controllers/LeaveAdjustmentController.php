<?php

namespace App\Http\Controllers;

use App\Models\LeaveAdjustment;
use App\Models\LeaveType;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Manual movements of a staff member's leave balance.
 *
 * Carry-over is HR's alone and needs the official letter's reference on the record. An excess
 * deduction starts as a notice from the staff member's HOD and moves nothing until HR approves
 * it. Every record is kept, decided or not, so the history can be reported on.
 */
class LeaveAdjustmentController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeHr($request);

        $year = (int) $request->query('year', Carbon::now()->year);

        return view('leave.adjustments', [
            'year' => $year,
            'pending' => LeaveAdjustment::with(['staff', 'leaveType', 'requestedBy'])
                ->pending()
                ->latest()
                ->get(),
            'history' => LeaveAdjustment::with(['staff', 'leaveType', 'requestedBy', 'decidedBy'])
                ->where('status', '!=', LeaveAdjustment::STATUS_PENDING_HR)
                ->where('year', $year)
                ->latest('decided_at')
                ->paginate(25),
            'leaveTypes' => LeaveType::where('active', true)->orderBy('name')->get(),
            'staff' => Staff::where('status', 'Active')->orderBy('fname')->get(),
        ]);
    }

    /**
     * HR brings unused days into a year, against an official letter.
     */
    public function storeCarryOver(Request $request): RedirectResponse
    {
        $this->authorizeHr($request);

        $validated = $request->validate([
            'staff_id' => ['required', 'integer', 'exists:staff,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'days' => ['required', 'integer', 'min:1', 'max:365'],
            'reference' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ], [
            'reference.required' => 'Record the reference of the letter authorising this carry-over.',
        ]);

        $adjustment = LeaveAdjustment::create([
            'staff_id' => $validated['staff_id'],
            'leave_type_id' => $validated['leave_type_id'],
            'year' => $validated['year'],
            'days' => $validated['days'],
            'type' => LeaveAdjustment::TYPE_CARRY_OVER,
            'reference' => $validated['reference'],
            'reason' => $validated['reason'] ?? null,
            'requested_by' => $request->user()->id,
            'status' => LeaveAdjustment::STATUS_APPROVED,
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ]);

        return redirect()->route('leave.adjustments', ['year' => $adjustment->year])
            ->with('success', "{$adjustment->days} day(s) carried into {$adjustment->year}.");
    }

    /**
     * A HOD raises a notice that a staff member took days beyond their entitlement. The days come
     * off the following year, and only once HR has approved.
     */
    public function storeExcessNotice(Request $request): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user?->hasRole('hod') || $user?->hasRole('hr') || $user?->hasRole('admin'), 403);

        $validated = $request->validate([
            'staff_id' => ['required', 'integer', 'exists:staff,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'days' => ['required', 'integer', 'min:1', 'max:365'],
            'reason' => ['required', 'string', 'max:1000'],
        ], [
            'reason.required' => 'Say why the extra days were taken — HR needs it to decide.',
        ]);

        $staff = Staff::findOrFail($validated['staff_id']);

        $this->authorizeNoticeFor($request, $staff);

        $adjustment = LeaveAdjustment::create([
            'staff_id' => $staff->id,
            'leave_type_id' => $validated['leave_type_id'],
            /** Excess days always come off the following year's entitlement. */
            'year' => Carbon::now()->year + 1,
            'days' => -abs($validated['days']),
            'type' => LeaveAdjustment::TYPE_EXCESS_DEDUCTION,
            'reason' => $validated['reason'],
            'requested_by' => $user->id,
            'status' => LeaveAdjustment::STATUS_PENDING_HR,
        ]);

        return back()->with(
            'success',
            "Notice sent to HR: {$validated['days']} day(s) to be deducted from {$adjustment->year}. Nothing changes until HR approves it.",
        );
    }

    public function decide(Request $request, LeaveAdjustment $adjustment): RedirectResponse
    {
        $this->authorizeHr($request);

        abort_unless($adjustment->isPending(), 422, 'This adjustment has already been decided.');

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'reject'])],
            'decision_note' => ['nullable', 'string', 'max:1000', 'required_if:decision,reject'],
        ]);

        if ($validated['decision'] === 'approve') {
            $adjustment->approve($request->user(), $validated['decision_note'] ?? null);
            $message = abs($adjustment->days)." day(s) deducted from {$adjustment->year}.";
        } else {
            $adjustment->reject($request->user(), $validated['decision_note']);
            $message = 'Notice rejected. No days were deducted.';
        }

        return redirect()->route('leave.adjustments')->with('success', $message);
    }

    /**
     * A HOD may only raise a notice for someone in a unit they head.
     */
    private function authorizeNoticeFor(Request $request, Staff $staff): void
    {
        $user = $request->user();

        if ($user->hasRole('hr') || $user->hasRole('admin')) {
            return;
        }

        $headedIds = $user->staff?->headedDepartments()->pluck('id')->all() ?? [];

        abort_unless(
            $staff->department_id !== null && in_array($staff->department_id, $headedIds, true),
            403,
            'You can only raise a notice for staff in a unit you head.',
        );
    }

    private function authorizeHr(Request $request): void
    {
        abort_unless(
            $request->user()?->hasRole('hr') || $request->user()?->hasRole('admin'),
            403,
        );
    }
}
