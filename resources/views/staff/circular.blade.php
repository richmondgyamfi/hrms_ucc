@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen bg-surface-bright"> --}}
        <!-- Page Canvas -->
        <div class="p-margin-desktop max-w-max-width mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Circulars Feed</h2>
                    <p class="text-body-md text-on-surface-variant">Centralized hub for institutional announcements and
                        policy updates.</p>
                </div>
                <div class="flex gap-2">
                    <button
                        class="px-6 py-2 bg-primary text-on-primary rounded-full font-label-md flex items-center gap-2 hover:opacity-90 transition-opacity shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">filter_list</span>
                        All Categories
                    </button>
                </div>
            </div>
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Left Column: Main Feed -->
                <div class="col-span-12 lg:col-span-8 space-y-gutter">
                    <!-- Pinned Section -->
                    <section>
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-secondary"
                                style="font-variation-settings: 'FILL' 1;">push_pin</span>
                            <h3 class="font-headline-sm text-headline-sm text-on-surface">Pinned Notices</h3>
                        </div>
                        <div
                            class="bg-secondary-container bg-opacity-5 border border-secondary-fixed-dim rounded-xl p-6 card-shadow overflow-hidden relative group">
                            <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                                <span class="material-symbols-outlined text-9xl">warning</span>
                            </div>
                            <div class="relative z-10">
                                <div class="flex justify-between items-start mb-2">
                                    <span
                                        class="px-3 py-1 bg-secondary text-on-secondary text-label-sm font-label-md rounded-full">URGENT</span>
                                    <span class="text-body-sm text-on-surface-variant font-medium">Oct 24, 2023</span>
                                </div>
                                <h4 class="font-headline-sm text-headline-sm text-on-surface mb-2">Revised Campus
                                    Security Protocols – Effective Immediately</h4>
                                <p class="text-body-md text-on-surface-variant mb-4 line-clamp-2">Following the recent
                                    university council meeting, several amendments have been made to the access
                                    protocols for administrative buildings after hours. Please review the updated
                                    documentation...</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-on-surface-variant">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                        <span class="text-body-sm">Unread</span>
                                    </div>
                                    <button class="text-primary font-label-md flex items-center gap-1 hover:underline">
                                        Read More
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Feed Filters -->
                    <div class="flex gap-4 overflow-x-auto pb-2 custom-scrollbar">
                        <button
                            class="px-4 py-2 bg-primary-container text-on-primary-container rounded-xl font-label-md whitespace-nowrap">Latest</button>
                        <button
                            class="px-4 py-2 bg-white text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-xl font-label-md whitespace-nowrap transition-colors">Policy</button>
                        <button
                            class="px-4 py-2 bg-white text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-xl font-label-md whitespace-nowrap transition-colors">HR
                            Notices</button>
                        <button
                            class="px-4 py-2 bg-white text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-xl font-label-md whitespace-nowrap transition-colors">University
                            Notices</button>
                        <button
                            class="px-4 py-2 bg-white text-on-surface-variant border border-outline-variant hover:bg-surface-container rounded-xl font-label-md whitespace-nowrap transition-colors">Departmental</button>
                    </div>
                    <!-- Circulars List -->
                    <div class="space-y-4">
                        <!-- Card 1 -->
                        <div
                            class="bg-white p-6 rounded-xl border border-outline-variant card-shadow hover:translate-y-[-2px] transition-all duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed-variant text-label-sm font-label-md rounded-full">HR
                                        NOTICES</span>
                                    <div class="w-2 h-2 rounded-full bg-primary" title="Unread"></div>
                                </div>
                                <span class="text-body-sm text-on-surface-variant">2 hours ago</span>
                            </div>
                            <h4
                                class="font-headline-sm text-headline-sm text-on-surface mb-2 group-hover:text-primary transition-colors">
                                Update on Annual Leave Carry-over Policy for 2024</h4>
                            <p class="text-body-sm text-on-surface-variant mb-4 line-clamp-2">Administrative staff are
                                advised that the deadline for declaring carry-over leave days for the next academic
                                cycle has been extended until the end of November...</p>
                            <div class="flex items-center justify-between pt-4 border-t border-surface-variant">
                                <div class="flex items-center gap-4">
                                    <span class="text-body-sm flex items-center gap-1 text-on-surface-variant"><span
                                            class="material-symbols-outlined text-sm">attachment</span> 1 File</span>
                                </div>
                                <button
                                    class="text-primary font-label-md flex items-center gap-1 hover:gap-2 transition-all">Read
                                    Full Circular <span
                                        class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div
                            class="bg-white p-6 rounded-xl border border-outline-variant card-shadow hover:translate-y-[-2px] transition-all duration-200 opacity-80">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-3 py-1 bg-surface-container-high text-on-surface-variant text-label-sm font-label-md rounded-full uppercase">Policy</span>
                                    <div class="w-2 h-2 rounded-full bg-outline-variant" title="Read"></div>
                                </div>
                                <span class="text-body-sm text-on-surface-variant">Oct 20, 2023</span>
                            </div>
                            <h4 class="font-headline-sm text-headline-sm text-on-surface mb-2">New Information Security
                                Guidelines for Remote Access</h4>
                            <p class="text-body-sm text-on-surface-variant mb-4 line-clamp-2">In line with
                                international best practices, the university is implementing a new multi-factor
                                authentication (MFA) requirement for all staff accessing portal services externally...
                            </p>
                            <div class="flex items-center justify-between pt-4 border-t border-surface-variant">
                                <div class="flex items-center gap-4">
                                    <span class="text-body-sm flex items-center gap-1 text-on-surface-variant"><span
                                            class="material-symbols-outlined text-sm"
                                            style="font-variation-settings: 'FILL' 1;">check_circle</span> Read</span>
                                </div>
                                <button
                                    class="text-primary font-label-md flex items-center gap-1 hover:gap-2 transition-all">Read
                                    Full Circular <span
                                        class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div
                            class="bg-white p-6 rounded-xl border border-outline-variant card-shadow hover:translate-y-[-2px] transition-all duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center gap-3">
                                    <span
                                        class="px-3 py-1 bg-primary-fixed text-on-primary-fixed-variant text-label-sm font-label-md rounded-full uppercase">University
                                        Notices</span>
                                    <div class="w-2 h-2 rounded-full bg-primary" title="Unread"></div>
                                </div>
                                <span class="text-body-sm text-on-surface-variant">Oct 18, 2023</span>
                            </div>
                            <h4 class="font-headline-sm text-headline-sm text-on-surface mb-2">Convocation 2023 – Call
                                for Staff Volunteers</h4>
                            <p class="text-body-sm text-on-surface-variant mb-4 line-clamp-2">The Office of the
                                Registrar is inviting applications from interested staff members to serve on various
                                sub-committees for the upcoming graduation ceremony scheduled for December...</p>
                            <div class="flex items-center justify-between pt-4 border-t border-surface-variant">
                                <div class="flex items-center gap-4">
                                    <span class="text-body-sm flex items-center gap-1 text-on-surface-variant"><span
                                            class="material-symbols-outlined text-sm">event</span> 15 Dec, 2023</span>
                                </div>
                                <button
                                    class="text-primary font-label-md flex items-center gap-1 hover:gap-2 transition-all">Read
                                    Full Circular <span
                                        class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Sidebar Widgets -->
                <div class="col-span-12 lg:col-span-4 space-y-gutter">
                    <!-- Policy Updates Widget -->
                    <div class="bg-white border border-outline-variant rounded-xl overflow-hidden card-shadow">
                        <div
                            class="p-4 border-b border-surface-variant flex items-center justify-between bg-surface-container-low">
                            <h3 class="font-label-md text-label-md text-primary uppercase">Recent Policy Updates</h3>
                            <span class="material-symbols-outlined text-primary">policy</span>
                        </div>
                        <div class="p-4 space-y-4">
                            <div class="flex gap-4 items-start group cursor-pointer">
                                <div
                                    class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0 text-primary transition-colors group-hover:bg-primary-container group-hover:text-on-primary-container">
                                    <span class="material-symbols-outlined">description</span>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-body-sm font-bold text-on-surface leading-snug">Data Privacy
                                        Handbook 2023</h5>
                                    <p class="text-[12px] text-on-surface-variant mb-2">Updated 3 days ago • 4.2 MB</p>
                                    <a class="text-primary font-label-md text-label-sm flex items-center gap-1 hover:underline"
                                        href="#">
                                        Download PDF
                                        <span class="material-symbols-outlined text-sm">download</span>
                                    </a>
                                </div>
                            </div>
                            <div class="flex gap-4 items-start group cursor-pointer">
                                <div
                                    class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0 text-primary transition-colors group-hover:bg-primary-container group-hover:text-on-primary-container">
                                    <span class="material-symbols-outlined">description</span>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-body-sm font-bold text-on-surface leading-snug">Teaching Ethics
                                        Framework</h5>
                                    <p class="text-[12px] text-on-surface-variant mb-2">Updated 1 week ago • 1.8 MB</p>
                                    <a class="text-primary font-label-md text-label-sm flex items-center gap-1 hover:underline"
                                        href="#">
                                        Download PDF
                                        <span class="material-symbols-outlined text-sm">download</span>
                                    </a>
                                </div>
                            </div>
                            <div class="flex gap-4 items-start group cursor-pointer">
                                <div
                                    class="w-10 h-10 rounded-lg bg-surface-container-high flex items-center justify-center shrink-0 text-primary transition-colors group-hover:bg-primary-container group-hover:text-on-primary-container">
                                    <span class="material-symbols-outlined">description</span>
                                </div>
                                <div class="flex-1">
                                    <h5 class="text-body-sm font-bold text-on-surface leading-snug">Research Grant
                                        Guidelines</h5>
                                    <p class="text-[12px] text-on-surface-variant mb-2">Updated Oct 12 • 2.5 MB</p>
                                    <a class="text-primary font-label-md text-label-sm flex items-center gap-1 hover:underline"
                                        href="#">
                                        Download PDF
                                        <span class="material-symbols-outlined text-sm">download</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container-lowest border-t border-surface-variant">
                            <button
                                class="w-full text-center text-label-md font-label-md text-primary hover:underline">View
                                All Policies</button>
                        </div>
                    </div>
                    <!-- Campus Image/Atmosphere -->
                    <div class="rounded-xl overflow-hidden h-48 relative shadow-sm group">
                        <img alt="University Campus Atmosphere"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            data-alt="A grand university campus aerial view featuring classical stone academic buildings with a prominent central clock tower. The surrounding landscape is lush with manicured green lawns and mature trees under a clear, bright afternoon sun. The image evokes a sense of tradition, prestige, and institutional authority, aligning with the navy and gold professional academic branding of the portal."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDPsyFD7Trid0AOLrwDt7tVgy1CRb3Fccm3rNRXs9x0YYUvCgOOP6XiKOMt-CJo0eyyahppOppIOWCubKVdZUXmzEa5iBmZdcBtB3V9UPnpZ0ZfIPb6FC1-yjZgzPGqryGtjDhzEeAsfIBJuqW-Iu_EBJgBEtGdhMTW-g4sUol7jIwMRpxUsAkp9p_pSN-rAWdvlgZyiMK4_KhzTqmW6gtGT0cziRpalA6v66QE68uP-9hrRjfbbqd9oZzkqK6D17O22FE63Te5tS8" />
                        <div class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-6">
                            <p class="text-on-primary text-body-sm font-medium">Supporting academic excellence through
                                transparent institutional communication.</p>
                        </div>
                    </div>
                    <!-- Quick Links Widget -->
                    <div class="bg-surface-container-low p-6 rounded-xl border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-on-surface-variant mb-4 uppercase">Departmental
                            Hubs</h3>
                        <div class="flex flex-wrap gap-2">
                            <a class="px-3 py-1 bg-white border border-outline-variant rounded-lg text-label-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors"
                                href="#">College of Science</a>
                            <a class="px-3 py-1 bg-white border border-outline-variant rounded-lg text-label-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors"
                                href="#">Humanities</a>
                            <a class="px-3 py-1 bg-white border border-outline-variant rounded-lg text-label-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors"
                                href="#">Business School</a>
                            <a class="px-3 py-1 bg-white border border-outline-variant rounded-lg text-label-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors"
                                href="#">School of Law</a>
                            <a class="px-3 py-1 bg-white border border-outline-variant rounded-lg text-label-sm font-medium text-on-surface-variant hover:border-primary hover:text-primary transition-colors"
                                href="#">Medical Center</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
