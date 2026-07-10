@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="lg:ml-64 pt-24 px-4 md:px-margin-desktop pb-12"> --}}
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Staff Contract Renewal</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">Submit and track your academic tenure
                        extension application.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2 border border-outline text-primary rounded-xl font-label-md text-label-md hover:bg-surface-container transition-all">Save
                        Draft</button>
                    <button
                        class="px-6 py-2 bg-primary text-on-primary rounded-xl font-label-md text-label-md shadow-lg hover:opacity-90 transition-all">Submit
                        Application</button>
                </div>
            </div>
            <!-- Bento Layout Container -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Left Column: Summary & Progress -->
                <div class="md:col-span-4 space-y-6">
                    <!-- Contract Status Card -->
                    <section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">
                                Contract Status</h3>
                            <span
                                class="bg-tertiary-container text-on-tertiary-container px-3 py-1 rounded-full text-label-sm font-label-sm">Expiring
                                Soon</span>
                        </div>
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="w-14 h-14 bg-secondary-fixed rounded-full flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-3xl">hourglass_bottom</span>
                            </div>
                            <div>
                                <p class="font-headline-sm text-headline-sm text-on-surface">45 Days</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Remaining until expiry</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Current End Date</span>
                                <span class="font-semibold">Sept 30, 2024</span>
                            </div>
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Position ID</span>
                                <span class="font-semibold">ACAD-F-2022-094</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full mt-2 overflow-hidden">
                                <div class="bg-secondary h-full rounded-full" style="width: 85%;"></div>
                            </div>
                        </div>
                    </section>
                    <!-- Workflow Tracker -->
                    <section
                        class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm relative overflow-hidden">
                        <h3 class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant mb-6">
                            Application Tracker</h3>
                        <div class="space-y-8 relative">
                            <!-- Connector Line -->
                            <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-surface-container-highest"></div>
                            <!-- Step 1 (Active) -->
                            <div class="flex gap-4 relative z-10 step-active">
                                <div
                                    class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-md">
                                    <span class="material-symbols-outlined step-icon"
                                        style="font-variation-settings: 'FILL' 1;">person</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Applicant</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Preparation Phase</p>
                                    <span
                                        class="text-[11px] font-bold text-primary-container mt-1 inline-block px-2 py-0.5 bg-primary-fixed rounded">CURRENT</span>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">groups</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">HOD Review</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Dept. Endorsement</p>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">account_balance</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">Dean Approval</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Faculty Board Approval
                                    </p>
                                </div>
                            </div>
                            <!-- Step 4 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">verified</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">Provost/HR</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Final Authorization
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Right Column: Form & Tables -->
                <div class="md:col-span-8 space-y-6">
                    <!-- Main Application Form -->
                    <section class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant shadow-sm">
                        <div class="flex items-center gap-2 mb-6 text-primary">
                            <span class="material-symbols-outlined">edit_document</span>
                            <h2 class="font-headline-sm text-headline-sm">Renewal Application</h2>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Renewal
                                    Justification</label>
                                <textarea
                                    class="w-full rounded-xl border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright p-4 font-body-md text-body-md"
                                    placeholder="Provide a detailed summary of your contributions, research milestones, and teaching achievements during the current term..."
                                    rows="6"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block font-label-md text-label-md text-on-surface mb-2">Desired
                                        Renewal Term</label>
                                    <select
                                        class="w-full rounded-lg border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright">
                                        <option>Select term length</option>
                                        <option>1 Year (Contractual)</option>
                                        <option>2 Years (Fixed Term)</option>
                                        <option>3 Years (Probationary Extension)</option>
                                        <option>Permanent (Tenure Track)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-label-md text-label-md text-on-surface mb-2">Primary
                                        Research Area</label>
                                    <input
                                        class="w-full rounded-lg border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright"
                                        placeholder="e.g., Computational Biology" type="text">
                                </div>
                            </div>
                            <!-- File Upload Area -->
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Supporting
                                    Documents</label>
                                <div
                                    class="border-2 border-dashed border-outline-variant rounded-xl p-8 text-center bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer group">
                                    <span
                                        class="material-symbols-outlined text-4xl text-outline mb-3 group-hover:text-primary transition-colors">cloud_upload</span>
                                    <p class="font-body-md text-body-md text-on-surface mb-1">Click to upload or drag
                                        and drop</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Appraisal Reports,
                                        Achievement Summaries, Publication List (PDF only, max 10MB)</p>
                                    <div class="mt-4 flex flex-wrap justify-center gap-3">
                                        <div
                                            class="bg-surface-container-highest px-3 py-1 rounded-full flex items-center gap-2 text-label-sm">
                                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                            Appraisal_2023.pdf
                                            <button
                                                class="material-symbols-outlined text-sm hover:text-error">close</button>
                                        </div>
                                        <div
                                            class="bg-surface-container-highest px-3 py-1 rounded-full flex items-center gap-2 text-label-sm">
                                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                            Research_Summary.pdf
                                            <button
                                                class="material-symbols-outlined text-sm hover:text-error">close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Renewal History Table -->
                    <section
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Renewal History</h3>
                            <button class="text-primary font-label-md text-label-md hover:underline">Download All
                                Records</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Term
                                            Period</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Decision</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Authored By</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-body-md text-body-md font-semibold">Oct 2022 - Sept 2024</p>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">2 Year
                                                Extension</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant"
                                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                <span class="font-body-md text-body-md">Approved</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-md text-body-md">Dr. Julian Marsh (Dean)</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-3 py-1 bg-surface-container-high rounded-full text-label-sm text-on-surface-variant">Archived</span>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-body-md text-body-md font-semibold">Oct 2020 - Sept 2022</p>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Initial
                                                Probation</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant"
                                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                <span class="font-body-md text-body-md">Approved</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-md text-body-md">Prof. Sarah Jenkins (HOD)</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-3 py-1 bg-surface-container-high rounded-full text-label-sm text-on-surface-variant">Archived</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
    <!-- Success Feedback Overlay (Hidden by Default) -->
    <div class="fixed inset-0 bg-on-background/60 backdrop-blur-sm z-[100] flex items-center justify-center hidden"
        id="successOverlay">
        <div
            class="bg-surface-container-lowest p-10 rounded-2xl shadow-2xl text-center max-w-md animate-in fade-in zoom-in duration-300">
            <div
                class="w-20 h-20 bg-primary-container text-white rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-5xl">mark_email_read</span>
            </div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Application Submitted</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8">Your renewal application has been
                successfully routed to the Head of Department for initial review.</p>
            <button
                class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md shadow-lg hover:opacity-90 transition-all"
                onclick="document.getElementById('successOverlay').classList.add('hidden')">
                Return to Dashboard
            </button>
        </div>
    </div>
@endsection
