<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HR Circular Management - Admin Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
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
                        "surface-bright": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-primary-fixed": "#000767",
                        "tertiary-fixed": "#ffe170",
                        "on-surface": "#191c1e",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-container": "#c9a800",
                        "surface-tint": "#4c56af",
                        "primary-fixed-dim": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-container": "#da3433",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "surface-container-high": "#e6e8ea",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-surface": "#2d3133",
                        "inverse-primary": "#bdc2ff",
                        "on-primary-container": "#8690ee",
                        "on-tertiary-container": "#4c3e00",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "surface-dim": "#d8dadc",
                        "primary-fixed": "#e0e0ff",
                        "background": "#f8f9fb",
                        "surface": "#f8f9fb",
                        "primary-container": "#1a237e",
                        "on-primary-fixed-variant": "#343d96",
                        "on-primary": "#ffffff",
                        "primary": "#000666",
                        "secondary-fixed": "#ffdad6",
                        "surface-container": "#eceef0",
                        "on-background": "#191c1e",
                        "on-surface-variant": "#454652",
                        "secondary": "#b6171e",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "tertiary": "#705d00",
                        "on-secondary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e0e3e5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1440px",
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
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
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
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
        }

        .card-elevation {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.05);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-surface-bright text-on-surface">
    <!-- SideNavBar (Shared Component) -->
    <aside
        class="flex flex-col fixed left-0 top-0 h-screen p-base w-64 border-r border-outline-variant bg-surface-container-low dark:bg-surface-container-highest shadow-sm z-50">
        <div class="flex flex-col gap-1 mb-8 px-4 py-2">
            <div class="flex items-center gap-3">
                <img alt="University Crest" class="h-10 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXYuuW_BwKrtb7IP5SBsL957qIp7wuCbFU_rIAa9x2zXgUhzwajnlhFsZLuLbaAdCv9-VM4Sdfcguc6c_qOS8VFdHcpvqe0GvfON1HiIrBbYd52u8WyfRWzPSNJjoGfuj-fzGPRY2JwIVKynpePF8xRo9ET3A4TGwk_euu3DyRVtmL1Xl3yLwcagDCqp0fpXHCldfetWEbT0M2CUW89I_5PhiGeZIwsw9IF1bETzDifSfddItcaozaMK5IQEFd5gLJv1VRA7v0j_w" />
                <div>
                    <h1 class="font-headline-sm text-headline-sm text-primary dark:text-inverse-primary leading-tight">
                        University Portal</h1>
                    <p class="text-[10px] uppercase tracking-wider text-on-surface-variant opacity-70">Staff
                        Administration</p>
                </div>
            </div>
        </div>
        <nav class="flex flex-col gap-2">
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90 font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90 font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">badge</span>
                <span>Staff Records</span>
            </a>
            <!-- Active State for Circulars -->
            <a class="flex items-center gap-3 bg-primary-container text-on-primary-container dark:bg-primary dark:text-on-primary rounded-xl px-4 py-3 transition-all duration-150 scale-95 active:scale-90 font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">campaign</span>
                <span>Circulars</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high dark:hover:bg-inverse-surface rounded-xl transition-all duration-150 scale-95 active:scale-90 font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span>Settings</span>
            </a>
        </nav>
        <div class="mt-auto p-4 bg-surface-container rounded-xl">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-white font-bold">JD
                </div>
                <div>
                    <p class="font-label-md text-label-md text-on-surface">John Doe</p>
                    <p class="text-xs text-on-surface-variant">Registrar Admin</p>
                </div>
            </div>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="ml-64 min-h-screen">
        <!-- TopNavBar (Shared Component) -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-20 bg-surface-bright dark:bg-surface-dim border-b border-outline-variant dark:border-outline sticky top-0 z-40">
            <div class="flex items-center gap-gutter flex-1">
                <h2 class="font-headline-md text-headline-md text-primary dark:text-inverse-primary">Circular Management
                </h2>
                <div class="max-w-md w-full relative">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="w-full bg-surface-container-low border-none rounded-xl pl-10 pr-4 py-2 focus:ring-2 focus:ring-primary text-body-sm font-body-sm"
                        placeholder="Search circulars by title or ID..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-6">
                <button
                    class="relative p-2 text-on-surface-variant hover:bg-surface-container rounded-full transition-colors">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
                </button>
                <div class="h-8 w-px bg-outline-variant"></div>
                <button
                    class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-xl font-label-md text-label-md hover:opacity-90 transition-opacity"
                    onclick="toggleModal('new-circular-modal')">
                    <span class="material-symbols-outlined">add</span>
                    <span>Publish New Circular</span>
                </button>
            </div>
        </header>
        <div class="p-margin-desktop max-w-[1440px] mx-auto">
            <!-- Dashboard Overview Stats (Bento Style) -->
            <div class="grid grid-cols-12 gap-gutter mb-gutter">
                <div class="col-span-12 lg:col-span-8 grid grid-cols-3 gap-gutter">
                    <div
                        class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant card-elevation">
                        <div class="flex items-center justify-between mb-4">
                            <span
                                class="material-symbols-outlined text-primary bg-primary-fixed p-2 rounded-lg">send</span>
                            <span class="text-xs font-bold text-tertiary">+12%</span>
                        </div>
                        <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Total Published</p>
                        <p class="text-headline-lg font-headline-lg text-primary">142</p>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant card-elevation">
                        <div class="flex items-center justify-between mb-4">
                            <span
                                class="material-symbols-outlined text-secondary bg-secondary-fixed p-2 rounded-lg">visibility</span>
                            <span class="text-xs font-bold text-secondary">Active</span>
                        </div>
                        <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Avg. Read Rate</p>
                        <p class="text-headline-lg font-headline-lg text-primary">78%</p>
                    </div>
                    <div
                        class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant card-elevation">
                        <div class="flex items-center justify-between mb-4">
                            <span
                                class="material-symbols-outlined text-tertiary bg-tertiary-fixed p-2 rounded-lg">schedule</span>
                            <span class="text-xs font-bold text-on-surface-variant">Next: 2h</span>
                        </div>
                        <p class="text-on-surface-variant font-label-sm text-label-sm uppercase">Scheduled</p>
                        <p class="text-headline-lg font-headline-lg text-primary">05</p>
                    </div>
                </div>
                <div
                    class="col-span-12 lg:col-span-4 bg-primary text-on-primary p-6 rounded-xl flex flex-col justify-between card-elevation overflow-hidden relative">
                    <div class="relative z-10">
                        <h3 class="font-headline-sm text-headline-sm mb-2">Targeting Insights</h3>
                        <p class="text-body-sm font-body-sm opacity-80 mb-4">Faculty of Science currently has the
                            highest engagement with recent digital circulars.</p>
                        <button
                            class="text-label-md font-label-md flex items-center gap-1 border-b border-on-primary pb-1 w-fit">
                            View Full Analytics <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </button>
                    </div>
                    <div class="absolute bottom-[-20px] right-[-20px] opacity-10">
                        <span class="material-symbols-outlined text-[120px]">analytics</span>
                    </div>
                </div>
            </div>
            <!-- Main Management Area -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Filters & Table -->
                <div class="col-span-12 lg:col-span-9 space-y-gutter">
                    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant card-elevation">
                        <div
                            class="p-6 border-b border-outline-variant flex flex-wrap items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <h3 class="font-headline-sm text-headline-sm text-primary">Circular Records</h3>
                                <div
                                    class="flex items-center gap-2 px-3 py-1 bg-surface-container rounded-full text-label-sm font-label-sm text-on-surface-variant">
                                    <span class="w-2 h-2 bg-primary rounded-full"></span>
                                    Filtered: Last 30 Days
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex items-center gap-2 border border-outline-variant rounded-lg px-3 py-1.5 bg-white">
                                    <span class="material-symbols-outlined text-body-md">calendar_today</span>
                                    <span class="text-label-md font-label-md">Oct 01 - Oct 31</span>
                                </div>
                                <select
                                    class="border border-outline-variant rounded-lg px-3 py-1.5 bg-white text-label-md font-label-md focus:ring-primary focus:border-primary">
                                    <option>All Categories</option>
                                    <option>Administrative</option>
                                    <option>Academic</option>
                                    <option>Finance</option>
                                </select>
                                <button
                                    class="p-2 border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">
                                    <span class="material-symbols-outlined">filter_list</span>
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead
                                    class="bg-surface-container-low text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                    <tr>
                                        <th class="px-6 py-4">CIRCULAR TITLE</th>
                                        <th class="px-6 py-4">TARGET DEPARTMENT</th>
                                        <th class="px-6 py-4">STATUS</th>
                                        <th class="px-6 py-4">READ RATE</th>
                                        <th class="px-6 py-4 text-right">ACTIONS</th>
                                    </tr>
                                </thead>
                                <tbody class="text-body-sm font-body-sm divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-semibold text-primary">Revised Faculty Workload
                                                    Policy 2024</span>
                                                <span class="text-xs text-on-surface-variant">Ref: ADM/24/089 • Oct 24,
                                                    2023</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-surface-container rounded text-xs font-medium">All
                                                Academic Staff</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1.5 text-green-700">
                                                <span class="w-2 h-2 bg-green-600 rounded-full"></span>
                                                <span class="font-medium">Published</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="w-full max-w-[100px]">
                                                <div class="flex justify-between text-[10px] mb-1">
                                                    <span>92%</span>
                                                </div>
                                                <div
                                                    class="w-full bg-outline-variant h-1 rounded-full overflow-hidden">
                                                    <div class="bg-primary h-full w-[92%]"></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-1.5 hover:bg-primary-fixed rounded text-primary"
                                                    title="Edit"><span
                                                        class="material-symbols-outlined text-[20px]">edit</span></button>
                                                <button class="p-1.5 hover:bg-secondary-fixed rounded text-secondary"
                                                    title="Unpublish"><span
                                                        class="material-symbols-outlined text-[20px]">visibility_off</span></button>
                                                <button
                                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"
                                                    title="Export Report"><span
                                                        class="material-symbols-outlined text-[20px]">ios_share</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-semibold text-primary">Year-End Financial Audit
                                                    Requirements</span>
                                                <span class="text-xs text-on-surface-variant">Ref: FIN/24/112 • Oct 22,
                                                    2023</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-surface-container rounded text-xs font-medium">Finance
                                                &amp; Audit</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1.5 text-amber-700">
                                                <span class="w-2 h-2 bg-amber-600 rounded-full"></span>
                                                <span class="font-medium">Scheduled</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-on-surface-variant opacity-50 italic">Pending</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-1.5 hover:bg-primary-fixed rounded text-primary"><span
                                                        class="material-symbols-outlined text-[20px]">edit</span></button>
                                                <button
                                                    class="p-1.5 hover:bg-secondary-fixed rounded text-secondary"><span
                                                        class="material-symbols-outlined text-[20px]">delete</span></button>
                                                <button
                                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                                        class="material-symbols-outlined text-[20px]">ios_share</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span class="font-semibold text-primary">Emergency Maintenance: Server
                                                    Downtime</span>
                                                <span class="text-xs text-on-surface-variant">Ref: ICT/24/004 • Oct 20,
                                                    2023</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-surface-container rounded text-xs font-medium">University
                                                Wide</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1.5 text-on-surface-variant">
                                                <span class="w-2 h-2 bg-outline rounded-full"></span>
                                                <span class="font-medium">Draft</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-on-surface-variant opacity-50 italic">N/A</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-1.5 hover:bg-primary-fixed rounded text-primary"><span
                                                        class="material-symbols-outlined text-[20px]">edit</span></button>
                                                <button
                                                    class="p-1.5 hover:bg-secondary-fixed rounded text-secondary"><span
                                                        class="material-symbols-outlined text-[20px]">delete</span></button>
                                                <button
                                                    class="p-1.5 hover:bg-surface-container-high rounded text-on-surface-variant"><span
                                                        class="material-symbols-outlined text-[20px]">ios_share</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-outline-variant flex items-center justify-between">
                            <span class="text-body-sm font-body-sm text-on-surface-variant">Showing 3 of 142
                                circulars</span>
                            <div class="flex gap-2">
                                <button
                                    class="px-3 py-1.5 border border-outline-variant rounded-lg hover:bg-surface-container transition-colors disabled:opacity-50"
                                    disabled="">Previous</button>
                                <button
                                    class="px-3 py-1.5 border border-outline-variant rounded-lg hover:bg-surface-container transition-colors">Next</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Targeting & Configuration Panel -->
                <div class="col-span-12 lg:col-span-3 space-y-gutter">
                    <div
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant card-elevation p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Targeting</h3>
                            <span class="material-symbols-outlined text-on-surface-variant">groups</span>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Staff
                                    Tier</label>
                                <div class="space-y-2">
                                    <label
                                        class="flex items-center gap-3 p-2 hover:bg-surface-container rounded-lg cursor-pointer transition-colors">
                                        <input checked=""
                                            class="rounded border-outline-variant text-primary focus:ring-primary h-4 w-4"
                                            type="checkbox" />
                                        <span class="text-body-sm font-body-sm">Senior Management</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-3 p-2 hover:bg-surface-container rounded-lg cursor-pointer transition-colors">
                                        <input checked=""
                                            class="rounded border-outline-variant text-primary focus:ring-primary h-4 w-4"
                                            type="checkbox" />
                                        <span class="text-body-sm font-body-sm">Academic Staff</span>
                                    </label>
                                    <label
                                        class="flex items-center gap-3 p-2 hover:bg-surface-container rounded-lg cursor-pointer transition-colors">
                                        <input
                                            class="rounded border-outline-variant text-primary focus:ring-primary h-4 w-4"
                                            type="checkbox" />
                                        <span class="text-body-sm font-body-sm">Admin &amp; Support Staff</span>
                                    </label>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-outline-variant">
                                <label class="block text-label-md font-label-md text-on-surface-variant mb-3">Priority
                                    Level</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <button
                                        class="py-2 px-3 border border-outline-variant rounded-lg text-body-sm font-medium hover:bg-primary hover:text-white transition-all">Routine</button>
                                    <button
                                        class="py-2 px-3 border border-secondary text-secondary rounded-lg text-body-sm font-medium hover:bg-secondary hover:text-white transition-all">Urgent</button>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-outline-variant">
                                <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Read
                                    Confirmation</label>
                                <div class="flex items-center justify-between">
                                    <span class="text-body-sm font-body-sm">Require digital signature</span>
                                    <div class="relative inline-block w-10 h-6">
                                        <input class="peer hidden" id="sig-toggle" type="checkbox" />
                                        <label
                                            class="block bg-outline-variant w-full h-full rounded-full cursor-pointer transition-colors peer-checked:bg-primary"
                                            for="sig-toggle"></label>
                                        <span
                                            class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform peer-checked:translate-x-4"></span>
                                    </div>
                                </div>
                            </div>
                            <button
                                class="w-full bg-primary-container text-on-primary-container py-3 rounded-xl font-label-md text-label-md hover:bg-opacity-80 transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">save</span>
                                Update Targeting Template
                            </button>
                        </div>
                    </div>
                    <!-- Visual Quick Insight -->
                    <div class="rounded-xl border border-outline-variant card-elevation overflow-hidden bg-white">
                        <img alt="Administrative Setting" class="h-32 w-full object-cover"
                            data-alt="A clean and professional administrative office setting with a focused light source illuminating a modern desk. A digital tablet displays a document with university branding, representing a digital circular being read. The background shows a blurred, high-end institutional library with organized bookshelves, creating a feeling of academic excellence and professional governance."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCc8B7pp1RWEwq_T6NvrECq4UgnAOjMv8ngwZjn5uYPFK8zKxXh8obyoUFecy37jaPVWVFCQ4V0ByDbQlkMWdQ2L4e69-FLiIKwmVUkbX_HOGBmXDBUyRlvWNbXTqIbeeY5T0p0IPuKcIf4x63swPp5NNTOHXejeYduboqJhGoTIj1S7r9-7wnnJ2HBLKQdgCdT3fNcsqLtD1lx1PqsYQfR6nEspB6CCQMhfL1lI8uGt7l9bKc_wE784M0rt5ZRWU9f6l2_fhqW6lQ" />
                        <div class="p-4">
                            <h4 class="font-label-md text-label-md text-primary mb-1">Engagement Tip</h4>
                            <p class="text-xs text-on-surface-variant leading-relaxed">Circulars sent between 8:00 AM
                                and 9:30 AM on Tuesdays see a 24% higher immediate engagement rate.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Publish Modal (Mockup) -->
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
        id="new-circular-modal">
        <div
            class="bg-surface-container-lowest w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
            <div
                class="p-6 border-b border-outline-variant flex justify-between items-center bg-primary text-on-primary">
                <h3 class="font-headline-sm text-headline-sm">Publish New Circular</h3>
                <button class="hover:bg-white/20 p-1 rounded-full transition-colors"
                    onclick="toggleModal('new-circular-modal')">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="p-8 space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-label-md font-label-md mb-2">Circular Title</label>
                        <input
                            class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary"
                            placeholder="e.g. Annual Staff Performance Review 2024" type="text" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md mb-2">Reference Number</label>
                        <input
                            class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary"
                            placeholder="UCC/REG/CIRC/..." type="text" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md mb-2">Category</label>
                        <select
                            class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary">
                            <option>Administrative</option>
                            <option>Academic Affairs</option>
                            <option>Human Resources</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-label-md font-label-md mb-2">Upload Document (PDF/DOCX)</label>
                    <div
                        class="border-2 border-dashed border-outline-variant rounded-2xl p-8 flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer">
                        <span
                            class="material-symbols-outlined text-[48px] text-on-surface-variant mb-2">upload_file</span>
                        <p class="text-body-md font-medium">Click to upload or drag and drop</p>
                        <p class="text-xs text-on-surface-variant">Max file size: 10MB</p>
                    </div>
                </div>
            </div>
            <div class="p-6 border-t border-outline-variant bg-surface-container-low flex justify-end gap-3">
                <button
                    class="px-6 py-2 rounded-xl font-label-md text-label-md border border-outline-variant hover:bg-white transition-all"
                    onclick="toggleModal('new-circular-modal')">Cancel</button>
                <button
                    class="px-6 py-2 rounded-xl font-label-md text-label-md bg-primary text-on-primary hover:opacity-90 transition-all">Publish
                    Now</button>
            </div>
        </div>
    </div>
    <script>
        function toggleModal(id) {
            const modal = document.getElementById(id);
            modal.classList.toggle('hidden');
        }

        // Close modal on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const modal = document.getElementById('new-circular-modal');
                if (!modal.classList.contains('hidden')) modal.classList.add('hidden');
            }
        });
    </script>
</body>

</html>
