<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use App\Services\DependantRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffWardController extends Controller
{
    public function __construct(private readonly DependantRegistry $registry) {}

    private function staffOrFail(Request $request)
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        return $staff;
    }

    public function index(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        $wards = $staff->wards()->with(['verifiedBy', 'deceasedRecordedBy'])->latest()->get();

        return view('staff.wardregistrationlist', [
            'staff' => $staff,
            'wards' => $wards,
            'remaining' => $this->registry->remainingSlots($staff),
        ]);
    }

    public function create(Request $request): View
    {
        $staff = $this->staffOrFail($request);

        return view('staff.wardregistrationapplication', [
            'staff' => $staff,
            'remaining' => $this->registry->remainingSlots($staff),
            'limits' => DependantRegistry::LIMITS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'relationship' => ['required', Rule::in(Ward::RELATIONSHIPS)],
            'gender' => ['required', Rule::in(Ward::GENDERS)],
            'health_notes' => ['nullable', 'string', 'max:2000'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        if (($reason = $this->registry->blockedReason($staff, $validated['relationship'])) !== null) {
            return back()->withInput()->withErrors(['relationship' => $reason]);
        }

        $documentPath = null;
        if ($request->hasFile('document')) {
            $documentPath = $request->file('document')->store('ward_documents', 'public');
        }

        /**
         * The number is worked out from the dependants already on file, so take it and write the
         * row together — two registrations submitted at once would otherwise be handed the same
         * letter.
         */
        $ward = DB::transaction(function () use ($staff, $validated, $documentPath) {
            $staff->wards()->lockForUpdate()->get();

            return $staff->wards()->create([
                'full_name' => $validated['full_name'],
                'dependant_no' => $this->registry->nextNumberFor($staff, $validated['relationship']),
                'date_of_birth' => $validated['date_of_birth'],
                'relationship' => $validated['relationship'],
                'gender' => $validated['gender'],
                'health_notes' => $validated['health_notes'] ?? null,
                'document_path' => $documentPath,
                'status' => Ward::STATUS_PENDING,
            ]);
        });

        return redirect()->route('staff.wardregistrationlist')->with(
            'success',
            "{$ward->full_name} registered as {$ward->dependant_no} and submitted for HR verification.",
        );
    }

    /**
     * The dependant's chit, for showing at university facilities. Printable by the staff member
     * once HR has verified the registration.
     */
    public function chit(Request $request, Ward $ward): View
    {
        $staff = $this->staffOrFail($request);

        abort_if($ward->staff_id !== $staff->id, 403);

        return $this->renderChit($ward);
    }

    public function destroy(Request $request, Ward $ward): RedirectResponse
    {
        $staff = $this->staffOrFail($request);

        abort_if($ward->staff_id !== $staff->id, 403);
        abort_unless($ward->isPending(), 422, 'Only a pending registration can be withdrawn.');

        $ward->delete();

        return back()->with('success', 'Ward registration withdrawn.');
    }

    /**
     * Shared by the staff and HR chit routes so both print exactly the same document.
     */
    public static function renderChit(Ward $ward): View
    {
        abort_unless(
            $ward->canPrintChit(),
            422,
            'A chit can only be printed for a verified dependant.',
        );

        return view('wardregistration.chit', [
            'ward' => $ward->load('staff.departmentNode'),
        ]);
    }
}
