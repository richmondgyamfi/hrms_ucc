<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::with(['parent', 'head'])
            ->orderBy('level')
            ->orderBy('name')
            ->paginate(25);

        $parentOptions = Department::whereIn('type', [
            Department::TYPE_COLLEGE,
            Department::TYPE_REGISTRY,
            Department::TYPE_FACULTY,
            Department::TYPE_DIRECTORATE,
        ])->orderBy('name')->get();

        $headOptions = Staff::where('status', 'Active')->orderBy('fname')->get();

        return view('admin.departmentmanagement', compact('departments', 'parentOptions', 'headOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateDepartment($request);

        Department::create($validated);

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department saved successfully.');
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $this->validateDepartment($request, $department);

        $department->update($validated);

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department deleted successfully.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateDepartment(Request $request, ?Department $department = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(array_keys(Department::TYPE_LEVELS))],
            'parent_id' => ['nullable', 'integer', 'exists:departments,id'],
            'head_staff_id' => ['nullable', 'integer', 'exists:staff,id'],
        ]);

        /**
         * The form disables the parent select for top-level types, and a disabled control is
         * never submitted, so these keys can be absent rather than null.
         */
        $validated['parent_id'] ??= null;
        $validated['short_name'] ??= null;
        $validated['head_staff_id'] ??= null;

        $this->assertParentIsValid($request, $validated, $department);

        return $validated;
    }

    /**
     * A node's parent decides which branch it sits in and therefore which chain its staff get,
     * so a Faculty under a Registry (or a top-level Department) has to be refused rather than
     * silently producing an unroutable tree.
     *
     * @param  array<string, mixed>  $validated
     */
    private function assertParentIsValid(Request $request, array $validated, ?Department $department): void
    {
        $allowed = Department::ALLOWED_PARENT_TYPES[$validated['type']];
        $parent = $validated['parent_id'] !== null ? Department::find($validated['parent_id']) : null;

        if ($allowed === []) {
            if ($parent !== null) {
                $this->failParent($request, ucfirst($validated['type']).' is a top-level unit and cannot have a parent.');
            }

            return;
        }

        if ($parent === null) {
            $this->failParent($request, ucfirst($validated['type']).' must sit under a '.$this->humanList($allowed).'.');

            return;
        }

        if (! in_array($parent->type, $allowed, true)) {
            $this->failParent($request, ucfirst($validated['type']).' must sit under a '.$this->humanList($allowed).", not a {$parent->type}.");
        }

        if ($department !== null && $this->wouldCycle($department, $parent)) {
            $this->failParent($request, 'That parent is inside this unit, which would make the tree loop.');
        }
    }

    private function wouldCycle(Department $department, Department $parent): bool
    {
        foreach ($parent->ancestryChain() as $ancestor) {
            if ($ancestor->id === $department->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, string>  $types
     */
    private function humanList(array $types): string
    {
        return implode(' or ', array_map('ucfirst', $types));
    }

    private function failParent(Request $request, string $message): void
    {
        throw \Illuminate\Validation\ValidationException::withMessages(['parent_id' => $message]);
    }
}
