@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 lg:ml-64 px-margin-mobile md:px-margin-desktop py-8 max-w-full"> --}}
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-headline-lg font-headline-lg text-primary">Submit New Reimbursement Claim</h1>
                    <p class="text-body-md font-body-md text-on-surface-variant mt-1">Please provide accurate
                        expense details and supporting documentation for university reimbursement.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2 border border-primary text-primary rounded-full font-label-md hover:bg-primary-fixed transition-colors">Save
                        as Draft</button>
                    <button
                        class="px-6 py-2 bg-primary text-on-primary rounded-full font-label-md shadow-md hover:opacity-90 transition-opacity">Submit
                        Claim</button>
                </div>
            </div>
        </div>
        <!-- Workflow Progress Tracker -->
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 mb-8 shadow-sm">
            <div class="relative flex justify-between items-center max-w-4xl mx-auto">
                <!-- Progress Line -->
                <div class="absolute h-[2px] bg-outline-variant w-full top-1/2 -translate-y-1/2 z-0"></div>
                <div class="absolute h-[2px] bg-primary w-1/4 top-1/2 -translate-y-1/2 z-0"></div>
                <!-- Step 1: Draft -->
                <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                    <div
                        class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center border-4 border-surface-container-lowest">
                        <span class="material-symbols-outlined text-[20px]">edit</span>
                    </div>
                    <span class="mt-2 text-label-md font-label-md text-primary">Draft</span>
                </div>
                <!-- Step 2: HOD Review -->
                <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                    <div
                        class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                    </div>
                    <span class="mt-2 text-label-md font-label-md text-on-surface-variant">HOD Review</span>
                </div>
                <!-- Step 3: Dean Review -->
                <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                    <div
                        class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                        <span class="material-symbols-outlined text-[20px]">history_edu</span>
                    </div>
                    <span class="mt-2 text-label-md font-label-md text-on-surface-variant">Dean Review</span>
                </div>
                <!-- Step 4: Finance Approval -->
                <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                    <div
                        class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                    </div>
                    <span class="mt-2 text-label-md font-label-md text-on-surface-variant">Finance Approval</span>
                </div>
            </div>
        </div>
        <!-- Content Grid: Bento Style -->
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
            <!-- Left Column: Form Details -->
            <div class="xl:col-span-2 space-y-gutter">
                <!-- Section 1: Claim Information -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <h2 class="text-headline-sm font-headline-sm text-on-surface">Claim Information</h2>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Claim
                                Title</label>
                            <input
                                class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md"
                                placeholder="e.g., Annual Research Symposium Travel" type="text" />
                        </div>
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Submission
                                Date</label>
                            <input
                                class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md"
                                type="date" value="2024-11-20" />
                        </div>
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Claim
                                Category</label>
                            <select
                                class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md appearance-none">
                                <option>Travel</option>
                                <option>Research</option>
                                <option>Medical</option>
                                <option>Office Supplies</option>
                            </select>
                        </div>
                    </div>
                </div>
                <!-- Section 2: Expense Items -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                    <div class="p-8 border-b border-outline-variant flex justify-between items-center bg-surface-bright">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">receipt_long</span>
                            <h2 class="text-headline-sm font-headline-sm text-on-surface">Expense Items</h2>
                        </div>
                        <button
                            class="flex items-center gap-2 text-primary font-label-md hover:underline active:opacity-70 transition-all">
                            <span class="material-symbols-outlined">add</span>
                            Add Expense Row
                        </button>
                    </div>
                    <div class="overflow-x-auto no-scrollbar">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant">
                                        Description</th>
                                    <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant">Date
                                        of Expense</th>
                                    <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant text-right">
                                        Amount (USD)</th>
                                    <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant text-center">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface transition-colors">
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                            placeholder="Flight to Boston" type="text"
                                            value="International Research Flight" /></td>
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                            type="date" value="2024-11-15" /></td>
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-right font-bold text-primary"
                                            type="number" value="1250.00" /></td>
                                    <td class="px-8 py-4 text-center">
                                        <button class="text-on-surface-variant hover:text-error transition-colors"><span
                                                class="material-symbols-outlined">delete</span></button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface transition-colors">
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                            placeholder="Accommodation" type="text" value="Hotel Stay (3 Nights)" /></td>
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                            type="date" value="2024-11-18" /></td>
                                    <td class="px-8 py-4"><input
                                            class="bg-transparent border-none focus:ring-0 w-full text-right font-bold text-primary"
                                            type="number" value="640.50" /></td>
                                    <td class="px-8 py-4 text-center">
                                        <button class="text-on-surface-variant hover:text-error transition-colors"><span
                                                class="material-symbols-outlined">delete</span></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div
                        class="px-8 py-6 bg-surface-container-lowest flex justify-end items-center gap-4 border-t border-outline-variant">
                        <span class="text-label-md font-label-md text-on-surface-variant">Subtotal:</span>
                        <span class="text-headline-sm font-headline-sm text-primary">$1,890.50</span>
                    </div>
                </div>
                <!-- Section 3: Supporting Documentation -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-6">
                        <span class="material-symbols-outlined text-primary">cloud_upload</span>
                        <h2 class="text-headline-sm font-headline-sm text-on-surface">Supporting Documentation</h2>
                    </div>
                    <div
                        class="border-2 border-dashed border-outline-variant rounded-xl p-12 text-center hover:border-primary transition-colors cursor-pointer group">
                        <div
                            class="w-16 h-16 bg-primary-fixed text-primary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined text-4xl">upload_file</span>
                        </div>
                        <p class="text-body-lg font-body-lg text-on-surface font-semibold">Drag &amp; drop files
                            here</p>
                        <p class="text-body-sm font-body-sm text-on-surface-variant mb-4">Support for PDF, JPEG, or
                            PNG (Max 10MB each)</p>
                        <button
                            class="px-6 py-2 bg-surface-container-high border border-outline-variant rounded-lg text-label-md hover:bg-surface-container-highest transition-colors">Browse
                            Local Files</button>
                    </div>
                    <div class="mt-6 space-y-3">
                        <div
                            class="flex items-center justify-between p-3 bg-surface border border-outline-variant rounded-lg">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-secondary">picture_as_pdf</span>
                                <div>
                                    <p class="text-label-md font-label-md">Flight_Receipt_Boston.pdf</p>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant">1.4 MB •
                                        Uploaded</p>
                                </div>
                            </div>
                            <button class="text-on-surface-variant hover:text-error transition-colors"><span
                                    class="material-symbols-outlined">close</span></button>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right Column: Financial Summary & Context -->
            <div class="space-y-gutter">
                <!-- Financial Summary Card -->
                <div class="bg-primary text-white rounded-xl p-8 shadow-lg relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <h3 class="text-label-md font-label-md text-white/70 mb-1">TOTAL CLAIM AMOUNT</h3>
                        <div class="text-headline-lg font-headline-lg mb-6">$1,890.50</div>
                        <div class="space-y-4 pt-4 border-t border-white/20">
                            <div class="flex justify-between items-center">
                                <span class="text-label-sm font-label-sm text-white/70">Budget Period:</span>
                                <span class="text-label-md font-label-md">FY 2024 - Q4</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-label-sm font-label-sm text-white/70">Grant Reference:</span>
                                <span class="text-label-md font-label-md">RS-2401-ED</span>
                            </div>
                            <div class="w-full bg-white/20 h-2 rounded-full overflow-hidden mt-4">
                                <div class="bg-tertiary-fixed-dim h-full w-[65%]"></div>
                            </div>
                            <p class="text-label-sm font-label-sm text-white/70">65% of allocated research budget
                                utilized.</p>
                        </div>
                    </div>
                </div>
                <!-- Helpful Tips Card -->
                <div class="bg-surface-container-high border border-outline-variant rounded-xl p-8 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-tertiary">lightbulb</span>
                        <h3 class="text-headline-sm font-headline-sm text-on-surface">Quick Tips</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                            <p class="text-body-sm font-body-sm text-on-surface-variant">Ensure all receipts
                                clearly show the date, vendor, and total amount.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                            <p class="text-body-sm font-body-sm text-on-surface-variant">International travel
                                claims require a currency conversion screenshot if paid in non-USD.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                            <p class="text-body-sm font-body-sm text-on-surface-variant">Approvals typically take
                                3-5 business days from HOD submission.</p>
                        </li>
                    </ul>
                </div>
                <!-- History / Recent Activity -->
                <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                    <h3 class="text-label-md font-label-md text-on-surface-variant mb-4 uppercase tracking-wider">
                        Related Activity</h3>
                    <div class="space-y-6">
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-secondary mt-2"></div>
                            <div>
                                <p class="text-label-md font-label-md">Travel Grant Approved</p>
                                <p class="text-label-sm font-label-sm text-on-surface-variant">Oct 12, 2024 •
                                    Reference #TG-99</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <div class="w-2 h-2 rounded-full bg-outline-variant mt-2"></div>
                            <div>
                                <p class="text-label-md font-label-md">Last Claim Paid</p>
                                <p class="text-label-sm font-label-sm text-on-surface-variant">Sep 30, 2024 •
                                    $450.00</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer Actions Mobile -->
        <div class="mt-12 flex flex-col md:flex-row gap-4 border-t border-outline-variant pt-8 mb-16">
            <button
                class="flex-1 py-4 bg-primary text-white rounded-xl font-label-md shadow-md hover:opacity-90 active:scale-[0.99] transition-all">Submit
                for Approval</button>
            <button
                class="flex-1 py-4 border border-outline text-on-surface rounded-xl font-label-md hover:bg-surface-container-low transition-all">Save
                as Draft Template</button>
        </div>
    </main>
@endsection
