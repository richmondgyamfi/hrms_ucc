<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Contract Management - HR Dashboard</title>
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
                        "on-tertiary-fixed": "#221b00",
                        "error-container": "#ffdad6",
                        "background": "#f8f9fb",
                        "surface-variant": "#e0e3e5",
                        "outline": "#767683",
                        "on-error-container": "#93000a",
                        "surface-container-lowest": "#ffffff",
                        "secondary": "#b6171e",
                        "secondary-container": "#da3433",
                        "tertiary-fixed": "#ffe170",
                        "primary-fixed-dim": "#bdc2ff",
                        "outline-variant": "#c6c5d4",
                        "error": "#ba1a1a",
                        "surface-container": "#eceef0",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "tertiary-fixed-dim": "#e9c400",
                        "on-secondary-fixed": "#410003",
                        "inverse-on-surface": "#eff1f3",
                        "on-primary-fixed": "#000767",
                        "tertiary-container": "#c9a800",
                        "surface-tint": "#4c56af",
                        "primary": "#000666",
                        "on-surface": "#191c1e",
                        "on-background": "#191c1e",
                        "on-tertiary-container": "#4c3e00",
                        "surface-dim": "#d8dadc",
                        "on-tertiary": "#ffffff",
                        "tertiary": "#705d00",
                        "secondary-fixed": "#ffdad6",
                        "primary-fixed": "#e0e0ff",
                        "inverse-primary": "#bdc2ff",
                        "on-surface-variant": "#454652",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-surface": "#2d3133",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "primary-container": "#1a237e",
                        "on-primary-container": "#8690ee",
                        "surface": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-secondary-fixed-variant": "#930010",
                        "surface-bright": "#f8f9fb",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary": "#ffffff",
                        "surface-container-low": "#f2f4f6"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "gutter": "24px",
                        "base": "8px",
                        "max-width": "1440px",
                        "margin-desktop": "32px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }

        .card-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -10px rgba(0, 6, 102, 0.15);
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen">
    <!-- Side Navigation Shell -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col py-base px-2 bg-surface-container-low border-r border-outline-variant w-64 z-50">
        <div class="px-4 py-6 mb-8 flex items-center gap-3">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXHpFY3tQW7jyq7jOF5q_TVRs8Zk6pc0nBJc3iIW4rlD8VI1OkYdH9ltVUTiWh1vhq002CYqBqgidJwvKjtdTip8DglDC0rFEyy1b-YsnFpLc0oVw3zSmztm_Df3YYR825ReReNxpYxt-NeHLITI0sO4alISHbInZC_CuGKRR75fE5oI4wwd3NLhJmMPsi-38Jjyl4ibvgkLAvdpQ4BiOOk_o6e3fjF5BXwFwtp3KVdbJNnONL6Akqzsjvj26LQr2LdUDXs0CHsao" />
            <div>
                <h1 class="font-headline-sm text-headline-sm font-bold text-primary">HR Portal</h1>
                <p class="text-label-sm font-label-sm text-on-surface-variant">Academic Affairs</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-primary font-bold bg-surface-container-high border-r-4 border-primary transition-all translate-x-1 duration-200"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant font-medium hover:bg-surface-container-highest transition-all"
                href="#">
                <span class="material-symbols-outlined">group</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant font-medium hover:bg-surface-container-highest transition-all"
                href="#">
                <span class="material-symbols-outlined">description</span>
                <span class="font-label-md text-label-md">Contract Renewals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant font-medium hover:bg-surface-container-highest transition-all"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                <span class="font-label-md text-label-md">Reports</span>
            </a>
        </nav>
        <div class="px-4 pb-8">
            <button
                class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md flex items-center justify-center gap-2 hover:opacity-90 transition-opacity active:scale-95 duration-100">
                <span class="material-symbols-outlined">add</span>
                New Renewal
            </button>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen">
        <!-- Top App Bar -->
        <header
            class="sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm h-16 flex justify-between items-center px-margin-desktop">
            <div class="flex items-center gap-4 flex-1">
                <span class="material-symbols-outlined text-on-surface-variant">search</span>
                <input aria-label="Search" class="bg-transparent border-none focus:ring-0 text-body-md w-64"
                    placeholder="Search contracts or staff..." type="text" />
            </div>
            <div class="flex items-center gap-6">
                <button class="relative p-2 hover:bg-surface-container transition-colors rounded-full">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
                </button>
                <button class="p-2 hover:bg-surface-container transition-colors rounded-full">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <div class="flex items-center gap-3 border-l border-outline-variant pl-6">
                    <div class="text-right">
                        <p class="font-label-md text-label-md text-on-surface">Admin User</p>
                        <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Registrar Office</p>
                    </div>
                    <img class="h-10 w-10 rounded-full object-cover border border-outline-variant"
                        data-alt="A professional headshot of a middle-aged university administrator with a friendly expression. He is wearing a sharp charcoal suit and a light blue tie. The background is a blurred university hallway with warm wooden tones and soft morning light filtering through high windows. The lighting is crisp and modern, matching a corporate institutional aesthetic."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCaTvM77km4sFnYNat-58wF2rksjxE973QAuCxp57bw25x4pdkBfMkQAi68OWxypwcKQEXvmCS2Y9Nq3SVpCY9vIJhOzxLRkwTAk0Yi24Uip8G2CxlVRk0HyYCD1Lr1PDYw5bRvdLfm9cXfWBfV-TulLKFTXRzLNVtEUxBUhYumBCqxSYHWSs2UKd06Us9qxgZ8x6P6T8XyZ8ClPtj0fQe2xs_jxtbHL2S9AEOOuj6phUVJI2jzNKK4bgnaQgfWUEotDP5RHnDcLxk" />
                </div>
            </div>
        </header>
        <div class="p-margin-desktop max-w-max-width mx-auto">
            <!-- Header Section -->
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary mb-1">Contract Renewal Management</h2>
                    <p class="text-body-lg text-on-surface-variant">Academic Year 2024-2025 Configuration &amp;
                        Monitoring</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2.5 border border-primary text-primary rounded-xl font-label-md text-label-md hover:bg-surface-container-high transition-colors">Export
                        Report</button>
                    <button
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md shadow-sm hover:opacity-95 transition-opacity">Global
                        Settings</button>
                </div>
            </div>
            <div class="bento-grid">
                <!-- 1. Institutional Renewal Metrics -->
                <div
                    class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-xl p-6 shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant/30 flex flex-wrap gap-8">
                    <div class="flex-1 min-w-[180px]">
                        <p class="text-label-sm text-on-surface-variant mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">event_repeat</span> EXPIRING CONTRACTS
                        </p>
                        <h3 class="font-headline-lg text-headline-lg text-primary">1,248</h3>
                        <p class="text-xs text-secondary mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">arrow_upward</span> 12% from last cycle
                        </p>
                    </div>
                    <div class="w-px bg-outline-variant h-16 self-center"></div>
                    <div class="flex-1 min-w-[180px]">
                        <p class="text-label-sm text-on-surface-variant mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">schedule</span> AVG. PROCESSING TIME
                        </p>
                        <h3 class="font-headline-lg text-headline-lg text-primary">14.2 Days</h3>
                        <p class="text-xs text-green-600 mt-1 flex items-center gap-1">
                            <span class="material-symbols-outlined text-[14px]">arrow_downward</span> 2.5 days
                            improvement
                        </p>
                    </div>
                    <div class="w-px bg-outline-variant h-16 self-center"></div>
                    <div class="flex-1 min-w-[180px]">
                        <p class="text-label-sm text-on-surface-variant mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm">verified_user</span> COMPLIANCE RATE
                        </p>
                        <h3 class="font-headline-lg text-headline-lg text-primary">99.4%</h3>
                        <p class="text-xs text-on-surface-variant mt-1 flex items-center gap-1">
                            Target: 100%
                        </p>
                    </div>
                </div>
                <!-- 2. Renewal Cycle Setup -->
                <div
                    class="col-span-12 lg:col-span-4 bg-surface-container-lowest rounded-xl p-6 shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant/30 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-4">
                            <h4 class="font-headline-sm text-headline-sm text-primary">Cycle Configuration</h4>
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-label-sm">ACTIVE</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-body-sm text-on-surface-variant">Start Date</span>
                                <span class="font-label-md text-label-md">Oct 01, 2024</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-body-sm text-on-surface-variant">End Date</span>
                                <span class="font-label-md text-label-md">Nov 30, 2024</span>
                            </div>
                            <div class="w-full bg-surface-container-highest h-2 rounded-full overflow-hidden mt-4">
                                <div class="bg-tertiary-container w-3/4 h-full rounded-full"></div>
                            </div>
                            <p class="text-xs text-on-surface-variant text-right italic">45 days remaining in window
                            </p>
                        </div>
                    </div>
                    <button
                        class="mt-6 w-full py-2 border border-outline text-on-surface-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-colors">Modify
                        Window</button>
                </div>
                <!-- 3. Eligibility Configuration (Card-based UI) -->
                <div
                    class="col-span-12 lg:col-span-5 bg-surface-container-lowest rounded-xl p-6 shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant/30">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="bg-primary/10 p-2 rounded-lg">
                            <span class="material-symbols-outlined text-primary">rule</span>
                        </div>
                        <h4 class="font-headline-sm text-headline-sm text-primary">Eligibility Engine</h4>
                    </div>
                    <div class="space-y-6">
                        <div class="p-4 bg-surface-container-low rounded-xl border border-outline-variant/50">
                            <div class="flex justify-between items-center mb-2">
                                <label class="font-label-md text-label-md text-primary">Min. Service Duration</label>
                                <span class="text-primary font-bold">2.0 Years</span>
                            </div>
                            <input
                                class="w-full h-1.5 bg-outline-variant rounded-lg appearance-none cursor-pointer accent-primary"
                                type="range" />
                        </div>
                        <div class="space-y-4">
                            <h5 class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-widest">
                                Performance Requirements</h5>
                            <div class="flex items-center justify-between p-3 border-b border-outline-variant/30">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary">star</span>
                                    <span class="text-body-md">Peer Review Minimum</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="font-bold">4.0/5.0</span>
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant cursor-pointer">edit</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 border-b border-outline-variant/30">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary">assignment_turned_in</span>
                                    <span class="text-body-md">Grant Milestone Compliance</span>
                                </div>
                                <div class="bg-primary-container/20 px-2 py-1 rounded">
                                    <span class="text-[10px] font-bold text-primary">MANDATORY</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- 4. Application Volume Statistics (Visual Chart Placeholder) -->
                <div
                    class="col-span-12 lg:col-span-7 bg-surface-container-lowest rounded-xl p-6 shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant/30 overflow-hidden">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h4 class="font-headline-sm text-headline-sm text-primary">Renewals by Faculty</h4>
                            <p class="text-body-sm text-on-surface-variant">Real-time application tracking per
                                department</p>
                        </div>
                        <select
                            class="bg-surface-container-low border border-outline-variant rounded-lg text-label-sm px-3 py-1 outline-none">
                            <option>All Faculties</option>
                            <option>Medicine</option>
                            <option>Engineering</option>
                            <option>Arts &amp; Science</option>
                        </select>
                    </div>
                    <div class="h-64 flex items-end gap-6 px-4">
                        <div class="flex-1 flex flex-col items-center gap-3 group">
                            <div
                                class="w-full bg-primary/20 rounded-t-lg relative h-[60%] hover:bg-primary/40 transition-colors">
                                <div
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    452</div>
                            </div>
                            <span
                                class="text-[10px] font-label-sm text-on-surface-variant uppercase rotate-45 mt-4 origin-left">Arts
                                &amp; Sci</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-3 group">
                            <div
                                class="w-full bg-secondary-container/20 rounded-t-lg relative h-[85%] hover:bg-secondary-container/40 transition-colors">
                                <div
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    710</div>
                            </div>
                            <span
                                class="text-[10px] font-label-sm text-on-surface-variant uppercase rotate-45 mt-4 origin-left">Medicine</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-3 group">
                            <div
                                class="w-full bg-primary/20 rounded-t-lg relative h-[45%] hover:bg-primary/40 transition-colors">
                                <div
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    312</div>
                            </div>
                            <span
                                class="text-[10px] font-label-sm text-on-surface-variant uppercase rotate-45 mt-4 origin-left">Engineering</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-3 group">
                            <div
                                class="w-full bg-tertiary-container/20 rounded-t-lg relative h-[70%] hover:bg-tertiary-container/40 transition-colors">
                                <div
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    589</div>
                            </div>
                            <span
                                class="text-[10px] font-label-sm text-on-surface-variant uppercase rotate-45 mt-4 origin-left">Law</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-3 group">
                            <div
                                class="w-full bg-primary/20 rounded-t-lg relative h-[30%] hover:bg-primary/40 transition-colors">
                                <div
                                    class="absolute -top-8 left-1/2 -translate-x-1/2 bg-primary text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                    198</div>
                            </div>
                            <span
                                class="text-[10px] font-label-sm text-on-surface-variant uppercase rotate-45 mt-4 origin-left">Business</span>
                        </div>
                    </div>
                </div>
                <!-- 5. Final Approval Queue (Data List) -->
                <div
                    class="col-span-12 bg-surface-container-lowest rounded-xl p-6 shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant/30">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center gap-4">
                            <h4 class="font-headline-sm text-headline-sm text-primary">Final Approval Queue</h4>
                            <span class="bg-secondary text-white text-[11px] font-bold px-2 py-0.5 rounded-full">24
                                Pending</span>
                        </div>
                        <button
                            class="text-primary font-label-md text-label-md flex items-center gap-1 hover:underline">
                            View All Queue <span class="material-symbols-outlined text-sm">open_in_new</span>
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Academic Staff</th>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Department</th>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Current Term</th>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Rating</th>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Status</th>
                                    <th
                                        class="px-4 py-3 font-label-md text-label-md text-on-surface-variant border-b border-outline-variant">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/30">
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">
                                                JA</div>
                                            <div>
                                                <p class="font-label-md text-label-md text-on-surface">Dr. Julianne
                                                    Abernathy</p>
                                                <p class="text-xs text-on-surface-variant">Professor, Senior</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">Dept. of Molecular
                                        Biology</td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">2021—2024</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-tertiary text-sm"
                                                style="font-variation-settings: 'FILL' 1;">star</span>
                                            <span class="font-label-md text-label-md">4.9</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full bg-primary/10 text-primary text-[11px] font-bold">READY
                                            FOR SIGN-OFF</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100"
                                                title="Approve">
                                                <span class="material-symbols-outlined">check_circle</span>
                                            </button>
                                            <button class="p-1.5 bg-red-50 text-secondary rounded-lg hover:bg-red-100"
                                                title="Reject/Query">
                                                <span class="material-symbols-outlined">cancel</span>
                                            </button>
                                            <button
                                                class="p-1.5 bg-surface-container-highest text-on-surface-variant rounded-lg"
                                                title="View Dossier">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-secondary/10 flex items-center justify-center text-secondary font-bold text-xs">
                                                MC</div>
                                            <div>
                                                <p class="font-label-md text-label-md text-on-surface">Marcus Chen</p>
                                                <p class="text-xs text-on-surface-variant">Associate Lecturer</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">Faculty of Engineering
                                    </td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">2023—2024</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-tertiary text-sm"
                                                style="font-variation-settings: 'FILL' 1;">star</span>
                                            <span class="font-label-md text-label-md">4.2</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full bg-tertiary-fixed-dim/20 text-on-tertiary-fixed-variant text-[11px] font-bold">DEAN
                                            REVIEW</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100">
                                                <span class="material-symbols-outlined">check_circle</span>
                                            </button>
                                            <button class="p-1.5 bg-red-50 text-secondary rounded-lg hover:bg-red-100">
                                                <span class="material-symbols-outlined">cancel</span>
                                            </button>
                                            <button
                                                class="p-1.5 bg-surface-container-highest text-on-surface-variant rounded-lg">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold text-xs">
                                                SL</div>
                                            <div>
                                                <p class="font-label-md text-label-md text-on-surface">Sarah Lowery</p>
                                                <p class="text-xs text-on-surface-variant">Research Fellow</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">Institute of Fine Arts
                                    </td>
                                    <td class="px-4 py-4 text-body-sm text-on-surface-variant">2022—2025</td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-tertiary text-sm"
                                                style="font-variation-settings: 'FILL' 1;">star</span>
                                            <span class="font-label-md text-label-md">4.7</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="px-3 py-1 rounded-full bg-primary/10 text-primary text-[11px] font-bold">READY
                                            FOR SIGN-OFF</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 bg-green-50 text-green-700 rounded-lg hover:bg-green-100">
                                                <span class="material-symbols-outlined">check_circle</span>
                                            </button>
                                            <button class="p-1.5 bg-red-50 text-secondary rounded-lg hover:bg-red-100">
                                                <span class="material-symbols-outlined">cancel</span>
                                            </button>
                                            <button
                                                class="p-1.5 bg-surface-container-highest text-on-surface-variant rounded-lg">
                                                <span class="material-symbols-outlined">visibility</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Visual Accents & Overlays -->
    <div class="fixed bottom-8 right-8 pointer-events-none opacity-10 -z-10">
        <img alt="" class="w-96 h-96 grayscale"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBXHpFY3tQW7jyq7jOF5q_TVRs8Zk6pc0nBJc3iIW4rlD8VI1OkYdH9ltVUTiWh1vhq002CYqBqgidJwvKjtdTip8DglDC0rFEyy1b-YsnFpLc0oVw3zSmztm_Df3YYR825ReReNxpYxt-NeHLITI0sO4alISHbInZC_CuGKRR75fE5oI4wwd3NLhJmMPsi-38Jjyl4ibvgkLAvdpQ4BiOOk_o6e3fjF5BXwFwtp3KVdbJNnONL6Akqzsjvj26LQr2LdUDXs0CHsao" />
    </div>
    <script>
        // Simple Micro-interactions
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('mousedown', () => {
                el.classList.add('scale-95');
                setTimeout(() => el.classList.remove('scale-95'), 100);
            });
        });

        // Dynamic Chart Bar Animation
        window.addEventListener('load', () => {
            const bars = document.querySelectorAll('.bento-grid .group > div');
            bars.forEach(bar => {
                const targetHeight = bar.style.height;
                bar.style.height = '0';
                setTimeout(() => {
                    bar.style.transition = 'height 1s cubic-bezier(0.34, 1.56, 0.64, 1)';
                    bar.style.height = targetHeight;
                }, 300);
            });
        });
    </script>
</body>

</html>
