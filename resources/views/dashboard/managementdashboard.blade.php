<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>University Admin Portal - Management Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "on-primary-container": "#8690ee",
                        "on-tertiary-fixed-variant": "#544600",
                        "tertiary-fixed": "#ffe170",
                        "tertiary": "#705d00",
                        "background": "#f8f9fb",
                        "surface-tint": "#4c56af",
                        "inverse-primary": "#bdc2ff",
                        "secondary": "#b6171e",
                        "secondary-container": "#da3433",
                        "primary-container": "#1a237e",
                        "secondary-fixed-dim": "#ffb3ac",
                        "surface-bright": "#f8f9fb",
                        "on-background": "#191c1e",
                        "error-container": "#ffdad6",
                        "tertiary-container": "#c9a800",
                        "surface-container": "#eceef0",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "on-primary-fixed": "#000767",
                        "on-error-container": "#93000a",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "surface": "#f8f9fb",
                        "on-secondary": "#ffffff",
                        "error": "#ba1a1a",
                        "primary-fixed": "#e0e0ff",
                        "tertiary-fixed-dim": "#e9c400",
                        "on-secondary-fixed": "#410003",
                        "surface-dim": "#d8dadc",
                        "outline-variant": "#c6c5d4",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-high": "#e6e8ea",
                        "inverse-surface": "#2d3133",
                        "on-primary-fixed-variant": "#343d96",
                        "secondary-fixed": "#ffdad6",
                        "on-surface-variant": "#454652",
                        "primary": "#000666",
                        "on-secondary-fixed-variant": "#930010",
                        "on-surface": "#191c1e",
                        "on-tertiary-fixed": "#221b00",
                        "surface-container-lowest": "#ffffff",
                        "on-primary": "#ffffff",
                        "on-tertiary-container": "#4c3e00",
                        "on-error": "#ffffff",
                        "outline": "#767683",
                        "inverse-on-surface": "#eff1f3"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "gutter": "24px",
                        "max-width": "1440px",
                        "base": "8px",
                        "margin-desktop": "32px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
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
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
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
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            background-color: #f8f9fb;
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.08);
        }

        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }
    </style>
</head>

