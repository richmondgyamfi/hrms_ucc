<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Academic Excellence Portal - Staff Claim Submission</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
        rel="stylesheet" />
    <!-- Material Symbols -->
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
                        "tertiary-fixed-dim": "#e9c400",
                        "on-primary-container": "#8690ee",
                        "error-container": "#ffdad6",
                        "outline": "#767683",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-error-container": "#93000a",
                        "inverse-on-surface": "#eff1f3",
                        "tertiary": "#705d00",
                        "inverse-surface": "#2d3133",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-secondary": "#ffffff",
                        "background": "#f8f9fb",
                        "on-tertiary-fixed": "#221b00",
                        "surface-container-highest": "#e0e3e5",
                        "secondary-fixed": "#ffdad6",
                        "on-secondary-fixed": "#410003",
                        "surface-container-high": "#e6e8ea",
                        "surface": "#f8f9fb",
                        "on-tertiary-container": "#4c3e00",
                        "surface-container": "#eceef0",
                        "tertiary-container": "#c9a800",
                        "surface-variant": "#e0e3e5",
                        "on-secondary-container": "#fffbff",
                        "outline-variant": "#c6c5d4",
                        "on-primary": "#ffffff",
                        "surface-tint": "#4c56af",
                        "surface-container-lowest": "#ffffff",
                        "secondary-container": "#da3433",
                        "on-primary-fixed-variant": "#343d96",
                        "on-surface-variant": "#454652",
                        "on-background": "#191c1e",
                        "secondary-fixed-dim": "#ffb3ac",
                        "tertiary-fixed": "#ffe170",
                        "primary-container": "#1a237e",
                        "surface-bright": "#f8f9fb",
                        "on-surface": "#191c1e",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "primary": "#000666",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed": "#000767",
                        "surface-container-low": "#f2f4f6",
                        "secondary": "#b6171e",
                        "surface-dim": "#d8dadc",
                        "primary-fixed": "#e0e0ff",
                        "inverse-primary": "#bdc2ff",
                        "on-secondary-fixed-variant": "#930010"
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
                        "base": "8px",
                        "margin-desktop": "32px"
                    },
                    "fontFamily": {
                        "body-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-sm": ["Inter"],
                        "label-md": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }]
                    }
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .fill-icon {
            font-variation-settings: 'FILL' 1;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fb;
        }

        /* Hide scrollbars for aesthetic clarity */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col">
    <!-- TopNavBar -->
    <header class="fixed top-0 w-full z-50 bg-surface border-b border-outline-variant shadow-sm h-16">
        <div class="flex justify-between items-center w-full px-margin-desktop max-w-max-width mx-auto h-full">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-10 object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDHqZUViDE27m-hG_onvNPnAuaZ8iETPZRlgLkoLOhIDFshhImSf3XMwCrPNih8FRRMEqF-llJ4MTzstAnr-cFgRUaJ9lOECEN-ZSE6Rc2NxHtkVQ3NeGBM1xlfeD4iuOcm2787v2X1S4VG-KiWvOczxw1xe8qddC2k-iPxG73ReVY6ZfmXhud9u34cWq0ag_HyZRgyYEzx-VAccc-eNWzzwn_jCJHYEvq2ho3OnC4JayyJ3m9Q-xA9CCepoQ_oFGkk7o1a8LfmA1M" />
                <span class="text-headline-md font-headline-md font-bold text-primary">Academic Excellence Portal</span>
            </div>
            <div class="flex items-center gap-6">
                <div
                    class="hidden md:flex items-center bg-surface-container border border-outline-variant rounded-full px-4 py-1 gap-2 focus-within:border-primary transition-all">
                    <span class="material-symbols-outlined text-on-surface-variant text-body-md">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-body-sm w-48 text-on-surface"
                        placeholder="Search claims..." type="text" />
                </div>
                <div class="flex items-center gap-4">
                    <button
                        class="relative cursor-pointer active:opacity-80 text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-secondary rounded-full"></span>
                    </button>
                    <button
                        class="cursor-pointer active:opacity-80 text-on-surface-variant hover:text-primary transition-colors">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                    <div class="h-8 w-[1px] bg-outline-variant mx-1"></div>
                    <div class="flex items-center gap-3">
                        <div class="text-right hidden sm:block">
                            <p class="text-label-md font-label-md text-on-surface">Dr. Elena Rodriguez</p>
                            <p class="text-label-sm font-label-sm text-on-surface-variant">Senior Faculty</p>
                        </div>
                        <img class="h-10 w-10 rounded-full border-2 border-primary object-cover"
                            data-alt="A professional headshot of a middle-aged academic woman with glasses and a friendly expression, set against a blurred university office background. The lighting is soft and natural, emphasizing a high-end corporate light-mode UI style with a palette of clean whites and deep navy accents."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAk01DXcJ9qutjQynYEevUmXymP1wNpW-mkK7nVdB9Gjt35Fjxs2RpO7zKX1iVQ2WXQJQ08Pe8l7c3yuua70Y40k1QlKasY6OZrLEnlGf6EFpgQsUPC63h5XLVUkUHIOLQDIXXaHwqQN857QjCOB266arhsH1l4kMPXFua2iayOHyod-zGseUgqZqftsRWzttEFxE1ccuTvG-geZREwHQ7DNp9-l5ZV5jRNdfH0YCnFwl-L1nbU6Ey1tk0qdolZc6R6340OZA3SPvE" />
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- Main Layout Container -->
    <div class="flex pt-16 flex-1 max-w-max-width mx-auto w-full">
        <!-- SideNavBar -->
        <aside
            class="hidden lg:flex flex-col h-[calc(100vh-64px)] w-64 fixed left-[max(0px,calc((100vw-1440px)/2))] bg-surface-container-low border-r border-outline-variant py-base px-4 overflow-y-auto">
            <div class="py-6 mb-4 flex flex-col items-center border-b border-outline-variant/30">
                <div class="text-headline-sm font-headline-sm font-bold text-primary">Staff Services</div>
                <div class="text-body-sm font-body-sm text-on-surface-variant">Finance Division</div>
            </div>
            <nav class="flex-1 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined group-hover:text-primary">assignment</span>
                    <span class="text-label-md font-label-md">My Claims</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 bg-primary-fixed text-primary rounded-lg transition-all duration-200 ease-in-out"
                    href="#">
                    <span class="material-symbols-outlined fill-icon">add_circle</span>
                    <span class="text-label-md font-label-md">New Submission</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined group-hover:text-primary">fact_check</span>
                    <span class="text-label-md font-label-md">Approvals</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined group-hover:text-primary">analytics</span>
                    <span class="text-label-md font-label-md">Reporting</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 ease-in-out rounded-lg group"
                    href="#">
                    <span class="material-symbols-outlined group-hover:text-primary">settings</span>
                    <span class="text-label-md font-label-md">Settings</span>
                </a>
            </nav>
            <div class="mt-auto pt-6 border-t border-outline-variant/30 pb-4">
                <button
                    class="w-full bg-primary text-white py-3 rounded-xl flex items-center justify-center gap-2 font-label-md hover:opacity-90 active:scale-[0.98] transition-all shadow-md">
                    <span class="material-symbols-outlined">post_add</span>
                    Submit New Claim
                </button>
                <a class="flex items-center gap-3 px-4 py-3 mt-4 text-on-surface-variant hover:bg-surface-container-high transition-all duration-200 rounded-lg"
                    href="#">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-label-md font-label-md">Log Out</span>
                </a>
            </div>
        </aside>
        <!-- Main Content Canvas -->
        <main class="flex-1 lg:ml-64 px-margin-mobile md:px-margin-desktop py-8 max-w-full">
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div>
                        <h1 class="text-headline-lg font-headline-lg text-primary">Submit New Reimbursement Claim</h1>
                        <p class="text-body-md font-body-md text-on-surface-variant mt-1">Please provide accurate
                            expense details and supporting documentation for university reimbursement.</p>
                    </div>
                    <div class="flex gap-3">
                        <button
                            class="px-6 py-2 border border-primary text-primary rounded-full font-label-md hover:bg-primary-fixed transition-colors">Save
                            as Draft</button>
                        <button
                            class="px-6 py-2 bg-primary text-on-primary rounded-full font-label-md shadow-md hover:opacity-90 transition-opacity">Submit
                            Claim</button>
                    </div>
                </div>
            </div>
            <!-- Workflow Progress Tracker -->
            <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 mb-8 shadow-sm">
                <div class="relative flex justify-between items-center max-w-4xl mx-auto">
                    <!-- Progress Line -->
                    <div class="absolute h-[2px] bg-outline-variant w-full top-1/2 -translate-y-1/2 z-0"></div>
                    <div class="absolute h-[2px] bg-primary w-1/4 top-1/2 -translate-y-1/2 z-0"></div>
                    <!-- Step 1: Draft -->
                    <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-[20px]">edit</span>
                        </div>
                        <span class="mt-2 text-label-md font-label-md text-primary">Draft</span>
                    </div>
                    <!-- Step 2: HOD Review -->
                    <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-[20px]">person</span>
                        </div>
                        <span class="mt-2 text-label-md font-label-md text-on-surface-variant">HOD Review</span>
                    </div>
                    <!-- Step 3: Dean Review -->
                    <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-[20px]">history_edu</span>
                        </div>
                        <span class="mt-2 text-label-md font-label-md text-on-surface-variant">Dean Review</span>
                    </div>
                    <!-- Step 4: Finance Approval -->
                    <div class="relative z-10 flex flex-col items-center bg-surface-container-lowest px-4">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container text-on-surface-variant flex items-center justify-center border-4 border-surface-container-lowest">
                            <span class="material-symbols-outlined text-[20px]">verified</span>
                        </div>
                        <span class="mt-2 text-label-md font-label-md text-on-surface-variant">Finance Approval</span>
                    </div>
                </div>
            </div>
            <!-- Content Grid: Bento Style -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-gutter">
                <!-- Left Column: Form Details -->
                <div class="xl:col-span-2 space-y-gutter">
                    <!-- Section 1: Claim Information -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="material-symbols-outlined text-primary">info</span>
                            <h2 class="text-headline-sm font-headline-sm text-on-surface">Claim Information</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Claim
                                    Title</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md"
                                    placeholder="e.g., Annual Research Symposium Travel" type="text" />
                            </div>
                            <div>
                                <label
                                    class="block text-label-md font-label-md text-on-surface-variant mb-2">Submission
                                    Date</label>
                                <input
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md"
                                    type="date" value="2024-11-20" />
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Claim
                                    Category</label>
                                <select
                                    class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary/20 p-3 text-body-md appearance-none">
                                    <option>Travel</option>
                                    <option>Research</option>
                                    <option>Medical</option>
                                    <option>Office Supplies</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- Section 2: Expense Items -->
                    <div
                        class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden shadow-sm">
                        <div
                            class="p-8 border-b border-outline-variant flex justify-between items-center bg-surface-bright">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">receipt_long</span>
                                <h2 class="text-headline-sm font-headline-sm text-on-surface">Expense Items</h2>
                            </div>
                            <button
                                class="flex items-center gap-2 text-primary font-label-md hover:underline active:opacity-70 transition-all">
                                <span class="material-symbols-outlined">add</span>
                                Add Expense Row
                            </button>
                        </div>
                        <div class="overflow-x-auto no-scrollbar">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low border-b border-outline-variant">
                                    <tr>
                                        <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant">
                                            Description</th>
                                        <th class="px-8 py-4 text-label-md font-label-md text-on-surface-variant">Date
                                            of Expense</th>
                                        <th
                                            class="px-8 py-4 text-label-md font-label-md text-on-surface-variant text-right">
                                            Amount (USD)</th>
                                        <th
                                            class="px-8 py-4 text-label-md font-label-md text-on-surface-variant text-center">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface transition-colors">
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                                placeholder="Flight to Boston" type="text"
                                                value="International Research Flight" /></td>
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                                type="date" value="2024-11-15" /></td>
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-right font-bold text-primary"
                                                type="number" value="1250.00" /></td>
                                        <td class="px-8 py-4 text-center">
                                            <button
                                                class="text-on-surface-variant hover:text-error transition-colors"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface transition-colors">
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                                placeholder="Accommodation" type="text"
                                                value="Hotel Stay (3 Nights)" /></td>
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-body-md"
                                                type="date" value="2024-11-18" /></td>
                                        <td class="px-8 py-4"><input
                                                class="bg-transparent border-none focus:ring-0 w-full text-right font-bold text-primary"
                                                type="number" value="640.50" /></td>
                                        <td class="px-8 py-4 text-center">
                                            <button
                                                class="text-on-surface-variant hover:text-error transition-colors"><span
                                                    class="material-symbols-outlined">delete</span></button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div
                            class="px-8 py-6 bg-surface-container-lowest flex justify-end items-center gap-4 border-t border-outline-variant">
                            <span class="text-label-md font-label-md text-on-surface-variant">Subtotal:</span>
                            <span class="text-headline-sm font-headline-sm text-primary">$1,890.50</span>
                        </div>
                    </div>
                    <!-- Section 3: Supporting Documentation -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="material-symbols-outlined text-primary">cloud_upload</span>
                            <h2 class="text-headline-sm font-headline-sm text-on-surface">Supporting Documentation</h2>
                        </div>
                        <div
                            class="border-2 border-dashed border-outline-variant rounded-xl p-12 text-center hover:border-primary transition-colors cursor-pointer group">
                            <div
                                class="w-16 h-16 bg-primary-fixed text-primary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-4xl">upload_file</span>
                            </div>
                            <p class="text-body-lg font-body-lg text-on-surface font-semibold">Drag &amp; drop files
                                here</p>
                            <p class="text-body-sm font-body-sm text-on-surface-variant mb-4">Support for PDF, JPEG, or
                                PNG (Max 10MB each)</p>
                            <button
                                class="px-6 py-2 bg-surface-container-high border border-outline-variant rounded-lg text-label-md hover:bg-surface-container-highest transition-colors">Browse
                                Local Files</button>
                        </div>
                        <div class="mt-6 space-y-3">
                            <div
                                class="flex items-center justify-between p-3 bg-surface border border-outline-variant rounded-lg">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-secondary">picture_as_pdf</span>
                                    <div>
                                        <p class="text-label-md font-label-md">Flight_Receipt_Boston.pdf</p>
                                        <p class="text-label-sm font-label-sm text-on-surface-variant">1.4 MB •
                                            Uploaded</p>
                                    </div>
                                </div>
                                <button class="text-on-surface-variant hover:text-error transition-colors"><span
                                        class="material-symbols-outlined">close</span></button>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Right Column: Financial Summary & Context -->
                <div class="space-y-gutter">
                    <!-- Financial Summary Card -->
                    <div class="bg-primary text-white rounded-xl p-8 shadow-lg relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
                        <div class="relative z-10">
                            <h3 class="text-label-md font-label-md text-white/70 mb-1">TOTAL CLAIM AMOUNT</h3>
                            <div class="text-headline-lg font-headline-lg mb-6">$1,890.50</div>
                            <div class="space-y-4 pt-4 border-t border-white/20">
                                <div class="flex justify-between items-center">
                                    <span class="text-label-sm font-label-sm text-white/70">Budget Period:</span>
                                    <span class="text-label-md font-label-md">FY 2024 - Q4</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-label-sm font-label-sm text-white/70">Grant Reference:</span>
                                    <span class="text-label-md font-label-md">RS-2401-ED</span>
                                </div>
                                <div class="w-full bg-white/20 h-2 rounded-full overflow-hidden mt-4">
                                    <div class="bg-tertiary-fixed-dim h-full w-[65%]"></div>
                                </div>
                                <p class="text-label-sm font-label-sm text-white/70">65% of allocated research budget
                                    utilized.</p>
                            </div>
                        </div>
                    </div>
                    <!-- Helpful Tips Card -->
                    <div class="bg-surface-container-high border border-outline-variant rounded-xl p-8 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="material-symbols-outlined text-tertiary">lightbulb</span>
                            <h3 class="text-headline-sm font-headline-sm text-on-surface">Quick Tips</h3>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                                <p class="text-body-sm font-body-sm text-on-surface-variant">Ensure all receipts
                                    clearly show the date, vendor, and total amount.</p>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                                <p class="text-body-sm font-body-sm text-on-surface-variant">International travel
                                    claims require a currency conversion screenshot if paid in non-USD.</p>
                            </li>
                            <li class="flex gap-3">
                                <span class="material-symbols-outlined text-primary text-sm mt-1">check_circle</span>
                                <p class="text-body-sm font-body-sm text-on-surface-variant">Approvals typically take
                                    3-5 business days from HOD submission.</p>
                            </li>
                        </ul>
                    </div>
                    <!-- History / Recent Activity -->
                    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-8 shadow-sm">
                        <h3 class="text-label-md font-label-md text-on-surface-variant mb-4 uppercase tracking-wider">
                            Related Activity</h3>
                        <div class="space-y-6">
                            <div class="flex gap-4">
                                <div class="w-2 h-2 rounded-full bg-secondary mt-2"></div>
                                <div>
                                    <p class="text-label-md font-label-md">Travel Grant Approved</p>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant">Oct 12, 2024 •
                                        Reference #TG-99</p>
                                </div>
                            </div>
                            <div class="flex gap-4">
                                <div class="w-2 h-2 rounded-full bg-outline-variant mt-2"></div>
                                <div>
                                    <p class="text-label-md font-label-md">Last Claim Paid</p>
                                    <p class="text-label-sm font-label-sm text-on-surface-variant">Sep 30, 2024 •
                                        $450.00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer Actions Mobile -->
            <div class="mt-12 flex flex-col md:flex-row gap-4 border-t border-outline-variant pt-8 mb-16">
                <button
                    class="flex-1 py-4 bg-primary text-white rounded-xl font-label-md shadow-md hover:opacity-90 active:scale-[0.99] transition-all">Submit
                    for Approval</button>
                <button
                    class="flex-1 py-4 border border-outline text-on-surface rounded-xl font-label-md hover:bg-surface-container-low transition-all">Save
                    as Draft Template</button>
            </div>
        </main>
    </div>
    <!-- Footer -->
    <footer class="w-full py-8 bg-surface-container-highest border-t border-outline-variant">
        <div
            class="flex flex-col md:flex-row justify-between items-center px-margin-desktop max-w-max-width mx-auto gap-4">
            <div class="flex flex-col md:flex-row items-center gap-4">
                <span class="text-label-md font-label-md font-bold text-primary">Academic Excellence Portal</span>
                <span class="text-body-sm font-body-sm text-on-surface-variant">© 2024 University Finance Office. All
                    Rights Reserved.</span>
            </div>
            <div class="flex gap-6">
                <a class="text-label-sm font-label-sm text-on-surface-variant hover:underline" href="#">Privacy
                    Policy</a>
                <a class="text-label-sm font-label-sm text-on-surface-variant hover:underline" href="#">Terms of
                    Service</a>
                <a class="text-label-sm font-label-sm text-on-surface-variant hover:underline" href="#">Claim
                    Guidelines</a>
            </div>
        </div>
    </footer>
    <script>
        // Simple interactive micro-effects
        document.querySelectorAll('button, a').forEach(el => {
            el.addEventListener('click', (e) => {
                // Potential for adding ripple or feedback effects
            });
        });

        // Add some atmospheric focus glow to inputs
        const inputs = document.querySelectorAll('input, select');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('shadow-[0_0_8px_rgba(26,35,126,0.1)]');
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('shadow-[0_0_8px_rgba(26,35,126,0.1)]');
            });
        });
    </script>
</body>

</html>
