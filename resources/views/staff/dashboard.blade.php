@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Staff Dashboard</h2>
            <p class="font-body-md text-on-surface-variant">Welcome back, Dr. Julian Sterling. Here is your
                institutional overview for today.</p>
        </div>
        <!-- Bento Grid Layout -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
            <!-- Profile Summary Card -->
            <div
                class="md:col-span-8 bg-surface-container-lowest card-shadow rounded-xl p-6 flex flex-col md:flex-row gap-6 items-start md:items-center">
                <div class="relative">
                    <img alt="Staff Portrait" class="w-24 h-24 rounded-full border-4 border-primary-fixed object-cover"
                        data-alt="A close-up portrait of a middle-aged academic professional in a bright, modern university setting. The individual has grey-speckled hair, is wearing professional spectacles, and a crisp blue shirt. The background consists of modern library shelving and large glass windows overlooking a green campus courtyard under a clear afternoon sun."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBhC4gN7sG1dWaOEx2vZ9onxOAAP1WV9jcEURn6O0pELalR5c0H3Db_neazCa5QPtqdyO0BcmZbU7nb-peDRK1XVdeqpzvgAsBsjMnOeFlwgS5ORw1SjsOjgXfvYwrDKr0LKBGFYYn5Am3zFak0bmW4Xswba7GJ_RFrS6gGw8nRGN2JW1qEhbq--v3OTV5YesdICB0kYzpnmhtg6VywQHL_aBExEvjVGbvJ_WaNp0SQ_9K4iksLDCwjSSqrk1tWbc_Kwl8TDvseyWA">
                    <div
                        class="absolute bottom-0 right-0 bg-green-500 h-6 w-6 rounded-full border-4 border-surface-container-lowest">
                    </div>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h3 class="font-headline-md text-headline-md text-on-surface">Dr. Julian Sterling</h3>
                            <p class="font-body-md text-primary font-semibold">Senior Lecturer &amp; Department
                                Lead
                            </p>
                        </div>
                        <span
                            class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-label-sm font-label-sm">Faculty
                            of Humanities</span>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                        <div>
                            <p class="text-label-sm font-label-sm text-on-surface-variant">STAFF ID</p>
                            <p class="font-body-sm font-bold">UNIV-88291</p>
                        </div>
                        <div>
                            <p class="text-label-sm font-label-sm text-on-surface-variant">JOINED</p>
                            <p class="font-body-sm font-bold">Sep 12, 2018</p>
                        </div>
                        <div>
                            <p class="text-label-sm font-label-sm text-on-surface-variant">CONTRACT</p>
                            <p class="font-body-sm font-bold">Tenured</p>
                        </div>
                        <div>
                            <p class="text-label-sm font-label-sm text-on-surface-variant">NEXT REVIEW</p>
                            <p class="font-body-sm font-bold text-secondary">Jan 15, 2024</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Appraisal Status -->
            <div class="md:col-span-4 bg-surface-container-lowest card-shadow rounded-xl p-6 border-l-4 border-tertiary">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="font-label-md text-label-md text-on-surface uppercase tracking-wider">Annual
                        Appraisal Cycle</h4>
                    <span class="material-symbols-outlined text-tertiary" data-icon="update">update</span>
                </div>
                <div class="space-y-4">
                    <div class="flex justify-between items-end">
                        <span class="font-headline-lg text-headline-lg">75%</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Step 3 of 4
                            Complete</span>
                    </div>
                    <div class="w-full bg-surface-container-highest rounded-full h-3 overflow-hidden">
                        <div class="bg-tertiary h-full rounded-full" style="width: 75%"></div>
                    </div>
                    <p class="text-body-sm text-on-surface-variant italic">Next task: Supervisor review session
                        scheduled for Friday.</p>
                    <button
                        class="w-full py-2 border border-outline text-primary rounded-lg font-label-md text-label-md hover:bg-surface-container-low transition-colors">View
                        Timeline</button>
                </div>
            </div>
            <!-- Leave Balance -->
            <div class="md:col-span-12 grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div class="bg-surface-container-lowest card-shadow rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-primary-container text-on-primary-container p-3 rounded-full">
                        <span class="material-symbols-outlined" data-icon="beach_access">beach_access</span>
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Vacation Leave</p>
                        <h4 class="font-headline-md text-headline-md">14 <span
                                class="text-body-sm font-normal text-on-surface-variant">Days Left</span></h4>
                    </div>
                </div>
                <div class="bg-surface-container-lowest card-shadow rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-secondary text-on-secondary p-3 rounded-full">
                        <span class="material-symbols-outlined" data-icon="medical_services">medical_services</span>
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Sick Leave</p>
                        <h4 class="font-headline-md text-headline-md">08 <span
                                class="text-body-sm font-normal text-on-surface-variant">Days Left</span></h4>
                    </div>
                </div>
                <div class="bg-surface-container-lowest card-shadow rounded-xl p-5 flex items-center gap-4">
                    <div class="bg-tertiary-container text-on-tertiary-container p-3 rounded-full">
                        <span class="material-symbols-outlined" data-icon="person_pitted">person_filled</span>
                    </div>
                    <div>
                        <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Personal Leave</p>
                        <h4 class="font-headline-md text-headline-md">03 <span
                                class="text-body-sm font-normal text-on-surface-variant">Days Left</span></h4>
                    </div>
                </div>
            </div>
            <!-- Pending Requests Table -->
            <div class="md:col-span-8 bg-surface-container-lowest card-shadow rounded-xl flex flex-col">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h4 class="font-headline-sm text-headline-sm text-primary">Pending Requests</h4>
                    <button class="text-primary font-label-md text-label-md hover:underline">View All</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface-container-low text-on-surface-variant">
                            <tr>
                                <th class="px-6 py-4 font-label-md text-label-md">Request Type</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Date Filed</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold">Vacation Leave (3 Days)</td>
                                <td class="px-6 py-4 font-body-sm">Oct 24, 2023</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 rounded-full text-[12px] font-bold">Pending
                                        Approval</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors"
                                        data-icon="visibility">visibility</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold">Equipment Clearance</td>
                                <td class="px-6 py-4 font-body-sm">Oct 22, 2023</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-[12px] font-bold">Under
                                        Review</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors"
                                        data-icon="visibility">visibility</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4 font-body-sm font-semibold">Contract Renewal Docs</td>
                                <td class="px-6 py-4 font-body-sm">Oct 18, 2023</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-error-container text-on-error-container px-3 py-1 rounded-full text-[12px] font-bold">Requires
                                        Action</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant hover:text-primary transition-colors"
                                        data-icon="edit">edit</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Quick Links & Actions -->
            <div class="md:col-span-4 space-y-gutter">
                <!-- Quick Links Card -->
                <div class="bg-surface-container-lowest card-shadow rounded-xl p-6">
                    <h4 class="font-headline-sm text-headline-sm text-primary mb-4">Quick Links</h4>
                    <div class="flex flex-col gap-3">
                        <button
                            class="flex items-center justify-between p-4 rounded-xl border border-outline-variant hover:bg-primary-container hover:text-on-primary-container group transition-all duration-200">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                                <span class="font-label-md">Payslip Access</span>
                            </div>
                            <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform"
                                data-icon="chevron_right">chevron_right</span>
                        </button>
                        <button
                            class="flex items-center justify-between p-4 rounded-xl border border-outline-variant hover:bg-primary-container hover:text-on-primary-container group transition-all duration-200">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined" data-icon="family_history">family_history</span>
                                <span class="font-label-md">Ward Registration</span>
                            </div>
                            <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform"
                                data-icon="chevron_right">chevron_right</span>
                        </button>
                        <button
                            class="flex items-center justify-between p-4 rounded-xl border border-outline-variant hover:bg-primary-container hover:text-on-primary-container group transition-all duration-200">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined" data-icon="verified_user">verified_user</span>
                                <span class="font-label-md">Clearance Status</span>
                            </div>
                            <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform"
                                data-icon="chevron_right">chevron_right</span>
                        </button>
                    </div>
                </div>
                <!-- Contract & Promotion Status Card -->
                <div class="bg-primary text-on-primary card-shadow rounded-xl p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-headline-sm text-headline-sm">Tenure Status</h4>
                            <p class="text-primary-fixed text-body-sm">Promotion Cycle 2024</p>
                        </div>
                        <span class="material-symbols-outlined text-tertiary-fixed" data-icon="workspace_premium"
                            style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                    </div>
                    <div class="bg-white/10 p-4 rounded-lg mb-4">
                        <p class="text-label-sm font-label-sm opacity-80 uppercase">Current Grade</p>
                        <p class="font-headline-md text-headline-md">Grade 14 - Step 5</p>
                    </div>
                    <div class="flex justify-between items-center text-label-sm font-label-sm">
                        <span class="flex items-center gap-1"><span class="material-symbols-outlined text-[16px]"
                                data-icon="calendar_month">calendar_month</span> Review: 24 Jan</span>
                        <span class="text-tertiary-fixed">Eligibility Confirmed</span>
                    </div>
                </div>
            </div>
            <!-- Announcements Feed -->
            <div class="md:col-span-12 bg-surface-container-lowest card-shadow rounded-xl p-6 mb-gutter">
                <div class="flex items-center gap-2 mb-6">
                    <span class="material-symbols-outlined text-secondary" data-icon="campaign">campaign</span>
                    <h4 class="font-headline-sm text-headline-sm text-on-surface">Circulars and Announcements</h4>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="border-l-4 border-primary-container pl-4">
                        <p class="text-label-sm font-label-sm text-on-surface-variant">2 hours ago</p>
                        <p class="font-body-md font-bold mt-1">Campus-wide Network Maintenance</p>
                        <p class="text-body-sm text-on-surface-variant line-clamp-2">The university IT services
                            will be conducting routine maintenance this Saturday from 02:00 to 06:00 AM.</p>
                        <a class="text-primary font-label-sm text-label-sm mt-2 inline-block" href="#">Read
                            More</a>
                    </div>
                    <div class="border-l-4 border-secondary-container pl-4">
                        <p class="text-label-sm font-label-sm text-on-surface-variant">Yesterday</p>
                        <p class="font-body-md font-bold mt-1">New Health Insurance Portal Live</p>
                        <p class="text-body-sm text-on-surface-variant line-clamp-2">Staff members can now update
                            their dependents through the new health insurance dashboard found in HR links.</p>
                        <a class="text-primary font-label-sm text-label-sm mt-2 inline-block" href="#">Read
                            More</a>
                    </div>
                    <div class="border-l-4 border-tertiary-container pl-4">
                        <p class="text-label-sm font-label-sm text-on-surface-variant">Oct 25, 2023</p>
                        <p class="font-body-md font-bold mt-1">Staff Awards Ceremony RSVP</p>
                        <p class="text-body-sm text-on-surface-variant line-clamp-2">Please confirm your attendance
                            for the upcoming Annual Staff Excellence Awards by the end of this week.</p>
                        <a class="text-primary font-label-sm text-label-sm mt-2 inline-block" href="#">Read
                            More</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
