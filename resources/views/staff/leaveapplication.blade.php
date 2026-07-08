<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Leave Management - University HR Portal</title>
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
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .workflow-line::before {
            content: '';
            position: absolute;
            top: 24px;
            left: 0;
            width: 100%;
            height: 2px;
            background: #E0E4E8;
            z-index: 0;
        }

        .active-dot {
            background: #000666;
        }

        .pending-dot {
            background: #E0E4E8;
        }
    </style>
</head>

<body class="bg-surface text-on-surface">
    <!-- TopNavBar -->
    <nav
        class="bg-surface-container-lowest dark:bg-surface-dim w-full h-16 fixed top-0 z-50 border-b border-outline-variant dark:border-outline shadow-sm">
        <div class="flex justify-between items-center px-margin-desktop w-full max-w-max-width mx-auto h-full">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-10 object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDxe0MrkHZrA0EJkwp84en1kuwO8M6_U1KeRKjPIFxmYIIlntJYP7SqOZa-qq8fphh2HV9WVuYFN_rK5mK6DeIjh58JeT2ZrfkFtdslPK9OR_lnn79SLUUb0L9lpxsp2_hYWdshwynxrtl7QEQv64lDctYitrFEY1jkQl_beuqPppqRGZDYrkoyYiH0tYTqtLCpXKhjsYJFKcfbaF8Z2y_RTSqVgmJEAQQCN146ARROzvkbhH0HsXdPUdki7FBWxjruF1nQBwSldrU">
                <span
                    class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">University
                    HR Portal</span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="material-symbols-outlined text-outline">search</span>
                    </span>
                    <input
                        class="bg-surface-container rounded-full pl-10 pr-4 py-1.5 text-body-sm border-none focus:ring-2 focus:ring-primary-container w-64"
                        placeholder="Search records..." type="text">
                </div>
                <div class="flex items-center gap-4">
                    <span
                        class="material-symbols-outlined text-primary cursor-pointer hover:bg-surface-container-low transition-colors p-2 rounded-full">notifications</span>
                    <span
                        class="material-symbols-outlined text-primary cursor-pointer hover:bg-surface-container-low transition-colors p-2 rounded-full">help</span>
                    <div class="flex items-center gap-2 ml-4 cursor-pointer">
                        <div
                            class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary font-bold text-label-sm">
                            JD</div>
                        <span class="font-label-md text-on-surface">Profile</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- SideNavBar -->
    <aside
        class="bg-surface-container-low dark:bg-surface-dim w-64 h-screen fixed left-0 top-0 z-40 border-r border-outline-variant dark:border-outline hidden md:flex flex-col h-full py-base px-4 gap-2 pt-20">
        <div class="mb-6 px-2">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Human Resources</h2>
            <p class="font-label-sm text-on-surface-variant">Academic Admin</p>
        </div>
        <nav class="flex-grow space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">group</span>
                <span class="font-label-md">Staff Records</span>
            </a>
            <!-- Active State -->
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary dark:bg-primary-fixed dark:text-on-primary-fixed rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">event_available</span>
                <span class="font-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                <span class="font-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-md">HR Reports</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl active:translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md">Settings</span>
            </a>
        </nav>
        <div class="mt-auto border-t border-outline-variant pt-4">
            <button
                class="w-full bg-secondary text-on-secondary py-3 px-4 rounded-xl font-label-md hover:opacity-90 transition-opacity flex items-center justify-center gap-2 mb-4">
                <span class="material-symbols-outlined">add</span>
                Apply for Leave
            </button>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-xl"
                href="#">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md">Logout</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="md:ml-64 pt-20 px-margin-mobile md:px-margin-desktop pb-margin-desktop max-w-max-width mx-auto">
        <header class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Leave Application</h1>
            <p class="text-body-md text-on-surface-variant">Request time off and track your approval status</p>
        </header>
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
            <!-- Left Column: Form & Balances -->
            <div class="lg:col-span-8 space-y-gutter">
                <!-- Leave Balances Bento Grid -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Annual</p>
                        <h3 class="text-headline-sm font-bold text-primary">22 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-primary h-1 rounded-full w-[70%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Sick</p>
                        <h3 class="text-headline-sm font-bold text-secondary">08 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-secondary h-1 rounded-full w-[40%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Study</p>
                        <h3 class="text-headline-sm font-bold text-tertiary">15 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-tertiary h-1 rounded-full w-[20%]"></div>
                        </div>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Compassionate</p>
                        <h3 class="text-headline-sm font-bold text-on-surface">05 Days</h3>
                        <div class="w-full bg-surface-container-high h-1 rounded-full mt-2">
                            <div class="bg-on-surface h-1 rounded-full w-[0%]"></div>
                        </div>
                    </div>
                </div>
                <!-- Main Application Form -->
                <section class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary">edit_document</span>
                        <h2 class="font-headline-sm text-headline-sm text-primary">Apply for Leave</h2>
                    </div>
                    <form class="space-y-6" id="leave-form">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Leave Type</label>
                                <select
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="leave-type">
                                    <option value="annual">Annual Leave</option>
                                    <option value="study">Study Leave</option>
                                    <option value="sick">Sick Leave</option>
                                    <option value="maternity">Maternity Leave</option>
                                    <option value="compassionate">Compassionate Leave</option>
                                    <option value="special">Special Leave</option>
                                </select>
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Reason for Leave</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    placeholder="Short description" type="text">
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">Start Date</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="start-date" type="date">
                            </div>
                            <div>
                                <label class="font-label-md block mb-2 text-on-surface">End Date</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary h-12"
                                    id="end-date" type="date">
                            </div>
                        </div>
                        <div
                            class="bg-surface p-4 rounded-xl border border-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <p class="font-label-md text-on-surface">Estimated Total Days</p>
                                <p class="text-body-sm text-on-surface-variant italic">Note: Weekends and
                                    University-recognized public holidays are excluded from calculation.</p>
                            </div>
                            <div class="text-center sm:text-right">
                                <span class="text-headline-md font-bold text-primary" id="days-count">0</span>
                                <span class="text-label-md text-on-surface-variant ml-1">Working Days</span>
                            </div>
                        </div>
                        <!-- Workflow Visualizer -->
                        <div class="py-4">
                            <label class="font-label-md block mb-6 text-on-surface">Approval Workflow Path</label>
                            <div class="relative flex justify-between workflow-line">
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full active-dot flex items-center justify-center text-on-primary">
                                        <span class="material-symbols-outlined">person</span>
                                    </div>
                                    <span class="font-label-sm text-primary">Applicant</span>
                                </div>
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full pending-dot flex items-center justify-center text-outline">
                                        <span class="material-symbols-outlined">garage</span>
                                    </div>
                                    <span class="font-label-sm text-on-surface-variant">Immediate Head</span>
                                </div>
                                <div class="relative z-10 flex flex-col items-center gap-2">
                                    <div
                                        class="w-12 h-12 rounded-full pending-dot flex items-center justify-center text-outline">
                                        <span class="material-symbols-outlined">account_balance</span>
                                    </div>
                                    <span class="font-label-sm text-on-surface-variant">HR Department</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-4 pt-4 border-t border-outline-variant">
                            <button
                                class="px-6 py-3 font-label-md text-primary hover:bg-surface-container transition-colors rounded-xl"
                                type="button">Save as Draft</button>
                            <button
                                class="px-8 py-3 font-label-md bg-primary text-on-primary rounded-xl hover:opacity-90 shadow-lg active:scale-95 transition-all"
                                type="submit">Submit Application</button>
                        </div>
                    </form>
                </section>
                <!-- Recent Applications Table -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary">My Recent Applications</h2>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr
                                    class="bg-surface text-label-md text-on-surface-variant border-b border-outline-variant">
                                    <th class="px-6 py-4 font-semibold">LEAVE TYPE</th>
                                    <th class="px-6 py-4 font-semibold">DURATION</th>
                                    <th class="px-6 py-4 font-semibold text-center">DAYS</th>
                                    <th class="px-6 py-4 font-semibold">STATUS</th>
                                    <th class="px-6 py-4 font-semibold text-right">ACTION</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Annual Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 12 Oct
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">24 Oct - 28 Oct</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">5</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-label-sm">Pending</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Sick Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 05 Sep
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">06 Sep - 07 Sep</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">2</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-label-sm">Approved</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="font-label-md text-on-surface">Study Leave</span>
                                            <span class="text-label-sm text-on-surface-variant">Submitted on 15 Aug
                                                2023</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-sm text-on-surface">01 Sep - 15 Sep</td>
                                    <td class="px-6 py-4 text-center font-bold text-primary">11</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-label-sm">Rejected</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <button
                                            class="material-symbols-outlined text-outline hover:text-primary transition-colors">visibility</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            <!-- Right Column: Calendar & Secondary Actions -->
            <aside class="lg:col-span-4 space-y-gutter">
                <!-- Calendar Preview -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="font-label-md text-primary uppercase tracking-widest">October 2023</h2>
                        <div class="flex gap-2">
                            <span
                                class="material-symbols-outlined text-outline cursor-pointer p-1 hover:bg-surface transition-colors rounded">chevron_left</span>
                            <span
                                class="material-symbols-outlined text-outline cursor-pointer p-1 hover:bg-surface transition-colors rounded">chevron_right</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 text-center gap-y-2">
                        <span class="text-label-sm text-on-surface-variant font-bold">M</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">T</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">W</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">T</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">F</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">S</span>
                        <span class="text-label-sm text-on-surface-variant font-bold">S</span>
                        <!-- Calendar Days Example -->
                        <span class="p-2 text-body-sm text-outline">25</span>
                        <span class="p-2 text-body-sm text-outline">26</span>
                        <span class="p-2 text-body-sm text-outline">27</span>
                        <span class="p-2 text-body-sm text-outline">28</span>
                        <span class="p-2 text-body-sm text-outline">29</span>
                        <span class="p-2 text-body-sm text-outline">30</span>
                        <span class="p-2 text-body-sm text-on-surface">1</span>
                        <span class="p-2 text-body-sm text-on-surface">2</span>
                        <span class="p-2 text-body-sm text-on-surface">3</span>
                        <span class="p-2 text-body-sm text-on-surface">4</span>
                        <span class="p-2 text-body-sm text-on-surface">5</span>
                        <span class="p-2 text-body-sm text-on-surface">6</span>
                        <span class="p-2 text-body-sm font-bold text-secondary">7</span> <!-- University Holiday -->
                        <span class="p-2 text-body-sm text-on-surface">8</span>
                        <span class="p-2 text-body-sm text-on-surface">9</span>
                        <span class="p-2 text-body-sm text-on-surface">10</span>
                        <span class="p-2 text-body-sm text-on-surface">11</span>
                        <span class="p-2 text-body-sm bg-primary text-on-primary rounded-full">12</span>
                        <span class="p-2 text-body-sm text-on-surface">13</span>
                        <span class="p-2 text-body-sm text-on-surface">14</span>
                        <span class="p-2 text-body-sm text-on-surface">15</span>
                        <!-- Leave Selection Highlight -->
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">24</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">25</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">26</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">27</span>
                        <span class="p-2 text-body-sm bg-primary-container text-on-primary-container">28</span>
                        <span class="p-2 text-body-sm text-on-surface">29</span>
                        <span class="p-2 text-body-sm text-on-surface">30</span>
                    </div>
                    <div class="mt-6 flex flex-col gap-3 pt-6 border-t border-outline-variant">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-primary-container"></span>
                            <span class="text-label-sm text-on-surface">Requested Period</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-secondary"></span>
                            <span class="text-label-sm text-on-surface">Institutional Holiday</span>
                        </div>
                    </div>
                </div>
                <!-- Guidance Card -->
                <div class="bg-primary text-on-primary p-6 rounded-xl shadow-sm relative overflow-hidden">
                    <div class="relative z-10">
                        <h3 class="font-headline-sm text-headline-sm mb-2">Need Help?</h3>
                        <p class="text-body-sm opacity-90 mb-4">Read the University Leave Policy 2023 for detailed
                            information on study leave bonds and maternity entitlements.</p>
                        <button
                            class="bg-white text-primary px-4 py-2 rounded-lg font-label-md hover:bg-opacity-90 transition-all">Download
                            Policy PDF</button>
                    </div>
                    <span
                        class="material-symbols-outlined absolute -right-4 -bottom-4 text-[120px] opacity-10">policy</span>
                </div>
                <!-- Quick Stats -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant">
                    <h3 class="font-label-md text-primary uppercase tracking-widest mb-4">Admin Announcements</h3>
                    <ul class="space-y-4">
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-secondary text-sm mt-1">info</span>
                            <p class="text-body-sm text-on-surface-variant">Annual leave blackout period starts Dec
                                15th for Exam Processing.</p>
                        </li>
                        <li class="flex gap-3">
                            <span class="material-symbols-outlined text-primary text-sm mt-1">campaign</span>
                            <p class="text-body-sm text-on-surface-variant">Update your immediate supervisor info
                                before submitting new requests.</p>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </main>
    <script>
        // Simple Interaction Logic
        const startDateInput = document.getElementById('start-date');
        const endDateInput = document.getElementById('end-date');
        const daysCountDisplay = document.getElementById('days-count');

        function calculateDays() {
            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);

            if (start && end && end >= start) {
                let count = 0;
                let cur = new Date(start);
                while (cur <= end) {
                    let dayOfWeek = cur.getDay();
                    if (dayOfWeek !== 0 && dayOfWeek !== 6) { // Not Sat or Sun
                        count++;
                    }
                    cur.setDate(cur.getDate() + 1);
                }
                daysCountDisplay.textContent = count;
                daysCountDisplay.classList.add('scale-110', 'text-secondary');
                setTimeout(() => daysCountDisplay.classList.remove('scale-110', 'text-secondary'), 200);
            } else {
                daysCountDisplay.textContent = '0';
            }
        }

        startDateInput.addEventListener('change', calculateDays);
        endDateInput.addEventListener('change', calculateDays);

        // Form Submit Simulation
        document.getElementById('leave-form').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Leave application submitted for approval.');
        });
    </script>
</body>

</html>
