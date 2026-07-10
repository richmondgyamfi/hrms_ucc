@extends('layouts.app')

@section('title', 'Ward Registration List')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen flex flex-col"> --}}
        <!-- Page Content -->
        <div class="p-8 max-w-[1440px] mx-auto w-full space-y-8">
            <!-- Summary Stats Section -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Summary Card 1 -->
                <div class="ambient-card bg-white p-6 rounded-xl flex items-center gap-6">
                    <div
                        class="w-14 h-14 bg-tertiary-fixed rounded-xl flex items-center justify-center text-on-tertiary-fixed">
                        <span class="material-symbols-outlined text-3xl"
                            style="font-variation-settings: 'FILL' 1;">pending_actions</span>
                    </div>
                    <div>
                        <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold">Pending
                            Selection</p>
                        <h3 class="text-headline-md font-headline-md text-primary">14 Applications</h3>
                    </div>
                </div>
                <!-- Summary Card 2 -->
                <div class="ambient-card bg-white p-6 rounded-xl flex items-center gap-6">
                    <div class="w-14 h-14 bg-primary-fixed rounded-xl flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                    </div>
                    <div>
                        <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold">Approved
                            Intentions</p>
                        <h3 class="text-headline-md font-headline-md text-primary">42 Approved</h3>
                    </div>
                </div>
                <!-- Summary Card 3 (Visual Placeholder/Trend) -->
                <div class="ambient-card bg-primary-container p-6 rounded-xl relative overflow-hidden text-white">
                    <div class="relative z-10">
                        <p class="text-label-sm uppercase tracking-widest text-on-primary-container font-bold">Cycle
                            Completion</p>
                        <h3 class="text-headline-md font-headline-md">78% Processed</h3>
                        <div class="mt-2 w-full bg-white/20 h-2 rounded-full overflow-hidden">
                            <div class="bg-inverse-primary h-full w-[78%]"></div>
                        </div>
                    </div>
                    <div class="absolute -right-4 -bottom-4 opacity-10 rotate-12">
                        <span class="material-symbols-outlined text-9xl">auto_graph</span>
                    </div>
                </div>
            </section>
            <!-- Table Section (Bento Inspired Layout) -->
            <div class="grid grid-cols-12 gap-6">
                <!-- Main Applications Table -->
                <section class="col-span-12 lg:col-span-9 space-y-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">list_alt</span>
                            <h2 class="text-headline-sm font-headline-sm text-primary">Active Intention Applications
                            </h2>
                        </div>
                        <div class="flex gap-2">
                            <button
                                class="px-4 py-2 border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-low flex items-center gap-2 transition-colors">
                                <span class="material-symbols-outlined text-sm">filter_list</span> Filter
                            </button>
                            <button
                                class="px-4 py-2 border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-low flex items-center gap-2 transition-colors">
                                <span class="material-symbols-outlined text-sm">download</span> Export
                            </button>
                        </div>
                    </div>
                    <div class="ambient-card bg-white rounded-xl overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Staff Name</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Department</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Study Area</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <!-- Row 1 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                                                AS</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Dr. Aris Thorne</p>
                                                <p class="text-[11px] text-outline">ID: EMP-0922</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Cognitive Science</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Neural Plasticity
                                            PhD</span>
                                        <p class="text-[11px] text-outline">University of Edinburgh</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-tertiary-fixed text-on-tertiary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary mr-1.5"></span> Pending
                                            HOD
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 2 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold text-xs">
                                                ML</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Sarah Jenkins</p>
                                                <p class="text-[11px] text-outline">ID: EMP-1104</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Archival Studies</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Digital Curation
                                            Masters</span>
                                        <p class="text-[11px] text-outline">UCL London</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-secondary-fixed text-on-secondary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary mr-1.5"></span> Dean
                                            Review
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 3 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant font-bold text-xs">
                                                KM</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Prof. Kevin Meyer</p>
                                                <p class="text-[11px] text-outline">ID: EMP-0043</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Applied Physics</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Post-Doc Quantum
                                            Lab</span>
                                        <p class="text-[11px] text-outline">MIT (Research Leave)</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-outline-variant/30 text-outline">
                                            <span class="w-1.5 h-1.5 rounded-full bg-outline mr-1.5"></span> Selection
                                            Stage
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 4 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-fixed-dim flex items-center justify-center text-on-primary-fixed-variant font-bold text-xs">
                                                LB</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Linda Blair</p>
                                                <p class="text-[11px] text-outline">ID: EMP-2210</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Modern History</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Medieval Law
                                            Thesis</span>
                                        <p class="text-[11px] text-outline">Oxford University</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-tertiary-fixed text-on-tertiary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary mr-1.5"></span> Pending
                                            HOD
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="px-6 py-4 bg-surface-container-low flex items-center justify-between">
                            <p class="text-label-sm text-on-surface-variant">Showing 4 of 14 entries</p>
                            <div class="flex gap-2">
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white disabled:opacity-50"
                                    disabled="">
                                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                                </button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-primary bg-primary text-white text-label-sm font-bold">1</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-label-sm font-bold hover:bg-surface-container-low">2</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white">
                                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Sidebar Notifications / Quick Insights -->
                <aside class="col-span-12 lg:col-span-3 space-y-6">
                    <div class="ambient-card bg-white p-6 rounded-xl">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-label-md font-bold text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">notifications_active</span> Upcoming
                                Deadlines
                            </h3>
                            <span class="text-[10px] text-secondary font-bold uppercase">Critical</span>
                        </div>
                        <ul class="space-y-4">
                            <li class="p-3 bg-error-container/20 rounded-lg border-l-4 border-error">
                                <p class="text-label-sm font-bold text-on-error-container">Faculty Review Phase</p>
                                <p class="text-[11px] text-on-surface-variant">Ends in 2 days (Friday, 24th Oct)</p>
                            </li>
                            <li class="p-3 bg-tertiary-container/10 rounded-lg border-l-4 border-tertiary">
                                <p class="text-label-sm font-bold text-on-tertiary-container">Budget Allocation Meeting
                                </p>
                                <p class="text-[11px] text-on-surface-variant">Scheduled for Oct 29th, 10:00 AM</p>
                            </li>
                        </ul>
                        <button
                            class="w-full mt-6 py-2 border border-outline-variant rounded-lg text-label-sm font-bold text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            View Full Calendar
                        </button>
                    </div>
                    <!-- Visual Insight Card -->
                    <div class="ambient-card bg-white p-6 rounded-xl overflow-hidden relative">
                        <h3 class="text-label-md font-bold text-primary mb-4">Distribution by Rank</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Professors</span>
                                    <span class="text-primary">12%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-secondary w-[12%]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Associate Professors</span>
                                    <span class="text-primary">35%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-primary w-[35%]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Lecturers</span>
                                    <span class="text-primary">53%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-tertiary w-[53%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Support Contact -->
                    <div class="ambient-card bg-primary text-white p-6 rounded-xl relative">
                        <div class="relative z-10">
                            <h3 class="text-label-md font-bold mb-2">Need HR Assistance?</h3>
                            <p class="text-[11px] opacity-80 mb-4">Our study leave coordinators are available for
                                policy clarification.</p>
                            <button
                                class="px-4 py-2 bg-white text-primary text-label-sm font-bold rounded-lg hover:bg-inverse-on-surface transition-colors">
                                Open Live Chat
                            </button>
                        </div>
                        <div class="absolute -right-2 -bottom-2 opacity-20">
                            <span class="material-symbols-outlined text-7xl">support_agent</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
@endsection
