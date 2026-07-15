<?php

namespace App\Http\Controllers;

use App\Models\LeaveApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveApprovalController extends Controller
{
    public function hodIndex(Request $request): View
    {
        $this->ensureRole($request, 'hod');

        $applications = LeaveApplication::with(['staff', 'leaveType'])
            ->where('status', LeaveApplication::STATUS_PENDING_HOD)
            ->latest()
            ->paginate(20);

        return view('leave.hodleaveapproval', compact('applications'));
    }

    public function hodAction(Request $request, LeaveApplication $application): RedirectResponse
    {
        $this->ensureRole($request, 'hod');

        abort_unless($application->isPendingHod(), 422, 'This application is not awaiting HOD approval.');

        $data = $this->validateDecision($request);

        if ($data['decision'] === 'approve') {
            $application->approveByHod($request->user());
            $message = 'Application approved and forwarded to HR.';
        } else {
            $application->rejectByHod($request->user(), $data['rejection_reason']);
            $message = 'Application rejected.';
        }

        return redirect()->route('leave.hodapproval')->with('success', $message);
    }

    public function hrIndex(Request $request): View
    {
        $this->ensureRole($request, 'hr');

        $applications = LeaveApplication::with(['staff', 'leaveType', 'hod'])
            ->where('status', LeaveApplication::STATUS_PENDING_HR)
            ->latest()
            ->paginate(20);

        return view('leave.hrleaveapproval', compact('applications'));
    }

    public function hrAction(Request $request, LeaveApplication $application): RedirectResponse
    {
        $this->ensureRole($request, 'hr');

        abort_unless($application->isPendingHr(), 422, 'This application is not awaiting HR approval.');

        $data = $this->validateDecision($request);

        if ($data['decision'] === 'approve') {
            $application->approveByHr($request->user());
            $message = 'Leave approved.';
        } else {
            $application->rejectByHr($request->user(), $data['rejection_reason']);
            $message = 'Application rejected.';
        }

        return redirect()->route('leave.hrleaveapproval')->with('success', $message);
    }

    /**
     * @return array{decision: string, rejection_reason: string|null}
     */
    private function validateDecision(Request $request): array
    {
        return $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'rejection_reason' => ['required_if:decision,reject', 'nullable', 'string', 'max:1000'],
        ]);
    }

    private function ensureRole(Request $request, string $role): void
    {
        abort_unless($request->user()?->hasRole($role), 403);
    }
}
