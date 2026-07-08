<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Ward Verification &amp; Benefit Eligibility - AdminPortal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            vertical-align: middle;
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #767683;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#191c1e",
                        "on-secondary-fixed": "#410003",
                        "primary": "#000666",
                        "surface": "#f8f9fb",
                        "surface-bright": "#f8f9fb",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#e6e8ea",
                        "surface-container": "#eceef0",
                        "secondary-container": "#da3433",
                        "on-background": "#191c1e",
                        "tertiary": "#705d00",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-container": "#4c3e00",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container-highest": "#e0e3e5",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "on-primary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-surface-variant": "#454652",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-error": "#ffffff",
                        "surface-tint": "#4c56af",
                        "background": "#f8f9fb",
                        "secondary-fixed": "#ffdad6",
                        "surface-dim": "#d8dadc",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-primary": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-fixed-dim": "#ffb3ac",
                        "outline-variant": "#c6c5d4",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "primary-fixed": "#e0e0ff",
                        "secondary": "#b6171e",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-secondary-container": "#fffbff",
                        "on-primary-container": "#8690ee",
                        "tertiary-fixed": "#ffe170",
                        "inverse-surface": "#2d3133",
                        "primary-container": "#1a237e",
                        "on-secondary-fixed-variant": "#930010",
                        "outline": "#767683",
                        "on-secondary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "max-width": "1440px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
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
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-surface text-on-surface font-body-md overflow-hidden">
    <!-- TopNavBar Shell -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-dim text-primary dark:text-primary-fixed shadow-sm flex justify-between items-center w-full px-margin-desktop h-16 fixed top-0 z-50 border-b border-outline-variant dark:border-outline">
        <div class="flex items-center gap-4">
            <img alt="University Crest" class="h-10"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAghbtq4XO9di0OXjLc5u9rtn4Z3GgpsoBRGFrZuHATYf_yNLJTPSTJj3jrG4urOr93Y6LrUWn0OH7WkfCYddzfX3V1N5500MB-ziqm5b3LY9aFxGP2VxKsRvQy21N0rpDV6nkoGhtXm2NSiQk8Hp50ygp4pmP-mkAYbfLqyjCIQNENQOJRRZ5GvdQTHeLUEy4obSB2vo5Aalzb_XBS-QMKB9QJU6LUkbGHk-h-BHOvJQ608kP7lyXmGmG9tQRMIaGriMrv_QS_hZE" />
            <h1 class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed tracking-tight">
                AdminPortal</h1>
        </div>
        <div class="hidden md:flex flex-1 max-w-md mx-8">
            <div class="relative w-full">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input
                    class="w-full pl-10 pr-4 py-2 bg-surface-container rounded-xl border-none focus:ring-2 focus:ring-primary text-body-sm"
                    placeholder="Search staff or records..." type="text" />
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button class="p-2 rounded-full hover:bg-surface-container-low transition-colors text-on-surface-variant">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="p-2 rounded-full hover:bg-surface-container-low transition-colors text-on-surface-variant">
                <span class="material-symbols-outlined">settings</span>
            </button>
            <button class="p-2 rounded-full hover:bg-surface-container-low transition-colors text-on-surface-variant">
                <span class="material-symbols-outlined">help</span>
            </button>
            <div class="ml-4 flex items-center gap-3 pl-4 border-l border-outline-variant">
                <div class="text-right hidden sm:block">
                    <p class="text-label-md font-label-md text-on-surface">Admin User</p>
                    <p class="text-label-sm font-label-sm text-on-surface-variant">HR Management</p>
                </div>
                <img alt="User Profile Avatar" class="w-8 h-8 rounded-full bg-surface-container-high"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2dPvdYrCB0VAJVinXmmTNCsvdmelUCLDjSFOUKv_oEpNOGxb6KvMPUhNehdsGA5Sb_XcZaZsn_1IA3PwfHYNy78n9kxs8zZallGv6dcyBRScDLqToVbijGmWEpq8vNUpruEq8n_AbilMF4rejbIZyPbVwcRn9y9e-Ig8rJ-TbIn5yFWitg4Hz57qJzeL3D62MCryiREIZF6ZmKKI0mOu53hGeNVL2cydPqt-FZPYL8l-NyOo1VwYMBGB6GwTFILgnsqOU9cXzaZg" />
            </div>
        </div>
    </header>
    <div class="flex h-screen pt-16">
        <!-- SideNavBar Shell -->
        <aside
            class="bg-surface-container-low dark:bg-surface-container text-primary dark:text-primary-fixed fixed left-0 top-0 h-screen flex flex-col pt-20 pb-8 px-4 z-40 border-r border-outline-variant dark:border-outline w-64">
            <div class="mb-8 px-2">
                <h2 class="text-headline-sm font-headline-sm font-bold text-primary dark:text-primary-fixed">University
                    Portal</h2>
                <p class="text-label-sm font-label-sm text-on-surface-variant">HR Administration</p>
            </div>
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-3 py-3 text-on-surface-variant hover:text-primary transition-all rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-label-md font-label-md">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 text-on-surface-variant hover:text-primary transition-all rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined">badge</span>
                    <span class="text-label-md font-label-md">Staff Records</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 text-on-surface-variant hover:text-primary transition-all rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined">card_membership</span>
                    <span class="text-label-md font-label-md">Benefit Management</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 bg-primary-container dark:bg-primary-fixed-dim text-on-primary-container dark:text-on-primary-fixed font-semibold rounded-lg scale-95 duration-200"
                    href="#">
                    <span class="material-symbols-outlined">fact_check</span>
                    <span class="text-label-md font-label-md">Verification Queue</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-3 text-on-surface-variant hover:text-primary transition-all rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined">analytics</span>
                    <span class="text-label-md font-label-md">Reports</span>
                </a>
            </nav>
            <div class="pt-4 border-t border-outline-variant">
                <a class="flex items-center gap-3 px-3 py-3 text-on-surface-variant hover:text-error transition-all rounded-lg"
                    href="#">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-label-md font-label-md">Sign Out</span>
                </a>
            </div>
        </aside>
        <!-- Main Content Area -->
        <main class="flex-1 ml-64 overflow-y-auto bg-surface p-margin-desktop">
            <div class="max-w-max-width mx-auto">
                <!-- Page Header -->
                <div class="mb-8">
                    <h2 class="text-headline-lg font-headline-lg text-primary">Verification &amp; Benefits Eligibility
                    </h2>
                    <p class="text-body-md text-on-surface-variant">Manage and verify ward registrations to determine
                        institutional benefit eligibility.</p>
                </div>
                <div class="grid grid-cols-12 gap-gutter items-start">
                    <!-- Main Queue - Bento Grid Layout -->
                    <div class="col-span-12 lg:col-span-8 space-y-6">
                        <!-- Statistics Row -->
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div
                                class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center">
                                    <span class="material-symbols-outlined">pending_actions</span>
                                </div>
                                <div>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Pending</p>
                                    <p class="text-headline-sm font-headline-sm text-primary">24</p>
                                </div>
                            </div>
                            <div
                                class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-lg bg-tertiary-container text-on-tertiary-container flex items-center justify-center">
                                    <span class="material-symbols-outlined">update</span>
                                </div>
                                <div>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Average
                                        Time</p>
                                    <p class="text-headline-sm font-headline-sm text-tertiary">1.2 Days</p>
                                </div>
                            </div>
                            <div
                                class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant shadow-sm flex items-center gap-4">
                                <div
                                    class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center">
                                    <span class="material-symbols-outlined">verified</span>
                                </div>
                                <div>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Processed
                                        (Today)</p>
                                    <p class="text-headline-sm font-headline-sm text-secondary">15</p>
                                </div>
                            </div>
                        </div>
                        <!-- Verification List Container -->
                        <div
                            class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                            <div
                                class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                                <h3 class="text-label-md font-label-md text-on-surface uppercase tracking-wider">
                                    Verification Queue</h3>
                                <div class="flex gap-2">
                                    <button
                                        class="px-3 py-1.5 text-label-sm font-label-sm border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">Filter</button>
                                    <button
                                        class="px-3 py-1.5 text-label-sm font-label-sm border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">Sort</button>
                                </div>
                            </div>
                            <div class="divide-y divide-outline-variant">
                                <!-- Entry 1 -->
                                <div class="p-6 hover:bg-surface-container-low transition-colors group cursor-pointer active"
                                    onclick="selectEntry(this, 'John Smith', 'Senior Lecturer', 'Computer Science', 'Emma Smith', 'Daughter')">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-12 h-12 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center text-headline-sm">
                                                JS</div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between">
                                                <h4 class="text-body-md font-semibold text-primary">Dr. John Smith</h4>
                                                <span
                                                    class="bg-tertiary-container text-on-tertiary-container px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-tighter">High
                                                    Priority</span>
                                            </div>
                                            <p class="text-label-sm font-label-sm text-on-surface-variant mb-3">Senior
                                                Lecturer • CS Department • ID: #HR-9920</p>
                                            <div
                                                class="grid grid-cols-2 gap-4 bg-surface-container p-3 rounded-lg border border-outline-variant">
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                        Ward Name</p>
                                                    <p class="text-label-md font-label-md text-on-surface">Emma Smith
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                        Relationship</p>
                                                    <p class="text-label-md font-label-md text-on-surface">Daughter</p>
                                                </div>
                                            </div>
                                            <div class="mt-4 flex flex-wrap gap-3">
                                                <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                    href="#">
                                                    <span
                                                        class="material-symbols-outlined text-[18px]">description</span>
                                                    Birth_Certificate.pdf
                                                </a>
                                                <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                    href="#">
                                                    <span class="material-symbols-outlined text-[18px]">badge</span>
                                                    Staff_ID_Copy.pdf
                                                </a>
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant text-right">2h
                                                ago</span>
                                            <button
                                                class="bg-primary text-white text-label-sm font-label-sm px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Quick
                                                Review</button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Entry 2 -->
                                <div class="p-6 hover:bg-surface-container-low transition-colors group cursor-pointer"
                                    onclick="selectEntry(this, 'Sarah Jenkins', 'Administrator', 'Finance', 'Leo Jenkins', 'Son')">
                                    <div class="flex items-start gap-4">
                                        <div class="flex-shrink-0">
                                            <div
                                                class="w-12 h-12 rounded-full bg-secondary-fixed-dim text-secondary flex items-center justify-center text-headline-sm">
                                                SJ</div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex justify-between">
                                                <h4 class="text-body-md font-semibold text-primary">Sarah Jenkins</h4>
                                                <span
                                                    class="bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-tighter">New
                                                    Entry</span>
                                            </div>
                                            <p class="text-label-sm font-label-sm text-on-surface-variant mb-3">
                                                Administrator • Finance Office • ID: #HR-1044</p>
                                            <div
                                                class="grid grid-cols-2 gap-4 bg-surface-container p-3 rounded-lg border border-outline-variant">
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                        Ward Name</p>
                                                    <p class="text-label-md font-label-md text-on-surface">Leo Jenkins
                                                    </p>
                                                </div>
                                                <div>
                                                    <p class="text-[10px] uppercase font-bold text-on-surface-variant">
                                                        Relationship</p>
                                                    <p class="text-label-md font-label-md text-on-surface">Son</p>
                                                </div>
                                            </div>
                                            <div class="mt-4 flex flex-wrap gap-3">
                                                <a class="flex items-center gap-1.5 text-label-sm font-label-sm text-primary hover:underline"
                                                    href="#">
                                                    <span
                                                        class="material-symbols-outlined text-[18px]">description</span>
                                                    Adoption_Papers.pdf
                                                </a>
                                            </div>
                                        </div>
                                        <div class="flex flex-col gap-2">
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant text-right">5h
                                                ago</span>
                                            <button
                                                class="bg-primary text-white text-label-sm font-label-sm px-4 py-2 rounded-lg hover:opacity-90 transition-opacity">Quick
                                                Review</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="p-4 bg-surface-container-low text-center">
                                <button class="text-label-md font-label-md text-primary hover:underline">View All 24
                                    Pending Verifications</button>
                            </div>
                        </div>
                    </div>
                    <!-- Side Panel: Eligibility & Actions -->
                    <div class="col-span-12 lg:col-span-4 sticky top-24">
                        <div class="bg-white rounded-xl border border-outline-variant shadow-lg overflow-hidden">
                            <div class="bg-primary p-6 text-white">
                                <div class="flex items-center gap-3 mb-1">
                                    <span class="material-symbols-outlined"
                                        style="font-variation-settings: 'FILL' 1;">calculate</span>
                                    <h3 class="text-headline-sm font-headline-sm">Eligibility Check</h3>
                                </div>
                                <p class="text-label-sm opacity-80">Institutional Policy v.2024.1</p>
                            </div>
                            <div class="p-6 space-y-6">
                                <div id="eligibility-details">
                                    <div class="mb-4">
                                        <p class="text-label-sm font-label-sm text-on-surface-variant mb-1">SELECTED
                                            STAFF</p>
                                        <p class="text-body-md font-semibold text-primary" id="panel-staff-name">Dr.
                                            John Smith</p>
                                        <p class="text-label-sm text-on-surface-variant" id="panel-staff-details">
                                            Senior Lecturer • 8 Years Service</p>
                                    </div>
                                    <div
                                        class="p-4 bg-surface-container-low rounded-lg border border-outline-variant space-y-3">
                                        <div class="flex justify-between items-center">
                                            <span class="text-label-md font-label-md text-on-surface-variant">Tuition
                                                Waiver</span>
                                            <span class="text-label-md font-bold text-tertiary">100% ELIGIBLE</span>
                                        </div>
                                        <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                            <div class="bg-tertiary h-full w-full"></div>
                                        </div>
                                        <div class="flex justify-between items-center pt-2">
                                            <span class="text-label-md font-label-md text-on-surface-variant">Health
                                                Coverage</span>
                                            <span class="text-label-md font-bold text-tertiary">PREMIUM PLAN</span>
                                        </div>
                                        <div
                                            class="flex justify-between items-center pt-2 border-t border-outline-variant">
                                            <span class="text-label-md font-label-md text-on-surface-variant">Annual
                                                Allowance</span>
                                            <span class="text-label-md font-bold text-primary">$4,200.00</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="space-y-4 pt-4 border-t border-outline-variant">
                                    <p
                                        class="text-label-sm font-label-sm text-on-surface-variant mb-2 uppercase tracking-widest">
                                        Verification Status</p>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-shrink-0 mt-1">
                                            <span class="material-symbols-outlined text-green-600">check_circle</span>
                                        </div>
                                        <p class="text-label-md text-on-surface">Documents valid &amp; verified by
                                            registrar office.</p>
                                    </div>
                                    <div class="flex items-start gap-3">
                                        <div class="flex-shrink-0 mt-1">
                                            <span class="material-symbols-outlined text-green-600">check_circle</span>
                                        </div>
                                        <p class="text-label-md text-on-surface">Ward relationship confirmed by legal.
                                        </p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-3 pt-4">
                                    <button
                                        class="w-full py-3 bg-primary text-white rounded-lg font-label-md hover:bg-opacity-90 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined">verified_user</span> Approve Enrollment
                                    </button>
                                    <button
                                        class="w-full py-3 bg-white text-primary border border-primary rounded-lg font-label-md hover:bg-primary-container hover:bg-opacity-10 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined">contact_support</span> Request
                                        Clarification
                                    </button>
                                    <button
                                        class="w-full py-3 bg-white text-error border border-error rounded-lg font-label-md hover:bg-error-container hover:bg-opacity-20 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined">cancel</span> Decline Application
                                    </button>
                                </div>
                            </div>
                            <div class="p-4 bg-surface-container text-center">
                                <p class="text-[10px] text-on-surface-variant italic">System Log: Calculation based on
                                    Policy Revised Oct 2023. Manual override available for Department Heads.</p>
                            </div>
                        </div>
                        <!-- Policy Card -->
                        <div
                            class="mt-6 bg-tertiary-container text-on-tertiary-container p-6 rounded-xl border border-tertiary relative overflow-hidden group">
                            <div class="relative z-10">
                                <h4 class="text-label-md font-bold mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined">info</span> POLICY ALERT
                                </h4>
                                <p class="text-label-sm">Benefit eligibility window closes in 4 days for the Winter
                                    Semester. Please prioritize all High-Priority queue items.</p>
                            </div>
                            <div
                                class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-9xl">gavel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <script>
        function selectEntry(element, staffName, role, dept, wardName, relation) {
            // UI state management
            document.querySelectorAll('.cursor-pointer').forEach(el => {
                el.classList.remove('bg-surface-container-low', 'ring-2', 'ring-primary', 'ring-inset');
            });
            element.classList.add('bg-surface-container-low', 'ring-2', 'ring-primary', 'ring-inset');

            // Dynamic panel update
            document.getElementById('panel-staff-name').innerText = staffName;
            document.getElementById('panel-staff-details').innerText = `${role} • ${dept}`;

            // Simulation of data fetching / calculation
            const detailsPanel = document.getElementById('eligibility-details');
            detailsPanel.classList.add('opacity-0');
            setTimeout(() => {
                detailsPanel.classList.remove('opacity-0');
                detailsPanel.classList.add('transition-opacity', 'duration-300');
            }, 50);
        }
    </script>
</body>

</html>
