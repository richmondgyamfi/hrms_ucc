<?php

namespace App\Http\Controllers;

use App\Mail\StaffCredentialsMail;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StaffManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Staff::query();

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('staff_no', 'like', "%{$search}%")
                    ->orWhere('fname', 'like', "%{$search}%")
                    ->orWhere('lname', 'like', "%{$search}%")
                    ->orWhereRaw("concat(fname,' ',lname) like ?", ["%{$search}%"])
                    ->orWhere('department', 'like', "%{$search}%")
                    ->orWhere('position', 'like', "%{$search}%");
            });
        }

        $sort = (string) $request->query('sort', 'fname');
        $dir = (string) $request->query('dir', 'asc');
        if (! in_array($dir, ['asc', 'desc'], true)) {
            $dir = 'asc';
        }
        if (in_array($sort, ['staff_no', 'fname', 'lname', 'department', 'position', 'status'], true)) {
            $query->orderBy($sort, $dir);
        } else {
            $query->orderBy('fname', 'asc');
        }

        $staff = $query->with(['currentPosition.jobPosition', 'departmentNode'])->paginate(15)->withQueryString();

        $roles = Role::active()->orderBy('name')->get();
        $jobPositions = JobPosition::orderBy('title')->get();
        $departments = Department::orderBy('level')->orderBy('name')->get();

        return view('admin.staffmanagement', compact('staff', 'search', 'roles', 'jobPositions', 'departments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'staff_no' => ['required', 'string', 'max:20', Rule::unique('staff', 'staff_no'), Rule::unique('users', 'staff_no')],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')],
            'role' => ['required', 'string', Rule::exists('roles', 'slug')],
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'email', Rule::unique('users', 'email')],
            'phone' => ['nullable', 'string', 'max:20'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'in:Permanent,Contract,Part-time'],
            'hire_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:Active,Inactive,Retired,Resigned,Dead'],
            'job_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('staff_photos', 'public');
        }

        $password = Str::random(12);

        $staff = DB::transaction(function () use ($validated, $photoPath, $password) {
            $user = User::create([
                'name' => $validated['fname'].' '.$validated['lname'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'staff_no' => $validated['staff_no'],
                'role' => $validated['role'],
                'password' => $password,
            ]);

            $user->assignRole($validated['role']);

            $staff = Staff::create([
                'staff_no' => $validated['staff_no'],
                'user_id' => $user->id,
                'fname' => $validated['fname'],
                'lname' => $validated['lname'],
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'department_id' => $validated['department_id'] ?? null,
                'department' => $this->departmentName($validated['department_id'] ?? null),
                'position' => $validated['position'] ?? null,
                'employment_type' => $validated['employment_type'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => $validated['status'],
                'photo_path' => $photoPath,
            ]);

            if (! empty($validated['job_position_id'])) {
                $staff->assignPosition(JobPosition::findOrFail($validated['job_position_id']));
            }

            return $staff;
        });

        Mail::to($staff->email)->send(new StaffCredentialsMail([
            'username' => $staff->user->username,
            'email' => $staff->email,
            'password' => $password,
            'url' => route('login'),
        ]));

        return redirect()->route('admin.staffmanagement')->with('success', 'Staff account created successfully. Login credentials have been emailed.');
    }

    public function update(Request $request, Staff $staff): RedirectResponse
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'max:255', 'email', Rule::unique('users', 'email')->ignore($staff->user_id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'department_id' => ['nullable', 'integer', 'exists:departments,id'],
            'position' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['nullable', 'string', 'in:Permanent,Contract,Part-time'],
            'hire_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:Active,Inactive,Retired,Resigned,Dead'],
            'job_position_id' => ['nullable', 'integer', 'exists:job_positions,id'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $photoPath = $staff->photo_path;
        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('staff_photos', 'public');
        }

        DB::transaction(function () use ($staff, $validated, $photoPath) {
            $staff->update([
                'fname' => $validated['fname'],
                'lname' => $validated['lname'],
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'department_id' => $validated['department_id'] ?? null,
                'department' => $this->departmentName($validated['department_id'] ?? null),
                'position' => $validated['position'] ?? null,
                'employment_type' => $validated['employment_type'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'status' => $validated['status'],
                'photo_path' => $photoPath,
            ]);

            if ($staff->user) {
                $staff->user->update([
                    'name' => $validated['fname'].' '.$validated['lname'],
                    'email' => $validated['email'] ?? $staff->user->email,
                ]);
            }

            if (! empty($validated['job_position_id'])) {
                $staff->assignPosition(JobPosition::findOrFail($validated['job_position_id']));
            }
        });

        return redirect()->route('admin.staffmanagement')->with('success', 'Staff updated successfully.');
    }

    public function destroy(Staff $staff): RedirectResponse
    {
        if ($staff->photo_path) {
            Storage::disk('public')->delete($staff->photo_path);
        }

        $staff->delete();

        return redirect()->route('admin.staffmanagement')->with('success', 'Staff deleted successfully.');
    }

    /**
     * Keep the legacy free-text `staff.department` mirroring the assigned unit, so that
     * screens and exports still reading the string column stay correct.
     */
    private function departmentName(?int $departmentId): ?string
    {
        return $departmentId === null ? null : Department::find($departmentId)?->name;
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'Active' => 'Active',
            'Inactive' => 'Inactive',
            'Retired' => 'Retired',
            'Resigned' => 'Resigned',
            'Dead' => 'Dead',
            default => $status,
        };
    }
}
