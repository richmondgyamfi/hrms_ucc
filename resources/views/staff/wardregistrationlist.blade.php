@extends('layouts.app')

@section('title', 'My Wards')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary">My Wards &amp; Dependents</h1>
                <p class="text-body-md text-on-surface-variant">Registered dependents and their benefit-eligibility status.</p>
            </div>
            <a href="{{ route('staff.wardregistrationapplication') }}"
                class="px-6 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Register New Ward</a>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Name</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Relationship</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-center">Age</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($wards as $ward)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $ward->full_name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $ward->relationshipLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $ward->age }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $badge = match ($ward->status) {
                                            'verified' => 'bg-green-50 text-green-800 border-green-200',
                                            'rejected' => 'bg-red-50 text-red-800 border-red-200',
                                            default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">{{ $ward->statusLabel() }}</span>
                                    @if ($ward->isRejected() && $ward->rejection_reason)
                                        <p class="text-label-sm text-on-surface-variant mt-1">“{{ $ward->rejection_reason }}”</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($ward->isPending())
                                        <form method="POST" action="{{ route('staff.ward.destroy', $ward) }}"
                                            onsubmit="return confirm('Withdraw this ward registration?');">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 text-body-sm hover:underline">Withdraw</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No wards registered yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
