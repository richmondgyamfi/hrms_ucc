@extends('layouts.app')

@section('title', 'Ward Registration List')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 ml-64 overflow-y-auto bg-surface p-margin-desktop"> --}}
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="mb-8">
                <h2 class="text-headline-lg font-headline-lg text-primary">Verification &amp; Benefits Eligibility
                </h2>
                <p class="text-body-md text-on-surface-variant">Manage and verify ward registrations to determine
                    institutional benefit eligibility.</p>
            </div>
<<<<<<< HEAD
            <div class="grid grid-cols-12 gap-gutter items-start">
                <!-- Main Queue - Bento Grid Layout -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <!-- Statistics Row -->
                    <div class="grid grid-cols-3 gap-4 mb-6">
                        <div
                            class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center">
                                <span class="material-symbols-outlined">pending_actions</span>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Pending</p>
                                <p class="text-headline-sm font-headline-sm text-primary">24</p>
                            </div>
                        </div>
                        <div
                            class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-lg bg-tertiary-container text-on-tertiary-container flex items-center justify-center">
                                <span class="material-symbols-outlined">update</span>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Average
                                    Time</p>
                                <p class="text-headline-sm font-headline-sm text-tertiary">1.2 Days</p>
                            </div>
                        </div>
                        <div
                            class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                            <div
                                class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center">
                                <span class="material-symbols-outlined">verified</span>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Processed
                                    (Today)</p>
                                <p class="text-headline-sm font-headline-sm text-secondary">15</p>
                            </div>
