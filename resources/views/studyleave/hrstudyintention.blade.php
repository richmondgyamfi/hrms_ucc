<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Leave Portal - Study Leave Management</title>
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
                        "inverse-on-surface": "#eff1f3",
                        "secondary": "#b6171e",
                        "surface-bright": "#f8f9fb",
                        "on-secondary-fixed-variant": "#930010",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-fixed-variant": "#544600",
                        "tertiary": "#705d00",
                        "on-secondary": "#ffffff",
                        "surface": "#f8f9fb",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#2d3133",
                        "surface-container-high": "#e6e8ea",
                        "on-primary": "#ffffff",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a",
                        "outline": "#767683",
                        "on-tertiary-container": "#4c3e00",
                        "secondary-fixed-dim": "#ffb3ac",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container": "#eceef0",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline-variant": "#c6c5d4",
                        "on-secondary-container": "#fffbff",
                        "primary": "#000666",
                        "inverse-primary": "#bdc2ff",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "tertiary-fixed": "#ffe170",
                        "primary-fixed": "#e0e0ff",
                        "surface-tint": "#4c56af",
                        "surface-dim": "#d8dadc",
                        "on-surface-variant": "#454652",
                        "background": "#f8f9fb",
                        "on-primary-container": "#8690ee",
                        "secondary-fixed": "#ffdad6",
                        "secondary-container": "#da3433",
                        "on-tertiary-fixed": "#221b00",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "on-background": "#191c1e",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed": "#410003",
                        "tertiary-container": "#c9a800",
                        "primary-container": "#1a237e",
                        "on-surface": "#191c1e"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1440px",
                        "base": "8px",
                        "margin-desktop": "32px",
                        "margin-mobile": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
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
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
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
            background-color: #f8f9fb;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #e0e4e8;
            border-radius: 10px;
        }

        .ambient-card {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.08);
            border: 1px solid #e0e4e8;
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- SideNavBar (Shared Component) -->
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low dark:bg-on-background shadow-sm flex flex-col py-6 z-50 border-r border-outline-variant">
        <div class="px-6 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">school</span>
            </div>
            <div>
                <h2 class="text-label-md font-label-md font-bold text-primary">Study Leave Management</h2>
                <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Institutional Portal</p>
            </div>
        </div>
        <nav class="flex-1 px-3 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-in-out text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="text-body-md font-body-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-in-out text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">description</span>
                <span class="text-body-md font-body-md">Applications</span>
            </a>
            <!-- Active Tab: Approvals -->
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-in-out text-primary dark:text-inverse-primary font-bold border-r-4 border-primary dark:border-inverse-primary bg-primary-fixed-dim/10"
                href="#">
                <span class="material-symbols-outlined">fact_check</span>
                <span class="text-body-md font-body-md">Approvals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-in-out text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">school</span>
                <span class="text-body-md font-body-md">Training Hub</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 ease-in-out text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                <span class="text-body-md font-body-md">Reports</span>
            </a>
        </nav>
        <div class="px-3 mt-auto space-y-1">
            <button
                class="w-full mb-6 bg-primary text-white py-3 px-4 rounded-xl font-bold flex items-center justify-center gap-2 hover:bg-primary-container transition-colors shadow-lg shadow-primary/20">
                <span class="material-symbols-outlined">add</span>
                <span>New Application</span>
            </button>
            <a class="flex items-center gap-3 px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="text-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 rounded-xl text-on-surface-variant hover:bg-surface-container-high"
                href="#">
                <span class="material-symbols-outlined">contact_support</span>
                <span class="text-label-md">Support</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen flex flex-col">
        <!-- TopNavBar (Shared Component) -->
        <header
            class="h-16 flex justify-between items-center w-full px-margin-desktop bg-surface border-b border-outline-variant sticky top-0 z-40">
            <div class="flex items-center gap-8">
                <h1 class="text-headline-sm font-headline-sm font-bold text-primary">Academic Leave Portal</h1>
                <div class="relative hidden lg:block">
                    <span class="absolute inset-y-0 left-3 flex items-center text-outline">
                        <span class="material-symbols-outlined">search</span>
                    </span>
                    <input
                        class="pl-10 pr-4 py-1.5 bg-surface-container-low border border-outline-variant rounded-full text-body-sm focus:ring-2 focus:ring-primary focus:border-transparent w-64 outline-none transition-all"
                        placeholder="Search applications..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-low text-on-surface-variant">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-low text-on-surface-variant">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
                <div class="flex items-center gap-3 cursor-pointer group">
                    <div class="text-right">
                        <p class="text-label-md font-bold text-on-surface">Dr. Elena Vance</p>
                        <p class="text-[10px] text-on-surface-variant uppercase">Dean of Faculty</p>
                    </div>
                    <img class="w-10 h-10 rounded-full border-2 border-primary-fixed-dim object-cover"
                        data-alt="A professional headshot of a female university dean with glasses, wearing a formal navy suit, in a bright academic office setting. The lighting is soft and natural, emphasizing a professional yet approachable leadership persona. High-quality corporate photography style with a clean, blurred background of bookshelves."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBq9wPQA-WJw696lwZEKfUOoHRyU6KK8bK-Euf9fEYvhJQQub6g-5NS6z7153y7kmya06aOU4IIxG33X5qULNqUVyXd5A6chmOL7vWXns4of5pNXQMxhLwVBrWhHWS4FlXgEuvBzwBhYecqQja-g6SqG6Ndg_uNloVz1S-WsfMs9FjhFAOtRdr7S6jlb3-X648YlrcdnDSr-opMQOUuqR6e6rsMp-hfY3ZRuHQ1Elbq6lVMFKJhaPm6-4x_HvUaGy37NdQ5YEykfNY" />
                </div>
            </div>
        </header>
        <!-- Page Content -->
        <div class="p-8 max-w-[1440px] mx-auto w-full space-y-8">
            <!-- Summary Stats Section -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Summary Card 1 -->
                <div class="ambient-card bg-white p-6 rounded-xl flex items-center gap-6">
                    <div
                        class="w-14 h-14 bg-tertiary-fixed rounded-xl flex items-center justify-center text-on-tertiary-fixed">
                        <span class="material-symbols-outlined text-3xl"
                            style="font-variation-settings: 'FILL' 1;">pending_actions</span>
                    </div>
                    <div>
                        <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold">Pending
                            Selection</p>
                        <h3 class="text-headline-md font-headline-md text-primary">14 Applications</h3>
                    </div>
                </div>
                <!-- Summary Card 2 -->
                <div class="ambient-card bg-white p-6 rounded-xl flex items-center gap-6">
                    <div class="w-14 h-14 bg-primary-fixed rounded-xl flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                    </div>
                    <div>
                        <p class="text-label-sm uppercase tracking-widest text-on-surface-variant font-bold">Approved
                            Intentions</p>
                        <h3 class="text-headline-md font-headline-md text-primary">42 Approved</h3>
                    </div>
                </div>
                <!-- Summary Card 3 (Visual Placeholder/Trend) -->
                <div class="ambient-card bg-primary-container p-6 rounded-xl relative overflow-hidden text-white">
                    <div class="relative z-10">
                        <p class="text-label-sm uppercase tracking-widest text-on-primary-container font-bold">Cycle
                            Completion</p>
                        <h3 class="text-headline-md font-headline-md">78% Processed</h3>
                        <div class="mt-2 w-full bg-white/20 h-2 rounded-full overflow-hidden">
                            <div class="bg-inverse-primary h-full w-[78%]"></div>
                        </div>
                    </div>
                    <div class="absolute -right-4 -bottom-4 opacity-10 rotate-12">
                        <span class="material-symbols-outlined text-9xl">auto_graph</span>
                    </div>
                </div>
            </section>
            <!-- Table Section (Bento Inspired Layout) -->
            <div class="grid grid-cols-12 gap-6">
                <!-- Main Applications Table -->
                <section class="col-span-12 lg:col-span-9 space-y-4">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary">list_alt</span>
                            <h2 class="text-headline-sm font-headline-sm text-primary">Active Intention Applications
                            </h2>
                        </div>
                        <div class="flex gap-2">
                            <button
                                class="px-4 py-2 border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-low flex items-center gap-2 transition-colors">
                                <span class="material-symbols-outlined text-sm">filter_list</span> Filter
                            </button>
                            <button
                                class="px-4 py-2 border border-outline-variant rounded-lg text-label-md font-bold hover:bg-surface-container-low flex items-center gap-2 transition-colors">
                                <span class="material-symbols-outlined text-sm">download</span> Export
                            </button>
                        </div>
                    </div>
                    <div class="ambient-card bg-white rounded-xl overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface-container-low">
                                <tr>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Staff Name</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Department</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Study Area</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                        Status</th>
                                    <th
                                        class="px-6 py-4 text-label-md font-label-md text-on-surface-variant border-b border-outline-variant text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <!-- Row 1 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold text-xs">
                                                AS</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Dr. Aris Thorne</p>
                                                <p class="text-[11px] text-outline">ID: EMP-0922</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Cognitive Science</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Neural Plasticity
                                            PhD</span>
                                        <p class="text-[11px] text-outline">University of Edinburgh</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-tertiary-fixed text-on-tertiary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary mr-1.5"></span> Pending
                                            HOD
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 2 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold text-xs">
                                                ML</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Sarah Jenkins</p>
                                                <p class="text-[11px] text-outline">ID: EMP-1104</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Archival Studies</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Digital Curation
                                            Masters</span>
                                        <p class="text-[11px] text-outline">UCL London</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-secondary-fixed text-on-secondary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary mr-1.5"></span> Dean
                                            Review
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 3 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center text-on-surface-variant font-bold text-xs">
                                                KM</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Prof. Kevin Meyer</p>
                                                <p class="text-[11px] text-outline">ID: EMP-0043</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Applied Physics</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Post-Doc Quantum
                                            Lab</span>
                                        <p class="text-[11px] text-outline">MIT (Research Leave)</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-outline-variant/30 text-outline">
                                            <span class="w-1.5 h-1.5 rounded-full bg-outline mr-1.5"></span> Selection
                                            Stage
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 4 -->
                                <tr class="hover:bg-surface-container-lowest transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-primary-fixed-dim flex items-center justify-center text-on-primary-fixed-variant font-bold text-xs">
                                                LB</div>
                                            <div>
                                                <p class="text-body-md font-bold text-on-surface">Linda Blair</p>
                                                <p class="text-[11px] text-outline">ID: EMP-2210</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-body-md text-on-surface-variant">Modern History</td>
                                    <td class="px-6 py-4">
                                        <span class="text-body-md font-medium text-on-surface">Medieval Law
                                            Thesis</span>
                                        <p class="text-[11px] text-outline">Oxford University</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-tertiary-fixed text-on-tertiary-fixed">
                                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary mr-1.5"></span> Pending
                                            HOD
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <button
                                                class="px-3 py-1.5 text-label-sm font-bold text-primary hover:bg-primary/5 rounded transition-colors">View
                                                Dossier</button>
                                            <button
                                                class="px-3 py-1.5 bg-primary text-white text-label-sm font-bold rounded hover:shadow-md transition-all">Review</button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="px-6 py-4 bg-surface-container-low flex items-center justify-between">
                            <p class="text-label-sm text-on-surface-variant">Showing 4 of 14 entries</p>
                            <div class="flex gap-2">
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white disabled:opacity-50"
                                    disabled="">
                                    <span class="material-symbols-outlined text-sm">chevron_left</span>
                                </button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-primary bg-primary text-white text-label-sm font-bold">1</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white text-label-sm font-bold hover:bg-surface-container-low">2</button>
                                <button
                                    class="w-8 h-8 flex items-center justify-center rounded border border-outline-variant bg-white">
                                    <span class="material-symbols-outlined text-sm">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Sidebar Notifications / Quick Insights -->
                <aside class="col-span-12 lg:col-span-3 space-y-6">
                    <div class="ambient-card bg-white p-6 rounded-xl">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-label-md font-bold text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined text-sm">notifications_active</span> Upcoming
                                Deadlines
                            </h3>
                            <span class="text-[10px] text-secondary font-bold uppercase">Critical</span>
                        </div>
                        <ul class="space-y-4">
                            <li class="p-3 bg-error-container/20 rounded-lg border-l-4 border-error">
                                <p class="text-label-sm font-bold text-on-error-container">Faculty Review Phase</p>
                                <p class="text-[11px] text-on-surface-variant">Ends in 2 days (Friday, 24th Oct)</p>
                            </li>
                            <li class="p-3 bg-tertiary-container/10 rounded-lg border-l-4 border-tertiary">
                                <p class="text-label-sm font-bold text-on-tertiary-container">Budget Allocation Meeting
                                </p>
                                <p class="text-[11px] text-on-surface-variant">Scheduled for Oct 29th, 10:00 AM</p>
                            </li>
                        </ul>
                        <button
                            class="w-full mt-6 py-2 border border-outline-variant rounded-lg text-label-sm font-bold text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            View Full Calendar
                        </button>
                    </div>
                    <!-- Visual Insight Card -->
                    <div class="ambient-card bg-white p-6 rounded-xl overflow-hidden relative">
                        <h3 class="text-label-md font-bold text-primary mb-4">Distribution by Rank</h3>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Professors</span>
                                    <span class="text-primary">12%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-secondary w-[12%]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Associate Professors</span>
                                    <span class="text-primary">35%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-primary w-[35%]"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between text-[11px] mb-1 font-bold">
                                    <span class="text-on-surface-variant">Lecturers</span>
                                    <span class="text-primary">53%</span>
                                </div>
                                <div class="h-2 bg-surface-container-high rounded-full overflow-hidden">
                                    <div class="h-full bg-tertiary w-[53%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Support Contact -->
                    <div class="ambient-card bg-primary text-white p-6 rounded-xl relative">
                        <div class="relative z-10">
                            <h3 class="text-label-md font-bold mb-2">Need HR Assistance?</h3>
                            <p class="text-[11px] opacity-80 mb-4">Our study leave coordinators are available for
                                policy clarification.</p>
                            <button
                                class="px-4 py-2 bg-white text-primary text-label-sm font-bold rounded-lg hover:bg-inverse-on-surface transition-colors">
                                Open Live Chat
                            </button>
                        </div>
                        <div class="absolute -right-2 -bottom-2 opacity-20">
                            <span class="material-symbols-outlined text-7xl">support_agent</span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </main>
    <!-- FAB for quick action (Suppressed on details, shown here as it is a dashboard) -->
    <button
        class="fixed bottom-8 right-8 w-14 h-14 bg-secondary text-white rounded-full shadow-2xl flex items-center justify-center hover:scale-110 active:scale-95 transition-all z-50">
        <span class="material-symbols-outlined text-3xl">add</span>
    </button>
    <script>
        // Micro-interaction for table rows
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.transform = 'translateX(4px)';
                row.style.transition = 'transform 0.2s ease-out';
            });
            row.addEventListener('mouseleave', () => {
                row.style.transform = 'translateX(0)';
            });
        });

        // Simple search feedback
        const searchInput = document.querySelector('input[type="text"]');
        searchInput.addEventListener('focus', () => {
            searchInput.parentElement.classList.add('ring-2', 'ring-primary/20');
        });
        searchInput.addEventListener('blur', () => {
            searchInput.parentElement.classList.remove('ring-2', 'ring-primary/20');
        });
    </script>
</body>

</html>
