@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop min-h-screen"> --}}
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">HR Leave Configuration</h1>
                    <p class="text-body-md text-on-surface-variant">Global parameters and entitlement rules for the
                        academic year 2023/24.</p>
                </div>
                <button
                    class="bg-primary text-on-primary px-6 py-3 rounded-xl font-label-md text-label-md flex items-center gap-2 shadow-lg hover:shadow-xl active:scale-95 transition-all">
                    <span class="material-symbols-outlined">description</span>
                    Generate Leave Letters
                </button>
            </div>
            <!-- Global Reports Summary Cards (Bento Style) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-10">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="p-3 bg-primary-container/10 text-primary rounded-lg material-symbols-outlined">person_off</span>
                        <span class="text-label-sm text-green-600 bg-green-50 px-2 py-1 rounded-full font-bold">+2%</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">Total Staff on Leave</p>
                        <h3 class="font-headline-md text-headline-md text-primary">42 <span
                                class="text-body-sm font-normal text-on-surface-variant">/ 850</span></h3>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="p-3 bg-tertiary-container/10 text-tertiary rounded-lg material-symbols-outlined">pending_actions</span>
                        <span
                            class="text-label-sm text-tertiary bg-tertiary-fixed/20 px-2 py-1 rounded-full font-bold">Action
                            Required</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">Pending Approvals</p>
                        <h3 class="font-headline-md text-headline-md text-tertiary">18</h3>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span class="p-3 bg-error-container/10 text-error rounded-lg material-symbols-outlined"
                            style="font-variation-settings: 'FILL' 1;">warning</span>
                        <span
                            class="text-label-sm text-error bg-error-container/20 px-2 py-1 rounded-full font-bold">Critical</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">High Absence Alerts</p>
                        <h3 class="font-headline-md text-headline-md text-error">4 Departments</h3>
                    </div>
                </div>
                <div
                    class="bg-primary text-on-primary p-6 rounded-xl shadow-lg relative overflow-hidden flex flex-col justify-between">
                    <div class="relative z-10">
                        <p class="text-label-md opacity-80 mb-1">Fiscal Year Remaining</p>
                        <h3 class="font-headline-md text-headline-md">112 Days</h3>
                        <div class="mt-4 w-full bg-white/20 h-1.5 rounded-full">
                            <div class="bg-white h-full w-[65%] rounded-full"></div>
                        </div>
                    </div>
                    <span
                        class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/10 text-[120px] pointer-events-none">calendar_today</span>
                </div>
            </div>
            <!-- Configuration Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                <!-- Holiday Management & Leave Types (8 Columns) -->
                <div class="lg:col-span-8 space-y-gutter">
                    <!-- Holiday Management -->
                    <section
                        class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Holiday Management</h2>
                            <button
                                class="text-primary hover:bg-primary/5 px-4 py-2 rounded-lg font-label-md flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">add</span>
                                Add Public Holiday
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Dec</span>
                                        <span class="text-lg">25</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">Christmas Day</h4>
                                        <p class="text-label-sm text-on-surface-variant">Statutory Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Jan</span>
                                        <span class="text-lg">01</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">New Year's Day</h4>
                                        <p class="text-label-sm text-on-surface-variant">Statutory Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Apr</span>
                                        <span class="text-lg">14</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">Good Friday</h4>
                                        <p class="text-label-sm text-on-surface-variant">Religious Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 bg-surface-container-low border border-dashed border-outline-variant rounded-lg justify-center text-on-surface-variant cursor-pointer hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined mr-2">event_note</span>
                                    <span class="text-label-md">View 8 more holidays</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Leave Type Management -->
                    <section
                        class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-outline-variant">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Leave Type Management</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-surface-container-low border-b border-outline-variant">
                                    <tr>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Leave
                                            Category</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Accrual Rate</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Max
                                            Carryover</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Required Docs</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    beach_access</div>
                                                <span class="font-label-md">Annual Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">1.67 Days/mo</td>
                                        <td class="px-6 py-4 text-body-sm">5 Days</td>
                                        <td class="px-6 py-4 text-body-sm">None</td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    school</div>
                                                <span class="font-label-md">Study Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">As per course</td>
                                        <td class="px-6 py-4 text-body-sm">0 Days</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-[10px] bg-tertiary-fixed text-on-tertiary-fixed px-2 py-0.5 rounded uppercase font-bold">Mandatory</span>
                                        </td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    medical_services</div>
                                                <span class="font-label-md">Sick Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">12 Days/year</td>
                                        <td class="px-6 py-4 text-body-sm">Non-cumulative</td>
                                        <td class="px-6 py-4 text-body-sm">Medical Cert (&gt;2d)</td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
                <!-- Side Panel (4 Columns) -->
                <div class="lg:col-span-4 space-y-gutter">
                    <!-- Leave Balance Configuration -->
                    <section class="bg-white border border-outline-variant rounded-xl shadow-sm p-6">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary">tune</span>
                            <h2 class="font-headline-sm text-headline-sm text-primary">Entitlement Tool</h2>
                        </div>
                        <div class="space-y-6">
                            <!-- Senior Staff -->
                            <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="font-label-md text-primary">Senior Academic Staff</h4>
                                    <span
                                        class="bg-primary text-on-primary px-2 py-0.5 rounded text-[10px] font-bold">Grade
                                        12+</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-body-sm">Base Annual Balance</span>
                                        <div class="flex items-center gap-2">
                                            <input class="w-16 h-8 text-center border-outline rounded text-label-md"
                                                type="number" value="30">
                                            <span class="text-label-sm text-on-surface-variant">Days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-outline-variant/50">
                                        <span class="text-body-sm">Exclude Weekends</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input checked="" class="sr-only peer" type="checkbox">
                                            <div
                                                class="w-10 h-5 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Junior Staff -->
                            <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="font-label-md text-primary">Junior Support Staff</h4>
                                    <span
                                        class="bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold">Grade
                                        1-11</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-body-sm">Base Annual Balance</span>
                                        <div class="flex items-center gap-2">
                                            <input class="w-16 h-8 text-center border-outline rounded text-label-md"
                                                type="number" value="20">
                                            <span class="text-label-sm text-on-surface-variant">Days</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center justify-between pt-2 border-t border-outline-variant/50">
                                        <span class="text-body-sm">Include Weekends</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input class="sr-only peer" type="checkbox">
                                            <div
                                                class="w-10 h-5 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary-container text-on-primary-container py-3 rounded-xl font-label-md hover:opacity-90 transition-opacity">
                                Save Global Rules
                            </button>
                        </div>
                    </section>
                    <!-- Quick Insights (Mini-Bento) -->
                    <div class="bg-primary/5 border border-primary/20 rounded-xl p-6 overflow-hidden relative">
                        <h4 class="font-label-md text-primary mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                            Smart Insight
                        </h4>
                        <p class="text-body-sm text-on-surface relative z-10">
                            <strong>Peak Period Alert:</strong> Leave applications typically increase by
                            <strong>40%</strong> during the month of July. System suggests implementing a "First-come,
                            First-served" policy or department quotas for Q3.
                        </p>
                        <div class="absolute -right-6 -bottom-6 opacity-5">
                            <span class="material-symbols-outlined text-[120px]">lightbulb</span>
                        </div>
                    </div>
                    <!-- History / Logs -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                        <h4 class="font-label-md text-on-surface mb-4">Recent Rule Changes</h4>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-1 h-10 bg-primary rounded-full"></div>
                                <div>
                                    <p class="text-label-sm font-bold">Study Leave Accrual Updated</p>
                                    <p class="text-[11px] text-on-surface-variant">Changed by Admin • 2h ago</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-1 h-10 bg-outline-variant rounded-full"></div>
                                <div>
                                    <p class="text-label-sm font-bold">New Holiday Added: Foundation Day</p>
                                    <p class="text-[11px] text-on-surface-variant">System • 1d ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
