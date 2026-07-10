@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 pt-20 p-margin-desktop"> --}}
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">Leave Approval Dashboard</h1>
                    <p class="text-body-md text-on-surface-variant">Review and manage leave requests for the Faculty of
                        Sciences.</p>
                </div>
                <div class="flex gap-3"><button
                        class="px-4 py-2 border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary-fixed transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        Request Leave for Staff
                    </button>
                    <button
                        class="px-4 py-2 border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary-fixed transition-colors">
                        Policy Documents
                    </button>
                    <button
                        class="px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]" data-icon="download">download</span>
                        Export Report
                    </button>
                </div>
            </div>
            <!-- Metrics Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Card 1 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-primary-fixed rounded-full">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="pending_actions">pending_actions</span>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Pending Requests</p>
                        <h3 class="text-headline-md font-bold text-primary">12</h3>
                        <p class="text-[12px] text-secondary font-medium">4 Urgent Needs</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-tertiary-fixed rounded-full">
                        <span class="material-symbols-outlined text-tertiary" data-icon="groups">groups</span>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Staff on Leave Today
                        </p>
                        <h3 class="text-headline-md font-bold text-primary">08</h3>
                        <p class="text-[12px] text-outline font-medium">Out of 45 Total Staff</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-surface-container-high rounded-full">
                        <span class="material-symbols-outlined text-on-surface-variant"
                            data-icon="pie_chart">pie_chart</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Leave Utilization</p>
                        <div class="flex items-center gap-2">
                            <h3 class="text-headline-md font-bold text-primary">18%</h3>
                            <div class="flex-1 h-2 bg-surface-container-low rounded-full overflow-hidden">
                                <div class="bg-primary h-full w-[18%]"></div>
                            </div>
                        </div>
                        <p class="text-[12px] text-on-surface-variant font-medium">Within healthy threshold</p>
                    </div>
                </div>
            </div>
            <!-- Main Dashboard Layout -->
            <div class="grid grid-cols-12 gap-6">
                <!-- Left Column: Approval Queue -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <div
                        class="bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Approval Queue</h2>
                            <div class="flex gap-2">
                                <button
                                    class="p-2 text-on-surface-variant hover:bg-surface-container-highest rounded transition-colors">
                                    <span class="material-symbols-outlined">filter_list</span>
                                </button>
                                <button
                                    class="p-2 text-on-surface-variant hover:bg-surface-container-highest rounded transition-colors">
                                    <span class="material-symbols-outlined">sort</span>
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Staff
                                            Member</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Leave
                                            Type</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Duration</th>
                                        <th
                                            class="px-6 py-3 font-label-md text-label-md text-on-surface-variant text-center">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <!-- Row 1 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
                                                    AJ</div>
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Dr. Alicia
                                                        Jones</p>
                                                    <p class="text-[12px] text-on-surface-variant">Chemistry Dept.</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-surface-container-high text-on-surface rounded text-[12px] font-medium border border-outline-variant">Study
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 12 - Oct 15</p>
                                            <p class="text-[12px] text-on-surface-variant">4 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openApprovalModal('Dr. Alicia Jones')" title="Approve">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openRejectionModal('Dr. Alicia Jones')" title="Reject">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Row 2 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold">
                                                    MR</div>
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Mark
                                                        Richardson</p>
                                                    <p class="text-[12px] text-on-surface-variant">Lab Services</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-error-container text-on-error-container rounded text-[12px] font-medium border border-error/20">Sick
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 10 - Oct 11</p>
                                            <p class="text-[12px] text-on-surface-variant">2 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openApprovalModal('Mark Richardson')">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openRejectionModal('Mark Richardson')">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Row 3 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img class="h-10 w-10 rounded-full object-cover"
                                                    data-alt="A smiling middle-aged professor with glasses, professional portrait, soft academic office background, high detail."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5OQwfCRkjb5jI7JdS33pc1XzMt-0jE9lQaGhehItQ1JgbuvdTlrDKxtfmEz2uiJMYYbtgyW5bZ-dsAoscZSgtphsyirbNZS4SUhOsVI9tWfQMxmyL1zbol_EMnOdqPtxjkMAl2xKczRlf9EfYqzr7wwhDqUISRT4EIfNJl2UW_I_FNVryevv7-mp7Sd2DfI7eBlprHA5U0M8yzDKRALtNMaRNFrhBLXQ6NmIJ6-DLJ4dms_RFKOAncYtbZHWzHNcB66OnPNecFWs">
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Prof. Sarah
                                                        Miller</p>
                                                    <p class="text-[12px] text-on-surface-variant">Biology Dept.</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed rounded text-[12px] font-medium border border-tertiary/20">Annual
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 15 - Oct 25</p>
                                            <p class="text-[12px] text-on-surface-variant">10 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openApprovalModal('Prof. Sarah Miller')">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openRejectionModal('Prof. Sarah Miller')">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between">
                            <span class="text-label-sm text-on-surface-variant">Showing 3 of 12 requests</span>
                            <div class="flex gap-2">
                                <button
                                    class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-label-sm">Previous</button>
                                <button
                                    class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-label-sm">Next</button>
                            </div>
                        </div>
                    </div>
                    <!-- Department Interaction Card -->
                    <div
                        class="bg-primary text-on-primary p-8 rounded-xl card-shadow flex items-center justify-between relative overflow-hidden">
                        <div class="z-10 relative">
                            <h2 class="text-headline-md font-bold mb-2">Operational Note</h2>
                            <p class="text-body-md opacity-90 max-w-md">Upcoming University Convocation on Oct 20th.
                                Please minimize leave approvals for the administrative team during this week.</p>
                        </div>
                        <span class="material-symbols-outlined text-[120px] opacity-10 absolute -right-4 -bottom-4"
                            style="font-variation-settings: 'FILL' 1;">campaign</span>
                        <button
                            class="z-10 px-6 py-3 bg-on-primary text-primary font-bold rounded-lg hover:bg-opacity-90 transition-all">Update
                            Notice</button>
                    </div>
                </div>
                <!-- Right Column: Capacity Overview -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <div class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Team Capacity</h2>
                        <p class="text-label-sm text-on-surface-variant mb-6 uppercase tracking-wider">Current Schedule
                            - Oct 2023</p>
                        <div class="space-y-4">
                            <!-- Capacity Bar -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-body-sm">
                                    <span class="">Mon, Oct 10</span>
                                    <span class="font-bold text-secondary">82% Capacity</span>
                                </div>
                                <div class="h-4 w-full bg-surface-container-low rounded-full overflow-hidden flex">
                                    <div class="bg-primary h-full w-[82%]"></div>
                                    <div class="bg-secondary/20 h-full w-[18%]"></div>
                                </div>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <div class="flex items-center gap-1">
                                        <div class="w-2 h-2 rounded-full bg-primary"></div>
                                        <span class="text-[10px] text-on-surface-variant">Active (37)</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <div class="w-2 h-2 rounded-full bg-secondary/40"></div>
                                        <span class="text-[10px] text-on-surface-variant">On Leave (8)</span>
                                    </div>
                                </div>
                            </div>
                            <hr class="border-outline-variant">
                            <!-- Mini Calendar Widget -->
                            <div class="pt-2">
                                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                                    <span class="text-[10px] font-bold text-outline uppercase">S</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">M</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">T</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">W</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">T</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">F</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">S</span>
                                </div>
                                <div class="grid grid-cols-7 gap-2">
                                    <!-- Mock calendar days -->
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        1</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        2</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        3</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        4</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        5</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        6</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        7</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        8</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        9</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-primary text-on-primary font-bold">
                                        10</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        11</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        12</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        13</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        14</div>
                                    <div class="aspect-square flex items-center justify-center rounded text-body-sm">15
                                    </div>
                                    <div class="aspect-square flex items-center justify-center rounded text-body-sm">16
                                    </div>
                                </div>
                            </div>
                            <hr class="border-outline-variant">
                            <!-- Staff On Leave List -->
                            <div class="pt-2">
                                <h4 class="text-label-md font-bold mb-3 text-primary">On Leave Today</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="h-6 w-6 rounded-full bg-outline-variant text-[10px] flex items-center justify-center">
                                                TB</div>
                                            <span class="text-body-sm">Thomas Brown</span>
                                        </div>
                                        <span
                                            class="text-[10px] text-secondary font-bold px-2 py-0.5 bg-secondary-fixed rounded">SICK</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="h-6 w-6 rounded-full bg-outline-variant text-[10px] flex items-center justify-center">
                                                KL</div>
                                            <span class="text-body-sm">Karen Lee</span>
                                        </div>
                                        <span
                                            class="text-[10px] text-tertiary font-bold px-2 py-0.5 bg-tertiary-fixed rounded">ANNUAL</span>
                                    </div>
                                    <button
                                        class="w-full py-2 text-primary font-label-md text-label-md hover:underline decoration-2">View
                                        Full Roster</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Support -->
                    <div class="bg-surface-container-low p-6 rounded-xl border border-dashed border-outline">
                        <h4 class="text-label-md font-bold text-on-surface mb-2">Need HR Assistance?</h4>
                        <p class="text-body-sm text-on-surface-variant mb-4">Contact your department HR partner for
                            complex leave policy questions.</p>
                        <a class="flex items-center gap-2 text-primary font-bold text-label-md" href="#">
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                            Email HR Partner
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    @include('components.modal')

@endsection
