<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Staff Contract Renewal | Academic Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .step-active .step-icon {
            font-variation-settings: 'FILL' 1;
        }

        /* Custom scrollbar for academic refinement */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #e0e3e5;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #c6c5d4;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#da3433",
                        "tertiary-fixed": "#ffe170",
                        "surface-tint": "#4c56af",
                        "surface-container-low": "#f2f4f6",
                        "on-secondary-fixed": "#410003",
                        "primary-container": "#1a237e",
                        "surface-bright": "#f8f9fb",
                        "inverse-primary": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "surface-container-lowest": "#ffffff",
                        "on-error-container": "#93000a",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-high": "#e6e8ea",
                        "on-primary": "#ffffff",
                        "secondary": "#b6171e",
                        "on-primary-fixed": "#000767",
                        "on-tertiary": "#ffffff",
                        "on-surface-variant": "#454652",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#2d3133",
                        "on-error": "#ffffff",
                        "surface-container": "#eceef0",
                        "on-tertiary-fixed": "#221b00",
                        "error": "#ba1a1a",
                        "background": "#f8f9fb",
                        "tertiary-container": "#c9a800",
                        "secondary-fixed-dim": "#ffb3ac",
                        "secondary-fixed": "#ffdad6",
                        "on-primary-container": "#8690ee",
                        "surface-dim": "#d8dadc",
                        "on-background": "#191c1e",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-container": "#4c3e00",
                        "on-surface": "#191c1e",
                        "on-secondary": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "primary-fixed": "#e0e0ff",
                        "surface": "#f8f9fb",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "surface-variant": "#e0e3e5",
                        "on-primary-fixed-variant": "#343d96",
                        "tertiary": "#705d00",
                        "primary": "#000666",
                        "on-tertiary-fixed-variant": "#544600"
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
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"]
                    },
                    "fontSize": {
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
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
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-surface min-h-screen">
    <!-- TopNavBar -->
    <header
        class="bg-surface-container-lowest dark:bg-inverse-surface border-b border-outline-variant dark:border-outline shadow-sm flex justify-between items-center w-full px-margin-desktop h-16 z-40 fixed top-0">
        <div class="flex items-center gap-4">
            <span class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">Academic
                Portal</span>
            <div class="hidden md:flex ml-8 gap-6">
                <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container dark:hover:bg-surface-variant transition-colors px-3 py-1 rounded font-body-md text-body-md"
                    href="#">Directory</a>
                <a class="text-primary dark:text-primary-fixed font-bold border-b-2 border-primary px-3 py-1 font-body-md text-body-md"
                    href="#">Contract Renewals</a>
                <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container dark:hover:bg-surface-variant transition-colors px-3 py-1 rounded font-body-md text-body-md"
                    href="#">Resources</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="relative hidden sm:block">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input
                    class="bg-surface-container-low border-none rounded-full pl-10 pr-4 py-2 text-body-sm w-64 focus:ring-2 focus:ring-primary-container"
                    placeholder="Search..." type="text">
            </div>
            <div class="flex gap-2">
                <button
                    class="material-symbols-outlined p-2 rounded-full hover:bg-surface-container transition-colors text-on-surface-variant">notifications</button>
                <button
                    class="material-symbols-outlined p-2 rounded-full hover:bg-surface-container transition-colors text-on-surface-variant">help</button>
                <button
                    class="material-symbols-outlined p-2 rounded-full hover:bg-surface-container transition-colors text-on-surface-variant">settings</button>
            </div>
            <img alt="Administrator Profile" class="w-10 h-10 rounded-full border border-outline-variant"
                data-alt="Professional studio portrait of a university administrator in a navy blue suit, set against a neutral, high-key office background. The lighting is soft and corporate, emphasizing a trustworthy and experienced persona. The color palette consists of deep blues and crisp whites, aligning with an institutional academic aesthetic."
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBkMn2oBhNxP6dQZQ851hEghmEcFIifmko-m4SCLHUpbEx1941iQX-565Kk_UQYYTlvQLANSHyWw7oZlo1T5AkDYfNgtxkECKEDfi4tTwQ4QZVX0HxfagU1HdPV2-BsByAK961hw77XtERRR6DrPUi_U6KH6j0chQ541CA-OypCr0OM29TCzNlUuWqd5uD1Ds0DwSK3MV-QDfMONlFpXKtHMjwlSJISKBUg6QROAU-5JTBWS3i_eS-w0v5VcLz-72ACKBr1sQDjuEI">
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col pt-20 pb-8 z-50 bg-surface-container-low dark:bg-inverse-surface border-r border-outline-variant dark:border-outline shadow-sm w-64 hidden lg:flex transition-all duration-300 ease-in-out">
        <div class="px-6 mb-8 flex flex-col items-center text-center">
            <div class="w-16 h-16 bg-primary-container rounded-xl flex items-center justify-center mb-3">
                <span class="material-symbols-outlined text-white text-3xl">school</span>
            </div>
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">University
                Admin</h2>
            <p class="font-label-md text-label-md text-on-surface-variant">Institutional Portal</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">dashboard</span> Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">badge</span> Staff Records
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">event_busy</span> Leave Management
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">assessment</span> Appraisals
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">analytics</span> HR Reports
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">trending_up</span> Promotions
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary dark:bg-primary-container dark:text-on-primary-container rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">history_edu</span> Contract Renewals
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">support_agent</span> Service Requests
            </a>
        </nav>
        <div class="px-4 mt-auto border-t border-outline-variant pt-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">settings</span> Settings
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-secondary-fixed transition-all rounded-lg font-label-md text-label-md"
                href="#">
                <span class="material-symbols-outlined">logout</span> Logout
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="lg:ml-64 pt-24 px-4 md:px-margin-desktop pb-12">
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Staff Contract Renewal</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant">Submit and track your academic tenure
                        extension application.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2 border border-outline text-primary rounded-xl font-label-md text-label-md hover:bg-surface-container transition-all">Save
                        Draft</button>
                    <button
                        class="px-6 py-2 bg-primary text-on-primary rounded-xl font-label-md text-label-md shadow-lg hover:opacity-90 transition-all">Submit
                        Application</button>
                </div>
            </div>
            <!-- Bento Layout Container -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Left Column: Summary & Progress -->
                <div class="md:col-span-4 space-y-6">
                    <!-- Contract Status Card -->
                    <section class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant">
                                Contract Status</h3>
                            <span
                                class="bg-tertiary-container text-on-tertiary-container px-3 py-1 rounded-full text-label-sm font-label-sm">Expiring
                                Soon</span>
                        </div>
                        <div class="flex items-center gap-4 mb-6">
                            <div
                                class="w-14 h-14 bg-secondary-fixed rounded-full flex items-center justify-center text-secondary">
                                <span class="material-symbols-outlined text-3xl">hourglass_bottom</span>
                            </div>
                            <div>
                                <p class="font-headline-sm text-headline-sm text-on-surface">45 Days</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Remaining until expiry</p>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Current End Date</span>
                                <span class="font-semibold">Sept 30, 2024</span>
                            </div>
                            <div class="flex justify-between font-body-sm text-body-sm">
                                <span class="text-on-surface-variant">Position ID</span>
                                <span class="font-semibold">ACAD-F-2022-094</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full mt-2 overflow-hidden">
                                <div class="bg-secondary h-full rounded-full" style="width: 85%;"></div>
                            </div>
                        </div>
                    </section>
                    <!-- Workflow Tracker -->
                    <section
                        class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm relative overflow-hidden">
                        <h3 class="font-label-md text-label-md uppercase tracking-wider text-on-surface-variant mb-6">
                            Application Tracker</h3>
                        <div class="space-y-8 relative">
                            <!-- Connector Line -->
                            <div class="absolute left-6 top-2 bottom-2 w-0.5 bg-surface-container-highest"></div>
                            <!-- Step 1 (Active) -->
                            <div class="flex gap-4 relative z-10 step-active">
                                <div
                                    class="w-12 h-12 bg-primary text-on-primary rounded-full flex items-center justify-center shadow-md">
                                    <span class="material-symbols-outlined step-icon"
                                        style="font-variation-settings: 'FILL' 1;">person</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Applicant</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Preparation Phase</p>
                                    <span
                                        class="text-[11px] font-bold text-primary-container mt-1 inline-block px-2 py-0.5 bg-primary-fixed rounded">CURRENT</span>
                                </div>
                            </div>
                            <!-- Step 2 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">groups</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">HOD Review</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Dept. Endorsement</p>
                                </div>
                            </div>
                            <!-- Step 3 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">account_balance</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">Dean Approval</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Faculty Board Approval
                                    </p>
                                </div>
                            </div>
                            <!-- Step 4 -->
                            <div class="flex gap-4 relative z-10 opacity-50">
                                <div
                                    class="w-12 h-12 bg-surface-container-highest text-on-surface-variant rounded-full flex items-center justify-center">
                                    <span class="material-symbols-outlined">verified</span>
                                </div>
                                <div>
                                    <p class="font-label-md text-label-md">Provost/HR</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Final Authorization
                                    </p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Right Column: Form & Tables -->
                <div class="md:col-span-8 space-y-6">
                    <!-- Main Application Form -->
                    <section
                        class="bg-surface-container-lowest p-8 rounded-xl border border-outline-variant shadow-sm">
                        <div class="flex items-center gap-2 mb-6 text-primary">
                            <span class="material-symbols-outlined">edit_document</span>
                            <h2 class="font-headline-sm text-headline-sm">Renewal Application</h2>
                        </div>
                        <div class="space-y-6">
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Renewal
                                    Justification</label>
                                <textarea
                                    class="w-full rounded-xl border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright p-4 font-body-md text-body-md"
                                    placeholder="Provide a detailed summary of your contributions, research milestones, and teaching achievements during the current term..."
                                    rows="6"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block font-label-md text-label-md text-on-surface mb-2">Desired
                                        Renewal Term</label>
                                    <select
                                        class="w-full rounded-lg border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright">
                                        <option>Select term length</option>
                                        <option>1 Year (Contractual)</option>
                                        <option>2 Years (Fixed Term)</option>
                                        <option>3 Years (Probationary Extension)</option>
                                        <option>Permanent (Tenure Track)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-label-md text-label-md text-on-surface mb-2">Primary
                                        Research Area</label>
                                    <input
                                        class="w-full rounded-lg border-outline-variant focus:border-primary-container focus:ring-primary-container bg-surface-bright"
                                        placeholder="e.g., Computational Biology" type="text">
                                </div>
                            </div>
                            <!-- File Upload Area -->
                            <div>
                                <label class="block font-label-md text-label-md text-on-surface mb-2">Supporting
                                    Documents</label>
                                <div
                                    class="border-2 border-dashed border-outline-variant rounded-xl p-8 text-center bg-surface-container-low hover:bg-surface-container transition-all cursor-pointer group">
                                    <span
                                        class="material-symbols-outlined text-4xl text-outline mb-3 group-hover:text-primary transition-colors">cloud_upload</span>
                                    <p class="font-body-md text-body-md text-on-surface mb-1">Click to upload or drag
                                        and drop</p>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant">Appraisal Reports,
                                        Achievement Summaries, Publication List (PDF only, max 10MB)</p>
                                    <div class="mt-4 flex flex-wrap justify-center gap-3">
                                        <div
                                            class="bg-surface-container-highest px-3 py-1 rounded-full flex items-center gap-2 text-label-sm">
                                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                            Appraisal_2023.pdf
                                            <button
                                                class="material-symbols-outlined text-sm hover:text-error">close</button>
                                        </div>
                                        <div
                                            class="bg-surface-container-highest px-3 py-1 rounded-full flex items-center gap-2 text-label-sm">
                                            <span class="material-symbols-outlined text-sm">picture_as_pdf</span>
                                            Research_Summary.pdf
                                            <button
                                                class="material-symbols-outlined text-sm hover:text-error">close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Renewal History Table -->
                    <section
                        class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Renewal History</h3>
                            <button class="text-primary font-label-md text-label-md hover:underline">Download All
                                Records</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Term
                                            Period</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Decision</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Authored By</th>
                                        <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-body-md text-body-md font-semibold">Oct 2022 - Sept 2024</p>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">2 Year
                                                Extension</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant"
                                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                <span class="font-body-md text-body-md">Approved</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-md text-body-md">Dr. Julian Marsh (Dean)</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-3 py-1 bg-surface-container-high rounded-full text-label-sm text-on-surface-variant">Archived</span>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors">
                                        <td class="px-6 py-4">
                                            <p class="font-body-md text-body-md font-semibold">Oct 2020 - Sept 2022</p>
                                            <p class="font-body-sm text-body-sm text-on-surface-variant">Initial
                                                Probation</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="material-symbols-outlined text-on-tertiary-fixed-variant"
                                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                                <span class="font-body-md text-body-md">Approved</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-md text-body-md">Prof. Sarah Jenkins (HOD)</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-3 py-1 bg-surface-container-high rounded-full text-label-sm text-on-surface-variant">Archived</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
    <!-- Success Feedback Overlay (Hidden by Default) -->
    <div class="fixed inset-0 bg-on-background/60 backdrop-blur-sm z-[100] flex items-center justify-center hidden"
        id="successOverlay">
        <div
            class="bg-surface-container-lowest p-10 rounded-2xl shadow-2xl text-center max-w-md animate-in fade-in zoom-in duration-300">
            <div
                class="w-20 h-20 bg-primary-container text-white rounded-full flex items-center justify-center mx-auto mb-6">
                <span class="material-symbols-outlined text-5xl">mark_email_read</span>
            </div>
            <h2 class="font-headline-md text-headline-md text-primary mb-2">Application Submitted</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mb-8">Your renewal application has been
                successfully routed to the Head of Department for initial review.</p>
            <button
                class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md shadow-lg hover:opacity-90 transition-all"
                onclick="document.getElementById('successOverlay').classList.add('hidden')">
                Return to Dashboard
            </button>
        </div>
    </div>
    <script>
        // Micro-interaction for submit button
        const submitBtn = document.querySelector('button.bg-primary.text-on-primary');
        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                const overlay = document.getElementById('successOverlay');
                overlay.classList.remove('hidden');
            });
        }

        // Vanilla interactivity for input fields (visual glow)
        document.querySelectorAll('input, select, textarea').forEach(el => {
            el.addEventListener('focus', () => {
                el.parentElement.classList.add('glow-effect');
            });
            el.addEventListener('blur', () => {
                el.parentElement.classList.remove('glow-effect');
            });
        });
    </script>
</body>

</html>
