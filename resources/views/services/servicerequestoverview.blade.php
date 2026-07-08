<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Service Escalation &amp; Oversight | University Service Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&amp;display=swap" rel="stylesheet" />
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-surface": "#191c1e",
                        "outline-variant": "#c6c5d4",
                        "primary-fixed-dim": "#bdc2ff",
                        "error-container": "#ffdad6",
                        "surface-tint": "#4c56af",
                        "surface-container-highest": "#e0e3e5",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-high": "#e6e8ea",
                        "on-primary-fixed": "#000767",
                        "secondary": "#b6171e",
                        "on-error-container": "#93000a",
                        "on-background": "#191c1e",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-surface": "#2d3133",
                        "primary-container": "#1a237e",
                        "background": "#f8f9fb",
                        "surface-dim": "#d8dadc",
                        "on-tertiary-container": "#4c3e00",
                        "on-primary": "#ffffff",
                        "outline": "#767683",
                        "on-secondary-fixed-variant": "#930010",
                        "on-primary-container": "#8690ee",
                        "inverse-on-surface": "#eff1f3",
                        "on-secondary-fixed": "#410003",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary-container": "#fffbff",
                        "tertiary": "#705d00",
                        "primary": "#000666",
                        "surface": "#f8f9fb",
                        "tertiary-fixed": "#ffe170",
                        "on-secondary": "#ffffff",
                        "secondary-container": "#da3433",
                        "surface-container": "#eceef0",
                        "surface-variant": "#e0e3e5",
                        "on-surface-variant": "#454652",
                        "surface-bright": "#f8f9fb",
                        "error": "#ba1a1a",
                        "tertiary-container": "#c9a800",
                        "inverse-primary": "#bdc2ff",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-tertiary": "#ffffff",
                        "primary-fixed": "#e0e0ff",
                        "tertiary-fixed-dim": "#e9c400",
                        "secondary-fixed": "#ffdad6",
                        "on-tertiary-fixed": "#221b00",
                        "on-error": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "base": "8px",
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "max-width": "1440px"
                    },
                    "fontFamily": {
                        "headline-lg-mobile": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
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
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .shadow-ambient {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>

<body class="bg-background text-on-background overflow-hidden h-screen flex flex-col">
    <!-- TopNavBar -->
    <header
        class="flex justify-between items-center w-full px-margin-desktop h-16 z-50 bg-surface border-b border-outline-variant shadow-sm fixed top-0">
        <div class="flex items-center gap-4">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuBPBZSOXAlKLedvRFhtku7ZvDAJR-OjEANijlAimOqxDT77VI2DcYI4Ja2VSoUW9IBG8vPJvyzQA0DNNZqTvGlkEdyy1qpHqRfDeKHOMrpdCJOyHj1dw3Zg0H0ARPjhgJMqzyYbsof-4V561KYxCeVUjUzEP8nAE3jNugFwt0Nmk8Ec2vk94JsSnK8HxqOBszRX5d1p1dRHTCSJRQ1EuNKTrUyixmcJNaJg6VyOWi5O_4Dg7Rf4ZWyWMjy-M8QtoaVu5zgKHl9bHTA" />
            <h1 class="font-headline-md text-headline-md font-bold text-primary">University Service Portal</h1>
        </div>
        <div class="flex items-center gap-6">
            <div class="relative group">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">notifications</span>
                <span
                    class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-secondary text-[10px] text-white">4</span>
            </div>
            <span
                class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">help</span>
            <div
                class="h-8 w-8 rounded-full bg-primary-fixed flex items-center justify-center border border-outline-variant overflow-hidden">
                <img alt="User profile avatar" class="h-full w-full object-cover"
                    data-alt="A professional headshot of a middle-aged academic administrator with a warm but authoritative expression. He is wearing a dark navy suit and white shirt, reflecting the corporate academic aesthetic. The background is a softly blurred modern office interior with subtle wood accents and bright natural light."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAq8RU8mvcpl6eDEiUMfQEAgfr9pqI3DX9V0QsTjwSvtUbDWmoFVoUypFoO7WyZCuCTwbFDZqtaQ43EOzuguHspRsOpv9qs49gkZ5vXVnaoDjPSH-jTyy_Z7qZ33Dcfh7-SOHxb5ivUTN53mD_b4zEUQWqCVFlIB1wIAmrA_No1x0kL0zFLor80KPLtP10USDqE6YZ_HK5hsnI2WbXZIuyGd5yDcaHRbIF1S8XTKF0cFn4jnKtT-BUBTnsGgE3RxU-NZ_JSoUWURLU" />
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="fixed left-0 top-0 h-full flex flex-col pt-20 pb-8 px-4 z-40 bg-surface-container-low border-r border-outline-variant w-64">
        <div class="mb-8 px-2">
            <h2 class="font-headline-sm text-headline-sm font-bold text-primary">Service Management</h2>
            <p class="font-label-md text-label-md text-on-surface-variant">Institutional Portal</p>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant transition-all rounded-lg scale-95 active:scale-100 group"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-primary font-bold bg-primary-fixed rounded-lg transition-all scale-95 active:scale-100 group"
                href="#">
                <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">list_alt</span>
                <span class="font-label-md text-label-md">Service Requests</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant transition-all rounded-lg scale-95 active:scale-100 group"
                href="#">
                <span class="material-symbols-outlined">analytics</span>
                <span class="font-label-md text-label-md">Performance Analytics</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant transition-all rounded-lg scale-95 active:scale-100 group"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
        </nav>
        <div class="mt-auto px-4">
            <div class="p-4 bg-primary-container rounded-xl text-on-primary-container">
                <p class="font-label-sm text-label-sm mb-1 opacity-80">Department Capacity</p>
                <div class="flex justify-between items-end">
                    <span class="font-headline-sm text-headline-sm font-bold">84%</span>
                    <span class="font-label-sm text-label-sm text-secondary-fixed-dim">+2.4%</span>
                </div>
                <div class="w-full bg-primary/30 h-1.5 rounded-full mt-2">
                    <div class="bg-tertiary-fixed h-full rounded-full" style="width: 84%"></div>
                </div>
            </div>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="ml-64 mt-16 p-8 overflow-y-auto h-full">
        <!-- Dashboard Header & Top Stats -->
        <div class="mb-8">
            <div class="flex justify-between items-end mb-6">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Service Escalation &amp; Oversight</h2>
                    <p class="font-body-md text-body-md text-on-surface-variant">Administrative Oversight Dashboard —
                        Academic Year 2023/24</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-surface border border-outline text-on-surface font-label-md text-label-md rounded-lg hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-sm">filter_list</span> Filter Views
                    </button>
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                        <span class="material-symbols-outlined text-sm">download</span> Export Report
                    </button>
                </div>
            </div>
            <!-- Metric Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-secondary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span
                            class="material-symbols-outlined p-2 bg-secondary/10 text-secondary rounded-lg">priority_high</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Active Escalations</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">12</p>
                    <p class="font-label-sm text-label-sm text-error mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-xs">trending_up</span> 15% increase vs last week
                    </p>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-tertiary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span
                            class="material-symbols-outlined p-2 bg-tertiary/10 text-tertiary rounded-lg">timer_off</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Average SLA Breach</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">4.2 Hrs</p>
                    <p class="font-label-sm text-label-sm text-on-surface-variant mt-2">Target: &lt; 2.0 Hrs</p>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border-b-4 border-primary transition-transform hover:scale-[1.01]">
                    <div class="flex items-center gap-4 mb-2">
                        <span class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg">groups</span>
                        <p class="font-label-md text-label-md text-on-surface-variant">Team Capacity</p>
                    </div>
                    <p class="font-headline-lg text-headline-lg font-bold text-on-surface">92%</p>
                    <div class="w-full bg-surface-container-high h-1.5 rounded-full mt-4">
                        <div class="bg-primary h-full rounded-full" style="width: 92%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Main Bento Layout -->
        <div class="grid grid-cols-12 gap-gutter pb-8">
            <!-- Escalation Queue (Left) -->
            <div class="col-span-12 lg:col-span-7 space-y-6">
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-ambient overflow-hidden border border-outline-variant">
                    <div
                        class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Escalation Queue</h3>
                        <span class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded-full">PRIORITY
                            ACTION REQUIRED</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-high">
                                <tr>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Ticket ID
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Service
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Priority
                                    </th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">SLA
                                        Status</th>
                                    <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Assignee
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr
                                    class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group bg-secondary/5">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-9421</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Software Upgrade</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Academic
                                            Licensing</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded uppercase">Critical</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-secondary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">warning</span> Breached
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer J. Doe</td>
                                </tr>
                                <tr class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-8812</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Lab Maintenance</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Biology Dept</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-tertiary text-white text-[10px] font-bold rounded uppercase">High</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-tertiary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">schedule</span> Overdue
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer S. Miller</td>
                                </tr>
                                <tr class="hover:bg-primary-fixed/30 cursor-pointer transition-colors group">
                                    <td class="px-6 py-4 font-body-sm text-body-sm font-bold text-primary">SR-9045</td>
                                    <td class="px-6 py-4">
                                        <p class="font-body-sm text-body-sm font-semibold">Network Outage</p>
                                        <p class="font-label-sm text-label-sm text-on-surface-variant">Residence Hall B
                                        </p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-2 py-1 bg-secondary text-white text-[10px] font-bold rounded uppercase">Critical</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div
                                            class="flex items-center gap-1 text-secondary font-bold font-label-sm text-label-sm">
                                            <span class="material-symbols-outlined text-xs">warning</span> Breached
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm">Officer K. Chen</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Performance Chart (Volume vs Capacity) -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-ambient border border-outline-variant">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Volume vs. Capacity by Category
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>IT &amp; Infrastructure</span>
                                <span class="text-secondary font-bold">112% (Overload)</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full flex overflow-hidden">
                                <div class="bg-primary h-full" style="width: 70%"></div>
                                <div class="bg-secondary h-full" style="width: 30%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>Procurement</span>
                                <span class="text-on-surface-variant">78%</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full overflow-hidden">
                                <div class="bg-primary h-full" style="width: 78%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-2">
                                <span>Facility Management</span>
                                <span class="text-on-surface-variant">85%</span>
                            </div>
                            <div class="h-3 w-full bg-surface-container-high rounded-full overflow-hidden">
                                <div class="bg-primary h-full" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Review Panel (Right) -->
            <div class="col-span-12 lg:col-span-5 flex flex-col gap-gutter">
                <div
                    class="bg-surface-container-lowest rounded-xl shadow-ambient border border-outline-variant flex flex-col h-full sticky top-24">
                    <div class="p-6 border-b border-outline-variant bg-surface-container-low">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Ticket Review: SR-9421</h3>
                            <span
                                class="material-symbols-outlined text-on-surface-variant cursor-pointer">open_in_new</span>
                        </div>
                        <p class="font-body-md text-body-md">Software Upgrade (Academic Licensing)</p>
                    </div>
                    <div class="p-6 flex-1 overflow-y-auto max-h-[400px] hide-scrollbar">
                        <div class="mb-6">
                            <h4 class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-2">
                                Escalation Reason</h4>
                            <div class="p-4 bg-secondary/5 border-l-4 border-secondary rounded-r-lg">
                                <p class="font-body-sm text-body-sm italic text-on-surface">"Vendor API documentation
                                    is outdated, preventing integration with the current student database. Require
                                    senior developer intervention or SLA extension from the department head to mitigate
                                    penalty."</p>
                                <p class="font-label-sm text-label-sm text-on-surface-variant mt-2 text-right">— J.
                                    Doe, Service Officer</p>
                            </div>
                        </div>
                        <div>
                            <h4 class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4">
                                Communication Log</h4>
                            <div class="space-y-4">
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-surface-container-high flex-shrink-0 flex items-center justify-center font-bold text-primary text-xs">
                                        JD</div>
                                    <div class="bg-surface-container-low p-3 rounded-lg flex-1">
                                        <p class="font-label-sm text-label-sm font-bold">J. Doe <span
                                                class="font-normal text-[10px] ml-2 opacity-60">10:45 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Contacted vendor. Response pending
                                            for 48 hours.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-primary flex-shrink-0 flex items-center justify-center font-bold text-white text-xs">
                                        DH</div>
                                    <div class="bg-primary-fixed p-3 rounded-lg flex-1 border border-primary/20">
                                        <p class="font-label-sm text-label-sm font-bold">Dept Head <span
                                                class="font-normal text-[10px] ml-2 opacity-60">11:15 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Reviewing escalation reason. Please
                                            prepare vendor contact logs for the audit trail.</p>
                                    </div>
                                </div>
                                <div class="flex gap-3">
                                    <div
                                        class="h-8 w-8 rounded-full bg-surface-container-high flex-shrink-0 flex items-center justify-center font-bold text-primary text-xs">
                                        JD</div>
                                    <div class="bg-surface-container-low p-3 rounded-lg flex-1">
                                        <p class="font-label-sm text-label-sm font-bold">J. Doe <span
                                                class="font-normal text-[10px] ml-2 opacity-60">11:30 AM</span></p>
                                        <p class="font-body-sm text-body-sm mt-1">Logs attached to the secure
                                            repository.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Action Bar -->
                    <div
                        class="p-6 border-t border-outline-variant grid grid-cols-2 gap-3 bg-surface-container-lowest">
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-surface border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary/5 transition-colors">
                            <span class="material-symbols-outlined text-sm">swap_horiz</span> Reassign
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-surface border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary/5 transition-colors">
                            <span class="material-symbols-outlined text-sm">history_toggle_off</span> Override SLA
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined text-sm">check_circle</span> Direct Closure
                        </button>
                        <button
                            class="flex items-center justify-center gap-2 px-4 py-2 bg-secondary text-on-secondary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity">
                            <span class="material-symbols-outlined text-sm">keyboard_return</span> Return to Officer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Success Feedback Overlay (Hidden by default) -->
    <div class="fixed bottom-8 right-8 bg-on-surface text-inverse-on-surface px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3 transform translate-y-20 opacity-0 transition-all duration-300 z-[100]"
        id="toast">
        <span class="material-symbols-outlined text-tertiary-fixed">verified</span>
        <span class="font-label-md text-label-md">Action completed successfully. Ticket SR-9421 updated.</span>
    </div>
    <script>
        // Micro-interactions for Action Buttons
        const actionButtons = document.querySelectorAll('button');
        const toast = document.getElementById('toast');

        actionButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                if (btn.innerText.includes('Direct Closure') || btn.innerText.includes('Override')) {
                    toast.classList.remove('translate-y-20', 'opacity-0');
                    setTimeout(() => {
                        toast.classList.add('translate-y-20', 'opacity-0');
                    }, 3000);
                }
            });
        });

        // Simple active row highlight simulation
        const rows = document.querySelectorAll('tbody tr');
        rows.forEach(row => {
            row.addEventListener('click', () => {
                rows.forEach(r => r.classList.remove('bg-primary-fixed/30'));
                row.classList.add('bg-primary-fixed/30');
            });
        });
    </script>
</body>

</html>
