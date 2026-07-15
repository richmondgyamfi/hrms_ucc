<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::orderBy('level')->orderBy('name')->paginate(25);
        $parentOptions = Department::orderBy('name')->get();

        return view('admin.departmentmanagement', compact('departments', 'parentOptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:255'],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'parent_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        Department::create($validated);

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department saved successfully.');
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'short_name' => ['nullable', 'string', 'max:255'],
            'level' => ['required', 'integer', 'min:1', 'max:10'],
            'parent_id' => ['nullable', 'integer', 'exists:departments,id'],
        ]);

        $department->update($validated);

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return Redirect::route('admin.departmentmanagement')->with('success', 'Department deleted successfully.');
    }
}
