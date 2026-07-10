@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Wrapper -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 flex-grow flex flex-col min-h-screen"> --}}
        <!-- Content Canvas -->
        <div class="p-margin-desktop space-y-gutter max-w-max-width mx-auto w-full">
            <!-- Dashboard Stats & Budget Section (Bento Grid Style) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Department Budget Status Card -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant bento-card">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">Department Budget Status</h3>
                            <p class="text-on-surface-variant font-body-sm">Fiscal Year 2023-24 • Computer Science</p>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-on-surface-variant font-label-sm block uppercase tracking-wider">Remaining</span>
                            <span class="font-headline-md text-headline-md text-tertiary">$142,500.00</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between text-label-md">
                            <span class="text-on-surface-variant">Utilization: 72%</span>
                            <span class="text-on-surface-variant">Allocated: $500,000.00</span>
                        </div>
                        <div class="w-full h-4 bg-surface-container-high rounded-full overflow-hidden">
                            <div class="h-full bg-primary-container w-[72%] relative transition-all duration-1000 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-white/10"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 pt-2">
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Travel</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$45k</p>
                            </div>
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Research</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$210k</p>
                            </div>
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Equipment</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$102k</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Quick Actions / Snapshot Card -->
                <div class="bg-primary text-on-primary rounded-xl p-6 shadow-md bento-card flex flex-col justify-between">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm mb-2">Review Summary</h3>
                        <p class="text-primary-fixed-dim font-body-sm opacity-80">You have 14 claims awaiting your
                            final approval this week.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-lg">
                            <span class="font-label-md">Urgent Reviews</span>
                            <span
                                class="bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded text-xs font-bold">3</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-lg">
                            <span class="font-label-md">Avg. Response Time</span>
                            <span class="font-bold">1.2 Days</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 bg-tertiary-fixed text-on-tertiary-fixed rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-tertiary-fixed-dim transition-colors mt-4">
                        <span class="material-symbols-outlined">speed</span>
                        Batch Approve
                    </button>
                </div>
            </div>
            <!-- Pending Reviews Table Section -->
            <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <div
                    class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-headline-md text-headline-md text-primary">Pending Reviews</h3>
                        <p class="text-on-surface-variant font-body-sm">Process reimbursements for faculty and staff
                            members.</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-sm">filter_list</span>
                            Filter
                        </button>
                        <button
                            class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-sm">download</span>
                            Export
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Applicant
                                    Name</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Claim Title
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Submission
                                    Date</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Total Amount
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- Row 1 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs">
                                            AS</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Dr. Aris Thorne</p>
                                            <p class="text-xs text-on-surface-variant">Senior Researcher</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">IEEE Conference Travel - Tokyo
                                    </p>
                                    <p class="text-xs text-on-surface-variant">Grant #4402-A</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 12, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$2,450.00</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs">
                                            JL</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Janet Lin</p>
                                            <p class="text-xs text-on-surface-variant">Lab Coordinator</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Quarterly Lab Consumables</p>
                                    <p class="text-xs text-on-surface-variant">Chemistry Supplies</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 14, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$892.45</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-bold text-xs">
                                            RK</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Prof. Robert King</p>
                                            <p class="text-xs text-on-surface-variant">Associate Professor</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Journal Publication Fees</p>
                                    <p class="text-xs text-on-surface-variant">Nature Communications</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 15, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$3,200.00</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 4 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-outline-variant text-on-surface flex items-center justify-center font-bold text-xs">
                                            SM</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Sarah Miller</p>
                                            <p class="text-xs text-on-surface-variant">Admin Assistant</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Departmental Retreat Catering
                                    </p>
                                    <p class="text-xs text-on-surface-variant">Staff Welfare</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 15, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$415.50</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-surface-container-low flex items-center justify-between">
                    <p class="font-label-sm text-on-surface-variant">Showing 4 of 14 pending claims</p>
                    <div class="flex gap-2">
                        <button
                            class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container transition-colors disabled:opacity-50"
                            disabled="">Previous</button>
                        <button
                            class="px-3 py-1 bg-primary text-on-primary rounded hover:opacity-90 transition-opacity">Next</button>
                    </div>
                </div>
            </div>
            <!-- Contextual Information / Guidelines -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter pb-margin-desktop">
                <div class="bg-surface-container rounded-xl p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <h4 class="font-label-md text-primary uppercase">Approval Guidelines</h4>
                    </div>
                    <ul class="space-y-2 text-body-sm text-on-surface-variant">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            All travel claims must include boarding passes or digital equivalents.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            Purchases over $5,000 require secondary approval from the Dean's office.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            Disapproved claims must have a mandatory explanatory note attached.
                        </li>
                    </ul>
                </div>
                <div
                    class="bg-white rounded-xl p-6 border border-outline-variant flex flex-col items-center justify-center text-center space-y-4">
                    <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-3xl">verified_user</span>
                    </div>
                    <div>
                        <h4 class="font-headline-sm text-primary">Secure Authentication</h4>
                        <p class="text-body-sm text-on-surface-variant px-4">All approvals are timestamped and
                            cryptographically signed for audit trails.</p>
                    </div>
                    <a class="text-primary font-label-md hover:underline" href="#">View Security Protocols</a>
                </div>
            </div>
        </div>
    </main>
@endsection
