<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Staff Ward &amp; Benefit History | AdminPortal</title>
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-surface": "#191c1e",
                        "on-secondary-fixed": "#410003",
                        "primary": "#000666",
                        "surface": "#f8f9fb",
                        "surface-bright": "#f8f9fb",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#e6e8ea",
                        "surface-container": "#eceef0",
                        "secondary-container": "#da3433",
                        "on-background": "#191c1e",
                        "tertiary": "#705d00",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-container": "#4c3e00",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container-highest": "#e0e3e5",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "on-primary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-surface-variant": "#454652",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-error": "#ffffff",
                        "surface-tint": "#4c56af",
                        "background": "#f8f9fb",
                        "secondary-fixed": "#ffdad6",
                        "surface-dim": "#d8dadc",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-primary": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-fixed-dim": "#ffb3ac",
                        "outline-variant": "#c6c5d4",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "primary-fixed": "#e0e0ff",
                        "secondary": "#b6171e",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-secondary-container": "#fffbff",
                        "on-primary-container": "#8690ee",
                        "tertiary-fixed": "#ffe170",
                        "inverse-surface": "#2d3133",
                        "primary-container": "#1a237e",
                        "on-secondary-fixed-variant": "#930010",
                        "outline": "#767683",
                        "on-secondary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "max-width": "1440px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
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
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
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
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .ambient-lift {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen">
    <!-- TopAppBar -->
    <header
        class="bg-surface-container-lowest flex justify-between items-center w-full px-margin-desktop h-16 fixed top-0 z-50 border-b border-outline-variant shadow-sm">
        <div class="flex items-center gap-4">
            <img alt="University Logo" class="h-10 w-auto"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAghbtq4XO9di0OXjLc5u9rtn4Z3GgpsoBRGFrZuHATYf_yNLJTPSTJj3jrG4urOr93Y6LrUWn0OH7WkfCYddzfX3V1N5500MB-ziqm5b3LY9aFxGP2VxKsRvQy21N0rpDV6nkoGhtXm2NSiQk8Hp50ygp4pmP-mkAYbfLqyjCIQNENQOJRRZ5GvdQTHeLUEy4obSB2vo5Aalzb_XBS-QMKB9QJU6LUkbGHk-h-BHOvJQ608kP7lyXmGmG9tQRMIaGriMrv_QS_hZE" />
            <span class="text-headline-md font-headline-md font-bold text-primary">AdminPortal</span>
        </div>
        <div class="hidden md:flex items-center gap-8 h-full">
            <nav class="flex h-full gap-6">
                <a class="flex items-center text-on-surface-variant hover:bg-surface-container-low transition-colors px-2 text-label-md font-label-md"
                    href="#">Home</a>
                <a class="flex items-center text-primary border-b-2 border-primary px-2 text-label-md font-label-md"
                    href="#">Benefits</a>
                <a class="flex items-center text-on-surface-variant hover:bg-surface-container-low transition-colors px-2 text-label-md font-label-md"
                    href="#">Directory</a>
            </nav>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <input
                        class="bg-surface-container-low border-none rounded-full px-4 py-2 text-body-sm w-64 focus:ring-2 focus:ring-tertiary-container transition-all"
                        placeholder="Search records..." type="text" />
                    <span class="material-symbols-outlined absolute right-3 top-2 text-on-surface-variant"
                        style="font-size: 20px;">search</span>
                </div>
                <div class="flex gap-2">
                    <button
                        class="p-2 rounded-full hover:bg-surface-container-low text-on-surface-variant transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                    </button>
                    <button
                        class="p-2 rounded-full hover:bg-surface-container-low text-on-surface-variant transition-colors">
                        <span class="material-symbols-outlined">settings</span>
                    </button>
                </div>
                <div class="h-8 w-8 rounded-full overflow-hidden border border-outline-variant">
                    <img alt="User Profile Avatar" class="h-full w-full object-cover"
                        data-alt="A professional headshot of a middle-aged academic administrator with a warm, confident expression. He is wearing a charcoal suit and a light blue shirt against a soft, blurred office library background. The lighting is bright and professional, maintaining a clean light-mode corporate aesthetic consistent with the deep navy and white university branding."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGJNeXgafpSya-AC629TbkC41epyVzR1lGpfNV1d0HHlz2JbOnZ4cn6QLIvSvELm4wk3Gg6_sShCibi9NEbNZK1dXktTZMI_iyeDwU1KNxoI3COWfciarFwOUcX7bNtYq43uVM_0jzorVA4_blefA4j961z4NOiYzeaNd-v7T4Jwfy_WTU0ZCsDPxLh2WYJJBo_DcEuDYrT6cXu1Mxpg6-3G0tyN-nCPfZwn-3NE_2R2NeaaFPM5ksX71K2-eAvR20ty7KuYr6zjU" />
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="fixed left-0 top-0 h-screen flex flex-col pt-20 pb-8 px-4 z-40 bg-surface-container-low border-r border-outline-variant w-64 hidden md:flex">
        <div class="mb-8 px-2">
            <div class="flex items-center gap-3 mb-2">
                <div
                    class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center text-on-primary-container">
                    <span class="material-symbols-outlined"
                        style="font-variation-settings: 'FILL' 1;">account_balance</span>
                </div>
                <div>
                    <p class="text-label-md font-label-md text-primary font-bold">University Portal</p>
                    <p class="text-[10px] uppercase tracking-wider text-outline font-bold">HR Administration</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary">badge</span>
                <span class="text-label-md font-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary-container text-on-primary-container font-semibold rounded-lg scale-95 transition-transform duration-200"
                href="#">
                <span class="material-symbols-outlined"
                    style="font-variation-settings: 'FILL' 1;">card_membership</span>
                <span class="text-label-md font-label-md">Benefit Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary">fact_check</span>
                <span class="text-label-md font-label-md">Verification Queue</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary">analytics</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </nav>
        <div class="pt-4 border-t border-outline-variant">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined group-hover:text-error">logout</span>
                <span class="text-label-md font-label-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop max-w-max-width mx-auto">
        <!-- Hero Header -->
        <header class="mb-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <nav class="flex items-center gap-2 text-outline text-label-sm mb-2">
                        <span>Benefits</span>
                        <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                        <span class="text-primary font-bold">Ward &amp; Benefit History</span>
                    </nav>
                    <h1 class="text-headline-lg font-headline-lg text-primary">Staff Ward &amp; Benefit History</h1>
                    <p class="text-body-md text-on-surface-variant mt-1">Manage institutional support for your
                        dependents and track rebate applications.</p>
                </div>
                <button
                    class="bg-primary text-on-primary px-6 py-2.5 rounded-full font-label-md flex items-center gap-2 ambient-lift hover:opacity-90 transition-opacity">
                    <span class="material-symbols-outlined">add_circle</span>
                    Register New Ward
                </button>
            </div>
        </header>
        <!-- Bento Grid Content -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Registered Wards Card (Main Content) -->
            <section class="lg:col-span-8 bg-surface-container-lowest rounded-xl ambient-lift overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h2 class="text-headline-sm font-headline-sm text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-tertiary">groups</span>
                        Registered Wards
                    </h2>
                    <div class="flex gap-2">
                        <button
                            class="p-2 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-on-surface-variant">filter_list</span>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr
                                class="bg-surface-container-low text-label-md font-label-md text-on-surface-variant border-b border-outline-variant">
                                <th class="px-6 py-4">Ward Name</th>
                                <th class="px-6 py-4">Relationship</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Active Perk</th>
                                <th class="px-6 py-4">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- Ward 1 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-primary-fixed-dim flex items-center justify-center text-primary font-bold text-label-md">
                                            AM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Adjoa Mensah</p>
                                            <p class="text-label-sm text-outline">Student ID: 10982734</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Daughter</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-50 text-green-700 text-label-sm border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Approved
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-tertiary">75% Tuition Rebate</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Manage</button>
                                </td>
                            </tr>
                            <!-- Ward 2 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold text-label-md">
                                            KM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Kwame Mensah Jr.</p>
                                            <p class="text-label-sm text-outline">Student ID: 10985521</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Son</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-fixed text-tertiary-fixed-variant text-label-sm border border-tertiary-container">
                                        <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span> Pending
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-outline-variant">—</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Edit</button>
                                </td>
                            </tr>
                            <!-- Ward 3 -->
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-surface-container-highest flex items-center justify-center text-outline font-bold text-label-md">
                                            EM</div>
                                        <div>
                                            <p class="text-body-md font-semibold text-on-surface">Efua Mensah</p>
                                            <p class="text-label-sm text-outline">Alumni Class of '22</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-body-sm">Daughter</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container text-label-sm border border-error">
                                        <span class="w-1.5 h-1.5 rounded-full bg-error"></span> Expired
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-body-sm font-medium text-outline-variant">—</td>
                                <td class="px-6 py-4">
                                    <button class="text-primary hover:underline font-label-sm">Renew</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <!-- Benefit Summary Card -->
            <section class="lg:col-span-4 flex flex-col gap-6">
                <div class="bg-primary text-on-primary p-6 rounded-xl ambient-lift relative overflow-hidden">
                    <!-- Abstract Background Pattern -->
                    <div class="absolute -right-10 -bottom-10 opacity-10">
                        <span class="material-symbols-outlined text-[160px]">school</span>
                    </div>
                    <h3 class="text-label-md font-label-md uppercase tracking-widest opacity-80 mb-4">Current
                        Institutional Perks</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center border-b border-on-primary-container pb-4">
                            <div>
                                <p class="text-headline-md font-headline-md">75% Tuition</p>
                                <p class="text-body-sm opacity-90">Institutional Rebate Level</p>
                            </div>
                            <span class="material-symbols-outlined text-tertiary-fixed text-4xl">verified_user</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="p-3 bg-primary-container rounded-lg">
                                <p class="text-label-sm opacity-80">Active Wards</p>
                                <p class="text-headline-sm font-bold">01</p>
                            </div>
                            <div class="p-3 bg-primary-container rounded-lg">
                                <p class="text-label-sm opacity-80">Total Savings</p>
                                <p class="text-headline-sm font-bold">$12.4k</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl ambient-lift">
                    <h3 class="text-label-md font-label-md text-primary uppercase tracking-widest mb-4">Quick Insights
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-tertiary-fixed rounded-lg text-on-tertiary-fixed">
                                <span class="material-symbols-outlined">schedule</span>
                            </div>
                            <div>
                                <p class="text-body-md font-semibold">Renewal Pending</p>
                                <p class="text-body-sm text-on-surface-variant">Efua Mensah's alumni benefits are
                                    eligible for renewal.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="p-2 bg-primary-fixed rounded-lg text-primary">
                                <span class="material-symbols-outlined">info</span>
                            </div>
                            <div>
                                <p class="text-body-md font-semibold">Policy Update</p>
                                <p class="text-body-sm text-on-surface-variant">The 2024 rebate schedule has been
                                    updated for Graduate students.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Registration History Timeline -->
            <section class="lg:col-span-12 bg-surface-container-lowest rounded-xl ambient-lift overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="text-headline-sm font-headline-sm text-primary">Registration History</h2>
                </div>
                <div class="p-8">
                    <div class="relative">
                        <!-- Vertical Timeline Line -->
                        <div class="absolute left-6 top-0 bottom-0 w-px bg-outline-variant"></div>
                        <div class="space-y-10">
                            <!-- Timeline Item 1 -->
                            <div class="relative flex items-center gap-8 pl-6">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-primary flex items-center justify-center z-10">
                                    <span
                                        class="material-symbols-outlined text-primary text-[20px]">assignment_turned_in</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">October 12, 2023</p>
                                    <p class="text-body-md font-bold text-on-surface">Kwame Mensah Jr. Application
                                        Submitted</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Request for Undergraduate
                                        Tuition Rebate currently under review by Registrar.</p>
                                </div>
                            </div>
                            <!-- Timeline Item 2 -->
                            <div class="relative flex items-center gap-8 pl-6">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-green-500 flex items-center justify-center z-10">
                                    <span class="material-symbols-outlined text-green-600 text-[20px]"
                                        style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">August 28, 2023</p>
                                    <p class="text-body-md font-bold text-on-surface">Adjoa Mensah Benefit Renewal
                                        Approved</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Institutional rebate applied
                                        to Fall 2023 semester fees for Faculty of Law.</p>
                                </div>
                            </div>
                            <!-- Timeline Item 3 -->
                            <div class="relative flex items-center gap-8 pl-6 opacity-60">
                                <div
                                    class="absolute left-0 w-12 h-12 rounded-full bg-surface-container-lowest border-2 border-outline-variant flex items-center justify-center z-10">
                                    <span class="material-symbols-outlined text-outline text-[20px]">history</span>
                                </div>
                                <div>
                                    <p class="text-label-sm text-outline">June 15, 2022</p>
                                    <p class="text-body-md font-bold text-on-surface">Efua Mensah Graduation - Benefit
                                        Terminated</p>
                                    <p class="text-body-sm text-on-surface-variant mt-1">Dependent status moved to
                                        Alumni records. Tuition rebate closed.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    <!-- Mobile Bottom Nav -->
    <nav
        class="md:hidden fixed bottom-0 left-0 right-0 bg-surface-container-lowest border-t border-outline-variant h-16 flex items-center justify-around z-50">
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-label-sm">Home</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-primary">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">card_membership</span>
            <span class="text-label-sm">Benefits</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">notifications</span>
            <span class="text-label-sm">Alerts</span>
        </button>
        <button class="flex flex-col items-center gap-1 text-on-surface-variant">
            <span class="material-symbols-outlined">person</span>
            <span class="text-label-sm">Account</span>
        </button>
    </nav>
    <script>
        // Micro-interaction for hover states on timeline and cards
        document.querySelectorAll('.ambient-lift').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
                card.style.transition = 'transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1)';
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>

</html>
