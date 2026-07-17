@extends('layouts.app')

@section('title', 'Approvers')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Approvers</h2>
            <p class="font-body-md text-on-surface-variant">
                Applications are routed automatically from the org tree. Use this page only where a
                department, unit or job needs to depart from that.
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

        <section class="mb-8 p-6 rounded-xl bg-surface-container-low border border-outline-variant">
            <h3 class="font-label-md text-label-md text-on-surface-variant mb-2">The default chains</h3>
            <p class="text-body-sm text-on-surface-variant">
                Academic staff: <strong>HOD → Dean → Provost → HR</strong>.
                Non-academic staff: <strong>HOD → Director → HR</strong>.
                A request starts at the head of the applicant's own unit, so someone sitting directly under a Dean
                starts at the Dean. To send a unit's requests through the Registrar as well, add a rule that
                inserts <strong>registrar</strong> after <strong>director</strong>.
            </p>
        </section>

        {{-- Route rules --}}
        <section
            class="mb-10 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Approver Rules</h3>
                <p class="text-body-sm text-on-surface-variant">
                    A rule naming both a unit and a job beats one naming only a unit. Changing a rule never
                    reshapes an application that has already been submitted.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Module</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Applies to</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Stage</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Effect</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Approver</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($rules as $rule)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ ucfirst($rule->module) }}
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $rule->department?->name ?? 'All units' }}
                                    <span class="block text-label-sm">{{ $rule->jobPosition?->title ?? 'All jobs' }}</span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ strtoupper($rule->stage) }}
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $rule->modeLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $rule->approver?->name ?? 'Head of that unit' }}
                                </td>
                                <td class="px-6 py-4 font-body-sm">
                                    <span
                                        class="inline-block px-2 py-1 rounded text-label-sm {{ $rule->active ? 'bg-green-50 text-green-800' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $rule->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST" action="{{ route('admin.approverrules.toggle', $rule) }}">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 h-9 rounded-lg border border-outline-variant text-label-md hover:bg-surface-container">
                                                {{ $rule->active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.approverrules.destroy', $rule) }}"
                                            onsubmit="return confirm('Delete this rule?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 rounded-lg hover:bg-surface-container text-secondary">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No rules — every application follows the org tree.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('admin.approverrules.store') }}"
                class="p-6 border-t border-outline-variant">
                @csrf
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-4">Add a rule</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Module</label>
                        <select name="module" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($modules as $module)
                                <option value="{{ $module }}">{{ ucfirst($module) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Unit (optional)</label>
                        <select name="department_id"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">All units</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}
                                    ({{ $department->typeLabel() }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Job (optional)</label>
                        <select name="job_position_id"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">All jobs</option>
                            @foreach ($jobPositions as $position)
                                <option value="{{ $position->id }}">{{ $position->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Stage</label>
                        <select name="stage" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($stages as $stage)
                                <option value="{{ $stage }}">{{ strtoupper($stage) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Effect</label>
                        <select name="mode" id="rule_mode" onchange="toggleAnchor()" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="replace">Replace the usual approver</option>
                            <option value="insert_after">Approve after another stage</option>
                            <option value="insert_before">Approve before another stage</option>
                        </select>
                    </div>
                    <div class="space-y-2" id="anchor_wrapper">
                        <label class="text-label-sm text-on-surface-variant">Relative to stage</label>
                        <select name="anchor_stage"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">--</option>
                            @foreach ($stages as $stage)
                                <option value="{{ $stage }}">{{ strtoupper($stage) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2 md:col-span-2">
                        <label class="text-label-sm text-on-surface-variant">Approver</label>
                        <select name="approver_user_id"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">Whoever heads that unit</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Note (optional)</label>
                        <input name="notes" type="text" maxlength="255"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Save Rule
                    </button>
                </div>
            </form>
        </section>

        {{-- Delegates --}}
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Sub-approvers</h3>
                <p class="text-body-sm text-on-surface-variant">
                    A sub-approver sees their principal's queue and decides with the same authority. Either may act,
                    and whoever does is recorded.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Approver</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Sub-approver</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Module</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($delegates as $delegate)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $delegate->principal?->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $delegate->delegate?->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $delegate->module ? ucfirst($delegate->module) : 'All modules' }}
                                </td>
                                <td class="px-6 py-4 font-body-sm">
                                    <span
                                        class="inline-block px-2 py-1 rounded text-label-sm {{ $delegate->active ? 'bg-green-50 text-green-800' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $delegate->active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <form method="POST"
                                            action="{{ route('admin.approverdelegates.toggle', $delegate) }}">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 h-9 rounded-lg border border-outline-variant text-label-md hover:bg-surface-container">
                                                {{ $delegate->active ? 'Deactivate' : 'Activate' }}
                                            </button>
                                        </form>
                                        <form method="POST"
                                            action="{{ route('admin.approverdelegates.destroy', $delegate) }}"
                                            onsubmit="return confirm('Remove this sub-approver?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 rounded-lg hover:bg-surface-container text-secondary">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No sub-approvers assigned.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('admin.approverdelegates.store') }}"
                class="p-6 border-t border-outline-variant">
                @csrf
                <h4 class="font-label-md text-label-md text-on-surface-variant mb-4">Add a sub-approver</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Approver</label>
                        <select name="principal_user_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Sub-approver</label>
                        <select name="delegate_user_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Module</label>
                        <select name="module"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">All modules</option>
                            @foreach ($modules as $module)
                                <option value="{{ $module }}">{{ ucfirst($module) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Save Sub-approver
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script>
        function toggleAnchor() {
            const mode = document.getElementById('rule_mode').value;
            document.getElementById('anchor_wrapper').style.display = mode === 'replace' ? 'none' : '';
        }

        toggleAnchor();
    </script>
@endsection
