@extends('layouts.admin')

@section('title', 'Staff Management')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary">Staff Management</h2>
                <p class="font-body-md text-on-surface-variant">
                    Find a staff member, keep their record current, and place them in a unit.
                </p>
            </div>
            <button type="button"
                class="shrink-0 px-5 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90 transition-opacity inline-flex items-center gap-2"
                onclick="openCreateModal()">
                <span class="material-symbols-outlined">add</span>
                Add Staff
            </button>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <p class="font-semibold mb-2">Please correct the following errors:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <form method="GET" action="{{ route('admin.staffmanagement') }}" class="p-6 border-b border-outline-variant">
                {{-- Sorting is a link, so carry the active column through the filter form. --}}
                <input type="hidden" name="sort" value="{{ $sort }}" />
                <input type="hidden" name="dir" value="{{ $dir }}" />

                <div class="flex flex-col lg:flex-row lg:items-end gap-4">
                    <div class="flex-1 space-y-2">
                        <label for="staff_search" class="font-label-md text-label-md text-on-surface-variant">
                            Search staff
                        </label>
                        <div class="relative">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">search</span>
                            <input id="staff_search" name="search" value="{{ $search }}" type="search"
                                placeholder="Staff number, name, email, position or unit"
                                class="w-full h-12 pl-11 pr-4 rounded-xl border border-outline-variant bg-surface-container-lowest outline-none focus:ring-2 focus:ring-tertiary-container focus:border-primary" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="staff_status" class="font-label-md text-label-md text-on-surface-variant">Status</label>
                        <select id="staff_status" name="status"
                            class="w-full lg:w-40 h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest outline-none focus:ring-2 focus:ring-tertiary-container focus:border-primary">
                            <option value="">Any status</option>
                            @foreach ($statuses as $option)
                                <option value="{{ $option }}" @selected($status === $option)>{{ $option }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label for="staff_unit" class="font-label-md text-label-md text-on-surface-variant">Unit</label>
                        <select id="staff_unit" name="department_id"
                            class="w-full lg:w-56 h-12 px-4 rounded-xl border border-outline-variant bg-surface-container-lowest outline-none focus:ring-2 focus:ring-tertiary-container focus:border-primary">
                            <option value="">Any unit</option>
                            @foreach ($departments as $d)
                                <option value="{{ $d->id }}" @selected((string) $departmentId === (string) $d->id)>
                                    {{ $d->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="submit"
                            class="h-12 px-6 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90 transition-opacity">
                            Search
                        </button>
                        @if ($filtering)
                            <a href="{{ route('admin.staffmanagement') }}"
                                class="h-12 px-5 inline-flex items-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-colors">
                                Clear
                            </a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="px-6 py-4 border-b border-outline-variant flex flex-wrap items-center justify-between gap-2">
                <p class="text-body-sm text-on-surface-variant">
                    {{-- The table's empty state carries the "nothing found" message, so stay quiet here. --}}
                    @if ($staff->total() > 0)
                        Showing <span class="font-semibold text-primary">{{ $staff->firstItem() }}–{{ $staff->lastItem() }}</span>
                        of <span class="font-semibold text-primary">{{ $staff->total() }}</span>
                        {{ Str::plural('staff member', $staff->total()) }}{{ $filtering ? ' matching your filters' : '' }}.
                    @endif
                </p>
                @if ($filtering && $search !== '')
                    <p class="text-label-sm text-on-surface-variant">Searching for “{{ $search }}”</p>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-4 py-4 font-label-md text-label-md">Photo</th>
                            @foreach ($sortable as $column => $label)
                                @include('partials.sort-header', ['column' => $column, 'label' => $label])
                            @endforeach
                            <th class="px-4 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($staff as $s)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-4 py-4">
                                    <img src="{{ $s->photo_path ? Storage::disk('public')->url($s->photo_path) : asset('ucc_logo.png') }}"
                                        alt="" loading="lazy"
                                        class="w-10 h-10 rounded-full object-cover border border-outline-variant bg-surface-container-lowest" />
                                </td>
                                <td class="px-4 py-4 font-body-sm font-semibold text-primary whitespace-nowrap">
                                    {{ $s->staff_no }}
                                </td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">
                                    {{ $s->fname }} {{ $s->lname }}
                                    @if ($s->email)
                                        <span class="block text-label-sm">{{ $s->email }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">
                                    @if ($s->departmentNode)
                                        {{ $s->departmentNode->name }}
                                    @else
                                        {{-- red-700 drops to a 2:1 contrast ratio on the dark surface; red-400 clears AA. --}}
                                        <span class="inline-flex items-center gap-1 text-red-700 dark:text-red-400"
                                            title="Without a unit this staff member cannot submit anything for approval">
                                            <span class="material-symbols-outlined text-[16px] leading-none">warning</span>
                                            {{ $s->department ?? 'Unassigned' }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">{{ $s->position ?? '-' }}</td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">
                                    {{ $s->employment_type ?? '-' }}
                                </td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant whitespace-nowrap">
                                    {{ $s->hire_date ? $s->hire_date->format('Y-m-d') : '-' }}
                                </td>
                                <td class="px-4 py-4">
                                    @php
                                        $badge = match ($s->status) {
                                            'Active' => 'bg-green-50 text-green-800 border-green-200',
                                            'Inactive' => 'bg-gray-50 text-gray-800 border-gray-200',
                                            'Retired' => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                                            'Resigned' => 'bg-orange-50 text-orange-900 border-orange-200',
                                            'Dead' => 'bg-red-50 text-red-800 border-red-200',
                                            default
                                                => 'bg-surface-container-lowest text-on-surface-variant border-outline-variant',
                                        };
                                    @endphp
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold whitespace-nowrap">
                                        {{ $s->status ?? 'Active' }}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button class="p-2 rounded-lg hover:bg-surface-container text-primary"
                                            type="button" title="Edit {{ $s->fname }} {{ $s->lname }}"
                                            onclick='openEditModal(@json($s))'>
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>

                                        <form method="POST" action="{{ route('admin.staffmanagement.destroy', $s->id) }}"
                                            onsubmit="return confirm('Delete {{ $s->staff_no }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 rounded-lg hover:bg-surface-container text-secondary"
                                                type="submit" title="Delete {{ $s->staff_no }}">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($sortable) + 2 }}" class="px-6 py-16 text-center">
                                    <span
                                        class="material-symbols-outlined text-[40px] text-on-surface-variant opacity-40">person_search</span>
                                    @if ($filtering)
                                        <p class="mt-2 font-label-md text-on-surface">No staff match your filters.</p>
                                        <p class="text-body-sm text-on-surface-variant">Try a different search.</p>
                                        <a href="{{ route('admin.staffmanagement') }}"
                                            class="inline-block mt-3 px-5 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-colors">
                                            Clear filters
                                        </a>
                                    @else
                                        <p class="mt-2 font-label-md text-on-surface">No staff records yet.</p>
                                        <p class="text-body-sm text-on-surface-variant">Add the first one to get started.</p>
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($staff->hasPages())
                <div class="p-6 border-t border-outline-variant">
                    {{ $staff->links() }}
                </div>
            @endif
        </section>

        <!-- Create/Edit Modal -->
        <div id="staffModal"
            class="fixed inset-0 z-[120] hidden flex items-start justify-center overflow-y-auto p-4 sm:items-center">
            <div class="absolute inset-0 bg-black/40" onclick="closeStaffModal()"></div>

            <div
                class="relative w-full max-w-3xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-2xl overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm text-primary" id="staffModalTitle">Add Staff</h3>
                    <button class="p-2 rounded-full hover:bg-surface-container-high transition-soft" type="button"
                        onclick="closeStaffModal()">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form id="staffForm" class="p-6" method="POST" enctype="multipart/form-data"
                    action="{{ route('admin.staffmanagement.store') }}">
                    @csrf
                    <input type="hidden" id="staff_id" name="staff_id" value="">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Staff Number</label>
                            <input id="staff_no" name="staff_no" type="text" required
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                placeholder="e.g. 123456" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Status</label>
                            <select id="status" name="status" required
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                @foreach (['Active', 'Inactive', 'Retired', 'Resigned', 'Dead'] as $st)
                                    <option value="{{ $st }}">{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2 account-field" data-account-field>
                            <label class="font-label-md text-label-md text-on-surface-variant">Username</label>
                            <input id="username" name="username" type="text"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                placeholder="Login username" />
                        </div>

                        <div class="space-y-2 account-field" data-account-field>
                            <label class="font-label-md text-label-md text-on-surface-variant">Role</label>
                            <select id="role" name="role"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">Select role</option>
                                @foreach ($roles as $role)
                                    <option value="{{ $role->slug }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">First Name</label>
                            <input id="fname" name="fname" type="text" required
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Last Name</label>
                            <input id="lname" name="lname" type="text" required
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Email</label>
                            <input id="email" name="email" type="email"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Phone (optional)</label>
                            <input id="phone" name="phone" type="text"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Unit</label>
                            <select id="department_id" name="department_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">-- Not assigned --</option>
                                @foreach ($departments as $d)
                                    <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->typeLabel() }})</option>
                                @endforeach
                            </select>
                            <p class="text-label-sm text-on-surface-variant">
                                Decides who approves this person's requests. Without it they cannot submit any.
                            </p>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Position</label>
                            <input id="position" name="position" type="text"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Job Position (staff group)</label>
                            <select id="job_position_id" name="job_position_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">Not assigned</option>
                                @foreach ($jobPositions as $jp)
                                    <option value="{{ $jp->id }}">{{ $jp->title }} ({{ $jp->staff_group }})</option>
                                @endforeach
                            </select>
                            <p class="text-body-sm text-on-surface-variant mt-1">Changing this on edit logs a new
                                position record (promotion history).</p>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Employment Type</label>
                            <select id="employment_type" name="employment_type"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">Select type</option>
                                <option value="Permanent">Permanent</option>
                                <option value="Contract">Contract</option>
                                <option value="Part-time">Part-time</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Hire Date</label>
                            <input id="hire_date" name="hire_date" type="date"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                        </div>

                        <div class="space-y-2 md:col-span-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Staff Picture</label>
                            <input id="photo" name="photo" type="file" accept="image/*"
                                class="w-full h-12 px-2 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                            <p class="text-body-sm text-on-surface-variant mt-1">Choose an image to upload (optional on
                                edit).</p>
                        </div>

                        <div class="mt-8 flex items-center justify-end gap-3">
                            <button type="button"
                                class="px-6 py-3 rounded-xl border border-outline-variant hover:bg-surface-container"
                                onclick="closeStaffModal()">Cancel</button>
                            <button type="submit"
                                class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90"
                                id="staffSubmitBtn">
                                Save Staff
                            </button>
                        </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const staffForm = document.getElementById('staffForm');
            if (!staffForm) {
                return;
            }

            window.openCreateModal = function() {
                document.body.style.overflow = 'hidden';
                document.getElementById('staffModalTitle').textContent = 'Add Staff';
                document.getElementById('staff_id').value = '';
                staffForm.action = '{{ route('admin.staffmanagement.store') }}';

                document.getElementById('staff_no').readOnly = false;
                document.getElementById('staff_no').value = '';
                document.getElementById('username').value = '';
                document.getElementById('role').value = '';
                document.getElementById('fname').value = '';
                document.getElementById('lname').value = '';
                document.getElementById('email').value = '';
                document.getElementById('phone').value = '';
                document.getElementById('department_id').value = '';
                document.getElementById('position').value = '';
                document.getElementById('job_position_id').value = '';
                document.getElementById('employment_type').value = '';
                document.getElementById('hire_date').value = '';
                document.getElementById('status').value = 'Active';

                document.getElementById('photo').value = '';

                // Account fields are required when creating a new staff login.
                document.querySelectorAll('[data-account-field]').forEach((el) => el.classList.remove('hidden'));
                document.getElementById('username').required = true;
                document.getElementById('role').required = true;
                document.getElementById('email').required = true;

                document.getElementById('staffModal').classList.remove('hidden');
            }

            window.openEditModal = function(s) {
                document.getElementById('staffModalTitle').textContent = 'Edit Staff';
                document.getElementById('staff_id').value = s.id;

                staffForm.action = '{{ url('/staffmanagement') }}/' + s.id;

                // Force method spoof to PUT
                const existingMethod = staffForm.querySelector('input[name="_method"]');
                if (existingMethod) {
                    existingMethod.remove();
                }

                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'PUT';
                staffForm.appendChild(methodInput);

                document.getElementById('staff_no').readOnly = true;
                document.getElementById('staff_no').value = s.staff_no || '';

                // Login account is not editable from this form; hide account fields on edit.
                document.querySelectorAll('[data-account-field]').forEach((el) => el.classList.add('hidden'));
                document.getElementById('username').required = false;
                document.getElementById('role').required = false;
                document.getElementById('email').required = false;

                document.getElementById('fname').value = s.fname || '';
                document.getElementById('lname').value = s.lname || '';
                document.getElementById('email').value = s.email || '';
                document.getElementById('phone').value = s.phone || '';
                document.getElementById('department_id').value = s.department_id || '';
                document.getElementById('position').value = s.position || '';
                document.getElementById('job_position_id').value = (s.current_position && s.current_position
                    .job_position_id) ? s.current_position.job_position_id : '';
                document.getElementById('employment_type').value = s.employment_type || '';
                document.getElementById('hire_date').value = s.hire_date || '';
                document.getElementById('status').value = s.status || 'Active';

                document.getElementById('photo').value = '';

                document.getElementById('staffModal').classList.remove('hidden');
            }

            window.closeStaffModal = function() {
                const modal = document.getElementById('staffModal');
                if (modal) {
                    modal.classList.add('hidden');
                }
                document.body.style.overflow = '';
            };
        });
    </script>
@endsection