=======
        @endif

        <div class="space-y-4">
            @forelse ($wards as $ward)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $ward->full_name }}
                                <span class="font-label-md text-on-surface-variant">({{ $ward->dependant_no }})</span>
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $ward->relationshipLabel() }} · Age {{ $ward->age }} · {{ ucfirst($ward->gender) }} ·
                                Staff:
                                <a href="{{ route('wardregistration.register', $ward->staff) }}" class="text-primary hover:underline">
                                    {{ $ward->staff->fname }} {{ $ward->staff->lname }} ({{ $ward->staff->staff_no }})
                                </a>
                            </p>
                            @if ($ward->health_notes)<p class="text-body-sm text-on-surface-variant mt-1">Health: {{ $ward->health_notes }}</p>@endif
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)
                        </div>
                    </div>
                    <!-- Verification List Container -->
                    <div
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                            <h3 class="text-label-md font-label-md text-on-surface uppercase tracking-wider">
                                Verification Queue</h3>
                            <div class="flex gap-2">
                                <button
                                    class="px-3 py-1.5 text-label-sm font-label-sm border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">Filter</button>
                                <button
                                    class="px-3 py-1.5 text-label-sm font-label-sm border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">Sort</button>
                            </div>
                        </div>
                        <div class="divide-y divide-outline-variant">
                            <!-- Entry 1 -->
                            <div class="p-6 hover:bg-surface-container-low transition-colors group cursor-pointer active"
                                onclick="selectEntry(this, 'John Smith', 'Senior Lecturer', 'Computer Science', 'Emma Smith', 'Daughter')">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center text-headline-sm">
                                            JS</div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between">
                                            <h4 class="text-body-md font-semibold text-primary">Dr. John Smith</h4>
                                            <span
                                                class="bg-tertiary-container text-on-tertiary-container px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-tighter">High
                                                Priority</span>
                                        </div>
                                        <p class="text-label-sm font-label-sm text-on-surface-variant mb-3">Senior
                                            Lecturer • CS Department • ID: #HR-9920</p>
                                        <div
                                            class="grid grid-cols-2 gap-4 bg-surface-container p-3 rounded-lg border border-outline-variant">
                                            <div>
                                                <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                    Ward Name</p>
                                                <p class="text-label-md font-label-md text-on-surface">Emma Smith
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                    Relationship</p>
                                                <p class="text-label-md font-label-md text-on-surface">Daughter</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex flex-wrap gap-3">
                                            <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                href="#">
                                                <span class="material-symbols-outlined text-[18px]">description</span>
                                                Birth_Certificate.pdf
                                            </a>
                                            <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                href="#">
                                                <span class="material-symbols-outlined text-[18px]">badge</span>
                                                Staff_ID_Copy.pdf
                                            </a>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <span class="text-label-sm font-label-sm text-on-surface-variant text-right">2h
                                            ago</span>
                                        <button
                                            class="bg-primary text-white text-label-sm font-label-sm px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Quick
                                            Review</button>
                                    </div>
                                </div>
                            </div>
                            <!-- Entry 2 -->
                            <div class="p-6 hover:bg-surface-container-low transition-colors group cursor-pointer"
                                onclick="selectEntry(this, 'Sarah Jenkins', 'Administrator', 'Finance', 'Leo Jenkins', 'Son')">
                                <div class="flex items-start gap-4">
                                    <div class="flex-shrink-0">
                                        <div
                                            class="w-12 h-12 rounded-full bg-secondary-fixed-dim text-secondary flex items-center justify-center text-headline-sm">
                                            SJ</div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex justify-between">
                                            <h4 class="text-body-md font-semibold text-primary">Sarah Jenkins</h4>
                                            <span
                                                class="bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-tighter">New
                                                Entry</span>
                                        </div>
                                        <p class="text-label-sm font-label-sm text-on-surface-variant mb-3">
                                            Administrator • Finance Office • ID: #HR-1044</p>
                                        <div
                                            class="grid grid-cols-2 gap-4 bg-surface-container p-3 rounded-lg border border-outline-variant">
                                            <div>
                                                <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                    Ward Name</p>
                                                <p class="text-label-md font-label-md text-on-surface">Leo Jenkins
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                    Relationship</p>
                                                <p class="text-label-md font-label-md text-on-surface">Son</p>
                                            </div>
                                        </div>
                                        <div class="mt-4 flex flex-wrap gap-3">
                                            <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                href="#">
                                                <span class="material-symbols-outlined text-[18px]">description</span>
                                                Adoption_Papers.pdf
                                            </a>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <span class="text-label-sm font-label-sm text-on-surface-variant text-right">5h
                                            ago</span>
                                        <button
                                            class="bg-primary text-white text-label-sm font-label-sm px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Quick
                                            Review</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container-low text-center">
                            <button class="text-label-md font-label-md text-primary hover:underline">View All 24
                                Pending Verifications</button>
                        </div>
                    </div>
                </div>
                <!-- Side Panel: Eligibility & Actions -->
                <div class="col-span-12 lg:col-span-4 sticky top-24">
                    <div class="bg-white rounded-xl border border-outline-variant shadow-lg overflow-hidden">
                        <div class="bg-primary p-6 text-white">
                            <div class="flex items-center gap-3 mb-1">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">calculate</span>
                                <h3 class="text-headline-sm font-headline-sm">Eligibility Check</h3>
                            </div>
                            <p class="text-label-sm opacity-80">Institutional Policy v.2024.1</p>
                        </div>
                        <div class="p-6 space-y-6">
                            <div id="eligibility-details">
                                <div class="mb-4">
                                    <p class="text-label-sm font-label-sm text-on-surface-variant mb-1">SELECTED
                                        STAFF</p>
                                    <p class="text-body-md font-semibold text-primary" id="panel-staff-name">Dr.
                                        John Smith</p>
                                    <p class="text-label-sm text-on-surface-variant" id="panel-staff-details">
                                        Senior Lecturer • 8 Years Service</p>
                                </div>
                                <div
                                    class="p-4 bg-surface-container-low rounded-lg border border-outline-variant space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-label-md font-label-md text-on-surface-variant">Tuition
                                            Waiver</span>
                                        <span class="text-label-md font-bold text-tertiary">100% ELIGIBLE</span>
                                    </div>
                                    <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                        <div class="bg-tertiary h-full w-full"></div>
                                    </div>
                                    <div class="flex justify-between items-center pt-2">
                                        <span class="text-label-md font-label-md text-on-surface-variant">Health
                                            Coverage</span>
                                        <span class="text-label-md font-bold text-tertiary">PREMIUM PLAN</span>
                                    </div>
                                    <div class="flex justify-between items-center pt-2 border-t border-outline-variant">
                                        <span class="text-label-md font-label-md text-on-surface-variant">Annual
                                            Allowance</span>
                                        <span class="text-label-md font-bold text-primary">$4,200.00</span>
                                    </div>
                                </div>
                            </div>
                            <div class="space-y-4 pt-4 border-t border-outline-variant">
                                <p
                                    class="text-label-sm font-label-sm text-on-surface-variant mb-2 uppercase tracking-widest">
                                    Verification Status</p>
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 mt-1">
                                        <span class="material-symbols-outlined text-green-600">check_circle</span>
                                    </div>
                                    <p class="text-label-md text-on-surface">Documents valid &amp; verified by
                                        registrar office.</p>
                                </div>
                                <div class="flex items-start gap-3">
                                    <div class="flex-shrink-0 mt-1">
                                        <span class="material-symbols-outlined text-green-600">check_circle</span>
                                    </div>
                                    <p class="text-label-md text-on-surface">Ward relationship confirmed by legal.
                                    </p>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-3 pt-4">
                                <button
                                    class="w-full py-3 bg-primary text-white rounded-lg font-label-md hover:bg-opacity-90 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">verified_user</span> Approve Enrollment
                                </button>
                                <button
                                    class="w-full py-3 bg-white text-primary border border-primary rounded-lg font-label-md hover:bg-primary-container hover:bg-opacity-10 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">contact_support</span> Request
                                    Clarification
                                </button>
                                <button
                                    class="w-full py-3 bg-white text-error border border-error rounded-lg font-label-md hover:bg-error-container hover:bg-opacity-20 transition-all flex items-center justify-center gap-2">
                                    <span class="material-symbols-outlined">cancel</span> Decline Application
                                </button>
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container text-center">
                            <p class="text-[10px] text-on-surface-variant italic">System Log: Calculation based on
                                Policy Revised Oct 2023. Manual override available for Department Heads.</p>
                        </div>
                    </div>
                    <!-- Policy Card -->
                    <div
                        class="mt-6 bg-tertiary-container text-on-tertiary-container p-6 rounded-xl border border-tertiary relative overflow-hidden group">
                        <div class="relative z-10">
                            <h4 class="text-label-md font-bold mb-2 flex items-center gap-2">
                                <span class="material-symbols-outlined">info</span> POLICY ALERT
                            </h4>
                            <p class="text-label-sm">Benefit eligibility window closes in 4 days for the Winter
                                Semester. Please prioritize all High-Priority queue items.</p>
                        </div>
                        <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-9xl">gavel</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
