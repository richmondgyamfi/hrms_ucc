<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Custom Report Builder | Admin Analytics</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-dim": "#d8dadc",
                        "on-background": "#191c1e",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-container": "#4c3e00",
                        "tertiary-container": "#c9a800",
                        "secondary-fixed-dim": "#ffb3ac",
                        "secondary-fixed": "#ffdad6",
                        "on-primary-container": "#8690ee",
                        "on-secondary-fixed-variant": "#930010",
                        "surface": "#f8f9fb",
                        "surface-variant": "#e0e3e5",
                        "on-primary-fixed-variant": "#343d96",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "primary": "#000666",
                        "on-tertiary-fixed-variant": "#544600",
                        "tertiary": "#705d00",
                        "on-surface": "#191c1e",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "primary-fixed": "#e0e0ff",
                        "surface-container-lowest": "#ffffff",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container-high": "#e6e8ea",
                        "surface-container-highest": "#e0e3e5",
                        "on-primary": "#ffffff",
                        "secondary-container": "#da3433",
                        "tertiary-fixed": "#ffe170",
                        "surface-tint": "#4c56af",
                        "surface-container-low": "#f2f4f6",
                        "primary-container": "#1a237e",
                        "on-secondary-fixed": "#410003",
                        "inverse-on-surface": "#eff1f3",
                        "surface-bright": "#f8f9fb",
                        "inverse-primary": "#bdc2ff",
                        "surface-container": "#eceef0",
                        "on-tertiary-fixed": "#221b00",
                        "error": "#ba1a1a",
                        "background": "#f8f9fb",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#454652",
                        "secondary": "#b6171e",
                        "on-primary-fixed": "#000767",
                        "error-container": "#ffdad6",
                        "on-error": "#ffffff",
                        "inverse-surface": "#2d3133"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "base": "8px",
                        "margin-desktop": "32px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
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
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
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
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }
    </style>
</head>

