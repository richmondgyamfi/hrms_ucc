@extends('layouts.app')

@section('title', 'Job Management')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Jobs</h2>
            <p class="font-body-md text-on-surface-variant">UI CRUD template for HR to add/edit/delete jobs.</p>
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div
                class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Job List</h3>
                    <p class="text-body-sm text-on-surface-variant">Placeholder rows (hook to backend later).</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button"
                        class="px-5 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container transition-colors"
                        onclick="openCreateModal()">
                        <span class="material-symbols-outlined align-middle mr-1">add</span>
                        Add Job
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Title</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Staff Group</th>
                            {{-- <th class="px-6 py-4 font-label-md text-label-md">Unit</th> --}}
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>

                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant" id="jobTableBody">
                        @forelse ($jobs as $job)
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold text-primary">{{ $job->title }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $job->type }}</td>
                                <td class="px-6 py-4 font-body-sm">{{ $job->staff_group }}</td>
                                {{-- <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $job->unit_id ?? '-' }}</td> --}}
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button class="p-2 rounded-lg hover:bg-surface-container text-primary"
                                            type="button"
                                            onclick="openEditModal({{ $job->id }}, {{ json_encode($job->title) }}, {{ json_encode($job->type) }}, {{ json_encode($job->staff_group) }}, {{ json_encode($job->unit_id) }}, {{ json_encode($job->rank_years) }})">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>

                                        <form method="POST" action="{{ route('admin.jobmanagement.destroy', $job) }}"
                                            onsubmit="return confirm('Delete this job?')">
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
                                    jobs found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Create/Edit Modal -->
        <div id="jobModal" class="fixed inset-0 z-[120] hidden">
            <div class="absolute inset-0 bg-black/40" onclick="closeJobModal()"></div>

            <div
                class="relative ml-auto mr-auto mt-20 w-full max-w-2xl bg-surface-container-lowest rounded-xl border border-outline-variant shadow-2xl">
                <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                    <h3 class="font-headline-sm text-headline-sm text-primary" id="jobModalTitle">Add Job</h3>
                    <button class="p-2 rounded-full hover:bg-surface-container-high transition-soft" type="button"
                        onclick="closeJobModal()">
                        <span class="material-symbols-outlined">close</span>
                    </button>
                </div>

                <form id="jobForm" class="p-6" method="POST" action="{{ route('admin.jobmanagement.store') }}">
                    @csrf
                    <input type="hidden" id="job_id" name="job_id" />
                    <input type="hidden" id="job_form_method" name="_method" value="POST" />



                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2 md:col-span-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Job Title</label>
                            <input id="job_title" name="title"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                type="text" placeholder="e.g. Assistant Registrar" />

                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Job Type</label>
                            <select id="job_type" name="type"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">

                                <option value="ACADEMIC">ACADEMIC</option>
                                <option value="NON-ACADEMIC">NON-ACADEMIC</option>
                            </select>
                        </div>

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Staff Group</label>
                            <select id="job_staff_group" name="staff_group"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">

                                <option value="JS">JS</option>
                                <option value="SS">SS</option>
                                <option value="SM">SM</option>
                            </select>
                        </div>

                        {{-- <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Unit ID</label>
                            <input id="job_unit_id" name="unit_id"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                type="number" placeholder="e.g. 12" />

                        </div> --}}

                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Rank Years</label>
                            <input id="job_rank_years" name="rank_years"
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                                type="number" placeholder="e.g. 4" />

                        </div>
                    </div>

                    <div class="mt-8 flex items-center justify-end gap-3">
                        <button type="button"
                            class="px-6 py-3 rounded-xl border border-outline-variant hover:bg-surface-container"
                            onclick="closeJobModal()">Cancel</button>
                        <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">Save
                            Job</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        function openCreateModal() {
            document.getElementById('jobModalTitle').textContent = 'Add Job';
            document.getElementById('job_id').value = '';
            document.getElementById('job_title').value = '';
            document.getElementById('job_type').value = 'ACADEMIC';
            document.getElementById('job_staff_group').value = 'SS';
            // document.getElementById('job_unit_id').value = '';
            document.getElementById('job_rank_years').value = '';

            const form = document.getElementById('jobForm');
            form.action = '{{ route('admin.jobmanagement.store') }}';
            document.getElementById('job_form_method').value = 'POST';
            document.getElementById('jobModal').classList.remove('hidden');
        }

        function openEditModal(id, title, type, staffGroup, rankYears) {
            document.getElementById('jobModalTitle').textContent = 'Edit Job';
            document.getElementById('job_id').value = id;
            document.getElementById('job_title').value = title;
            document.getElementById('job_type').value = type;
            document.getElementById('job_staff_group').value = staffGroup;
            // document.getElementById('job_unit_id').value = unitId ?? '';
            document.getElementById('job_rank_years').value = rankYears ?? '';

            const form = document.getElementById('jobForm');
            form.action = '{{ url('/jobmanagement') }}/' + id;
            document.getElementById('job_form_method').value = 'PUT';
            document.getElementById('jobModal').classList.remove('hidden');
        }


        function closeJobModal() {
            const modal = document.getElementById('jobModal');
            if (modal) modal.classList.add('hidden');
        }



        function confirmDelete(label) {
            if (confirm('Delete ' + label + '?')) {
                // Legacy placeholder; actual delete is handled by form POST/DELETE per-row.
            }
        }
    </script>
@endsection
