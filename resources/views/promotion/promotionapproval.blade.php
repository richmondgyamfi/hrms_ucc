<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Academic Leadership Review Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            vertical-align: middle;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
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
    </style>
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
                },
            },
        }
    </script>
</head>

<body class="bg-surface font-body-md text-on-surface">
    <!-- SideNavBar -->
    <aside
        class="h-screen w-64 fixed left-0 top-0 bg-surface border-r border-outline-variant shadow-sm flex flex-col py-base z-[60]">
        <div class="px-6 py-4 flex flex-col gap-1">
            <div class="w-10 h-10 bg-primary rounded flex items-center justify-center mb-2">
                <span class="material-symbols-outlined text-white text-2xl">school</span>
            </div>
            <h1 class="font-headline-md text-headline-md font-bold text-primary">Academica Promos</h1>
            <p class="text-body-sm text-on-surface-variant">Academic Affairs</p>
        </div>
        <nav class="mt-6 flex-grow">
            <ul class="space-y-1 px-4">
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors duration-200 rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                        <span class="font-body-md">Dashboard</span>
                    </a>
                </li>
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors duration-200 rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="description">description</span>
                        <span class="font-body-md">Applications</span>
                    </a>
                </li>
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-3 text-primary font-bold border-r-4 border-primary bg-primary-fixed rounded-xl transition-all"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="assignment_turned_in"
                            style="font-variation-settings: 'FILL' 1;">assignment_turned_in</span>
                        <span class="font-body-md">Review Queue</span>
                    </a>
                </li>
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors duration-200 rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined"
                            data-icon="settings_applications">settings_applications</span>
                        <span class="font-body-md">HR Settings</span>
                    </a>
                </li>
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-colors duration-200 rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                        <span class="font-body-md">Reports</span>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="mt-auto px-4 border-t border-outline-variant pt-4 mb-4">
            <button
                class="w-full bg-primary text-on-primary py-3 px-4 rounded-xl font-label-md flex items-center justify-center gap-2 hover:opacity-90 active:scale-95 transition-all mb-4">
                <span class="material-symbols-outlined" data-icon="add">add</span>
                New Application
            </button>
            <ul class="space-y-1">
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="help">help</span>
                        <span class="font-body-md">Support</span>
                    </a>
                </li>
                <li class="">
                    <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high transition-colors rounded-xl"
                        href="#">
                        <span class="material-symbols-outlined" data-icon="logout">logout</span>
                        <span class="font-body-md">Sign Out</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <!-- TopAppBar -->
    <header
        class="flex justify-between items-center w-full px-margin-desktop h-16 ml-64 max-w-[calc(1440px-256px)] bg-surface-container-lowest border-b border-outline-variant shadow-sm sticky top-0 z-50">
        <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Promotion Management System</h2>
        <div class="flex items-center gap-6">
            <div class="hidden md:flex items-center gap-4">
                <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors"
                    href="#">Profile</a>
                <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors"
                    href="#">Help</a>
                <a class="text-on-surface-variant font-label-md hover:text-primary transition-colors relative"
                    href="#">
                    Notifications
                    <span class="absolute -top-1 -right-2 w-2 h-2 bg-secondary rounded-full"></span>
                </a>
            </div>
            <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
            <div class="flex items-center gap-3">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors"
                    data-icon="notifications">notifications</span>
                <div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                    <img alt="User Avatar" class="w-full h-full object-cover"
                        data-alt="A professional headshot of a mature university administrator with graying hair and glasses, wearing a dark blue blazer. The background is a blurred academic office with books and a soft window light, conveying a sense of leadership and authority within an institutional setting."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAYQCBplQOoLKSmS7Ufo_Gx5oTJ7EYnA9qGDxy2C3InUsRGIUvuSiM4W0vYjehGXcrI6xIJKJtqeWTokMY1lQ2c_3S6SOQveyYPHXArMfspyEv8Ra_knTCSl3_bgwOFUCOKBd90SbCl_K_VouuQ0duPP-WzW9GYsuaGG9Odt5VRDHt90GIOXJsebm7O1GJeAOd_rzO6akti8muaJVVh94dPFmLBrKV3Q-gmsSBOYQMv-_c12PwMbPvwzPiBkvOgs1Y89fRMrrhLyJ4">
                </div>
            </div>
        </div>
    </header>
    <!-- Main Content Canvas -->
    <main class="ml-64 p-margin-desktop min-h-[calc(100vh-64px)]">
        <!-- Summary Stats Section -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-margin-desktop">
            <div
                class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">Pending Reviews</p>
                    <h3 class="font-headline-lg text-headline-lg text-primary">12</h3>
                    <p class="text-body-sm text-tertiary mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="history">history</span>
                        4 Priority Cases
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="pending_actions">pending_actions</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">Recommended Today
                    </p>
                    <h3 class="font-headline-lg text-headline-lg text-secondary">03</h3>
                    <p class="text-body-sm text-on-surface-variant mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="check_circle">check_circle</span>
                        Cycle completion: 65%
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="task_alt">task_alt</span>
                </div>
            </div>
            <div
                class="bg-primary p-6 rounded-xl shadow-sm border border-primary flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-primary-fixed mb-1 uppercase tracking-wider">Cycle Deadline</p>
                    <h3 class="font-headline-lg text-headline-lg text-white">Oct 15</h3>
                    <p class="text-body-sm text-primary-fixed mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                        14 Days Remaining
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center text-white group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="calendar_month">calendar_month</span>
                </div>
            </div>
        </section>
        <!-- Review Queue & Content Layout -->
        <div class="grid grid-cols-12 gap-gutter">
            <!-- Left Side: Queue List -->
            <section class="col-span-12 lg:col-span-8">
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center">
                        <h4 class="font-headline-sm text-headline-sm text-primary">Applications Queue</h4>
                        <div class="flex gap-2">
                            <button class="p-2 hover:bg-surface-container rounded-lg transition-colors"><span
                                    class="material-symbols-outlined"
                                    data-icon="filter_list">filter_list</span></button>
                            <button class="p-2 hover:bg-surface-container rounded-lg transition-colors"><span
                                    class="material-symbols-outlined" data-icon="search">search</span></button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-surface-container-low">
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Applicant</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Department</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Target Rank</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <!-- Row 1 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group"
                                    onclick="toggleDetails()">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-bold">
                                                EH</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Dr. Elena Hernandez</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Sep 24, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Cognitive Neuroscience
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-fixed text-on-tertiary-fixed">Associate
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 2 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant flex items-center justify-center font-bold">
                                                JW</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Prof. Julian Weaver</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Sep 28, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Bio-Engineering</td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-fixed text-on-primary-fixed">Full
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 3 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold">
                                                AK</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Dr. Aris Kouris</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Oct 01, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Ancient History</td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-fixed text-on-tertiary-fixed">Associate
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <!-- Right Side: Recent Activity / Announcements -->
            <section class="col-span-12 lg:col-span-4 space-y-gutter">
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface-variant uppercase mb-4 tracking-wider">Quick
                        Actions</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <button
                            class="flex flex-col items-center gap-2 p-4 rounded-xl border border-outline-variant hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary" data-icon="download">download</span>
                            <span class="text-label-sm">Bulk Export</span>
                        </button>
                        <button
                            class="flex flex-col items-center gap-2 p-4 rounded-xl border border-outline-variant hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary" data-icon="mail">mail</span>
                            <span class="text-label-sm">Notify Faculty</span>
                        </button>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface-variant uppercase mb-4 tracking-wider">
                        Review Committee</h4>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img alt="Reviewer" class="w-10 h-10 rounded-full"
                                data-alt="A portrait of a confident female university professor with a professional smile, wearing a sophisticated dark blazer and a white shirt. The lighting is bright and clean, typical of a professional studio portrait, with a neutral gray background that emphasizes her authority and approachability."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZZz1UwRRrm6UtmivW1c6tMRJr9JtMUIt56Xz4obh08FVfs_F8jXLyylkouyBWJT6viojUz0IH3LLjw28JSSiBrTtF2Fs8olxZUV8Caot3qSaLqVcNfC5ubGZw7jLp3V2KDwxAQflO8z0T6Lr4S8MqpIxOzmxwtMcjLYD-dxX9XDhlGjLBqsoVNPU3F6Dsq017k8hhIIVcEfUidP6ZuIuOQgwEd4o7vqiCWTiryBhfcqHQ05zyoyfqAh7wOu783UoV3d8kxT7BrHc">
                            <div>
                                <p class="text-label-md text-on-surface">Dr. Sarah Jenkins</p>
                                <p class="text-label-sm text-on-surface-variant">Committee Chair</p>
                            </div>
                            <span class="ml-auto w-2 h-2 bg-green-500 rounded-full"></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img alt="Reviewer" class="w-10 h-10 rounded-full"
                                data-alt="A portrait of a senior academic male reviewer, appearing thoughtful and experienced. He has short hair and is wearing a crisp white dress shirt. The background is a soft-focus library setting with rows of books, projecting an image of deep intellectual expertise and institutional reliability."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB77aOHRb7T6dEA2v1p2mP6U7F_08dTciagxfkJG8EGAVXkuRSXbVpM_Ym7LfM5oYa6fwQUwQc3wzrtVz6Q_td_vR7nApf93lnZZl5zP1cV4-imUOfwTA9mm7m19PtMcjKt9-fMw5dyPj-AmfSucCZqiTc7mL_fRz-lp4wFtXPSWZqd7OkzreN_bo6ny7rRP7TLHcUZelhC7K3GWVhXWyoyhnY_hcqOYbrJFE9JBX2t1byIPQZH2img77hglRniVueXhqAHTn4a7lI">
                            <div>
                                <p class="text-label-md text-on-surface">Prof. Michael Chen</p>
                                <p class="text-label-sm text-on-surface-variant">Ex-officio</p>
                            </div>
                            <span class="ml-auto w-2 h-2 bg-outline-variant rounded-full"></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <!-- Detail View Side Panel (Hidden by Default) -->
    <div class="fixed inset-0 z-[100] translate-x-full transition-transform duration-300 ease-in-out" id="sidePanel">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleDetails()"></div>
        <div
            class="absolute right-0 top-0 h-full w-full max-w-2xl bg-surface shadow-2xl flex flex-col border-l border-outline-variant">
            <!-- Panel Header -->
            <div
                class="px-8 py-6 border-b border-outline-variant bg-surface flex justify-between items-center sticky top-0">
                <div>
                    <h3 class="font-headline-md text-headline-md text-primary">Application Detail</h3>
                    <p class="text-body-md text-on-surface-variant">Dr. Elena Hernandez • Cognitive Neuroscience</p>
                </div>
                <button class="p-2 hover:bg-surface-container rounded-full transition-colors"
                    onclick="toggleDetails()">
                    <span class="material-symbols-outlined" data-icon="close">close</span>
                </button>
            </div>
            <!-- Panel Content -->
            <div class="flex-grow overflow-y-auto custom-scrollbar px-8 py-6 space-y-8">
                <!-- Publication List Section -->
                <div>
                    <h4
                        class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                        Key Publications (Past 3 Years)</h4>
                    <ul class="space-y-4">
                        <li class="bg-surface-container-low p-4 rounded-lg border border-outline-variant/30">
                            <p class="font-label-md text-on-surface">Neural Correlates of Memory Consolidation</p>
                            <p class="text-body-sm text-on-surface-variant">Nature Neuroscience • 2022 • 142 Citations
                            </p>
                        </li>
                        <li class="bg-surface-container-low p-4 rounded-lg border border-outline-variant/30">
                            <p class="font-label-md text-on-surface">Plasticity in the Aging Brain: A Longitudinal
                                Study</p>
                            <p class="text-body-sm text-on-surface-variant">Journal of Neuroscience • 2021 • 89
                                Citations</p>
                        </li>
                    </ul>
                </div>
                <!-- Teaching Evaluation Scores -->
                <div>
                    <h4
                        class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                        Teaching Evaluations</h4>
                    <div class="grid grid-cols-3 gap-4">
                        <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                            <p class="text-headline-sm text-secondary">4.8/5.0</p>
                            <p class="text-label-sm text-on-surface-variant mt-1">Course Content</p>
                        </div>
                        <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                            <p class="text-headline-sm text-secondary">4.9/5.0</p>
                            <p class="text-label-sm text-on-surface-variant mt-1">Engagement</p>
                        </div>
                        <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                            <p class="text-headline-sm text-secondary">4.7/5.0</p>
                            <p class="text-label-sm text-on-surface-variant mt-1">Availability</p>
                        </div>
                    </div>
                </div>
                <!-- Recommendation Reports -->
                <div>
                    <h4
                        class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                        Committee Recommendations</h4>
                    <div class="space-y-4">
                        <div class="flex gap-4 p-4 rounded-lg border-l-4 border-primary bg-primary-fixed/30">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="record_voice_over">record_voice_over</span>
                            <div>
                                <p class="font-label-md">External Reviewer A (Stanford University)</p>
                                <p class="text-body-sm italic mt-1 text-on-surface-variant">"Dr. Hernandez has
                                    established herself as a global leader in neural plasticity. Her work is
                                    foundational..."</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Decision Panel (Floating at bottom of scroll container) -->
                <div
                    class="bg-surface-container p-6 rounded-xl border border-outline-variant shadow-sm space-y-4 sticky bottom-0">
                    <h4 class="font-label-md text-label-md text-primary uppercase">Executive Decision</h4>
                    <div class="space-y-2">
                        <label class="block text-label-sm font-medium text-on-surface-variant">Approval
                            Comments</label>
                        <textarea
                            class="w-full rounded-xl border-outline-variant focus:ring-primary focus:border-primary placeholder:text-outline-variant text-body-md"
                            placeholder="Enter justification for recommendation..." rows="3"></textarea>
                    </div>
                    <div class="flex gap-4">
                        <button
                            class="flex-1 py-3 px-4 rounded-xl border-2 border-primary text-primary font-label-md hover:bg-primary/5 transition-colors">
                            Decline
                        </button>
                        <button
                            class="flex-1 py-3 px-4 rounded-xl bg-primary text-white font-label-md shadow-lg shadow-primary/20 hover:opacity-90 transition-opacity">
                            Recommend Promotion
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function toggleDetails() {
            const panel = document.getElementById('sidePanel');
            panel.classList.toggle('translate-x-full');
        }

        // Escape key to close panel
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const panel = document.getElementById('sidePanel');
                if (!panel.classList.contains('translate-x-full')) {
                    toggleDetails();
                }
            }
        });
    </script>


</body>

</html>
