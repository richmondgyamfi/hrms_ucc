<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>University HR Portal - Leave Configuration</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-low": "#f2f4f6",
                        "on-secondary": "#ffffff",
                        "surface": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-secondary-fixed-variant": "#930010",
                        "surface-container-high": "#e6e8ea",
                        "primary-container": "#1a237e",
                        "on-primary-container": "#8690ee",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-bright": "#f8f9fb",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-surface-variant": "#454652",
                        "on-primary-fixed-variant": "#343d96",
                        "primary-fixed": "#e0e0ff",
                        "inverse-primary": "#bdc2ff",
                        "secondary-fixed": "#ffdad6",
                        "tertiary": "#705d00",
                        "inverse-surface": "#2d3133",
                        "on-background": "#191c1e",
                        "on-surface": "#191c1e",
                        "primary": "#000666",
                        "surface-dim": "#d8dadc",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-container": "#4c3e00",
                        "on-primary-fixed": "#000767",
                        "on-secondary-fixed": "#410003",
                        "inverse-on-surface": "#eff1f3",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-tint": "#4c56af",
                        "tertiary-container": "#c9a800",
                        "surface-container": "#eceef0",
                        "error": "#ba1a1a",
                        "on-secondary-container": "#fffbff",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#b6171e",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#ffe170",
                        "primary-fixed-dim": "#bdc2ff",
                        "outline-variant": "#c6c5d4",
                        "secondary-container": "#da3433",
                        "surface-variant": "#e0e3e5",
                        "outline": "#767683",
                        "background": "#f8f9fb",
                        "on-tertiary-fixed": "#221b00",
                        "error-container": "#ffdad6"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "max-width": "1440px",
                        "margin-mobile": "16px",
                        "gutter": "24px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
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

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e0e3e5;
            border-radius: 10px;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="text-on-surface">
    <!-- TopNavBar -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-dim w-full h-16 fixed top-0 z-50 border-b border-outline-variant dark:border-outline shadow-sm">
        <div class="flex justify-between items-center px-margin-desktop w-full max-w-max-width mx-auto h-full">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-10 object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxe0MrkHZrA0EJkwp84en1kuwO8M6_U1KeRKjPIFxmYIIlntJYP7SqOZa-qq8fphh2HV9WVuYFN_rK5mK6DeIjh58JeT2ZrfkFtdslPK9OR_lnn79SLUUb0L9lpxsp2_hYWdshwynxrtl7QEQv64lDctYitrFEY1jkQl_beuqPppqRGZDYrkoyYiH0tYTqtLCpXKhjsYJFKcfbaF8Z2y_RTSqVgmJEAQQCN146ARROzvkbhH0HsXdPUdki7FBWxjruF1nQBwSldrU">
                <span
                    class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">University
                    HR Portal</span>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden md:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container rounded-lg border-none focus:ring-2 focus:ring-primary w-64 text-label-md"
                        placeholder="Search employee records..." type="text">
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="material-symbols-outlined text-primary dark:text-primary-fixed p-2 hover:bg-surface-container-low rounded-full transition-colors cursor-pointer active:scale-95 duration-150">notifications</button>
                    <button
                        class="material-symbols-outlined text-primary dark:text-primary-fixed p-2 hover:bg-surface-container-low rounded-full transition-colors cursor-pointer active:scale-95 duration-150">help</button>
                    <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
                        <div class="text-right hidden sm:block">
                            <p class="font-label-md text-label-md text-on-surface">Administrator</p>
                            <p class="text-label-sm text-on-surface-variant">Profile</p>
                        </div>
                        <div
                            class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold">
                            AD</div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="w-64 h-screen fixed left-0 top-0 z-40 bg-surface-container-low dark:bg-surface-dim border-r border-outline-variant dark:border-outline hidden md:flex flex-col pt-20 py-base px-4 gap-2">
        <div class="mb-6 px-2">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">Human Resources
            </h2>
            <p class="text-label-sm text-on-surface-variant">Academic Admin</p>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">group</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary dark:bg-primary-fixed dark:text-on-primary-fixed rounded-xl active:translate-x-1 duration-200 shadow-md"
                href="#">
                <span class="material-symbols-outlined"
                    style="font-variation-settings: 'FILL' 1;">event_available</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                <span class="font-label-md text-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-md text-label-md">HR Reports</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
        </nav>
        <div class="mt-auto border-t border-outline-variant pt-4 pb-4">
            <button
                class="w-full bg-secondary text-on-secondary py-3 px-4 rounded-xl font-label-md text-label-md hover:opacity-90 transition-opacity mb-4 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">add</span>
                Apply for Leave
            </button>
            <a class="flex items-center gap-3 px-4 py-3 text-error hover:bg-error-container/10 transition-all rounded-xl"
                href="#">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md text-label-md">Logout</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">HR Leave Configuration</h1>
                    <p class="text-body-md text-on-surface-variant">Global parameters and entitlement rules for the
                        academic year 2023/24.</p>
                </div>
                <button
                    class="bg-primary text-on-primary px-6 py-3 rounded-xl font-label-md text-label-md flex items-center gap-2 shadow-lg hover:shadow-xl active:scale-95 transition-all">
                    <span class="material-symbols-outlined">description</span>
                    Generate Leave Letters
                </button>
            </div>
            <!-- Global Reports Summary Cards (Bento Style) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter mb-10">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="p-3 bg-primary-container/10 text-primary rounded-lg material-symbols-outlined">person_off</span>
                        <span
                            class="text-label-sm text-green-600 bg-green-50 px-2 py-1 rounded-full font-bold">+2%</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">Total Staff on Leave</p>
                        <h3 class="font-headline-md text-headline-md text-primary">42 <span
                                class="text-body-sm font-normal text-on-surface-variant">/ 850</span></h3>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="p-3 bg-tertiary-container/10 text-tertiary rounded-lg material-symbols-outlined">pending_actions</span>
                        <span
                            class="text-label-sm text-tertiary bg-tertiary-fixed/20 px-2 py-1 rounded-full font-bold">Action
                            Required</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">Pending Approvals</p>
                        <h3 class="font-headline-md text-headline-md text-tertiary">18</h3>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-4">
                        <span class="p-3 bg-error-container/10 text-error rounded-lg material-symbols-outlined"
                            style="font-variation-settings: 'FILL' 1;">warning</span>
                        <span
                            class="text-label-sm text-error bg-error-container/20 px-2 py-1 rounded-full font-bold">Critical</span>
                    </div>
                    <div>
                        <p class="text-label-md text-on-surface-variant">High Absence Alerts</p>
                        <h3 class="font-headline-md text-headline-md text-error">4 Departments</h3>
                    </div>
                </div>
                <div
                    class="bg-primary text-on-primary p-6 rounded-xl shadow-lg relative overflow-hidden flex flex-col justify-between">
                    <div class="relative z-10">
                        <p class="text-label-md opacity-80 mb-1">Fiscal Year Remaining</p>
                        <h3 class="font-headline-md text-headline-md">112 Days</h3>
                        <div class="mt-4 w-full bg-white/20 h-1.5 rounded-full">
                            <div class="bg-white h-full w-[65%] rounded-full"></div>
                        </div>
                    </div>
                    <span
                        class="material-symbols-outlined absolute -right-4 -bottom-4 text-white/10 text-[120px] pointer-events-none">calendar_today</span>
                </div>
            </div>
            <!-- Configuration Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                <!-- Holiday Management & Leave Types (8 Columns) -->
                <div class="lg:col-span-8 space-y-gutter">
                    <!-- Holiday Management -->
                    <section
                        class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Holiday Management</h2>
                            <button
                                class="text-primary hover:bg-primary/5 px-4 py-2 rounded-lg font-label-md flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">add</span>
                                Add Public Holiday
                            </button>
                        </div>
                        <div class="p-6">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Dec</span>
                                        <span class="text-lg">25</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">Christmas Day</h4>
                                        <p class="text-label-sm text-on-surface-variant">Statutory Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Jan</span>
                                        <span class="text-lg">01</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">New Year's Day</h4>
                                        <p class="text-label-sm text-on-surface-variant">Statutory Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 border border-outline-variant rounded-lg hover:bg-surface-container-low transition-colors cursor-default group">
                                    <div
                                        class="w-12 h-12 bg-primary-container/10 rounded-lg flex flex-col items-center justify-center text-primary font-bold">
                                        <span class="text-[10px] uppercase">Apr</span>
                                        <span class="text-lg">14</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-label-md text-on-surface">Good Friday</h4>
                                        <p class="text-label-sm text-on-surface-variant">Religious Holiday</p>
                                    </div>
                                    <button
                                        class="material-symbols-outlined text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity">edit</button>
                                </div>
                                <div
                                    class="flex items-center gap-4 p-4 bg-surface-container-low border border-dashed border-outline-variant rounded-lg justify-center text-on-surface-variant cursor-pointer hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined mr-2">event_note</span>
                                    <span class="text-label-md">View 8 more holidays</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Leave Type Management -->
                    <section
                        class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                        <div class="px-6 py-4 border-b border-outline-variant">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Leave Type Management</h2>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-surface-container-low border-b border-outline-variant">
                                    <tr>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Leave
                                            Category</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Accrual Rate</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Max
                                            Carryover</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Required Docs</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-blue-100 text-blue-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    beach_access</div>
                                                <span class="font-label-md">Annual Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">1.67 Days/mo</td>
                                        <td class="px-6 py-4 text-body-sm">5 Days</td>
                                        <td class="px-6 py-4 text-body-sm">None</td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-purple-100 text-purple-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    school</div>
                                                <span class="font-label-md">Study Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">As per course</td>
                                        <td class="px-6 py-4 text-body-sm">0 Days</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="text-[10px] bg-tertiary-fixed text-on-tertiary-fixed px-2 py-0.5 rounded uppercase font-bold">Mandatory</span>
                                        </td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-red-100 text-red-700 flex items-center justify-center material-symbols-outlined text-sm">
                                                    medical_services</div>
                                                <span class="font-label-md">Sick Leave</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-body-sm">12 Days/year</td>
                                        <td class="px-6 py-4 text-body-sm">Non-cumulative</td>
                                        <td class="px-6 py-4 text-body-sm">Medical Cert (&gt;2d)</td>
                                        <td class="px-6 py-4"><button
                                                class="material-symbols-outlined text-primary">settings_applications</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
                <!-- Side Panel (4 Columns) -->
                <div class="lg:col-span-4 space-y-gutter">
                    <!-- Leave Balance Configuration -->
                    <section class="bg-white border border-outline-variant rounded-xl shadow-sm p-6">
                        <div class="flex items-center gap-2 mb-6">
                            <span class="material-symbols-outlined text-primary">tune</span>
                            <h2 class="font-headline-sm text-headline-sm text-primary">Entitlement Tool</h2>
                        </div>
                        <div class="space-y-6">
                            <!-- Senior Staff -->
                            <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="font-label-md text-primary">Senior Academic Staff</h4>
                                    <span
                                        class="bg-primary text-on-primary px-2 py-0.5 rounded text-[10px] font-bold">Grade
                                        12+</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-body-sm">Base Annual Balance</span>
                                        <div class="flex items-center gap-2">
                                            <input class="w-16 h-8 text-center border-outline rounded text-label-md"
                                                type="number" value="30">
                                            <span class="text-label-sm text-on-surface-variant">Days</span>
                                        </div>
                                    </div>
                                    <div
                                        class="flex items-center justify-between pt-2 border-t border-outline-variant/50">
                                        <span class="text-body-sm">Exclude Weekends</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input checked="" class="sr-only peer" type="checkbox">
                                            <div
                                                class="w-10 h-5 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Junior Staff -->
                            <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="font-label-md text-primary">Junior Support Staff</h4>
                                    <span
                                        class="bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded text-[10px] font-bold">Grade
                                        1-11</span>
                                </div>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-body-sm">Base Annual Balance</span>
                                        <div class="flex items-center gap-2">
                                            <input class="w-16 h-8 text-center border-outline rounded text-label-md"
                                                type="number" value="20">
                                            <span class="text-label-sm text-on-surface-variant">Days</span>
                                        </div>
                                    </div>
                                    <div
                                        class="flex items-center justify-between pt-2 border-t border-outline-variant/50">
                                        <span class="text-body-sm">Include Weekends</span>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input class="sr-only peer" type="checkbox">
                                            <div
                                                class="w-10 h-5 bg-outline-variant peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-primary">
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary-container text-on-primary-container py-3 rounded-xl font-label-md hover:opacity-90 transition-opacity">
                                Save Global Rules
                            </button>
                        </div>
                    </section>
                    <!-- Quick Insights (Mini-Bento) -->
                    <div class="bg-primary/5 border border-primary/20 rounded-xl p-6 overflow-hidden relative">
                        <h4 class="font-label-md text-primary mb-4 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">auto_awesome</span>
                            Smart Insight
                        </h4>
                        <p class="text-body-sm text-on-surface relative z-10">
                            <strong>Peak Period Alert:</strong> Leave applications typically increase by
                            <strong>40%</strong> during the month of July. System suggests implementing a "First-come,
                            First-served" policy or department quotas for Q3.
                        </p>
                        <div class="absolute -right-6 -bottom-6 opacity-5">
                            <span class="material-symbols-outlined text-[120px]">lightbulb</span>
                        </div>
                    </div>
                    <!-- History / Logs -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6">
                        <h4 class="font-label-md text-on-surface mb-4">Recent Rule Changes</h4>
                        <div class="space-y-4">
                            <div class="flex gap-3">
                                <div class="w-1 h-10 bg-primary rounded-full"></div>
                                <div>
                                    <p class="text-label-sm font-bold">Study Leave Accrual Updated</p>
                                    <p class="text-[11px] text-on-surface-variant">Changed by Admin • 2h ago</p>
                                </div>
                            </div>
                            <div class="flex gap-3">
                                <div class="w-1 h-10 bg-outline-variant rounded-full"></div>
                                <div>
                                    <p class="text-label-sm font-bold">New Holiday Added: Foundation Day</p>
                                    <p class="text-[11px] text-on-surface-variant">System • 1d ago</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Floating Tooltip for Micro-interaction -->
    <div class="fixed bottom-8 right-8 bg-inverse-surface text-inverse-on-surface px-6 py-3 rounded-xl shadow-2xl translate-y-24 transition-transform duration-300 flex items-center gap-3"
        id="save-toast">
        <span class="material-symbols-outlined text-green-400">check_circle</span>
        <span class="font-label-md">Configuration saved successfully!</span>
    </div>
    <script>
        // Simple micro-interaction for the "Save Global Rules" button
        const saveBtn = document.querySelector('button.bg-primary-container');
        const toast = document.getElementById('save-toast');

        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                toast.style.transform = 'translateY(0)';
                setTimeout(() => {
                    toast.style.transform = 'translateY(150%)';
                }, 3000);
            });
        }

        // Search bar interaction
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.classList.add('w-80');
            searchInput.classList.remove('w-64');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.classList.remove('w-80');
            searchInput.classList.add('w-64');
        });
    </script>
</body>

</html>
