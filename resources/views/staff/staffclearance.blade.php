@extends('layouts.app')

@section('title', 'Staff Clearance')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Staff Clearance</h1>
            <p class="text-body-md text-on-surface-variant">Institutional exit clearance process.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @if (! $active)
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8 max-w-2xl">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Initiate Clearance</h2>
                <form method="POST" action="{{ route('staff.staffclearance.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Type</label>
                        <select name="type" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="resignation">Resignation</option>
                            <option value="transfer">Transfer</option>
                            <option value="retirement">Retirement</option>
                            <option value="end_of_contract">End of Contract</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Reason for Leaving</label>
                        <textarea name="reason" rows="4"
                            class="w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ old('reason') }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Forwarding Address</label>
                        <input name="forwarding_address" type="text" value="{{ old('forwarding_address') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none" />
                    </div>
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Begin Clearance</button>
                </form>
            </section>
        @else
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <h2 class="font-headline-sm text-headline-sm text-primary">Clearance Matrix — {{ $active->typeLabel() }}</h2>
                    <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-900 border border-yellow-200 text-[12px] font-bold">In progress</span>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($active->items as $item)
                        @php
                            $c = $item->isCleared() ? 'border-green-300 bg-green-50' : ($item->isFlagged() ? 'border-red-300 bg-red-50' : 'border-outline-variant');
                        @endphp
                        <div class="p-4 rounded-lg border {{ $c }}">
                            <p class="font-label-md text-on-surface">{{ $item->unit->name }}</p>
                            <p class="text-body-sm text-on-surface-variant">{{ $item->statusLabel() }}</p>
                            @if ($item->note)<p class="text-label-sm text-on-surface-variant mt-1">“{{ $item->note }}”</p>@endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant"><h2 class="font-headline-sm text-headline-sm text-primary">Completed Clearances</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Certificate No.</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Completed</th>
                            <th class="px-6 py-4 font-label-md text-label-md"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($completed as $clearance)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $clearance->typeLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $clearance->certificate_no }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $clearance->completed_at?->format('Y-m-d') }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('staff.staffclearance.certificate', $clearance) }}" target="_blank"
                                        class="text-primary underline text-body-sm">View certificate</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No completed clearances.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
@endsection
