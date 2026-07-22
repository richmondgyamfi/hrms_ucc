<?php

namespace App\Http\Controllers;

use App\Exceptions\UnroutableApplicationException;
use App\Models\LeaveApplication;
use App\Models\LeaveType;
use App\Services\LeaveBalanceService;
use App\Services\LeaveDayCalculator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffLeaveController extends Controller
{
    public function __construct(
        private readonly LeaveDayCalculator $dayCalculator,
        private readonly LeaveBalanceService $balanceService,
    ) {}

    public function index(Request $request): View
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $balances = $this->balanceService->summary($staff);
        $leaveTypes = LeaveType::where('active', true)->orderBy('name')->get();
        $applications = $staff->leaveApplications()
            ->with('leaveType')
            ->latest()
            ->limit(10)
            ->get();

        return view('staff.leaveapplication', compact('staff', 'balances', 'leaveTypes', 'applications'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $validated = $request->validate([
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $type = LeaveType::findOrFail($validated['leave_type_id']);
        $start = Carbon::parse($validated['start_date']);
        $end = Carbon::parse($validated['end_date']);

        $days = $this->dayCalculator->countDays($start, $end, $staff->staffGroup());

        if ($days < 1) {
            return back()
                ->withInput()
                ->withErrors(['start_date' => 'The selected dates contain no countable leave days.']);
        }

        $remaining = $this->balanceService->remainingDays($staff, $type);

        if ($days > $remaining) {
            return back()
                ->withInput()
                ->withErrors(['leave_type_id' => "Insufficient {$type->name} balance: requested {$days} day(s), only {$remaining} remaining."]);
        }

        $resumption = $this->dayCalculator->resumptionDate($end);

        try {
            $application = DB::transaction(function () use ($staff, $type, $start, $end, $resumption, $days, $validated) {
                $application = LeaveApplication::create([
                    'staff_id' => $staff->id,
                    'leave_type_id' => $type->id,
                    'start_date' => $start,
                    'end_date' => $end,
                    'resumption_date' => $resumption,
                    'days' => $days,
                    'reason' => $validated['reason'] ?? null,
                    'status' => LeaveApplication::STATUS_PENDING_HOD,
                ]);

                $application->buildApprovalChain($staff);

                return $application;
            });
        } catch (UnroutableApplicationException $e) {
            return back()->withInput()->withErrors(['leave_type_id' => $e->userMessage()]);
        }

        $first = $application->currentStep();
        $stage = LeaveApplication::stageLabel($first?->stage ?? '');

        return redirect()
            ->route('staff.leaveapplication')
            ->with('success', "Leave application submitted for {$days} day(s), resuming {$resumption->format('D, d M Y')}. Awaiting {$stage} approval.");
    }
}
