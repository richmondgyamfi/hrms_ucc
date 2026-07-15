@extends('layouts.app')

@section('title', 'Department Management')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Departments</h2>
            <p class="font-body-md text-on-surface-variant">UI CRUD template for HR to add/edit/delete departments.</p>
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div
                class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Department List</h3>
                    <p class="text-body-sm text-on-surface-variant">Placeholder rows (hook to backend later).</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button"
                        class="px-5 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-colors"
                        onclick="openCreateModal()">
                        <span class="material-symbols-outlined align-middle mr-1">add</span>
                        Add Department
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Name</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Short Name</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Level</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Parent</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant" id="deptTableBody">
                        @forelse ($departments as $department)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold text-primary">{{ $department->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $department->short_name ?? '-' }}</td>
                                <td class="px-6 py-4 font-body-sm">{{ $department->level }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $department->parent->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button class="p-2 rounded-lg hover:bg-surface-container text-primary"
                                            type="button"
                                            onclick="openEditModal({{ $department->id }}, {{ json_encode($department->name) }}, {{ json_encode($department->short_name) }}, {{ json_encode($department->level) }}, {{ json_encode($department->parent_id) }})">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>

                                        <form method="POST"
                                            action="{{ route('admin.departmentmanagement.destroy', $department) }}"
                                            onsubmit="return confirm('Delete this department?')">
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
                                <td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No
                                    departments found.</td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </section>

        <!-- Create/Edit Modal -->
        <div id="deptModal" class="fixed inset-0 z-[120] hidden">
            <div class="absolute inset-0 bg-black/40" onclick="closeDeptModal()"></div>

            <div
                class="relative ml-auto mr-auto mt-20 w-full max-w-2xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-2xl">
                <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm text-primary" id="deptModalTitle">Add Department</h3>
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
                            <label class="font-label-md text-label-md text-on-surface-variant">Level</label>
                            <select id="dept_level" name="level"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="1">1 (College/Directorate)</option>
                                <option value="2">2 (Faculty/Division)</option>
                                <option value="3">3 (Department/Unit)</option>
                                <option value="4">4</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Parent Unit</label>
                            <select id="dept_parent" name="parent_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                                <option value="">-- No Parent --</option>
                                @foreach ($parentOptions as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3">
                        <button type="button"
                            class="px-6 py-3 rounded-xl border border-outline-variant hover:bg-surface-container"
                            onclick="closeDeptModal()">Cancel</button>

                        <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                            Save Department
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openCreateModal() {
            document.getElementById('deptModalTitle').textContent = 'Add Department';
            document.getElementById('dept_id').value = '';
            document.getElementById('dept_name').value = '';
            document.getElementById('dept_short_name').value = '';
            document.getElementById('dept_level').value = '3';
            document.getElementById('dept_parent').value = '';

            const form = document.getElementById('deptForm');
            form.action = '{{ route('admin.departmentmanagement.store') }}';
            document.getElementById('dept_form_method').value = 'POST';

            document.getElementById('deptModal').classList.remove('hidden');
        }

        function openEditModal(id, name, shortName, level, parentId) {
            document.getElementById('deptModalTitle').textContent = 'Edit Department';
            document.getElementById('dept_id').value = id;
            document.getElementById('dept_name').value = name;
            document.getElementById('dept_short_name').value = shortName ?? '';
            document.getElementById('dept_level').value = level;
            document.getElementById('dept_parent').value = parentId ?? '';

            const form = document.getElementById('deptForm');
            form.action = '{{ url('/departmentmanagement') }}/' + id;
            document.getElementById('dept_form_method').value = 'PUT';

            document.getElementById('deptModal').classList.remove('hidden');
        }


        function closeDeptModal() {
            const modal = document.getElementById('deptModal');
            if (modal) modal.classList.add('hidden');
        }



        function confirmDelete(label) {
            if (confirm('Delete ' + label + '?')) {
                // delete is handled by per-row DELETE form
            }
        }
    </script>
@endsection
