<?php

namespace App\Http\Controllers;

use App\Exceptions\UnroutableApplicationException;
use App\Models\ApprovalStep;
use App\Models\PartTimeClaim;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StaffClaimController extends Controller
{
    public function index(Request $request): View
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $claims = $staff->partTimeClaims()
            ->with(['items', 'actions.actor'])
            ->latest()
            ->get();

        return view('staff.claimsform', compact('staff', 'claims'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:255'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.description' => ['required', 'string', 'max:255'],
            'items.*.hours' => ['required', 'numeric', 'min:0.5'],
            'items.*.rate' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $claim = DB::transaction(function () use ($staff, $validated) {
                $claim = $staff->partTimeClaims()->create([
                    'title' => $validated['title'],
                    'period' => $validated['period'] ?? null,
                    'department' => $staff->departmentNode?->name ?? $staff->department,
                    'status' => PartTimeClaim::statusForStage('hod'),
                    'total_amount' => 0,
                ]);

                foreach ($validated['items'] as $item) {
                    $amount = round($item['hours'] * $item['rate'], 2);
                    $claim->items()->create([
                        'description' => $item['description'],
                        'hours' => $item['hours'],
                        'rate' => $item['rate'],
                        'amount' => $amount,
                    ]);
                }

                $claim->recalculateTotal();
                $claim->buildApprovalChain($staff);

                return $claim;
            });
        } catch (UnroutableApplicationException $e) {
            return back()->withInput()->withErrors(['title' => $e->userMessage()]);
        }

        $stage = ApprovalStep::stageLabel($claim->currentStep()?->stage ?? '');

        return redirect()->route('staff.claimsform')->with('success', "Claim submitted. Awaiting {$stage} approval.");
    }
}
