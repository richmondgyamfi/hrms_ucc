<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>University Admin Portal | Staff Clearance</title>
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
                        "surface-container-lowest": "#ffffff",
                        "tertiary-fixed-dim": "#e9c400",
                        "primary-fixed": "#e0e0ff",
                        "on-surface-variant": "#454652",
                        "surface-dim": "#d8dadc",
                        "on-primary-fixed": "#000767",
                        "secondary-container": "#da3433",
                        "surface-container-highest": "#e0e3e5",
                        "on-secondary-fixed-variant": "#930010",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-fixed-dim": "#ffb3ac",
                        "error-container": "#ffdad6",
                        "secondary": "#b6171e",
                        "on-primary-container": "#8690ee",
                        "outline": "#767683",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary-fixed-variant": "#544600",
                        "primary": "#000666",
                        "surface-container": "#eceef0",
                        "on-error-container": "#93000a",
                        "background": "#f8f9fb",
                        "inverse-surface": "#2d3133",
                        "error": "#ba1a1a",
                        "surface-container-high": "#e6e8ea",
                        "on-background": "#191c1e",
                        "on-secondary-container": "#fffbff",
                        "tertiary": "#705d00",
                        "primary-fixed-dim": "#bdc2ff",
                        "surface-container-low": "#f2f4f6",
                        "inverse-primary": "#bdc2ff",
                        "surface-tint": "#4c56af",
                        "on-tertiary-fixed": "#221b00",
                        "tertiary-fixed": "#ffe170",
                        "secondary-fixed": "#ffdad6",
                        "on-secondary": "#ffffff",
                        "on-primary": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "primary-container": "#1a237e",
                        "on-tertiary-container": "#4c3e00",
                        "on-primary-fixed-variant": "#343d96",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "surface": "#f8f9fb",
                        "surface-bright": "#f8f9fb",
                        "outline-variant": "#c6c5d4",
                        "on-error": "#ffffff",
                        "on-surface": "#191c1e"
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
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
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
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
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

        body {
            background-color: #f8f9fb;
            font-family: 'Inter', sans-serif;
        }

        .step-active::before {
            background-color: #1a237e;
        }

        .step-inactive::before {
            background-color: #c6c5d4;
        }
    </style>
</head>

