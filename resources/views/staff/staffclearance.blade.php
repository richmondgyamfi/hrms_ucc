@extends('layouts.app')

@section('title', 'Staff Self-Assessment')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 px-margin-desktop py-8 overflow-y-auto"> --}}
        <div class="max-w-4xl mx-auto space-y-8">
            <!-- Page Header & Progress Tracker -->
            <div class="space-y-6">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Initiate Staff Clearance</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Please provide all necessary
                        details to begin the institutional exit process. All fields marked with an asterisk (*) are
                        mandatory.</p>
                </div>
                <!-- Progress Stepper -->
                <div class="relative flex justify-between items-center px-4">
                    <div class="absolute top-1/2 left-0 w-full h-0.5 bg-outline-variant -z-10 -translate-y-1/2">
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold ring-4 ring-white shadow-md">
                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">check</span>
                        </div>
                        <span class="font-label-md text-label-md text-primary">Initiation</span>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-tertiary text-white flex items-center justify-center font-bold ring-4 ring-white shadow-md">
                            2</div>
                        <span class="font-label-md text-label-md text-tertiary">Reviews</span>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-white shadow-sm border border-outline-variant">
                            3</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">Verification</span>
                    </div>
                    <div class="flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-white shadow-sm border border-outline-variant">
                            4</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">Approval</span>
                    </div>
                </div>
            </div>
            <!-- Bento-ish Grid Layout for Form -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <!-- Main Form Section -->
                <section class="md:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                    <div class="border-b border-outline-variant pb-4 mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                            <span class="material-symbols-outlined">assignment</span>
                            Separation Details
                        </h3>
                    </div>
                    <form class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface">Separation Type *</label>
                                <select
                                    class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border">
                                    <option>Resignation</option>
                                    <option>Transfer</option>
                                    <option>Retirement</option>
                                    <option>End of Contract</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface">Last Working Date
                                    *</label>
                                <input
                                    class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                    type="date" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface">Reason for Leaving</label>
                            <textarea
                                class="w-full rounded-lg border-outline-variant bg-surface p-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                placeholder="Provide a brief explanation for your transition..." rows="4"></textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface">Forwarding Address</label>
                            <input
                                class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                placeholder="Enter future correspondence address" type="text" />
                        </div>
                    </form>
                </section>
                <!-- Sidebar Section: Clearance Checklist & Uploads -->
                <div class="space-y-gutter">
                    <!-- Checklist Card -->
                    <section class="bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                        <h3
                            class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4 border-b border-outline-variant pb-2">
                            Departmental Queue</h3>
                        <ul class="space-y-3">
                            <li class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary"
                                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                    <span class="font-body-sm text-body-sm text-on-surface">Department Head</span>
                                </div>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-surface-container-high text-[10px] font-bold text-on-surface-variant uppercase">Done</span>
                            </li>
                            <li class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline">pending</span>
                                    <span class="font-body-sm text-body-sm text-on-surface">University
                                        Library</span>
                                </div>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-tertiary-fixed-dim/20 text-[10px] font-bold text-tertiary uppercase">Pending</span>
                            </li>
                            <li class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline">radio_button_unchecked</span>
                                    <span class="font-body-sm text-body-sm text-on-surface">Finance Office</span>
                                </div>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-surface-container-low text-[10px] font-bold text-outline-variant uppercase">Wait</span>
                            </li>
                            <li class="flex items-center justify-between group">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline">radio_button_unchecked</span>
                                    <span class="font-body-sm text-body-sm text-on-surface">ICT Services</span>
                                </div>
                                <span
                                    class="px-2 py-0.5 rounded-full bg-surface-container-low text-[10px] font-bold text-outline-variant uppercase">Wait</span>
                            </li>
                        </ul>
                    </section>
                    <!-- Upload Card -->
                    <section class="bg-surface-container-low rounded-xl p-6 border border-dashed border-outline">
                        <div class="flex flex-col items-center text-center gap-3">
                            <span class="material-symbols-outlined text-4xl text-primary">cloud_upload</span>
                            <h4 class="font-label-md text-label-md text-on-surface">Upload Resignation Letter</h4>
                            <p class="text-[11px] text-on-surface-variant">PDF, DOCX up to 10MB</p>
                            <button
                                class="mt-2 w-full py-2 bg-white border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary hover:text-white transition-all">Browse
                                Files</button>
                        </div>
                    </section>
                </div>
                <!-- Bottom Wide Section: Terms & Submit -->
                <section class="md:col-span-3 bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                    <div class="flex items-start gap-4 mb-6">
                        <input
                            class="mt-1 w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary cursor-pointer"
                            id="declaration" type="checkbox" />
                        <label class="font-body-sm text-body-sm text-on-surface-variant" for="declaration">
                            I hereby declare that the information provided is accurate and I acknowledge that my
                            final settlement will only be processed once all departments listed above have granted
                            clearance and all university properties have been returned.
                        </label>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-end gap-4">
                        <button
                            class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">Save
                            as Draft</button>
                        <button
                            class="px-8 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:shadow-lg active:scale-95 transition-all">Submit
                            for Review</button>
                    </div>
                </section>
            </div>
        </div>
    </main>
@endsection
