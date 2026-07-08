<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Formal Study Leave Application - Phase 2</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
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
                        "inverse-on-surface": "#eff1f3",
                        "secondary": "#b6171e",
                        "surface-bright": "#f8f9fb",
                        "on-secondary-fixed-variant": "#930010",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-fixed-variant": "#544600",
                        "tertiary": "#705d00",
                        "on-secondary": "#ffffff",
                        "surface": "#f8f9fb",
                        "error-container": "#ffdad6",
                        "inverse-surface": "#2d3133",
                        "surface-container-high": "#e6e8ea",
                        "on-primary": "#ffffff",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a",
                        "outline": "#767683",
                        "on-tertiary-container": "#4c3e00",
                        "secondary-fixed-dim": "#ffb3ac",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container": "#eceef0",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline-variant": "#c6c5d4",
                        "on-secondary-container": "#fffbff",
                        "primary": "#000666",
                        "inverse-primary": "#bdc2ff",
                        "on-tertiary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "tertiary-fixed": "#ffe170",
                        "primary-fixed": "#e0e0ff",
                        "surface-tint": "#4c56af",
                        "surface-dim": "#d8dadc",
                        "on-surface-variant": "#454652",
                        "background": "#f8f9fb",
                        "on-primary-container": "#8690ee",
                        "secondary-fixed": "#ffdad6",
                        "secondary-container": "#da3433",
                        "on-tertiary-fixed": "#221b00",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container-lowest": "#ffffff",
                        "surface-container-low": "#f2f4f6",
                        "on-background": "#191c1e",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed": "#410003",
                        "tertiary-container": "#c9a800",
                        "primary-container": "#1a237e",
                        "on-surface": "#191c1e"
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
                        "margin-desktop": "32px",
                        "margin-mobile": "16px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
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
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .active-step {
            @apply border-primary text-primary;
        }

        .pending-step {
            @apply border-outline-variant text-on-surface-variant;
        }

        .glass-header {
            backdrop-filter: blur(8px);
            background: rgba(248, 249, 251, 0.8);
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen flex">
    <!-- SideNavBar (from JSON) -->
    <aside
        class="fixed left-0 top-0 h-full w-64 bg-surface-container-low border-r border-outline-variant flex flex-col py-6 z-20">
        <div class="px-6 mb-10 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary rounded flex items-center justify-center text-on-primary">
                <span class="material-symbols-outlined" data-icon="school">school</span>
            </div>
            <div>
                <h1 class="text-headline-sm font-headline-sm font-bold text-primary">Academic Leave</h1>
                <p class="text-label-sm font-label-sm text-on-surface-variant">Institutional Portal</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="dashboard">dashboard</span>
                <span class="text-label-md font-label-md">Dashboard</span>
            </a>
            <a class="flex items-center px-6 py-3 text-primary font-bold border-r-4 border-primary bg-primary-fixed-dim/10 transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="description">description</span>
                <span class="text-label-md font-label-md">Applications</span>
            </a>
            <a class="flex items-center px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="fact_check">fact_check</span>
                <span class="text-label-md font-label-md">Approvals</span>
            </a>
            <a class="flex items-center px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="school">school</span>
                <span class="text-label-md font-label-md">Training Hub</span>
            </a>
            <a class="flex items-center px-6 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="assessment">assessment</span>
                <span class="text-label-md font-label-md">Reports</span>
            </a>
        </nav>
        <div class="mt-auto px-6 space-y-1">
            <a class="flex items-center py-2 text-on-surface-variant hover:text-primary transition-colors"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="settings">settings</span>
                <span class="text-label-md font-label-md">Settings</span>
            </a>
            <a class="flex items-center py-2 text-on-surface-variant hover:text-primary transition-colors"
                href="#">
                <span class="material-symbols-outlined mr-3" data-icon="contact_support">contact_support</span>
                <span class="text-label-md font-label-md">Support</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="flex-1 ml-64 min-w-0">
        <!-- TopNavBar (from JSON) -->
        <header
            class="sticky top-0 z-10 glass-header border-b border-outline-variant h-16 flex justify-between items-center px-margin-desktop">
            <div class="flex items-center gap-4">
                <span class="text-headline-sm font-headline-sm font-bold text-primary">Academic Leave Portal</span>
                <div class="h-6 w-px bg-outline-variant"></div>
                <nav class="flex gap-6">
                    <a class="text-label-md font-label-md text-primary font-bold border-b-2 border-primary py-5"
                        href="#">Apply</a>
                    <a class="text-label-md font-label-md text-on-surface-variant hover:text-primary transition-colors py-5"
                        href="#">Track Status</a>
                </nav>
            </div>
            <div class="flex items-center gap-4">
                <div class="relative w-64">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant"
                        data-icon="search">search</span>
                    <input
                        class="w-full bg-surface-container-low border-none rounded-lg pl-10 pr-4 py-2 text-body-sm focus:ring-2 focus:ring-primary"
                        placeholder="Search application..." type="text" />
                </div>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-colors text-on-surface-variant">
                    <span class="material-symbols-outlined" data-icon="notifications">notifications</span>
                </button>
                <button
                    class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-surface-container-high transition-colors text-on-surface-variant">
                    <span class="material-symbols-outlined" data-icon="help">help</span>
                </button>
                <div class="w-10 h-10 rounded-full bg-surface-variant overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover"
                        data-alt="A professional headshot of a university faculty member, medium close-up, neutral background, soft studio lighting, high resolution, corporate style, maintaining a serious and formal academic atmosphere with deep blue and soft grey tones."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCEG_J84dARV76Une_JN_RNxHjJb89C4Wkw1r22RTZz8xq25GHvy4mGRAn6Kbtif8f4uOUapx5jV4lYhQavy0ycZHfwcK0Z5Qappb13QskQIIgiMqN7css-7LcZuhCK1_yMbcm7OPDoLS5ognN3cWxFtFlOWzk871NN5sfu0iLUb2lbeVJE8zMz8zO9DYz3PMGJTtuUG_OtSt1qpFrzNGC1Dh8TZgmm90UriN0Y5UqOz7IAGzX0Y6IrFwZCnfm8Wm4Tgw9qEU8TAH0" />
                </div>
            </div>
        </header>
        <div class="max-w-[1100px] mx-auto py-10 px-margin-desktop">
            <!-- Page Header -->
            <div class="mb-10">
                <div class="flex items-center gap-2 text-on-surface-variant mb-2">
                    <span class="text-label-sm font-label-sm uppercase tracking-widest">Phase 2</span>
                    <span class="material-symbols-outlined text-[14px]" data-icon="chevron_right">chevron_right</span>
                    <span class="text-label-sm font-label-sm text-primary font-bold">Formal Application</span>
                </div>
                <h2 class="text-headline-lg font-headline-lg text-primary mb-2">Study Leave Application</h2>
                <p class="text-body-lg text-on-surface-variant max-w-2xl">This formal phase requires comprehensive
                    documentation following your initial selection. Please ensure all institutional bonding requirements
                    are reviewed.</p>
            </div>
            <!-- Progress Tracker -->
            <div class="mb-12 bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant">
                <div class="flex items-center justify-between relative">
                    <!-- Progress Line -->
                    <div class="absolute top-5 left-0 w-full h-[2px] bg-outline-variant z-0"></div>
                    <div class="absolute top-5 left-0 w-1/4 h-[2px] bg-primary z-0 transition-all duration-500"></div>
                    <!-- Steps -->
                    <div class="relative z-1 flex flex-col items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold shadow-lg ring-4 ring-surface-container-lowest">
                            <span class="material-symbols-outlined" data-icon="check"
                                style="font-variation-settings: 'FILL' 1;">check</span>
                        </div>
                        <span class="text-label-md font-label-md text-primary">Applied</span>
                    </div>
                    <div class="relative z-1 flex flex-col items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-lowest border-2 border-primary text-primary flex items-center justify-center font-bold ring-4 ring-surface-container-lowest">
                            2
                        </div>
                        <span class="text-label-md font-label-md text-primary">HOD</span>
                    </div>
                    <div class="relative z-1 flex flex-col items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-lowest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-surface-container-lowest">
                            3
                        </div>
                        <span class="text-label-md font-label-md text-on-surface-variant">Dean</span>
                    </div>
                    <div class="relative z-1 flex flex-col items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-lowest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-surface-container-lowest">
                            4
                        </div>
                        <span class="text-label-md font-label-md text-on-surface-variant text-center">Provost</span>
                    </div>
                    <div class="relative z-1 flex flex-col items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-lowest border-2 border-outline-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-surface-container-lowest">
                            5
                        </div>
                        <span class="text-label-md font-label-md text-on-surface-variant text-center">Training</span>
                    </div>
                </div>
            </div>
            <form class="space-y-8">
                <!-- Course Details Card -->
                <section class="bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 border-b border-outline-variant pb-4 mb-6">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="auto_stories">auto_stories</span>
                        <h3 class="text-headline-sm font-headline-sm text-primary">Course Details</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-label-md font-label-md text-on-surface-variant">University /
                                Institution</label>
                            <input
                                class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                type="text" value="Oxford University, UK" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md font-label-md text-on-surface-variant">Course Title</label>
                            <input
                                class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                placeholder="e.g. PhD in Advanced Particle Physics" type="text" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md font-label-md text-on-surface-variant">Start Date</label>
                            <input
                                class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                type="date" />
                        </div>
                        <div class="space-y-2">
                            <label class="text-label-md font-label-md text-on-surface-variant">Anticipated
                                Completion</label>
                            <input
                                class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                type="date" />
                        </div>
                    </div>
                </section>
                <!-- Financial Implications Card -->
                <section class="bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 border-b border-outline-variant pb-4 mb-6">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="account_balance_wallet">account_balance_wallet</span>
                        <h3 class="text-headline-sm font-headline-sm text-primary">Financial Implications</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Total Tuition
                                    Fees</label>
                                <div class="relative">
                                    <span
                                        class="absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">$</span>
                                    <input
                                        class="w-full border-outline-variant rounded-lg p-3 pl-8 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                        placeholder="0.00" type="number" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Requested
                                    Subsidy</label>
                                <select
                                    class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all">
                                    <option>Full Funding (100%)</option>
                                    <option>Partial Funding (50%)</option>
                                    <option>Sabbatical Salary Only</option>
                                    <option>Self-Funded</option>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="text-label-md font-label-md text-on-surface-variant">Funding Source (If
                                    Partial)</label>
                                <input
                                    class="w-full border-outline-variant rounded-lg p-3 text-body-md focus:border-primary focus:ring-1 focus:ring-primary transition-all"
                                    placeholder="e.g. Fulbright Grant" type="text" />
                            </div>
                        </div>
                        <div class="p-4 bg-surface-container-low rounded-lg border border-primary/20">
                            <div class="flex gap-4">
                                <span class="material-symbols-outlined text-primary" data-icon="info">info</span>
                                <p class="text-body-sm text-on-surface-variant">Financial requests must be accompanied
                                    by an official fee schedule from the host institution and proof of any third-party
                                    scholarships.</p>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Document Upload Area - Bento Grid Style -->
                <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div
                        class="lg:col-span-2 bg-surface-container-lowest p-8 rounded-xl shadow-sm border border-outline-variant">
                        <div class="flex items-center gap-3 border-b border-outline-variant pb-4 mb-6">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="cloud_upload">cloud_upload</span>
                            <h3 class="text-headline-sm font-headline-sm text-primary">Document Repository</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Admission Letter -->
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-6 hover:border-primary hover:bg-primary/5 transition-all cursor-pointer group">
                                <div class="flex flex-col items-center text-center">
                                    <span
                                        class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary mb-3"
                                        data-icon="upload_file">upload_file</span>
                                    <h4 class="text-label-md font-label-md text-on-surface mb-1">Letter of Admission
                                    </h4>
                                    <p class="text-body-sm text-on-surface-variant">PDF, JPG up to 10MB</p>
                                </div>
                            </div>
                            <!-- Study Plan -->
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-6 hover:border-primary hover:bg-primary/5 transition-all cursor-pointer group">
                                <div class="flex flex-col items-center text-center">
                                    <span
                                        class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary mb-3"
                                        data-icon="article">article</span>
                                    <h4 class="text-label-md font-label-md text-on-surface mb-1">Detailed Study Plan
                                    </h4>
                                    <p class="text-body-sm text-on-surface-variant">Timeline &amp; expected outcomes
                                    </p>
                                </div>
                            </div>
                            <!-- Funding Proof -->
                            <div
                                class="md:col-span-2 border-2 border-dashed border-outline-variant rounded-xl p-6 hover:border-primary hover:bg-primary/5 transition-all cursor-pointer group">
                                <div class="flex flex-col items-center text-center">
                                    <span
                                        class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary mb-3"
                                        data-icon="receipt_long">receipt_long</span>
                                    <h4 class="text-label-md font-label-md text-on-surface mb-1">Funding Proof /
                                        Scholarship Letter</h4>
                                    <p class="text-body-sm text-on-surface-variant">Submit official financial guarantee
                                        documents</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Bonding Agreement (Side Card) -->
                    <div class="bg-primary text-on-primary p-8 rounded-xl shadow-lg flex flex-col">
                        <div class="flex items-center gap-3 border-b border-on-primary/20 pb-4 mb-6">
                            <span class="material-symbols-outlined" data-icon="gavel"
                                style="font-variation-settings: 'FILL' 1;">gavel</span>
                            <h3 class="text-headline-sm font-headline-sm">Bonding Agreement</h3>
                        </div>
                        <p class="text-body-sm mb-6 opacity-90 leading-relaxed">
                            Upon completion of the study leave, the applicant is contractually obligated to serve the
                            university for a period of <span class="font-bold underline">two (2) years</span> for every
                            one year of leave granted.
                        </p>
                        <div class="space-y-4 mt-auto">
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input class="mt-1 rounded border-on-primary text-secondary focus:ring-secondary"
                                    type="checkbox" />
                                <span
                                    class="text-label-sm font-label-sm opacity-80 group-hover:opacity-100 transition-opacity">I
                                    accept the institutional bonding terms.</span>
                            </label>
                            <label class="flex items-start gap-3 cursor-pointer group">
                                <input class="mt-1 rounded border-on-primary text-secondary focus:ring-secondary"
                                    type="checkbox" />
                                <span
                                    class="text-label-sm font-label-sm opacity-80 group-hover:opacity-100 transition-opacity">I
                                    declare that all submitted information is accurate.</span>
                            </label>
                        </div>
                    </div>
                </section>
                <!-- Footer Actions -->
                <div class="flex items-center justify-between pt-6 border-t border-outline-variant">
                    <button
                        class="flex items-center gap-2 px-6 py-3 text-primary font-bold hover:bg-surface-container-high rounded-lg transition-all"
                        type="button">
                        <span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
                        Save as Draft
                    </button>
                    <button
                        class="bg-primary text-on-primary px-10 py-4 rounded-lg font-bold shadow-md hover:bg-primary-container transition-all flex items-center gap-3"
                        type="submit">
                        Submit Formal Application
                        <span class="material-symbols-outlined" data-icon="send">send</span>
                    </button>
                </div>
            </form>
        </div>
        <!-- System Footer -->
        <footer class="mt-20 border-t border-outline-variant py-8 px-margin-desktop text-on-surface-variant">
            <div class="flex justify-between items-center max-w-[1100px] mx-auto">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary"
                        data-icon="verified_user">verified_user</span>
                    <span class="text-label-sm font-label-sm">Secured Academic Leave Portal v2.4.0</span>
                </div>
                <div class="flex gap-6">
                    <a class="text-label-sm font-label-sm hover:text-primary" href="#">Policy Handbook</a>
                    <a class="text-label-sm font-label-sm hover:text-primary" href="#">Privacy Statement</a>
                    <a class="text-label-sm font-label-sm hover:text-primary" href="#">Contact HR</a>
                </div>
            </div>
        </footer>
    </main>
    <!-- Side Feedback/Status Tab -->
    <div
        class="fixed right-0 top-1/2 -translate-y-1/2 bg-surface-container-lowest border border-outline-variant border-r-0 rounded-l-xl p-4 shadow-xl z-20 space-y-4">
        <div class="flex flex-col items-center gap-2 text-primary">
            <span class="material-symbols-outlined" data-icon="history">history</span>
            <span class="text-[10px] font-bold uppercase rotate-90 my-4">Timeline</span>
        </div>
        <div class="h-px w-full bg-outline-variant"></div>
        <button
            class="flex flex-col items-center gap-1 text-on-surface-variant hover:text-secondary transition-colors">
            <span class="material-symbols-outlined" data-icon="priority_high">priority_high</span>
        </button>
    </div>
    <script>
        // Simple Micro-interactions
        document.querySelectorAll('input, select').forEach(element => {
            element.addEventListener('focus', () => {
                element.closest('.bg-surface-container-lowest')?.classList.add('ring-1', 'ring-primary/10');
            });
            element.addEventListener('blur', () => {
                element.closest('.bg-surface-container-lowest')?.classList.remove('ring-1',
                    'ring-primary/10');
            });
        });

        // Form submission prevention for demo
        document.querySelector('form').addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Formal Application submitted successfully to the Head of Department (HOD) for review.');
        });
    </script>
</body>

</html>
