@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <!-- Top Navigation Bar -->
        <header
            class="flex justify-between items-center w-full h-16 px-gutter bg-surface-container-lowest dark:bg-surface-container border-b border-outline-variant dark:border-outline sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Workflow Manager</h2>
                <div class="h-8 w-[1px] bg-outline-variant hidden md:block"></div>
                <div class="relative hidden lg:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container dark:bg-surface-container-high rounded-full border-none focus:ring-2 focus:ring-tertiary-container w-64 text-body-sm text-on-surface"
                        placeholder="Search rankings or approvers..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">account_circle</span>
                </button>
            </div>
        </header>
        <!-- Content Canvas -->
        <div class="p-gutter max-w-[1440px] mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-2">
                        <span>Workflows</span>
                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                        <span class="text-primary font-bold">Approver Assignment</span>
                    </nav>
                    <h3 class="font-headline-lg text-headline-lg text-primary">Workflow &amp; Approver Assignment</h3>
                    <p class="text-body-md text-on-surface-variant mt-1">Define special oversight rules for academic
                        promotions and leave workflows.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="px-4 py-2 border border-primary text-primary dark:border-primary-fixed dark:text-primary-fixed rounded-xl font-label-md hover:bg-primary/5 dark:hover:bg-primary-fixed/10 transition-soft flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">history</span> Restore Defaults
                    </button>
                    <button
                        class="px-6 py-2 bg-primary text-on-primary rounded-xl font-label-md shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-soft flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">save</span> Save Workflow
                    </button>
                </div>
            </div>
            <!-- Module Selection & Grid Layout -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Tabs Module -->
                <div
                    class="col-span-12 bg-surface-container-lowest dark:bg-surface-container rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-1 overflow-x-auto">
                    <div class="flex items-center gap-1 min-w-max">
                        <button
                            class="px-6 py-3 rounded-lg bg-primary-container dark:bg-primary text-on-primary-container dark:text-on-primary font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">upgrade</span> Promotion
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">event_busy</span> Leave
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">contract</span> Contract Renewal
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">school</span> Study Leave
                        </button>
                    </div>
                </div>
                <!-- Assignment Grid -->
                <div class="col-span-12 lg:col-span-9">
                    <div
                        class="bg-surface-container-lowest dark:bg-surface-container rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] overflow-hidden ">
                        <div
                            class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low/30 dark:bg-black">
                            <h4 class="font-headline-sm text-headline-sm text-primary">Assignment Grid</h4>
                            <button class="text-primary font-label-md flex items-center gap-1 hover:underline">
                                <span class="material-symbols-outlined text-lg">ios_share</span> Export Map
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low/50 dark:bg-black">
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant dark:text-white">
                                            Academic Rank
                                        </th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant dark:text-white">
                                            Primary Approver
                                        </th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant dark:text-white">
                                            Special Approver
                                        </th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant dark:text-white">
                                            Review Logic
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <!-- Professor -->
                                    <tr
                                        class="group hover:bg-surface-container-high dark:hover:bg-surface-container-high dark:hover:text-on-surface transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-tertiary-container/20 flex items-center justify-center text-tertiary">
                                                    <span class="material-symbols-outlined text-lg">star</span>
                                                </div>
                                                <span
                                                    class="font-semibold text-on-surface group-hover:!text-black dark:group-hover:!text-black">
                                                    Professor
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant group-hover:text-on-surface">
                                                Dean of Faculty</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-surface-container-lowest dark:bg-surface-container text-on-surface cursor-pointer transition-soft">
                                                    <option>Vice-Chancellor</option>
                                                    <option>Registrar</option>
                                                    <option>DVC Academic</option>
                                                    <option>Deputy Registrar</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none group-focus-within:rotate-180 transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input checked="" class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-primary font-bold">Mandatory</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Associate Professor -->
                                    <tr
                                        class="group hover:bg-surface-container-high dark:hover:bg-surface-container-high dark:hover:text-on-surface transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
                                                    <span class="material-symbols-outlined text-lg">workspace_premium</span>
                                                </div>
                                                <span
                                                    class="font-semibold text-on-surface group-hover:text-black dark:group-hover:text-white">Associate
                                                    Professor</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant group-hover:text-on-surface">
                                                Dean of Faculty</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-surface-container-lowest dark:bg-surface-container text-on-surface cursor-pointer transition-soft">
                                                    <option>Registrar</option>
                                                    <option>Vice-Chancellor</option>
                                                    <option>DVC Academic</option>
                                                    <option>Council Secretary</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span
                                                    class="text-label-sm text-on-surface-variant group-hover:text-black dark:group-hover:text-white">Escalation
                                                    Only</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Senior Lecturer -->
                                    <tr
                                        class="group hover:bg-surface-container-high dark:hover:bg-surface-container-high dark:hover:text-on-surface transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-secondary-container/10 flex items-center justify-center text-secondary">
                                                    <span class="material-symbols-outlined text-lg">school</span>
                                                </div>
                                                <span
                                                    class="font-semibold text-on-surface group-hover:text-black dark:group-hover:text-white">Senior
                                                    Lecturer</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div
                                                class="text-body-sm text-on-surface-variant group-hover:text-black dark:group-hover:text-white">
                                                Head of Department</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-surface-container-lowest dark:bg-surface-container text-on-surface cursor-pointer transition-soft">
                                                    <option>Dean of Faculty</option>
                                                    <option>Assistant Registrar</option>
                                                    <option>HR Manager</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input checked="" class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-primary font-bold">Mandatory</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Lecturer -->
                                    <tr
                                        class="group hover:bg-surface-container-high dark:hover:bg-surface-container-high dark:hover:text-on-surface transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant">
                                                    <span class="material-symbols-outlined text-lg">person</span>
                                                </div>
                                                <span
                                                    class="font-semibold text-on-surface group-hover:text-black dark:group-hover:text-white">Lecturer</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div
                                                class="text-body-sm text-on-surface-variant group-hover:text-black dark:group-hover:text-white">
                                                Head of Department</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-surface-container-lowest dark:bg-surface-container text-on-surface cursor-pointer transition-soft">
                                                    <option>No Special Approver</option>
                                                    <option>Dean of Faculty</option>
                                                    <option>Deputy Registrar</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label
                                                    class="relative inline-flex items-center cursor-pointer opacity-50 cursor-not-allowed">
                                                    <input class="sr-only peer" disabled="" type="checkbox" />
                                                    <div class="w-11 h-6 bg-surface-container-highest rounded-full peer">
                                                    </div>
                                                </label>
                                                <span
                                                    class="text-label-sm text-surface-dim group-hover:text-black dark:group-hover:text-white">N/A</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Info Panel / Quick Actions -->
                <div class="col-span-12 lg:col-span-3 space-y-gutter">
                    <!-- Statistics Card -->
                    <div
                        class="bg-surface-container-lowest dark:bg-surface-container rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-6 border-l-4 border-tertiary">
                        <h5 class="text-label-md text-tertiary mb-4 uppercase tracking-wider">Workflow Health</h5>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-body-sm text-on-surface-variant">Total Ranks Defined</span>
                                <span class="font-bold text-primary">12</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-body-sm text-on-surface-variant">Special Overrides</span>
                                <span class="font-bold text-secondary">5</span>
                            </div>
                            <div class="w-full bg-surface-container rounded-full h-2 mt-2">
                                <div class="bg-primary h-2 rounded-full" style="width: 42%"></div>
                            </div>
                            <p class="text-[11px] text-on-surface-variant italic leading-tight">42% of promotions
                                currently require Vice-Chancellor level final review.</p>
                        </div>
                    </div>
                    <!-- Officer Search Picker -->
                    <div
                        class="bg-surface-container-lowest dark:bg-surface-container rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-6">
                        <h5 class="font-label-md text-label-md text-primary mb-4">Quick Officer Lookup</h5>
                        <div class="relative mb-4">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-lg">search</span>
                            <input
                                class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg text-body-sm bg-surface-container-lowest dark:bg-surface-container text-on-surface focus:ring-2 focus:ring-primary-container"
                                placeholder="Search officers..." type="text" />
                        </div>
                        <div class="space-y-3">
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-bold text-xs">
                                    VC</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Prof. Arthur Wells</p>
                                    <p class="text-[10px] text-on-surface-variant">Vice-Chancellor</p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-tertiary-fixed text-tertiary flex items-center justify-center font-bold text-xs">
                                    RG</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Dr. Sarah Thompson</p>
                                    <p class="text-[10px] text-on-surface-variant">University Registrar</p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-secondary-fixed text-secondary flex items-center justify-center font-bold text-xs">
                                    DV</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Prof. Michael Chen</p>
                                    <p class="text-[10px] text-on-surface-variant">DVC Academic Affairs</p>
                                </div>
                            </div>
                        </div>
                        <button
                            class="w-full mt-4 py-2 text-center text-primary border border-primary/20 rounded-lg text-label-sm hover:bg-primary/5 transition-soft">
                            View Full Directory
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sticky Footer for Actions on Mobile -->
        <div
            class="fixed bottom-0 right-0 left-64 md:hidden bg-surface-container-lowest dark:bg-surface-container border-t border-outline-variant p-4 flex gap-3 shadow-lg z-50">
            <button class="flex-1 py-2 border border-primary text-primary rounded-lg font-label-md">Restore</button>
            <button class="flex-1 py-2 bg-primary text-on-primary rounded-lg font-label-md">Save Changes</button>
        </div>
    </main>
@endsection
