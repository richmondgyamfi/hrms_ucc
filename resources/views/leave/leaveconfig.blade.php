@extends('layouts.app')

@section('title', 'Leave Configuration')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary">Leave Configuration</h2>
                <p class="font-body-md text-on-surface-variant">
                    The holiday calendar, what each staff group is entitled to, and how days are counted.
                </p>
            </div>
            <form method="GET" action="{{ route('leave.leaveconfig') }}" class="flex items-end gap-2">
                <div class="space-y-1">
                    <label class="text-label-sm text-on-surface-variant">Year</label>
                    <input type="number" name="year" value="{{ $year }}" min="2000" max="2100"
                        class="w-28 h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                </div>
                <button type="submit" class="h-12 px-5 rounded-xl border border-outline-variant hover:bg-surface-container">
                    Show
                </button>
            </form>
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

        {{-- Holidays --}}
        <section class="mb-10 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Holiday Calendar — {{ $year }}</h3>
                <p class="text-body-sm text-on-surface-variant">
                    A holiday marked <strong>deducted</strong> is not charged against anyone's leave, and nobody
                    resumes work on it. Adding or changing one re-counts leave already applied for in that year,
                    approved included, and credits the days back.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Date</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Holiday</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Category</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Deducted from leave</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($holidays as $holiday)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $holiday->date->format('D, d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-body-sm font-semibold text-primary">
                                    {{ $holiday->name }}
                                    @if ($holiday->note)
                                        <span class="block text-label-sm font-normal text-on-surface-variant">{{ $holiday->note }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $holiday->categoryLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm">
                                    <span
                                        class="inline-block px-2 py-1 rounded text-label-sm {{ $holiday->deduct_from_leave ? 'bg-green-50 text-green-800' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $holiday->deduct_from_leave ? 'Deducted' : 'Still charged' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button type="button" class="p-2 rounded-lg hover:bg-surface-container text-primary"
                                            onclick="editHoliday({{ $holiday->id }}, {{ json_encode($holiday->name) }}, {{ json_encode($holiday->date->toDateString()) }}, {{ json_encode($holiday->category) }}, {{ $holiday->deduct_from_leave ? 'true' : 'false' }}, {{ json_encode($holiday->note) }})">
                                            <span class="material-symbols-outlined">edit</span>
                                        </button>
                                        <form method="POST" action="{{ route('leave.holidays.destroy', $holiday) }}"
                                            onsubmit="return confirm('Remove this holiday? Leave already applied for will be re-counted.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 rounded-lg hover:bg-surface-container text-secondary">
                                                <span class="material-symbols-outlined">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No holidays set for {{ $year }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form id="holidayForm" method="POST" action="{{ route('leave.holidays.store') }}"
                class="p-6 border-t border-outline-variant">
                @csrf
                <input type="hidden" id="holiday_method" name="_method" value="POST" />
                <h4 id="holidayFormTitle" class="font-label-md text-label-md text-on-surface-variant mb-4">Add a holiday</h4>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Name</label>
                        <input id="holiday_name" name="name" type="text" required placeholder="e.g. Christmas Day"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Date</label>
                        <input id="holiday_date" name="date" type="date" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Category</label>
                        <select id="holiday_category" name="category"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($categories as $category)
                                <option value="{{ $category }}">{{ ucfirst($category) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Note (optional)</label>
                        <input id="holiday_note" name="note" type="text" maxlength="255"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                </div>

                <label class="mt-4 flex items-center gap-3 cursor-pointer">
                    <input id="holiday_deduct" type="checkbox" name="deduct_from_leave" value="1" checked
                        class="w-5 h-5 rounded border-outline-variant" />
                    <span class="text-body-sm text-on-surface-variant">
                        Deduct this holiday from every staff member's leave days
                    </span>
                </label>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="holidayCancel" class="hidden px-6 py-3 rounded-xl border border-outline-variant hover:bg-surface-container"
                        onclick="resetHolidayForm()">Cancel</button>
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Save Holiday
                    </button>
                </div>
            </form>
        </section>

        {{-- Entitlements --}}
        <section class="mb-10 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Entitlements by Staff Group</h3>
                <p class="text-body-sm text-on-surface-variant">
                    Days per year for each leave type. These apply to balances from now on — leave already
                    approved keeps the days it was granted.
                </p>
            </div>

            <form method="POST" action="{{ route('leave.entitlements.update') }}">
                @csrf
                @method('PUT')
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Leave Type</th>
                                @foreach ($staffGroups as $group)
                                    <th class="px-6 py-4 font-label-md text-label-md text-center">
                                        {{ \App\Models\LeaveGroupRule::groupLabel($group) }}
                                        <span class="block text-label-sm font-normal">({{ $group }})</span>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($leaveTypes as $type)
                                <tr>
                                    <td class="px-6 py-4 font-body-sm font-semibold text-primary">
                                        {{ $type->name }}
                                        @unless ($type->active)
                                            <span class="block text-label-sm font-normal text-on-surface-variant">inactive</span>
                                        @endunless
                                    </td>
                                    @foreach ($staffGroups as $group)
                                        <td class="px-6 py-4 text-center">
                                            <input type="number" min="0" max="365"
                                                name="entitlements[{{ $type->id }}][{{ $group }}]"
                                                value="{{ $type->entitlementFor($group) }}"
                                                class="w-20 h-10 px-2 text-center rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-6 border-t border-outline-variant flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Save Entitlements
                    </button>
                </div>
            </form>
        </section>

        {{-- Counting rules --}}
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">How Days Are Counted</h3>
                <p class="text-body-sm text-on-surface-variant">
                    Whether weekends come out of a group's leave. Public holidays are never charged to any group,
                    and nobody resumes work on a weekend or a holiday.
                </p>
            </div>

            <form method="POST" action="{{ route('leave.grouprules.update') }}" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($groupRules as $rule)
                        <div class="p-4 rounded-xl border border-outline-variant">
                            <h4 class="font-label-md text-primary mb-3">
                                {{ \App\Models\LeaveGroupRule::groupLabel($rule->staff_group) }}
                            </h4>
                            <label class="flex items-center gap-3 cursor-pointer">
                                <input type="checkbox" name="rules[{{ $rule->staff_group }}][counts_weekends]" value="1"
                                    @checked($rule->counts_weekends) class="w-5 h-5 rounded border-outline-variant" />
                                <span class="text-body-sm text-on-surface-variant">Charge weekends against leave</span>
                            </label>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Save Counting Rules
                    </button>
                </div>
            </form>
        </section>
    </main>

    <script>
        const HOLIDAY_STORE_URL = '{{ route('leave.holidays.store') }}';
        const HOLIDAY_BASE_URL = '{{ url('/hrleaveconfig/holidays') }}';

        function editHoliday(id, name, date, category, deduct, note) {
            document.getElementById('holidayFormTitle').textContent = 'Edit holiday';
            document.getElementById('holiday_name').value = name;
            document.getElementById('holiday_date').value = date;
            document.getElementById('holiday_category').value = category;
            document.getElementById('holiday_deduct').checked = deduct;
            document.getElementById('holiday_note').value = note ?? '';

            const form = document.getElementById('holidayForm');
            form.action = HOLIDAY_BASE_URL + '/' + id;
            document.getElementById('holiday_method').value = 'PUT';
            document.getElementById('holidayCancel').classList.remove('hidden');
            form.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function resetHolidayForm() {
            document.getElementById('holidayFormTitle').textContent = 'Add a holiday';
            document.getElementById('holidayForm').reset();
            document.getElementById('holidayForm').action = HOLIDAY_STORE_URL;
            document.getElementById('holiday_method').value = 'POST';
            document.getElementById('holidayCancel').classList.add('hidden');
        }
    </script>
@endsection
