@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-1">HR Settings &amp; Configuration</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Manage university-wide human resource
                    policies and system defaults.</p>
            </div>
            <div class="flex gap-3">
                <button
                    class="px-6 py-2.5 border border-primary text-primary font-label-md rounded-lg hover:bg-primary/5 transition-colors">Discard</button>
                <button
                    class="px-6 py-2.5 bg-primary text-white font-label-md rounded-lg shadow-md hover:bg-primary-container transition-all active:scale-[0.98]">Save
                    Changes</button>
            </div>
        </div>
        <!-- Settings Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Section 1: Leave & Attendance Policies -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="event_available">event_available</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Leave &amp; Attendance Policies</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Annual Leave Entitlement
                            (Days)</label>
                        <div class="flex items-center gap-4">
                            <input
                                class="w-24 p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                type="number" value="20" />
                            <span class="text-body-sm text-on-surface-variant">Default allocation for all full-time
                                academic staff.</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-surface-container rounded-lg">
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md">Study Leave Eligibility</span>
                            <span class="text-body-sm text-on-surface-variant">Must have served 3 years of continuous
                                employment.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input checked="" class="sr-only peer" type="checkbox" />
                            <div
                                class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                            </div>
                        </label>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Leave Carry-forward Limits</label>
                        <div class="flex items-center gap-2">
                            <input
                                class="w-24 p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                type="number" value="5" />
                            <span class="text-body-sm text-on-surface-variant">Maximum days allowed to transfer to next
                                academic year.</span>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section 2: Contract Renewal Management -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="history_edu">history_edu</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Contract Renewal Management</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Renewal Window Open Date</label>
                        <div class="flex items-center gap-4">
                            <div class="relative w-full max-w-xs">
                                <input
                                    class="w-full p-2 pl-4 pr-12 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                    type="number" value="60" />
                                <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-label-sm text-on-surface-variant">Days</span>
                            </div>
                            <span class="text-body-sm text-on-surface-variant">Before contract expiration.</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <p class="font-label-md text-label-md text-on-surface">Automated Notification Triggers</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input checked=""
                                    class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">90 Days</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input checked=""
                                    class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">60 Days</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">30 Days</span>
                            </label>
                        </div>
                        <p class="text-body-sm text-on-surface-variant italic">Triggers will be sent to both the
                            employee and their line manager.</p>
                    </div>
                </div>
            </section>
            <!-- Section 3: Appraisal System Cycles -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="analytics">analytics</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Appraisal System Cycles</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Review Frequency</label>
                        <select
                            class="w-full p-2.5 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none font-body-md">
                            <option>Annual</option>
                            <option selected="">Semi-Annual</option>
                            <option>Quarterly</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Grace Period (Days)</label>
                        <input
                            class="w-full p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                            type="number" value="14" />
                    </div>
                    <div class="md:col-span-2 space-y-4">
                        <label class="font-label-md text-label-md text-on-surface">Submission Deadlines</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant block mb-2">H1
                                    Cycle Deadline</span>
                                <span class="font-headline-sm text-primary">June 30, 2024</span>
                            </div>
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                                <span class="font-label-sm uppercase tracking-wider text-on-surface-variant block mb-2">H2
                                    Cycle Deadline</span>
                                <span class="font-headline-sm text-primary">Dec 31, 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section 4: Payroll & Benefits -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="account_balance_wallet">account_balance_wallet</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Payroll &amp; Benefits</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Standard Tax Deduction (%)</label>
                        <div class="flex items-center gap-4">
                            <div class="relative w-full max-w-xs">
                                <input
                                    class="w-full p-2 pr-12 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                    step="0.1" type="number" value="15.5" />
                                <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-label-md font-bold text-on-surface-variant">%</span>
                            </div>
                            <span class="text-body-sm text-on-surface-variant">Applied globally across all
                                departments.</span>
                        </div>
                    </div>
                    <div class="p-4 border border-outline-variant/50 rounded-xl space-y-4">
                        <p class="font-label-md text-label-md text-on-surface">Institutional Benefit Eligibility
                            (Wards)</p>
                        <div class="space-y-3">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <div class="mt-1">
                                    <input checked=""
                                        class="w-4 h-4 text-primary border-outline-variant focus:ring-primary"
                                        name="benefit" type="radio" />
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="font-body-md font-medium text-on-surface group-hover:text-primary transition-colors">Tier
                                        1: Full Subsidy</span>
                                    <span class="text-label-sm text-on-surface-variant">Available for staff with 10+
                                        years tenure. Covers tuition &amp; housing.</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <div class="mt-1">
                                    <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary"
                                        name="benefit" type="radio" />
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="font-body-md font-medium text-on-surface group-hover:text-primary transition-colors">Tier
                                        2: 50% Subsidy</span>
                                    <span class="text-label-sm text-on-surface-variant">Available for staff with 5+
                                        years tenure. Covers tuition only.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- Footer Visual Hint -->
        <div
            class="mt-12 p-8 bg-surface-container rounded-2xl flex flex-col md:flex-row items-center gap-8 border border-outline-variant/30 overflow-hidden relative">
            <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="flex-1 z-10">
                <h3 class="font-headline-sm text-primary mb-2">Institutional Audit Log</h3>
                <p class="font-body-md text-on-surface-variant mb-4">All changes to these settings are recorded for
                    institutional compliance and historical tracking. Last updated by <span
                        class="font-bold">admin_root</span> on Oct 24, 2023.</p>
                <button class="flex items-center gap-2 text-primary font-label-md hover:underline">
                    <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                    View Full Audit History
                </button>
            </div>
            <div
                class="w-full md:w-72 h-40 bg-white rounded-xl shadow-sm overflow-hidden z-10 border border-outline-variant">
                <img class="w-full h-full object-cover"
                    data-alt="A macro photograph of an official ivory-colored university certificate with a gold embossed seal in the corner. The lighting is dramatic and focused, highlighting the texture of the paper and the reflective quality of the gold leaf. The background is a dark, navy blue void, creating a stark and professional contrast. Corporate and institutional atmosphere."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuASY33ygP2ymLQZoUGTbpuRXXWcCywqfT1If9M6LFVLKviZVSvsZMWrMBV3fJdEw1hDG-bpt4mEzAskBv6xbVMVEZ9WCFTlbZUOrutvLEetjJP7KEQzYy0NsVgbNjbVgHfr99K4oUfOUvcrUiNVxIYgeU1zTtguOKGKCixVST_F857Z-Cq49tqY6rpBc5_Z3ftLljdsjIvPZsFetW6qkzQVDDPdpjHsNJqTQntsL0ZbQBlTUeQN356oNHxRESTqy-rv-ZaFa6C9jKo" />
            </div>
        </div>
    </main>
@endsection
