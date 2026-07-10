@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen"> --}}
        <!-- Top App Bar -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-16 sticky top-0 bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm z-40">
            <div class="flex items-center gap-4">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-inverse-primary">Promotion
                    Management System</h2>
            </div>
            <div class="flex items-center gap-6">
                <div class="flex items-center gap-4 border-r border-outline-variant pr-6">
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                        href="#">Profile</a>
                    <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                        href="#">Help</a>
                    <button
                        class="relative text-on-surface-variant hover:text-primary transition-transform active:scale-95">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-0 right-0 h-2 w-2 bg-secondary rounded-full"></span>
                    </button>
                </div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-primary">Dr. Elena Sterling</p>
                        <p class="text-xs text-on-surface-variant">Senior Lecturer</p>
                    </div>
                    <img alt="User Avatar" class="h-10 w-10 rounded-full border-2 border-primary-fixed object-cover"
                        data-alt="A professional portrait of a female university professor with a warm, confident smile. She is wearing a modern navy blazer in a brightly lit academic office setting. The style is crisp and corporate with high-end photography aesthetics, matching a primary navy and white color palette."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC6VYMw3IgTXgRR1jh9dy8OeXg_UrgLAW4YBpPLg4z4ib2e7WiaWFodSmCBst7hDBrSbP8bmKLIuXI2srFJwExy-E8i8cBtjILwVnKYXQcg_Rie8n6XYFSvWe9Wx3GeXBSeuUyXkM8TEsheSjO7wqoV1X_eONWwRzlLxvYVNat5tbp_D5Woj_iJPlwdiXd9VxYmiEMVsvWDfCzdstCLEXqpYxDLJI53fY-J1_iPvCo9gzXvCR15-2h865dw2duKzeRBS1-qJGMPxq4">
                </div>
            </div>
        </header>
        <!-- Content Canvas -->
        <div class="max-w-[1440px] mx-auto p-margin-desktop">
            <!-- Workflow Tracker -->
            <section class="mb-12 bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant">
                <div class="flex justify-between relative">
                    <div class="absolute top-5 left-0 w-full h-1 bg-surface-variant -z-0">
                        <div class="h-full bg-primary w-1/4 transition-all duration-1000"></div>
                    </div>
                    <!-- Applicant -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold ring-4 ring-primary-fixed">
                            1</div>
                        <span class="font-label-md text-label-md text-primary">Applicant</span>
                        <span class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold">Current</span>
                    </div>
                    <!-- HOD -->
                    <div class="relative z-10 flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                            2</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">HOD</span>
                    </div>
                    <!-- Dean -->
                    <div class="relative z-10 flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                            3</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">Dean/Director</span>
                    </div>
                    <!-- Provost -->
                    <div class="relative z-10 flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                            4</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">Provost</span>
                    </div>
                    <!-- HR -->
                    <div class="relative z-10 flex flex-col items-center gap-2">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                            5</div>
                        <span class="font-label-md text-label-md text-on-surface-variant">HR Final</span>
                    </div>
                </div>
            </section>
            <!-- Multi-Step Form Layout (Bento Grid Inspired) -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Section 1: Personal Info & Current Rank -->
                <section
                    class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary">person</span>
                        <h3 class="font-headline-sm text-headline-sm text-primary">Personal Information &amp; Current
                            Rank</h3>
                    </div>
                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Full Legal Name</label>
                            <input
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                                readonly="" type="text" value="Elena Sterling, Ph.D.">
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Faculty/Department</label>
                            <input
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                                type="text" value="Faculty of Humanities / English">
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Current Rank</label>
                            <select
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all">
                                <option>Lecturer I</option>
                                <option selected="">Senior Lecturer</option>
                                <option>Associate Professor</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Target Promotion
                                Rank</label>
                            <select
                                class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all">
                                <option>Senior Lecturer</option>
                                <option selected="">Associate Professor</option>
                                <option>Professor</option>
                            </select>
                        </div>
                    </div>
                </section>
                <!-- Section 5: Referee Details (Side Sidebar Card) -->
                <section
                    class="col-span-12 lg:col-span-4 bg-primary text-on-primary rounded-xl p-8 shadow-md flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 mb-6 border-b border-primary-container pb-4">
                            <span class="material-symbols-outlined text-inverse-primary">group</span>
                            <h3 class="font-headline-sm text-headline-sm">Referee Details</h3>
                        </div>
                        <p class="text-sm text-on-primary-container mb-6 italic">Please provide two academic referees
                            of higher rank than your target position.</p>
                        <div class="space-y-4">
                            <div class="space-y-1">
                                <label class="text-xs uppercase font-bold tracking-widest opacity-80">Primary
                                    Referee</label>
                                <input
                                    class="w-full bg-primary-container border-none rounded-lg px-4 py-3 placeholder:text-primary-fixed-dim text-on-primary"
                                    placeholder="Name and University" type="text">
                            </div>
                            <div class="space-y-1">
                                <label class="text-xs uppercase font-bold tracking-widest opacity-80">Secondary
                                    Referee</label>
                                <input
                                    class="w-full bg-primary-container border-none rounded-lg px-4 py-3 placeholder:text-primary-fixed-dim text-on-primary"
                                    placeholder="Name and University" type="text">
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 pt-4 border-t border-primary-container flex items-center gap-2">
                        <span class="material-symbols-outlined text-tertiary-fixed">info</span>
                        <p class="text-xs">Referees will be contacted automatically upon Dean's approval.</p>
                    </div>
                </section>
                <!-- Section 2: Publication Uploads -->
                <section
                    class="col-span-12 bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-8 border-b border-outline-variant pb-4">
                        <div class="flex items-center gap-3">
                            <span class="material-symbols-outlined text-primary">auto_stories</span>
                            <h3 class="font-headline-sm text-headline-sm text-primary">Publication Uploads</h3>
                        </div>
                        <button
                            class="bg-primary text-on-primary px-6 py-2 rounded-full font-label-md flex items-center gap-2 hover:opacity-90 transition-all">
                            <span class="material-symbols-outlined text-[18px]">add</span>
                            Add Publication
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="text-left border-b border-outline-variant">
                                    <th class="font-label-md text-label-md text-on-surface-variant pb-4 pl-4">Type</th>
                                    <th class="font-label-md text-label-md text-on-surface-variant pb-4">Title &amp;
                                        Journal</th>
                                    <th class="font-label-md text-label-md text-on-surface-variant pb-4 text-center">
                                        Year</th>
                                    <th class="font-label-md text-label-md text-on-surface-variant pb-4">Status</th>
                                    <th class="font-label-md text-label-md text-on-surface-variant pb-4 text-right pr-4">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-container">
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="py-4 pl-4">
                                        <span
                                            class="bg-primary-fixed text-on-primary-fixed px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Paper</span>
                                    </td>
                                    <td class="py-4">
                                        <p class="font-semibold text-primary">Linguistic Archetypes in Post-Colonial
                                            Literature</p>
                                        <p class="text-xs text-on-surface-variant">Journal of Academic Linguistics
                                            (Impact: 4.2)</p>
                                    </td>
                                    <td class="py-4 text-center text-sm font-medium">2023</td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-2 text-green-600">
                                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                                            <span class="text-xs font-bold">Uploaded</span>
                                        </div>
                                    </td>
                                    <td class="py-4 text-right pr-4">
                                        <button class="text-on-surface-variant hover:text-primary"><span
                                                class="material-symbols-outlined">edit</span></button>
                                        <button class="text-on-surface-variant hover:text-secondary ml-2"><span
                                                class="material-symbols-outlined">delete</span></button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="py-4 pl-4">
                                        <span
                                            class="bg-tertiary-fixed text-on-tertiary-fixed px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Book</span>
                                    </td>
                                    <td class="py-4">
                                        <p class="font-semibold text-primary">Sovereign Echoes: Narratives of Silence
                                        </p>
                                        <p class="text-xs text-on-surface-variant">Oxford Academic Press</p>
                                    </td>
                                    <td class="py-4 text-center text-sm font-medium">2022</td>
                                    <td class="py-4">
                                        <div class="flex items-center gap-2 text-secondary font-bold">
                                            <span class="material-symbols-outlined text-[18px]">upload</span>
                                            <span class="text-xs">Required</span>
                                        </div>
                                    </td>
                                    <td class="py-4 text-right pr-4">
                                        <button
                                            class="bg-secondary-container text-on-secondary-container px-4 py-1.5 rounded text-xs font-bold hover:scale-105 transition-transform">Upload
                                            PDF</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                <!-- Section 3: Teaching & Service Records -->
                <section
                    class="col-span-12 lg:col-span-7 bg-surface-container-lowest rounded-xl p-8 shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary">school</span>
                        <h3 class="font-headline-sm text-headline-sm text-primary">Teaching &amp; Service Records</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Teaching Evaluations
                                Summary</label>
                            <textarea
                                class="w-full p-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                                placeholder="Summarize your average student evaluation scores and notable feedback..." rows="4"></textarea>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">University &amp;
                                Community Service</label>
                            <textarea
                                class="w-full p-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                                placeholder="List committee memberships, administrative roles, and community outreach projects..." rows="4"></textarea>
                        </div>
                    </div>
                </section>
                <!-- Section 4: Supporting Documents -->
                <section
                    class="col-span-12 lg:col-span-5 bg-surface-container-high rounded-xl p-8 shadow-sm border border-outline-variant relative overflow-hidden">
                    <div
                        class="absolute top-0 right-0 w-32 h-32 bg-primary-fixed opacity-10 rounded-bl-full -mr-10 -mt-10">
                    </div>
                    <div class="flex items-center gap-3 mb-6 border-b border-outline pb-4">
                        <span class="material-symbols-outlined text-primary">attachment</span>
                        <h3 class="font-headline-sm text-headline-sm text-primary">Supporting Documents</h3>
                    </div>
                    <div class="space-y-4">
                        <div
                            class="bg-surface-container-lowest p-4 rounded-lg flex items-center justify-between border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">article</span>
                                <div>
                                    <p class="text-sm font-bold text-primary leading-none">Curriculum Vitae</p>
                                    <p class="text-[10px] text-on-surface-variant">PDF, max 10MB</p>
                                </div>
                            </div>
                            <button class="text-primary hover:bg-primary-fixed p-2 rounded-full transition-colors"><span
                                    class="material-symbols-outlined">cloud_upload</span></button>
                        </div>
                        <div
                            class="bg-surface-container-lowest p-4 rounded-lg flex items-center justify-between border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">workspace_premium</span>
                                <div>
                                    <p class="text-sm font-bold text-primary leading-none">Professional Certificates
                                    </p>
                                    <p class="text-[10px] text-on-surface-variant">ZIP or PDF merger</p>
                                </div>
                            </div>
                            <button class="text-primary hover:bg-primary-fixed p-2 rounded-full transition-colors"><span
                                    class="material-symbols-outlined">cloud_upload</span></button>
                        </div>
                        <div
                            class="bg-surface-container-lowest p-4 rounded-lg flex items-center justify-between border border-outline-variant">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">verified_user</span>
                                <div>
                                    <p class="text-sm font-bold text-primary leading-none">Teaching Certifications</p>
                                    <p class="text-[10px] text-on-surface-variant">Verified copies</p>
                                </div>
                            </div>
                            <button class="text-primary hover:bg-primary-fixed p-2 rounded-full transition-colors"><span
                                    class="material-symbols-outlined">cloud_upload</span></button>
                        </div>
                    </div>
                    <div class="mt-8 bg-primary/5 p-4 rounded border border-primary/10">
                        <p class="text-xs text-primary leading-relaxed font-medium">
                            Files must be in high resolution. Unreadable scans will result in application rejection.
                        </p>
                    </div>
                </section>
            </div>
            <!-- Footer Actions -->
            <div
                class="mt-12 flex justify-between items-center bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-lg sticky bottom-8">
                <div class="flex items-center gap-4">
                    <button
                        class="px-8 py-3 rounded-full border border-outline text-on-surface-variant font-label-md hover:bg-surface-variant transition-colors">
                        Save as Draft
                    </button>
                    <p class="text-xs text-on-surface-variant italic">Last saved: 2 minutes ago</p>
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="px-6 py-3 rounded-full text-secondary font-label-md flex items-center gap-2 hover:bg-secondary-fixed transition-colors">
                        Preview Application
                    </button>
                    <button
                        class="px-12 py-3 rounded-full bg-primary text-on-primary font-label-md shadow-xl hover:translate-y-[-2px] hover:shadow-2xl transition-all active:translate-y-[1px]"
                        id="submitBtn">
                        Submit to Department
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection
