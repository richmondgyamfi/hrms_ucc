<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Service Performance &amp; Analytics | Academic Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(224, 228, 232, 0.5);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e0e3e5;
            border-radius: 10px;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#da3433",
                        "tertiary-fixed": "#ffe170",
                        "surface-tint": "#4c56af",
                        "surface-container-low": "#f2f4f6",
                        "on-secondary-fixed": "#410003",
                        "primary-container": "#1a237e",
                        "surface-bright": "#f8f9fb",
                        "inverse-primary": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "surface-container-lowest": "#ffffff",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-high": "#e6e8ea",
                        "on-primary": "#ffffff",
                        "secondary": "#b6171e",
                        "on-primary-fixed": "#000767",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#454652",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#2d3133",
                        "on-error": "#ffffff",
                        "surface-container": "#eceef0",
                        "on-tertiary-fixed": "#221b00",
                        "error": "#ba1a1a",
                        "background": "#f8f9fb",
                        "tertiary-container": "#c9a800",
                        "secondary-fixed-dim": "#ffb3ac",
                        "secondary-fixed": "#ffdad6",
                        "on-primary-container": "#8690ee",
                        "surface-dim": "#d8dadc",
                        "on-background": "#191c1e",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-container": "#4c3e00",
                        "on-surface": "#191c1e",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "primary-fixed": "#e0e0ff",
                        "surface": "#f8f9fb",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "surface-variant": "#e0e3e5",
                        "on-primary-fixed-variant": "#343d96",
                        "tertiary": "#705d00",
                        "primary": "#000666",
                        "on-tertiary-fixed-variant": "#544600"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "base": "8px",
                        "max-width": "1440px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"]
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
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
    <!-- Sidebar Navigation -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col pt-4 pb-8 z-50 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline shadow-sm w-64">
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary flex items-center justify-center rounded-lg">
                    <span class="material-symbols-outlined text-on-primary">school</span>
                </div>
                <div>
                    <h1
                        class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed leading-tight">
                        University Admin</h1>
                    <p class="text-[10px] uppercase tracking-widest text-on-surface-variant">Institutional Portal</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto custom-scrollbar">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">event_busy</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                <span class="font-label-md text-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary dark:bg-primary-container dark:text-on-primary-container rounded-lg"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-md text-label-md">HR Reports</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">trending_up</span>
                <span class="font-label-md text-label-md">Promotions</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">history_edu</span>
                <span class="font-label-md text-label-md">Contract Renewals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">support_agent</span>
                <span class="font-label-md text-label-md">Service Requests</span>
            </a>
        </nav>
        <div class="mt-auto px-3 border-t border-outline-variant pt-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined text-secondary">logout</span>
                <span class="font-label-md text-label-md text-secondary">Logout</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen">
        <!-- Top Navigation -->
        <header
            class="sticky top-0 z-40 bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm h-16 flex justify-between items-center w-full px-margin-desktop">
            <div class="flex items-center flex-1 max-w-md bg-surface-container rounded-full px-4 py-1.5 ml-0">
                <span class="material-symbols-outlined text-on-surface-variant text-[20px]">search</span>
                <input
                    class="bg-transparent border-none focus:ring-0 text-body-sm w-full placeholder:text-on-surface-variant"
                    placeholder="Search analytics or ticket IDs..." type="text">
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors relative">
                    <span class="material-symbols-outlined text-primary">notifications</span>
                    <span
                        class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full border-2 border-surface-container-lowest"></span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-on-surface-variant">help</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-on-surface-variant">settings</span>
                </button>
                <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-primary">Admin User</p>
                        <p class="text-[10px] text-on-surface-variant uppercase">Senior Administrator</p>
                    </div>
                    <img alt="Administrator Profile"
                        class="w-10 h-10 rounded-full border border-outline-variant object-cover"
                        data-alt="A professional headshot of a middle-aged university administrator with a confident smile, wearing a dark navy corporate suit. The lighting is bright and clean, typical of a high-end office environment, with a blurred modern interior in the background. The visual style is sharp, clean-cut, and authoritative, matching a corporate academic portal's aesthetic."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBHJW1AQz_pAYYasGDhPoaGZ9-UvKOnKZrOgq57kzMrUziZaYdY_Ou_9O5pVkqD-riSlToBGKoduFlLkN_Vt3-DHHmEZ--phSq8gnWmrfRMNZQniew7tjmauujMF9mgIqLxsrhDmnrTz00uuFvQuoxz2w4nyFXweQU9luTx3gQTbu8mjOLZ5fTeKyIIlKTxN4fsEgCEML9LlzaH4vELgLUJCPKeojOfUua1bO7upMUOHCYcf191GGOyKmfsrUyupE2uPoBQuzYK8I8">
                </div>
            </div>
        </header>
        <!-- Dashboard Content -->
        <div class="p-margin-desktop max-w-max-width mx-auto">
            <!-- Alert Banner for Escalations -->
            <div
                class="mb-8 flex items-center gap-4 p-4 bg-error-container border-l-4 border-error rounded-lg shadow-sm">
                <span class="material-symbols-outlined text-error text-[32px]">warning</span>
                <div class="flex-1">
                    <h4 class="font-headline-sm text-headline-sm text-on-error-container">Critical SLA Breach Detected
                    </h4>
                    <p class="text-body-sm text-on-error-container opacity-90">14 tickets in 'IT Support' and 6 in
                        'Maintenance' have exceeded the 4-hour initial response window. Immediate escalation required.
                    </p>
                </div>
                <button
                    class="bg-error text-on-error px-4 py-2 rounded-lg font-label-md text-label-md hover:shadow-lg transition-all">View
                    Urgent Tickets</button>
            </div>
            <!-- Page Header -->
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Service Performance &amp; Analytics</h2>
                    <p class="text-on-surface-variant font-body-md mt-1">Real-time monitoring of institutional service
                        levels and operational efficiency.</p>
                </div>
                <div class="flex gap-2">
                    <button
                        class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-all">
                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        Last 30 Days
                    </button>
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Export Report
                    </button>
                </div>
            </div>
            <!-- Key Metrics Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-primary p-2 bg-primary-fixed rounded-lg">confirmation_number</span>
                        <span class="text-label-sm text-green-600 bg-green-50 px-2 py-0.5 rounded-full">+12.5%</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">Total Ticket Volume</p>
                    <p class="text-headline-md font-headline-md mt-1">1,284</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-3/4 h-full bg-primary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-secondary p-2 bg-secondary-fixed rounded-lg">speed</span>
                        <span
                            class="text-label-sm text-secondary bg-error-container px-2 py-0.5 rounded-full">-2.1%</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">SLA Achievement</p>
                    <p class="text-headline-md font-headline-md mt-1">92.4% <span
                            class="text-body-sm text-on-surface-variant font-normal">/ 95% target</span></p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-[92%] h-full bg-secondary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-tertiary p-2 bg-tertiary-fixed rounded-lg">timer</span>
                        <span class="text-label-sm text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Fast</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">Avg. Resolution Time</p>
                    <p class="text-headline-md font-headline-md mt-1">3h 42m</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-1/2 h-full bg-tertiary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-on-surface-variant p-2 bg-surface-container-highest rounded-lg">person_check</span>
                        <span
                            class="text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">Stable</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">First Contact Resolution</p>
                    <p class="text-headline-md font-headline-md mt-1">78.1%</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-[78%] h-full bg-primary-container"></div>
                    </div>
                </div>
            </div>
            <!-- Main Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Ticket Volume by Department -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Ticket Volume by Department</h3>
                        <div class="flex gap-2">
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-primary"></span> IT</span>
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-secondary"></span> Maintenance</span>
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-tertiary"></span> Admin</span>
                        </div>
                    </div>
                    <div class="h-64 flex items-end justify-between gap-4 px-4">
                        <!-- Simulated Bar Chart -->
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 60%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 30%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Mon</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 80%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 40%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Tue</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 55%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 25%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Wed</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 90%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 50%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Thu</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 70%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 60%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Fri</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 20%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 15%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Sat</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80"
                                style="height: 15%"></div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 10%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Sun</p>
                        </div>
                    </div>
                </div>
                <!-- Category Heatmap -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Service Category Heatmap</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="p-4 bg-primary text-on-primary rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">computer</span>
                            <div>
                                <p class="text-label-sm opacity-80">IT Infrastructure</p>
                                <p class="text-headline-sm">High Load</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-secondary-container text-on-secondary-container rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">build</span>
                            <div>
                                <p class="text-label-sm opacity-80">Maintenance</p>
                                <p class="text-headline-sm">Urgent</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-tertiary-container text-on-tertiary-container rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">description</span>
                            <div>
                                <p class="text-label-sm opacity-80">Registrar Ops</p>
                                <p class="text-headline-sm">Moderate</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-surface-container-highest text-on-surface-variant rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">security</span>
                            <div>
                                <p class="text-label-sm opacity-80">Campus Safety</p>
                                <p class="text-headline-sm">Low Load</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Priority Management Table -->
            <div
                class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-primary">Priority Management</h3>
                        <p class="text-body-sm text-on-surface-variant">Recently escalated or high-priority service
                            tickets requiring intervention.</p>
                    </div>
                    <div class="flex gap-2">
                        <div class="bg-surface-container rounded-lg p-1 flex">
                            <button class="px-3 py-1 bg-white rounded-md shadow-sm text-label-md text-primary">All
                                Tickets</button>
                            <button
                                class="px-3 py-1 text-label-md text-on-surface-variant hover:text-primary transition-colors">Assigned
                                to Me</button>
                        </div>
                        <button
                            class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container transition-colors rounded-lg">filter_list</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Ticket ID
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Subject</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Department
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Officer</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">SLA Status
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2940</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">Main Server Room Cooling Failure</p>
                                    <p class="text-xs text-secondary font-bold">Priority: CRITICAL</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">Maintenance</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A portrait of a male campus facility officer wearing a high-visibility utility vest over a light blue shirt. He is in a brightly lit industrial maintenance workshop with tools organized in the background. The aesthetic is clean, professional, and duty-focused with a bright, crisp lighting profile."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOm4kbe-PkYAW7q-RVwBuRj1JZIPmFaYyv3DnUsqYSvzLA62wpnIwb-AYOZbE9e36fYIuLJUWFfwl1vxIhAvjBnJo9S09ZC8hRyQlUmysXMr6nmwRPc9rPyaBuwLe9fxfbuwCNkJX5kEQQgGEKRgjdadmSyVd849zV-QLyNuvGlzYg8_R6w7z8D57s-EpS-8ELM1glww4J7v95X6wJz-ZLko5N_yzI60-INwyfHKDgrE2c7NasQ5ybMSTcZOrrrlgcnyXGcTyqmRE">
                                    <span class="text-body-sm">John D. Miller</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-error font-bold text-xs uppercase flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span> EXCEEDED
                                            BY 45M
                                        </span>
                                        <div class="w-32 h-1 bg-error-container rounded-full"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2942</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">LMS Login Portal Performance Issues</p>
                                    <p class="text-xs text-primary font-bold">Priority: HIGH</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">IT
                                        Support</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A professional headshot of a female IT specialist with a friendly expression. She is wearing a modern headset and a crisp white collared shirt. The background is a soft-focus technology office with cool blue and white tones, creating a highly modern and service-oriented corporate look."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDp8WfOYzUn_9blhuOgGeeu5roOW962oKLLtTeppdvPivb9LUW-sYBzfyJkJMFDMgvOF7Jorm9oxnU3hRtyA5oVzhy0LshbidpvHAhVYtTEFvjlp4-GtslRA04Tzay5RRMoFEm8TKSURkIpUsrzZgaxfFiF-9Xt9PeU_H-KhoAKAt5qJPR41c48Y_0VR7JbOI1If23g79yVMbsVGMR8duMzkLkMRMebKTWGwdX8ny4i6WGYZF18G5IHKjwe-dcdYK_MF-Myao-FRQ4">
                                    <span class="text-body-sm">Sarah Jenkins</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-on-surface-variant font-bold text-xs uppercase">12m
                                            Remaining</span>
                                        <div class="w-32 h-1 bg-surface-container rounded-full overflow-hidden">
                                            <div class="w-[90%] h-full bg-secondary"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2945</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">Faculty Payroll Discrepancy (Dept of Physics)
                                    </p>
                                    <p class="text-xs text-on-surface-variant font-bold">Priority: MEDIUM</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">Finance/HR</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A portrait of a confident African American female administrator in a professional academic setting. She is wearing a grey blazer over a dark top, with a clean and organized library or administrative office blurred in the background. The lighting is soft and professional, emphasizing a reliable and high-trust atmosphere."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtwUpBOY0rKR7g56SkrUpC287Ee0N35T_AFnUmTYSftknzxCxLV4XKbmAjkORnA762OldsLTfsVbn0gHY_rPeJQEo3GgX_ByKWGclgCot285zDmYsBnJjscBJf7bpgkPytMZJdX7gbwgIqy5Olo7hdMARCDa5Q1i7_poNlI109RJIzYPHPoJu9WnHdI4tg5BT-8sQk4SGBRXp176bjYEwpbw4FDpch_35fEv8k08ErHHUsVzob3GQSG2VcGJW4LzIolbLnRKZ7GxY">
                                    <span class="text-body-sm">Dr. Alicia Vance</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-green-600 font-bold text-xs uppercase">On Track</span>
                                        <div class="w-32 h-1 bg-surface-container rounded-full overflow-hidden">
                                            <div class="w-[45%] h-full bg-primary"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="p-4 bg-surface-container-low border-t border-outline-variant flex justify-between items-center">
                    <p class="text-label-sm text-on-surface-variant">Showing 3 of 156 active priority tickets</p>
                    <div class="flex gap-2">
                        <button
                            class="material-symbols-outlined p-1 rounded hover:bg-surface-container transition-colors disabled:opacity-50"
                            disabled="">chevron_left</button>
                        <button
                            class="material-symbols-outlined p-1 rounded hover:bg-surface-container transition-colors">chevron_right</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Floating Action for Quick Ticket Entry (On relevant screens only) -->
    <button
        class="fixed bottom-8 right-8 w-14 h-14 bg-primary text-on-primary rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
        <span class="material-symbols-outlined text-[32px]">add</span>
    </button>
    <script>
        // Simple micro-interaction for bar chart hover
        document.querySelectorAll('.group.cursor-pointer').forEach(barGroup => {
            barGroup.addEventListener('mouseenter', () => {
                barGroup.querySelectorAll('div').forEach(bar => {
                    bar.style.filter = 'brightness(1.1)';
                });
            });
            barGroup.addEventListener('mouseleave', () => {
                barGroup.querySelectorAll('div').forEach(bar => {
                    bar.style.filter = 'brightness(1)';
                });
            });
        });
    </script>
</body>

</html>
