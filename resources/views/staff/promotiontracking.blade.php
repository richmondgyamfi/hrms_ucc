@extends('layouts.app')

@section('title', 'Promotion Tracking')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
                <h2 class="font-headline-lg text-headline-lg text-primary">Track Your Promotions</h2>
                <p class="font-body-md text-on-surface-variant">View the status and workflow progress for your promotion
                    applications.</p>
            </div>

            <div class="flex items-center gap-3">
                <div class="relative hidden sm:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container rounded-full border-none focus:ring-2 focus:ring-primary w-72 text-label-md"
                        placeholder="Search applications..." type="text" disabled />
                </div>
                <a href="{{ route('staff.applypromotion') }}"
                    class="px-5 py-2.5 rounded-full bg-primary text-on-primary font-label-md hover:opacity-90 transition-colors">
                    New Application
                </a>
            </div>
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div
                class="p-6 border-b border-outline-variant flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Your Promotion Applications</h3>
                    <p class="text-body-sm text-on-surface-variant">(UI preview — data is static placeholder content)</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span
                        class="text-xs px-3 py-1 rounded-full bg-primary-fixed-dim text-primary font-bold uppercase tracking-wide">In
                        Review</span>
                    <span
                        class="text-xs px-3 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-bold uppercase tracking-wide">Returned</span>
                    <span
                        class="text-xs px-3 py-1 rounded-full bg-green-100 text-green-800 font-bold uppercase tracking-wide">Approved</span>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-0">
                <!-- Left: Applications List -->
                <div class="col-span-12 lg:col-span-5 border-b lg:border-b-0 lg:border-r border-outline-variant">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Applications</h4>
                            <span class="text-xs text-on-surface-variant">Showing 3</span>
                        </div>

                        <div class="space-y-3">
                            <!-- Row 1 -->
                            <button type="button"
                                class="w-full text-left p-4 rounded-xl border border-outline-variant hover:bg-surface-container-low transition-colors"
                                onclick="selectApplication('APP-1024')">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-body-md font-bold text-primary">Promotion to Associate Professor</p>
                                        <p class="text-body-sm text-on-surface-variant">Submitted: Sep 22, 2024 • ID:
                                            APP-1024</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span
                                                class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[12px] font-bold">Pending
                                                HOD</span>
                                            <span
                                                class="bg-surface-container-lowest text-on-surface-variant px-3 py-1 rounded-full text-[12px] font-bold">Step
                                                2/5</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-outline">chevron_right</span>
                                </div>
                            </button>

                            <!-- Row 2 -->
                            <button type="button"
                                class="w-full text-left p-4 rounded-xl border border-outline-variant hover:bg-surface-container-low transition-colors"
                                onclick="selectApplication('APP-0871')">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-body-md font-bold text-primary">Promotion to Senior Lecturer</p>
                                        <p class="text-body-sm text-on-surface-variant">Submitted: Aug 11, 2024 • ID:
                                            APP-0871</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span
                                                class="bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 rounded-full text-[12px] font-bold">Returned</span>
                                            <span
                                                class="bg-surface-container-lowest text-on-surface-variant px-3 py-1 rounded-full text-[12px] font-bold">Step
                                                3/5</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-outline">chevron_right</span>
                                </div>
                            </button>

                            <!-- Row 3 -->
                            <button type="button"
                                class="w-full text-left p-4 rounded-xl border border-outline-variant hover:bg-surface-container-low transition-colors"
                                onclick="selectApplication('APP-0610')">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="font-body-md font-bold text-primary">Promotion to Associate Professor</p>
                                        <p class="text-body-sm text-on-surface-variant">Submitted: Mar 05, 2024 • ID:
                                            APP-0610</p>
                                        <div class="mt-2 flex flex-wrap gap-2">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-[12px] font-bold">Approved</span>
                                            <span
                                                class="bg-surface-container-lowest text-on-surface-variant px-3 py-1 rounded-full text-[12px] font-bold">Step
                                                5/5</span>
                                        </div>
                                    </div>
                                    <span class="material-symbols-outlined text-outline">chevron_right</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right: Detail + Workflow -->
                <div class="col-span-12 lg:col-span-7">
                    <div class="p-6 lg:p-8">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4 mb-6">
                            <div>
                                <h4 class="font-headline-sm text-headline-sm text-primary" id="appTitle">Promotion
                                    Application Details</h4>
                                <p class="text-body-sm text-on-surface-variant" id="appMeta">ID: APP-1024 • Submitted: Sep
                                    22, 2024</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="appBadge"
                                    class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[12px] font-bold">Pending
                                    HOD</span>
                                <span
                                    class="inline-flex items-center gap-2 bg-surface-container-lowest px-3 py-1 rounded-full text-[12px] font-bold text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm">history</span>
                                    Timeline
                                </span>
                            </div>
                        </div>

                        <!-- Workflow Stepper (visual, static) -->
                        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-5 mb-6">
                            <div class="flex justify-between relative">
                                <div class="absolute top-5 left-0 w-full h-1 bg-surface-variant -z-0">
                                    <div id="progressBar" class="h-full bg-primary w-[40%] transition-all duration-700">
                                    </div>
                                </div>

                                <!-- 1 Applicant -->
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div id="s1"
                                        class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold ring-4 ring-primary-fixed">
                                        1</div>
                                    <span class="text-[12px] font-bold text-primary">Applicant</span>
                                    <span
                                        class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold">Current</span>
                                </div>

                                <!-- 2 HOD -->
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div id="s2"
                                        class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        2</div>
                                    <span class="text-[12px] font-bold text-on-surface-variant">HOD</span>
                                </div>

                                <!-- 3 Dean -->
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div id="s3"
                                        class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        3</div>
                                    <span class="text-[12px] font-bold text-on-surface-variant">Dean/Director</span>
                                </div>

                                <!-- 4 Provost -->
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div id="s4"
                                        class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        4</div>
                                    <span class="text-[12px] font-bold text-on-surface-variant">Provost</span>
                                </div>

                                <!-- 5 HR -->
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div id="s5"
                                        class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        5</div>
                                    <span class="text-[12px] font-bold text-on-surface-variant">HR Final</span>
                                </div>
                            </div>
                        </div>

                        <!-- Detail grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-4">
                                <h5
                                    class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-3">
                                    Summary</h5>
                                <div class="space-y-2 text-body-sm">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-on-surface-variant">Current Status</span>
                                        <span id="currentStatus" class="font-bold text-primary">Pending HOD</span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-on-surface-variant">Target Rank</span>
                                        <span id="targetRank" class="font-bold">Associate Professor</span>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <span class="text-on-surface-variant">Submitted</span>
                                        <span id="submittedOn" class="font-bold">Sep 22, 2024</span>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-4">
                                <h5
                                    class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-3">
                                    Review Notes (Placeholder)</h5>
                                <div class="space-y-3">
                                    <div class="flex gap-3">
                                        <span class="material-symbols-outlined text-tertiary">note</span>
                                        <p class="text-body-sm text-on-surface-variant">HOD review is in progress.
                                            Additional documents may be requested.</p>
                                    </div>
                                    <div class="flex gap-3">
                                        <span class="material-symbols-outlined text-outline">flag</span>
                                        <p class="text-body-sm text-on-surface-variant">Last activity: 2 days ago</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 bg-surface-container-lowest rounded-xl border border-outline-variant p-5">
                            <h5 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-4">
                                Status History (Static)</h5>
                            <div class="space-y-3">
                                <div class="flex gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-bold">
                                        1</div>
                                    <div>
                                        <p class="text-body-sm font-bold text-primary">Application submitted</p>
                                        <p class="text-body-sm text-on-surface-variant">Sep 22, 2024</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        2</div>
                                    <div>
                                        <p class="text-body-sm font-bold text-primary">Moved to HOD</p>
                                        <p class="text-body-sm text-on-surface-variant">Sep 24, 2024</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                        3</div>
                                    <div>
                                        <p class="text-body-sm font-bold text-primary">Dean/Director pending</p>
                                        <p class="text-body-sm text-on-surface-variant">Estimated next: Oct 01, 2024</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col sm:flex-row gap-3 sm:justify-end">
                            <button
                                class="px-6 py-3 rounded-xl border border-outline-variant font-label-md hover:bg-surface-container transition-colors"
                                disabled>
                                Download Documents
                            </button>
                            <button
                                class="px-6 py-3 rounded-xl bg-secondary text-on-secondary font-label-md hover:opacity-90 transition-colors"
                                onclick="alert('Message draft (placeholder).')" type="button">
                                Request Update
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection
