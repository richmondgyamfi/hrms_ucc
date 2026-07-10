@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 md:ml-64 p-margin-desktop bg-background min-h-screen"> --}}
        <!-- Page Header -->
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary">Custom Report Builder</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Configure and generate detailed
                    institutional performance reports.</p>
            </div>
            <div class="flex gap-3">
                <button
                    class="px-6 py-2 rounded-xl border border-primary text-primary font-label-md text-label-md hover:bg-primary-fixed transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">history</span>
                    View History
                </button>
                <button
                    class="px-6 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md hover:opacity-90 transition-opacity flex items-center gap-2 shadow-lg">
                    <span class="material-symbols-outlined text-[18px]">save</span>
                    Save Template
                </button>
            </div>
        </div>
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter">
            <!-- Report Configuration Card -->
            <div class="xl:col-span-8 space-y-gutter">
                <div class="bg-surface-container-lowest rounded-xl custom-shadow overflow-hidden">
                    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined">tune</span>
                            Report Parameters
                        </h3>
                    </div>
                    <div class="p-8">
                        <form class="space-y-8">
                            <!-- Category & Period -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Report
                                        Category</label>
                                    <select
                                        class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary-container h-12 bg-surface">
                                        <option>Payroll &amp; Benefits</option>
                                        <option>Staff Leave &amp; Attendance</option>
                                        <option>Academic Promotions</option>
                                        <option>Contract Renewals</option>
                                        <option>Departmental Service Logs</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Reporting
                                        Period</label>
                                    <div class="grid grid-cols-2 gap-2">
                                        <input class="rounded-lg border-outline-variant focus:border-primary h-12"
                                            type="date" />
                                        <input class="rounded-lg border-outline-variant focus:border-primary h-12"
                                            type="date" />
                                    </div>
                                </div>
                            </div>
                            <!-- Filters -->
                            <div class="space-y-4">
                                <h4 class="font-label-md text-label-md text-primary uppercase tracking-widest">
                                    Filters</h4>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                    <div class="space-y-2">
                                        <label class="font-body-sm text-body-sm text-on-surface-variant">Department</label>
                                        <select
                                            class="w-full rounded-lg border-outline-variant focus:border-primary h-10 text-body-sm">
                                            <option>All Departments</option>
                                            <option>Faculty of Science</option>
                                            <option>Business School</option>
                                            <option>Administrative Services</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-body-sm text-body-sm text-on-surface-variant">Staff
                                            Tier</label>
                                        <select
                                            class="w-full rounded-lg border-outline-variant focus:border-primary h-10 text-body-sm">
                                            <option>All Levels</option>
                                            <option>Senior Management</option>
                                            <option>Academic Staff</option>
                                            <option>Support Staff</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-body-sm text-body-sm text-on-surface-variant">Status</label>
                                        <div class="flex gap-2 h-10 items-center">
                                            <label class="flex items-center gap-1.5 cursor-pointer">
                                                <input checked="" class="rounded text-primary focus:ring-primary"
                                                    type="checkbox" />
                                                <span class="text-body-sm">Active</span>
                                            </label>
                                            <label class="flex items-center gap-1.5 cursor-pointer">
                                                <input class="rounded text-primary focus:ring-primary" type="checkbox" />
                                                <span class="text-body-sm">Archived</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Output Format -->
                            <div class="space-y-4 pt-4 border-t border-outline-variant">
                                <label class="font-label-md text-label-md text-on-surface-variant">Export
                                    Format</label>
                                <div class="flex flex-wrap gap-4">
                                    <button
                                        class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-primary rounded-xl bg-primary-fixed/20 group hover:bg-primary-fixed/30 transition-all"
                                        type="button">
                                        <span
                                            class="material-symbols-outlined text-primary mb-1 text-3xl">picture_as_pdf</span>
                                        <span class="font-label-md text-label-md text-primary">PDF Document</span>
                                        <span class="text-[10px] text-outline">High fidelity print</span>
                                    </button>
                                    <button
                                        class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-outline-variant rounded-xl hover:border-primary transition-all group"
                                        type="button">
                                        <span
                                            class="material-symbols-outlined text-outline group-hover:text-primary mb-1 text-3xl">table_view</span>
                                        <span
                                            class="font-label-md text-label-md text-on-surface-variant group-hover:text-primary">Excel
                                            Spreadsheet</span>
                                        <span class="text-[10px] text-outline">Data processing</span>
                                    </button>
                                    <button
                                        class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-outline-variant rounded-xl hover:border-primary transition-all group"
                                        type="button">
                                        <span
                                            class="material-symbols-outlined text-outline group-hover:text-primary mb-1 text-3xl">csv</span>
                                        <span
                                            class="font-label-md text-label-md text-on-surface-variant group-hover:text-primary">CSV
                                            (Raw)</span>
                                        <span class="text-[10px] text-outline">System import</span>
                                    </button>
                                </div>
                            </div>
                            <!-- Action -->
                            <div class="pt-6 flex justify-end">
                                <button
                                    class="w-full md:w-auto px-12 py-4 bg-secondary text-on-secondary rounded-xl font-headline-sm text-headline-sm hover:opacity-90 transition-all flex items-center justify-center gap-3 shadow-xl">
                                    <span class="material-symbols-outlined">analytics</span>
                                    Generate Full Report
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Recent & Side Info -->
            <div class="xl:col-span-4 space-y-gutter">
                <!-- Quick Stats -->
                <div class="bg-primary-container p-6 rounded-xl text-on-primary-container custom-shadow">
                    <h4 class="font-label-md text-label-md uppercase mb-4 opacity-80">Report Quota</h4>
                    <div class="flex items-end justify-between mb-2">
                        <span class="font-headline-lg text-headline-lg">14 / 50</span>
                        <span class="text-body-sm">Monthly Usage</span>
                    </div>
                    <div class="w-full bg-primary h-2 rounded-full overflow-hidden">
                        <div class="bg-secondary h-full w-[28%]"></div>
                    </div>
                    <p class="text-xs mt-3 italic opacity-70">Reset occurs in 12 days</p>
                </div>
                <!-- Scheduled Reports -->
                <div class="bg-surface-container-lowest rounded-xl custom-shadow p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-label-md text-label-md text-primary">Auto-Schedules</h4>
                        <button class="text-secondary text-xs hover:underline">Manage</button>
                    </div>
                    <ul class="space-y-4">
                        <li
                            class="flex items-center gap-4 p-3 rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer">
                            <div
                                class="w-10 h-10 rounded bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
                                <span class="material-symbols-outlined">event_repeat</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-label-md text-label-md">Monthly Payroll</p>
                                <p class="text-[11px] text-outline">Next: Oct 30, 2023</p>
                            </div>
                        </li>
                        <li
                            class="flex items-center gap-4 p-3 rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer">
                            <div
                                class="w-10 h-10 rounded bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
                                <span class="material-symbols-outlined">schedule</span>
                            </div>
                            <div class="flex-1">
                                <p class="font-label-md text-label-md">Weekly Leave Stats</p>
                                <p class="text-[11px] text-outline">Next: Friday, 4 PM</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <!-- Recent Reports Table -->
            <div class="xl:col-span-12">
                <div class="bg-surface-container-lowest rounded-xl custom-shadow overflow-hidden">
                    <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Recently Generated Reports</h3>
                        <div class="flex gap-2">
                            <button
                                class="p-2 rounded hover:bg-surface-container-high material-symbols-outlined text-outline">filter_list</button>
                            <button
                                class="p-2 rounded hover:bg-surface-container-high material-symbols-outlined text-outline">refresh</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                        Report Name</th>
                                    <th class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                        Category</th>
                                    <th class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                        Generated Date</th>
                                    <th class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                        Size</th>
                                    <th class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                        Status</th>
                                    <th class="px-6 py-4 text-right font-label-md text-label-md text-on-surface-variant">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-red-600">picture_as_pdf</span>
                                            <span class="font-body-md text-body-md">Q3_Faculty_Payroll_Summary</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm">Payroll</td>
                                    <td class="px-6 py-4 text-body-sm text-outline">Oct 14, 2023, 09:12 AM</td>
                                    <td class="px-6 py-4 text-body-sm">2.4 MB</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-green-700">table_view</span>
                                            <span class="font-body-md text-body-md">Staff_Attendance_Week41</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm">Leave</td>
                                    <td class="px-6 py-4 text-body-sm text-outline">Oct 13, 2023, 03:45 PM</td>
                                    <td class="px-6 py-4 text-body-sm">840 KB</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-outline">description</span>
                                            <span class="font-body-md text-body-md">Full_Staff_Demographics_Audit</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm">Demographics</td>
                                    <td class="px-6 py-4 text-body-sm text-outline">Oct 12, 2023, 11:20 AM</td>
                                    <td class="px-6 py-4 text-body-sm">--</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase tracking-wider">Processing</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="material-symbols-outlined text-outline cursor-not-allowed opacity-50 p-1 rounded">download</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">stop_circle</button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-red-600">picture_as_pdf</span>
                                            <span class="font-body-md text-body-md">Promotion_Eligibility_Final</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm">Promotion</td>
                                    <td class="px-6 py-4 text-body-sm text-outline">Oct 11, 2023, 05:30 PM</td>
                                    <td class="px-6 py-4 text-body-sm">1.1 MB</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                            <button
                                                class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div
                        class="p-4 border-t border-outline-variant bg-surface-container-low flex justify-between items-center">
                        <span class="text-body-sm text-outline">Showing 4 of 128 reports</span>
                        <div class="flex gap-1">
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-outline hover:bg-surface-container transition-colors"><span
                                    class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-label-md text-label-md">1</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container transition-colors font-label-md text-label-md">2</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container transition-colors font-label-md text-label-md">3</button>
                            <button
                                class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-outline hover:bg-surface-container transition-colors"><span
                                    class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('components.modal')
@endsection
