<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HR Performance Analytics - University Staff Appraisal System</title>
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

        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }

        .card-elevation {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-thumb {
            background: #c6c5d4;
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

<body class="bg-background text-on-surface">
    <!-- TopNavBar -->
    <header
        class="flex justify-between items-center w-full px-margin-desktop h-20 bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none fixed top-0 z-50">
        <div class="flex items-center gap-4">
            <img alt="University Crest" class="h-10"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAka7huZ04GXItbmg0cvqIZY_56PpaAnHcO6WiiKp0HvihJvMJ3S_DIQtW_gA0rpt732BuvIGdBnUJ5l9AaPfRkrQzwKhvHMP9zXGeOxdLxsvznf9hxeV2pOnE0MC_M_tGbq1njMH3UfJ9MbEUXmygCmz3Xp8Bwf7slRl2EZY00poSm6cG_gj-RMTklSZremaEMvn7D-eX6nWbMlro1wr_3I5XGiAzELzf-rgSEieCVzejbrsCtdlShQ2h4J8xwgFUd6I1UQvgeU18" />
            <h1 class="text-headline-md font-headline-md font-bold text-primary dark:text-primary-fixed">University
                Staff Appraisal System</h1>
        </div>
        <div class="flex items-center gap-gutter">
            <div class="relative hidden md:flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-on-surface-variant">search</span>
                <input
                    class="pl-10 pr-4 py-2 bg-surface-container rounded-lg border-none text-body-sm focus:ring-2 focus:ring-primary w-64"
                    placeholder="Search analytics..." type="text" />
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-colors p-2 rounded-full">notifications</button>
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low transition-colors p-2 rounded-full">settings</button>
                <div class="flex items-center gap-3 pl-4 border-l border-outline-variant">
                    <img alt="University Staff Profile Avatar" class="w-8 h-8 rounded-full border-2 border-primary"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCckcscO2GT7OMjt3_sl2RmRLMr2UN2RvSaq9u-JMbB0sfrEpuuHURmfy0jgq4I-LBQHywxUyQOfTBRG_C0IAl2ulquHYxnQVKgXVxGXVT5asodyzaxZVcOZ5YXSN0v4CdtMQ2FG-g4QGRAOxPbsCkRU4gqf4FjQx0WkhYNsF_Tp4_DpAxjMKfKNnAMT8V_EsLtqvCyGvbneoGNayy3yQ496cJ4ryRbj_o6RjOvFdCJeAkcjrxlfD_wySdzcm6KscmlgAJGi9vA-BY" />
                    <div class="hidden lg:block">
                        <p class="text-label-md font-label-md text-on-surface">Admin User</p>
                        <p class="text-label-sm font-label-sm text-on-surface-variant">Academic Affairs</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="flex flex-col h-screen fixed left-0 top-0 p-base bg-surface-container dark:bg-surface-dim border-r border-outline-variant dark:border-outline w-72 pt-24">
        <div class="flex items-center gap-3 px-4 mb-8">
            <div class="w-10 h-10 bg-primary-container rounded flex items-center justify-center">
                <span class="material-symbols-outlined text-on-primary-container">school</span>
            </div>
            <div>
                <p class="text-label-md font-label-md font-bold text-primary dark:text-primary-fixed">Academic Affairs
                </p>
                <p class="text-body-sm font-body-sm text-on-surface-variant">Staff Appraisal Portal</p>
            </div>
        </div>
        <nav class="flex-1 space-y-2 px-2">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined">assignment_turned_in</span>
                <span class="text-label-md font-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-outline-variant hover:bg-surface-container-high dark:hover:bg-surface-variant transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined">track_changes</span>
                <span class="text-label-md font-label-md">Goals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary dark:bg-primary-container text-on-primary dark:text-on-primary-container font-bold rounded-lg scale-[0.98] transition-transform duration-200"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </nav>
        <div class="px-4 mb-4">
            <button
                class="w-full bg-secondary text-on-secondary py-3 rounded-xl font-label-md flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined">add</span>
                New Appraisal
            </button>
        </div>
        <footer class="mt-auto space-y-1 px-2 mb-4 border-t border-outline-variant pt-4">
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg"
                href="#">
                <span class="material-symbols-outlined">help</span>
                <span class="text-label-md font-label-md">Support</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-error hover:bg-error-container/20 rounded-lg"
                href="#">
                <span class="material-symbols-outlined">logout</span>
                <span class="text-label-md font-label-md">Sign Out</span>
            </a>
        </footer>
    </aside>
    <!-- Main Content -->
    <main class="ml-72 pt-24 p-margin-desktop min-h-screen">
        <!-- Dashboard Header & Filters -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
            <div>
                <h2 class="text-headline-lg font-headline-lg text-primary">HR Performance Analytics</h2>
                <p class="text-body-md font-body-md text-on-surface-variant">Real-time oversight of staff development
                    and appraisal cycles.</p>
            </div>
            <div class="flex gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm font-label-sm text-outline">Academic Year</label>
                    <select
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2 text-label-md font-label-md focus:ring-primary focus:border-primary">
                        <option>2023 / 2024</option>
                        <option>2022 / 2023</option>
                        <option>2021 / 2022</option>
                    </select>
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-label-sm font-label-sm text-outline">Faculty</label>
                    <select
                        class="bg-surface-container-lowest border border-outline-variant rounded-lg px-4 py-2 text-label-md font-label-md focus:ring-primary focus:border-primary">
                        <option>All Faculties</option>
                        <option>Engineering</option>
                        <option>Natural Sciences</option>
                        <option>Social Sciences</option>
                        <option>Humanities &amp; Legal</option>
                    </select>
                </div>
                <button
                    class="bg-primary text-on-primary h-[42px] px-6 rounded-lg self-end flex items-center gap-2 font-label-md hover:shadow-lg transition-all">
                    <span class="material-symbols-outlined text-[20px]">file_download</span>
                    Export PDF
                </button>
            </div>
        </div>
        <!-- Top Row: Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-8">
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Total
                        Appraisals</p>
                    <h3 class="text-headline-lg font-headline-lg text-primary mt-1">1,428</h3>
                    <p class="text-label-sm font-label-sm text-green-600 flex items-center gap-1 mt-2">
                        <span class="material-symbols-outlined text-[16px]">trending_up</span>
                        12% increase from 2023
                    </p>
                </div>
                <div class="p-4 bg-primary/5 rounded-full text-primary">
                    <span class="material-symbols-outlined text-[40px]">fact_check</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Avg.
                        Performance Score</p>
                    <div class="flex items-baseline gap-2 mt-1">
                        <h3 class="text-headline-lg font-headline-lg text-primary">4.2</h3>
                        <span class="text-body-md text-on-surface-variant">/ 5.0</span>
                    </div>
                    <p class="text-label-sm font-label-sm text-on-surface-variant mt-2">Target benchmark: 4.0</p>
                </div>
                <div class="p-4 bg-tertiary/10 rounded-full text-tertiary">
                    <span class="material-symbols-outlined text-[40px] fill-icon">grade</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30 flex items-center justify-between">
                <div>
                    <p class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">Top
                        Department</p>
                    <h3 class="text-headline-md font-headline-md text-secondary mt-1">Comp. Science</h3>
                    <p class="text-label-sm font-label-sm text-on-surface-variant mt-2">Score: 4.85 avg.</p>
                </div>
                <div class="p-4 bg-secondary/10 rounded-full text-secondary">
                    <span class="material-symbols-outlined text-[40px]">military_tech</span>
                </div>
            </div>
        </div>
        <!-- Middle Row: Bento Grid Mix -->
        <div class="bento-grid mb-8">
            <!-- Staff Rankings Leaderboard -->
            <div
                class="col-span-12 lg:col-span-5 bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-outline-variant">
                    <h4 class="text-headline-sm font-headline-sm text-primary">High Performers</h4>
                    <button class="text-primary font-label-md hover:underline">View All</button>
                </div>
                <div class="space-y-4">
                    <!-- Rank 1 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-tertiary w-6">1</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvZSQHgkcjsACB8D4ic_69pnYsVuX7FvZaaUp6sahVumc_vDq1VTf__UwZrcElb747HTkqSU2jPstMw3rGR4ERwwnZ89KYhrzrt2bWXsrW60WpbVztRQRu7gSZVuqTTY9Vy-haiH69pQjL9biCJQJxQCSlQ20pMeMl1A4ao-dzRVJepl1_F_FCT3PU9Lt8HZqTcTHynSSYljYy3uQPXjYTpYMQNcgfWWENbYni_fH_oicwUodUhud828ZbAh-zXeFSPFHf2OSZyVM" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Prof. John Doe</p>
                                <p class="text-label-sm text-on-surface-variant">Faculty of Science</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.95</span>
                        </div>
                    </div>
                    <!-- Rank 2 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-outline-variant w-6">2</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5JyUeP0rba_RQ7UtLXcwCp61hCJLxoShUWCgWaTRLmgYW6AvEW5Q4kkIeqWfZ67dDTGNzZUfpDzDi5unwbXEOeX8fDAu9bNQNbJDaycr6aAK1q9yzUKbgbhx8k1jMh6nxhpmH7ZGiQLEpCzY40KXsYAX8z-bgQ863VChnfGyBoqQtAPZgOydvlGxeV9XiWElqQvCpq2cUPZDAvvRPaF3q3z4omzMv_FcM0m0qWcFLx2P9000eB_A8-UF0N5ylo4iAiONNBzDlA60" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Dr. Sarah Miller</p>
                                <p class="text-label-sm text-on-surface-variant">Business School</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.88</span>
                        </div>
                    </div>
                    <!-- Rank 3 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-secondary-container w-6">3</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAwJmu-H1wULkiSqDpisJonZ-8qeP4MYt1EHmW3bKHU0PVBOKCEj76oD_9GkHsvZ43WFEZ5R9awZR08M7IrWYZL-OTqUv8tX5bn-gfwy__829gx-M7a85gKWxwsRvGD60GFnA5EWNYisxVNWennnVu0rfvQPZYFYZVSEv7Hc4ZPUOv36qE6QtuGECiLfSrTLZgkO-lsaaOIwVLx21irt0slHt2LBvYAc1qXqXM0114LWzUxpOaFenvNgNs2s_HvshyNzej_qTQ_0xc" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Ms. Amara Okafor</p>
                                <p class="text-label-sm text-on-surface-variant">School of Law</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.82</span>
                        </div>
                    </div>
                    <!-- Rank 4 -->
                    <div
                        class="flex items-center justify-between p-3 rounded-lg hover:bg-surface-container-low transition-colors">
                        <div class="flex items-center gap-4">
                            <span class="text-headline-sm font-bold text-on-surface-variant w-6">4</span>
                            <img alt="User Profile" class="w-10 h-10 rounded-full object-cover"
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB-19jrlIVtZuZ7O00X_aXR2Kd-LNctdfQY5Gm3yyhNUopXFxfAAZVCnLgPOw6d7iDRKOwqltZz6vov-Y-D0U1_x3vtBnU5t3vWd5L78Iin2668b5n-An0eLXK7OAWMciX5lnRlumaMsrpPoZR8EyUhg6mZFbD-LclItDf8pdvIoAXOS9VP44h4PMIb3a3kQMmWdY79NyeFRpIhWXoyQxf6HTeSXfWSKf1xzxboPk5IS_tQGmejcUAUwsEflCF948tiVAA-2Vn0J2k" />
                            <div>
                                <p class="text-label-md font-bold text-on-surface">Dr. Kofi Adu</p>
                                <p class="text-label-sm text-on-surface-variant">Engineering Dept</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span
                                class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-label-sm font-bold">4.75</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Appraisal Completion Chart Placeholder -->
            <div
                class="col-span-12 lg:col-span-7 bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
                <div class="flex items-center justify-between mb-8">
                    <h4 class="text-headline-sm font-headline-sm text-primary">Appraisal Completion by Faculty</h4>
                    <div class="flex gap-2">
                        <span class="flex items-center gap-1 text-label-sm">
                            <div class="w-3 h-3 bg-primary rounded-sm"></div> Completed
                        </span>
                        <span class="flex items-center gap-1 text-label-sm">
                            <div class="w-3 h-3 bg-outline-variant rounded-sm"></div> Pending
                        </span>
                    </div>
                </div>
                <div class="space-y-6">
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Science &amp; Engineering</span>
                            <span class="text-primary font-bold">92%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 92%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Humanities &amp; Social Sciences</span>
                            <span class="text-primary font-bold">78%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 78%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>College of Health</span>
                            <span class="text-primary font-bold">85%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 85%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Education &amp; Outreach</span>
                            <span class="text-primary font-bold">64%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 64%"></div>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div class="flex justify-between text-label-sm font-label-sm">
                            <span>Business &amp; Law</span>
                            <span class="text-primary font-bold">95%</span>
                        </div>
                        <div class="h-6 w-full bg-surface-container rounded-full overflow-hidden flex">
                            <div class="h-full bg-primary" style="width: 95%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Bottom Row: Department Performance Heatmap Grid -->
        <div class="bg-surface-container-lowest p-6 rounded-xl card-elevation border border-outline-variant/30">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h4 class="text-headline-sm font-headline-sm text-primary">Departmental Metric Matrix</h4>
                    <p class="text-body-sm text-on-surface-variant">Detailed performance breakdown across key
                        institutional pillars.</p>
                </div>
                <div class="flex items-center gap-4 bg-surface-container p-1 rounded-lg">
                    <button
                        class="px-4 py-1.5 bg-surface-container-lowest shadow-sm rounded-md text-label-md font-bold text-primary">Performance</button>
                    <button class="px-4 py-1.5 text-label-md text-on-surface-variant">Engagement</button>
                    <button class="px-4 py-1.5 text-label-md text-on-surface-variant">Compliance</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant">
                            <th class="text-left py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Department</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Research Output</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Teaching Quality</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">Admin
                                Efficiency</th>
                            <th class="text-center py-4 px-2 text-label-md font-label-md text-outline uppercase">
                                Community Serv.</th>
                            <th class="text-right py-4 px-2 text-label-md font-label-md text-outline uppercase">Overall
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/30">
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Computer Science</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.7</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.1</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.62</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Mathematics</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.2</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.5</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    3.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.0</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.15</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Economics</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.6</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.3</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.5</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.55</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">General Admin</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-error-container/20 text-error rounded-lg font-bold">
                                    2.8</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-surface-container text-on-surface-variant rounded-lg font-bold">
                                    N/A</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.4</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    3.5</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">3.56</td>
                        </tr>
                        <tr class="hover:bg-surface-container-low transition-colors">
                            <td class="py-4 px-2 font-bold text-on-surface">Law Faculty</td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.7</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.9</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-tertiary/10 text-tertiary rounded-lg font-bold">
                                    4.2</div>
                            </td>
                            <td class="py-4 px-2 text-center">
                                <div
                                    class="mx-auto w-10 h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg font-bold">
                                    4.6</div>
                            </td>
                            <td class="py-4 px-2 text-right text-primary font-extrabold">4.60</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-6 flex items-center justify-between">
                <p class="text-body-sm text-on-surface-variant">Showing 5 of 28 departments</p>
                <div class="flex items-center gap-2">
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors"><span
                            class="material-symbols-outlined text-[18px]">chevron_left</span></button>
                    <button
                        class="w-8 h-8 rounded bg-primary text-on-primary flex items-center justify-center text-label-sm">1</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors text-label-sm">2</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors text-label-sm">3</button>
                    <button
                        class="w-8 h-8 rounded border border-outline-variant flex items-center justify-center hover:bg-surface-container transition-colors"><span
                            class="material-symbols-outlined text-[18px]">chevron_right</span></button>
                </div>
            </div>
        </div>
        <!-- System Message / Insights -->
        <div class="mt-8 p-6 bg-primary-container/10 rounded-xl border border-primary/20 flex gap-4 items-start">
            <span class="material-symbols-outlined text-primary text-[28px]">lightbulb</span>
            <div>
                <h5 class="text-label-md font-bold text-primary">Strategic Insight: Professional Development
                    Opportunity</h5>
                <p class="text-body-sm text-primary/80 mt-1">The "Education &amp; Outreach" faculty shows a 15% dip in
                    appraisal completion rate compared to last quarter. We recommend scheduled follow-up workshops for
                    Heads of Department in that sector to ensure target completion by the end of the semester.</p>
            </div>
        </div>
    </main>
    <script>
        // Micro-interactions and dynamic hover effects
        document.querySelectorAll('.card-elevation').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-2px)';
                card.style.transition = 'all 0.3s ease';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });

        // Simple mock behavior for filters
        document.querySelectorAll('select').forEach(select => {
            select.addEventListener('change', function() {
                const toast = document.createElement('div');
                toast.className =
                    'fixed bottom-8 right-8 bg-inverse-surface text-inverse-on-surface px-6 py-3 rounded-full shadow-2xl flex items-center gap-3 z-[100] animate-bounce';
                toast.innerHTML =
                    `<span class="material-symbols-outlined text-green-400">sync</span> <span class="text-label-md">Updating Report Data...</span>`;
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 2500);
            });
        });
    </script>
</body>

</html>
