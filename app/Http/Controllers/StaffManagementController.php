<?php

namespace App\Http\Controllers;

use App\Mail\StaffCredentialsMail;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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
    /**
     * Columns the list may be sorted by, mapped to the label shown in the header.
     *
     * @var array<string, string>
     */
    private const SORTABLE = [
        'staff_no' => 'Staff No',
        'fname' => 'Name',
        'department' => 'Unit',
        'position' => 'Position',
        'employment_type' => 'Employment',
        'hire_date' => 'Hire Date',
        'status' => 'Status',
    ];

    /** @var array<int, string> */
    private const STATUSES = ['Active', 'Inactive', 'Retired', 'Resigned', 'Dead'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');
        $departmentId = (string) $request->query('department_id', '');

        $query = Staff::query()
            ->when($search !== '', fn ($q) => $q->where(fn ($match) => $this->applySearch($match, $search)))
            ->when(in_array($status, self::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($departmentId !== '', fn ($q) => $q->where('department_id', $departmentId));

        [$sort, $dir] = $this->sortFrom($request);

        // fname alone would split people sharing a first name; lname keeps the order stable.
        $query->orderBy($sort, $dir)->when($sort === 'fname', fn ($q) => $q->orderBy('lname', $dir));

        $staff = $query->with(['currentPosition.jobPosition', 'departmentNode'])->paginate(15)->withQueryString();

        return view('admin.staffmanagement', [
            'staff' => $staff,
            'search' => $search,
            'status' => $status,
            'departmentId' => $departmentId,
            'sort' => $sort,
            'dir' => $dir,
            'sortable' => self::SORTABLE,
            'statuses' => self::STATUSES,
            'filtering' => $search !== '' || $status !== '' || $departmentId !== '',
            'roles' => Role::active()->orderBy('name')->get(),
            'jobPositions' => JobPosition::orderBy('title')->get(),
            'departments' => Department::orderBy('level')->orderBy('name')->get(),
        ]);
    }

    /**
     * Match the term against anything HR would reasonably type: staff number, either name or
     * both together, email, position, and the unit — both the linked one and the legacy text.
     */
    private function applySearch(Builder $query, string $search): void
    {
        $like = $this->likeTerm($search);

        $query->whereRaw($this->likeClause('staff_no'), [$like])
            ->orWhereRaw($this->likeClause('fname'), [$like])
            ->orWhereRaw($this->likeClause('lname'), [$like])
            ->orWhereRaw($this->likeClause("concat(fname,' ',lname)"), [$like])
            ->orWhereRaw($this->likeClause('email'), [$like])
            ->orWhereRaw($this->likeClause('position'), [$like])
            ->orWhereRaw($this->likeClause('department'), [$like])
            ->orWhereHas(
                'departmentNode',
                fn (Builder $unit) => $unit->whereRaw($this->likeClause('name'), [$like]),
            );
    }

    /**
     * Wrap the term for a LIKE, with its wildcards neutralised so a search for "ada_l" means
     * that literally rather than "ada" + any character + "l".
     */
    private function likeTerm(string $search): string
    {
        return '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
    }

    /**
     * A LIKE with an explicit ESCAPE. Needed because MySQL treats a backslash as an escape by
     * default and SQLite does not, so relying on that default matches in production and quietly
     * fails in the tests. "!" carries no meaning in a SQL string literal on either.
     */
    private function likeClause(string $column): string
    {
        return "{$column} like ? escape '!'";
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function sortFrom(Request $request): array
    {
        $sort = (string) $request->query('sort', 'fname');
        $dir = (string) $request->query('dir', 'asc');

        return [
            array_key_exists($sort, self::SORTABLE) ? $sort : 'fname',
            in_array($dir, ['asc', 'desc'], true) ? $dir : 'asc',
        ];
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
