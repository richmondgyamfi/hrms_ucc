<?php

namespace App\Http\Controllers;

use App\Exceptions\UnroutableApplicationException;
use App\Models\ApprovalStep;
use App\Models\ContractRenewal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffContractController extends Controller
{
    /**
     * Contracts may be renewed once they are within this many months of expiry.
     */
    private const EXPIRY_WINDOW_MONTHS = 6;

    private function staffOrFail(Request $request)
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        return $staff;
    }

    public function index(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $contract = $staff->currentContract;
        $renewals = $staff->contractRenewals()->with(['actions.actor', 'contract'])->latest()->get();
        $eligible = $this->eligibilityReason($staff) === null;
        $reason = $this->eligibilityReason($staff);

        return view('staff.contractrenewal', compact('staff', 'contract', 'renewals', 'eligible', 'reason'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        if (($reason = $this->eligibilityReason($staff)) !== null) {
            return back()->withInput()->withErrors(['requested_term_years' => $reason]);
        }

        $validated = $request->validate([
            'requested_term_years' => ['required', 'integer', 'min:1', 'max:3'],
            'justification' => ['nullable', 'string', 'max:5000'],
        ]);

        try {
            $renewal = DB::transaction(function () use ($staff, $validated) {
                $renewal = $staff->contractRenewals()->create([
                    'contract_id' => $staff->currentContract->id,
                    'academic' => $staff->isAcademic(),
                    'requested_term_years' => $validated['requested_term_years'],
                    'justification' => $validated['justification'] ?? null,
                    'status' => ContractRenewal::statusForStage('hod'),
                ]);

                $renewal->buildApprovalChain($staff);

                return $renewal;
            });
        } catch (UnroutableApplicationException $e) {
            return back()->withInput()->withErrors(['requested_term_years' => $e->userMessage()]);
        }

        $stage = ApprovalStep::stageLabel($renewal->currentStep()?->stage ?? '');

        return redirect()->route('staff.contractrenewal')
            ->with('success', "Renewal application submitted. Awaiting {$stage} endorsement.");
    }

    public function resubmit(Request $request, ContractRenewal $renewal): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($renewal->staff_id !== $staff->id, 403);
        abort_unless($renewal->isReturned(), 422, 'Only a returned application can be resubmitted.');

        $validated = $request->validate([
            'justification' => ['nullable', 'string', 'max:5000'],
        ]);

        if (array_key_exists('justification', $validated) && $validated['justification'] !== null) {
            $renewal->update(['justification' => $validated['justification']]);
        }

        $renewal->resubmit($request->user());

        return redirect()->route('staff.contractrenewal')->with('success', 'Application resubmitted.');
    }

    /**
     * Null when the staff member may apply, otherwise the human-readable blocking reason.
     */
    private function eligibilityReason($staff): ?string
    {
        if ($staff->employment_type !== 'Contract') {
            return 'Contract renewal is only available to staff on fixed-term contracts.';
        }

        $contract = $staff->currentContract;

        if ($contract === null) {
            return 'No active contract found on your record. Contact HR.';
        }

        if (! $contract->isExpiringWithinMonths(self::EXPIRY_WINDOW_MONTHS)) {
            return 'You can only apply within '.self::EXPIRY_WINDOW_MONTHS.' months of your contract expiry ('.$contract->end_date->format('Y-m-d').').';
        }

        if ($staff->contractRenewals()->open()->exists()) {
            return 'You already have a renewal application in progress.';
        }

        if ($staff->department_id === null) {
            return 'Your staff profile is not attached to a department, so a renewal cannot be routed for approval. Please contact HR.';
        }

        return null;
    }
}
