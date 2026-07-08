<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        try {
            tailwind.config = {
                darkMode: "class",
                theme: {
                    extend: {
                        "colors": {
                            "surface-container-lowest": "#ffffff",
                            "secondary-fixed-dim": "#ffb3ac",
                            "secondary": "#b6171e",
                            "surface-dim": "#d8dadc",
                            "on-surface": "#191c1e",
                            "secondary-container": "#da3433",
                            "primary-container": "#1a237e",
                            "surface": "#f8f9fb",
                            "on-tertiary-fixed": "#221b00",
                            "on-primary-fixed-variant": "#343d96",
                            "inverse-primary": "#bdc2ff",
                            "on-error-container": "#93000a",
                            "on-tertiary": "#ffffff",
                            "on-surface-variant": "#454652",
                            "on-primary-container": "#8690ee",
                            "inverse-on-surface": "#eff1f3",
                            "on-secondary": "#ffffff",
                            "inverse-surface": "#2d3133",
                            "surface-bright": "#f8f9fb",
                            "primary": "#000666",
                            "on-primary": "#ffffff",
                            "primary-fixed": "#e0e0ff",
                            "on-tertiary-fixed-variant": "#544600",
                            "tertiary-fixed": "#ffe170",
                            "error-container": "#ffdad6",
                            "background": "#f8f9fb",
                            "on-error": "#ffffff",
                            "on-secondary-fixed": "#410003",
                            "error": "#ba1a1a",
                            "outline-variant": "#c6c5d4",
                            "secondary-fixed": "#ffdad6",
                            "surface-container-highest": "#e0e3e5",
                            "surface-container-high": "#e6e8ea",
                            "surface-container-low": "#f2f4f6",
                            "surface-variant": "#e0e3e5",
                            "tertiary-container": "#c9a800",
                            "outline": "#767683",
                            "on-background": "#191c1e",
                            "tertiary-fixed-dim": "#e9c400",
                            "on-secondary-container": "#fffbff",
                            "tertiary": "#705d00",
                            "surface-container": "#eceef0",
                            "on-primary-fixed": "#000767",
                            "primary-fixed-dim": "#bdc2ff",
                            "on-secondary-fixed-variant": "#930010",
                            "surface-tint": "#4c56af",
                            "on-tertiary-container": "#4c3e00"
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
                            "margin-mobile": "16px",
                            "margin-desktop": "32px",
                            "gutter": "24px"
                        },
                        "fontFamily": {
                            "headline-sm": ["Inter"],
                            "headline-md": ["Inter"],
                            "body-lg": ["Inter"],
                            "headline-lg-mobile": ["Inter"],
                            "body-md": ["Inter"],
                            "label-md": ["Inter"],
                            "label-sm": ["Inter"],
                            "headline-lg": ["Inter"],
                            "body-sm": ["Inter"]
                        },
                        "fontSize": {
                            "headline-sm": ["20px", {
                                "lineHeight": "28px",
                                "fontWeight": "600"
                            }],
                            "headline-md": ["24px", {
                                "lineHeight": "32px",
                                "fontWeight": "600"
                            }],
                            "body-lg": ["18px", {
                                "lineHeight": "28px",
                                "fontWeight": "400"
                            }],
                            "headline-lg-mobile": ["24px", {
                                "lineHeight": "32px",
                                "fontWeight": "700"
                            }],
                            "body-md": ["16px", {
                                "lineHeight": "24px",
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
                            "body-sm": ["14px", {
                                "lineHeight": "20px",
                                "fontWeight": "400"
                            }]
                        }
                    }
                }
            }
        } catch (_e) {}
    </script>
    <meta charset="utf-8">
</head>

<body class="bg-background text-on-background min-h-screen">
    <!-- TopNavBar -->
    <header
        class="fixed top-0 w-full z-50 flex justify-between items-center px-margin-desktop h-16 bg-surface-container-lowest border-b border-outline-variant shadow-sm">
        <div class="flex items-center gap-4">
            <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtP180WFZIiZZmSFcREKQxyw-bNfCeY1v1Li2H8WmAgawV-XrTo9G7hvnFhwzoCYODVAAqkH_BHMgfGrPohLxPSMKETktdkpAugO-D-rrSUlDvh0sN02Ec8FJ97pmgckDNXWD0iMLyTQ7DUxniWoVNrc-ealr2JlSEF_3g0j-Gz9_ALE_O10cblBjOoGJIS1zAdPBTfySS1xPu_BjQFm7fhHxapxK6AsXi80xEwpUQ7jnw4pmFBXL-6228MH9GbgYdBoIlf-KJduo"
                alt="University Crest" class="h-10 w-10 object-contain">
            <span class="font-headline-md text-headline-md font-bold text-primary">University Portal</span>
        </div>
        <div class="flex items-center gap-6">
            <div class="relative hidden md:block">
                <span
                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">search</span>
                <input type="text" placeholder="Search records..."
                    class="pl-10 pr-4 py-2 bg-surface-container-low border-none rounded-full w-64 focus:ring-2 focus:ring-primary-container text-body-sm">
            </div>
            <div class="flex items-center gap-2">
                <button class="p-2 hover:bg-surface-container-low rounded-full transition-colors relative">
                    <span class="material-symbols-outlined text-on-surface-variant">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-secondary rounded-full"></span>
                </button>
                <button class="p-2 hover:bg-surface-container-low rounded-full transition-colors">
                    <span class="material-symbols-outlined text-on-surface-variant">settings</span>
                </button>
                <div class="h-8 w-8 rounded-full overflow-hidden ml-2 border border-outline-variant">
                    <img class="w-full h-full object-cover"
                        data-alt="A professional headshot of a university administrator in formal attire, clean studio lighting, high resolution, soft background."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuB_MD6dKrUO89FJegQ6bh1DeF4FeZu2r3ZjX3_zfR3KqZ5lXu9Rnnvu7fTUFTuRF3xn2yXtcqwIJ0KCzRt9EuM_h--8PbGfzHWZej5ftUYaoh3_cJKMMGAZAW8Oki3labGeavFUl7Q-3LjFtrl9tGshEK-wePtYROj5iHHzByWGfES8U6K7Gy9BZE42Dbb3OBsvHTyT1Fg2CWT0wPlSwzVQ4zSUqvPj2UBumBcdg8KnYoQYmosTkK-2h8fdCeEezRnLZBZbxwPp8TI">
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside class="fixed left-0 top-0 h-full w-64 pt-20 flex flex-col border-r border-outline-variant bg-surface">
        <div class="px-6 mb-8">
            <h2 class="font-headline-sm text-headline-sm text-primary font-bold">Admin Services</h2>
            <p class="text-label-sm text-on-surface-variant opacity-70">HR &amp; Management</p>
        </div>
        <nav class="flex-1 px-4 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all scale-95 duration-75"
                href="#">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all scale-95 duration-75"
                href="#">
                <span class="material-symbols-outlined" data-icon="badge">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary font-bold rounded-lg transition-all scale-95 duration-75"
                href="#">
                <span class="material-symbols-outlined" data-icon="event_busy">event_busy</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all scale-95 duration-75"
                href="#">
                <span class="material-symbols-outlined" data-icon="assessment">assessment</span>
                <span class="font-label-md text-label-md">Reports</span>
            </a>
        </nav>
        <div class="px-4 py-6 border-t border-outline-variant space-y-1">
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="help">help</span>
                <span class="font-label-md text-label-md">Help Center</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="logout">logout</span>
                <span class="font-label-md text-label-md">Logout</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="ml-64 pt-20 p-margin-desktop">
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="mb-8 flex justify-between items-end">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">Leave Approval Dashboard</h1>
                    <p class="text-body-md text-on-surface-variant">Review and manage leave requests for the Faculty of
                        Sciences.</p>
                </div>
                <div class="flex gap-3"><button
                        class="px-4 py-2 border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary-fixed transition-colors flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        Request Leave for Staff
                    </button>
                    <button
                        class="px-4 py-2 border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary-fixed transition-colors">
                        Policy Documents
                    </button>
                    <button
                        class="px-4 py-2 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 transition-opacity flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]" data-icon="download">download</span>
                        Export Report
                    </button>
                </div>
            </div>
            <!-- Metrics Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <!-- Card 1 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-primary-fixed rounded-full">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="pending_actions">pending_actions</span>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Pending Requests</p>
                        <h3 class="text-headline-md font-bold text-primary">12</h3>
                        <p class="text-[12px] text-secondary font-medium">4 Urgent Needs</p>
                    </div>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-tertiary-fixed rounded-full">
                        <span class="material-symbols-outlined text-tertiary" data-icon="groups">groups</span>
                    </div>
                    <div>
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Staff on Leave Today
                        </p>
                        <h3 class="text-headline-md font-bold text-primary">08</h3>
                        <p class="text-[12px] text-outline font-medium">Out of 45 Total Staff</p>
                    </div>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant flex items-center gap-4">
                    <div class="p-3 bg-surface-container-high rounded-full">
                        <span class="material-symbols-outlined text-on-surface-variant"
                            data-icon="pie_chart">pie_chart</span>
                    </div>
                    <div class="flex-1">
                        <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">Leave Utilization</p>
                        <div class="flex items-center gap-2">
                            <h3 class="text-headline-md font-bold text-primary">18%</h3>
                            <div class="flex-1 h-2 bg-surface-container-low rounded-full overflow-hidden">
                                <div class="bg-primary h-full w-[18%]"></div>
                            </div>
                        </div>
                        <p class="text-[12px] text-on-surface-variant font-medium">Within healthy threshold</p>
                    </div>
                </div>
            </div>
            <!-- Main Dashboard Layout -->
            <div class="grid grid-cols-12 gap-6">
                <!-- Left Column: Approval Queue -->
                <div class="col-span-12 lg:col-span-8 space-y-6">
                    <div
                        class="bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant overflow-hidden">
                        <div
                            class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Approval Queue</h2>
                            <div class="flex gap-2">
                                <button
                                    class="p-2 text-on-surface-variant hover:bg-surface-container-highest rounded transition-colors">
                                    <span class="material-symbols-outlined">filter_list</span>
                                </button>
                                <button
                                    class="p-2 text-on-surface-variant hover:bg-surface-container-highest rounded transition-colors">
                                    <span class="material-symbols-outlined">sort</span>
                                </button>
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Staff
                                            Member</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">Leave
                                            Type</th>
                                        <th class="px-6 py-3 font-label-md text-label-md text-on-surface-variant">
                                            Duration</th>
                                        <th
                                            class="px-6 py-3 font-label-md text-label-md text-on-surface-variant text-center">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <!-- Row 1 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-primary-fixed flex items-center justify-center text-primary font-bold">
                                                    AJ</div>
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Dr. Alicia
                                                        Jones</p>
                                                    <p class="text-[12px] text-on-surface-variant">Chemistry Dept.</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-surface-container-high text-on-surface rounded text-[12px] font-medium border border-outline-variant">Study
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 12 - Oct 15</p>
                                            <p class="text-[12px] text-on-surface-variant">4 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openApprovalModal('Dr. Alicia Jones')" title="Approve">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity"
                                                    onclick="openRejectionModal('Dr. Alicia Jones')" title="Reject">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline"
                                                    title="View Details">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Row 2 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-10 w-10 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary font-bold">
                                                    MR</div>
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Mark
                                                        Richardson</p>
                                                    <p class="text-[12px] text-on-surface-variant">Lab Services</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-error-container text-on-error-container rounded text-[12px] font-medium border border-error/20">Sick
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 10 - Oct 11</p>
                                            <p class="text-[12px] text-on-surface-variant">2 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <!-- Row 3 -->
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img class="h-10 w-10 rounded-full object-cover"
                                                    data-alt="A smiling middle-aged professor with glasses, professional portrait, soft academic office background, high detail."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA5OQwfCRkjb5jI7JdS33pc1XzMt-0jE9lQaGhehItQ1JgbuvdTlrDKxtfmEz2uiJMYYbtgyW5bZ-dsAoscZSgtphsyirbNZS4SUhOsVI9tWfQMxmyL1zbol_EMnOdqPtxjkMAl2xKczRlf9EfYqzr7wwhDqUISRT4EIfNJl2UW_I_FNVryevv7-mp7Sd2DfI7eBlprHA5U0M8yzDKRALtNMaRNFrhBLXQ6NmIJ6-DLJ4dms_RFKOAncYtbZHWzHNcB66OnPNecFWs">
                                                <div>
                                                    <p class="font-label-md text-label-md text-on-surface">Prof. Sarah
                                                        Miller</p>
                                                    <p class="text-[12px] text-on-surface-variant">Biology Dept.</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2 py-1 bg-tertiary-fixed text-on-tertiary-fixed rounded text-[12px] font-medium border border-tertiary/20">Annual
                                                Leave</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-body-sm font-medium">Oct 15 - Oct 25</p>
                                            <p class="text-[12px] text-on-surface-variant">10 Days</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center gap-2">
                                                <button
                                                    class="p-2 bg-primary-container text-on-primary-container rounded-lg hover:opacity-80 transition-opacity">
                                                    <span class="material-symbols-outlined">check</span>
                                                </button>
                                                <button
                                                    class="p-2 bg-error-container text-on-error-container rounded-lg hover:opacity-80 transition-opacity">
                                                    <span class="material-symbols-outlined">close</span>
                                                </button>
                                                <button
                                                    class="p-2 hover:bg-surface-container-highest rounded-lg transition-colors text-outline">
                                                    <span class="material-symbols-outlined">visibility</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="px-6 py-4 border-t border-outline-variant flex items-center justify-between">
                            <span class="text-label-sm text-on-surface-variant">Showing 3 of 12 requests</span>
                            <div class="flex gap-2">
                                <button
                                    class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-label-sm">Previous</button>
                                <button
                                    class="px-3 py-1 border border-outline-variant rounded hover:bg-surface-container-low transition-colors text-label-sm">Next</button>
                            </div>
                        </div>
                    </div>
                    <!-- Department Interaction Card -->
                    <div
                        class="bg-primary text-on-primary p-8 rounded-xl card-shadow flex items-center justify-between relative overflow-hidden">
                        <div class="z-10 relative">
                            <h2 class="text-headline-md font-bold mb-2">Operational Note</h2>
                            <p class="text-body-md opacity-90 max-w-md">Upcoming University Convocation on Oct 20th.
                                Please minimize leave approvals for the administrative team during this week.</p>
                        </div>
                        <span class="material-symbols-outlined text-[120px] opacity-10 absolute -right-4 -bottom-4"
                            style="font-variation-settings: 'FILL' 1;">campaign</span>
                        <button
                            class="z-10 px-6 py-3 bg-on-primary text-primary font-bold rounded-lg hover:bg-opacity-90 transition-all">Update
                            Notice</button>
                    </div>
                </div>
                <!-- Right Column: Capacity Overview -->
                <div class="col-span-12 lg:col-span-4 space-y-6">
                    <div class="bg-surface-container-lowest p-6 rounded-xl card-shadow border border-outline-variant">
                        <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Team Capacity</h2>
                        <p class="text-label-sm text-on-surface-variant mb-6 uppercase tracking-wider">Current Schedule
                            - Oct 2023</p>
                        <div class="space-y-4">
                            <!-- Capacity Bar -->
                            <div class="space-y-2">
                                <div class="flex justify-between text-body-sm">
                                    <span class="">Mon, Oct 10</span>
                                    <span class="font-bold text-secondary">82% Capacity</span>
                                </div>
                                <div class="h-4 w-full bg-surface-container-low rounded-full overflow-hidden flex">
                                    <div class="bg-primary h-full w-[82%]"></div>
                                    <div class="bg-secondary/20 h-full w-[18%]"></div>
                                </div>
                                <div class="flex flex-wrap gap-2 pt-1">
                                    <div class="flex items-center gap-1">
                                        <div class="w-2 h-2 rounded-full bg-primary"></div>
                                        <span class="text-[10px] text-on-surface-variant">Active (37)</span>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <div class="w-2 h-2 rounded-full bg-secondary/40"></div>
                                        <span class="text-[10px] text-on-surface-variant">On Leave (8)</span>
                                    </div>
                                </div>
                            </div>
                            <hr class="border-outline-variant">
                            <!-- Mini Calendar Widget -->
                            <div class="pt-2">
                                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                                    <span class="text-[10px] font-bold text-outline uppercase">S</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">M</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">T</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">W</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">T</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">F</span>
                                    <span class="text-[10px] font-bold text-outline uppercase">S</span>
                                </div>
                                <div class="grid grid-cols-7 gap-2">
                                    <!-- Mock calendar days -->
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        1</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        2</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        3</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        4</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        5</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        6</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        7</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        8</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded text-body-sm text-outline">
                                        9</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-primary text-on-primary font-bold">
                                        10</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        11</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        12</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        13</div>
                                    <div
                                        class="aspect-square flex items-center justify-center rounded bg-secondary-fixed text-on-secondary-fixed">
                                        14</div>
                                    <div class="aspect-square flex items-center justify-center rounded text-body-sm">15
                                    </div>
                                    <div class="aspect-square flex items-center justify-center rounded text-body-sm">16
                                    </div>
                                </div>
                            </div>
                            <hr class="border-outline-variant">
                            <!-- Staff On Leave List -->
                            <div class="pt-2">
                                <h4 class="text-label-md font-bold mb-3 text-primary">On Leave Today</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="h-6 w-6 rounded-full bg-outline-variant text-[10px] flex items-center justify-center">
                                                TB</div>
                                            <span class="text-body-sm">Thomas Brown</span>
                                        </div>
                                        <span
                                            class="text-[10px] text-secondary font-bold px-2 py-0.5 bg-secondary-fixed rounded">SICK</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <div
                                                class="h-6 w-6 rounded-full bg-outline-variant text-[10px] flex items-center justify-center">
                                                KL</div>
                                            <span class="text-body-sm">Karen Lee</span>
                                        </div>
                                        <span
                                            class="text-[10px] text-tertiary font-bold px-2 py-0.5 bg-tertiary-fixed rounded">ANNUAL</span>
                                    </div>
                                    <button
                                        class="w-full py-2 text-primary font-label-md text-label-md hover:underline decoration-2">View
                                        Full Roster</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Support -->
                    <div class="bg-surface-container-low p-6 rounded-xl border border-dashed border-outline">
                        <h4 class="text-label-md font-bold text-on-surface mb-2">Need HR Assistance?</h4>
                        <p class="text-body-sm text-on-surface-variant mb-4">Contact your department HR partner for
                            complex leave policy questions.</p>
                        <a class="flex items-center gap-2 text-primary font-bold text-label-md" href="#">
                            <span class="material-symbols-outlined text-[18px]">mail</span>
                            Email HR Partner
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!-- Approval/Rejection Modals (Logic Handled via micro-interactions) -->
    <div class="fixed inset-0 bg-black/40 z-[100] hidden items-center justify-center backdrop-blur-sm transition-all"
        id="modal-overlay">
        <div class="bg-surface-container-lowest w-full max-w-lg rounded-xl card-shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-outline-variant bg-primary text-on-primary" id="modal-header">
                <h3 class="font-headline-sm text-headline-sm" id="modal-title">Approve Request</h3>
            </div>
            <div class="p-6">
                <p class="text-body-md text-on-surface-variant mb-4" id="modal-desc">Provide comments for
                    <strong><span id="staff-name-placeholder"></span></strong>'s leave request.</p>
                <textarea
                    class="w-full rounded-lg border-outline-variant focus:ring-primary focus:border-primary min-h-[120px] text-body-sm"
                    id="modal-comment" placeholder="Optional comments or reason for decision..."></textarea>
                <div class="mt-6 flex justify-end gap-3">
                    <button
                        class="px-4 py-2 text-on-surface-variant font-label-md hover:bg-surface-container-low rounded-lg transition-colors"
                        onclick="closeModal()">Cancel</button>
                    <button
                        class="px-6 py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity"
                        id="modal-action-btn">Confirm Action</button>
                </div>
            </div>
        </div>
    </div>
    <script>
        const modalOverlay = document.getElementById('modal-overlay');
        const modalTitle = document.getElementById('modal-title');
        const modalHeader = document.getElementById('modal-header');
        const modalActionBtn = document.getElementById('modal-action-btn');
        const staffPlaceholder = document.getElementById('staff-name-placeholder');

        function openApprovalModal(name) {
            staffPlaceholder.innerText = name;
            modalTitle.innerText = "Approve Request";
            modalHeader.className = "px-6 py-4 border-b border-outline-variant bg-primary text-on-primary";
            modalActionBtn.innerText = "Approve Leave";
            modalActionBtn.className =
                "px-6 py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity";
            modalOverlay.style.display = 'flex';
        }

        function openRejectionModal(name) {
            staffPlaceholder.innerText = name;
            modalTitle.innerText = "Reject Request";
            modalHeader.className = "px-6 py-4 border-b border-outline-variant bg-error text-on-error";
            modalActionBtn.innerText = "Reject Leave";
            modalActionBtn.className =
                "px-6 py-2 bg-error text-on-error font-label-md rounded-lg hover:opacity-90 transition-opacity";
            modalOverlay.style.display = 'flex';
        }

        function closeModal() {
            modalOverlay.style.display = 'none';
        }

        // Close modal on clicking outside
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) closeModal();
        });

        // Atmospheric Micro-interaction for hover effects on rows
        document.querySelectorAll('tr').forEach(row => {
            row.addEventListener('mouseenter', () => {
                row.style.transform = 'translateX(4px)';
                row.style.transition = 'transform 0.2s ease-out';
            });
            row.addEventListener('mouseleave', () => {
                row.style.transform = 'translateX(0)';
            });
        });
    </script>

</body>

</html>
