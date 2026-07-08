<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>University Admin Portal | HR Dashboard</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
        }

        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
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
                }
            }
        }
    </script>
</head>

<body class="bg-background text-on-background font-body-md overflow-x-hidden">
    <!-- TopNavBar -->
    <header
        class="flex justify-between items-center px-margin-desktop w-full sticky top-0 z-50 bg-surface-container-lowest dark:bg-inverse-surface h-16 border-b border-outline-variant dark:border-outline shadow-sm">
        <div class="flex items-center gap-4">
            <img alt="University Logo" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuC4HxTisouVS63TUd-gXKShjnVcvzuO8Yn9Xjn-dvOA2LGbiQ0VA2z4BXuYzQBb7xrucJ6VqCVMBhI_5I9_YPgGOS79WHI4xhBL8IMxnJWwvI51vb7GJdrmXa8mdsHbS3Jk2Ljs-grsa6n9amTwaqeRoPIrtsEkQvBLlgNJMFJn29q7OjqoA1CDCDhNynwLSSnksWcc2WfttlHQPeXKHRj508ogJ7GMG0WJJPIdvISV71dvACYCzFPfroBLWEGChIyb1BlJ1Jrxtok">
            <span class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">University
                Admin Portal</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden md:flex items-center bg-surface-container-high px-4 py-2 rounded-full gap-2">
                <span class="material-symbols-outlined text-on-surface-variant">search</span>
                <input class="bg-transparent border-none focus:ring-0 text-body-sm w-64"
                    placeholder="Search staff or records..." type="text">
            </div>
            <div class="flex items-center gap-4">
                <span
                    class="material-symbols-outlined cursor-pointer transition-all active:scale-95 text-on-surface-variant hover:bg-surface-container-high p-2 rounded-full">notifications</span>
                <span
                    class="material-symbols-outlined cursor-pointer transition-all active:scale-95 text-on-surface-variant hover:bg-surface-container-high p-2 rounded-full">help</span>
                <span
                    class="material-symbols-outlined cursor-pointer transition-all active:scale-95 text-on-surface-variant hover:bg-surface-container-high p-2 rounded-full">settings</span>
                <img alt="User Profile Avatar" class="w-8 h-8 rounded-full border border-outline-variant"
                    data-alt="A professional headshot of a university administrator in a modern office environment. The person is wearing business casual attire, smiling warmly at the camera. Soft, high-key lighting fills the scene, reflecting a professional and trustworthy institutional persona. The background is a blurred university corridor with architectural wood and glass elements."
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA_kz1MyZFU1l1Q7hZnvjN34-SNrLN2odzHIaXqAefeA3y0BY8e1gXppqWFw9VH6WBpRIrb6RHm_7maKD_0d7ulR2JSYxxEjlBQJRAihb050LFH0MeOLI_TPUBVoJnDWWvJ44WstULSTpYnHwcqcoSPfFPbvvXFWMNFkukJ5vvDDcT_hkYY1b9aa8F2JCgnlPvt-DYKHzVbsAI9njIDv-YpnBMhsEeGyJNFxKV2d8OZgWHL6yyDjF9BMmAI_ua5ghpPxahtJhS12DI">
            </div>
        </div>
    </header>
    <div class="flex">
        <!-- SideNavBar -->
        <aside
            class="w-64 h-[calc(100vh-64px)] fixed left-0 top-16 bg-surface-container-low dark:bg-surface-container-highest border-r border-outline-variant dark:border-outline flex flex-col py-base px-4 overflow-y-auto z-40 hidden md:flex">
            <div class="mb-8 px-2">
                <p class="font-headline-sm text-headline-sm text-primary dark:text-primary-fixed">Admin System</p>
                <p class="text-on-surface-variant text-label-sm">HR &amp; Management</p>
            </div>
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 bg-primary-container dark:bg-primary-fixed-dim text-on-primary-container dark:text-on-primary-fixed font-bold rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-label-md text-label-md">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">groups</span>
                    <span class="font-label-md text-label-md">Staff Records</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">calendar_today</span>
                    <span class="font-label-md text-label-md">Leave Management</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">analytics</span>
                    <span class="font-label-md text-label-md">Appraisals</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">description</span>
                    <span class="font-label-md text-label-md">HR Reports</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-high dark:hover:bg-surface-variant rounded-lg transition-all duration-200"
                    href="#">
                    <span class="material-symbols-outlined">settings</span>
                    <span class="font-label-md text-label-md">Settings</span>
                </a>
            </nav>
            <div class="mt-8">
                <button
                    class="w-full bg-primary text-on-primary py-3 rounded-xl font-label-md text-label-md shadow-lg active:scale-95 transition-all">
                    Request Leave
                </button>
            </div>
            <div class="mt-auto border-t border-outline-variant pt-4 pb-4">
                <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                    href="#">
                    <span class="material-symbols-outlined">contact_support</span>
                    <span class="font-label-md text-label-md">Support</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-2 text-secondary hover:bg-error-container rounded-lg transition-all"
                    href="#">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-md text-label-md">Log Out</span>
                </a>
            </div>
        </aside>
        <!-- Main Content Canvas -->
        <main class="flex-1 md:ml-64 p-margin-desktop bg-background min-h-screen">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary mb-1">HR Dashboard</h1>
                    <p class="text-on-surface-variant font-body-md">University-wide administrative management and
                        metrics overview.</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <button
                        class="flex items-center gap-2 bg-surface-container-lowest border border-outline-variant text-primary px-4 py-2.5 rounded-xl font-label-md text-label-md hover:bg-surface-container shadow-sm transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[20px]">file_download</span>
                        Generate System Report
                    </button>
                    <button
                        class="flex items-center gap-2 bg-surface-container-lowest border border-outline-variant text-primary px-4 py-2.5 rounded-xl font-label-md text-label-md hover:bg-surface-container shadow-sm transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        Add New Record
                    </button>
                    <button
                        class="flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-label-md text-label-md shadow-lg hover:shadow-xl transition-all active:scale-95">
                        <span class="material-symbols-outlined text-[20px]">upload_file</span>
                        Upload Payroll
                    </button>
                </div>
            </div>
            <!-- Stats Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-gutter">
                <div
                    class="md:col-span-1 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-primary-container/10 rounded-lg">
                            <span class="material-symbols-outlined text-primary">groups</span>
                        </div>
                        <span
                            class="text-on-tertiary-container bg-tertiary-fixed text-[10px] px-2 py-0.5 rounded-full font-bold">+2.4%</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-1">Total
                        Staff</p>
                    <h3 class="font-headline-lg text-headline-lg text-primary">1,284</h3>
                </div>
                <div
                    class="md:col-span-1 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start mb-4">
                        <div class="p-2 bg-secondary-container/10 rounded-lg">
                            <span class="material-symbols-outlined text-secondary">contract</span>
                        </div>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-1">Active
                        Contracts</p>
                    <h3 class="font-headline-lg text-headline-lg text-primary">1,142</h3>
                </div>
                <div
                    class="md:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant relative overflow-hidden group">
                    <div
                        class="absolute right-0 top-0 h-full w-1/2 opacity-10 group-hover:opacity-20 transition-opacity">
                        <span
                            class="material-symbols-outlined text-[160px] text-primary -mr-8 -mt-8">corporate_fare</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-4">
                        Departmental Breakdown</p>
                    <div class="space-y-3 relative z-10">
                        <div class="flex items-center gap-4">
                            <span class="text-body-sm font-medium w-24">Science</span>
                            <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                                <div class="bg-primary h-full rounded-full" style="width: 45%;"></div>
                            </div>
                            <span class="text-body-sm font-bold">45%</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-body-sm font-medium w-24">Arts</span>
                            <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                                <div class="bg-secondary h-full rounded-full" style="width: 30%;"></div>
                            </div>
                            <span class="text-body-sm font-bold">30%</span>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="text-body-sm font-medium w-24">Admin</span>
                            <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                                <div class="bg-tertiary h-full rounded-full" style="width: 25%;"></div>
                            </div>
                            <span class="text-body-sm font-bold">25%</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Analytics & Monitoring Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-gutter">
                <!-- Leave & Promotion Analytics -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="font-headline-sm text-headline-sm text-primary">Leave &amp; Promotion Analytics</h4>
                        <div class="flex gap-2">
                            <select class="text-label-sm border-outline-variant rounded-lg bg-background px-2 py-1">
                                <option>Last 6 Months</option>
                                <option>Year to Date</option>
                            </select>
                        </div>
                    </div>
                    <div class="h-64 flex items-end justify-between gap-4 px-4">
                        <!-- Simulated Chart -->
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 40%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 60%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">JAN</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 60%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 45%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">FEB</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 55%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 80%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">MAR</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 75%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 30%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">APR</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 90%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 70%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">MAY</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center gap-2">
                            <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 65%">
                                <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 85%">
                                </div>
                            </div>
                            <span class="text-[10px] font-bold text-on-surface-variant">JUN</span>
                        </div>
                    </div>
                    <div class="flex justify-center gap-6 mt-6">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-primary rounded-full"></span>
                            <span class="text-label-sm">Promotions</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 bg-primary/20 rounded-full"></span>
                            <span class="text-label-sm">Leave Applications</span>
                        </div>
                    </div>
                </div>
                <!-- Payroll Upload Status -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col">
                    <h4 class="font-headline-sm text-headline-sm text-primary mb-6">Payroll Status: Oct 2023</h4>
                    <div class="flex-1 flex flex-col items-center justify-center space-y-6">
                        <div class="relative w-40 h-40 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle class="text-surface-container-high" cx="80" cy="80"
                                    fill="transparent" r="70" stroke="currentColor" stroke-width="12"></circle>
                                <circle class="text-secondary" cx="80" cy="80" fill="transparent"
                                    r="70" stroke="currentColor" stroke-dasharray="440" stroke-dashoffset="110"
                                    stroke-width="12"></circle>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="font-headline-lg text-headline-lg text-secondary">75%</span>
                                <span class="text-label-sm text-on-surface-variant">Complete</span>
                            </div>
                        </div>
                        <div class="w-full space-y-4">
                            <div class="flex items-center justify-between text-body-sm">
                                <span class="flex items-center gap-2"><span
                                        class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                                    Data Validation</span>
                                <span class="font-bold text-green-600">Done</span>
                            </div>
                            <div class="flex items-center justify-between text-body-sm">
                                <span class="flex items-center gap-2"><span
                                        class="material-symbols-outlined text-secondary text-[18px]">pending</span>
                                    Disbursement</span>
                                <span class="font-bold text-secondary">In Progress</span>
                            </div>
                            <div class="flex items-center justify-between text-body-sm opacity-50">
                                <span class="flex items-center gap-2"><span
                                        class="material-symbols-outlined text-[18px]">schedule</span> Bank
                                    Confirmation</span>
                                <span>Pending</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Monitoring and Staff Records -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Left: Monitoring Sections -->
                <div class="space-y-gutter">
                    <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-primary">verified_user</span>
                            <h4 class="font-headline-sm text-headline-sm text-primary">Clearance Monitoring</h4>
                        </div>
                        <ul class="space-y-4">
                            <li
                                class="flex items-center justify-between p-3 bg-background rounded-lg border border-outline-variant">
                                <div>
                                    <p class="font-label-md text-label-md">Dept of Physics</p>
                                    <p class="text-[10px] text-on-surface-variant">12 Pending Clearances</p>
                                </div>
                                <span
                                    class="material-symbols-outlined text-on-surface-variant cursor-pointer">chevron_right</span>
                            </li>
                            <li
                                class="flex items-center justify-between p-3 bg-background rounded-lg border border-outline-variant">
                                <div>
                                    <p class="font-label-md text-label-md">Library Services</p>
                                    <p class="text-[10px] text-on-surface-variant">3 Pending Clearances</p>
                                </div>
                                <span
                                    class="material-symbols-outlined text-on-surface-variant cursor-pointer">chevron_right</span>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-secondary">history_edu</span>
                            <h4 class="font-headline-sm text-headline-sm text-primary">Contract Renewals</h4>
                        </div>
                        <div class="space-y-3">
                            <div class="p-3 bg-secondary-container/5 rounded-lg border border-secondary/20">
                                <p class="text-label-md font-bold text-secondary">Expiring in 30 Days</p>
                                <div class="flex -space-x-2 mt-2">
                                    <img class="w-8 h-8 rounded-full border-2 border-white"
                                        data-alt="A portrait of a male professor in his late 40s, looking professional and friendly. He is standing in a brightly lit academic setting. The lighting is crisp and modern, fitting a high-end corporate university aesthetic with a palette of deep navy and white."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDba3GZ9k9bKP7pLf3a13XumCfJ3GvbJLmeZUYBEiP0HmSnkyoXQdRSUMamu5nuBgNAyepA5qAQ61UOm1DRrpbufHzIv3UehF2SR4-KPlTsx6be3xtiRwbofRv88thYhNwfcwYklS9ruoZ9gKYXTAh8N-Bxbk716xZmnFGD7L_WAWK2LMsEAEx5BLB9Pl0HdOj_5a3xZYCrEmHUVL9rd0j0JVsLtioY6yvjyQfUjuSOxQJ-IEpt7hj9p88i4gRpNtTHVSSo2zv3KKk">
                                    <img class="w-8 h-8 rounded-full border-2 border-white"
                                        data-alt="A portrait of a female academic researcher in her 30s, smiling confidently. She is in a modern university library with soft architectural lighting. The scene uses professional, corporate-style lighting with clean lines and high-end university branding colors."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCRaMwwWC2phF9I6d73Y_lYisxCcXTulEVlY0IPvWF_hBwtrr8rVMwz_wXt0iawNnOccrPD8Cu6NhJ3B6u_KkfHU8Y2OXaF-sj4AbOqcubB0wm2SaXuSGiWqiNnaAM3GbqyLEv-W9TOHUUOcZR8vLyZ7d0pJsQHJPZ7XamRLqweDIaUUn3ZWWW8TxPr9SBoiralSVdHhXY8gaoAbO9MCaO4SKDcvDx2-aL2ghLY50NId-gR44QpCbaGy_lM_jgdnxvXqErzxRVH5GA">
                                    <div
                                        class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container text-[10px] flex items-center justify-center font-bold border-2 border-white">
                                        +18</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right: Staff Records Table -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden flex flex-col">
                    <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                        <h4 class="font-headline-sm text-headline-sm text-primary">Staff Records</h4>
                        <div class="flex gap-2">
                            <button class="p-2 hover:bg-surface-container-high rounded-lg text-on-surface-variant">
                                <span class="material-symbols-outlined text-[20px]">filter_list</span>
                            </button>
                            <button class="p-2 hover:bg-surface-container-high rounded-lg text-on-surface-variant">
                                <span class="material-symbols-outlined text-[20px]">sort</span>
                            </button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-surface-container-low border-b border-outline-variant">
                                <tr>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Employee</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Department</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Role</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Status</th>
                                    <th class="px-6 py-4"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold">
                                                JD</div>
                                            <div>
                                                <p class="font-body-md font-bold">John Doe</p>
                                                <p class="text-body-sm text-on-surface-variant">ID: UN-4592</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm">School of Computing</td>
                                    <td class="px-6 py-4 font-body-sm">Senior Lecturer</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ACTIVE</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span
                                            class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold">
                                                SS</div>
                                            <div>
                                                <p class="font-body-md font-bold">Sarah Smith</p>
                                                <p class="text-body-sm text-on-surface-variant">ID: UN-8831</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm">Human Resources</td>
                                    <td class="px-6 py-4 font-body-sm">Admin Manager</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ACTIVE</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span
                                            class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center font-bold">
                                                MK</div>
                                            <div>
                                                <p class="font-body-md font-bold">Michael King</p>
                                                <p class="text-body-sm text-on-surface-variant">ID: UN-2104</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm">Faculty of Law</td>
                                    <td class="px-6 py-4 font-body-sm">Dean</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed-variant rounded-full text-[10px] font-bold">ON
                                            LEAVE</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span
                                            class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                                EW</div>
                                            <div>
                                                <p class="font-body-md font-bold">Elena White</p>
                                                <p class="text-body-sm text-on-surface-variant">ID: UN-9012</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm">Social Sciences</td>
                                    <td class="px-6 py-4 font-body-sm">Registrar</td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold">PROBATION</span>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <span
                                            class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-surface-container-low border-t border-outline-variant flex justify-center">
                        <button class="text-primary font-label-md text-label-md hover:underline">View All
                            Records</button>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Mobile Navigation Bar -->
    <nav
        class="md:hidden fixed bottom-0 left-0 w-full bg-surface-container-lowest border-t border-outline-variant flex justify-around py-3 z-50">
        <a class="flex flex-col items-center text-primary" href="#">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="text-[10px] font-bold">Home</span>
        </a>
        <a class="flex flex-col items-center text-on-surface-variant" href="#">
            <span class="material-symbols-outlined">groups</span>
            <span class="text-[10px]">Staff</span>
        </a>
        <a class="flex flex-col items-center text-on-surface-variant" href="#">
            <span class="material-symbols-outlined">calendar_today</span>
            <span class="text-[10px]">Leave</span>
        </a>
        <a class="flex flex-col items-center text-on-surface-variant" href="#">
            <span class="material-symbols-outlined">description</span>
            <span class="text-[10px]">Reports</span>
        </a>
    </nav>
    <script>
        // Micro-interaction for sidebar expansion/collapse (simplified)
        document.querySelectorAll('nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                document.querySelectorAll('nav a').forEach(l => {
                    l.classList.remove('bg-primary-container', 'dark:bg-primary-fixed-dim',
                        'text-on-primary-container', 'dark:text-on-primary-fixed', 'font-bold');
                    l.classList.add('text-on-surface-variant', 'dark:text-surface-variant');
                });
                this.classList.add('bg-primary-container', 'dark:bg-primary-fixed-dim',
                    'text-on-primary-container', 'dark:text-on-primary-fixed', 'font-bold');
                this.classList.remove('text-on-surface-variant', 'dark:text-surface-variant');
            });
        });

        // Search bar interaction
        const searchInput = document.querySelector('input[placeholder="Search staff or records..."]');
        searchInput?.addEventListener('focus', function() {
            this.parentElement.classList.add('ring-2', 'ring-primary', 'bg-surface-container-lowest');
        });
        searchInput?.addEventListener('blur', function() {
            this.parentElement.classList.remove('ring-2', 'ring-primary', 'bg-surface-container-lowest');
        });
    </script>
</body>

</html>
