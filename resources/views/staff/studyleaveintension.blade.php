@extends('layouts.app')

@section('title', 'Study Leave Application')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 flex-1 flex flex-col min-h-screen"> --}}
        <!-- TopNavBar Component -->
        <header
            class="bg-surface dark:bg-on-background border-b border-outline-variant dark:border-outline flex justify-between items-center w-full px-margin-desktop h-16 sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <span class="text-headline-sm font-headline-sm font-bold text-primary dark:text-inverse-primary">Academic
                    Leave Portal</span>
                <div class="h-6 w-[1px] bg-outline-variant mx-2"></div>
                <nav class="hidden md:flex items-center gap-6">
                    <a class="text-primary dark:text-inverse-primary font-bold border-b-2 border-primary h-16 flex items-center text-label-md font-label-md"
                        href="#">Applications</a>
                    <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low transition-colors h-16 flex items-center text-label-md font-label-md"
                        href="#">Directory</a>
                </nav>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden lg:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full w-64 text-body-sm focus:ring-2 focus:ring-primary/20"
                        placeholder="Search portal..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full">notifications</button>
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full">help</button>
                    <div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                        <img class="w-full h-full object-cover"
                            data-alt="A professional headshot of a university faculty member in a clean, modern office setting. Soft lighting highlights their approachable expression, dressed in business casual attire that fits the academic institutional brand."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2o7wg9ekoPWqqU-L9hzQP5sXOBILyhKwJJsfAZQOAdZM3HrvRLdgOUygP08mjtLCYXVJS7SoNrGdK54KnIm1W9VZh131efTcihJkTblBdZKrvQqcrgCiR_PDQrM3dvGz0T3ktDLOxiaP6EQNiY599k_IfjO9uJbn_rKcmmYFVk97lmhhpIUZJH7nyhvffppjgZ7UJSorVRquVmkcz-uuTCXS8RAmhIn2WDlGpMATUABoZyuWmi6Js-JmNeTGwQntmbkuio0YJcuc" />
                    </div>
                </div>
            </div>
        </header>
        <!-- Page Canvas -->
        <div class="flex-1 px-margin-desktop py-8 max-w-[1440px] mx-auto w-full">
            <!-- Page Header & Progress Tracker -->
            <div class="mb-10">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <nav class="flex items-center gap-2 text-label-sm text-outline mb-2">
                            <span>Applications</span>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-primary">Study Leave Intent</span>
                        </nav>
                        <h1 class="text-headline-lg font-headline-lg text-primary">Phase 1: Intent</h1>
                    </div>
                    <button
                        class="flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-xl font-bold hover:shadow-lg transition-all duration-300">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">send</span>
                        <span>Submit Intention</span>
                    </button>
                </div>
                <!-- Progress Tracker -->
                <div class="relative">
                    <div class="absolute top-1/2 left-0 w-full h-[2px] bg-outline-variant -translate-y-1/2 z-0"></div>
                    <div class="relative z-10 flex justify-between items-center">
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white ring-8 ring-background">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-primary">Staff</p>
                                <p class="text-label-sm text-on-surface-variant">(Applied)</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">account_tree</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">HOD</p>
                                <p class="text-label-sm text-on-surface-variant">Review</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">school</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">Dean</p>
                                <p class="text-label-sm text-on-surface-variant">Approval</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">groups</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">Training &amp; Dev</p>
                                <p class="text-label-sm text-on-surface-variant">(Selection)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form Layout (Bento Style) -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Main Form Column -->
                <div class="col-span-12 lg:col-span-8 space-y-gutter">
                    <!-- Research Area Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-8 form-card-shadow border border-outline-variant/30">
                        <div class="flex items-center gap-3 mb-6 border-b border-outline-variant/20 pb-4">
                            <span class="material-symbols-outlined text-tertiary-container">history_edu</span>
                            <h3 class="text-headline-sm font-headline-sm text-primary">Academic Background</h3>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface mb-2">Proposed
                                    Research/Study Area</label>
                                <input
                                    class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition-all"
                                    placeholder="e.g. Advanced Quantum Computing Applications in Higher Ed"
                                    type="text" />
                                <p class="mt-2 text-label-sm text-on-surface-variant">Provide a concise title or
                                    primary area of focus for your study leave.</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-label-md font-label-md text-on-surface mb-2">Institution
                                        Name</label>
                                    <div class="relative">
                                        <span
                                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">account_balance</span>
                                        <input
                                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none"
                                            placeholder="University Name" type="text" />
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-label-md font-label-md text-on-surface mb-2">Estimated
                                        Duration</label>
                                    <select
                                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none">
                                        <option>Select duration</option>
                                        <option>6 Months (Short sabbatical)</option>
                                        <option>12 Months (Full academic year)</option>
                                        <option>24 Months (Advanced program)</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Document Upload Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-8 form-card-shadow border border-outline-variant/30">
                        <div class="flex items-center gap-3 mb-6 border-b border-outline-variant/20 pb-4">
                            <span class="material-symbols-outlined text-secondary">cloud_upload</span>
                            <h3 class="text-headline-sm font-headline-sm text-primary">Supporting Documentation</h3>
                        </div>
                        <div
                            class="bg-surface-container-low border-2 border-dashed border-outline-variant rounded-xl p-10 flex flex-col items-center justify-center text-center transition-all hover:bg-surface-container-high group cursor-pointer">
                            <div
                                class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-primary text-[32px]">upload_file</span>
                            </div>
                            <h4 class="text-body-lg font-bold text-on-surface mb-1">Preliminary Proposal</h4>
                            <p class="text-body-sm text-on-surface-variant max-w-sm">Drag and drop your PDF or DOCX
                                file here, or <span class="text-primary font-bold">browse files</span>. Max file size:
                                10MB.</p>
                        </div>
                        <div
                            class="mt-6 flex items-start gap-3 p-4 bg-tertiary-fixed/10 rounded-lg border border-tertiary-fixed">
                            <span class="material-symbols-outlined text-tertiary">info</span>
                            <p class="text-body-sm text-on-tertiary-fixed-variant">Phase 1 only requires a preliminary
                                outline. Detailed methodology and budget justifications will be requested in Phase 2.
                            </p>
                        </div>
                    </section>
                </div>
                <!-- Sidebar / Summary Column -->
                <div class="col-span-12 lg:col-span-4 space-y-gutter">
                    <!-- Context Image -->
                    <div class="relative h-64 rounded-xl overflow-hidden shadow-md">
                        <img class="w-full h-full object-cover"
                            data-alt="A grand, traditional university library hall with high vaulted ceilings and rows of polished wooden study desks. Warm sunlight filters through tall windows, illuminating dust motes and creating an atmosphere of intellectual prestige and quiet focus. The visual style is professional, grounded in academic heritage with a navy and gold tonal influence."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrmgEqGrsT1pP2HuxcPvlFsIA-KtbS3oKcKU07W7v1xzzppkPjeYvYkk6s2TzpOVdNynk8cIbwqLksmDZyqTKLQgZzii92VWxROLy93SUaJs9vapJxmN2I61zmJLauPCK9ZenMQCpZW5eSlF8bRAVUyQ-h2OM-fbJxTO9WgfvszKvFFRlZZcNBKfYKqctQrYMBuYsysahz7C8FnhvTcinBehqP2u_asxHuufYGlkajzajueVLG1KI3uFXu-NnB1Nt_EA4JO7DWLJE" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex flex-col justify-end p-6">
                            <p class="text-white text-label-md font-label-md uppercase tracking-widest mb-1 opacity-80">
                                Institutional Pride</p>
                            <h4 class="text-white text-headline-sm font-headline-sm">Empowering Faculty Research</h4>
                        </div>
                    </div>
                    <!-- Guidelines Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-6 form-card-shadow border border-outline-variant/30">
                        <h4 class="text-label-md font-label-md text-primary uppercase tracking-wider mb-4">Submission
                            Guidelines</h4>
                        <ul class="space-y-4">
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">Ensure you have completed at least 3
                                    years of continuous service.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">Coordinate with your HOD regarding
                                    teaching relief.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">The selection process for this cycle
                                    closes in 14 days.</span>
                            </li>
                        </ul>
                        <button
                            class="w-full mt-6 py-3 border border-primary text-primary rounded-lg font-bold text-label-md hover:bg-primary/5 transition-colors">
                            View Full Policy
                        </button>
                    </section>
                    <!-- Quick Status -->
                    <section class="bg-primary rounded-xl p-6 text-white shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-label-md opacity-80">Cycle Status</p>
                            <span class="px-2 py-1 bg-secondary rounded text-[10px] font-bold uppercase">Open</span>
                        </div>
                        <h3 class="text-headline-md font-headline-md mb-2">2024 Academic Year</h3>
                        <div class="w-full bg-white/20 h-2 rounded-full overflow-hidden mb-4">
                            <div class="bg-tertiary-fixed h-full w-2/3"></div>
                        </div>
                        <p class="text-label-sm opacity-90">68% of departmental quotas filled. Submit early to ensure
                            review priority.</p>
                    </section>
                </div>
            </div>
        </div>
        <!-- Footer Decoration -->
        <footer class="mt-auto py-8 px-margin-desktop text-center border-t border-outline-variant/20">
            <p class="text-label-sm text-outline">© 2024 University Study Leave Management System • Policy Version
                4.2.1</p>
        </footer>
    </main>
@endsection
