<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffWardController extends Controller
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

        $wards = $staff->wards()->with('verifiedBy')->latest()->get();

        return view('staff.wardregistrationlist', compact('staff', 'wards'));
    }

    public function create(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        return view('staff.wardregistrationapplication', compact('staff'));
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'relationship' => ['required', 'in:'.implode(',', Ward::RELATIONSHIPS)],
            'gender' => ['required', 'in:'.implode(',', Ward::GENDERS)],
            'health_notes' => ['nullable', 'string', 'max:2000'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('ward_documents', 'public');
        }

        $staff->wards()->create([
            'full_name' => $validated['full_name'],
            'date_of_birth' => $validated['date_of_birth'],
            'relationship' => $validated['relationship'],
            'gender' => $validated['gender'],
            'health_notes' => $validated['health_notes'] ?? null,
            'document_path' => $documentPath,
            'status' => Ward::STATUS_PENDING,
        ]);

        return redirect()->route('staff.wardregistrationlist')->with('success', 'Ward registered and submitted for HR verification.');
    }

    public function destroy(Request $request, Ward $ward): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($ward->staff_id !== $staff->id, 403);
        abort_unless($ward->isPending(), 422, 'Only a pending registration can be withdrawn.');

        $ward->delete();

        return back()->with('success', 'Ward registration withdrawn.');
    }
}
