@extends('layouts.app')

@section('title', 'My Dependants')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary">My Dependants</h1>
                <p class="text-body-md text-on-surface-variant">
                    Your registered spouse, children and wards, their dependant numbers, and their chits.
                </p>
            </div>
            <a href="{{ route('staff.wardregistrationapplication') }}"
                class="px-6 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Register Dependant</a>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif

        @include('wardregistration.partials.allowance', ['remaining' => $remaining])

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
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
                                    @if ($ward->isRejected() && $ward->rejection_reason)
                                        <p class="text-label-sm text-on-surface-variant mt-1">“{{ $ward->rejection_reason }}”</p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-3">
                                        @if ($ward->canPrintChit())
                                            <a href="{{ route('staff.ward.chit', $ward) }}" target="_blank"
                                                class="inline-flex items-center gap-1 text-primary text-body-sm hover:underline">
                                                <span class="material-symbols-outlined text-[18px]">badge</span>
                                                Chit
                                            </a>
                                        @endif
                                        @if ($ward->isPending())
                                            <form method="POST" action="{{ route('staff.ward.destroy', $ward) }}"
                                                onsubmit="return confirm('Withdraw this registration?');">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600 dark:text-red-400 text-body-sm hover:underline">Withdraw</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No dependants registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
