@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="md:ml-64 pt-20 px-margin-mobile md:px-margin-desktop pb-margin-desktop max-w-max-width mx-auto"> --}}
        <header class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Leave Application</h1>
            <p class="text-body-md text-on-surface-variant">Request time off and track your approval status</p>
        </header>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Left Column: Form & Balances -->
            <div class="lg:col-span-8 space-y-gutter">
                <!-- Leave Balances Bento Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Annual</p>
                        <h3 class="text-headline-sm font-bold text-primary">22 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-primary h-1 rounded-full w-[70%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Sick</p>
                        <h3 class="text-headline-sm font-bold text-secondary">08 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-secondary h-1 rounded-full w-[40%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Study</p>
                        <h3 class="text-headline-sm font-bold text-tertiary">15 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-tertiary h-1 rounded-full w-[20%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Compassionate</p>
                        <h3 class="text-headline-sm font-bold text-on-surface">05 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-on-surface h-1 rounded-full w-[0%]"></div>
                        </div>
                    </div>
                </div>
                <!-- Main Application Form -->
                <section class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary">edit_document</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary">Apply for Leave</h2>
                    </div>
                    <form class="space-y-6" id="leave-form">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Leave Type</label>
                                <select
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="leave-type">
                                    <option value="annual">Annual Leave</option>
                                    <option value="study">Study Leave</option>
                                    <option value="sick">Sick Leave</option>
                                    <option value="maternity">Maternity Leave</option>
                                    <option value="compassionate">Compassionate Leave</option>
                                    <option value="special">Special Leave</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Reason for Leave</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    placeholder="Short description" type="text">
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Start Date</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="start-date" type="date">
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">End Date</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="end-date" type="date">
                            </div>
                        </div>
                        <div
                            class="bg-surface p-4 rounded-xl border border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="font-label-md text-on-surface">Estimated Total Days</p>
                                <p class="text-body-sm text-on-surface-variant italic">Note: Weekends and
                                    University-recognized public holidays are excluded from calculation.</p>
                            </div>
                            <div class="text-center sm:text-right">
                                <span class="text-headline-md font-bold text-primary" id="days-count">0</span>
                                <span class="text-label-md text-on-surface-variant ml-1">Working Days</span>
                            </div>
                        </div>
                        <!-- Workflow Visualizer -->
                        <div class="py-4">
                            <label class="font-label-md block mb-6 text-on-surface">Approval Workflow Path</label>
                            <div class="relative flex justify-between workflow-line">
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full active-dot flex items-center justify-center text-on-primary">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                    <span class="font-label-sm text-primary">Applicant</span>
                                </div>
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full pending-dot flex items-center justify-center text-outline">
                                        <span class="material-symbols-outlined">garage</span>
                                    </div>
                                    <span class="font-label-sm text-on-surface-variant">Immediate Head</span>
                                </div>
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full pending-dot flex items-center justify-center text-outline">
                                        <span class="material-symbols-outlined">account_balance</span>
                                    </div>
                                    <span class="font-label-sm text-on-surface-variant">HR Department</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-4 pt-4 border-t border-outline-variant">
                            <button
                                class="px-6 py-3 font-label-md text-primary hover:bg-surface-container transition-colors rounded-xl"
                                type="button">Save as Draft</button>
                            <button
                                class="px-8 py-3 font-label-md bg-primary text-on-primary rounded-xl hover:opacity-90 shadow-lg active:scale-95 transition-all"
                                type="submit">Submit Application</button>
                        </div>
                    </form>
                </section>
                <!-- Recent Applications Table -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary">My Recent Applications</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-surface text-label-md text-on-surface-variant border-b border-outline-variant">
                                    <th class="px-6 py-4 font-semibold">LEAVE TYPE</th>
                                    <th class="px-6 py-4 font-semibold">DURATION</th>
                                    <th class="px-6 py-4 font-semibold text-center">DAYS</th>
                                    <th class="px-6 py-4 font-semibold">STATUS</th>
                                    <th class="px-6 py-4 font-semibold text-right">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Annual Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 12 Oct
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">24 Oct - 28 Oct</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">5</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-label-sm">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Sick Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 05 Sep
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">06 Sep - 07 Sep</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">2</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-label-sm">Approved</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Study Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 15 Aug
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">01 Sep - 15 Sep</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">11</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-label-sm">Rejected</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <!-- Right Column: Calendar & Secondary Actions -->
            <aside class="lg:col-span-4 space-y-gutter">
                <!-- Calendar Preview -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-label-md text-primary uppercase tracking-widest">October 2023</h2>
                        <div class="flex gap-2">
                            <span
                                class="material-symbols-outlined text-outline cursor-pointer p-1 hover:bg-surface transition-colors rounded">chevron_left</span>
                            <span
                                class="material-symbols-outlined text-outline cursor-pointer p-1 hover:bg-surface transition-colors rounded">chevron_right</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 text-center gap-y-2">
                        <span class="text-label-sm text-on-surface-variant font-bold">M</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">T</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">W</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">T</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">F</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">S</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">S</span>
                        <!-- Calendar Days Example -->
                        <span class="p-2 text-body-sm text-outline">25</span>
                        <span class="p-2 text-body-sm text-outline">26</span>
                        <span class="p-2 text-body-sm text-outline">27</span>
                        <span class="p-2 text-body-sm text-outline">28</span>
                        <span class="p-2 text-body-sm text-outline">29</span>
                        <span class="p-2 text-body-sm text-outline">30</span>
                        <span class="p-2 text-body-sm text-on-surface">1</span>
                        <span class="p-2 text-body-sm text-on-surface">2</span>
                        <span class="p-2 text-body-sm text-on-surface">3</span>
                        <span class="p-2 text-body-sm text-on-surface">4</span>
                        <span class="p-2 text-body-sm text-on-surface">5</span>
                        <span class="p-2 text-body-sm text-on-surface">6</span>
                        <span class="p-2 text-body-sm font-bold text-secondary">7</span> <!-- University Holiday -->
                        <span class="p-2 text-body-sm text-on-surface">8</span>
                        <span class="p-2 text-body-sm text-on-surface">9</span>
                        <span class="p-2 text-body-sm text-on-surface">10</span>
                        <span class="p-2 text-body-sm text-on-surface">11</span>
                        <span class="p-2 text-body-sm bg-primary text-on-primary rounded-full">12</span>
                        <span class="p-2 text-body-sm text-on-surface">13</span>
                        <span class="p-2 text-body-sm text-on-surface">14</span>
                        <span class="p-2 text-body-sm text-on-surface">15</span>
                        <!-- Leave Selection Highlight -->
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">24</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">25</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">26</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">27</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">28</span>
                        <span class="p-2 text-body-sm text-on-surface">29</span>
                        <span class="p-2 text-body-sm text-on-surface">30</span>
                    </div>
                    <div class="mt-6 flex flex-col gap-3 pt-6 border-t border-outline-variant">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary-container"></span>
                            <span class="text-label-sm text-on-surface">Requested Period</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-secondary"></span>
                            <span class="text-label-sm text-on-surface">Institutional Holiday</span>
                        </div>
                    </div>
                </div>
                <!-- Guidance Card -->
                <div class="bg-primary text-on-primary p-6 rounded-xl shadow-sm relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="font-headline-sm text-headline-sm mb-2">Need Help?</h3>
                        <p class="text-body-sm opacity-90 mb-4">Read the University Leave Policy 2023 for detailed
                            information on study leave bonds and maternity entitlements.</p>
                        <button
                            class="bg-white text-primary px-4 py-2 rounded-lg font-label-md hover:bg-opacity-90 transition-all">Download
                            Policy PDF</button>
                    </div>
                    <span
                        class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] opacity-10">policy</span>
                </div>
                <!-- Quick Stats -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <h3 class="font-label-md text-primary uppercase tracking-widest mb-4">Admin Announcements</h3>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-secondary text-sm mt-1">info</span>
                            <p class="text-body-sm text-on-surface-variant">Annual leave blackout period starts Dec
                                15th for Exam Processing.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary text-sm mt-1">campaign</span>
                            <p class="text-body-sm text-on-surface-variant">Update your immediate supervisor info
                                before submitting new requests.</p>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>
@endsection