<body class="bg-surface text-on-surface">
    <!-- TopNavBar -->
    <header
        class="flex justify-between items-center w-full px-margin-desktop h-16 sticky top-0 z-50 bg-surface border-b border-outline-variant shadow-sm">
        <div class="flex items-center gap-4">
            <span class="font-headline-sm text-headline-sm font-bold text-primary">Admin Analytics</span>
            <div class="hidden md:flex ml-8 gap-6">
                <a class="text-on-surface-variant hover:bg-surface-container-high transition-colors px-2 py-1 rounded"
                    href="#">Dashboard</a>
                <a class="text-primary font-bold border-b-2 border-primary px-2 py-1" href="#">Reporting</a>
                <a class="text-on-surface-variant hover:bg-surface-container-high transition-colors px-2 py-1 rounded"
                    href="#">Security</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden lg:block">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input
                    class="pl-10 pr-4 py-1.5 rounded-xl border border-outline-variant bg-surface-container-low focus:outline-none focus:border-primary text-body-sm w-64"
                    placeholder="Search data..." type="text" />
            </div>
            <button
                class="material-symbols-outlined text-outline hover:text-primary transition-colors">notifications</button>
            <button
                class="material-symbols-outlined text-outline hover:text-primary transition-colors">settings</button>
            <div class="w-8 h-8 rounded-full overflow-hidden bg-primary-fixed">
                <img alt="Administrator Profile"
                    data-alt="A professional headshot of a senior university administrator in a modern office environment. The lighting is bright and clean, emphasizing a corporate light-mode aesthetic. The color palette consists of soft blues and whites to match an institutional reporting system. High resolution, shallow depth of field, minimalist background."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCZAl3u8xXNvzMEvGuUncu_FBwND1I8T2xQvPYvecPqRRdIv10Z5uC5tgK-iTFCpQPs_2Qz1td7XA4W0qu4ck-CG7zNDdj5FziASfjgbRQ_HIHxr2Dp8ISKNjv1ChTW3yE1gPSoFhjoO0CqYoODM0p-5erL455I25kXPMWVovpO8AFkURc51kKLanidAAKLeCGzuMNqdIK-UShQqIupSSEyVIZRuQ0ysX4wLldjBnOb386PEds9GtcNWHkeawPxSgIEUobLRQRF8gA" />
            </div>
        </div>
    </header>
    <div class="flex">
        <!-- SideNavBar -->
        <nav
            class="flex flex-col fixed left-0 top-0 h-full w-64 pt-20 z-40 bg-surface border-r border-outline-variant duration-200 ease-in-out hidden md:flex">
            <div class="px-6 mb-8">
                <h2 class="font-headline-sm text-headline-sm text-primary">Reporting Center</h2>
                <p class="font-label-md text-label-md text-outline">Management Portal</p>
            </div>
            <div class="flex-1 flex flex-col overflow-y-auto px-2 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span class="font-label-md text-label-md">Leave</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">trending_up</span>
                    <span class="font-label-md text-label-md">Promotion</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">description</span>
                    <span class="font-label-md text-label-md">Contract</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-primary font-bold border-r-4 border-primary bg-primary-fixed-dim/10"
                    href="#">
                    <span class="material-symbols-outlined">history_edu</span>
                    <span class="font-label-md text-label-md">Service</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">payments</span>
                    <span class="font-label-md text-label-md">Payroll</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">groups</span>
                    <span class="font-label-md text-label-md">Demographics</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">assignment_turned_in</span>
                    <span class="font-label-md text-label-md">Appraisals</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">verified_user</span>
                    <span class="font-label-md text-label-md">Clearance</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 rounded text-on-surface-variant hover:bg-surface-container-low transition-all"
                    href="#">
                    <span class="material-symbols-outlined">person_add</span>
                    <span class="font-label-md text-label-md">Ward Registration</span>
                </a>
            </div>
            <div class="p-4 border-t border-outline-variant space-y-1">
                <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-low rounded transition-all"
                    href="#">
                    <span class="material-symbols-outlined">help</span>
                    <span class="font-label-md text-label-md">Help Center</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-low rounded transition-all"
                    href="#">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span class="font-label-md text-label-md">System Logs</span>
                </a>
            </div>
        </nav>
        <!-- Main Content -->
        <main class="flex-1 md:ml-64 p-margin-desktop bg-background min-h-screen">
            <!-- Page Header -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">Custom Report Builder</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">Configure and generate detailed
                        institutional performance reports.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2 rounded-xl border border-primary text-primary font-label-md text-label-md hover:bg-primary-fixed transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">history</span>
                        View History
                    </button>
                    <button
                        class="px-6 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md hover:opacity-90 transition-opacity flex items-center gap-2 shadow-lg">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        Save Template
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-gutter">
                <!-- Report Configuration Card -->
                <div class="xl:col-span-8 space-y-gutter">
                    <div class="bg-surface-container-lowest rounded-xl custom-shadow overflow-hidden">
                        <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                            <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined">tune</span>
                                Report Parameters
                            </h3>
                        </div>
                        <div class="p-8">
                            <form class="space-y-8">
                                <!-- Category & Period -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <div class="space-y-2">
                                        <label class="font-label-md text-label-md text-on-surface-variant">Report
                                            Category</label>
                                        <select
                                            class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-primary-container h-12 bg-surface">
                                            <option>Payroll &amp; Benefits</option>
                                            <option>Staff Leave &amp; Attendance</option>
                                            <option>Academic Promotions</option>
                                            <option>Contract Renewals</option>
                                            <option>Departmental Service Logs</option>
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="font-label-md text-label-md text-on-surface-variant">Reporting
                                            Period</label>
                                        <div class="grid grid-cols-2 gap-2">
                                            <input class="rounded-lg border-outline-variant focus:border-primary h-12"
                                                type="date" />
                                            <input class="rounded-lg border-outline-variant focus:border-primary h-12"
                                                type="date" />
                                        </div>
                                    </div>
                                </div>
                                <!-- Filters -->
                                <div class="space-y-4">
                                    <h4 class="font-label-md text-label-md text-primary uppercase tracking-widest">
                                        Filters</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="space-y-2">
                                            <label
                                                class="font-body-sm text-body-sm text-on-surface-variant">Department</label>
                                            <select
                                                class="w-full rounded-lg border-outline-variant focus:border-primary h-10 text-body-sm">
                                                <option>All Departments</option>
                                                <option>Faculty of Science</option>
                                                <option>Business School</option>
                                                <option>Administrative Services</option>
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <label class="font-body-sm text-body-sm text-on-surface-variant">Staff
                                                Tier</label>
                                            <select
                                                class="w-full rounded-lg border-outline-variant focus:border-primary h-10 text-body-sm">
                                                <option>All Levels</option>
                                                <option>Senior Management</option>
                                                <option>Academic Staff</option>
                                                <option>Support Staff</option>
                                            </select>
                                        </div>
                                        <div class="space-y-2">
                                            <label
                                                class="font-body-sm text-body-sm text-on-surface-variant">Status</label>
                                            <div class="flex gap-2 h-10 items-center">
                                                <label class="flex items-center gap-1.5 cursor-pointer">
                                                    <input checked=""
                                                        class="rounded text-primary focus:ring-primary"
                                                        type="checkbox" />
                                                    <span class="text-body-sm">Active</span>
                                                </label>
                                                <label class="flex items-center gap-1.5 cursor-pointer">
                                                    <input class="rounded text-primary focus:ring-primary"
                                                        type="checkbox" />
                                                    <span class="text-body-sm">Archived</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- Output Format -->
                                <div class="space-y-4 pt-4 border-t border-outline-variant">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Export
                                        Format</label>
                                    <div class="flex flex-wrap gap-4">
                                        <button
                                            class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-primary rounded-xl bg-primary-fixed/20 group hover:bg-primary-fixed/30 transition-all"
                                            type="button">
                                            <span
                                                class="material-symbols-outlined text-primary mb-1 text-3xl">picture_as_pdf</span>
                                            <span class="font-label-md text-label-md text-primary">PDF Document</span>
                                            <span class="text-[10px] text-outline">High fidelity print</span>
                                        </button>
                                        <button
                                            class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-outline-variant rounded-xl hover:border-primary transition-all group"
                                            type="button">
                                            <span
                                                class="material-symbols-outlined text-outline group-hover:text-primary mb-1 text-3xl">table_view</span>
                                            <span
                                                class="font-label-md text-label-md text-on-surface-variant group-hover:text-primary">Excel
                                                Spreadsheet</span>
                                            <span class="text-[10px] text-outline">Data processing</span>
                                        </button>
                                        <button
                                            class="flex-1 min-w-[120px] flex flex-col items-center p-4 border-2 border-outline-variant rounded-xl hover:border-primary transition-all group"
                                            type="button">
                                            <span
                                                class="material-symbols-outlined text-outline group-hover:text-primary mb-1 text-3xl">csv</span>
                                            <span
                                                class="font-label-md text-label-md text-on-surface-variant group-hover:text-primary">CSV
                                                (Raw)</span>
                                            <span class="text-[10px] text-outline">System import</span>
                                        </button>
                                    </div>
                                </div>
                                <!-- Action -->
                                <div class="pt-6 flex justify-end">
                                    <button
                                        class="w-full md:w-auto px-12 py-4 bg-secondary text-on-secondary rounded-xl font-headline-sm text-headline-sm hover:opacity-90 transition-all flex items-center justify-center gap-3 shadow-xl">
                                        <span class="material-symbols-outlined">analytics</span>
                                        Generate Full Report
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- Recent & Side Info -->
                <div class="xl:col-span-4 space-y-gutter">
                    <!-- Quick Stats -->
                    <div class="bg-primary-container p-6 rounded-xl text-on-primary-container custom-shadow">
                        <h4 class="font-label-md text-label-md uppercase mb-4 opacity-80">Report Quota</h4>
                        <div class="flex items-end justify-between mb-2">
                            <span class="font-headline-lg text-headline-lg">14 / 50</span>
                            <span class="text-body-sm">Monthly Usage</span>
                        </div>
                        <div class="w-full bg-primary h-2 rounded-full overflow-hidden">
                            <div class="bg-secondary h-full w-[28%]"></div>
                        </div>
                        <p class="text-xs mt-3 italic opacity-70">Reset occurs in 12 days</p>
                    </div>
                    <!-- Scheduled Reports -->
                    <div class="bg-surface-container-lowest rounded-xl custom-shadow p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h4 class="font-label-md text-label-md text-primary">Auto-Schedules</h4>
                            <button class="text-secondary text-xs hover:underline">Manage</button>
                        </div>
                        <ul class="space-y-4">
                            <li
                                class="flex items-center gap-4 p-3 rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer">
                                <div
                                    class="w-10 h-10 rounded bg-tertiary-fixed flex items-center justify-center text-on-tertiary-fixed">
                                    <span class="material-symbols-outlined">event_repeat</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-label-md text-label-md">Monthly Payroll</p>
                                    <p class="text-[11px] text-outline">Next: Oct 30, 2023</p>
                                </div>
                            </li>
                            <li
                                class="flex items-center gap-4 p-3 rounded-lg bg-surface hover:bg-surface-container-low transition-colors cursor-pointer">
                                <div
                                    class="w-10 h-10 rounded bg-secondary-fixed flex items-center justify-center text-on-secondary-fixed">
                                    <span class="material-symbols-outlined">schedule</span>
                                </div>
                                <div class="flex-1">
                                    <p class="font-label-md text-label-md">Weekly Leave Stats</p>
                                    <p class="text-[11px] text-outline">Next: Friday, 4 PM</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- Recent Reports Table -->
                <div class="xl:col-span-12">
                    <div class="bg-surface-container-lowest rounded-xl custom-shadow overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Recently Generated Reports</h3>
                            <div class="flex gap-2">
                                <button
                                    class="p-2 rounded hover:bg-surface-container-high material-symbols-outlined text-outline">filter_list</button>
                                <button
                                    class="p-2 rounded hover:bg-surface-container-high material-symbols-outlined text-outline">refresh</button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead class="bg-surface-container-low border-b border-outline-variant">
                                    <tr>
                                        <th
                                            class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                            Report Name</th>
                                        <th
                                            class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                            Category</th>
                                        <th
                                            class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                            Generated Date</th>
                                        <th
                                            class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                            Size</th>
                                        <th
                                            class="px-6 py-4 text-left font-label-md text-label-md text-on-surface-variant">
                                            Status</th>
                                        <th
                                            class="px-6 py-4 text-right font-label-md text-label-md text-on-surface-variant">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="material-symbols-outlined text-red-600">picture_as_pdf</span>
                                                <span
                                                    class="font-body-md text-body-md">Q3_Faculty_Payroll_Summary</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">Payroll</td>
                                        <td class="px-6 py-4 text-body-sm text-outline">Oct 14, 2023, 09:12 AM</td>
                                        <td class="px-6 py-4 text-body-sm">2.4 MB</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button
                                                    class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="material-symbols-outlined text-green-700">table_view</span>
                                                <span class="font-body-md text-body-md">Staff_Attendance_Week41</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">Leave</td>
                                        <td class="px-6 py-4 text-body-sm text-outline">Oct 13, 2023, 03:45 PM</td>
                                        <td class="px-6 py-4 text-body-sm">840 KB</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button
                                                    class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span class="material-symbols-outlined text-outline">description</span>
                                                <span
                                                    class="font-body-md text-body-md">Full_Staff_Demographics_Audit</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">Demographics</td>
                                        <td class="px-6 py-4 text-body-sm text-outline">Oct 12, 2023, 11:20 AM</td>
                                        <td class="px-6 py-4 text-body-sm">--</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-800 text-[10px] font-bold uppercase tracking-wider">Processing</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button
                                                    class="material-symbols-outlined text-outline cursor-not-allowed opacity-50 p-1 rounded">download</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">stop_circle</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <span
                                                    class="material-symbols-outlined text-red-600">picture_as_pdf</span>
                                                <span
                                                    class="font-body-md text-body-md">Promotion_Eligibility_Final</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">Promotion</td>
                                        <td class="px-6 py-4 text-body-sm text-outline">Oct 11, 2023, 05:30 PM</td>
                                        <td class="px-6 py-4 text-body-sm">1.1 MB</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 rounded-full bg-green-100 text-green-800 text-[10px] font-bold uppercase tracking-wider">Ready</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <button
                                                    class="material-symbols-outlined text-primary hover:bg-primary-fixed p-1 rounded transition-colors">download</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-surface-container-high p-1 rounded transition-colors">visibility</button>
                                                <button
                                                    class="material-symbols-outlined text-outline hover:bg-error-container hover:text-error p-1 rounded transition-colors">delete</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div
                            class="p-4 border-t border-outline-variant bg-surface-container-low flex justify-between items-center">
                            <span class="text-body-sm text-outline">Showing 4 of 128 reports</span>
                            <div class="flex gap-1">
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-outline hover:bg-surface-container transition-colors"><span
                                        class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded bg-primary text-on-primary font-label-md text-label-md">1</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container transition-colors font-label-md text-label-md">2</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-on-surface-variant hover:bg-surface-container transition-colors font-label-md text-label-md">3</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-outline hover:bg-surface-container transition-colors"><span
                                        class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Micro-interactions Script -->
    <script>
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', function() {
                this.style.opacity = '0.8';
            });
            el.addEventListener('mouseup', function() {
                this.style.opacity = '1';
            });
            el.addEventListener('mouseleave', function() {
                this.style.opacity = '1';
            });
        });

        // Simple format selector logic
        const formatButtons = document.querySelectorAll('[type="button"].flex-1');
        formatButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                formatButtons.forEach(b => {
                    b.classList.remove('border-primary', 'bg-primary-fixed/20');
                    b.classList.add('border-outline-variant');
                    b.querySelector('span:first-child').classList.remove('text-primary');
                    b.querySelector('span:first-child').classList.add('text-outline');
                    b.querySelector('span.font-label-md').classList.remove('text-primary');
                    b.querySelector('span.font-label-md').classList.add('text-on-surface-variant');
                });
                btn.classList.add('border-primary', 'bg-primary-fixed/20');
                btn.classList.remove('border-outline-variant');
                btn.querySelector('span:first-child').classList.add('text-primary');
                btn.querySelector('span:first-child').classList.remove('text-outline');
                btn.querySelector('span.font-label-md').classList.add('text-primary');
                btn.querySelector('span.font-label-md').classList.remove('text-on-surface-variant');
            });
        });
    </script>
</body>

</html>
