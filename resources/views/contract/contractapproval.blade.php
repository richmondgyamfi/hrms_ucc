<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>HR Contract Monitoring Dashboard - Academic Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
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
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
        }
    </style>
    <!-- CSS and Theme Configuration Injection -->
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

<body class="bg-background text-on-surface">
    <!-- TopNavBar -->
    <header
        class="fixed top-0 left-0 w-full h-16 bg-surface-container-lowest flex justify-between items-center px-margin-desktop z-40 border-b border-outline-variant shadow-sm">
        <div class="flex items-center gap-8">
            <span class="font-headline-sm text-headline-sm font-bold text-primary">Academic Portal</span>
            <div
                class="hidden md:flex items-center bg-surface-container-low rounded-lg px-3 py-1.5 border border-outline-variant">
                <span class="material-symbols-outlined text-outline mr-2" data-icon="search">search</span>
                <input class="bg-transparent border-none focus:ring-0 text-body-sm w-64"
                    placeholder="Search contracts or staff..." type="text">
            </div>
        </div>
        <div class="flex items-center gap-4">
            <button class="p-2 rounded-full hover:bg-surface-container transition-colors relative">
                <span class="material-symbols-outlined text-on-surface-variant"
                    data-icon="notifications">notifications</span>
                <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
            </button>
            <button class="p-2 rounded-full hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" data-icon="help">help</span>
            </button>
            <button class="p-2 rounded-full hover:bg-surface-container transition-colors">
                <span class="material-symbols-outlined text-on-surface-variant" data-icon="settings">settings</span>
            </button>
            <div
                class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center overflow-hidden border border-outline-variant">
                <img alt="Administrator Profile" class="w-full h-full object-cover"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCwaGRrPLvUL6dZTcXKHNvefHck0kTp9kypzRV0cTdTl8KSpDGv7djGgTUXXTEI9cVYDFeNm-ev-JSafrOENhcQWwnduq_zjSmR_ni56HUxeMVybshyegm3Sa9sIW0dkZkRLTV0_1YhzPqtEa2HaiZJZBBYdHXbej5EmKqzyHGlJLR0a5jxMQX4AJJcZux1Jv5BhrhMlr6VBMVsWereaBXx7InjzHHtN4Au4qnlSyVuTtfUdM3-dMWAeC9_gX9nZfeOX-VQAD8VGag">
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low flex flex-col pt-20 pb-8 z-50 border-r border-outline-variant shadow-sm">
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-primary" data-icon="school">school</span>
                </div>
                <div>
                    <h2 class="font-label-md text-label-md text-primary leading-tight">University Admin</h2>
                    <p class="text-xs text-on-surface-variant opacity-70">Institutional Portal</p>
                </div>
            </div>
        </div>
        <nav class="flex-grow px-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="badge">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="event_busy">event_busy</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="font-label-md text-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="font-label-md text-label-md">HR Reports</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="trending_up">trending_up</span>
                <span class="font-label-md text-label-md">Promotions</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 bg-primary text-on-primary rounded-lg shadow-sm transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="history_edu">history_edu</span>
                <span class="font-label-md text-label-md">Contract Renewals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2.5 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="support_agent">support_agent</span>
                <span class="font-label-md text-label-md">Service Requests</span>
            </a>
        </nav>
        <div class="px-4 mt-auto pt-4 border-t border-outline-variant">
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-secondary hover:bg-error-container/20 rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="font-label-md text-label-md">Logout</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="ml-64 pt-20 p-margin-desktop min-h-screen">
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="flex justify-between items-end mb-8">
                <div>
                    <nav class="flex text-xs text-on-surface-variant mb-2 gap-2">
                        <span>Main</span>
                        <span>/</span>
                        <span class="font-semibold text-primary">HR Contract Monitoring</span>
                    </nav>
                    <h1 class="font-headline-lg text-headline-lg text-primary">HR Contract Monitoring Dashboard</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Institutional oversight of
                        academic and administrative employment agreements.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 px-5 py-2.5 border border-primary text-primary rounded-xl font-label-md text-label-md hover:bg-primary/5 transition-all">
                        <span class="material-symbols-outlined text-[20px]" data-icon="upload_file">upload_file</span>
                        Bulk Import Contracts
                    </button>
                    <button
                        class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md shadow-sm hover:opacity-90 transition-all">
                        <span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
                        New Contract
                    </button>
                </div>
            </div>
            <!-- Bento Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-8">
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-error-container/30 rounded-lg">
                            <span class="material-symbols-outlined text-secondary"
                                data-icon="event_upcoming">event_upcoming</span>
                        </div>
                        <span class="text-secondary font-label-md text-label-md">+12%</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                            Expiring in 30 Days</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">42</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-tertiary-fixed/30 rounded-lg">
                            <span class="material-symbols-outlined text-tertiary"
                                data-icon="pending_actions">pending_actions</span>
                        </div>
                        <span class="text-on-surface-variant font-label-md text-label-md">-3%</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                            Pending Renewals</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">128</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-surface-container-high rounded-lg">
                            <span class="material-symbols-outlined text-primary" data-icon="timer">timer</span>
                        </div>
                        <span class="text-on-surface-variant font-label-md text-label-md">Goal: 5d</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">Avg
                            Processing Time</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">6.4d</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-primary p-6 rounded-xl shadow-sm flex flex-col justify-between text-on-primary hover:opacity-95 transition-all">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-white/10 rounded-lg">
                            <span class="material-symbols-outlined" data-icon="verified">verified</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-white/70 font-label-md text-label-md uppercase tracking-wider">Compliance Rate
                        </h3>
                        <p class="text-[32px] font-bold mt-1">98.2%</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Management Queue (Approvals) -->
                <div class="lg:col-span-2 space-y-gutter">
                    <div class="bg-white rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                            <h2 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined" data-icon="rule">rule</span>
                                Management Approval Queue
                            </h2>
                            <button class="text-primary font-label-md text-label-md hover:underline">View All</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Faculty/Staff</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Department</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Expiry Date</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile"
                                                        class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvuhyXESgzSZPyxXdL9TbTcvMoF3b0KiWIxNyAzzQzJUlSJk9CVM5ptIKz-C8_iz5entpRDZfFZPtToiZdap52IeOYW5Q5XuXtkQDCxTXRlue_FnjmPB5rNZ5lpeE28_X7svLctTM3EkvB8myxeSbWujmo4KqqnxiPIQVRW9GcKXaVQ_P_UmGSayfB971T9-_PyoUnSkL3501cJ6HuePPwIwb2OMK7Zd4XqAEZAwFTKlCJ4yE0KzvLzx2TgFqqxjcDf3L_IK4wyUU">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Dr. Julian
                                                        Forrester</div>
                                                    <div class="text-xs text-on-surface-variant">Senior Lecturer (L7)
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Computer
                                            Science</td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-secondary font-semibold">14
                                            Oct 2024</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-error-container text-on-error-container">Critical</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"
                                                    title="Send Notification">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span>
                                                </button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"
                                                    title="Generate Letter">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span>
                                                </button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"
                                                    title="Approve Renewal">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile"
                                                        class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD76ZCpv9fHtZAo3FYnNuEGZY9ltuvAwdIljKR1ryj--JAEKTnjk9VVac_4gwYbB_y27u1RCXZHpAIRtuLIcLqlNDFJszWFjthU15uani3dbMhmC9FfSJA5_9L1Xw7btuOP0bi24M7wdMWemfWCptSwuveEx1EdOUTYw2YHGg6AKOWU2fQfo7sdr7kkPgUuooVPArTYgUlf_LrjNagQsS1fBKu_PS7-W9b38zyDG7YdWiMRMdyYncGkbe4R4qyNUrJw4Q4mAPlv-S8">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Sarah
                                                        Williams</div>
                                                    <div class="text-xs text-on-surface-variant">Lab Coordinator</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Biomedical
                                            Sciences</td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">22 Oct 2024
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-tertiary-fixed text-on-tertiary-fixed">Pending
                                                Review</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span></button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span></button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile"
                                                        class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCRDi46KPK8j8a4KFo-1lXh6L5DVRWYfGGB-MU8zUZnE-93zjWjsBrEC8D2O_4yKhbbTGOJSs8kXM0CPUSzbD2kJIZK7CdZOt6HY9EZpOPMH4GFnMlhUvtrNcZ6GDsHA_44P79cx0CD473axK69K-ZvPpXsrqlKgUzeZazs8YkHa-2zS9g92ifG8uU4AV3BOzH4n6dmZt7OZHlha3gCC_lIlGUrg0RAthwN89LWXZAjTOBE8O5GNgh-4NL0RDY8XtZdb8CfJl50iX4">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Robert
                                                        Kingston</div>
                                                    <div class="text-xs text-on-surface-variant">Assistant Professor
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Mathematics
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">05 Nov 2024
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-surface-container-highest text-on-surface-variant">Drafting</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span></button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span></button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Visual Data Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                            <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Renewal Breakdown</h3>
                            <div class="h-48 flex items-end justify-between px-4 pb-2 border-b border-outline-variant">
                                <div class="w-12 bg-primary rounded-t-lg relative group" style="height: 85%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        85%</div>
                                </div>
                                <div class="w-12 bg-primary/60 rounded-t-lg relative group" style="height: 40%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        40%</div>
                                </div>
                                <div class="w-12 bg-secondary rounded-t-lg relative group" style="height: 15%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        15%</div>
                                </div>
                                <div class="w-12 bg-tertiary-container rounded-t-lg relative group"
                                    style="height: 60%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        60%</div>
                                </div>
                            </div>
                            <div
                                class="flex justify-between mt-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">
                                <span>FT Academic</span>
                                <span>Support Staff</span>
                                <span>Visiting Prof</span>
                                <span>Research</span>
                            </div>
                        </div>
                        <div class="bg-primary-container p-6 rounded-xl shadow-sm relative overflow-hidden group">
                            <div class="relative z-10">
                                <h3 class="text-on-primary font-headline-sm text-headline-sm">Renewal Compliance</h3>
                                <p class="text-on-primary-container text-body-sm mt-2">Generate the monthly compliance
                                    report for the University Senate.</p>
                                <button
                                    class="mt-8 px-6 py-2.5 bg-white text-primary font-label-md text-label-md rounded-xl shadow-sm hover:scale-105 transition-transform flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]"
                                        data-icon="file_download">file_download</span>
                                    Generate Report
                                </button>
                            </div>
                            <span
                                class="material-symbols-outlined absolute -bottom-8 -right-8 text-[160px] text-white/5 rotate-12 group-hover:rotate-0 transition-transform duration-700"
                                data-icon="security">security</span>
                        </div>
                    </div>
                </div>
                <!-- Expiry Calendar & Alerts Sidebar -->
                <div class="lg:col-span-1 space-y-gutter">
                    <!-- Expiry Calendar -->
                    <div class="bg-white rounded-xl shadow-sm border border-outline-variant p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Expiry Calendar</h3>
                            <div class="flex gap-1">
                                <button class="p-1 hover:bg-surface-container rounded transition-colors"><span
                                        class="material-symbols-outlined text-[20px]"
                                        data-icon="chevron_left">chevron_left</span></button>
                                <button class="p-1 hover:bg-surface-container rounded transition-colors"><span
                                        class="material-symbols-outlined text-[20px]"
                                        data-icon="chevron_right">chevron_right</span></button>
                            </div>
                        </div>
                        <div class="text-center font-label-md text-label-md text-primary mb-4">October 2024</div>
                        <div
                            class="grid grid-cols-7 gap-2 text-center text-[11px] font-bold text-on-surface-variant mb-2">
                            <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
                        </div>
                        <div class="grid grid-cols-7 gap-2">
                            <!-- Simple calendar placeholder -->
                            <div class="aspect-square flex items-center justify-center text-[12px] opacity-20">29</div>
                            <div class="aspect-square flex items-center justify-center text-[12px] opacity-20">30</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium bg-surface-container rounded-lg">
                                1</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                2</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                3</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                4</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                5</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                6</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                7</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                8</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                9</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                10</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                11</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                12</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                13</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-bold bg-secondary text-white rounded-lg shadow-sm">
                                14</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                15</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                16</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                17</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                18</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                19</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                20</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                21</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-bold border-2 border-secondary text-secondary rounded-lg">
                                22</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                23</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                24</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                25</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                26</div>
                        </div>
                        <div class="mt-6 space-y-3">
                            <div
                                class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border-l-4 border-secondary">
                                <div class="text-[10px] font-bold text-secondary uppercase">Oct 14</div>
                                <div class="text-[12px] font-medium text-primary">Dr. Julian Forrester Expiry</div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border-l-4 border-tertiary">
                                <div class="text-[10px] font-bold text-tertiary uppercase">Oct 22</div>
                                <div class="text-[12px] font-medium text-primary">Sarah Williams Expiry</div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Actions Cluster -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-4">
                            Bulk Operations</h3>
                        <div class="space-y-3">
                            <button
                                class="w-full flex justify-between items-center p-4 bg-surface-container-low hover:bg-surface-container transition-all rounded-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                        <span class="material-symbols-outlined" data-icon="send">send</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-label-md text-label-md text-primary">Send Notifications</div>
                                        <div class="text-[11px] text-on-surface-variant">42 Staff members pending</div>
                                    </div>
                                </div>
                                <span
                                    class="material-symbols-outlined text-outline group-hover:translate-x-1 transition-transform"
                                    data-icon="chevron_right">chevron_right</span>
                            </button>
                            <button
                                class="w-full flex justify-between items-center p-4 bg-surface-container-low hover:bg-surface-container transition-all rounded-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                        <span class="material-symbols-outlined" data-icon="post_add">post_add</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-label-md text-label-md text-primary">Generate Renewal Letters
                                        </div>
                                        <div class="text-[11px] text-on-surface-variant">Batch process 15 docs</div>
                                    </div>
                                </div>
                                <span
                                    class="material-symbols-outlined text-outline group-hover:translate-x-1 transition-transform"
                                    data-icon="chevron_right">chevron_right</span>
                            </button>
                        </div>
                    </div>
                    <!-- Team Activity -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-4">
                            Approval Feed</h3>
                        <div
                            class="space-y-6 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-[1px] before:bg-outline-variant">
                            <div class="relative pl-10">
                                <div
                                    class="absolute left-0 top-0 w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center ring-4 ring-white">
                                    <span class="material-symbols-outlined text-[14px]"
                                        data-icon="done_all">done_all</span>
                                </div>
                                <p class="text-[13px] font-medium text-primary">Contract Renewed</p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">Dean Approved: Prof. Aris Thorne
                                </p>
                                <p class="text-[10px] text-outline mt-1 uppercase">2 hours ago</p>
                            </div>
                            <div class="relative pl-10">
                                <div
                                    class="absolute left-0 top-0 w-6 h-6 bg-tertiary text-white rounded-full flex items-center justify-center ring-4 ring-white">
                                    <span class="material-symbols-outlined text-[14px]"
                                        data-icon="priority_high">priority_high</span>
                                </div>
                                <p class="text-[13px] font-medium text-primary">Flagged for Review</p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">Budget Variance: Lab Services
                                    Unit</p>
                                <p class="text-[10px] text-outline mt-1 uppercase">5 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Simple interactivity for demonstration
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function() {
                this.classList.add('scale-95');
                setTimeout(() => this.classList.remove('scale-95'), 100);
            });
        });

        // Hover effect for table rows
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.classList.add('bg-surface-container-low');
            });
            row.addEventListener('mouseleave', () => {
                row.classList.remove('bg-surface-container-low');
            });
        });
    </script>
</body>

</html>
