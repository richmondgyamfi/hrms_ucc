<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HR Settings &amp; Configuration | Admin Portal</title>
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
                        "on-primary-fixed-variant": "#343d96",
                        "secondary-container": "#da3433",
                        "on-background": "#191c1e",
                        "inverse-on-surface": "#eff1f3",
                        "surface-container-low": "#f2f4f6",
                        "inverse-surface": "#2d3133",
                        "error-container": "#ffdad6",
                        "surface-container-highest": "#e0e3e5",
                        "surface": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-secondary-fixed-variant": "#930010",
                        "secondary-fixed": "#ffdad6",
                        "surface-variant": "#e0e3e5",
                        "on-error-container": "#93000a",
                        "outline": "#767683",
                        "primary-fixed": "#e0e0ff",
                        "on-surface-variant": "#454652",
                        "on-primary-container": "#8690ee",
                        "inverse-primary": "#bdc2ff",
                        "on-tertiary": "#ffffff",
                        "outline-variant": "#c6c5d4",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#4c3e00",
                        "background": "#f8f9fb",
                        "on-surface": "#191c1e",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "surface-bright": "#f8f9fb",
                        "on-error": "#ffffff",
                        "primary": "#1a237e",
                        "on-tertiary-fixed": "#221b00",
                        "surface-container": "#eceef0",
                        "tertiary-fixed": "#ffe170",
                        "surface-dim": "#d8dadc",
                        "error": "#ba1a1a",
                        "on-primary-fixed": "#000767",
                        "primary-container": "#1a237e",
                        "tertiary": "#705d00",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-container-high": "#e6e8ea",
                        "tertiary-container": "#c9a800",
                        "secondary": "#b6171e",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-tint": "#4c56af",
                        "on-secondary-container": "#fffbff",
                        "surface-container-lowest": "#ffffff",
                        "on-primary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "margin-desktop": "32px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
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
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .custom-shadow {
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.1);
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- TopNavBar -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-container-low flex justify-between items-center w-full px-margin-desktop h-16 fixed top-0 z-50 shadow-sm dark:shadow-none border-b border-outline-variant dark:border-outline">
        <div class="flex items-center gap-4">
            <span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">Admin
                Portal</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="relative hidden md:block">
                <input
                    class="bg-surface-container px-4 py-2 rounded-xl border-none text-body-sm focus:ring-2 focus:ring-primary-fixed-dim w-64"
                    placeholder="Search settings..." type="text" />
            </div>
            <div class="flex items-center gap-4">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container p-2 rounded-full transition-colors"
                    data-icon="notifications">notifications</span>
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container p-2 rounded-full transition-colors"
                    data-icon="help">help</span>
                <span
                    class="material-symbols-outlined text-primary font-bold border-b-2 border-primary cursor-pointer p-2"
                    data-icon="settings">settings</span>
                <div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover"
                        data-alt="A professional headshot of a university administrator, dressed in business attire, looking directly at the camera with a confident and friendly expression. The background is a soft-focus academic hallway with wooden paneling. The lighting is bright and even, reinforcing a light-mode, institutional professional aesthetic."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2GHzz2BkpSLSYHi8X1VWBYk5LgX-kp_d8JKSfOOpR6Nn6oHM1XI9mMZSdlXengbnOUyj5Oc4bjqIsCj0isg1tA84dGqcKyxOxOQl3oy5QHItIs0bAW0DtYmmyP-Ati_9CFYXyS1qxKWqTdiubvpRZG6rA-zQLZ2FRP-6ymAWdlmWL0vW6wckPg80288vKB3qSaMFFlkjtYgjBWvUW04EBHN8CheaqDD_j07MIJDPKDRk-zp-Rse31F7ATCOCdKPoLPd-5DiPQrkQ" />
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="flex flex-col h-screen fixed left-0 top-0 w-64 border-r border-outline-variant dark:border-outline z-40 bg-surface dark:bg-inverse-surface pt-20">
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary flex items-center justify-center rounded-lg">
                    <span class="material-symbols-outlined text-white"
                        data-icon="account_balance">account_balance</span>
                </div>
                <div>
                    <div class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">Human
                        Resources</div>
                    <div class="font-label-md text-label-md text-on-surface-variant">Administrative Division</div>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined" data-icon="groups">groups</span>
                <span class="font-label-md text-label-md">Staff Directory</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined" data-icon="calendar_today">calendar_today</span>
                <span class="font-label-md text-label-md">Leave &amp; Attendance</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined" data-icon="payments">payments</span>
                <span class="font-label-md text-label-md">Contracts &amp; Payroll</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-primary dark:text-primary-fixed font-bold border-r-4 border-secondary bg-surface-container-high rounded-lg group"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings_applications">settings_applications</span>
                <span class="font-label-md text-label-md">System Settings</span>
            </a>
        </nav>
        <div class="p-4">
            <button
                class="w-full py-3 bg-primary text-white font-label-md rounded-xl hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" data-icon="description">description</span>
                Generate Report
            </button>
        </div>
        <div class="px-4 py-6 border-t border-outline-variant mt-auto">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span class="font-label-md text-label-md">Help Center</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="font-label-md text-label-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <!-- Main Content -->
    <main class="ml-64 pt-24 px-8 pb-12 max-w-[1440px]">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-1">HR Settings &amp; Configuration</h1>
                <p class="font-body-md text-body-md text-on-surface-variant">Manage university-wide human resource
                    policies and system defaults.</p>
            </div>
            <div class="flex gap-3">
                <button
                    class="px-6 py-2.5 border border-primary text-primary font-label-md rounded-lg hover:bg-primary/5 transition-colors">Discard</button>
                <button
                    class="px-6 py-2.5 bg-primary text-white font-label-md rounded-lg shadow-md hover:bg-primary-container transition-all active:scale-[0.98]">Save
                    Changes</button>
            </div>
        </div>
        <!-- Settings Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Section 1: Leave & Attendance Policies -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="event_available">event_available</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Leave &amp; Attendance Policies</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Annual Leave Entitlement
                            (Days)</label>
                        <div class="flex items-center gap-4">
                            <input
                                class="w-24 p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                type="number" value="20" />
                            <span class="text-body-sm text-on-surface-variant">Default allocation for all full-time
                                academic staff.</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between p-4 bg-surface-container rounded-lg">
                        <div class="flex flex-col">
                            <span class="font-label-md text-label-md">Study Leave Eligibility</span>
                            <span class="text-body-sm text-on-surface-variant">Must have served 3 years of continuous
                                employment.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input checked="" class="sr-only peer" type="checkbox" />
                            <div
                                class="w-11 h-6 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                            </div>
                        </label>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Leave Carry-forward Limits</label>
                        <div class="flex items-center gap-2">
                            <input
                                class="w-24 p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                type="number" value="5" />
                            <span class="text-body-sm text-on-surface-variant">Maximum days allowed to transfer to next
                                academic year.</span>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section 2: Contract Renewal Management -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="history_edu">history_edu</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Contract Renewal Management</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Renewal Window Open Date</label>
                        <div class="flex items-center gap-4">
                            <div class="relative w-full max-w-xs">
                                <input
                                    class="w-full p-2 pl-4 pr-12 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                    type="number" value="60" />
                                <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-label-sm text-on-surface-variant">Days</span>
                            </div>
                            <span class="text-body-sm text-on-surface-variant">Before contract expiration.</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <p class="font-label-md text-label-md text-on-surface">Automated Notification Triggers</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input checked=""
                                    class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">90 Days</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input checked=""
                                    class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">60 Days</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg cursor-pointer hover:bg-surface transition-colors">
                                <input class="w-4 h-4 text-primary border-outline-variant rounded focus:ring-primary"
                                    type="checkbox" />
                                <span class="font-body-sm">30 Days</span>
                            </label>
                        </div>
                        <p class="text-body-sm text-on-surface-variant italic">Triggers will be sent to both the
                            employee and their line manager.</p>
                    </div>
                </div>
            </section>
            <!-- Section 3: Appraisal System Cycles -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="analytics">analytics</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Appraisal System Cycles</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Review Frequency</label>
                        <select
                            class="w-full p-2.5 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none font-body-md">
                            <option>Annual</option>
                            <option selected="">Semi-Annual</option>
                            <option>Quarterly</option>
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Grace Period (Days)</label>
                        <input
                            class="w-full p-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                            type="number" value="14" />
                    </div>
                    <div class="md:col-span-2 space-y-4">
                        <label class="font-label-md text-label-md text-on-surface">Submission Deadlines</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                                <span
                                    class="font-label-sm uppercase tracking-wider text-on-surface-variant block mb-2">H1
                                    Cycle Deadline</span>
                                <span class="font-headline-sm text-primary">June 30, 2024</span>
                            </div>
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant/20">
                                <span
                                    class="font-label-sm uppercase tracking-wider text-on-surface-variant block mb-2">H2
                                    Cycle Deadline</span>
                                <span class="font-headline-sm text-primary">Dec 31, 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Section 4: Payroll & Benefits -->
            <section class="bg-surface-container-lowest p-6 rounded-xl custom-shadow border border-outline-variant/30">
                <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                    <span class="material-symbols-outlined text-primary p-2 bg-primary/10 rounded-lg"
                        data-icon="account_balance_wallet">account_balance_wallet</span>
                    <h2 class="font-headline-sm text-headline-sm text-primary">Payroll &amp; Benefits</h2>
                </div>
                <div class="space-y-6">
                    <div class="flex flex-col gap-2">
                        <label class="font-label-md text-label-md text-on-surface">Standard Tax Deduction (%)</label>
                        <div class="flex items-center gap-4">
                            <div class="relative w-full max-w-xs">
                                <input
                                    class="w-full p-2 pr-12 border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary/20 focus:border-primary outline-none"
                                    step="0.1" type="number" value="15.5" />
                                <span
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-label-md font-bold text-on-surface-variant">%</span>
                            </div>
                            <span class="text-body-sm text-on-surface-variant">Applied globally across all
                                departments.</span>
                        </div>
                    </div>
                    <div class="p-4 border border-outline-variant/50 rounded-xl space-y-4">
                        <p class="font-label-md text-label-md text-on-surface">Institutional Benefit Eligibility
                            (Wards)</p>
                        <div class="space-y-3">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <div class="mt-1">
                                    <input checked=""
                                        class="w-4 h-4 text-primary border-outline-variant focus:ring-primary"
                                        name="benefit" type="radio" />
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="font-body-md font-medium text-on-surface group-hover:text-primary transition-colors">Tier
                                        1: Full Subsidy</span>
                                    <span class="text-label-sm text-on-surface-variant">Available for staff with 10+
                                        years tenure. Covers tuition &amp; housing.</span>
                                </div>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <div class="mt-1">
                                    <input class="w-4 h-4 text-primary border-outline-variant focus:ring-primary"
                                        name="benefit" type="radio" />
                                </div>
                                <div class="flex flex-col">
                                    <span
                                        class="font-body-md font-medium text-on-surface group-hover:text-primary transition-colors">Tier
                                        2: 50% Subsidy</span>
                                    <span class="text-label-sm text-on-surface-variant">Available for staff with 5+
                                        years tenure. Covers tuition only.</span>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- Footer Visual Hint -->
        <div
            class="mt-12 p-8 bg-surface-container rounded-2xl flex flex-col md:flex-row items-center gap-8 border border-outline-variant/30 overflow-hidden relative">
            <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-primary/5 rounded-full blur-3xl"></div>
            <div class="flex-1 z-10">
                <h3 class="font-headline-sm text-primary mb-2">Institutional Audit Log</h3>
                <p class="font-body-md text-on-surface-variant mb-4">All changes to these settings are recorded for
                    institutional compliance and historical tracking. Last updated by <span
                        class="font-bold">admin_root</span> on Oct 24, 2023.</p>
                <button class="flex items-center gap-2 text-primary font-label-md hover:underline">
                    <span class="material-symbols-outlined" data-icon="receipt_long">receipt_long</span>
                    View Full Audit History
                </button>
            </div>
            <div
                class="w-full md:w-72 h-40 bg-white rounded-xl shadow-sm overflow-hidden z-10 border border-outline-variant">
                <img class="w-full h-full object-cover"
                    data-alt="A macro photograph of an official ivory-colored university certificate with a gold embossed seal in the corner. The lighting is dramatic and focused, highlighting the texture of the paper and the reflective quality of the gold leaf. The background is a dark, navy blue void, creating a stark and professional contrast. Corporate and institutional atmosphere."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuASY33ygP2ymLQZoUGTbpuRXXWcCywqfT1If9M6LFVLKviZVSvsZMWrMBV3fJdEw1hDG-bpt4mEzAskBv6xbVMVEZ9WCFTlbZUOrutvLEetjJP7KEQzYy0NsVgbNjbVgHfr99K4oUfOUvcrUiNVxIYgeU1zTtguOKGKCixVST_F857Z-Cq49tqY6rpBc5_Z3ftLljdsjIvPZsFetW6qkzQVDDPdpjHsNJqTQntsL0ZbQBlTUeQN356oNHxRESTqy-rv-ZaFa6C9jKo" />
            </div>
        </div>
    </main>
    <script>
        // Micro-interactions for buttons
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mousedown', () => {
                button.style.transform = 'scale(0.98)';
            });
            button.addEventListener('mouseup', () => {
                button.style.transform = 'scale(1)';
            });
            button.addEventListener('mouseleave', () => {
                button.style.transform = 'scale(1)';
            });
        });

        // Toggle simulation for switches
        const toggles = document.querySelectorAll('input[type="checkbox"]');
        toggles.forEach(toggle => {
            toggle.addEventListener('change', (e) => {
                const parent = e.target.closest('label');
                if (parent) {
                    parent.classList.toggle('bg-primary/5', e.target.checked);
                }
            });
        });
    </script>
</body>

</html>
