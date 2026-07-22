@extends('layouts.app')

@section('title', 'Department Management')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Organisational Units</h2>
            <p class="font-body-md text-on-surface-variant">
                Colleges, faculties, directorates and departments, and the staff who head them.
                Approval chains are built from this tree.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mb-6 p-6 rounded-xl bg-surface-container-low border border-outline-variant">
            <h3 class="font-label-md text-label-md text-on-surface-variant mb-2">How a unit routes approvals</h3>
            <p class="text-body-sm text-on-surface-variant">
                Academic: <strong>College</strong> (Provost) → <strong>Faculty</strong> (Dean) →
                <strong>Department</strong> (HOD).
                Non-academic: <strong>Registrar's Department</strong> (Registrar) → <strong>Directorate</strong>
                (Director) → <strong>Department</strong> (HOD).
                A staff member's request starts at the head of their own unit and climbs from there.
            </p>
        </section>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div
                class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Unit List</h3>
                    <p class="text-body-sm text-on-surface-variant">A unit with no head is skipped when a chain is
                        built.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button"
                        class="px-5 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-colors"
                        onclick="openCreateModal()">
                        <span class="material-symbols-outlined align-middle mr-1">add</span>
                        Add Unit
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Name</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Short Name</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Parent</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Head</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant" id="deptTableBody">
                        @forelse ($departments as $department)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold text-primary">{{ $department->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $department->short_name ?? '-' }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    <span class="inline-block px-2 py-1 rounded bg-surface-container text-label-sm">
                                        {{ $department->typeLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $department->parent->name ?? '-' }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    @if ($department->head)
                                        {{ $department->head->full_name }}
                                        <span class="block text-label-sm">{{ $department->headTitle() }}</span>
                                    @else
                                        <span class="text-red-700">No {{ $department->headTitle() }} assigned</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button class="p-2 rounded-lg hover:bg-surface-container text-primary"
                                            type="button"
                                            onclick="openEditModal({{ $department->id }}, {{ json_encode($department->name) }}, {{ json_encode($department->short_name) }}, {{ json_encode($department->type) }}, {{ json_encode($department->parent_id) }}, {{ json_encode($department->head_staff_id) }})">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>

                                        <form method="POST"
                                            action="{{ route('admin.departmentmanagement.destroy', $department) }}"
                                            onsubmit="return confirm('Delete this unit?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="p-2 rounded-lg hover:bg-surface-container text-secondary"
                                                type="submit">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No
                                    units found.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            <div class="p-6">
                {{ $departments->links() }}
            </div>
        </section>

        <!-- Create/Edit Modal -->
        <div id="deptModal" class="fixed inset-0 z-[120] hidden">
            <div class="absolute inset-0 bg-black/40" onclick="closeDeptModal()"></div>

            <div
                class="relative ml-auto mr-auto mt-20 w-full max-w-2xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-2xl">
                <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm text-primary" id="deptModalTitle">Add Unit</h3>
                    <button class="p-2 rounded-full hover:bg-surface-container" type="button" onclick="closeDeptModal()">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form id="deptForm" class="p-6" method="POST"
                    action="{{ route('admin.departmentmanagement.store') }}">
                    @csrf
                    <input type="hidden" id="dept_id" name="dept_id" />
                    <input type="hidden" id="dept_form_method" name="_method" value="POST" />

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Full Name</label>
                            <input id="dept_name" name="name"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                type="text" placeholder="e.g. Department of Mathematics" />
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Short Name</label>
                            <input id="dept_short_name" name="short_name"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                type="text" placeholder="e.g. MATH" />
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Unit Type</label>
                            <select id="dept_type" name="type" onchange="describeType()"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="college">College (headed by a Provost)</option>
                                <option value="faculty">Faculty (headed by a Dean)</option>
                                <option value="registry">Registrar's Department (headed by the Registrar)</option>
                                <option value="directorate">Directorate (headed by a Director)</option>
                                <option value="department">Department (headed by a HOD)</option>
                            </select>
                            <p id="dept_type_hint" class="text-label-sm text-on-surface-variant"></p>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Parent Unit</label>
                            <select id="dept_parent" name="parent_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">-- No Parent --</option>
                                @foreach ($parentOptions as $p)
                                    <option value="{{ $p->id }}" data-type="{{ $p->type }}">
                                        {{ $p->name }} ({{ $p->typeLabel() }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-2 md:col-span-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Head of this Unit</label>
                            <select id="dept_head" name="head_staff_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">-- Not assigned --</option>
                                @foreach ($headOptions as $staff)
                                    <option value="{{ $staff->id }}">
                                        {{ $staff->full_name }} ({{ $staff->staff_no }})
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-label-sm text-on-surface-variant">
                                Requests from staff in this unit go to this person. Their own requests go to a peer
                                unit's head instead.
                            </p>
                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3">
                        <button type="button"
                            class="px-6 py-3 rounded-xl border border-outline-variant hover:bg-surface-container"
                            onclick="closeDeptModal()">Cancel</button>

                        <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                            Save Unit
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const ALLOWED_PARENTS = @json(\App\Models\Department::ALLOWED_PARENT_TYPES);

        function describeType() {
            const type = document.getElementById('dept_type').value;
            const allowed = ALLOWED_PARENTS[type] ?? [];
            const hint = document.getElementById('dept_type_hint');
            const parent = document.getElementById('dept_parent');

            hint.textContent = allowed.length === 0 ?
                'Top-level unit — leave the parent empty.' :
                'Must sit under a ' + allowed.join(' or ') + '.';

            // Only offer parents this type may legally sit under.
            let visible = 0;
            for (const option of parent.options) {
                if (!option.value) continue;
                const ok = allowed.includes(option.dataset.type);
                option.hidden = !ok;
                if (ok) visible++;
            }

            if (allowed.length === 0) {
                parent.value = '';
            }
            parent.disabled = allowed.length === 0;
        }

        function openCreateModal() {
            document.getElementById('deptModalTitle').textContent = 'Add Unit';
            document.getElementById('dept_id').value = '';
            document.getElementById('dept_name').value = '';
            document.getElementById('dept_short_name').value = '';
            document.getElementById('dept_type').value = 'department';
            document.getElementById('dept_parent').value = '';
            document.getElementById('dept_head').value = '';

            const form = document.getElementById('deptForm');
            form.action = '{{ route('admin.departmentmanagement.store') }}';
            document.getElementById('dept_form_method').value = 'POST';

            describeType();
            document.getElementById('deptModal').classList.remove('hidden');
        }

        function openEditModal(id, name, shortName, type, parentId, headStaffId) {
            document.getElementById('deptModalTitle').textContent = 'Edit Unit';
            document.getElementById('dept_id').value = id;
            document.getElementById('dept_name').value = name;
            document.getElementById('dept_short_name').value = shortName ?? '';
            document.getElementById('dept_type').value = type;
            document.getElementById('dept_head').value = headStaffId ?? '';

            const form = document.getElementById('deptForm');
            form.action = '{{ url('/departmentmanagement') }}/' + id;
            document.getElementById('dept_form_method').value = 'PUT';

            describeType();
            document.getElementById('dept_parent').value = parentId ?? '';

            document.getElementById('deptModal').classList.remove('hidden');
        }

        function closeDeptModal() {
            const modal = document.getElementById('deptModal');
            if (modal) modal.classList.add('hidden');
        }
    </script>
@endsection
