@extends('layouts.app')

@section('title', 'Dependant Register — ' . $staff->full_name)

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <a href="{{ route('wardregistration.wardapproval') }}"
                class="inline-flex items-center gap-1 text-body-sm text-on-surface-variant hover:text-primary">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                Back to verification queue
            </a>
            <h1 class="font-headline-lg text-headline-lg text-primary mt-2">Dependant Register</h1>
            <p class="text-body-md text-on-surface-variant">
                {{ $staff->full_name }} · {{ $staff->staff_no }} ·
                {{ $staff->departmentNode?->name ?? $staff->department ?? 'No unit' }}
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @include('wardregistration.partials.allowance', ['remaining' => $remaining])

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Dependants</h3>
                <p class="text-body-sm text-on-surface-variant">
                    Recording a death frees the slot so the staff member can register a replacement. The dependant
                    keeps their number — it is never given to anyone else.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-4 py-4 font-label-md text-label-md">Dependant No</th>
                            <th class="px-4 py-4 font-label-md text-label-md">Name</th>
                            <th class="px-4 py-4 font-label-md text-label-md">Relationship</th>
                            <th class="px-4 py-4 font-label-md text-label-md text-center">Age</th>
                            <th class="px-4 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-4 py-4 font-label-md text-label-md text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($wards as $ward)
                            <tr class="{{ $ward->isDeceased() ? 'opacity-60' : '' }}">
                                <td class="px-4 py-4 font-body-sm font-semibold text-primary whitespace-nowrap">
                                    {{ $ward->dependant_no ?? '—' }}
                                </td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">{{ $ward->full_name }}</td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant">{{ $ward->relationshipLabel() }}</td>
                                <td class="px-4 py-4 font-body-sm text-on-surface-variant text-center">{{ $ward->age }}</td>
                                <td class="px-4 py-4">
                                    @include('wardregistration.partials.status-badge', ['ward' => $ward])
                                </td>
                                <td class="px-4 py-4">
                                    <div class="flex flex-col md:flex-row md:items-center md:justify-end gap-2">
                                        @if ($ward->canPrintChit())
                                            <a href="{{ route('wardregistration.chit', $ward) }}" target="_blank"
                                                class="inline-flex items-center gap-1 text-primary text-body-sm hover:underline whitespace-nowrap">
                                                <span class="material-symbols-outlined text-[18px]">badge</span>
                                                Print chit
                                            </a>
                                        @endif

                                        @if (! $ward->isDeceased() && ! $ward->isRejected())
                                            <form method="POST" action="{{ route('wardregistration.deceased', $ward) }}"
                                                class="flex items-center gap-2 justify-end"
                                                onsubmit="return confirm('Record {{ $ward->full_name }} as deceased? This frees their slot.');">
                                                @csrf
                                                <input type="date" name="deceased_on" required max="{{ now()->toDateString() }}"
                                                    class="h-9 px-2 rounded border border-outline-variant text-body-sm outline-none" />
                                                <button
                                                    class="px-3 h-9 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container whitespace-nowrap">
                                                    Record death
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    This staff member has no dependants registered.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
