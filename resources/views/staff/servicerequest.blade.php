<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Academic Portal | Service Request Center</title>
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
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        .sidebar-transition {
            transition: all 0.3s ease-in-out;
        }

        .glass-header {
            backdrop-filter: blur(8px);
            background: rgba(255, 255, 255, 0.8);
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        #sidebarNav.sidebar-collapsed {
            width: 4.5rem;
        }

        body.sidebar-collapsed #sidebarNav {
            width: 4.5rem;
        }

        body.sidebar-collapsed #sidebarNav .px-6,
        body.sidebar-collapsed #sidebarNav .px-4 {
            padding-left: 0.75rem !important;
            padding-right: 0.75rem !important;
        }

        body.sidebar-collapsed #sidebarNav nav a {
            justify-content: center;
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            font-size: 0;
        }

        body.sidebar-collapsed #sidebarNav nav a .material-symbols-outlined {
            font-size: 1.5rem;
        }

        body.sidebar-collapsed #sidebarNav .flex.items-center>div,
        body.sidebar-collapsed #sidebarNav .flex.items-center>p,
        body.sidebar-collapsed #sidebarNav .flex.items-center>span:not(.material-symbols-outlined),
        body.sidebar-collapsed #sidebarNav .font-label-md,
        body.sidebar-collapsed #sidebarNav .text-on-surface-variant {
            display: none !important;
        }

        body.sidebar-collapsed #sidebarNav .mt-auto {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }

        body.sidebar-collapsed #pageHeader {
            left: 4.5rem;
        }

        body.sidebar-collapsed main {
            margin-left: 4.5rem;
        }

        html.dark body {
            background-color: #121519;
            color: #eff1f3;
        }

        html.dark .bg-background,
        html.dark .bg-surface-container-low,
        html.dark .bg-surface-container-lowest,
        html.dark .bg-surface-container-high,
        html.dark .bg-surface-container-highest,
        html.dark .bg-surface-container,
        html.dark .bg-white,
        html.dark .bg-surface {
            background-color: #1f2529 !important;
        }

        html.dark .text-on-surface,
        html.dark .text-on-surface-variant,
        html.dark .text-primary,
        html.dark .text-secondary,
        html.dark .text-tertiary,
        html.dark .text-on-primary,
        html.dark .text-on-secondary,
        html.dark .text-on-tertiary,
        html.dark .text-on-error-container {
            color: #eff1f3 !important;
        }

        html.dark .border-outline-variant,
        html.dark .border-outline,
        html.dark .border-t,
        html.dark .border {
            border-color: rgba(255, 255, 255, 0.12) !important;
        }

        html.dark .card-shadow {
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35) !important;
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- SideNavBar Shell -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col pt-4 pb-8 z-50 bg-surface-container-low border-r border-outline-variant w-64 sidebar-transition"
        id="sidebarNav">
        <div class="px-6 mb-8">
            <h1 class="font-headline-sm text-headline-sm font-bold text-primary">University Admin</h1>
            <p class="font-label-md text-label-md text-on-surface-variant opacity-70">Institutional Portal</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>Dashboard
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="badge">badge</span>Staff Records
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="event_busy">event_busy</span>Leave Management
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="assessment">assessment</span>Appraisals
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="analytics">analytics</span>HR Reports
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="trending_up">trending_up</span>Promotions
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="history_edu">history_edu</span>Contract Renewals
            </a>
            <!-- Active Tab: Service Requests -->
            <a class="flex items-center px-4 py-3 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="support_agent">support_agent</span>Service
                Requests
            </a>
        </nav>
        <div class="px-4 mt-auto space-y-1">
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>Settings
            </a>
            <a class="flex items-center px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="logout">logout</span>Logout
            </a>
        </div>
    </aside>
    <!-- TopNavBar Shell -->
    <header
        class="fixed top-0 left-64 right-0 h-16 z-40 flex justify-between items-center px-margin-desktop bg-surface-container-lowest border-b border-outline-variant shadow-sm"
        id="pageHeader">
        <div class="flex items-center gap-4">
            <button id="navToggle" type="button" aria-label="Collapse navigation"
                class="p-2 rounded-full text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <span class="font-headline-sm text-headline-sm font-bold text-primary">Academic Portal</span>
        </div>
        <div class="flex items-center space-x-6">
            <div class="relative group">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors"
                    data-icon="notifications">notifications</span>
                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary opacity-75"></span>
                    <span
                        class="relative inline-flex rounded-full h-4 w-4 bg-secondary text-[10px] items-center justify-center text-white">2</span>
                </span>
            </div>
            <button id="themeToggle" type="button" aria-label="Switch theme"
                class="p-2 rounded-full text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined">dark_mode</span>
            </button>
            <span
                class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors"
                data-icon="help">help</span>
            <span
                class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors"
                data-icon="settings">settings</span>
            <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
                <div class="text-right">
                    <p class="font-label-md text-label-md text-on-surface">Dr. Sarah Jenkins</p>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Administrator</p>
                </div>
                <img alt="Administrator Profile"
                    class="w-10 h-10 rounded-full border border-outline-variant object-cover"
                    data-alt="A professional portrait of a female university administrator in her 40s with a warm smile. She is wearing a dark navy blazer and professional attire. The background is a blurred academic library with soft, warm lighting. The image maintains a high-key, clean institutional aesthetic consistent with a modern corporate UI."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAiMUa94Sro5-4DLVHlvuq0NFH302aWDddj6Uskgva7mlFZnzqYAkPLIwoWoB9exlNiUX2ybixo2DyRsvWl9iF5l3QJPVKW5zvGN_NBKASGu4ZMFCgUSrhc9de7KKESP20nu-v6un_zsokQxfJbwV_0flCwP-ZvO60wk-Nkh3eHVV9HgsnBw_4d252jNZQtQtg5xgTp5ZtbKsv89UA50bfuJops-WvxLCAkt-T8JhEmx9FRNIzQW7Rq2DeL4I1YCTCyoFxBX9exBiU">
            </div>
        </div>
    </header>
    <!-- Main Content Canvas -->
    <main class="ml-64 pt-24 px-margin-desktop pb-12 max-w-[1440px] mx-auto">
        <!-- Hero / Header Section -->
        <div class="mb-10">
            <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Service Request Center</h2>
            <p class="font-body-md text-body-md text-on-surface-variant">Access campus support, procurement, and
                administrative assistance from a single portal.</p>
        </div>
        <!-- Service Catalog: Bento Grid Pattern -->
        <section class="grid grid-cols-1 md:grid-cols-12 gap-gutter mb-12">
            <!-- Main Featured Category -->
            <button
                class="md:col-span-8 group relative overflow-hidden bg-white p-8 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:-translate-y-1"
                onclick="openModal('IT Support')">
                <div class="relative z-10">
                    <div class="bg-primary/10 text-primary w-14 h-14 rounded-lg flex items-center justify-center mb-6">
                        <span class="material-symbols-outlined text-3xl" data-icon="computer">computer</span>
                    </div>
                    <h3 class="font-headline-md text-headline-md text-primary mb-2">IT Support</h3>
                    <p class="font-body-md text-body-md text-on-surface-variant max-w-md">Software installations,
                        hardware repairs, network access, and cybersecurity assistance.</p>
                    <div
                        class="mt-8 flex items-center text-primary font-label-md text-label-md group-hover:gap-2 transition-all">
                        Generate Ticket <span class="material-symbols-outlined ml-1"
                            data-icon="arrow_forward">arrow_forward</span>
                    </div>
                </div>
                <div
                    class="absolute right-0 bottom-0 opacity-10 group-hover:scale-110 transition-transform duration-700">
                    <span class="material-symbols-outlined text-[180px]" data-icon="terminal">terminal</span>
                </div>
            </button>
            <!-- Secondary Category -->
            <button
                class="md:col-span-4 group bg-surface-container-highest/30 p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:bg-primary hover:text-on-primary"
                onclick="openModal('Procurement')">
                <div
                    class="bg-white/50 group-hover:bg-on-primary/20 w-12 h-12 rounded-lg flex items-center justify-center mb-4 transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="shopping_cart">shopping_cart</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm mb-2">Procurement</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant group-hover:text-on-primary/80">Supplies,
                    equipment requisitions, and vendor management.</p>
            </button>
            <!-- Bottom Row Categories -->
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('Maintenance')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="build">build</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Maintenance</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Facilities, repairs, cleaning, and utility
                    issues.</p>
            </button>
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('HR Services')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="groups">groups</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">HR Services</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Benefits, payroll queries, and training
                    requests.</p>
            </button>
            <button
                class="md:col-span-4 group bg-white p-6 rounded-xl card-shadow border border-outline-variant text-left transition-all hover:border-primary"
                onclick="openModal('Administrative')">
                <div
                    class="bg-surface-container text-on-surface-variant w-12 h-12 rounded-lg flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-on-primary transition-colors">
                    <span class="material-symbols-outlined text-2xl" data-icon="description">description</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-primary mb-2">Administrative</h3>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Room bookings, travel coordination, and
                    documentation.</p>
            </button>
        </section>
        <!-- Active Tickets Section -->
        <section>
            <div class="flex items-center justify-between mb-6">
                <h3 class="font-headline-md text-headline-md text-primary">My Active Tickets</h3>
                <div class="flex gap-2">
                    <button
                        class="px-4 py-2 bg-surface-container rounded-lg font-label-md text-label-md text-on-surface-variant hover:bg-surface-container-high transition-colors">All
                        Tickets</button>
                    <button
                        class="px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-sm">Filter</button>
                </div>
            </div>
            <div class="bg-white rounded-xl card-shadow border border-outline-variant overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Ticket ID</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Request Type</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Status</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Priority</th>
                            <th
                                class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                Last Updated</th>
                            <th class="px-6 py-4"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        <!-- Ticket Row 1 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-9421</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="computer">computer</span>
                                    <span class="font-body-md text-body-md text-on-surface">Software Upgrade (Adobe
                                        Suite)</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-[12px] font-bold uppercase">In
                                    Progress</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="flex items-center gap-1 font-label-md text-label-md text-secondary">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_3"
                                        style="font-variation-settings: 'FILL' 1;">stat_3</span>
                                    Critical
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">2 hours ago</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                        <!-- Ticket Row 2 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-8854</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="shopping_cart">shopping_cart</span>
                                    <span class="font-body-md text-body-md text-on-surface">New Lab Monitor (Dell
                                        27")</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-[12px] font-bold uppercase">Assigned</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_2">stat_2</span>
                                    Medium
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Yesterday</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                        <!-- Ticket Row 3 -->
                        <tr class="hover:bg-surface-container-lowest transition-colors">
                            <td class="px-6 py-4 font-body-md text-body-md font-semibold">#SR-8320</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary-container"
                                        data-icon="build">build</span>
                                    <span class="font-body-md text-body-md text-on-surface">HVAC Filter
                                        Replacement</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-[12px] font-bold uppercase">Submitted</span>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant">
                                    <span class="material-symbols-outlined text-sm" data-icon="stat_1">stat_1</span>
                                    Low
                                </span>
                            </td>
                            <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Aug 14, 2023</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-primary hover:underline font-label-md text-label-md">View
                                    Details</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="bg-surface-container-low px-6 py-4 flex items-center justify-between">
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Showing 3 of 12 active requests</p>
                    <div class="flex gap-4">
                        <button
                            class="material-symbols-outlined p-2 hover:bg-surface-container-high rounded-lg transition-colors"
                            data-icon="chevron_left">chevron_left</button>
                        <button
                            class="material-symbols-outlined p-2 hover:bg-surface-container-high rounded-lg transition-colors"
                            data-icon="chevron_right">chevron_right</button>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <!-- Ticket Generation Modal -->
    <div class="fixed inset-0 z-[100] hidden items-center justify-center p-4" id="ticketModal">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-primary/40 backdrop-blur-sm" onclick="closeModal()"></div>
        <!-- Modal Content -->
        <div
            class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
            <div
                class="px-8 py-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
                <div>
                    <h2 class="font-headline-md text-headline-md text-primary" id="modalCategoryTitle">Generate Ticket
                    </h2>
                    <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Service
                        Request Form</p>
                </div>
                <button
                    class="w-10 h-10 rounded-full hover:bg-surface-container flex items-center justify-center transition-colors"
                    onclick="closeModal()">
                    <span class="material-symbols-outlined" data-icon="close">close</span>
                </button>
            </div>
            <form class="p-8 space-y-6">
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-2">Problem Description</label>
                    <textarea
                        class="w-full rounded-lg border-outline-variant focus:ring-2 focus:ring-tertiary-fixed focus:border-primary h-32 p-4 font-body-md text-body-md"
                        placeholder="Please provide specific details about your request or issue..."></textarea>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface mb-2">Priority Level</label>
                        <select
                            class="w-full rounded-lg border-outline-variant focus:ring-2 focus:ring-tertiary-fixed focus:border-primary p-3 font-body-md text-body-md">
                            <option value="low">Low - Minor inconvenience</option>
                            <option selected="" value="medium">Medium - Affects daily work</option>
                            <option value="high">High - Immediate attention needed</option>
                            <option value="critical">Critical - Service breakdown</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-label-md text-label-md text-on-surface mb-2">Service
                            Department</label>
                        <input
                            class="w-full rounded-lg bg-surface-container border-none p-3 font-body-md text-body-md text-on-surface-variant font-semibold"
                            id="modalCategoryInput" readonly="" type="text">
                    </div>
                </div>
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-2">Attachments</label>
                    <div
                        class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
                        <span
                            class="material-symbols-outlined text-4xl text-on-surface-variant mb-2 group-hover:text-primary transition-colors"
                            data-icon="upload_file">upload_file</span>
                        <p class="font-label-md text-label-md text-on-surface mb-1">Click to upload or drag and drop
                        </p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">PNG, JPG, PDF, or DOCX (max 10MB)
                        </p>
                    </div>
                </div>
                <div class="flex gap-4 pt-4">
                    <button
                        class="flex-1 py-4 border border-outline-variant rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container transition-colors"
                        onclick="closeModal()" type="button">
                        Cancel
                    </button>
                    <button
                        class="flex-1 py-4 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-lg hover:shadow-xl transition-all active:scale-[0.98]"
                        type="submit">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script>
        function openModal(category) {
            const modal = document.getElementById('ticketModal');
            const title = document.getElementById('modalCategoryTitle');
            const input = document.getElementById('modalCategoryInput');

            title.innerText = category + ' Ticket';
            input.value = category;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            const modal = document.getElementById('ticketModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        // Handle Escape Key for Modal
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeModal();
        });

        const themeToggle = document.getElementById('themeToggle');

        const updateThemeIcon = (theme) => {
            const icon = themeToggle?.querySelector('.material-symbols-outlined');
            if (!icon) return;
            if (theme === 'dark') {
                icon.textContent = 'light_mode';
                themeToggle.setAttribute('aria-label', 'Switch to light mode');
            } else {
                icon.textContent = 'dark_mode';
                themeToggle.setAttribute('aria-label', 'Switch to dark mode');
            }
        };

        const applyTheme = (theme) => {
            document.documentElement.classList.toggle('dark', theme === 'dark');
            document.documentElement.classList.toggle('light', theme !== 'dark');
            localStorage.setItem('theme', theme);
            updateThemeIcon(theme);
        };

        const getStoredTheme = () => {
            return localStorage.getItem('theme') ||
                (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        };

        const toggleTheme = () => {
            const current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
            applyTheme(current === 'dark' ? 'light' : 'dark');
        };

        const navToggle = document.getElementById('navToggle');

        const updateNavIcon = (collapsed) => {
            const icon = navToggle?.querySelector('.material-symbols-outlined');
            if (!icon) return;
            icon.textContent = collapsed ? 'chevron_right' : 'menu';
            navToggle.setAttribute('aria-label', collapsed ? 'Expand navigation' : 'Collapse navigation');
        };

        const toggleNavigation = () => {
            const collapsed = document.body.classList.toggle('sidebar-collapsed');
            updateNavIcon(collapsed);
        };

        themeToggle?.addEventListener('click', toggleTheme);
        navToggle?.addEventListener('click', toggleNavigation);

        document.addEventListener('DOMContentLoaded', () => {
            applyTheme(getStoredTheme());
            updateNavIcon(document.body.classList.contains('sidebar-collapsed'));
        });
    </script>
</body>

</html>
