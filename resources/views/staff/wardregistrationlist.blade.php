@extends('layouts.app')

<<<<<<< HEAD
@section('title', 'Ward Registration List')
=======
@section('title', 'My Dependants')
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
<<<<<<< HEAD
        {{-- <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop max-w-max-width mx-auto"> --}}
        <!-- Hero Header -->
        <header class="mb-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-outline text-label-sm mb-2">
                        <span>Benefits</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-primary font-bold">Ward &amp; Benefit History</span>
                    </nav>
                    <h1 class="text-headline-lg font-headline-lg text-primary">Staff Ward &amp; Benefit History</h1>
                    <p class="text-body-md text-on-surface-variant mt-1">Manage institutional support for your
                        dependents and track rebate applications.</p>
                </div>
                <button
                    class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-label-md flex items-center gap-2 ambient-lift hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined">add_circle</span>
                    Register New Ward
                </button>
            </div>
        </header>
        <!-- Bento Grid Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Registered Wards Card (Main Content) -->
            <section class="lg:col-span-8 bg-surface-container-lowest rounded-xl ambient-lift overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h2 class="text-headline-sm font-headline-sm text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-tertiary">groups</span>
                        Registered Wards
                    </h2>
                    <div class="flex gap-2">
                        <button
                            class="p-2 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-on-surface-variant">filter_list</span>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="bg-surface-container-low text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                <th class="px-6 py-4">Ward Name</th>
                                <th class="px-6 py-4">Relationship</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Active Perk</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- Ward 1 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-primary-fixed-dim flex items-center justify-center text-primary font-bold text-label-md">
                                            AM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Adjoa Mensah</p>
                                            <p class="text-label-sm text-outline">Student ID: 10982734</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Daughter</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-label-sm border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Approved
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-tertiary">75% Tuition Rebate</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Manage</button>
                                </td>
                            </tr>
                            <!-- Ward 2 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold text-label-md">
                                            KM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Kwame Mensah Jr.</p>
                                            <p class="text-label-sm text-outline">Student ID: 10985521</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Son</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary-fixed-variant text-label-sm border border-tertiary-container">
                                        <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span> Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-outline-variant">—</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Edit</button>
                                </td>
                            </tr>
                            <!-- Ward 3 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-outline font-bold text-label-md">
                                            EM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Efua Mensah</p>
                                            <p class="text-label-sm text-outline">Alumni Class of '22</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Daughter</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-label-sm border border-error">
                                        <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Expired
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-outline-variant">—</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Renew</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <!-- Benefit Summary Card -->
            <section class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-primary text-on-primary p-6 rounded-xl ambient-lift relative overflow-hidden">
                    <!-- Abstract Background Pattern -->
                    <div class="absolute -right-10 -bottom-10 opacity-10">
                        <span class="material-symbols-outlined text-[160px]">school</span>
                    </div>
                    <h3 class="text-label-md font-label-md uppercase tracking-widest opacity-80 mb-4">Current
                        Institutional Perks</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-on-primary-container pb-4">
                            <div>
                                <p class="text-headline-md font-headline-md">75% Tuition</p>
                                <p class="text-body-sm opacity-90">Institutional Rebate Level</p>
                            </div>
                            <span class="material-symbols-outlined text-tertiary-fixed text-4xl">verified_user</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-3 bg-primary-container rounded-lg">
                                <p class="text-label-sm opacity-80">Active Wards</p>
                                <p class="text-headline-sm font-bold">01</p>
                            </div>
                            <div class="p-3 bg-primary-container rounded-lg">
                                <p class="text-label-sm opacity-80">Total Savings</p>
                                <p class="text-headline-sm font-bold">$12.4k</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl ambient-lift">
                    <h3 class="text-label-md font-label-md text-primary uppercase tracking-widest mb-4">Quick Insights
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-tertiary-fixed rounded-lg text-on-tertiary-fixed">
                                <span class="material-symbols-outlined">schedule</span>
                            </div>
                            <div>
                                <p class="text-body-md font-semibold">Renewal Pending</p>
                                <p class="text-body-sm text-on-surface-variant">Efua Mensah's alumni benefits are
                                    eligible for renewal.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-primary-fixed rounded-lg text-primary">
                                <span class="material-symbols-outlined">info</span>
                            </div>
                            <div>
                                <p class="text-body-md font-semibold">Policy Update</p>
                                <p class="text-body-sm text-on-surface-variant">The 2024 rebate schedule has been
                                    updated for Graduate students.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Registration History Timeline -->
            <section class="lg:col-span-12 bg-surface-container-lowest rounded-xl ambient-lift overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="text-headline-sm font-headline-sm text-primary">Registration History</h2>
                </div>
                <div class="p-8">
                    <div class="relative">
                        <!-- Vertical Timeline Line -->
                        <div class="absolute left-6 top-0 bottom-0 w-px bg-outline-variant"></div>
                        <div class="space-y-10">
                            <!-- Timeline Item 1 -->
                            <div class="relative flex items-center gap-8 pl-6">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-primary flex items-center justify-center z-10">
                                    <span
                                        class="material-symbols-outlined text-primary text-[20px]">assignment_turned_in</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">October 12, 2023</p>
                                    <p class="text-body-md font-bold text-on-surface">Kwame Mensah Jr. Application
                                        Submitted</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Request for Undergraduate
                                        Tuition Rebate currently under review by Registrar.</p>
                                </div>
                            </div>
                            <!-- Timeline Item 2 -->
                            <div class="relative flex items-center gap-8 pl-6">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-green-500 flex items-center justify-center z-10">
                                    <span class="material-symbols-outlined text-green-600 text-[20px]"
                                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">August 28, 2023</p>
                                    <p class="text-body-md font-bold text-on-surface">Adjoa Mensah Benefit Renewal
                                        Approved</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Institutional rebate applied
                                        to Fall 2023 semester fees for Faculty of Law.</p>
                                </div>
                            </div>
                            <!-- Timeline Item 3 -->
                            <div class="relative flex items-center gap-8 pl-6 opacity-60">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-outline-variant flex items-center justify-center z-10">
                                    <span class="material-symbols-outlined text-outline text-[20px]">history</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">June 15, 2022</p>
                                    <p class="text-body-md font-bold text-on-surface">Efua Mensah Graduation - Benefit
                                        Terminated</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Dependent status moved to
                                        Alumni records. Tuition rebate closed.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
=======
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
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)
    </main>
@endsection
