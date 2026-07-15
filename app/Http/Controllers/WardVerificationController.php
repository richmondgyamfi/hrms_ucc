<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WardVerificationController extends Controller
{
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

    public function verify(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorizeVerifier($request);
        abort_unless($ward->isPending(), 422, 'This ward has already been processed.');

        $ward->verify($request->user());

        return back()->with('success', 'Ward verified and marked benefit-eligible.');
    }

    public function reject(Request $request, Ward $ward): RedirectResponse
    {
        $this->authorizeVerifier($request);
        abort_unless($ward->isPending(), 422, 'This ward has already been processed.');

        $validated = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $ward->reject($request->user(), $validated['reason']);

        return back()->with('success', 'Ward registration rejected.');
    }
}
