<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Staff Self-Assessment | University Staff Appraisal System</title>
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
                        "surface-container": "#eceef0",
                        "secondary": "#b6171e",
                        "on-surface": "#191c1e",
                        "surface-bright": "#f8f9fb",
                        "on-error": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "inverse-surface": "#2d3133",
                        "surface-tint": "#4c56af",
                        "secondary-fixed-dim": "#ffb3ac",
                        "inverse-primary": "#bdc2ff",
                        "on-surface-variant": "#454652",
                        "outline-variant": "#c6c5d4",
                        "on-background": "#191c1e",
                        "surface-dim": "#d8dadc",
                        "surface-container-highest": "#e0e3e5",
                        "primary": "#000666",
                        "on-tertiary": "#ffffff",
                        "outline": "#767683",
                        "on-tertiary-container": "#4c3e00",
                        "surface": "#f8f9fb",
                        "error": "#ba1a1a",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed-variant": "#343d96",
                        "secondary-fixed": "#ffdad6",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f2f4f6",
                        "error-container": "#ffdad6",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-variant": "#e0e3e5",
                        "tertiary": "#705d00",
                        "primary-fixed-dim": "#bdc2ff",
                        "primary-fixed": "#e0e0ff",
                        "primary-container": "#1a237e",
                        "on-tertiary-fixed": "#221b00",
                        "on-secondary-fixed-variant": "#930010",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary-fixed-variant": "#544600",
                        "surface-container-high": "#e6e8ea",
                        "on-secondary-container": "#fffbff",
                        "inverse-on-surface": "#eff1f3",
                        "background": "#f8f9fb",
                        "on-primary-container": "#8690ee",
                        "on-primary-fixed": "#000767",
                        "secondary-container": "#da3433",
                        "tertiary-fixed": "#ffe170"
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
                        "label-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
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
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .form-stepper-active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 100%;
            height: 2px;
            background-color: #000666;
        }
    </style>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen">
    <!-- SideNavBar Component -->
    <aside
        class="flex flex-col h-screen fixed left-0 top-0 p-base bg-surface-container border-r border-outline-variant w-72 z-50">
        <div class="flex items-center gap-3 px-4 py-6">
            <img alt="University Crest Logo" class="h-12 w-12 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB5xJZr3vVIDJ9CwcJNhanMxCHdVQddTuAOqhwtD6QHx-MkRrU-aUqL0b6gv71vUG2jHe352TwGe47g-SzEMLYiXZBeKT9y65SO9EEgt1Q7Odl-4xCtDicVyosSGlOAvaRttX1u9FgtQXx0Vl3hQTQUPOyckcWQFCv1KJqjxy-ppyBPMWcf57VuLIY2NPZxyuxy4-3z0UoCCikjkd50xOUuNmZ24D3OdIPyJ_I8cLUf_Be5S_upaT5ibBz-UKyj3Yox0Qjcxim6aeE" />
            <div>
                <h1 class="text-headline-sm font-headline-sm font-bold text-primary">Academic Affairs</h1>
                <p class="text-label-sm font-label-sm text-on-surface-variant">Staff Appraisal Portal</p>
            </div>
        </div>
        <nav class="flex-1 mt-6 px-2 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary font-bold rounded-lg scale-[0.98] transition-transform duration-200"
                href="#">
                <span class="material-symbols-outlined" data-icon="assignment_turned_in">assignment_turned_in</span>
                <span class="text-label-md font-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="track_changes">track_changes</span>
                <span class="text-label-md font-label-md">Goals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </nav>
        <div class="px-4 py-4">
            <button
                class="w-full py-3 bg-secondary text-on-secondary text-label-md font-label-md rounded-lg shadow-sm hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                <span class="material-symbols-outlined" data-icon="add">add</span>
                New Appraisal
            </button>
        </div>
        <div class="mt-auto px-2 pb-6 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span class="text-label-md font-label-md">Support</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="text-label-md font-label-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <main class="ml-72 min-h-screen flex flex-col">
        <!-- TopNavBar Component -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-20 bg-surface-container-lowest border-b border-outline-variant shadow-sm z-40 sticky top-0">
            <div class="flex items-center gap-4">
                <h2 class="text-headline-sm font-headline-sm font-bold text-primary">Annual Appraisal: 2023/2024</h2>
                <span
                    class="bg-tertiary-container text-on-tertiary-fixed px-3 py-1 rounded-full text-label-sm font-label-sm">In
                    Progress</span>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline"
                        data-icon="search">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full text-body-sm w-64 focus:ring-2 focus:ring-primary"
                        placeholder="Search guidelines..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors">
                        <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                    </button>
                    <button
                        class="text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors">
                        <span class="material-symbols-outlined" data-icon="settings">settings</span>
                    </button>
                    <div class="h-10 w-10 rounded-full overflow-hidden border border-outline-variant">
                        <img alt="University Staff Profile Avatar" class="h-full w-full object-cover"
                            data-alt="A professional headshot of a middle-aged university professor with a warm, confident expression. He is wearing a dark navy academic blazer and a light blue dress shirt, set against a blurred background of a modern campus library with soft morning sunlight streaming through large windows. The lighting is crisp and academic, emphasizing reliability and professional authority."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDrNQW82pJ83Ke-AwWjwhb0FW1t02sZrkVXFpvRjlohhrWw1oh2hXhn5XLBs0huhk-ardG16p_uc5VH7fZpsOxg6EYHY8MNxjs6ZrXH6aJ52nZ03ozUT6lmFlicrbyTWTEZpWCSWXHiMRtDliY_6ybnzxyiWlGdRMZBy1rHd_gc_VpI0JFqjgkYZlpsXm6PzR1jDsMP9YkRlva4jrjS3s13p9_UKDPO86uwUmHzLOL5GsFe_I67Zw4E0o0aJ4TIBDzhd8N6mi6ZLmc" />
                    </div>
                </div>
            </div>
        </header>
        <!-- Appraisal Content -->
        <div class="p-margin-desktop max-w-5xl mx-auto w-full">
            <!-- Multi-step Stepper -->
            <div class="mb-10 flex border-b border-outline-variant">
                <button class="px-6 py-4 text-label-md font-label-md text-primary border-b-2 border-primary">1. Goals
                    &amp; KPIs</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">2.
                    Competency</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">3.
                    Narrative</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">4.
                    Development</button>
            </div>
            <div class="space-y-gutter">
                <!-- Section 1: Goal Setting & KPI Tracking -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] overflow-hidden border border-outline-variant">
                    <div
                        class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 1: Goal Setting &amp; KPI
                            Tracking</h3>
                        <button
                            class="text-primary flex items-center gap-1 text-label-md font-label-md hover:underline">
                            <span class="material-symbols-outlined" data-icon="add_circle">add_circle</span> Add Goal
                        </button>
                    </div>
                    <div class="p-6">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="text-left border-b border-outline-variant">
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Agreed Goal / KPI</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Weight</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Progress</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Publish 2 Q1 Journal Papers
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Academic research output for
                                            2023/24 cycle</div>
                                    </td>
                                    <td class="py-4 text-body-md">40%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 50%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">50%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container/20 text-tertiary font-label-sm text-xs rounded-full uppercase">On
                                            Track</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Curriculum Redesign: CS-402
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Update course materials for
                                            AI integration</div>
                                    </td>
                                    <td class="py-4 text-body-md">30%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 100%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">100%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 font-label-sm text-xs rounded-full uppercase">Completed</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Supervise 5 Honors Theses
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Guiding final year students
                                            through research</div>
                                    </td>
                                    <td class="py-4 text-body-md">30%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 80%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">80%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container/20 text-tertiary font-label-sm text-xs rounded-full uppercase">On
                                            Track</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                <!-- Section 2: Competency Evaluation -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] overflow-hidden border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 2: Competency Evaluation
                        </h3>
                    </div>
                    <div class="p-6 space-y-8">
                        <p class="text-body-md text-on-surface-variant italic">Rate your performance in the following
                            core academic pillars using the scale: 1 (Poor) to 5 (Outstanding).</p>
                        <div class="space-y-6">
                            <!-- Research -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">Research &amp; Scholarship</h4>
                                        <p class="text-body-sm text-on-surface-variant">Quality and quantity of
                                            publications, grants, and scholarly activities.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Teaching -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">Teaching &amp; Instruction</h4>
                                        <p class="text-body-sm text-on-surface-variant">Instructional design, student
                                            evaluations, and pedagogical innovation.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Service -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">University &amp; Community
                                            Service</h4>
                                        <p class="text-body-sm text-on-surface-variant">Committee work, public
                                            outreach, and administrative contributions.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section 3: Self-Assessment Narrative -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 3: Self-Assessment Narrative
                        </h3>
                    </div>
                    <div class="p-6">
                        <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Reflect on your
                            achievements, challenges, and significant contributions during this appraisal cycle.</label>
                        <textarea class="w-full h-40 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                            placeholder="Enter your reflection here..."></textarea>
                        <p class="mt-2 text-label-sm text-on-surface-variant text-right">Words: 0/500</p>
                    </div>
                </section>
                <!-- Section 4: Development Plan -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 4: Development Plan</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Short-term
                                Goals (Next 12 months)</label>
                            <textarea class="w-full h-24 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                                placeholder="What are your primary objectives for the coming year?"></textarea>
                        </div>
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Training
                                &amp; Support Required</label>
                            <textarea class="w-full h-24 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                                placeholder="Identify any resources, training, or mentorship needed to achieve your goals."></textarea>
                        </div>
                    </div>
                </section>
                <!-- Sticky Action Footer -->
                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col md:flex-row justify-between items-center gap-4 sticky bottom-8 shadow-lg">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-green-600"
                            data-icon="cloud_done">cloud_done</span>
                        <span class="text-label-md font-label-md">Last saved at 10:45 AM</span>
                    </div>
                    <div class="flex gap-4">
                        <button
                            class="px-8 py-3 border border-primary text-primary text-label-md font-label-md rounded-lg hover:bg-surface-container-low transition-colors">
                            Save Draft
                        </button>
                        <button
                            class="px-8 py-3 bg-primary text-on-primary text-label-md font-label-md rounded-lg shadow hover:opacity-90 transition-opacity flex items-center gap-2">
                            Submit to HOD
                            <span class="material-symbols-outlined" data-icon="send">send</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- System Footer -->
        <footer class="mt-auto py-8 border-t border-outline-variant bg-surface-container-low">
            <div class="px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <img alt="University Crest Logo" class="h-8 w-8 grayscale opacity-50"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWJyAaIK3_VJcxdMMSC-EuGkUsis52yHluI0sXkwhgAi7BgKwUvt0PH6FA-AmCwgiWxqe6kT7WNlEifL9_M4XXORLzA5cfedVPy2iLg50IPp-vBDXjaVcR5-ROdEu8swlXwEcsH32EDphnvRnH9AlNiyaMUFcNk0v4_w70gVVP-_lkqoEUAoWAIq1MzCGnqiJJ5kEhSRSFDcqrjrOJsZIYoQrI9XRnzrfe5nYugz1qSSs08sfTDsslFcXB1cF6CDl_IsiFrmcZHWE" />
                    <p class="text-label-sm font-label-sm text-on-surface-variant">© 2024 University Staff Appraisal
                        System | Academic Affairs Division</p>
                </div>
                <div class="flex gap-6 text-label-sm font-label-sm text-on-surface-variant">
                    <a class="hover:text-primary underline" href="#">Privacy Policy</a>
                    <a class="hover:text-primary underline" href="#">Staff Handbook</a>
                    <a class="hover:text-primary underline" href="#">Help Desk</a>
                </div>
            </div>
        </footer>
    </main>
    <script>
        // Simple micro-interactions for the form
        document.querySelectorAll('textarea').forEach(textarea => {
            textarea.addEventListener('input', function() {
                this.style.borderColor = '#000666';
            });
            textarea.addEventListener('blur', function() {
                this.style.borderColor = '';
            });
        });

        // Simulating the save status
        setInterval(() => {
            const saveStatus = document.querySelector('.text-green-600').parentElement;
            const now = new Date();
            const timeStr = now.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });
            saveStatus.querySelector('span:last-child').textContent = `Last saved at ${timeStr}`;
        }, 60000);
    </script>
</body>

</html>
