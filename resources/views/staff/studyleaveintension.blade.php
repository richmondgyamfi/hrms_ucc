<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Leave Portal - Intention to Study Leave</title>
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
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .step-active {
            color: var(--tw-color-primary);
        }

        .form-card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }
    </style>
</head>

<body class="flex min-h-screen">
    <!-- SideNavBar Component -->
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low dark:bg-on-background shadow-sm flex flex-col py-6 transition-all duration-300 ease-in-out z-50">
        <div class="px-6 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary flex items-center justify-center rounded-lg">
                <span class="material-symbols-outlined text-white"
                    style="font-variation-settings: 'FILL' 1;">account_balance</span>
            </div>
            <div>
                <h2
                    class="text-headline-sm font-headline-sm font-bold text-primary dark:text-on-primary-container leading-tight">
                    Study Leave</h2>
                <p class="text-label-sm font-label-sm text-on-surface-variant">Institutional Portal</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1 px-4">
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 hover:bg-surface-container-high dark:hover:bg-inverse-surface text-on-surface-variant dark:text-surface-variant"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 text-primary dark:text-inverse-primary font-bold border-r-4 border-primary dark:border-inverse-primary bg-primary-fixed-dim/10"
                href="#">
                <span class="material-symbols-outlined" data-icon="description">description</span>
                <span class="text-label-md font-label-md">Applications</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 hover:bg-surface-container-high dark:hover:bg-inverse-surface text-on-surface-variant dark:text-surface-variant"
                href="#">
                <span class="material-symbols-outlined" data-icon="fact_check">fact_check</span>
                <span class="text-label-md font-label-md">Approvals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 hover:bg-surface-container-high dark:hover:bg-inverse-surface text-on-surface-variant dark:text-surface-variant"
                href="#">
                <span class="material-symbols-outlined" data-icon="school">school</span>
                <span class="text-label-md font-label-md">Training Hub</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 hover:bg-surface-container-high dark:hover:bg-inverse-surface text-on-surface-variant dark:text-surface-variant"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </nav>
        <div class="px-4 mt-auto border-t border-outline-variant pt-6">
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="text-label-md font-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg"
                href="#">
                <span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
                <span class="text-label-md font-label-md">Support</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 flex-1 flex flex-col min-h-screen">
        <!-- TopNavBar Component -->
        <header
            class="bg-surface dark:bg-on-background border-b border-outline-variant dark:border-outline flex justify-between items-center w-full px-margin-desktop h-16 sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <span
                    class="text-headline-sm font-headline-sm font-bold text-primary dark:text-inverse-primary">Academic
                    Leave Portal</span>
                <div class="h-6 w-[1px] bg-outline-variant mx-2"></div>
                <nav class="hidden md:flex items-center gap-6">
                    <a class="text-primary dark:text-inverse-primary font-bold border-b-2 border-primary h-16 flex items-center text-label-md font-label-md"
                        href="#">Applications</a>
                    <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low transition-colors h-16 flex items-center text-label-md font-label-md"
                        href="#">Directory</a>
                </nav>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden lg:block">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full w-64 text-body-sm focus:ring-2 focus:ring-primary/20"
                        placeholder="Search portal..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full">notifications</button>
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full">help</button>
                    <div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                        <img class="w-full h-full object-cover"
                            data-alt="A professional headshot of a university faculty member in a clean, modern office setting. Soft lighting highlights their approachable expression, dressed in business casual attire that fits the academic institutional brand."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB2o7wg9ekoPWqqU-L9hzQP5sXOBILyhKwJJsfAZQOAdZM3HrvRLdgOUygP08mjtLCYXVJS7SoNrGdK54KnIm1W9VZh131efTcihJkTblBdZKrvQqcrgCiR_PDQrM3dvGz0T3ktDLOxiaP6EQNiY599k_IfjO9uJbn_rKcmmYFVk97lmhhpIUZJH7nyhvffppjgZ7UJSorVRquVmkcz-uuTCXS8RAmhIn2WDlGpMATUABoZyuWmi6Js-JmNeTGwQntmbkuio0YJcuc" />
                    </div>
                </div>
            </div>
        </header>
        <!-- Page Canvas -->
        <div class="flex-1 px-margin-desktop py-8 max-w-[1440px] mx-auto w-full">
            <!-- Page Header & Progress Tracker -->
            <div class="mb-10">
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <nav class="flex items-center gap-2 text-label-sm text-outline mb-2">
                            <span>Applications</span>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-primary">Study Leave Intent</span>
                        </nav>
                        <h1 class="text-headline-lg font-headline-lg text-primary">Phase 1: Intent</h1>
                    </div>
                    <button
                        class="flex items-center gap-2 px-6 py-3 bg-primary text-white rounded-xl font-bold hover:shadow-lg transition-all duration-300">
                        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">send</span>
                        <span>Submit Intention</span>
                    </button>
                </div>
                <!-- Progress Tracker -->
                <div class="relative">
                    <div class="absolute top-1/2 left-0 w-full h-[2px] bg-outline-variant -translate-y-1/2 z-0"></div>
                    <div class="relative z-10 flex justify-between items-center">
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-primary flex items-center justify-center text-white ring-8 ring-background">
                                <span class="material-symbols-outlined">person</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-primary">Staff</p>
                                <p class="text-label-sm text-on-surface-variant">(Applied)</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">account_tree</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">HOD</p>
                                <p class="text-label-sm text-on-surface-variant">Review</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">school</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">Dean</p>
                                <p class="text-label-sm text-on-surface-variant">Approval</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-center gap-3 group">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-container-highest border-2 border-outline-variant flex items-center justify-center text-outline ring-8 ring-background">
                                <span class="material-symbols-outlined">groups</span>
                            </div>
                            <div class="text-center">
                                <p class="text-label-md font-label-md text-on-surface-variant">Training &amp; Dev</p>
                                <p class="text-label-sm text-on-surface-variant">(Selection)</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Form Layout (Bento Style) -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Main Form Column -->
                <div class="col-span-12 lg:col-span-8 space-y-gutter">
                    <!-- Research Area Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-8 form-card-shadow border border-outline-variant/30">
                        <div class="flex items-center gap-3 mb-6 border-b border-outline-variant/20 pb-4">
                            <span class="material-symbols-outlined text-tertiary-container">history_edu</span>
                            <h3 class="text-headline-sm font-headline-sm text-primary">Academic Background</h3>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface mb-2">Proposed
                                    Research/Study Area</label>
                                <input
                                    class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition-all"
                                    placeholder="e.g. Advanced Quantum Computing Applications in Higher Ed"
                                    type="text" />
                                <p class="mt-2 text-label-sm text-on-surface-variant">Provide a concise title or
                                    primary area of focus for your study leave.</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-label-md font-label-md text-on-surface mb-2">Institution
                                        Name</label>
                                    <div class="relative">
                                        <span
                                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[18px]">account_balance</span>
                                        <input
                                            class="w-full pl-10 pr-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none"
                                            placeholder="University Name" type="text" />
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-label-md font-label-md text-on-surface mb-2">Estimated
                                        Duration</label>
                                    <select
                                        class="w-full px-4 py-3 rounded-lg border border-outline-variant focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none">
                                        <option>Select duration</option>
                                        <option>6 Months (Short sabbatical)</option>
                                        <option>12 Months (Full academic year)</option>
                                        <option>24 Months (Advanced program)</option>
                                        <option>Other</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Document Upload Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-8 form-card-shadow border border-outline-variant/30">
                        <div class="flex items-center gap-3 mb-6 border-b border-outline-variant/20 pb-4">
                            <span class="material-symbols-outlined text-secondary">cloud_upload</span>
                            <h3 class="text-headline-sm font-headline-sm text-primary">Supporting Documentation</h3>
                        </div>
                        <div
                            class="bg-surface-container-low border-2 border-dashed border-outline-variant rounded-xl p-10 flex flex-col items-center justify-center text-center transition-all hover:bg-surface-container-high group cursor-pointer">
                            <div
                                class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-primary text-[32px]">upload_file</span>
                            </div>
                            <h4 class="text-body-lg font-bold text-on-surface mb-1">Preliminary Proposal</h4>
                            <p class="text-body-sm text-on-surface-variant max-w-sm">Drag and drop your PDF or DOCX
                                file here, or <span class="text-primary font-bold">browse files</span>. Max file size:
                                10MB.</p>
                        </div>
                        <div
                            class="mt-6 flex items-start gap-3 p-4 bg-tertiary-fixed/10 rounded-lg border border-tertiary-fixed">
                            <span class="material-symbols-outlined text-tertiary">info</span>
                            <p class="text-body-sm text-on-tertiary-fixed-variant">Phase 1 only requires a preliminary
                                outline. Detailed methodology and budget justifications will be requested in Phase 2.
                            </p>
                        </div>
                    </section>
                </div>
                <!-- Sidebar / Summary Column -->
                <div class="col-span-12 lg:col-span-4 space-y-gutter">
                    <!-- Context Image -->
                    <div class="relative h-64 rounded-xl overflow-hidden shadow-md">
                        <img class="w-full h-full object-cover"
                            data-alt="A grand, traditional university library hall with high vaulted ceilings and rows of polished wooden study desks. Warm sunlight filters through tall windows, illuminating dust motes and creating an atmosphere of intellectual prestige and quiet focus. The visual style is professional, grounded in academic heritage with a navy and gold tonal influence."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBrmgEqGrsT1pP2HuxcPvlFsIA-KtbS3oKcKU07W7v1xzzppkPjeYvYkk6s2TzpOVdNynk8cIbwqLksmDZyqTKLQgZzii92VWxROLy93SUaJs9vapJxmN2I61zmJLauPCK9ZenMQCpZW5eSlF8bRAVUyQ-h2OM-fbJxTO9WgfvszKvFFRlZZcNBKfYKqctQrYMBuYsysahz7C8FnhvTcinBehqP2u_asxHuufYGlkajzajueVLG1KI3uFXu-NnB1Nt_EA4JO7DWLJE" />
                        <div
                            class="absolute inset-0 bg-gradient-to-t from-primary/80 to-transparent flex flex-col justify-end p-6">
                            <p
                                class="text-white text-label-md font-label-md uppercase tracking-widest mb-1 opacity-80">
                                Institutional Pride</p>
                            <h4 class="text-white text-headline-sm font-headline-sm">Empowering Faculty Research</h4>
                        </div>
                    </div>
                    <!-- Guidelines Card -->
                    <section
                        class="bg-surface-container-lowest rounded-xl p-6 form-card-shadow border border-outline-variant/30">
                        <h4 class="text-label-md font-label-md text-primary uppercase tracking-wider mb-4">Submission
                            Guidelines</h4>
                        <ul class="space-y-4">
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">Ensure you have completed at least 3
                                    years of continuous service.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">Coordinate with your HOD regarding
                                    teaching relief.</span>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-secondary text-[18px]">verified</span>
                                <span class="text-body-sm text-on-surface-variant">The selection process for this cycle
                                    closes in 14 days.</span>
                            </li>
                        </ul>
                        <button
                            class="w-full mt-6 py-3 border border-primary text-primary rounded-lg font-bold text-label-md hover:bg-primary/5 transition-colors">
                            View Full Policy
                        </button>
                    </section>
                    <!-- Quick Status -->
                    <section class="bg-primary rounded-xl p-6 text-white shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-label-md opacity-80">Cycle Status</p>
                            <span class="px-2 py-1 bg-secondary rounded text-[10px] font-bold uppercase">Open</span>
                        </div>
                        <h3 class="text-headline-md font-headline-md mb-2">2024 Academic Year</h3>
                        <div class="w-full bg-white/20 h-2 rounded-full overflow-hidden mb-4">
                            <div class="bg-tertiary-fixed h-full w-2/3"></div>
                        </div>
                        <p class="text-label-sm opacity-90">68% of departmental quotas filled. Submit early to ensure
                            review priority.</p>
                    </section>
                </div>
            </div>
        </div>
        <!-- Footer Decoration -->
        <footer class="mt-auto py-8 px-margin-desktop text-center border-t border-outline-variant/20">
            <p class="text-label-sm text-outline">© 2024 University Study Leave Management System • Policy Version
                4.2.1</p>
        </footer>
    </main>
    <!-- Floating UI Micro-interaction Script -->
    <script>
        // Simple hover effect for upload area
        const dropzone = document.querySelector('.group');
        if (dropzone) {
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('bg-primary-fixed-dim/5');
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('bg-primary-fixed-dim/5');
            });
        }

        // Animation logic for the header on scroll
        const header = document.querySelector('header');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                header.classList.add('shadow-sm');
                header.classList.remove('border-b');
            } else {
                header.classList.remove('shadow-sm');
                header.classList.add('border-b');
            }
        });
    </script>
</body>

</html>
