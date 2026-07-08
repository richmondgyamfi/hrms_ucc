<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Staff Circulars Feed | Admin Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-bright": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-primary-fixed": "#000767",
                        "tertiary-fixed": "#ffe170",
                        "on-surface": "#191c1e",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-container": "#c9a800",
                        "surface-tint": "#4c56af",
                        "primary-fixed-dim": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-container": "#da3433",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "surface-container-high": "#e6e8ea",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-surface": "#2d3133",
                        "inverse-primary": "#bdc2ff",
                        "on-primary-container": "#8690ee",
                        "on-tertiary-container": "#4c3e00",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "surface-dim": "#d8dadc",
                        "primary-fixed": "#e0e0ff",
                        "background": "#f8f9fb",
                        "surface": "#f8f9fb",
                        "primary-container": "#1a237e",
                        "on-primary-fixed-variant": "#343d96",
                        "on-primary": "#ffffff",
                        "primary": "#000666",
                        "secondary-fixed": "#ffdad6",
                        "surface-container": "#eceef0",
                        "on-background": "#191c1e",
                        "on-surface-variant": "#454652",
                        "secondary": "#b6171e",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "tertiary": "#705d00",
                        "on-secondary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e0e3e5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1440px",
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
        }

        .sidebar-active {
            background-color: #1a237e;
            color: #8690ee;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.08);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 10px;
        }
    </style>
</head>

<body class="text-on-surface">
    <!-- SideNavBar Shell -->
    <aside
        class="flex flex-col fixed left-0 top-0 h-screen p-base w-64 border-r border-outline-variant bg-surface-container-low dark:bg-surface-container-highest shadow-sm z-50">
        <div class="flex items-center gap-3 mb-10 px-4">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcDW9Dq-rSIlf5q3zG4K42H1bFlkD0k73R6hmVN-isQ6wFVbPR0F--slL6We-YceMUbdvbztoJ6247kcNRK5H-GXe9OYT_yRVkQJ48hrqZRbyD7QTDFnJOtH0F0kM9pVt78smYyjaeIrB_vrHkDX3kf3E3MHS2WD81El_NGum4P-d_GPfH-mWMPwgKeL3yI76v_gLTkPEpjRbQtnig9braP2dj3t1DbK9Tj-Zo8N31qfgK2UJExe2r4KTWNUbfBcEKvlFP_27hvjo" />
            <div>
                <h1 class="font-headline-sm text-headline-sm text-primary leading-tight">University Portal</h1>
                <p class="text-body-sm text-on-surface-variant opacity-70">Staff Administration</p>
            </div>
        </div>
        <nav class="flex flex-col gap-2">
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <!-- Circulars Active State -->
            <a class="flex items-center gap-3 bg-primary-container text-on-primary-container dark:bg-primary dark:text-on-primary rounded-xl px-4 py-3 transition-all duration-150 scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">campaign</span>
                <span class="font-label-md text-label-md">Circulars</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
        </nav>
        <div class="mt-auto p-4 bg-surface-container rounded-xl">
            <div class="flex items-center gap-3 mb-2">
                <span class="material-symbols-outlined text-primary">info</span>
                <span class="font-label-md text-label-md">Need Help?</span>
            </div>
            <p class="text-body-sm text-on-surface-variant">Access the IT support helpdesk or view staff guidelines.</p>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen bg-surface-bright">
        <!-- TopNavBar Shell -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-20 bg-surface-bright dark:bg-surface-dim border-b border-outline-variant dark:border-outline sticky top-0 z-40">
            <div class="flex items-center gap-6 flex-1">
                <div class="relative w-full max-w-md">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="w-full bg-surface-container-low border-none rounded-full py-2 pl-10 pr-4 text-body-md focus:ring-2 focus:ring-primary-container transition-all"
                        placeholder="Search announcements..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4 ml-gutter">
                <button
                    class="p-2 hover:bg-surface-container rounded-full text-on-surface-variant transition-colors duration-200">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <div
                    class="h-10 w-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold overflow-hidden cursor-pointer hover:opacity-90 transition-opacity">
                    <img alt="User Profile" class="w-full h-full object-cover"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCm0JHWQvCe2L63R47iRMFy7n_JQq5P7j5YyonpOx44m1NEw6U14AQDmMHuHD-KFkxISQeFf8ODoVLRmQagzcMlwSr6JID-nb3Zrtx-9ETqDgo5tkLrlvCNk6-0NeR83-ecnsSYsRhCQcNyUrAdvu9GGQYmxycrBw7bkG0k-IGhaJ8JY9wZewaSjTuD4uemUnFmJe3PY1J3GTd9hmAqi0q-oG1NrJPaq6ohxU2TCKCCiwPHi-0ekgwqyy43GXCKCLLQCG95hDueP_I" />
                </div>
            </div>
        </header>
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
                            <div
                                class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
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
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex items-end p-6">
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
    <script>
        // Simple search interaction
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('scale-[1.02]');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('scale-[1.02]');
        });

        // Add some atmospheric hover effects for the feed cards
        const cards = document.querySelectorAll('.bg-white.p-6.rounded-xl');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.borderColor = '#1a237e';
            });
            card.addEventListener('mouseleave', () => {
                card.style.borderColor = '';
            });
        });
    </script>
</body>

</html>
