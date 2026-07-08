<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Initiate Departmental Request | University Admin Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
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
        }

        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }

        body {
            font-family: 'Inter', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid #E0E4E8;
        }

        /* Custom subtle shadows from design system */
        .academic-shadow {
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.1);
        }
    </style>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-high": "#e6e8ea",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-on-surface": "#eff1f3",
                        "tertiary-container": "#c9a800",
                        "surface-dim": "#d8dadc",
                        "on-surface": "#191c1e",
                        "on-primary": "#ffffff",
                        "on-surface-variant": "#454652",
                        "on-error": "#ffffff",
                        "secondary-fixed": "#ffdad6",
                        "on-error-container": "#93000a",
                        "secondary-fixed-dim": "#ffb3ac",
                        "background": "#f8f9fb",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#767683",
                        "surface-tint": "#4c56af",
                        "on-secondary-fixed": "#410003",
                        "error-container": "#ffdad6",
                        "primary": "#000666",
                        "on-secondary-container": "#fffbff",
                        "surface-container-highest": "#e0e3e5",
                        "primary-fixed": "#e0e0ff",
                        "on-primary-container": "#8690ee",
                        "inverse-surface": "#2d3133",
                        "surface-container": "#eceef0",
                        "secondary-container": "#da3433",
                        "on-tertiary": "#ffffff",
                        "surface": "#f8f9fb",
                        "primary-fixed-dim": "#bdc2ff",
                        "outline-variant": "#c6c5d4",
                        "surface-container-low": "#f2f4f6",
                        "tertiary-fixed-dim": "#e9c400",
                        "tertiary": "#705d00",
                        "error": "#ba1a1a",
                        "surface-variant": "#e0e3e5",
                        "primary-container": "#1a237e",
                        "surface-bright": "#f8f9fb",
                        "on-secondary-fixed-variant": "#930010",
                        "on-background": "#191c1e",
                        "secondary": "#b6171e",
                        "on-tertiary-fixed": "#221b00",
                        "tertiary-fixed": "#ffe170",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-container": "#4c3e00",
                        "on-tertiary-fixed-variant": "#544600",
                        "inverse-primary": "#bdc2ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "max-width": "1440px",
                        "gutter": "24px",
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "body-sm": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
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
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }]
                    }
                },
            },
        }
    </script>
</head>

