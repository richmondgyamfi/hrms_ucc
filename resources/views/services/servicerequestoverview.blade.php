@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 mt-16 p-8 overflow-y-auto h-full"> --}}
        <!-- Dashboard Header & Top Stats -->
        <div class="mb-8">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Service Escalation &amp; Oversight</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Administrative Oversight Dashboard —
                        Academic Year 2023/24</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-surface border border-outline text-on-surface font-label-md text-label-md rounded-lg hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-sm">filter_list</span> Filter Views
                    </button>
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined text-sm">download</span> Export Report
                    </button>
                </div>
            </div>
            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-secondary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span
                            class="material-symbols-outlined p-2 bg-secondary/10 text-secondary rounded-lg">priority_high</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Active Escalations</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">12</p>
                    <p class="font-label-sm text-label-sm text-error mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">trending_up</span> 15% increase vs last week
                    </p>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-tertiary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="material-symbols-outlined p-2 bg-tertiary/10 text-tertiary rounded-lg">timer_off</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Average SLA Breach</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">4.2 Hrs</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Target: &lt; 2.0 Hrs</p>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-primary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg">groups</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Team Capacity</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">92%</p>
                    <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-4">
                        <div class="bg-primary h-full rounded-full" style="width: 92%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main Bento Layout -->
        <div class="grid grid-cols-12 gap-gutter pb-8">
            <!-- Escalation Queue (Left) -->
            <div class="col-span-12 lg:col-span-7 space-y-6">
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-ambient overflow-hidden border border-outline-variant">
                    <div
                        class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Escalation Queue</h3>
                        <span class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded-full">PRIORITY
                            ACTION REQUIRED</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-high">
                                <tr>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Ticket ID
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Service
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Priority
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">SLA
                                        Status</th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Assignee
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group bg-secondary/5">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-9421</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Software Upgrade</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Academic
                                            Licensing</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded uppercase">Critical</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-secondary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">warning</span> Breached
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer J. Doe</td>
                                </tr>
                                <tr class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-8812</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Lab Maintenance</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Biology Dept</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-tertiary text-white text-[10px] font-bold rounded uppercase">High</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-tertiary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">schedule</span> Overdue
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer S. Miller</td>
                                </tr>
                                <tr class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-9045</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Network Outage</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Residence Hall B
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded uppercase">Critical</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-secondary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">warning</span> Breached
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer K. Chen</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Performance Chart (Volume vs Capacity) -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border border-outline-variant">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Volume vs. Capacity by Category
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>IT &amp; Infrastructure</span>
                                <span class="text-secondary font-bold">112% (Overload)</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full flex overflow-hidden">
                                <div class="bg-primary h-full" style="width: 70%"></div>
                                <div class="bg-secondary h-full" style="width: 30%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>Procurement</span>
                                <span class="text-on-surface-variant">78%</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full overflow-hidden">
                                <div class="bg-primary h-full" style="width: 78%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>Facility Management</span>
                                <span class="text-on-surface-variant">85%</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full overflow-hidden">
                                <div class="bg-primary h-full" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Review Panel (Right) -->
            <div class="col-span-12 lg:col-span-5 flex flex-col gap-gutter">
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-ambient border border-outline-variant flex flex-col h-full sticky top-24">
                    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Ticket Review: SR-9421</h3>
                            <span
                                class="material-symbols-outlined text-on-surface-variant cursor-pointer">open_in_new</span>
                        </div>
                        <p class="font-body-md text-body-md">Software Upgrade (Academic Licensing)</p>
                    </div>
                    <div class="p-6 flex-1 overflow-y-auto max-h-[400px] hide-scrollbar">
                        <div class="mb-6">
                            <h4 class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-2">
                                Escalation Reason</h4>
                            <div class="p-4 bg-secondary/5 border-l-4 border-secondary rounded-r-lg">
                                <p class="font-body-sm text-body-sm italic text-on-surface">"Vendor API documentation
                                    is outdated, preventing integration with the current student database. Require
                                    senior developer intervention or SLA extension from the department head to mitigate
                                    penalty."</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant mt-2 text-right">— J.
                                    Doe, Service Officer</p>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4">
                                Communication Log</h4>
                            <div class="space-y-4">
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-surface-container-high flex-shrink-0 flex items-center justify-center font-bold text-primary text-xs">
                                        JD</div>
                                    <div class="bg-surface-container-low p-3 rounded-lg flex-1">
                                        <p class="font-label-sm text-label-sm font-bold">J. Doe <span
                                                class="font-normal text-[10px] ml-2 opacity-60">10:45 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Contacted vendor. Response pending
                                            for 48 hours.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-primary flex-shrink-0 flex items-center justify-center font-bold text-white text-xs">
                                        DH</div>
                                    <div class="bg-primary-fixed p-3 rounded-lg flex-1 border border-primary/20">
                                        <p class="font-label-sm text-label-sm font-bold">Dept Head <span
                                                class="font-normal text-[10px] ml-2 opacity-60">11:15 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Reviewing escalation reason. Please
                                            prepare vendor contact logs for the audit trail.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-surface-container-high flex-shrink-0 flex items-center justify-center font-bold text-primary text-xs">
                                        JD</div>
                                    <div class="bg-surface-container-low p-3 rounded-lg flex-1">
                                        <p class="font-label-sm text-label-sm font-bold">J. Doe <span
                                                class="font-normal text-[10px] ml-2 opacity-60">11:30 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Logs attached to the secure
                                            repository.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Action Bar -->
                    <div class="p-6 border-t border-outline-variant grid grid-cols-2 gap-3 bg-surface-container-lowest">
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-surface border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary/5 transition-colors">
                            <span class="material-symbols-outlined text-sm">swap_horiz</span> Reassign
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-surface border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary/5 transition-colors">
                            <span class="material-symbols-outlined text-sm">history_toggle_off</span> Override SLA
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined text-sm">check_circle</span> Direct Closure
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-secondary text-on-secondary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined text-sm">keyboard_return</span> Return to Officer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
