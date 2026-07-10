@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-72 pt-24 min-h-screen"> --}}
        <div class="max-w-max-width mx-auto px-margin-desktop py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">Initiate Departmental Request</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-2">Formal submission of service and
                        procurement requirements for institutional review.</p>
                </div>
                <div class="flex gap-4">
                    <button
                        class="px-6 py-2 border-2 border-primary text-primary font-bold rounded-lg hover:bg-primary-fixed-dim transition-colors scale-95 active:scale-90">Cancel</button>
                    <button
                        class="px-8 py-2 bg-primary text-on-primary font-bold rounded-lg academic-shadow hover:bg-primary-container transition-colors scale-95 active:scale-90">Submit
                        Request</button>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Left Column: Form Details -->
                <div class="col-span-12 lg:col-span-8 space-y-gutter">
                    <!-- Request Details Card -->
                    <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                            <span class="material-symbols-outlined text-primary" data-icon="description">description</span>
                            <h3 class="font-headline-sm text-headline-sm text-primary">Request Details</h3>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Request
                                        Category</label>
                                    <select
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all">
                                        <option>IT Support</option>
                                        <option>Procurement</option>
                                        <option>Maintenance</option>
                                        <option>HR Services</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Request
                                        Title</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"
                                        placeholder="e.g. Laboratory Server Upgrade" type="text" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Detailed
                                    Description</label>
                                <textarea
                                    class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all resize-none"
                                    placeholder="Provide a comprehensive justification for this request..." rows="6"></textarea>
                            </div>
                        </div>
                    </section>
                    <!-- Resource Allocation & Documentation Grid (Bento Style) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <!-- Resource Allocation Card -->
                        <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                            <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                                <span class="material-symbols-outlined text-primary" data-icon="payments">payments</span>
                                <h3 class="font-headline-sm text-headline-sm text-primary">Resource Allocation</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Budget
                                        Code</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary outline-none"
                                        placeholder="SCI-FY24-IT-001" type="text" />
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Estimated Cost
                                        (USD)</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary outline-none"
                                        placeholder="0.00" type="number" />
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Priority
                                        Level</label>
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            class="px-3 py-2 rounded-full border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high">Low</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high">Medium</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-primary text-primary font-label-md text-label-md bg-primary-fixed">High</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-error text-error font-label-md text-label-md hover:bg-error-container">Urgent</button>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Supporting Documentation Card -->
                        <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                            <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                                <span class="material-symbols-outlined text-primary"
                                    data-icon="upload_file">upload_file</span>
                                <h3 class="font-headline-sm text-headline-sm text-primary">Documentation</h3>
                            </div>
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center text-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
                                <span
                                    class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary transition-colors mb-2">cloud_upload</span>
                                <p class="font-label-md text-label-md text-primary font-bold">Click or drag files to
                                    upload</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Quotes, Memos (PDF,
                                    JPG up to 10MB)</p>
                            </div>
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center justify-between p-2 bg-surface-container rounded-lg">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-sm"
                                            data-icon="attachment">attachment</span>
                                        <span
                                            class="font-label-md text-label-md truncate max-w-[150px]">department_memo_v2.pdf</span>
                                    </div>
                                    <button class="material-symbols-outlined text-error text-sm"
                                        data-icon="close">close</button>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <!-- Right Column: Administrative Context -->
                <div class="col-span-12 lg:col-span-4 space-y-gutter">
                    <!-- Context Overview Card -->
                    <section class="bg-primary text-on-primary rounded-xl academic-shadow p-6 overflow-hidden relative">
                        <!-- Decorative background texture -->
                        <div class="absolute inset-0 opacity-10 pointer-events-none"
                            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;">
                        </div>
                        <h3 class="font-label-md text-label-md uppercase tracking-wider mb-6 opacity-80">Administrative
                            Context</h3>
                        <div class="space-y-6 relative z-10">
                            <div>
                                <p class="font-body-sm text-body-sm opacity-80">Originating Department</p>
                                <p class="font-headline-sm text-headline-sm font-bold">Faculty of Science</p>
                            </div>
                            <div class="p-4 bg-white/10 rounded-lg border border-white/20">
                                <p class="font-body-sm text-body-sm opacity-80">Budget Remaining (FY 2024)</p>
                                <div class="flex items-end gap-2 mt-1">
                                    <p class="font-headline-md text-headline-md font-extrabold text-tertiary-fixed">
                                        $142,500.00</p>
                                    <span class="font-label-sm text-label-sm mb-1 opacity-70">of $500k</span>
                                </div>
                                <div class="w-full h-2 bg-white/20 rounded-full mt-3 overflow-hidden">
                                    <div class="h-full bg-tertiary-fixed w-[28%] rounded-full"></div>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary-fixed"
                                        data-icon="account_balance">account_balance</span>
                                    <div>
                                        <p class="font-label-md text-label-md font-bold">Institutional Approval Level
                                        </p>
                                        <p class="font-body-sm text-body-sm opacity-80">Standard Review Cycle</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary-fixed"
                                        data-icon="history">history</span>
                                    <div>
                                        <p class="font-label-md text-label-md font-bold">Last Request Status</p>
                                        <p class="font-body-sm text-body-sm opacity-80">Approved (2 days ago)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Guidance Note Card -->
                    <section class="bg-tertiary-container/10 border border-tertiary-container rounded-xl p-6">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-tertiary" data-icon="lightbulb">lightbulb</span>
                            <div>
                                <h4 class="font-label-md text-label-md text-tertiary font-bold mb-1">Process Tip</h4>
                                <p class="font-body-sm text-body-sm text-on-tertiary-container">Requests exceeding
                                    $5,000 require a minimum of three independent quotes attached to the documentation
                                    section for compliance with procurement policies.</p>
                            </div>
                        </div>
                    </section>
                    <!-- Urgent Indicator (Example) -->
                    <section
                        class="bg-secondary-fixed text-on-secondary-fixed border border-secondary rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary fill-icon"
                            data-icon="warning">warning</span>
                        <p class="font-label-md text-label-md font-bold">Requests marked 'Urgent' bypass the 48h queue.
                        </p>
                    </section>
                </div>
            </div>
        </div>
    </main>
@endsection