<body class="bg-background text-on-surface">
    <!-- TopNavBar -->
    <header
        class="fixed top-0 left-0 right-0 z-50 bg-surface border-b border-outline-variant shadow-sm h-20 flex justify-between items-center px-margin-desktop max-w-full">
        <div class="flex items-center gap-4">
            <img alt="University Crest" class="h-10 w-10 object-contain"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAsF5p2J8KYomo_keTyZWDqi8vmcqw5FRsmjnGxtPyk7DlRLBz4TMgiM2kED8OyI_4Je2qWJCs90f4v5SsVp5lg7aehD4PI8nkhGYB5UHgLyjZ3L-sHrzVRxcRleWX8JESWeylRL7dmq7oBaT990XdWBVlPZsIrCWmUl1HSLTMSTRZc-wviZQPdkYLmy6hMZxu1dKCvO49IYiNSZPQ6h-PXaVJuraEHAE_4-Gkt4kbMTOIq3LlpYHIqmuAJeczFfghS3GpYYzBsiMQ" />
            <span class="font-headline-md text-headline-md font-bold text-primary">University Admin Portal</span>
        </div>
        <div class="flex-1 max-w-md mx-12">
            <div class="relative flex items-center">
                <span class="material-symbols-outlined absolute left-3 text-on-surface-variant">search</span>
                <input
                    class="w-full pl-10 pr-4 py-2 bg-surface-container-low border border-outline-variant rounded-xl focus:ring-2 focus:ring-tertiary-container outline-none transition-all"
                    placeholder="Search requests..." type="text" />
            </div>
        </div>
        <div class="flex items-center gap-6">
            <div class="flex gap-4">
                <button
                    class="material-symbols-outlined text-primary hover:bg-surface-container-low p-2 rounded-full transition-colors"
                    data-icon="notifications">notifications</button>
                <button
                    class="material-symbols-outlined text-primary hover:bg-surface-container-low p-2 rounded-full transition-colors"
                    data-icon="help">help</button>
            </div>
            <div class="flex items-center gap-3 border-l pl-6 border-outline-variant">
                <div class="text-right">
                    <p class="font-label-md text-label-md text-primary font-bold">Dr. Alistair Vance</p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Head of Department</p>
                </div>
                <div class="w-10 h-10 rounded-full overflow-hidden bg-primary-fixed">
                    <img class="w-full h-full object-cover"
                        data-alt="A professional headshot of a middle-aged male university department head in a navy blazer, looking confident and friendly. The background is a blurred academic library with soft lighting, emphasizing a modern light-mode aesthetic with clean lines and primary navy tones."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAh_53jIUtDxQMqGh9192oB9OihVbxL-lhEFsjVulVUAXBi31ESOk7v0mDlekD_8gxtUYrMpVNDQaFvD3zSb_BNzVEyDCGC61UToJPTHjYG5wQRnjIrw0cgyaAeuhgZmmBUaKrO2uQGNfvTSoM-gEVHGF3KZxy7ao2YX09kBaJfnuDiLBxbTKGVMcdvR9Qj2CbvXTvvwjNkRdjpZ8dPv5nseU6UFcu3xkoxPmbWDjAt-Xoa85rvwf145_f6AHqTxJmyeHMpA6rxWeg" />
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="fixed left-0 top-0 h-full w-72 bg-surface-container-low border-r border-outline-variant flex flex-col p-4 pt-24 z-40">
        <div class="mb-8 px-4">
            <h2 class="font-headline-sm text-headline-sm text-primary">Faculty Administration</h2>
            <p class="font-body-sm text-body-sm text-on-surface-variant">Departmental Operations</p>
        </div>
        <nav class="flex-1 space-y-1">
            <!-- Navigation Items Mapping -->
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary" data-icon="dashboard">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary"
                    data-icon="event_busy">event_busy</span>
                <span class="font-label-md text-label-md">Leave Management</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary"
                    data-icon="trending_up">trending_up</span>
                <span class="font-label-md text-label-md">Promotions</span>
            </a>
            <!-- Active Navigation -->
            <a class="flex items-center gap-3 px-4 py-3 bg-primary text-on-primary font-bold rounded-lg shadow-md transition-all"
                href="#">
                <span class="material-symbols-outlined fill-icon" data-icon="fact_check">fact_check</span>
                <span class="font-label-md text-label-md">Service Requests</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary" data-icon="analytics">analytics</span>
                <span class="font-label-md text-label-md">Departmental Reports</span>
            </a>
        </nav>
        <div class="mt-auto space-y-1 pt-4 border-t border-outline-variant">
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined group-hover:text-primary" data-icon="settings">settings</span>
                <span class="font-label-md text-label-md">Settings</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all rounded-lg group scale-95 active:scale-90"
                href="#">
                <span class="material-symbols-outlined text-secondary" data-icon="logout">logout</span>
                <span class="font-label-md text-label-md">Sign Out</span>
            </a>
        </div>
    </aside>
    <!-- Main Content -->
    <main class="ml-72 pt-24 min-h-screen">
        <div class="max-w-max-width mx-auto px-margin-desktop py-8">
            <!-- Header Section -->
            <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">Initiate Departmental Request</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-2">Formal submission of service and
                        procurement requirements for institutional review.</p>
                </div>
                <div class="flex gap-4">
                    <button
                        class="px-6 py-2 border-2 border-primary text-primary font-bold rounded-lg hover:bg-primary-fixed-dim transition-colors scale-95 active:scale-90">Cancel</button>
                    <button
                        class="px-8 py-2 bg-primary text-on-primary font-bold rounded-lg academic-shadow hover:bg-primary-container transition-colors scale-95 active:scale-90">Submit
                        Request</button>
                </div>
            </div>
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Left Column: Form Details -->
                <div class="col-span-12 lg:col-span-8 space-y-gutter">
                    <!-- Request Details Card -->
                    <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="description">description</span>
                            <h3 class="font-headline-sm text-headline-sm text-primary">Request Details</h3>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Request
                                        Category</label>
                                    <select
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all">
                                        <option>IT Support</option>
                                        <option>Procurement</option>
                                        <option>Maintenance</option>
                                        <option>HR Services</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Request
                                        Title</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all"
                                        placeholder="e.g. Laboratory Server Upgrade" type="text" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Detailed
                                    Description</label>
                                <textarea
                                    class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary focus:border-primary outline-none transition-all resize-none"
                                    placeholder="Provide a comprehensive justification for this request..." rows="6"></textarea>
                            </div>
                        </div>
                    </section>
                    <!-- Resource Allocation & Documentation Grid (Bento Style) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <!-- Resource Allocation Card -->
                        <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                            <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                                <span class="material-symbols-outlined text-primary"
                                    data-icon="payments">payments</span>
                                <h3 class="font-headline-sm text-headline-sm text-primary">Resource Allocation</h3>
                            </div>
                            <div class="space-y-4">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Budget
                                        Code</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary outline-none"
                                        placeholder="SCI-FY24-IT-001" type="text" />
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Estimated Cost
                                        (USD)</label>
                                    <input
                                        class="w-full p-3 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-primary outline-none"
                                        placeholder="0.00" type="number" />
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface-variant">Priority
                                        Level</label>
                                    <div class="flex flex-wrap gap-2">
                                        <button
                                            class="px-3 py-2 rounded-full border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high">Low</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high">Medium</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-primary text-primary font-label-md text-label-md bg-primary-fixed">High</button>
                                        <button
                                            class="px-3 py-2 rounded-full border border-error text-error font-label-md text-label-md hover:bg-error-container">Urgent</button>
                                    </div>
                                </div>
                            </div>
                        </section>
                        <!-- Supporting Documentation Card -->
                        <section class="bg-white rounded-xl academic-shadow p-6 border border-outline-variant">
                            <div class="flex items-center gap-2 mb-6 border-b border-outline-variant pb-4">
                                <span class="material-symbols-outlined text-primary"
                                    data-icon="upload_file">upload_file</span>
                                <h3 class="font-headline-sm text-headline-sm text-primary">Documentation</h3>
                            </div>
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center text-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
                                <span
                                    class="material-symbols-outlined text-4xl text-on-surface-variant group-hover:text-primary transition-colors mb-2">cloud_upload</span>
                                <p class="font-label-md text-label-md text-primary font-bold">Click or drag files to
                                    upload</p>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Quotes, Memos (PDF,
                                    JPG up to 10MB)</p>
                            </div>
                            <div class="mt-4 space-y-2">
                                <div class="flex items-center justify-between p-2 bg-surface-container rounded-lg">
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-sm"
                                            data-icon="attachment">attachment</span>
                                        <span
                                            class="font-label-md text-label-md truncate max-w-[150px]">department_memo_v2.pdf</span>
                                    </div>
                                    <button class="material-symbols-outlined text-error text-sm"
                                        data-icon="close">close</button>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
                <!-- Right Column: Administrative Context -->
                <div class="col-span-12 lg:col-span-4 space-y-gutter">
                    <!-- Context Overview Card -->
                    <section
                        class="bg-primary text-on-primary rounded-xl academic-shadow p-6 overflow-hidden relative">
                        <!-- Decorative background texture -->
                        <div class="absolute inset-0 opacity-10 pointer-events-none"
                            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;">
                        </div>
                        <h3 class="font-label-md text-label-md uppercase tracking-wider mb-6 opacity-80">Administrative
                            Context</h3>
                        <div class="space-y-6 relative z-10">
                            <div>
                                <p class="font-body-sm text-body-sm opacity-80">Originating Department</p>
                                <p class="font-headline-sm text-headline-sm font-bold">Faculty of Science</p>
                            </div>
                            <div class="p-4 bg-white/10 rounded-lg border border-white/20">
                                <p class="font-body-sm text-body-sm opacity-80">Budget Remaining (FY 2024)</p>
                                <div class="flex items-end gap-2 mt-1">
                                    <p class="font-headline-md text-headline-md font-extrabold text-tertiary-fixed">
                                        $142,500.00</p>
                                    <span class="font-label-sm text-label-sm mb-1 opacity-70">of $500k</span>
                                </div>
                                <div class="w-full h-2 bg-white/20 rounded-full mt-3 overflow-hidden">
                                    <div class="h-full bg-tertiary-fixed w-[28%] rounded-full"></div>
                                </div>
                            </div>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary-fixed"
                                        data-icon="account_balance">account_balance</span>
                                    <div>
                                        <p class="font-label-md text-label-md font-bold">Institutional Approval Level
                                        </p>
                                        <p class="font-body-sm text-body-sm opacity-80">Standard Review Cycle</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-tertiary-fixed"
                                        data-icon="history">history</span>
                                    <div>
                                        <p class="font-label-md text-label-md font-bold">Last Request Status</p>
                                        <p class="font-body-sm text-body-sm opacity-80">Approved (2 days ago)</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Guidance Note Card -->
                    <section class="bg-tertiary-container/10 border border-tertiary-container rounded-xl p-6">
                        <div class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-tertiary"
                                data-icon="lightbulb">lightbulb</span>
                            <div>
                                <h4 class="font-label-md text-label-md text-tertiary font-bold mb-1">Process Tip</h4>
                                <p class="font-body-sm text-body-sm text-on-tertiary-container">Requests exceeding
                                    $5,000 require a minimum of three independent quotes attached to the documentation
                                    section for compliance with procurement policies.</p>
                            </div>
                        </div>
                    </section>
                    <!-- Urgent Indicator (Example) -->
                    <section
                        class="bg-secondary-fixed text-on-secondary-fixed border border-secondary rounded-xl p-4 flex items-center gap-3">
                        <span class="material-symbols-outlined text-secondary fill-icon"
                            data-icon="warning">warning</span>
                        <p class="font-label-md text-label-md font-bold">Requests marked 'Urgent' bypass the 48h queue.
                        </p>
                    </section>
                </div>
            </div>
        </div>
    </main>
    <footer class="ml-72 bg-surface-container-low border-t border-outline-variant py-8 px-margin-desktop mt-12">
        <div class="max-w-max-width mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-8 w-8 opacity-50 grayscale"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAsF5p2J8KYomo_keTyZWDqi8vmcqw5FRsmjnGxtPyk7DlRLBz4TMgiM2kED8OyI_4Je2qWJCs90f4v5SsVp5lg7aehD4PI8nkhGYB5UHgLyjZ3L-sHrzVRxcRleWX8JESWeylRL7dmq7oBaT990XdWBVlPZsIrCWmUl1HSLTMSTRZc-wviZQPdkYLmy6hMZxu1dKCvO49IYiNSZPQ6h-PXaVJuraEHAE_4-Gkt4kbMTOIq3LlpYHIqmuAJeczFfghS3GpYYzBsiMQ" />
                <p class="font-body-sm text-body-sm text-on-surface-variant">© 2024 University Academic Excellence
                    System. All rights reserved.</p>
            </div>
            <div class="flex gap-6">
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Privacy Policy</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                    href="#">System Status</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                    href="#">Technical Support</a>
            </div>
        </div>
    </footer>
    <script>
        // Simple interaction for priority level buttons
        document.querySelectorAll('button.rounded-full').forEach(btn => {
            btn.addEventListener('click', function() {
                // This is a mockup behavior
                if (this.innerText === 'Urgent') {
                    this.classList.toggle('bg-secondary');
                    this.classList.toggle('text-on-secondary');
                }
            });
        });

        // Add a subtle ripple or interaction indicator for the submission button
        const submitBtn = document.querySelector('button.bg-primary');
        if (submitBtn) {
            submitBtn.addEventListener('click', () => {
                submitBtn.innerHTML =
                    '<span class="flex items-center gap-2"><svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Processing...</span>';
                setTimeout(() => {
                    submitBtn.innerHTML = 'Request Submitted';
                    submitBtn.classList.remove('bg-primary');
                    submitBtn.classList.add('bg-green-600');
                }, 1500);
            });
        }
    </script>
</body>

</html>
