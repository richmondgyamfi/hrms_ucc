<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Finance Final Authorization Workspace | University Reimbursement Portal</title>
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
                        "on-primary": "#ffffff",
                        "primary-container": "#1a237e",
                        "on-primary-container": "#8690ee",
                        "background": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "surface-dim": "#d8dadc",
                        "primary-fixed-dim": "#bdc2ff",
                        "tertiary-container": "#c9a800",
                        "outline-variant": "#c6c5d4",
                        "on-error-container": "#93000a",
                        "surface": "#f8f9fb",
                        "primary-fixed": "#e0e0ff",
                        "tertiary": "#705d00",
                        "surface-container-low": "#f2f4f6",
                        "outline": "#767683",
                        "on-surface-variant": "#454652",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary-container": "#4c3e00",
                        "surface-container-high": "#e6e8ea",
                        "secondary-container": "#da3433",
                        "inverse-on-surface": "#eff1f3",
                        "inverse-surface": "#2d3133",
                        "primary": "#000666",
                        "on-surface": "#191c1e",
                        "on-tertiary": "#ffffff",
                        "surface-container-highest": "#e0e3e5",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container": "#eceef0",
                        "on-secondary": "#ffffff",
                        "secondary": "#b6171e",
                        "on-secondary-fixed": "#410003",
                        "surface-tint": "#4c56af",
                        "on-secondary-fixed-variant": "#930010",
                        "on-background": "#191c1e",
                        "surface-bright": "#f8f9fb",
                        "on-tertiary-fixed": "#221b00",
                        "tertiary-fixed-dim": "#e9c400",
                        "inverse-primary": "#bdc2ff",
                        "on-secondary-container": "#fffbff",
                        "on-primary-fixed": "#000767",
                        "on-error": "#ffffff",
                        "secondary-fixed": "#ffdad6",
                        "on-tertiary-fixed-variant": "#544600",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed": "#ffe170",
                        "error-container": "#ffdad6",
                        "error": "#ba1a1a"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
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
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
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
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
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
            background: #e0e3e5;
            border-radius: 10px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #c6c5d4;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(224, 228, 232, 0.5);
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- SideNavBar -->
    <aside
        class="flex flex-col h-screen fixed left-0 top-0 py-6 px-4 bg-surface-container-low dark:bg-surface-container-lowest shadow-md w-64 z-50">
        <div class="flex items-center gap-3 px-2 mb-8">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDiXm4H-s-4DgTJfl3DYbzqrpaUoJEdtMtvm8sDSyT4X4DA9yUkvNNvBz-_30jm9xSN8_5dsgua0w01NiILSRzOkPtVCvoBhr66MSy2SyaiaqLWJwf8KsEI61Uxoqj35ilHtfdez8UyAnsqHtaA3NVB4dTPJu-92f6vLf30na-dDhoyP0PeWTabjr5vwCZKFPG6QAp3xRMMoRnXodPjOZpmpQKcLv-j0aLM65aCe-E1djGG5-nXb6SZUS1MRqFXpeypUmCbyvFyyvM" />
            <div>
                <h2 class="font-headline-sm text-headline-sm text-primary">Admin Services</h2>
                <p class="font-body-sm text-body-sm text-on-surface-variant">Staff Portal</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                Dashboard
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">receipt_long</span>
                My Claims
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">rule_folder</span>
                Department Approvals
            </a>
            <!-- Active State: Finance Audit -->
            <a class="flex items-center gap-3 px-3 py-2 bg-primary-container dark:bg-primary text-on-primary-container dark:text-on-primary rounded-lg font-bold font-label-md text-label-md scale-105 duration-150 ease-in-out"
                href="#">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">payments</span>
                Finance Audit
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">assessment</span>
                Reports
            </a>
        </nav>
        <div class="mt-auto pt-6 border-t border-outline-variant space-y-1">
            <button
                class="w-full bg-primary text-on-primary py-2.5 rounded-xl font-label-md text-label-md mb-4 shadow-sm hover:opacity-90 transition-opacity">
                Submit Request
            </button>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                Settings
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">contact_support</span>
                Support
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 min-h-screen flex flex-col">
        <!-- TopAppBar -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-16 bg-surface dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm sticky top-0 z-40">
            <div class="flex items-center gap-4">
                <h1 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">Finance
                    Final Authorization</h1>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="bg-surface-container-low border-none rounded-full pl-10 pr-4 py-1.5 text-body-sm font-body-sm w-64 focus:ring-2 focus:ring-primary focus:bg-white transition-all"
                        placeholder="Search claims..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <span
                        class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container-high p-2 rounded-full transition-colors">notifications</span>
                    <span
                        class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container-high p-2 rounded-full transition-colors">help_outline</span>
                    <div
                        class="h-8 w-8 rounded-full bg-primary-container flex items-center justify-center overflow-hidden border border-outline-variant">
                        <img class="h-full w-full object-cover"
                            data-alt="A professional corporate headshot of a university finance officer, middle-aged with a friendly yet serious expression, set against a blurred academic office background with soft navy and white tones to match the portal design."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuApx954k07yHgtBumVJ5CccBpGGUeEcGeLhjvHGByYQclrXIcyVnWMzSbd_KY7hT8LL8NrpT4PSuBIEOiblKKknQ4C31b_vPDzFkkDJEmNAnIt75zcSS1r4sYtZQn516L-Ye2f3J1g6Epr_24p3R9zypqMtO__74DkW41oTOlqx1N0coi6dsw5K6xIZtrWdJ-Njl_fVqEKjDWIRh56I36z3ZUzBTfLuXqFDwbofVNyZTiWsc1xrc3f6_CZQ3DJvpOIt0LIEH1_fo6s" />
                    </div>
                </div>
            </div>
        </header>
        <!-- Dashboard Canvas -->
        <div class="p-margin-desktop space-y-8 max-w-[1440px] mx-auto w-full">
            <!-- Summary Dashboard (Bento Layout) -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Pending Payouts -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between overflow-hidden relative group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="material-symbols-outlined text-6xl text-primary">account_balance_wallet</span>
                    </div>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">
                            Total Pending Payouts</p>
                        <h3 class="font-headline-lg text-headline-lg text-primary">$248,590.00</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span class="text-secondary font-bold text-label-sm">+12% from last week</span>
                        <span class="text-on-surface-variant font-label-sm">48 claims pending</span>
                    </div>
                </div>
                <!-- Finance Processing Efficiency -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between overflow-hidden relative group">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span class="material-symbols-outlined text-6xl text-tertiary">speed</span>
                    </div>
                    <div>
                        <p class="font-label-md text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">
                            Processing Efficiency</p>
                        <h3 class="font-headline-lg text-headline-lg text-tertiary">1.4 Days</h3>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <div class="h-1.5 flex-1 bg-surface-container-high rounded-full overflow-hidden">
                            <div class="bg-tertiary h-full w-[85%]"></div>
                        </div>
                        <span class="text-tertiary font-bold text-label-sm">Target: &lt; 2.0</span>
                    </div>
                </div>
                <!-- Quick Action Card -->
                <div
                    class="bg-primary-container p-6 rounded-xl shadow-sm border-none flex flex-col justify-between text-on-primary-container overflow-hidden relative">
                    <div class="z-10">
                        <p class="font-label-md text-label-md mb-1 uppercase tracking-wider opacity-80">Audit Queue
                            Status</p>
                        <h3 class="font-headline-md text-headline-md font-bold text-white">12 High-Priority Flags</h3>
                        <p class="font-body-sm text-body-sm mt-2 text-primary-fixed-dim">Immediate attention required
                            for Dean-approved overrides.</p>
                    </div>
                    <button
                        class="z-10 mt-4 bg-white text-primary px-4 py-2 rounded-lg font-label-md text-label-md hover:bg-primary-fixed transition-colors self-start">
                        Review Flags
                    </button>
                    <!-- Abstract Background Pattern -->
                    <div
                        class="absolute -right-10 -bottom-10 w-40 h-40 bg-on-primary-container opacity-10 rounded-full blur-2xl">
                    </div>
                </div>
            </section>
            <!-- Main Table Section -->
            <section
                class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <div class="px-6 py-5 border-b border-outline-variant flex justify-between items-center bg-white">
                    <h2 class="font-headline-sm text-headline-sm text-primary">Verified Claims Ready for Authorization
                    </h2>
                    <div class="flex gap-2">
                        <button
                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant text-label-md font-label-md hover:bg-surface-container-low transition-all">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span>
                            Filter
                        </button>
                        <button
                            class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-outline-variant text-label-md font-label-md hover:bg-surface-container-low transition-all">
                            <span class="material-symbols-outlined text-[18px]">download</span>
                            Export CSV
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Claimant / Rank</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Grant Reference</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Amount</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Dean Approval</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Status</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- Row 1 -->
                            <tr class="hover:bg-surface-container-high transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-body-md text-primary">Dr. Elena Sterling</span>
                                        <span class="text-label-sm text-on-surface-variant">Senior Research
                                            Fellow</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-md text-body-md">NIH-G45-2024</td>
                                <td class="px-6 py-4 font-headline-sm text-headline-sm text-primary">$4,250.00</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-green-600 text-[18px]"
                                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                        <div class="flex flex-col">
                                            <span class="text-label-md text-on-surface">Approved</span>
                                            <span class="text-[10px] text-on-surface-variant uppercase">Oct 24, 09:12
                                                AM</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-label-sm font-bold">VERIFIED</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div
                                        class="flex gap-2 justify-end opacity-40 group-hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors"
                                            title="Audit Passes">
                                            <span class="material-symbols-outlined">verified</span>
                                        </button>
                                        <button
                                            class="p-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors"
                                            title="Flag for Inquiry">
                                            <span class="material-symbols-outlined">flag</span>
                                        </button>
                                        <button
                                            class="px-3 py-1.5 bg-primary text-white rounded-lg font-label-md text-label-sm hover:bg-primary-container transition-colors">Authorize</button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-surface-container-high transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-body-md text-primary">Prof. Julian Vane</span>
                                        <span class="text-label-sm text-on-surface-variant">Head of Department</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-md text-body-md">UKRI-EPSRC-02</td>
                                <td class="px-6 py-4 font-headline-sm text-headline-sm text-primary">$12,890.45</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-green-600 text-[18px]"
                                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                        <div class="flex flex-col">
                                            <span class="text-label-md text-on-surface">Approved</span>
                                            <span class="text-[10px] text-on-surface-variant uppercase">Oct 23, 04:45
                                                PM</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-yellow-100 text-yellow-800 text-label-sm font-bold">REVIEW
                                        FLAG</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex gap-2 justify-end opacity-100 transition-opacity">
                                        <button
                                            class="p-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors"
                                            title="Audit Passes">
                                            <span class="material-symbols-outlined">verified</span>
                                        </button>
                                        <button
                                            class="p-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors"
                                            title="Flag for Inquiry">
                                            <span class="material-symbols-outlined">flag</span>
                                        </button>
                                        <button
                                            class="px-3 py-1.5 bg-primary text-white rounded-lg font-label-md text-label-sm hover:bg-primary-container transition-colors">Authorize</button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-surface-container-high transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-body-md text-primary">Sarah Jenkins</span>
                                        <span class="text-label-sm text-on-surface-variant">Administrative Lead</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-md text-body-md">DEPT-OPS-99</td>
                                <td class="px-6 py-4 font-headline-sm text-headline-sm text-primary">$842.10</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-green-600 text-[18px]"
                                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                        <div class="flex flex-col">
                                            <span class="text-label-md text-on-surface">Approved</span>
                                            <span class="text-[10px] text-on-surface-variant uppercase">Oct 25, 11:20
                                                AM</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full bg-blue-100 text-blue-800 text-label-sm font-bold">VERIFIED</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div
                                        class="flex gap-2 justify-end opacity-40 group-hover:opacity-100 transition-opacity">
                                        <button
                                            class="p-1.5 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 transition-colors"
                                            title="Audit Passes">
                                            <span class="material-symbols-outlined">verified</span>
                                        </button>
                                        <button
                                            class="p-1.5 rounded-lg bg-red-50 text-red-700 hover:bg-red-100 transition-colors"
                                            title="Flag for Inquiry">
                                            <span class="material-symbols-outlined">flag</span>
                                        </button>
                                        <button
                                            class="px-3 py-1.5 bg-primary text-white rounded-lg font-label-md text-label-sm hover:bg-primary-container transition-colors">Authorize</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="px-6 py-4 bg-surface-container-low border-t border-outline-variant flex justify-between items-center">
                    <span class="text-body-sm text-on-surface-variant">Showing 3 of 48 verified claims</span>
                    <div class="flex gap-1">
                        <button class="p-2 rounded hover:bg-surface-container-high transition-colors"><span
                                class="material-symbols-outlined">chevron_left</span></button>
                        <button class="px-3 py-1 rounded bg-primary text-white font-label-md">1</button>
                        <button class="px-3 py-1 rounded hover:bg-surface-container-high font-label-md">2</button>
                        <button class="px-3 py-1 rounded hover:bg-surface-container-high font-label-md">3</button>
                        <button class="p-2 rounded hover:bg-surface-container-high transition-colors"><span
                                class="material-symbols-outlined">chevron_right</span></button>
                    </div>
                </div>
            </section>
            <!-- Audit Trail & Visualization Section -->
            <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Audit Trend -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Monthly Authorization Volume</h3>
                        <span class="material-symbols-outlined text-on-surface-variant cursor-pointer">more_vert</span>
                    </div>
                    <div class="h-48 flex items-end gap-2 px-2">
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 40%"></div>
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 65%"></div>
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 35%"></div>
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 85%"></div>
                        <div class="flex-1 bg-primary rounded-t-md" style="height: 95%"></div>
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 50%"></div>
                        <div class="flex-1 bg-surface-container-high rounded-t-md hover:bg-primary transition-colors cursor-pointer"
                            style="height: 70%"></div>
                    </div>
                    <div
                        class="flex justify-between mt-3 text-[10px] text-on-surface-variant font-label-md uppercase tracking-widest px-2">
                        <span>Jun</span><span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span>
                    </div>
                </div>
                <!-- Recent Audit Activity Logs -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Recent Audit Activity</h3>
                    <div class="space-y-4 overflow-y-auto max-h-48 custom-scrollbar pr-2">
                        <div class="flex gap-4 items-start pb-4 border-b border-outline-variant last:border-none">
                            <div
                                class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-green-700 text-sm">done_all</span>
                            </div>
                            <div>
                                <p class="text-body-sm font-medium text-on-surface">Payment Authorized for claim #22910
                                </p>
                                <p class="text-[12px] text-on-surface-variant">Processed by A. Miller • 14 mins ago</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start pb-4 border-b border-outline-variant last:border-none">
                            <div
                                class="h-8 w-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-red-700 text-sm">flag</span>
                            </div>
                            <div>
                                <p class="text-body-sm font-medium text-on-surface">Flagged claim #22845 for Inquiry
                                </p>
                                <p class="text-[12px] text-on-surface-variant">Missing grant justification • 1 hour ago
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start pb-4 border-b border-outline-variant last:border-none">
                            <div
                                class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                <span class="material-symbols-outlined text-blue-700 text-sm">visibility</span>
                            </div>
                            <div>
                                <p class="text-body-sm font-medium text-on-surface">Audit view initiated for Prof. Vane
                                </p>
                                <p class="text-[12px] text-on-surface-variant">System Log • 3 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <!-- Bottom Footer Info -->
        <footer
            class="mt-auto px-margin-desktop py-8 border-t border-outline-variant bg-surface flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                <span class="text-body-sm text-on-surface-variant font-medium">Finance Systems Online</span>
            </div>
            <p class="text-label-sm text-on-surface-variant">© 2024 University Central Finance Office. Internal Use
                Only.</p>
            <div class="flex gap-6">
                <a class="text-label-sm text-primary hover:underline" href="#">Compliance Policy</a>
                <a class="text-label-sm text-primary hover:underline" href="#">Audit Documentation</a>
            </div>
        </footer>
    </main>
    <script>
        // Simple interactivity for demonstration
        document.querySelectorAll('tbody tr').forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.tagName !== 'BUTTON') {
                    // Logic to open detailed claim view
                    console.log('Opening claim details...');
                }
            });
        });

        // Toggle hover effect on side nav for responsiveness
        const navItems = document.querySelectorAll('aside nav a');
        navItems.forEach(item => {
            item.addEventListener('mouseenter', () => {
                if (!item.classList.contains('bg-primary-container')) {
                    item.style.transform = 'translateX(4px)';
                }
            });
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'translateX(0px)';
            });
        });
    </script>
</body>

</html>
