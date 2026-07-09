<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Workflow &amp; Approver Assignment</title>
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
                        "tertiary-fixed": "#ffe170",
                        "surface-dim": "#d8dadc",
                        "error": "#ba1a1a",
                        "tertiary": "#705d00",
                        "on-primary-fixed": "#000767",
                        "primary-container": "#1a237e",
                        "primary": "#000666",
                        "on-tertiary-fixed": "#221b00",
                        "surface-bright": "#f8f9fb",
                        "on-error": "#ffffff",
                        "surface-container": "#eceef0",
                        "surface-container-lowest": "#ffffff",
                        "on-primary": "#ffffff",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-container-high": "#e6e8ea",
                        "tertiary-container": "#c9a800",
                        "surface-tint": "#4c56af",
                        "on-secondary-container": "#fffbff",
                        "secondary": "#b6171e",
                        "primary-fixed-dim": "#bdc2ff",
                        "error-container": "#ffdad6",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-low": "#f2f4f6",
                        "inverse-surface": "#2d3133",
                        "surface": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-background": "#191c1e",
                        "on-primary-fixed-variant": "#343d96",
                        "secondary-container": "#da3433",
                        "inverse-on-surface": "#eff1f3",
                        "outline-variant": "#c6c5d4",
                        "on-secondary": "#ffffff",
                        "on-tertiary-container": "#4c3e00",
                        "background": "#f8f9fb",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "on-surface": "#191c1e",
                        "surface-variant": "#e0e3e5",
                        "on-error-container": "#93000a",
                        "on-secondary-fixed-variant": "#930010",
                        "secondary-fixed": "#ffdad6",
                        "on-surface-variant": "#454652",
                        "on-primary-container": "#8690ee",
                        "inverse-primary": "#bdc2ff",
                        "on-tertiary": "#ffffff",
                        "outline": "#767683",
                        "primary-fixed": "#e0e0ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "max-width": "1440px",
                        "margin-desktop": "32px",
                        "margin-mobile": "16px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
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
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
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

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 10px;
        }

        .transition-soft {
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- Side Navigation Bar -->
    <aside
        class="h-screen w-64 fixed left-0 top-0 flex flex-col border-r border-outline-variant bg-surface-container-low transition-soft shadow-sm z-50">
        <div class="p-6 flex flex-col items-center gap-2">
            <img alt="University Crest" class="w-16 h-16 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcRjuJMWrDNZGoXDK0A1mBF5-2CZziHC0O-GhXe4IFrIJ5B-zO9HAiAk2m9eVBMTOTtpCN-pZBOlsNtF9QzH306y7wHQeUbhqD-872dNENaWkU9r6JBeozaosqMxVI3uQD4WytcYLhbekINeJu0ENjyzHlX3hFUeRLPVVcrwXvbn80c8pJRWaBztWJ5j9JOzE1BbbjL0UK-5bGCIgRbRGCDtGZxA0wjGQitpvd--H77fyAMDobom8lyNFRY1UBivMZ0lxzgwR2agA" />
            <div class="text-center">
                <h1 class="font-headline-md text-headline-md font-bold text-primary">Academic Excellence</h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant">HR Administration</p>
            </div>
        </div>
        <nav class="mt-4 px-3 space-y-1 flex-1 overflow-y-auto custom-scrollbar">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-soft font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-primary font-bold border-r-4 border-primary bg-primary-container/10 transition-soft font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">workflow</span> Workflows
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-soft font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">groups</span> Staff Ranks
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-soft font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">extension</span> Modules
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-on-surface-variant hover:text-primary hover:bg-surface-container-high transition-soft font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
        </nav>
        <div class="p-4 border-t border-outline-variant bg-surface-container-lowest">
            <div class="flex items-center gap-3">
                <div
                    class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-white font-bold">
                    JD</div>
                <div class="flex-1 overflow-hidden">
                    <p class="text-label-md font-semibold truncate">Jane Doe</p>
                    <p class="text-label-sm text-on-surface-variant truncate">HR Director</p>
                </div>
                <span class="material-symbols-outlined text-on-surface-variant">logout</span>
            </div>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen">
        <!-- Top Navigation Bar -->
        <header
            class="flex justify-between items-center w-full h-16 px-gutter bg-surface border-b border-outline-variant sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Workflow Manager</h2>
                <div class="h-8 w-[1px] bg-outline-variant hidden md:block"></div>
                <div class="relative hidden lg:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container rounded-full border-none focus:ring-2 focus:ring-tertiary-container w-64 text-body-sm"
                        placeholder="Search rankings or approvers..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-soft text-on-surface-variant">
                    <span class="material-symbols-outlined">account_circle</span>
                </button>
            </div>
        </header>
        <!-- Content Canvas -->
        <div class="p-gutter max-w-[1440px] mx-auto">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
                <div>
                    <nav class="flex items-center gap-2 text-label-sm text-on-surface-variant mb-2">
                        <span>Workflows</span>
                        <span class="material-symbols-outlined text-sm">chevron_right</span>
                        <span class="text-primary font-bold">Approver Assignment</span>
                    </nav>
                    <h3 class="font-headline-lg text-headline-lg text-primary">Workflow &amp; Approver Assignment</h3>
                    <p class="text-body-md text-on-surface-variant mt-1">Define special oversight rules for academic
                        promotions and leave workflows.</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="px-4 py-2 border border-primary text-primary rounded-xl font-label-md hover:bg-primary/5 transition-soft flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">history</span> Restore Defaults
                    </button>
                    <button
                        class="px-6 py-2 bg-primary text-white rounded-xl font-label-md shadow-lg shadow-primary-container/20 hover:scale-[1.02] active:scale-95 transition-soft flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">save</span> Save Workflow
                    </button>
                </div>
            </div>
            <!-- Module Selection & Grid Layout -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Tabs Module -->
                <div
                    class="col-span-12 bg-white rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-1 overflow-x-auto">
                    <div class="flex items-center gap-1 min-w-max">
                        <button
                            class="px-6 py-3 rounded-lg bg-primary-container text-white font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">upgrade</span> Promotion
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">event_busy</span> Leave
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">contract</span> Contract Renewal
                        </button>
                        <button
                            class="px-6 py-3 rounded-lg hover:bg-surface-container-low text-on-surface-variant font-label-md transition-soft flex items-center gap-2">
                            <span class="material-symbols-outlined text-xl">school</span> Study Leave
                        </button>
                    </div>
                </div>
                <!-- Assignment Grid -->
                <div class="col-span-12 lg:col-span-9">
                    <div class="bg-white rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low/30">
                            <h4 class="font-headline-sm text-headline-sm text-primary">Assignment Grid</h4>
                            <button class="text-primary font-label-md flex items-center gap-1 hover:underline">
                                <span class="material-symbols-outlined text-lg">ios_share</span> Export Map
                            </button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-surface-container-low/50">
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Academic Rank</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Primary Approver</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Special Approver</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Review
                                            Logic</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <!-- Professor -->
                                    <tr class="hover:bg-surface-container-lowest transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-tertiary-container/20 flex items-center justify-center text-tertiary">
                                                    <span class="material-symbols-outlined text-lg">star</span>
                                                </div>
                                                <span class="font-semibold text-on-surface">Professor</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant">Dean of Faculty</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-white cursor-pointer transition-soft">
                                                    <option>Vice-Chancellor</option>
                                                    <option>Registrar</option>
                                                    <option>DVC Academic</option>
                                                    <option>Deputy Registrar</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none group-focus-within:rotate-180 transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input checked="" class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-primary font-bold">Mandatory</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Associate Professor -->
                                    <tr class="hover:bg-surface-container-lowest transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-primary-container/10 flex items-center justify-center text-primary">
                                                    <span
                                                        class="material-symbols-outlined text-lg">workspace_premium</span>
                                                </div>
                                                <span class="font-semibold text-on-surface">Associate Professor</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant">Dean of Faculty</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-white cursor-pointer transition-soft">
                                                    <option>Registrar</option>
                                                    <option>Vice-Chancellor</option>
                                                    <option>DVC Academic</option>
                                                    <option>Council Secretary</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-on-surface-variant">Escalation
                                                    Only</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Senior Lecturer -->
                                    <tr class="hover:bg-surface-container-lowest transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-secondary-container/10 flex items-center justify-center text-secondary">
                                                    <span class="material-symbols-outlined text-lg">school</span>
                                                </div>
                                                <span class="font-semibold text-on-surface">Senior Lecturer</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant">Head of Department</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-white cursor-pointer transition-soft">
                                                    <option>Dean of Faculty</option>
                                                    <option>Assistant Registrar</option>
                                                    <option>HR Manager</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input checked="" class="sr-only peer" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer peer-checked:after:translate-x-full rtl:peer-checked:after:-translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:start-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-primary font-bold">Mandatory</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Lecturer -->
                                    <tr class="hover:bg-surface-container-lowest transition-soft">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-on-surface-variant">
                                                    <span class="material-symbols-outlined text-lg">person</span>
                                                </div>
                                                <span class="font-semibold text-on-surface">Lecturer</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="text-body-sm text-on-surface-variant">Head of Department</div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="relative w-full max-w-xs group">
                                                <select
                                                    class="w-full pl-3 pr-10 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-tertiary-container appearance-none bg-white cursor-pointer transition-soft">
                                                    <option>No Special Approver</option>
                                                    <option>Dean of Faculty</option>
                                                    <option>Deputy Registrar</option>
                                                </select>
                                                <span
                                                    class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none transition-soft">expand_more</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-4">
                                                <label
                                                    class="relative inline-flex items-center cursor-pointer opacity-50 cursor-not-allowed">
                                                    <input class="sr-only peer" disabled="" type="checkbox" />
                                                    <div
                                                        class="w-11 h-6 bg-surface-container-highest rounded-full peer">
                                                    </div>
                                                </label>
                                                <span class="text-label-sm text-surface-dim">N/A</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Info Panel / Quick Actions -->
                <div class="col-span-12 lg:col-span-3 space-y-gutter">
                    <!-- Statistics Card -->
                    <div
                        class="bg-white rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-6 border-l-4 border-tertiary">
                        <h5 class="text-label-md text-tertiary mb-4 uppercase tracking-wider">Workflow Health</h5>
                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-body-sm text-on-surface-variant">Total Ranks Defined</span>
                                <span class="font-bold text-primary">12</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-body-sm text-on-surface-variant">Special Overrides</span>
                                <span class="font-bold text-secondary">5</span>
                            </div>
                            <div class="w-full bg-surface-container rounded-full h-2 mt-2">
                                <div class="bg-primary h-2 rounded-full" style="width: 42%"></div>
                            </div>
                            <p class="text-[11px] text-on-surface-variant italic leading-tight">42% of promotions
                                currently require Vice-Chancellor level final review.</p>
                        </div>
                    </div>
                    <!-- Officer Search Picker -->
                    <div class="bg-white rounded-xl shadow-[0_4px_12px_rgba(26,35,126,0.1)] p-6">
                        <h5 class="font-label-md text-label-md text-primary mb-4">Quick Officer Lookup</h5>
                        <div class="relative mb-4">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-lg">search</span>
                            <input
                                class="w-full pl-10 pr-4 py-2 border border-outline-variant rounded-lg text-body-sm focus:ring-2 focus:ring-primary-container"
                                placeholder="Search officers..." type="text" />
                        </div>
                        <div class="space-y-3">
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-bold text-xs">
                                    VC</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Prof. Arthur Wells</p>
                                    <p class="text-[10px] text-on-surface-variant">Vice-Chancellor</p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-tertiary-fixed text-tertiary flex items-center justify-center font-bold text-xs">
                                    RG</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Dr. Sarah Thompson</p>
                                    <p class="text-[10px] text-on-surface-variant">University Registrar</p>
                                </div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-2 hover:bg-surface-container-low rounded-lg transition-soft cursor-pointer">
                                <div
                                    class="w-8 h-8 rounded-full bg-secondary-fixed text-secondary flex items-center justify-center font-bold text-xs">
                                    DV</div>
                                <div class="flex-1 overflow-hidden">
                                    <p class="text-label-sm font-semibold truncate">Prof. Michael Chen</p>
                                    <p class="text-[10px] text-on-surface-variant">DVC Academic Affairs</p>
                                </div>
                            </div>
                        </div>
                        <button
                            class="w-full mt-4 py-2 text-center text-primary border border-primary/20 rounded-lg text-label-sm hover:bg-primary/5 transition-soft">
                            View Full Directory
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Sticky Footer for Actions on Mobile -->
        <div
            class="fixed bottom-0 right-0 left-64 md:hidden bg-white border-t border-outline-variant p-4 flex gap-3 shadow-lg z-50">
            <button class="flex-1 py-2 border border-primary text-primary rounded-lg font-label-md">Restore</button>
            <button class="flex-1 py-2 bg-primary text-white rounded-lg font-label-md">Save Changes</button>
        </div>
    </main>
    <!-- Global Interactions Script -->
    <script>
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function() {
                this.classList.add('scale-95');
                setTimeout(() => this.classList.remove('scale-95'), 100);
            });
        });

        // Tab switching simulation
        const tabs = document.querySelectorAll('.col-span-12.bg-white button');
        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => {
                    t.classList.remove('bg-primary-container', 'text-white');
                    t.classList.add('hover:bg-surface-container-low', 'text-on-surface-variant');
                });
                tab.classList.remove('hover:bg-surface-container-low', 'text-on-surface-variant');
                tab.classList.add('bg-primary-container', 'text-white');
            });
        });
    </script>
</body>

</html>