<body class="bg-surface">
    <!-- TopAppBar -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none sticky top-0 z-50">
        <div class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-max-width mx-auto">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-auto"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA1USK41RB8jmaTp-91VpO5kr1JdGChhdAXep81_1ulq52pWiXYbudLoqp3bwMJk3D4hWNdCyWllP3YdZUnW3B_8GoJqjK27D212t-mKrlUSE24fC3HGfcj2qnm29m4pya_RNJw75Rq8KBgoaVe9f09dZ2GNMUNU_RFdwf2xxvPyRyTFsmkXxB0mHwGTV680lyaL3GjHZy_nd15udTIKjv3KZqMdcu_DGd4ZJfhNWHDiMjZ30-9e4rwKsSXz_aI1bK1_nfkCOr7hMs" />
                <h1 class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">University
                    Admin Portal</h1>
            </div>
            <nav class="hidden md:flex gap-8 items-center">
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low dark:hover:bg-surface-container-highest transition-colors px-2 py-1"
                    href="#">Dashboard</a>
                <a class="font-label-md text-label-md text-primary dark:text-primary-fixed border-b-2 border-primary dark:border-primary-fixed pb-1"
                    href="#">Clearance Workflow</a>
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low dark:hover:bg-surface-container-highest transition-colors px-2 py-1"
                    href="#">Staff Directory</a>
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low dark:hover:bg-surface-container-highest transition-colors px-2 py-1"
                    href="#">Reports</a>
            </nav>
            <div class="flex items-center gap-4">
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors">notifications</button>
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors">settings</button>
                <div class="w-10 h-10 rounded-full overflow-hidden border border-outline-variant">
                    <img alt="Administrator Profile" class="w-full h-full object-cover"
                        data-alt="A professional portrait of a university administrator in business attire, looking confident and approachable. The background is a blurred office setting with high-key natural lighting, maintaining a clean and modern academic aesthetic with soft navy and white tones."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCppZ45xOgoxK1AbS4UlWN25qfZQ2xcbjRQOkbIhOxbrtS6zXV1VhmZUInuAB0bP3spffZaS7R4dp_AEfmaQziGxXz5sYylK54cyat8cBsC5xPHy1cRFvBUXNifpG8Bjbnu_GAPeFjA6sO1mRpE6AdBYi5qd3ZkqxwES3k2X4CzMFkk8nifu2TP--zsUf14Cs4VOIy7sD-QJpDYwGnJ_S1avwfQrODs0lP3ZrJN-mK9fVL5VUyI3zrU3T2S7LfLoJYmBMfyl1LNjQE" />
                </div>
            </div>
        </div>
    </header>
    <div class="flex max-w-max-width mx-auto">
        <!-- SideNavBar -->
        <aside
            class="hidden lg:flex flex-col h-[calc(100vh-72px)] w-64 p-base bg-surface-container-low dark:bg-surface-container border-r border-outline-variant dark:border-outline sticky top-[72px]">
            <div class="px-4 py-6">
                <h2 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">Admin
                    Services</h2>
                <p class="font-label-md text-label-md text-on-surface-variant">Staff Clearance Portal</p>
            </div>
            <nav class="flex-1 space-y-1 px-2">
                <button
                    class="flex items-center w-full gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-xl transition-all">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="font-label-md text-label-md">Overview</span>
                </button>
                <button
                    class="flex items-center w-full gap-3 px-4 py-3 bg-primary-container dark:bg-primary-fixed-variant text-on-primary-container dark:text-on-primary-fixed rounded-xl">
                    <span class="material-symbols-outlined">library_books</span>
                    <span class="font-label-md text-label-md">Library Clearance</span>
                </button>
                <button
                    class="flex items-center w-full gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-xl transition-all">
                    <span class="material-symbols-outlined">account_balance_wallet</span>
                    <span class="font-label-md text-label-md">Finance Audit</span>
                </button>
                <button
                    class="flex items-center w-full gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-xl transition-all">
                    <span class="material-symbols-outlined">devices</span>
                    <span class="font-label-md text-label-md">ICT Assets</span>
                </button>
                <button
                    class="flex items-center w-full gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-highest dark:hover:bg-inverse-surface rounded-xl transition-all">
                    <span class="material-symbols-outlined">verified_user</span>
                    <span class="font-label-md text-label-md">Final Approval</span>
                </button>
            </nav>
            <div class="mt-auto px-4 py-6 border-t border-outline-variant">
                <button
                    class="flex items-center w-full gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-colors">
                    <span class="material-symbols-outlined">help</span>
                    <span class="font-label-md text-label-md">Help Center</span>
                </button>
                <button
                    class="flex items-center w-full gap-3 px-4 py-2 text-secondary hover:bg-error-container/20 rounded-lg transition-colors mt-1">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-md text-label-md">Sign Out</span>
                </button>
            </div>
        </aside>
        <!-- Main Content -->
        <main class="flex-1 px-margin-desktop py-8 overflow-y-auto">
            <div class="max-w-4xl mx-auto space-y-8">
                <!-- Page Header & Progress Tracker -->
                <div class="space-y-6">
                    <div>
                        <h2 class="font-headline-lg text-headline-lg text-primary mb-2">Initiate Staff Clearance</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant">Please provide all necessary
                            details to begin the institutional exit process. All fields marked with an asterisk (*) are
                            mandatory.</p>
                    </div>
                    <!-- Progress Stepper -->
                    <div class="relative flex justify-between items-center px-4">
                        <div class="absolute top-1/2 left-0 w-full h-0.5 bg-outline-variant -z-10 -translate-y-1/2">
                        </div>
                        <div class="flex flex-col items-center gap-2">
                            <div
                                class="w-10 h-10 rounded-full bg-primary text-white flex items-center justify-center font-bold ring-4 ring-white shadow-md">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check</span>
                            </div>
                            <span class="font-label-md text-label-md text-primary">Initiation</span>
                        </div>
                        <div class="flex flex-col items-center gap-2">
                            <div
                                class="w-10 h-10 rounded-full bg-tertiary text-white flex items-center justify-center font-bold ring-4 ring-white shadow-md">
                                2</div>
                            <span class="font-label-md text-label-md text-tertiary">Reviews</span>
                        </div>
                        <div class="flex flex-col items-center gap-2">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-white shadow-sm border border-outline-variant">
                                3</div>
                            <span class="font-label-md text-label-md text-on-surface-variant">Verification</span>
                        </div>
                        <div class="flex flex-col items-center gap-2">
                            <div
                                class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold ring-4 ring-white shadow-sm border border-outline-variant">
                                4</div>
                            <span class="font-label-md text-label-md text-on-surface-variant">Approval</span>
                        </div>
                    </div>
                </div>
                <!-- Bento-ish Grid Layout for Form -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter">
                    <!-- Main Form Section -->
                    <section class="md:col-span-2 bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                        <div class="border-b border-outline-variant pb-4 mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined">assignment</span>
                                Separation Details
                            </h3>
                        </div>
                        <form class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface">Separation Type *</label>
                                    <select
                                        class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border">
                                        <option>Resignation</option>
                                        <option>Transfer</option>
                                        <option>Retirement</option>
                                        <option>End of Contract</option>
                                    </select>
                                </div>
                                <div class="space-y-2">
                                    <label class="font-label-md text-label-md text-on-surface">Last Working Date
                                        *</label>
                                    <input
                                        class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                        type="date" />
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface">Reason for Leaving</label>
                                <textarea
                                    class="w-full rounded-lg border-outline-variant bg-surface p-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                    placeholder="Provide a brief explanation for your transition..." rows="4"></textarea>
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface">Forwarding Address</label>
                                <input
                                    class="w-full h-12 rounded-lg border-outline-variant bg-surface px-4 focus:ring-2 focus:ring-tertiary-fixed transition-all outline-none border"
                                    placeholder="Enter future correspondence address" type="text" />
                            </div>
                        </form>
                    </section>
                    <!-- Sidebar Section: Clearance Checklist & Uploads -->
                    <div class="space-y-gutter">
                        <!-- Checklist Card -->
                        <section class="bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                            <h3
                                class="font-label-md text-label-md text-primary uppercase tracking-wider mb-4 border-b border-outline-variant pb-2">
                                Departmental Queue</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-tertiary"
                                            style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                        <span class="font-body-sm text-body-sm text-on-surface">Department Head</span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-surface-container-high text-[10px] font-bold text-on-surface-variant uppercase">Done</span>
                                </li>
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <span class="material-symbols-outlined text-outline">pending</span>
                                        <span class="font-body-sm text-body-sm text-on-surface">University
                                            Library</span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-tertiary-fixed-dim/20 text-[10px] font-bold text-tertiary uppercase">Pending</span>
                                </li>
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="material-symbols-outlined text-outline">radio_button_unchecked</span>
                                        <span class="font-body-sm text-body-sm text-on-surface">Finance Office</span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-surface-container-low text-[10px] font-bold text-outline-variant uppercase">Wait</span>
                                </li>
                                <li class="flex items-center justify-between group">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="material-symbols-outlined text-outline">radio_button_unchecked</span>
                                        <span class="font-body-sm text-body-sm text-on-surface">ICT Services</span>
                                    </div>
                                    <span
                                        class="px-2 py-0.5 rounded-full bg-surface-container-low text-[10px] font-bold text-outline-variant uppercase">Wait</span>
                                </li>
                            </ul>
                        </section>
                        <!-- Upload Card -->
                        <section class="bg-surface-container-low rounded-xl p-6 border border-dashed border-outline">
                            <div class="flex flex-col items-center text-center gap-3">
                                <span class="material-symbols-outlined text-4xl text-primary">cloud_upload</span>
                                <h4 class="font-label-md text-label-md text-on-surface">Upload Resignation Letter</h4>
                                <p class="text-[11px] text-on-surface-variant">PDF, DOCX up to 10MB</p>
                                <button
                                    class="mt-2 w-full py-2 bg-white border border-primary text-primary font-label-md text-label-md rounded-lg hover:bg-primary hover:text-white transition-all">Browse
                                    Files</button>
                            </div>
                        </section>
                    </div>
                    <!-- Bottom Wide Section: Terms & Submit -->
                    <section class="md:col-span-3 bg-white rounded-xl shadow-sm p-6 border border-outline-variant">
                        <div class="flex items-start gap-4 mb-6">
                            <input
                                class="mt-1 w-5 h-5 rounded border-outline-variant text-primary focus:ring-primary cursor-pointer"
                                id="declaration" type="checkbox" />
                            <label class="font-body-sm text-body-sm text-on-surface-variant" for="declaration">
                                I hereby declare that the information provided is accurate and I acknowledge that my
                                final settlement will only be processed once all departments listed above have granted
                                clearance and all university properties have been returned.
                            </label>
                        </div>
                        <div class="flex flex-col sm:flex-row justify-end gap-4">
                            <button
                                class="px-8 py-3 rounded-lg border border-outline text-on-surface-variant font-label-md text-label-md hover:bg-surface-container-high transition-colors">Save
                                as Draft</button>
                            <button
                                class="px-8 py-3 rounded-lg bg-primary text-white font-label-md text-label-md hover:shadow-lg active:scale-95 transition-all">Submit
                                for Review</button>
                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>
    <!-- Footer -->
    <footer
        class="bg-surface-container-lowest dark:bg-surface-dim border-t border-outline-variant dark:border-outline mt-auto">
        <div
            class="w-full py-6 px-margin-desktop flex flex-col md:flex-row justify-between items-center max-w-max-width mx-auto gap-4">
            <div class="flex items-center gap-2">
                <span class="text-label-md font-label-md font-bold text-primary dark:text-primary-fixed">University
                    Admin Portal</span>
                <span class="text-on-surface-variant dark:text-surface-variant font-body-sm text-body-sm">© 2024
                    University Administration. All rights reserved.</span>
            </div>
            <nav class="flex gap-6">
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity"
                    href="#">Privacy Policy</a>
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity"
                    href="#">Terms of Service</a>
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary dark:hover:text-primary-fixed underline transition-opacity"
                    href="#">IT Support</a>
            </nav>
        </div>
    </footer>
    <script>
        // Micro-interaction for form focus effects
        const inputs = document.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.querySelector('label')?.classList.add('text-primary');
            });
            input.addEventListener('blur', () => {
                input.parentElement.querySelector('label')?.classList.remove('text-primary');
            });
        });

        // Add visual feedback on click for primary buttons
        const primaryBtns = document.querySelectorAll('button');
        primaryBtns.forEach(btn => {
            btn.addEventListener('mousedown', () => {
                btn.style.transform = 'scale(0.98)';
            });
            btn.addEventListener('mouseup', () => {
                btn.style.transform = 'scale(1)';
            });
        });
    </script>
</body>

</html>
