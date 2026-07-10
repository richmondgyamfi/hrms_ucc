@extends('layouts.app')

@section('title', 'Ward Registration List')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 pt-24 px-margin-desktop pb-12 max-w-[1440px] mx-auto"> --}}
        <!-- Hero / Header Section -->
        <div class="mb-10">
            <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Service Request Center</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Access campus support, procurement, and
                administrative assistance from a single portal.</p>
        </div>
        <!-- Service Catalog: Bento Grid Pattern -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-gutter mb-12">
            <!-- Main Featured Category -->
            <button
                class="md:col-span-8 group relative overflow-hidden bg-white p-8 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:-translate-y-1"
                onclick="openModal('IT Support')">
                <div class="relative z-10">
                    <div class="bg-primary/10 text-primary w-14 h-14 rounded-lg flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-3xl" data-icon="computer">computer</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-primary mb-2">IT Support</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant max-w-md">Software installations,
                        hardware repairs, network access, and cybersecurity assistance.</p>
                    <div
                        class="mt-8 flex items-center text-primary font-label-md text-label-md group-hover:gap-2 transition-all">
                        Generate Ticket <span class="material-symbols-outlined ml-1"
                            data-icon="arrow_forward">arrow_forward</span>
                    </div>
                </div>
                <div class="absolute right-0 bottom-0 opacity-10 group-hover:scale-110 transition-transform duration-700">
                    <span class="material-symbols-outlined text-[180px]" data-icon="terminal">terminal</span>
                </div>
            </button>
            <!-- Secondary Category -->
            <button
                class="md:col-span-4 group bg-surface-container-highest/30 p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:bg-primary hover:text-on-primary"
                onclick="openModal('Procurement')">
                <div
                    class="bg-white/50 group-hover:bg-on-primary/20 w-12 h-12 rounded-lg flex items-center justify-center mb-4 transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="shopping_cart">shopping_cart</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm mb-2">Procurement</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-primary/80">Supplies,
                    equipment requisitions, and vendor management.</p>
            </button>
            <!-- Bottom Row Categories -->
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('Maintenance')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="build">build</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Maintenance</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Facilities, repairs, cleaning, and utility
                    issues.</p>
            </button>
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('HR Services')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="groups">groups</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">HR Services</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Benefits, payroll queries, and training
                    requests.</p>
            </button>
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('Administrative')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="description">description</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Administrative</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Room bookings, travel coordination, and
                    documentation.</p>
            </button>
        </section>
        <!-- Active Tickets Section -->
        <section>
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-headline-md text-headline-md text-primary">My Active Tickets</h3>
                <div class="flex gap-2">
                    <button
                        class="px-4 py-2 bg-surface-container rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high transition-colors">All
                        Tickets</button>
                    <button
                        class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-sm">Filter</button>
                </div>
            </div>
            <div class="bg-white rounded-xl card-shadow border border-outline-variant overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Ticket ID</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Request Type</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Status</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Priority</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Last Updated</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        <!-- Ticket Row 1 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-9421</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="computer">computer</span>
                                    <span class="font-body-md text-body-md text-on-surface">Software Upgrade (Adobe
                                        Suite)</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-[12px] font-bold uppercase">In
                                    Progress</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="flex items-center gap-1 font-label-md text-label-md text-secondary">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_3"
                                        style="font-variation-settings: 'FILL' 1;">stat_3</span>
                                    Critical
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">2 hours ago</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                        <!-- Ticket Row 2 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-8854</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="shopping_cart">shopping_cart</span>
                                    <span class="font-body-md text-body-md text-on-surface">New Lab Monitor (Dell
                                        27")</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-[12px] font-bold uppercase">Assigned</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_2">stat_2</span>
                                    Medium
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Yesterday</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                        <!-- Ticket Row 3 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-8320</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="build">build</span>
                                    <span class="font-body-md text-body-md text-on-surface">HVAC Filter
                                        Replacement</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-[12px] font-bold uppercase">Submitted</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_1">stat_1</span>
                                    Low
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Aug 14, 2023</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-surface-container-low px-6 py-4 flex items-center justify-between">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Showing 3 of 12 active requests</p>
                    <div class="flex gap-4">
                        <button
                            class="material-symbols-outlined p-2 hover:bg-surface-container-high rounded-lg transition-colors"
                            data-icon="chevron_left">chevron_left</button>
                        <button
                            class="material-symbols-outlined p-2 hover:bg-surface-container-high rounded-lg transition-colors"
                            data-icon="chevron_right">chevron_right</button>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('components.modal');
@endsection
