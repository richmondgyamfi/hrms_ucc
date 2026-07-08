<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Academica Promos | Promotion Management System</title>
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
                        "surface": "#f8f9fb",
                        "primary": "#000666",
                        "tertiary-container": "#c9a800",
                        "on-background": "#191c1e",
                        "inverse-primary": "#bdc2ff",
                        "surface-bright": "#f8f9fb",
                        "secondary": "#b6171e",
                        "primary-fixed": "#e0e0ff",
                        "on-primary-fixed": "#000767",
                        "on-tertiary": "#ffffff",
                        "on-surface": "#191c1e",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-secondary": "#ffffff",
                        "surface-dim": "#d8dadc",
                        "outline": "#767683",
                        "tertiary": "#705d00",
                        "surface-container": "#eceef0",
                        "on-surface-variant": "#454652",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-fixed": "#ffdad6",
                        "primary-container": "#1a237e",
                        "on-tertiary-fixed-variant": "#544600",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary-container": "#4c3e00",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f2f4f6",
                        "on-primary-container": "#8690ee",
                        "tertiary-fixed": "#ffe170",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a",
                        "outline-variant": "#c6c5d4",
                        "surface-variant": "#e0e3e5",
                        "background": "#f8f9fb",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-surface": "#2d3133",
                        "secondary-container": "#da3433",
                        "on-error": "#ffffff",
                        "surface-tint": "#4c56af",
                        "on-tertiary-fixed": "#221b00",
                        "on-secondary-container": "#fffbff",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-fixed-variant": "#930010",
                        "surface-container-highest": "#e0e3e5",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-container-high": "#e6e8ea"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "margin-mobile": "16px",
                        "base": "8px",
                        "max-width": "1440px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {
                            "lineHeight": "24px",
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
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="text-on-background">
    <!-- SideNavBar (Shared Component) -->
    <aside
        class="h-screen w-64 fixed left-0 top-0 bg-surface border-r border-outline-variant shadow-sm flex flex-col py-base z-[60]">
        <div class="px-6 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center overflow-hidden">
                <img alt="University Crest" class="w-full h-full object-cover"
                    data-alt="A professional university crest emblem in deep academic navy blue with gold accents, set against a clean white background. The style is classic and heraldic, conveying a sense of authority, tradition, and established institutional excellence in higher education."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuC8Ge8QXpUdUc74FG8Kzm5buGKxUaYLoVXTUEQ3SQSC0gvY1p5UO0PAo3u5BGaS2k8my4cGBOznGxJiNTcsuPTnYb4Vv5KklINZpvA5_TIkZI2LmriPL3xi0JUQKZrqAdwkf60Bj8LlffYOnSpW1-n8FTUffE8wSz007VXp9QAinGiUd1wLcSkyD7ZsbXi8O1cFH7h0X4m8Q7CJLTYYSVy57L6-SsY-RktpbcfcEZp562QzdPXg6eSAkyRyFBqiLwUtzUHYGnDZCM8">
            </div>
            <div>
                <h1 class="font-headline-md text-headline-md font-bold text-primary">Academica Promos</h1>
                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase tracking-wider">Academic Affairs
                </p>
            </div>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <!-- Dashboard Tab (Active) -->
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-primary font-bold border-r-4 border-primary bg-primary-fixed transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-body-md text-body-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="description">description</span>
                <span class="font-body-md text-body-md">Applications</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="assignment_turned_in">assignment_turned_in</span>
                <span class="font-body-md text-body-md">Review Queue</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings_applications">settings_applications</span>
                <span class="font-body-md text-body-md">HR Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="font-body-md text-body-md">Reports</span>
            </a>
        </nav>
        <div class="px-6 py-4">
            <button
                class="w-full py-3 bg-primary text-white rounded-xl font-bold shadow-md hover:opacity-90 transition-all flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">add_circle</span>
                New Application
            </button>
        </div>
        <div class="px-4 mt-auto border-t border-outline-variant pt-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span class="font-body-md text-body-md">Support</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-secondary hover:opacity-80 transition-colors duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="font-body-md text-body-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen">
        <!-- TopAppBar (Shared Component) -->
        <header
            class="sticky top-0 z-50 h-16 bg-surface-container-lowest border-b border-outline-variant flex justify-between items-center px-margin-desktop shadow-sm">
            <div class="flex items-center">
                <span class="font-headline-sm text-headline-sm font-bold text-primary">Promotion Management
                    System</span>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden lg:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container rounded-full border-none focus:ring-2 focus:ring-primary w-64 text-label-md"
                        placeholder="Search applications..." type="text">
                </div>
                <div class="flex items-center gap-4 text-on-surface-variant">
                    <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined"
                            data-icon="notifications">notifications</span></button>
                    <button class="hover:text-primary transition-colors"><span class="material-symbols-outlined"
                            data-icon="account_circle">account_circle</span></button>
                    <img alt="User Avatar" class="w-8 h-8 rounded-full border border-outline-variant"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuC3Qc-9hxxzEM7TyRHroLFUVyOG1-0StvJ9D7LzNkeABWMO5kA8oWNIQIseJ-ycQtfAwvgHawRqEpKHAT0Cevd2Vpn2yVeDlpS8sz4tkBh41X77eL-xkfhntepgGMWenMYH_8-xTB7lyrN--oyBeL-DndkB9jaF-WXe90HcFoND-TNKSGgdhHkvV3g-jxH3jXIyqOy7OQNfzg6BetksYnHWvJrpD37kM7WV2DYINF6M5AszBmkMsny1R08bdBi2cdcWXiRyXODn0yM">
                </div>
            </div>
        </header>
        <div class="p-margin-desktop max-w-[1440px] mx-auto space-y-gutter">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">HR Promotion Dashboard</h2>
                    <p class="text-body-lg text-on-surface-variant">Manage the 2024-2025 academic promotion cycle and
                        eligibility rules.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div
                        class="bg-tertiary-container/10 text-tertiary px-4 py-2 rounded-full border border-tertiary-container flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-tertiary"></span>
                        </span>
                        <span class="text-label-md font-bold uppercase tracking-tight">Cycle Active: Window Open</span>
                    </div>
                </div>
            </div>
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Promotion Cycle Setup (Col 1-4) -->
                <section class="col-span-12 lg:col-span-4 space-y-gutter">
                    <div
                        class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Cycle Setup</h3>
                            <span class="material-symbols-outlined text-primary">calendar_month</span>
                        </div>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant uppercase">Start
                                    Date</label>
                                <div
                                    class="flex items-center gap-2 p-3 bg-surface rounded-lg border border-outline-variant">
                                    <span class="material-symbols-outlined text-outline text-sm">event</span>
                                    <span class="font-body-md text-body-md">September 01, 2024</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant uppercase">End
                                    Date</label>
                                <div
                                    class="flex items-center gap-2 p-3 bg-surface rounded-lg border border-outline-variant">
                                    <span class="material-symbols-outlined text-outline text-sm">event_busy</span>
                                    <span class="font-body-md text-body-md">November 15, 2024</span>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-outline-variant">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-body-sm">Days Remaining</span>
                                    <span class="font-bold text-primary">42 Days</span>
                                </div>
                                <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                    <div class="bg-primary h-full w-3/4"></div>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 border-2 border-primary text-primary rounded-lg font-bold hover:bg-primary hover:text-white transition-all">
                                Update Window
                            </button>
                        </div>
                    </div>
                    <!-- Eligibility Configuration -->
                    <div
                        class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Eligibility Config</h3>
                            <span class="material-symbols-outlined text-primary">rule</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Years in Rank</p>
                                    <p class="text-body-sm text-on-surface-variant">Minimum requirement</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">5</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Min. Publications</p>
                                    <p class="text-body-sm text-on-surface-variant">Peer-reviewed journals</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">12</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Service Score</p>
                                    <p class="text-body-sm text-on-surface-variant">Committee participation</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">B+</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Promotion Statistics (Col 5-12) -->
                <section class="col-span-12 lg:col-span-8 space-y-gutter">
                    <div
                        class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Application Volume &amp;
                                Approval Rates</h3>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-primary rounded-full"></div>
                                    <span class="text-label-sm">Volume</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-secondary rounded-full"></div>
                                    <span class="text-label-sm">Approval Rate</span>
                                </div>
                                <select class="bg-surface border-none text-label-sm rounded-lg focus:ring-primary">
                                    <option>Last 3 Cycles</option>
                                    <option>Last 5 Cycles</option>
                                </select>
                            </div>
                        </div>
                        <!-- Simulated Chart -->
                        <div class="h-64 flex items-end justify-between gap-4 px-2">
                            <!-- Science -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[80%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[65%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Sciences</span>
                            </div>
                            <!-- Engineering -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[95%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[82%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Engineering</span>
                            </div>
                            <!-- Humanities -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[60%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[75%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Humanities</span>
                            </div>
                            <!-- Medicine -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[85%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[50%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Medicine</span>
                            </div>
                            <!-- Business -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[70%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[90%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Business</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-6 mt-8 border-t border-outline-variant pt-6">
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Total
                                    Applications</p>
                                <p class="text-headline-md font-bold text-primary">342</p>
                                <p class="text-body-sm text-tertiary flex items-center gap-1"><span
                                        class="material-symbols-outlined text-sm">trending_up</span> 12% vs last year
                                </p>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Avg.
                                    Processing Time</p>
                                <p class="text-headline-md font-bold text-primary">18 Days</p>
                                <p class="text-body-sm text-secondary flex items-center gap-1"><span
                                        class="material-symbols-outlined text-sm">schedule</span> +2 days delay</p>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Projected
                                    Closures</p>
                                <p class="text-headline-md font-bold text-primary">Dec 20</p>
                                <p class="text-body-sm text-on-surface-variant">On schedule</p>
                            </div>
                        </div>
                    </div>
                    <!-- Final Approval Processing List -->
                    <div
                        class="bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant/30 overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Final HR Approval Queue</h3>
                            <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-label-sm font-bold">14
                                Pending Actions</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-surface">
                                    <tr class="text-left border-b border-outline-variant">
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Candidate</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Dept / Level</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Review Score</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Status</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img alt="Candidate" class="w-10 h-10 rounded-full"
                                                    data-alt="A professional headshot of a female professor in her late 40s, with a friendly and intelligent expression. She is wearing formal academic attire, including a blazer. The background is a brightly lit, blurred university hallway. The style is crisp and corporate with high-end photography qualities, matching a light-mode academic dashboard aesthetic."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyFjGSNrhcP0TWxGj-smzkrknM5c3HvCY2xoWd_dhRua5udsMLonVZNUQh6Z8cQwMX3rcZ3QVZjM5_2hxKGicQPGd5cGh4K9gu67k9tFYXOleozh3NijB0i8y4nntTe1FQU-4gfwKcb4FwnNiQu1WbRYUk8VPCtPw6ciIqzIYny5y64qQGyhBGo2kqze9kHReEJh7bIdiW4xTu7KduJh7h_VoD0H5tIOfcSuUNy32x1HGDh3RnKBiohqYbjZGX-O7SNUJXZ0tx_Cw">
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Dr. Elena Rodriguez
                                                    </p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-4492</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Molecular Biology</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Full Professor</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.9</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img alt="Candidate" class="w-10 h-10 rounded-full"
                                                    data-alt="A professional headshot of a male professor in his early 50s, wearing glasses and a crisp dress shirt. He has a thoughtful and composed demeanor. The lighting is soft and natural, suggesting a modern office environment. The image is rendered with a high-fidelity, clean corporate look suitable for a premium academic software interface."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBGXQX1D5Lj5a_t8zukHLcQzu8wld0pS5OerjX-iup4rRG8bVKmoMYUyv9Cc9wM_ncgx28mE49akvf4Uo90izfzeGLvx8ASaT94MGs839n18WWabiNYUHvZAIDpj7SA3BnaDfQqbMLjKpOieLrenJQuvz_dQnpXUxD9wdOy3rYaT0R6_4DrmL9CVAovTs10sBGB6kgOFAfFSS4I4PMm5LxwYteODIqWRB4VHj3kMzxd1uEji1wU9D_rrq3qCElv92iPNxenNSCbLRc">
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Prof. Marcus Kovic
                                                    </p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-5120</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Cybersecurity</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Associate Prof.</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span
                                                        class="material-symbols-outlined text-outline-variant text-sm">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.2</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center font-bold text-primary">
                                                    ST</div>
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Dr. Sarah Tan</p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-3811</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Art History</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Full Professor</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 0.5;">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.6</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-surface border-t border-outline-variant text-center">
                            <button class="text-primary font-bold text-label-md hover:underline">View All Pending
                                Approvals (11 more)</button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    <!-- FAB (Suppressed on Dashboard as per logic, but here to show it exists if needed elsewhere) -->
    <!-- <button class="fixed bottom-8 right-8 w-14 h-14 bg-secondary text-white rounded-full shadow-lg flex items-center justify-center hover:scale-110 transition-transform active:scale-95 z-[100]">
        <span class="material-symbols-outlined">edit_square</span>
    </button> -->
    <script>
        // Micro-interactions for charts
        document.querySelectorAll('.group').forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.transform = 'translateY(-4px)';
                item.style.transition = 'transform 0.2s ease-out';
            });
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'translateY(0)';
            });
        });

        // Simple table row interaction
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.tagName !== 'BUTTON') {
                    // Logic for opening application details could go here
                    console.log('Opening application...');
                }
            });
        });
    </script>
</body>

</html>
