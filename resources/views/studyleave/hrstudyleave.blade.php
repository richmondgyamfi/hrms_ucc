<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Leave Portal - Training &amp; Development Selection</title>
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
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }

        .candidate-card:hover {
            transform: translateY(-2px);
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen">
    <!-- SideNavBar Shell -->
    <nav
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low dark:bg-on-background flex flex-col py-6 shadow-sm border-r border-outline-variant z-50">
        <div class="px-6 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary flex items-center justify-center rounded">
                    <span class="material-symbols-outlined text-white" data-icon="school">school</span>
                </div>
                <div>
                    <h1 class="text-headline-sm font-headline-sm font-bold text-primary dark:text-on-primary-container">
                        AL Portal</h1>
                    <p class="text-label-sm text-outline">Institutional</p>
                </div>
            </div>
        </div>
        <div class="flex-1 space-y-1">
            <a class="flex items-center gap-4 px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-4 px-6 py-3 text-primary dark:text-inverse-primary font-bold border-r-4 border-primary bg-primary-fixed-dim/10 transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="fact_check">fact_check</span>
                <span class="text-label-md font-label-md">Training Hub</span>
            </a>
            <a class="flex items-center gap-4 px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="description">description</span>
                <span class="text-label-md font-label-md">Applications</span>
            </a>
            <a class="flex items-center gap-4 px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </div>
        <div class="mt-auto pt-6 border-t border-outline-variant space-y-1">
            <a class="flex items-center gap-4 px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="text-label-md font-label-md">Settings</span>
            </a>
        </div>
    </nav>
    <!-- TopAppBar -->
    <header
        class="fixed top-0 right-0 left-64 bg-surface dark:bg-on-background h-16 flex items-center justify-between px-8 border-b border-outline-variant z-40">
        <div class="flex items-center gap-4 w-1/3">
            <div class="relative w-full">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline"
                    data-icon="search">search</span>
                <input
                    class="w-full bg-surface-container-low border-none rounded-lg pl-10 pr-4 py-2 text-body-sm focus:ring-2 focus:ring-primary/20"
                    placeholder="Search candidates..." type="text" />
            </div>
        </div>
        <div class="flex items-center gap-6">
            <button class="relative text-on-surface-variant hover:text-primary transition-colors"
                onclick="toggleNotifications()">
                <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                <span class="absolute top-0 right-0 w-2 h-2 bg-secondary rounded-full border-2 border-surface"></span>
            </button>
            <button class="text-on-surface-variant hover:text-primary transition-colors">
                <span class="material-symbols-outlined" data-icon="help">help</span>
            </button>
            <div class="flex items-center gap-3 pl-6 border-l border-outline-variant">
                <div class="text-right">
                    <p class="text-label-md font-bold text-on-surface">Admin User</p>
                    <p class="text-label-sm text-outline">Dean's Office</p>
                </div>
                <img class="w-10 h-10 rounded-full border border-outline-variant object-cover"
                    data-alt="Professional headshot of a university administrator in formal attire, clean studio lighting, soft corporate background colors, high resolution."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCP1WMSPWjHlhwaWgYuDoPf6tkNn_cEJBTbWnS2CtpRKlK561PRQXA8AuiOWphBrI0h5nZrircvWPC48sKHVna9WRVrQYZUujWWlELaKXCnd6hI46KX3xP_Mrww133UHSZ4UZu3kprXYKI3WQ60V9yZvFKxBF4QNAde_9YoNB3aWuuLLW7ZlGVpzT62B4Z4F01VnC_dafafLI56mwm95mYDYNDp3wKdFwgwGfBwj-voiOWL-vrAbe4bSj2jSO1U4Tmj8ThTFCwI-lA" />
            </div>
        </div>
    </header>
    <!-- Main Workspace -->
    <main class="ml-64 mt-16 p-8 min-h-[calc(100vh-64px)]">
        <!-- Header Section -->
        <div class="mb-8 flex justify-between items-end">
            <div>
                <nav class="flex items-center gap-2 text-label-sm text-outline mb-2">
                    <span>Training Hub</span>
                    <span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
                    <span class="text-primary font-semibold">Selection Workspace</span>
                </nav>
                <h2 class="text-headline-lg font-headline-lg text-primary">Selection Workspace</h2>
                <p class="text-body-md text-on-surface-variant max-w-2xl">Phase 1: Intention Approval complete. Please
                    finalize the selection for the upcoming 2024/25 Academic Leave Cycle.</p>
            </div>
            <div class="flex gap-3">
                <button
                    class="px-4 py-2 bg-surface-container border border-outline-variant text-on-surface text-label-md rounded font-semibold hover:bg-surface-container-high transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" data-icon="filter_list">filter_list</span>
                    Filter
                </button>
                <button
                    class="px-4 py-2 bg-primary text-white text-label-md rounded font-semibold hover:opacity-90 transition-opacity flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" data-icon="download">download</span> Export List
                </button>
            </div>
        </div>
        <div class="bento-grid">
            <!-- Selection List (Left 8 columns) -->
            <div class="col-span-8 space-y-6">
                <!-- Notification Alert -->
                <div class="bg-primary-fixed-dim/20 border-l-4 border-primary p-4 rounded flex items-start gap-4"
                    id="phase2Alert">
                    <span class="material-symbols-outlined text-primary mt-1" data-icon="info"
                        style="font-variation-settings: 'FILL' 1;">info</span>
                    <div>
                        <p class="text-label-md font-bold text-primary">System Notification</p>
                        <p class="text-body-sm text-on-primary-fixed-variant">Once selection is finalized, candidates
                            will be notified via the 'Phase 2: Formal Application' trigger in their portals.</p>
                    </div>
                    <button class="ml-auto text-outline hover:text-primary" onclick="this.parentElement.remove()">
                        <span class="material-symbols-outlined" data-icon="close">close</span>
                    </button>
                </div>
                <!-- Candidates Table-style Grid -->
                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                    <div
                        class="grid grid-cols-12 gap-4 px-6 py-4 bg-surface-container-low border-b border-outline-variant text-label-md text-outline font-semibold">
                        <div class="col-span-1">Rank</div>
                        <div class="col-span-5">Candidate Profile</div>
                        <div class="col-span-2 text-center">Score</div>
                        <div class="col-span-2 text-center">Department</div>
                        <div class="col-span-2 text-right">Action</div>
                    </div>
                    <!-- List Items -->
                    <div class="divide-y divide-outline-variant">
                        <!-- Item 1 -->
                        <div
                            class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-surface-container-low transition-colors cursor-pointer group">
                            <div class="col-span-1 text-headline-sm text-primary/30 font-bold">01</div>
                            <div class="col-span-5 flex items-center gap-4">
                                <img class="w-12 h-12 rounded-lg object-cover"
                                    data-alt="Portrait of a diverse academic professional, soft light, academic library blurred in background, professional attire, institutional color grading."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCLl8xXCqo6oSTT6cPifBdBNWAch0yYdI33-nSkXdirGYPgV8yxv4NyZ2ExXIyF4OPoQA9_PWFFv5rEm0G7puNvwMMMdeNzxhBxfkchEoe5jXBGSMkx9HjzgobwuuuYubmQsqoWhZPFxrkVFI92LhWLFjkFnhe2UG4PzrPjRXu1b9GOBS3qUk2-w_FfrO92dzKNaPjTN-vPFNjtaf4XgmEdiKeQhok4ixFo4SGkCq-nj8rcwDBImAVefuaGOYK4nnGGpqeIsTx3mSg" />
                                <div>
                                    <h4 class="text-label-md font-bold text-on-surface">Dr. Helena Vance</h4>
                                    <p class="text-label-sm text-outline">Senior Lecturer • Tenure: 8 yrs</p>
                                </div>
                            </div>
                            <div class="col-span-2 text-center">
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-label-sm font-bold border border-green-200">94
                                    / 100</span>
                            </div>
                            <div class="col-span-2 text-center text-body-sm text-on-surface-variant">Computer Science
                            </div>
                            <div class="col-span-2 text-right">
                                <button class="p-2 hover:bg-primary-fixed-dim/20 text-primary rounded-full"
                                    onclick="selectCandidate('Helena Vance')">
                                    <span class="material-symbols-outlined"
                                        data-icon="chevron_right">chevron_right</span>
                                </button>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div
                            class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-surface-container-low transition-colors cursor-pointer">
                            <div class="col-span-1 text-headline-sm text-primary/30 font-bold">02</div>
                            <div class="col-span-5 flex items-center gap-4">
                                <img class="w-12 h-12 rounded-lg object-cover"
                                    data-alt="Portrait of a male academic researcher, professional office setting, wearing a blazer, warm lighting, deep blue and burgundy tones in the environment."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBxySAqfnaeCxS0FYV8gBDJQvyMblMdZvMCGvHoky2Q2MJHYW61g0z6YowabBU1uYel9lIGhXGRoSMJFyX_jUP3yqxwgOnJIXEdioyw2J3McB77P6uwpnb1nxjz4eELXu1ycobcJb8eg_q8-jX4bdiKFAZxsYfoTw0oKSZnAwxmM8o4rOFSMf7zoboMiUIgT88g70N7rn_TwfAmCOHWfbqep0YTFJjdhgAWJVaD4nBSKHFOgST-ec4zJDekoPRbVAkMpum-AKu9WZc" />
                                <div>
                                    <h4 class="text-label-md font-bold text-on-surface">Prof. Marcus Thorne</h4>
                                    <p class="text-label-sm text-outline">Dept. Head • Tenure: 12 yrs</p>
                                </div>
                            </div>
                            <div class="col-span-2 text-center">
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-label-sm font-bold border border-green-200">91
                                    / 100</span>
                            </div>
                            <div class="col-span-2 text-center text-body-sm text-on-surface-variant">Economics</div>
                            <div class="col-span-2 text-right">
                                <button class="p-2 hover:bg-primary-fixed-dim/20 text-primary rounded-full">
                                    <span class="material-symbols-outlined"
                                        data-icon="chevron_right">chevron_right</span>
                                </button>
                            </div>
                        </div>
                        <!-- Item 3 -->
                        <div
                            class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-surface-container-low transition-colors cursor-pointer">
                            <div class="col-span-1 text-headline-sm text-primary/30 font-bold">03</div>
                            <div class="col-span-5 flex items-center gap-4">
                                <img class="w-12 h-12 rounded-lg object-cover"
                                    data-alt="Portrait of a female faculty member, friendly expression, modern academic building interior, bright airy lighting, corporate modern photography style."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA32-cbqTEBoWfyu-hEsC9PeXufh7InSu9U4R-jEJe5ZOXU5NayGRX7GEtk5fBmP_EWnlUTX3EAlQejtKYR-vL-xes0ZpGMeeX58VBddembukaXl4-SdSPAo6kZJD7rQef9EoUfs1eTgbNpPSuaoCH_Y9I4jIpil6UdAsUQxJZ8OmMSTDrzhhe5BYYshQqLIreIyITwREneDdwZjgrUQf3JX3VOiWicoFeBkVTk1z2H7i8jJJDUkH-vLXjbnRSaKF7yhkxxoIwJqS8" />
                                <div>
                                    <h4 class="text-label-md font-bold text-on-surface">Dr. Sarah Jenkins</h4>
                                    <p class="text-label-sm text-outline">Assistant Prof • Tenure: 4 yrs</p>
                                </div>
                            </div>
                            <div class="col-span-2 text-center">
                                <span
                                    class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-label-sm font-bold border border-yellow-200">88
                                    / 100</span>
                            </div>
                            <div class="col-span-2 text-center text-body-sm text-on-surface-variant">Biotechnology
                            </div>
                            <div class="col-span-2 text-right">
                                <button class="p-2 hover:bg-primary-fixed-dim/20 text-primary rounded-full">
                                    <span class="material-symbols-outlined"
                                        data-icon="chevron_right">chevron_right</span>
                                </button>
                            </div>
                        </div>
                        <!-- Item 4 -->
                        <div
                            class="grid grid-cols-12 gap-4 px-6 py-5 items-center hover:bg-surface-container-low transition-colors cursor-pointer">
                            <div class="col-span-1 text-headline-sm text-primary/30 font-bold">04</div>
                            <div class="col-span-5 flex items-center gap-4">
                                <img class="w-12 h-12 rounded-lg object-cover"
                                    data-alt="Academic administrator portrait, male, confident pose, institutional campus garden in background, soft morning sunlight, high contrast and clarity."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDggd7gFSJUMqWD-14P5RTZ5VdXj3gjwmTwNa5TYvwhfznt6DO20n_i34Ps6p94wqaXPiXpaw77sr-efI6apaow8G8FzoAZa3OOiQhezhn1OuRHFcl6yd6VSfHGUKDRxRRxjIOKKhpIQQQ8gSBe1xTcTKS2EADGXkKjg5rGn_AC2d7QkBrhVioWQ1vYuDPkqESmWm1GxYFHJF5UDE9gWyz50m_JU-xS3PIufPtwHj0nQ7r4ZPcbPA82aG0dbMB50XGQ0hk__nDaHDs" />
                                <div>
                                    <h4 class="text-label-md font-bold text-on-surface">David Miller</h4>
                                    <p class="text-label-sm text-outline">Lecturer • Tenure: 6 yrs</p>
                                </div>
                            </div>
                            <div class="col-span-2 text-center">
                                <span
                                    class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-label-sm font-bold border border-yellow-200">82
                                    / 100</span>
                            </div>
                            <div class="col-span-2 text-center text-body-sm text-on-surface-variant">Applied Arts</div>
                            <div class="col-span-2 text-right">
                                <button class="p-2 hover:bg-primary-fixed-dim/20 text-primary rounded-full">
                                    <span class="material-symbols-outlined"
                                        data-icon="chevron_right">chevron_right</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Selection Decision Sidebar (Right 4 columns) -->
            <div class="col-span-4 space-y-6">
                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 shadow-sm sticky top-24">
                    <h3 class="text-headline-sm text-primary mb-1">Selection Decision</h3>
                    <p class="text-label-sm text-outline mb-6">Reviewing: <span class="text-secondary font-bold"
                            id="activeCandidate">Dr. Helena Vance</span></p>
                    <div class="space-y-4 mb-8">
                        <div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant">
                            <p class="text-label-sm text-outline mb-2">Score Analysis</p>
                            <div class="flex items-center gap-4">
                                <div class="flex-1 h-2 bg-outline-variant rounded-full overflow-hidden">
                                    <div class="h-full bg-primary w-[94%]"></div>
                                </div>
                                <span class="text-label-md font-bold text-primary">94%</span>
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-outline-variant">
                            <p class="text-label-sm text-outline mb-1">Intention Rationale</p>
                            <p class="text-body-sm text-on-surface-variant italic">"Proposed sabbatical to focus on AI
                                Ethics research in Singapore. Strong alignment with institutional goals for 2025."</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <button
                            class="w-full py-4 bg-primary text-white rounded-lg font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-[0.98]">
                            <span class="material-symbols-outlined" data-icon="check_circle"
                                style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            Approve for Formal Application
                        </button>
                        <button
                            class="w-full py-4 bg-surface-container text-on-surface border border-outline-variant rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-surface-container-high transition-all active:scale-[0.98]">
                            <span class="material-symbols-outlined" data-icon="update">update</span>
                            Defer
                        </button>
                        <button
                            class="w-full py-4 bg-secondary-container text-on-secondary rounded-lg font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-all active:scale-[0.98]">
                            <span class="material-symbols-outlined" data-icon="cancel">cancel</span>
                            Disapprove
                        </button>
                    </div>
                    <div class="mt-8 pt-6 border-t border-outline-variant">
                        <label
                            class="block text-label-sm font-bold text-outline mb-2 uppercase tracking-wider">Internal
                            Decision Notes</label>
                        <textarea
                            class="w-full bg-surface border border-outline-variant rounded p-3 text-body-sm focus:ring-1 focus:ring-primary outline-none"
                            placeholder="Add justification for the committee..." rows="3"></textarea>
                    </div>
                </div>
                <!-- Stats/Mini Bento -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
                        <p class="text-label-sm text-outline">Slots Left</p>
                        <p class="text-headline-md text-primary">12 / 20</p>
                    </div>
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
                        <p class="text-label-sm text-outline">Budget Used</p>
                        <p class="text-headline-md text-secondary">64%</p>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Notification Sidebar (Hidden by default) -->
    <div class="fixed right-0 top-0 h-full w-80 bg-surface-container-lowest border-l border-outline-variant shadow-2xl z-[60] translate-x-full transition-transform duration-300 ease-in-out"
        id="notificationPanel">
        <div class="p-6 h-full flex flex-col">
            <div class="flex items-center justify-between mb-8">
                <h3 class="text-headline-sm text-primary">Notifications</h3>
                <button class="text-outline hover:text-primary" onclick="toggleNotifications()">
                    <span class="material-symbols-outlined" data-icon="close">close</span>
                </button>
            </div>
            <div class="flex-1 space-y-4 overflow-y-auto">
                <div class="p-3 bg-primary-fixed-dim/10 rounded-lg border-l-4 border-primary">
                    <p class="text-label-md font-bold text-on-surface">Intention Phase Closed</p>
                    <p class="text-body-sm text-outline">All 142 intentions have been reviewed. Selection workspace is
                        now active.</p>
                    <p class="text-[10px] text-primary mt-2 font-bold">2 HOURS AGO</p>
                </div>
                <div class="p-3 hover:bg-surface-container-low transition-colors rounded-lg border-l-4 border-outline">
                    <p class="text-label-md font-bold text-on-surface">Dean Approval Required</p>
                    <p class="text-body-sm text-outline">Financial department has flagged 2 applications for budget
                        review.</p>
                    <p class="text-[10px] text-outline mt-2">5 HOURS AGO</p>
                </div>
                <div class="p-3 hover:bg-surface-container-low transition-colors rounded-lg border-l-4 border-outline">
                    <p class="text-label-md font-bold text-on-surface">Phase 2 Ready</p>
                    <p class="text-body-sm text-outline">System is ready to trigger Phase 2: Formal Applications for
                        selected staff.</p>
                    <p class="text-[10px] text-outline mt-2">YESTERDAY</p>
                </div>
            </div>
            <button class="w-full py-3 text-primary text-label-md font-bold border-t border-outline-variant mt-4">
                Mark all as read
            </button>
        </div>
    </div>
    <script>
        function toggleNotifications() {
            const panel = document.getElementById('notificationPanel');
            panel.classList.toggle('translate-x-full');
        }

        function selectCandidate(name) {
            document.getElementById('activeCandidate').innerText = name;
            // Visual feedback on list could go here
        }

        // Lightweight entrance animations
        document.addEventListener('DOMContentLoaded', () => {
            const cards = document.querySelectorAll('.grid > div');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(10px)';
                setTimeout(() => {
                    card.style.transition = 'all 0.4s ease-out';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 50 * index);
            });
        });
    </script>
</body>

</html>
