@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">

        {{-- Hero --}}
        <section class="mb-6 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="h-24 bg-primary"></div>
            <div class="px-6 pb-6">
                {{-- Only the photo overlaps the banner; pulling the whole row up puts the name behind it. --}}
                <div class="flex flex-col md:flex-row md:items-end gap-4">
                    <img src="{{ $staff->photo_path ? Storage::disk('public')->url($staff->photo_path) : asset('ucc_logo.png') }}"
                        alt=""
                        class="w-24 h-24 -mt-12 rounded-full object-cover border-4 border-surface-container-lowest bg-surface-container-lowest shrink-0" />

                    <div class="flex-1 md:pb-1">
                        <h1 class="font-headline-lg text-headline-lg text-primary">{{ $staff->full_name }}</h1>
                        <p class="text-body-md text-on-surface-variant">
                            {{ $currentPosition?->jobPosition?->title ?? $staff->position ?? 'No position on record' }}
                            @if ($staff->departmentNode)
                                · {{ $staff->departmentNode->name }}
                            @endif
                        </p>
                    </div>

                    <div class="md:pb-1">
                        @php
                            $badge = match ($staff->status) {
                                'Active' => 'bg-green-50 text-green-800 border-green-200',
                                'Inactive' => 'bg-gray-50 text-gray-800 border-gray-200',
                                'Retired' => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                                'Resigned' => 'bg-orange-50 text-orange-900 border-orange-200',
                                'Dead' => 'bg-red-50 text-red-800 border-red-200',
                                default => 'bg-surface-container text-on-surface-variant border-outline-variant',
                            };
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
                            {{ $staff->status ?? 'Active' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        @unless ($staff->departmentNode)
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <strong>You are not attached to a unit.</strong>
                Until HR places you in one you cannot submit leave, promotion, claims, study leave or contract
                renewal for approval.
            </div>
        @endunless

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">

                {{-- Staff details --}}
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Staff Details</h2>
                    </div>
                    @php
                        $years = $staff->hire_date ? (int) $staff->hire_date->diffInYears(now()) : null;
                        $details = [
                            'Staff Number' => $staff->staff_no,
                            'Email' => $staff->email ?? $staff->user?->email,
                            'Phone' => $staff->phone,
                            'Unit' => $staff->departmentNode?->name ?? $staff->department,
                            'Employment Type' => $staff->employment_type,
                            'Hire Date' => $staff->hire_date?->format('d M Y'),
                            'Length of Service' => $years !== null ? $years . ' ' . Str::plural('year', $years) : null,
                            'Staff Group' => $staff->staffGroup()
                                ? \App\Models\LeaveGroupRule::groupLabel($staff->staffGroup())
                                : null,
                        ];
                    @endphp
                    <dl class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        @foreach ($details as $label => $value)
                            <div>
                                <dt class="font-label-md text-label-md text-on-surface-variant">{{ $label }}</dt>
                                <dd class="text-body-md text-on-surface">{{ $value ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>

                {{-- Current position --}}
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Current Position</h2>
                    </div>

                    @if ($currentPosition?->jobPosition)
                        {{-- Block form on purpose: the inline form swallows this file up to the next endphp. --}}
                        @php
                            $inRank = (int) $currentPosition->start_date->diffInYears(now());
                        @endphp
                        <div class="p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="font-headline-sm text-headline-sm text-on-surface">
                                        {{ $currentPosition->jobPosition->title }}
                                    </p>
                                    <p class="text-body-sm text-on-surface-variant">
                                        {{ $currentPosition->jobPosition->type === 'ACADEMIC' ? 'Academic' : 'Non-academic' }}
                                        · {{ \App\Models\LeaveGroupRule::groupLabel($currentPosition->jobPosition->staff_group) }}
                                    </p>
                                </div>
                                <div class="md:text-right">
                                    <p class="font-label-md text-label-md text-on-surface-variant">Held since</p>
                                    <p class="text-body-md text-on-surface">{{ $currentPosition->start_date->format('d M Y') }}</p>
                                    <p class="text-label-sm text-on-surface-variant">
                                        {{ $inRank }} {{ Str::plural('year', $inRank) }} in rank
                                    </p>
                                </div>
                            </div>

                            @if ($staff->headedDepartments->isNotEmpty())
                                <div class="mt-4 pt-4 border-t border-outline-variant">
                                    <p class="font-label-md text-label-md text-on-surface-variant mb-2">Also heads</p>
                                    @foreach ($staff->headedDepartments as $unit)
                                        <span
                                            class="inline-flex items-center px-3 py-1 mr-2 mb-1 rounded-full border border-outline-variant text-label-sm text-on-surface-variant">
                                            {{ $unit->headTitle() }}, {{ $unit->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @else
                        <p class="p-6 text-body-sm text-on-surface-variant">No position assigned. Contact HR.</p>
                    @endif
                </section>

                {{-- Position history --}}
                @if ($history->isNotEmpty())
                    <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                        <div class="p-6 border-b border-outline-variant">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Position History</h2>
                            <p class="text-body-sm text-on-surface-variant">Posts previously held.</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low text-on-surface-variant">
                                        <th class="px-4 py-3 font-label-md text-label-md">Position</th>
                                        <th class="px-4 py-3 font-label-md text-label-md">From</th>
                                        <th class="px-4 py-3 font-label-md text-label-md">To</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    @foreach ($history as $held)
                                        <tr>
                                            <td class="px-4 py-3 font-body-sm text-on-surface-variant">
                                                {{ $held->jobPosition?->title ?? '—' }}
                                            </td>
                                            <td class="px-4 py-3 font-body-sm text-on-surface-variant whitespace-nowrap">
                                                {{ $held->start_date->format('d M Y') }}
                                            </td>
                                            <td class="px-4 py-3 font-body-sm text-on-surface-variant whitespace-nowrap">
                                                {{ $held->end_date->format('d M Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                {{-- Dependants --}}
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h2 class="font-headline-sm text-headline-sm text-primary">Family &amp; Dependants</h2>
                            <p class="text-body-sm text-on-surface-variant">
                                Your spouse, children, wards and parents, and their chits.
                            </p>
                        </div>
                        <a href="{{ route('staff.wardregistrationlist') }}"
                            class="px-4 py-2 rounded-xl border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">
                            Manage
                        </a>
                    </div>

                    @php
                        $groups = [
                            \App\Models\Ward::RELATIONSHIP_SPOUSE => 'Spouse',
                            \App\Models\Ward::RELATIONSHIP_CHILD => 'Children',
                            \App\Models\Ward::RELATIONSHIP_WARD => 'Wards',
                            \App\Models\Ward::RELATIONSHIP_PARENT => 'Parents',
                        ];
                    @endphp

                    @if (collect($dependants)->flatten()->isEmpty())
                        <p class="p-6 text-body-sm text-on-surface-variant">
                            No dependants registered.
                            <a href="{{ route('staff.wardregistrationapplication') }}" class="text-primary hover:underline">Register one</a>.
                        </p>
                    @else
                        <div class="divide-y divide-outline-variant">
                            @foreach ($groups as $relationship => $heading)
                                @continue($dependants[$relationship]->isEmpty())
                                <div class="p-6">
                                    <h3 class="font-label-md text-label-md text-on-surface-variant mb-3">
                                        {{ $heading }} ({{ $dependants[$relationship]->count() }})
                                    </h3>
                                    <div class="space-y-2">
                                        @foreach ($dependants[$relationship] as $dependant)
                                            <div
                                                class="flex flex-wrap items-center justify-between gap-3 p-3 rounded-xl border border-outline-variant {{ $dependant->isDeceased() ? 'opacity-60' : '' }}">
                                                <div>
                                                    <p class="font-body-md text-on-surface">
                                                        {{ $dependant->full_name }}
                                                        <span class="font-semibold text-primary">{{ $dependant->dependant_no }}</span>
                                                    </p>
                                                    <p class="text-label-sm text-on-surface-variant">
                                                        {{ $dependant->date_of_birth->format('d M Y') }} · {{ $dependant->age }} yrs ·
                                                        {{ ucfirst($dependant->gender) }}
                                                        @if ($dependant->health_notes)
                                                            · {{ $dependant->health_notes }}
                                                        @endif
                                                    </p>
                                                </div>
                                                <div class="flex items-center gap-3">
                                                    @include('wardregistration.partials.status-badge', ['ward' => $dependant])
                                                    @if ($dependant->canPrintChit())
                                                        <a href="{{ route('staff.ward.chit', $dependant) }}" target="_blank"
                                                            class="inline-flex items-center gap-1 text-primary text-body-sm hover:underline">
                                                            <span class="material-symbols-outlined text-[18px]">badge</span>
                                                            Chit
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </section>
            </div>

            {{-- Side column --}}
            <aside class="space-y-6">
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary">Reporting Line</h2>
                        <p class="text-body-sm text-on-surface-variant">Who your requests go to, in order.</p>
                    </div>

                    @if ($reportingLine === [])
                        <p class="p-6 text-body-sm text-on-surface-variant">
                            No unit on your record, so there is nobody to route requests to.
                        </p>
                    @else
                        <ol class="p-6 space-y-4">
                            @foreach ($reportingLine as $step)
                                <li class="flex items-start gap-3">
                                    <span
                                        class="shrink-0 w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center text-label-sm font-bold">
                                        {{ $loop->iteration }}
                                    </span>
                                    <div>
                                        <p class="font-body-md text-on-surface">{{ $step['head']?->full_name ?? 'Not appointed' }}</p>
                                        <p class="text-label-sm text-on-surface-variant">
                                            {{ $step['title'] }} · {{ $step['unit']->name }}
                                        </p>
                                        @unless ($step['head'])
                                            <p class="text-label-sm text-red-700 dark:text-red-400">
                                                Skipped until HR appoints a head.
                                            </p>
                                        @endunless
                                    </div>
                                </li>
                            @endforeach
                            <li class="flex items-start gap-3">
                                <span
                                    class="shrink-0 w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center text-label-sm font-bold">
                                    {{ count($reportingLine) + 1 }}
                                </span>
                                <div>
                                    <p class="font-body-md text-on-surface">Human Resource</p>
                                    <p class="text-label-sm text-on-surface-variant">Final approval</p>
                                </div>
                            </li>
                        </ol>
                    @endif
                </section>

                @if ($staff->currentContract)
                    @php
                        $daysLeft = (int) now()->diffInDays($staff->currentContract->end_date, false);
                    @endphp
                    <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                        <div class="p-6 border-b border-outline-variant">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Current Contract</h2>
                        </div>
                        <dl class="p-6 space-y-3">
                            <div>
                                <dt class="font-label-md text-label-md text-on-surface-variant">Period</dt>
                                <dd class="text-body-md text-on-surface">
                                    {{ $staff->currentContract->start_date->format('d M Y') }} —
                                    {{ $staff->currentContract->end_date->format('d M Y') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="font-label-md text-label-md text-on-surface-variant">Expires</dt>
                                <dd class="text-body-md {{ $daysLeft < 180 ? 'text-red-700 dark:text-red-400' : 'text-on-surface' }}">
                                    @if ($daysLeft < 0)
                                        Expired {{ abs($daysLeft) }} days ago
                                    @else
                                        in {{ $daysLeft }} days
                                    @endif
                                </dd>
                            </div>
                        </dl>
                    </section>
                @endif
            </aside>
        </div>
    </main>
@endsection