<body class="text-on-background">
    <!-- SideNavBar Anchor -->
    <aside
        class="w-64 h-screen fixed left-0 top-0 bg-surface-container-low border-r border-outline-variant flex flex-col h-full py-base px-4 overflow-y-auto z-50">
        <div class="mb-8 px-2 flex items-center gap-3">
            <img alt="University Crest" class="w-10 h-10 object-contain rounded-lg"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4HxTisouVS63TUd-gXKShjnVcvzuO8Yn9Xjn-dvOA2LGbiQ0VA2z4BXuYzQBb7xrucJ6VqCVMBhI_5I9_YPgGOS79WHI4xhBL8IMxnJWwvI51vb7GJdrmXa8mdsHbS3Jk2Ljs-grsa6n9amTwaqeRoPIrtsEkQvBLlgNJMFJn29q7OjqoA1CDCDhNynwLSSnksWcc2WfttlHQPeXKHRj508ogJ7GMG0WJJPIdvISV71dvACYCzFPfroBLWEGChIyb1BlJ1Jrxtok">
            <div>
                <h1 class="font-headline-sm text-headline-sm text-primary leading-tight">Admin System</h1>
                <p class="font-label-sm text-label-sm text-on-surface-variant">HR &amp; Management</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <!-- Dashboard Active -->
            <a class="flex items-center gap-3 px-3 py-2 bg-primary-container text-on-primary-container font-bold rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">groups</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">calendar_today</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-md text-label-md">Appraisals</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">description</span>
                <span class="font-label-md text-label-md">HR Reports</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all duration-200 ease-in-out"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
        </nav>
        <div class="mt-auto pt-6 border-t border-outline-variant space-y-1">
            <button
                class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md mb-4 active:scale-95 transition-transform">
                Request Leave
            </button>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined">contact_support</span>
                <span class="font-label-md text-label-md">Support</span>
            </a>
            <a class="flex items-center gap-3 px-3 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md text-label-md">Log Out</span>
            </a>
        </div>
    </aside>
    <main class="ml-64 min-h-screen pb-12">
        <!-- TopNavBar Anchor -->
        <header
            class="w-full h-16 sticky top-0 bg-surface-container-lowest border-b border-outline-variant shadow-sm flex justify-between items-center px-margin-desktop z-40">
            <div class="flex items-center gap-6">
                <div class="relative">
                    <span class="absolute inset-y-0 left-3 flex items-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[20px]">search</span>
                    </span>
                    <input
                        class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full w-80 text-body-sm focus:ring-2 focus:ring-primary focus:bg-surface-container-lowest transition-all"
                        placeholder="Search records, staff, or reports..." type="text">
                </div>
            </div>
            <div class="flex items-center gap-4">
                <button
                    class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors cursor-pointer active:scale-95">
                    <span class="material-symbols-outlined">notifications</span>
                </button>
                <button
                    class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors cursor-pointer active:scale-95">
                    <span class="material-symbols-outlined">help</span>
                </button>
                <button
                    class="p-2 text-on-surface-variant hover:bg-surface-container-high rounded-full transition-colors cursor-pointer active:scale-95">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <div class="h-8 w-[1px] bg-outline-variant mx-2"></div>
                <div
                    class="flex items-center gap-3 cursor-pointer hover:bg-surface-container-high p-1 pr-3 rounded-full transition-all">
                    <div
                        class="w-8 h-8 rounded-full overflow-hidden bg-primary-container flex items-center justify-center text-white font-bold text-[12px]">
                        JD
                    </div>
                    <span class="font-label-md text-label-md text-primary">Dr. Jane Doe</span>
                </div>
            </div>
        </header>
        <!-- Main Content Area -->
        <div class="max-w-[1440px] mx-auto px-margin-desktop mt-8">
            <header class="mb-8">
                <h2 class="font-headline-lg text-headline-lg text-primary">Management Overview</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Review pending actions and departmental
                    performance metrics.</p>
            </header>
            <div class="bento-grid">
                <!-- Requests Awaiting Approval (Main Focus) -->
                <div
                    class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-xl card-shadow overflow-hidden border border-outline-variant flex flex-col">
                    <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-white">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Requests Awaiting Approval</h3>
                        <span class="bg-secondary text-on-secondary px-3 py-1 rounded-full text-label-sm font-bold">12
                            Pending</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-surface-container-low">
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Staff Member</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Type</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Submission Date</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                AM</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Prof. Alan
                                                    Miller</div>
                                                <div class="text-[12px] text-on-surface-variant">Faculty of Science
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Annual Leave
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 24, 2023
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                            </button>
                                            <button
                                                class="p-1.5 rounded-lg text-secondary hover:bg-secondary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">cancel</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                LW</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Dr. Linda
                                                    Wright</div>
                                                <div class="text-[12px] text-on-surface-variant">Administration</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Promotion
                                        Review</td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 23,
                                        2023</td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                SK</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Steven King
                                                </div>
                                                <div class="text-[12px] text-on-surface-variant">Research Dept.</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Clearance
                                        Request</td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 22,
                                        2023</td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-white mt-auto border-t border-outline-variant text-center">
                        <a class="font-label-md text-label-md text-primary hover:underline" href="#">View All
                            Requests</a>
                    </div>
                </div>
                <!-- Appraisal Completion Rates (Donut) -->
                <div
                    class="col-span-12 lg:col-span-4 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6 flex flex-col items-center justify-center text-center">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6 w-full text-left">Appraisal
                        Completion</h3>
                    <div class="relative w-48 h-48 mb-6">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="96" cy="96"
                                fill="transparent" r="80" stroke="currentColor" stroke-width="16"></circle>
                            <circle class="text-primary transition-all duration-1000" cx="96" cy="96"
                                fill="transparent" r="80" stroke="currentColor" stroke-dasharray="502.65"
                                stroke-dashoffset="125.66" stroke-width="16"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-headline-lg text-headline-lg text-primary">75%</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">Completed</span>
                        </div>
                    </div>
                    <div class="space-y-2 w-full">
                        <div class="flex justify-between items-center text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="w-3 h-3 rounded-full bg-primary"></span>Done</span>
                            <span class="font-bold">240</span>
                        </div>
                        <div class="flex justify-between items-center text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="w-3 h-3 rounded-full bg-surface-container-highest"></span>Pending</span>
                            <span class="font-bold">80</span>
                        </div>
                    </div>
                </div>
                <!-- Staff Leave Overview (Heatmap/Calendar View) -->
                <div
                    class="col-span-12 lg:col-span-7 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Staff Leave Overview</h3>
                        <div class="flex items-center gap-2">
                            <button class="p-1 hover:bg-surface-container-high rounded-lg"><span
                                    class="material-symbols-outlined">chevron_left</span></button>
                            <span class="font-label-md text-label-md">November 2023</span>
                            <button class="p-1 hover:bg-surface-container-high rounded-lg"><span
                                    class="material-symbols-outlined">chevron_right</span></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 gap-2">
                        <!-- Days Header -->
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">M</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">T</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">W</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">T</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">F</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">S</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">S</div>
                        <!-- Simple Heatmap Generation -->
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            1</div>
                        <div
                            class="h-10 bg-primary-container/20 rounded-lg flex items-center justify-center text-body-sm text-primary font-bold">
                            2</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            3</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            4</div>
                        <div
                            class="h-10 bg-primary-container/60 rounded-lg flex items-center justify-center text-body-sm text-white font-bold">
                            5</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            6</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            7</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            8</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            9</div>
                        <div
                            class="h-10 bg-primary-container/40 rounded-lg flex items-center justify-center text-body-sm text-primary font-bold">
                            10</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            11</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            12</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            13</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            14</div>
                        <div
                            class="h-10 bg-primary-container rounded-lg flex items-center justify-center text-body-sm text-white font-bold">
                            15</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            16</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            17</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            18</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            19</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            20</div>
                        <div
                            class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            21</div>
                    </div>
                    <p class="mt-4 text-body-sm text-on-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        Darker shades indicate higher staff absence density.
                    </p>
                </div>
                <!-- HR Reports (Quick Links) -->
                <div
                    class="col-span-12 lg:col-span-5 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-4">HR Reports</h3>
                    <div class="space-y-3">
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">analytics</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Performance Q3 Summary</div>
                                <div class="text-[12px] text-on-surface-variant">PDF • 4.2 MB • Updated 2 days ago
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">fact_check</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Monthly Attendance Audit</div>
                                <div class="text-[12px] text-on-surface-variant">XLSX • 1.8 MB • Updated today</div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">groups</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Staff Distribution Report</div>
                                <div class="text-[12px] text-on-surface-variant">PDF • 2.5 MB • Updated 1 week ago
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 py-2 border-2 border-primary/20 text-primary rounded-lg font-label-md text-label-md hover:bg-primary/5 transition-colors">
                        Generate New Report
                    </button>
                </div>
                <!-- Promotion Applications -->
                <div
                    class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Promotion Applications</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-xl">
                            <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover"
                                    data-alt="A professional headshot of a female university lecturer in her late 30s, wearing glasses and a navy blazer. The setting is a brightly lit academic office with bookshelves blurred in the background, creating a high-key corporate aesthetic with soft, professional lighting. The color palette is composed of deep navies and crisp whites, conveying authority and scholarly focus."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9NIJpdUqr5zghmRZx6h6RTQMSemaHCVZsq1L_hfu1wyZDEjnsuGEKd6zfpJ1LNuEqsW9BmV0hqW1X8Vjg7hMlodlcnxuVjyBUSFsjKaLxyAU0Cv-qRJoIUrlwHtMhws9CIgdyROPp5UOPXCkDTXMtOlywagCl_XyRedB88JO6kS1-G_UStftWVqSgJ8zmwN4C_wAqRnqayzgX6k1yLhaDWgEpL5kU5SythP3LalSmAJCJ_hpzSOQmEwovscvTG1WQrH07gAP9-fA">
                            </div>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Dr. Sarah Johnson</div>
                                <div class="text-body-sm text-on-surface-variant">Assistant Professor → Associate</div>
                                <div
                                    class="mt-2 w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-primary w-2/3 h-full"></div>
                                </div>
                                <div class="flex justify-between mt-1">
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Review
                                        Phase</span>
                                    <span class="text-[10px] uppercase font-bold text-primary">66%</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-xl">
                            <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover"
                                    data-alt="A portrait of a male university administrator in his early 50s, looking confident and smiling slightly. He is dressed in business casual attire with a light blue shirt. The background is a modern university corridor with clean glass walls and neutral tones, under soft natural light. The aesthetic is professional, clean, and trustworthy, matching a corporate academic environment."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDu56dfeb4qX20b1s6mNt4aM-oTmcGBgBcXoBqzLUdEPY8QprZBMspMefu2PJ-cu2isS75oPWyh-xQ2d8u0ZUC7NkiSnXBZ1Rh6zXq4ylxsEr0j6kkYqZV88K7Pm-6Uzk3MUDCHaSHTzrULSeHYZfYnaYZ-JGSii51k2lsLgf6xvMJ3mM3yCXWNntlapRlU-FtrmrqNauMUx0s_l94Ol4eJW60dJ9Gu__nPg6ZW5zSVnkBv1XZ0MTGSGrMKQuk0-jT9Fd98khQHDog">
                            </div>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Mark Thompson</div>
                                <div class="text-body-sm text-on-surface-variant">Senior Registrar → Head of Registry
                                </div>
                                <div
                                    class="mt-2 w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-primary w-1/4 h-full"></div>
                                </div>
                                <div class="flex justify-between mt-1">
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Initial
                                        Screening</span>
                                    <span class="text-[10px] uppercase font-bold text-primary">25%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Department Statistics (Charts) -->
                <div
                    class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Staff Workload Distribution</h3>
                    <div class="flex items-end justify-between h-48 gap-4 px-2">
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 40%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Science</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 85%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Arts</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 60%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Admin</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 95%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Res.</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 30%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Library</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Interactive Micro-effects
        document.querySelectorAll('.bento-grid > div').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('scale-[1.01]');
                card.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('scale-[1.01]');
            });
        });

        // Simulating some dynamic behavior for completion chart
        window.addEventListener('load', () => {
            const circle = document.querySelector('circle.text-primary');
            if (circle) {
                // Dasharray is 502.65 (circumference for r=80)
                // 75% done means 25% offset = 502.65 * 0.25 = 125.66
                circle.style.strokeDashoffset = '125.66';
            }
        });
    </script>
</body>

</html>
