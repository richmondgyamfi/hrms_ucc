<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>HOD Review Hub | University Reimbursement Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
            text-transform: none;
            letter-spacing: normal;
            word-wrap: normal;
            white-space: nowrap;
            direction: ltr;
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

        .bento-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .bento-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -10px rgba(0, 6, 102, 0.15);
        }

        .status-pill {
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
    </style>
    <!-- Tailwind Configuration -->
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
</head>

<body class="bg-background font-body-md text-on-surface flex min-h-screen">
    <!-- SideNavBar (Authority: JSON & Style Guidance) -->
    <nav class="flex flex-col h-screen fixed left-0 top-0 py-6 px-4 bg-surface-container-low w-64 shadow-md z-50">
        <div class="flex items-center gap-3 mb-10 px-2">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDiXm4H-s-4DgTJfl3DYbzqrpaUoJEdtMtvm8sDSyT4X4DA9yUkvNNvBz-_30jm9xSN8_5dsgua0w01NiILSRzOkPtVCvoBhr66MSy2SyaiaqLWJwf8KsEI61Uxoqj35ilHtfdez8UyAnsqHtaA3NVB4dTPJu-92f6vLf30na-dDhoyP0PeWTabjr5vwCZKFPG6QAp3xRMMoRnXodPjOZpmpQKcLv-j0aLM65aCe-E1djGG5-nXb6SZUS1MRqFXpeypUmCbyvFyyvM" />
            <div>
                <h1 class="font-headline-sm text-headline-sm text-primary leading-none">Admin Services</h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Staff Portal</p>
            </div>
        </div>
        <div class="flex flex-col gap-1 flex-grow">
            <!-- Navigation Items Mapping from JSON -->
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined text-xl">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined text-xl">receipt_long</span>
                <span class="font-label-md text-label-md">My Claims</span>
            </a>
            <!-- Active State Logic: Department Approvals -->
            <a class="flex items-center gap-3 px-4 py-3 bg-primary-container text-on-primary-container rounded-lg font-bold scale-105 duration-150 ease-in-out"
                href="#">
                <span class="material-symbols-outlined text-xl">rule_folder</span>
                <span class="font-label-md text-label-md">Department Approvals</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined text-xl">payments</span>
                <span class="font-label-md text-label-md">Finance Audit</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg group"
                href="#">
                <span class="material-symbols-outlined text-xl">assessment</span>
                <span class="font-label-md text-label-md">Reports</span>
            </a>
        </div>
        <div class="mt-auto flex flex-col gap-1 pt-6 border-t border-outline-variant">
            <button
                class="mb-4 w-full py-3 bg-primary text-on-primary rounded-xl font-bold flex items-center justify-center gap-2 hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined">add_circle</span>
                <span class="font-label-md">Submit Request</span>
            </button>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined text-xl">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest transition-all rounded-lg"
                href="#">
                <span class="material-symbols-outlined text-xl">contact_support</span>
                <span class="font-label-md text-label-md">Support</span>
            </a>
        </div>
    </nav>
    <!-- Main Content Wrapper -->
    <main class="ml-64 flex-grow flex flex-col min-h-screen">
        <!-- TopAppBar (Authority: JSON) -->
        <header
            class="flex justify-between items-center w-full px-margin-desktop h-16 bg-surface border-b border-outline-variant shadow-sm sticky top-0 z-40">
            <div class="flex items-center gap-6">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary">HOD Review Hub</h2>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-outline">search</span>
                    <input
                        class="pl-10 pr-4 py-1.5 bg-surface-container text-body-sm rounded-full border-none focus:ring-2 focus:ring-primary w-64 transition-all"
                        placeholder="Search claims or staff..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2">
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
                    </button>
                    <button
                        class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors">
                        <span class="material-symbols-outlined">help_outline</span>
                    </button>
                </div>
                <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
                <div
                    class="flex items-center gap-3 cursor-pointer hover:bg-surface-container-low p-1 rounded-lg transition-colors">
                    <div class="text-right hidden sm:block">
                        <p class="font-label-md text-label-md text-on-surface">Dr. Julian Vance</p>
                        <p class="text-[10px] text-on-surface-variant uppercase tracking-widest font-bold">Head of
                            Department</p>
                    </div>
                    <img class="h-10 w-10 rounded-full border-2 border-primary-fixed"
                        data-alt="A professional headshot of a distinguished university department head in a well-lit academic office, wearing a navy blazer. The lighting is soft and natural, emphasizing a trustworthy and authoritative presence. The background is slightly blurred showing mahogany bookshelves and a clean, organized desk, maintaining a professional corporate aesthetic."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDA9QRZlYIkKvrp-YsHJW1YjaVpEhlPCBUxUpjGYxUG0UT0FapBSnisPahOeEnJ_GKStTHMh8bUkOszzBQheNvOYWrW68--IMZPg-PMgCT3YJF2rOrofjSnVg1Kw-lrsavWqLL-q8NEOXw6FyYdocqWpTT9v0KuihXckvBwXWG3jJdpb5u_1xXR4MiQ8KS58xTPHT-atBAq3_F6ivk-DE-vq8cuNJAzdMbBTqJCVg0GX9p7tk2QJpqxhxRtR3JCUooiHzNpmdoSWTk" />
                </div>
            </div>
        </header>
        <!-- Content Canvas -->
        <div class="p-margin-desktop space-y-gutter max-w-max-width mx-auto w-full">
            <!-- Dashboard Stats & Budget Section (Bento Grid Style) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Department Budget Status Card -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant bento-card">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">Department Budget Status</h3>
                            <p class="text-on-surface-variant font-body-sm">Fiscal Year 2023-24 • Computer Science</p>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-on-surface-variant font-label-sm block uppercase tracking-wider">Remaining</span>
                            <span class="font-headline-md text-headline-md text-tertiary">$142,500.00</span>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="flex justify-between text-label-md">
                            <span class="text-on-surface-variant">Utilization: 72%</span>
                            <span class="text-on-surface-variant">Allocated: $500,000.00</span>
                        </div>
                        <div class="w-full h-4 bg-surface-container-high rounded-full overflow-hidden">
                            <div
                                class="h-full bg-primary-container w-[72%] relative transition-all duration-1000 ease-out">
                                <div class="absolute inset-0 bg-gradient-to-r from-transparent to-white/10"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 pt-2">
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Travel</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$45k</p>
                            </div>
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Research</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$210k</p>
                            </div>
                            <div class="p-3 bg-surface-container rounded-lg">
                                <p class="text-[10px] text-on-surface-variant font-bold uppercase">Equipment</p>
                                <p class="font-headline-sm text-headline-sm text-primary">$102k</p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Quick Actions / Snapshot Card -->
                <div
                    class="bg-primary text-on-primary rounded-xl p-6 shadow-md bento-card flex flex-col justify-between">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm mb-2">Review Summary</h3>
                        <p class="text-primary-fixed-dim font-body-sm opacity-80">You have 14 claims awaiting your
                            final approval this week.</p>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-lg">
                            <span class="font-label-md">Urgent Reviews</span>
                            <span
                                class="bg-secondary-container text-on-secondary-container px-2 py-0.5 rounded text-xs font-bold">3</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-white/10 rounded-lg">
                            <span class="font-label-md">Avg. Response Time</span>
                            <span class="font-bold">1.2 Days</span>
                        </div>
                    </div>
                    <button
                        class="w-full py-3 bg-tertiary-fixed text-on-tertiary-fixed rounded-lg font-bold flex items-center justify-center gap-2 hover:bg-tertiary-fixed-dim transition-colors mt-4">
                        <span class="material-symbols-outlined">speed</span>
                        Batch Approve
                    </button>
                </div>
            </div>
            <!-- Pending Reviews Table Section -->
            <div
                class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                <div
                    class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-headline-md text-headline-md text-primary">Pending Reviews</h3>
                        <p class="text-on-surface-variant font-body-sm">Process reimbursements for faculty and staff
                            members.</p>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-sm">filter_list</span>
                            Filter
                        </button>
                        <button
                            class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">
                            <span class="material-symbols-outlined text-sm">download</span>
                            Export
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Applicant
                                    Name</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Claim Title
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Submission
                                    Date</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Total Amount
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant text-right">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <!-- Row 1 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-primary-fixed text-primary flex items-center justify-center font-bold text-xs">
                                            AS</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Dr. Aris Thorne</p>
                                            <p class="text-xs text-on-surface-variant">Senior Researcher</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">IEEE Conference Travel - Tokyo
                                    </p>
                                    <p class="text-xs text-on-surface-variant">Grant #4402-A</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 12, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$2,450.00</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 2 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center font-bold text-xs">
                                            JL</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Janet Lin</p>
                                            <p class="text-xs text-on-surface-variant">Lab Coordinator</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Quarterly Lab Consumables</p>
                                    <p class="text-xs text-on-surface-variant">Chemistry Supplies</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 14, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$892.45</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 3 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center font-bold text-xs">
                                            RK</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Prof. Robert King</p>
                                            <p class="text-xs text-on-surface-variant">Associate Professor</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Journal Publication Fees</p>
                                    <p class="text-xs text-on-surface-variant">Nature Communications</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 15, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$3,200.00</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- Row 4 -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-8 h-8 rounded-full bg-outline-variant text-on-surface flex items-center justify-center font-bold text-xs">
                                            SM</div>
                                        <div>
                                            <p class="font-label-md text-on-surface">Sarah Miller</p>
                                            <p class="text-xs text-on-surface-variant">Admin Assistant</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-body-sm text-on-surface font-medium">Departmental Retreat Catering
                                    </p>
                                    <p class="text-xs text-on-surface-variant">Staff Welfare</p>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface">Oct 15, 2023</td>
                                <td class="px-6 py-4 font-headline-sm text-primary">$415.50</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <button
                                            class="p-2 text-primary hover:bg-primary-fixed rounded-lg transition-colors"
                                            title="View Receipt">
                                            <span class="material-symbols-outlined">description</span>
                                        </button>
                                        <button
                                            class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors"
                                            title="Approve">
                                            <span class="material-symbols-outlined">check_circle</span>
                                        </button>
                                        <button
                                            class="p-2 text-error hover:bg-error-container rounded-lg transition-colors"
                                            title="Disapprove">
                                            <span class="material-symbols-outlined">cancel</span>
                                        </button>
                                        <button
                                            class="p-2 text-tertiary hover:bg-tertiary-fixed rounded-lg transition-colors"
                                            title="Clarification">
                                            <span class="material-symbols-outlined">chat_bubble</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-surface-container-low flex items-center justify-between">
                    <p class="font-label-sm text-on-surface-variant">Showing 4 of 14 pending claims</p>
                    <div class="flex gap-2">
                        <button
                            class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container transition-colors disabled:opacity-50"
                            disabled="">Previous</button>
                        <button
                            class="px-3 py-1 bg-primary text-on-primary rounded hover:opacity-90 transition-opacity">Next</button>
                    </div>
                </div>
            </div>
            <!-- Contextual Information / Guidelines -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter pb-margin-desktop">
                <div class="bg-surface-container rounded-xl p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-primary">info</span>
                        <h4 class="font-label-md text-primary uppercase">Approval Guidelines</h4>
                    </div>
                    <ul class="space-y-2 text-body-sm text-on-surface-variant">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            All travel claims must include boarding passes or digital equivalents.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            Purchases over $5,000 require secondary approval from the Dean's office.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-xs mt-1">arrow_forward</span>
                            Disapproved claims must have a mandatory explanatory note attached.
                        </li>
                    </ul>
                </div>
                <div
                    class="bg-white rounded-xl p-6 border border-outline-variant flex flex-col items-center justify-center text-center space-y-4">
                    <div class="w-16 h-16 bg-primary-fixed rounded-full flex items-center justify-center">
                        <span class="material-symbols-outlined text-primary text-3xl">verified_user</span>
                    </div>
                    <div>
                        <h4 class="font-headline-sm text-primary">Secure Authentication</h4>
                        <p class="text-body-sm text-on-surface-variant px-4">All approvals are timestamped and
                            cryptographically signed for audit trails.</p>
                    </div>
                    <a class="text-primary font-label-md hover:underline" href="#">View Security Protocols</a>
                </div>
            </div>
        </div>
    </main>
    <!-- Interactive Micro-interactions Script -->
    <script>
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('mousedown', function() {
                this.style.transform = 'scale(0.98)';
            });
            button.addEventListener('mouseup', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Simple table row highlight simulation
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('click', (e) => {
                if (e.target.closest('button')) return;
                rows.forEach(r => r.classList.remove('bg-primary-fixed/20'));
                row.classList.add('bg-primary-fixed/20');
            });
        });
    </script>
</body>

</html>
