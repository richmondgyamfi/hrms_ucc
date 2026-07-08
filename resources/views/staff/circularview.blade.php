<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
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
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 48;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Scrollbar for better institutional look */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #767683;
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-bright": "#f8f9fb",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-primary-fixed": "#000767",
                        "tertiary-fixed": "#ffe170",
                        "on-surface": "#191c1e",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-container": "#c9a800",
                        "surface-tint": "#4c56af",
                        "primary-fixed-dim": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-container": "#da3433",
                        "on-error-container": "#93000a",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline": "#767683",
                        "surface-container-high": "#e6e8ea",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-surface": "#2d3133",
                        "inverse-primary": "#bdc2ff",
                        "on-primary-container": "#8690ee",
                        "on-tertiary-container": "#4c3e00",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "surface-dim": "#d8dadc",
                        "primary-fixed": "#e0e0ff",
                        "background": "#f8f9fb",
                        "surface": "#f8f9fb",
                        "primary-container": "#1a237e",
                        "on-primary-fixed-variant": "#343d96",
                        "on-primary": "#ffffff",
                        "primary": "#000666",
                        "secondary-fixed": "#ffdad6",
                        "surface-container": "#eceef0",
                        "on-background": "#191c1e",
                        "on-surface-variant": "#454652",
                        "secondary": "#b6171e",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "tertiary": "#705d00",
                        "on-secondary": "#ffffff",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "outline-variant": "#c6c5d4",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "surface-variant": "#e0e3e5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1440px",
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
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
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-surface-bright text-on-surface">
    <!-- TopNavBar -->
    <header
        class="bg-surface-bright dark:bg-surface-dim border-b border-outline-variant dark:border-outline fixed top-0 left-0 w-full h-20 z-50">
        <div class="flex justify-between items-center w-full px-margin-desktop h-20">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCTybynKP_Un06Kczrxnh1RqzRGUWQozbuefJnq1SLdACit0ak3juN8sBX8FCMC87YNUs2nO-Sp3ThsbZ4zcj-dAs_OUgMVtYZzfJS6GNXhJhBVoEnwJRytdBiRN7iYHbDCgQGp5OHYOjZgozWn_d6N2KuXog6k3SxEEOMtflGDM3_nulBO1dYElNbic9wzZLUiwRdXTBqH1fzQCeGlZITZ8gEQdHVrR5S9yj8J9Dyij88rbu7AFEp23bDBr0yu7SAhYoqtkuY17N0" />
                <span class="font-headline-md text-headline-md text-primary dark:text-inverse-primary">Admin
                    Portal</span>
            </div>
            <div class="hidden md:flex flex-1 max-w-md mx-8">
                <div class="relative w-full">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                    <input
                        class="w-full bg-surface-container border-none rounded-xl py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary text-body-md"
                        placeholder="Search records or circulars..." type="text" />
                </div>
            </div>
            <div class="flex items-center gap-6">
                <nav class="hidden lg:flex items-center gap-8">
                    <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container dark:hover:bg-inverse-surface transition-colors duration-200 ease-in-out px-2 py-1 rounded"
                        href="#">Dashboard</a>
                    <a class="text-primary dark:text-inverse-primary font-bold border-b-2 border-primary dark:border-inverse-primary transition-colors duration-200 ease-in-out px-2 py-1"
                        href="#">Circulars</a>
                    <a class="text-on-surface-variant dark:text-surface-variant hover:bg-surface-container dark:hover:bg-inverse-surface transition-colors duration-200 ease-in-out px-2 py-1 rounded"
                        href="#">Staff Records</a>
                </nav>
                <div class="flex items-center gap-3 ml-4">
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container p-2 rounded-full transition-colors duration-200">notifications</button>
                    <button
                        class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container p-2 rounded-full transition-colors duration-200">account_circle</button>
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar (Suppressed on detail view as per rules for sub-page/back action focus, but keeping structure for layout context) -->
    <aside
        class="hidden xl:flex flex-col fixed left-0 top-20 h-[calc(100vh-80px)] p-base w-64 border-r border-outline-variant bg-surface-container-low dark:bg-surface-container-highest">
        <div class="flex flex-col gap-2 mt-4">
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high rounded-xl transition-all"
                href="#">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high rounded-xl transition-all"
                href="#">
                <span class="material-symbols-outlined">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </a>
            <a class="flex items-center gap-3 bg-primary-container text-on-primary-container dark:bg-primary dark:text-on-primary rounded-xl px-4 py-3 shadow-sm transition-all"
                href="#">
                <span class="material-symbols-outlined">campaign</span>
                <span class="font-label-md text-label-md">Circulars</span>
            </a>
            <a class="flex items-center gap-3 text-on-surface-variant dark:text-surface-variant px-4 py-3 hover:bg-surface-container-high rounded-xl transition-all"
                href="#">
                <span class="material-symbols-outlined">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Canvas -->
    <main class="pt-24 pb-12 px-margin-mobile md:px-margin-desktop xl:ml-64 max-w-max-width">
        <div class="max-w-5xl mx-auto">
            <!-- Breadcrumbs & Actions -->
            <div class="flex justify-between items-center mb-8">
                <button
                    class="flex items-center gap-2 text-primary hover:bg-primary-container/10 px-3 py-1.5 rounded-lg transition-colors font-medium"
                    onclick="window.history.back()">
                    <span class="material-symbols-outlined text-base">arrow_back</span>
                    <span>Back to Circulars</span>
                </button>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 bg-primary text-on-primary px-6 py-2.5 rounded-xl font-medium shadow-md hover:opacity-90 active:scale-95 transition-all">
                        <span class="material-symbols-outlined">download</span>
                        <span>Download PDF</span>
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                <!-- Main Circular Content -->
                <div class="lg:col-span-8 space-y-gutter">
                    <!-- Circular Card -->
                    <article
                        class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.08)] border border-outline-variant/30 overflow-hidden">
                        <!-- Success Banner / Read Tracking -->
                        <div class="bg-primary/5 border-b border-primary/10 px-8 py-3 flex items-center justify-between"
                            id="readBanner">
                            <div class="flex items-center gap-2 text-primary font-medium text-body-sm">
                                <span class="material-symbols-outlined text-base"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                <span>You marked this circular as read on Oct 24, 2023.</span>
                            </div>
                            <span class="text-label-sm text-on-surface-variant/70">ID: #UC-2023-094</span>
                        </div>
                        <div class="p-8 md:p-12">
                            <!-- Header -->
                            <header class="mb-10">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span
                                        class="bg-secondary-container text-on-secondary-container px-3 py-1 rounded-full text-label-sm uppercase tracking-wider">Policy
                                        Update</span>
                                    <span class="text-outline text-label-md">•</span>
                                    <span
                                        class="text-on-surface-variant font-label-md text-label-md uppercase tracking-tight">Academic
                                        Affairs Unit</span>
                                </div>
                                <h1 class="font-headline-lg text-headline-lg text-primary leading-tight mb-4">
                                    Implementation of Revised Faculty Research Grant Allocation Policy for 2024</h1>
                                <div
                                    class="flex items-center gap-6 text-on-surface-variant/80 border-t border-outline-variant pt-6">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg">calendar_today</span>
                                        <span class="text-body-sm">Issued: Oct 20, 2023</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg">person</span>
                                        <span class="text-body-sm">By: Prof. Isaac Mensah</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-lg">visibility</span>
                                        <span class="text-body-sm">1.2k Views</span>
                                    </div>
                                </div>
                            </header>
                            <!-- Body Content -->
                            <div class="prose max-w-none text-on-surface space-y-6 text-body-md leading-relaxed">
                                <p class="font-semibold text-body-lg">To: All Faculty Members, Heads of Department, and
                                    Administrative Staff,</p>
                                <p>Following the recent Senate deliberations held on October 15, 2023, the University
                                    Council has approved the immediate restructuring of the research grant allocation
                                    framework. This revision aims to align our institutional funding with the National
                                    Research Framework (NRF) and prioritize inter-disciplinary collaborative projects.
                                </p>
                                <div class="relative rounded-xl overflow-hidden my-10 aspect-video group">
                                    <img alt="Senate Meeting Room"
                                        class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                        data-alt="A professional university boardroom setting with large mahogany tables, crystal carafes of water, and high-tech digital screens. The lighting is bright and institutional with a modern academic feel, reflecting the primary navy and gold color palette of the university. The atmosphere is serious, authoritative, and perfectly aligned with the corporate academic branding."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBk9HR3AfQLD1FZ6VX0aDxDo-gM7t2nXyA5uCbi2ZqWHCHzWpHhObTRW2DMyhiAgWGBF7k4CdXxwq8GHtMbxbRUBXpzJrtPi1NWkpjxV3LB0ZaoTDljkpY9nnm2FFcxCsP87Gm7sHqEDz7cSiugFSlSOT4bz4oPtAVkd4z-6u69jZjxhaGXe22yOPcN2VVB2zoRHRfxFTpC-Qi2qLON0jCNh8gyItdkjL_9F9Ctmfz_PODZqDPv6TsZd4b1kWzSzOr6a-eCldOf6ko" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-primary/60 to-transparent"></div>
                                    <div class="absolute bottom-4 left-6 text-on-primary">
                                        <p class="text-label-sm font-medium opacity-90">Archive: October 2023 Senate
                                            Deliberation Session</p>
                                    </div>
                                </div>
                                <h3 class="text-headline-sm text-primary">Key Policy Changes</h3>
                                <ul class="list-disc pl-6 space-y-3 marker:text-primary">
                                    <li><span class="font-semibold">Increased Cap:</span> Individual research grants
                                        have seen a 15% increase in base allocation for STEM disciplines.</li>
                                    <li><span class="font-semibold">Collaborative Bonus:</span> Projects involving more
                                        than three departments are eligible for a 20% "Strategic Synergy" bonus.</li>
                                    <li><span class="font-semibold">Submission Portal:</span> All applications must now
                                        be submitted via the <span
                                            class="text-primary underline cursor-pointer">Research Management
                                            Portal</span>.</li>
                                    <li><span class="font-semibold">Compliance:</span> New reporting requirements
                                        include bi-annual ethics review certifications.</li>
                                </ul>
                                <p>The full implementation of these guidelines will commence on January 1, 2024. Faculty
                                    members currently holding active grants will not be affected until their current
                                    project cycle concludes. We encourage all interested parties to attend the
                                    orientation webinar scheduled for November 12.</p>
                                <div class="bg-surface-container p-6 rounded-xl border-l-4 border-primary mt-8">
                                    <p class="italic text-on-surface-variant font-medium">"This policy represents a
                                        significant step towards our goal of becoming a premier research-intensive
                                        institution within the sub-region. Your cooperation in this transition is highly
                                        appreciated."</p>
                                    <div class="mt-4 flex items-center gap-3">
                                        <div
                                            class="h-10 w-10 rounded-full bg-primary flex items-center justify-center text-on-primary text-headline-sm">
                                            IM</div>
                                        <div>
                                            <p class="font-bold text-body-sm leading-none">Prof. Isaac Mensah</p>
                                            <p class="text-label-sm text-on-surface-variant">Registrar, University of
                                                Cape Coast</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Footer / Attachments -->
                        <div class="bg-surface-container-low p-8 border-t border-outline-variant">
                            <h4 class="font-headline-sm text-headline-sm text-primary mb-6 flex items-center gap-2">
                                <span class="material-symbols-outlined">attachment</span>
                                Attachments &amp; Supplementary Documents
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div
                                    class="flex items-center justify-between p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/50 hover:border-primary transition-all cursor-pointer group">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="material-symbols-outlined text-secondary text-3xl">picture_as_pdf</span>
                                        <div>
                                            <p
                                                class="font-bold text-body-sm group-hover:text-primary transition-colors">
                                                Grant_Guidelines_v2.pdf</p>
                                            <p class="text-label-sm text-on-surface-variant">2.4 MB • PDF Document</p>
                                        </div>
                                    </div>
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">download</span>
                                </div>
                                <div
                                    class="flex items-center justify-between p-4 bg-surface-container-lowest rounded-xl border border-outline-variant/50 hover:border-primary transition-all cursor-pointer group">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="material-symbols-outlined text-blue-600 text-3xl">description</span>
                                        <div>
                                            <p
                                                class="font-bold text-body-sm group-hover:text-primary transition-colors">
                                                Allocation_Formula_Matrix.xlsx</p>
                                            <p class="text-label-sm text-on-surface-variant">1.1 MB • Spreadsheet</p>
                                        </div>
                                    </div>
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant group-hover:text-primary">download</span>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                <!-- Sidebar: Related Content -->
                <aside class="lg:col-span-4 space-y-gutter">
                    <!-- Search & Filter Card -->
                    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant/30">
                        <h4 class="font-label-md text-label-md text-primary uppercase tracking-widest mb-4">Circular
                            Navigator</h4>
                        <div class="space-y-4">
                            <button
                                class="w-full flex items-center justify-between px-4 py-3 bg-primary-container/10 border border-primary/20 rounded-xl text-primary font-medium hover:bg-primary-container/20 transition-all">
                                <span>Recent Announcements</span>
                                <span class="material-symbols-outlined">history</span>
                            </button>
                            <button
                                class="w-full flex items-center justify-between px-4 py-3 bg-surface-bright border border-outline-variant/50 rounded-xl text-on-surface-variant font-medium hover:border-primary transition-all">
                                <span>Archive (2022)</span>
                                <span class="material-symbols-outlined">folder_open</span>
                            </button>
                        </div>
                    </div>
                    <!-- Related Circulars -->
                    <div class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant/30">
                        <h4 class="font-label-md text-label-md text-primary uppercase tracking-widest mb-6">Related
                            Circulars</h4>
                        <div class="space-y-6">
                            <a class="block group" href="#">
                                <div class="flex gap-4">
                                    <div
                                        class="h-12 w-12 shrink-0 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                        <span class="material-symbols-outlined">description</span>
                                    </div>
                                    <div>
                                        <h5
                                            class="font-bold text-body-sm group-hover:text-primary transition-colors leading-tight mb-1">
                                            Updated Sabbatical Leave Eligibility Criteria</h5>
                                        <p class="text-label-sm text-on-surface-variant">Oct 12, 2023 • Admin</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-outline-variant/20"></div>
                            <a class="block group" href="#">
                                <div class="flex gap-4">
                                    <div
                                        class="h-12 w-12 shrink-0 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                        <span class="material-symbols-outlined">account_balance</span>
                                    </div>
                                    <div>
                                        <h5
                                            class="font-bold text-body-sm group-hover:text-primary transition-colors leading-tight mb-1">
                                            Annual Research Symposium Call for Papers</h5>
                                        <p class="text-label-sm text-on-surface-variant">Oct 05, 2023 • Research</p>
                                    </div>
                                </div>
                            </a>
                            <div class="border-t border-outline-variant/20"></div>
                            <a class="block group" href="#">
                                <div class="flex gap-4">
                                    <div
                                        class="h-12 w-12 shrink-0 rounded-lg bg-surface-container flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-on-primary transition-colors">
                                        <span class="material-symbols-outlined">payment</span>
                                    </div>
                                    <div>
                                        <h5
                                            class="font-bold text-body-sm group-hover:text-primary transition-colors leading-tight mb-1">
                                            Electronic Funds Transfer (EFT) Mandate</h5>
                                        <p class="text-label-sm text-on-surface-variant">Sep 28, 2023 • Finance</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <button
                            class="w-full mt-8 py-3 text-primary font-bold text-label-md border-t border-outline-variant/30 hover:text-on-primary-container transition-colors uppercase">View
                            All Circulars</button>
                    </div>
                    <!-- Quick Contact -->
                    <div class="bg-primary rounded-xl p-8 text-on-primary relative overflow-hidden group">
                        <div
                            class="absolute -right-8 -top-8 h-32 w-32 bg-white/10 rounded-full blur-2xl group-hover:bg-white/20 transition-all duration-700">
                        </div>
                        <h4 class="font-headline-sm text-headline-sm mb-2 relative z-10">Need Clarity?</h4>
                        <p class="text-body-sm opacity-90 mb-6 relative z-10">Contact the Registrar's Office for
                            detailed inquiries regarding this specific policy update.</p>
                        <button
                            class="w-full bg-white text-primary font-bold py-3 rounded-xl shadow-lg hover:bg-surface-bright transition-colors relative z-10">Contact
                            Office</button>
                    </div>
                </aside>
            </div>
        </div>
    </main>
    <script>
        // Micro-interaction for the read confirmation banner
        document.addEventListener('DOMContentLoaded', () => {
            const banner = document.getElementById('readBanner');
            // Simple entry animation
            banner.style.opacity = '0';
            banner.style.transform = 'translateY(-10px)';
            banner.style.transition = 'all 0.6s ease-out';

            setTimeout(() => {
                banner.style.opacity = '1';
                banner.style.transform = 'translateY(0)';
            }, 300);
        });

        // Hover effect for attachments
        const attachments = document.querySelectorAll('.attachment-item');
        attachments.forEach(item => {
            item.addEventListener('mouseenter', () => {
                item.style.transform = 'translateY(-2px)';
            });
            item.addEventListener('mouseleave', () => {
                item.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>

</html>
