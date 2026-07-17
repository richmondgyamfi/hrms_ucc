<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * A staff member's own record: their details, where they sit, the post they hold and have held,
 * and their registered dependants.
 */
class StaffProfileController extends Controller
{
    public function show(Request $request): View
    {
        $staff = $request->user()->staff;

        abort_if($staff === null, 403, 'Your account is not linked to a staff profile.');

        $staff->load([
            'departmentNode.parent.parent',
            'currentPosition.jobPosition',
            'positions.jobPosition',
            'currentContract',
            'wards' => fn ($query) => $query->orderBy('dependant_no'),
        ]);

        return view('profile.staffprofile', [
            'staff' => $staff,
            'currentPosition' => $staff->currentPosition,
            'history' => $staff->positions->whereNotNull('end_date'),
            'dependants' => $this->groupDependants($staff),
            'reportingLine' => $this->reportingLine($staff),
        ]);
    }

    /**
     * Dependants grouped by relationship, in the order they are shown on the page. Rejected
     * registrations are left out — they are not dependants.
     *
     * @return array<string, \Illuminate\Support\Collection<int, Ward>>
     */
    private function groupDependants(Staff $staff): array
    {
        $registered = $staff->wards->reject(fn (Ward $ward) => $ward->isRejected());

        return [
            Ward::RELATIONSHIP_SPOUSE => $registered->where('relationship', Ward::RELATIONSHIP_SPOUSE),
            Ward::RELATIONSHIP_CHILD => $registered->where('relationship', Ward::RELATIONSHIP_CHILD),
            Ward::RELATIONSHIP_WARD => $registered->where('relationship', Ward::RELATIONSHIP_WARD),
            Ward::RELATIONSHIP_PARENT => $registered->where('relationship', Ward::RELATIONSHIP_PARENT),
        ];
    }

    /**
     * The units above the staff member and who heads each — the line their requests travel up.
     * Empty when they have no unit, which is itself worth showing them.
     *
     * @return array<int, array{unit: Department, title: string, head: ?Staff}>
     */
    private function reportingLine(Staff $staff): array
    {
        $node = $staff->departmentNode;

        if ($node === null) {
            return [];
        }

        $line = [];

        foreach ($node->ancestryChain() as $unit) {
            $head = $unit->head;

            /** Their own headship is not something they report to. */
            if ($head !== null && $head->id === $staff->id) {
                continue;
            }

            $line[] = [
                'unit' => $unit,
                'title' => $unit->headTitle(),
                'head' => $head,
            ];
        }

        return $line;
    }
}
