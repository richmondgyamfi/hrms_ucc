<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HOD/Dean Review Hub - University Staff Appraisal System</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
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
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-background font-body-md min-h-screen">
    <!-- Sidebar Navigation -->
    <aside
        class="flex flex-col h-screen fixed left-0 top-0 p-base bg-surface-container dark:bg-surface-dim border-r border-outline-variant dark:border-outline w-72 z-50">
        <div class="flex items-center gap-3 px-4 py-6 mb-6">
            <img alt="University Crest" class="h-10 w-auto"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC1_bCY5O2OSuyh2DUzdPRLTdzjH45gOB4LX0JYC953oSPr_8Y_YH-FkFURD2uuI4P-g-ZGTvjg_gx77c7LlZxiJT9ctxXsyD6t2cIHGZDQXSGQl8W26GGBf4dzd9chtA1ycsM0wCYxLV8saCBZE9NdVIhN9Ml6bvK5KeJSozjACJX76sMJQGACxbU6t9Wwat6lZK5C-WFuoNA_a-H0S_vWDbrWiwxOg80RMZ0HOZq1j5-KDXbZar1x1ySfOramWECvLxc-KpHzG0U" />
            <div>
                <h1 class="text-headline-sm font-headline-sm font-bold text-primary dark:text-primary-fixed">Academic
                    Affairs</h1>
                <p class="text-label-sm font-label-sm text-on-surface-variant">Staff Appraisal Portal</p>
            </div>
        </div>
        <nav class="flex-1 flex flex-col gap-1 px-2">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary dark:bg-primary-container text-on-primary dark:text-on-primary-container font-bold rounded-lg scale-[0.98] transition-transform"
                href="#">
                <span class="material-symbols-outlined" data-icon="assignment_turned_in">assignment_turned_in</span>
                <span class="text-label-md font-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="track_changes">track_changes</span>
                <span class="text-label-md font-label-md">Goals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
            <div class="mt-8 px-4">
                <button
                    class="w-full bg-secondary text-on-secondary py-3 px-4 rounded-full text-label-md font-label-md hover:opacity-90 transition-opacity flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]" data-icon="add">add</span>
                    New Appraisal
                </button>
            </div>
        </nav>
        <div class="mt-auto border-t border-outline-variant pt-4 px-2">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span class="text-label-md font-label-md">Support</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="text-label-md font-label-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-72 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-20 bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none sticky top-0 z-40">
            <div>
                <h2 class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed">University
                    Staff Appraisal System</h2>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative group">
                    <input
                        class="bg-surface-container-low border-none rounded-full px-5 py-2 text-body-sm w-64 focus:ring-2 focus:ring-primary-container outline-none transition-all"
                        placeholder="Search appraisals..." type="text" />
                    <span class="material-symbols-outlined absolute right-3 top-2 text-on-surface-variant"
                        data-icon="search">search</span>
                </div>
                <div class="flex items-center gap-4 text-on-surface-variant">
                    <button class="hover:bg-surface-container-low p-2 rounded-full transition-colors relative">
                        <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
                    </button>
                    <button class="hover:bg-surface-container-low p-2 rounded-full transition-colors">
                        <span class="material-symbols-outlined" data-icon="settings">settings</span>
                    </button>
                    <div
                        class="h-10 w-10 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold border-2 border-surface-container-lowest overflow-hidden">
                        <img alt="University Staff Profile Avatar" class="h-full w-full object-cover"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCY49kMWkW2RN9u1HH58ukjvUu348m-qR9u3kHt3OxsQkGLTFPaGE1G6NHIZodYGTALgTTmgtHZ4rQa02_Kcy-a3fZrk7_FcrWnbEGparFHMertWTyYhhVNiepIdfXUGjA1gTufKBgVhPU72L7p8H9NkwH8UIM02iQfDlfoRVj4cYvkIb74O1NvdEr0FWmfXxiIniY18uY10fdYouB8gsJqIVHzkg7-HMgwcngjXP7jCrK2O8kvAdGkHZeeNZvzAhFoXi0Et-3knmk" />
                    </div>
                </div>
            </div>
        </header>
        <!-- Dashboard Layout Grid -->
        <div class="flex-1 p-margin-desktop grid grid-cols-12 gap-gutter h-[calc(100vh-80px)] overflow-hidden">
            <!-- Left Column: Appraisal Queue -->
            <section class="col-span-3 flex flex-col gap-4 overflow-hidden">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-headline-sm font-headline-sm text-primary">Pending Reviews</h3>
                    <span
                        class="bg-primary-container text-on-primary-container px-2 py-0.5 rounded text-label-sm font-label-sm">12
                        Active</span>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar flex flex-col gap-3 pr-2">
                    <!-- Appraisal Card 1 (Active/Selected) -->
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-primary shadow-[0_4px_12px_rgba(0,6,102,0.1)] cursor-pointer hover:bg-white transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant px-2 py-0.5 rounded">Pending
                                Review</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 24</span>
                        </div>
                        <p class="font-bold text-primary text-body-md truncate">Dr. Kwame Mensah</p>
                        <p class="text-label-sm text-on-surface-variant">Dept. of Computer Science</p>
                    </div>
                    <!-- Appraisal Card 2 -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded">Drafted</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 22</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">Prof. Sarah Boateng</p>
                        <p class="text-label-sm text-on-surface-variant">Biological Sciences</p>
                    </div>
                    <!-- Appraisal Card 3 -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-tertiary-fixed text-on-tertiary-fixed-variant px-2 py-0.5 rounded">Submitted</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 21</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">Mrs. Esther Appiah</p>
                        <p class="text-label-sm text-on-surface-variant">Registrar's Office</p>
                    </div>
                    <!-- More cards for visual density -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant px-2 py-0.5 rounded">Pending
                                Review</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 19</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">John Doe</p>
                        <p class="text-label-sm text-on-surface-variant">Security Unit</p>
                    </div>
                </div>
            </section>
            <!-- Center Column: Profile & Self-Assessment -->
            <section class="col-span-5 flex flex-col gap-6 overflow-hidden">
                <div
                    class="bg-white rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.05)] border border-outline-variant p-6">
                    <div class="flex gap-6 items-start">
                        <img alt="Staff member profile"
                            class="w-24 h-24 rounded-lg object-cover border border-outline-variant"
                            data-alt="A professional portrait of a university staff member in business attire. The subject is a person of West African descent, smiling warmly. High-quality corporate photography lighting with a soft-focus library background that matches the university's academic atmosphere. Minimalist and authoritative lighting."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAanZOvNB1xmHXivSf0lYRSWhzD61Hq4IMC0PbOJey4tYRtfuwIkZEShBvibhQmDagREm8EFCNYYLScDf3131U5HDTJt-0HZvoQRralQ-3LtXYt3nbn0dW93TF5QRUsprkA2z6b16DKZr88MiFjro804VabX_4WaL7fmNS6_7tFIPwuNxeLhtvLxDWrzvyH8c4AG4PoO57frKewF_n5TDhSBpKc2UJO5-awh_Fp9lU-vRercAl6VajxFXNN2OZW1jt9s8MeNeUvd1Y" />
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="text-headline-md font-headline-md text-primary">Dr. Kwame Mensah</h3>
                                <button class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors">
                                    <span class="material-symbols-outlined" data-icon="open_in_new">open_in_new</span>
                                </button>
                            </div>
                            <p class="text-body-md text-on-surface-variant mb-1">Senior Lecturer • Staff ID: UCC-8829
                            </p>
                            <div class="flex gap-2 mt-2">
                                <span
                                    class="text-label-sm font-label-sm text-primary-container bg-primary-fixed px-3 py-1 rounded-full">Permanent
                                    Staff</span>
                                <span
                                    class="text-label-sm font-label-sm text-tertiary-fixed-variant bg-tertiary-fixed px-3 py-1 rounded-full">Review
                                    Period: 2023/24</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Self Assessment Details -->
                <div
                    class="flex-1 bg-white rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.05)] border border-outline-variant flex flex-col overflow-hidden">
                    <div
                        class="p-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                        <h4 class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                            Self-Assessment Data</h4>
                        <span class="text-label-sm font-label-sm text-outline">Submitted on Oct 24, 2024</span>
                    </div>
                    <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-6">
                        <!-- Goal 1 -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-primary">1. Research Output &amp; Publications</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "This year, I successfully published 3 papers in peer-reviewed journals (Q1 ranking) and
                                completed the first draft of my upcoming textbook on Distributed Systems. I also
                                supervised 5 Master's thesis projects to completion."
                            </div>
                        </div>
                        <!-- Goal 2 -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-primary">2. Community Engagement</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "Represented the Department in the National STEM Outreach program. Led the team that
                                organized the regional hackathon for secondary school students, reaching over 200
                                participants."
                            </div>
                        </div>
                        <!-- Challenges -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-secondary">Identified Challenges</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "The main challenge remains the lack of high-performance computing resources in the
                                departmental lab, which delayed some of the large-scale simulations for my third
                                publication."
                            </div>
                        </div>
                        <!-- Metric Preview -->
                        <div class="grid grid-cols-2 gap-4 pt-4">
                            <div class="border border-outline-variant rounded-lg p-3">
                                <p class="text-label-sm text-outline mb-1">Self-Rating (Avg)</p>
                                <p class="text-headline-sm font-bold text-primary">4.8 / 5.0</p>
                            </div>
                            <div class="border border-outline-variant rounded-lg p-3">
                                <p class="text-label-sm text-outline mb-1">Completion Rate</p>
                                <p class="text-headline-sm font-bold text-primary">92%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Right Column: Supervisor Assessment Panel -->
            <section
                class="col-span-4 bg-surface-container-low rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                <div class="p-6 bg-primary text-on-primary">
                    <h3 class="text-headline-sm font-headline-sm">Supervisor Assessment</h3>
                    <p class="text-label-sm opacity-80 mt-1">Reviewing as Head of Department</p>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-8">
                    <!-- Scoring Scales -->
                    <div class="space-y-6">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Performance
                            Scoring (1-5)</label>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-body-sm font-semibold">Quality of Work</span>
                                    <span class="text-primary font-bold">4.0</span>
                                </div>
                                <div class="flex gap-2">
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">1</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">2</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">3</button>
                                    <button class="flex-1 h-8 rounded bg-primary text-white text-label-sm">4</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">5</button>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-body-sm font-semibold">Reliability &amp; Ethics</span>
                                    <span class="text-primary font-bold">5.0</span>
                                </div>
                                <div class="flex gap-2">
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">1</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">2</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">3</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">4</button>
                                    <button class="flex-1 h-8 rounded bg-primary text-white text-label-sm">5</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Recommendation -->
                    <div class="space-y-4">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Recommendation</label>
                        <select
                            class="w-full bg-white border border-outline-variant rounded-lg p-3 text-body-sm focus:ring-2 focus:ring-primary outline-none">
                            <option value="">Select Action</option>
                            <option selected="" value="promote">Promote to Senior Lecturer Grade II</option>
                            <option value="increment">Annual Salary Increment</option>
                            <option value="training">Training Required</option>
                            <option value="no-action">Satisfactory (No further action)</option>
                        </select>
                    </div>
                    <!-- Comments -->
                    <div class="space-y-4">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Formal
                            Reviewer Comments</label>
                        <textarea
                            class="w-full bg-white border border-outline-variant rounded-lg p-4 text-body-sm h-32 focus:ring-2 focus:ring-primary outline-none"
                            placeholder="Provide detailed reasoning for your recommendation..."></textarea>
                    </div>
                </div>
                <!-- Footer Actions -->
                <div class="p-6 bg-white border-t border-outline-variant grid grid-cols-2 gap-4">
                    <button
                        class="flex items-center justify-center gap-2 border border-secondary text-secondary py-3 px-4 rounded-lg text-label-md font-label-md hover:bg-error-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]"
                            data-icon="assignment_return">assignment_return</span>
                        Return to Staff
                    </button>
                    <button
                        class="flex items-center justify-center gap-2 bg-primary text-white py-3 px-4 rounded-lg text-label-md font-label-md hover:bg-primary-container transition-all shadow-md">
                        <span class="material-symbols-outlined text-[20px]"
                            data-icon="check_circle">check_circle</span>
                        Approve
                    </button>
                </div>
            </section>
        </div>
    </main>
    <!-- Micro-interaction effects -->
    <script>
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('click', function(e) {
                const ripple = document.createElement('div');
                ripple.classList.add('ripple');
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 600);
            });
        });
    </script>
</body>

</html>
