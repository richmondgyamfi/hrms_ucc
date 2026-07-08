<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Ward Registration - AdminPortal</title>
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
                        "on-surface": "#191c1e",
                        "on-secondary-fixed": "#410003",
                        "primary": "#000666",
                        "surface": "#f8f9fb",
                        "surface-bright": "#f8f9fb",
                        "on-error-container": "#93000a",
                        "surface-container-high": "#e6e8ea",
                        "surface-container": "#eceef0",
                        "secondary-container": "#da3433",
                        "on-background": "#191c1e",
                        "tertiary": "#705d00",
                        "on-primary-fixed": "#000767",
                        "on-tertiary-container": "#4c3e00",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-container-highest": "#e0e3e5",
                        "error-container": "#ffdad6",
                        "surface-container-low": "#f2f4f6",
                        "on-primary": "#ffffff",
                        "error": "#ba1a1a",
                        "on-surface-variant": "#454652",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-error": "#ffffff",
                        "surface-tint": "#4c56af",
                        "background": "#f8f9fb",
                        "secondary-fixed": "#ffdad6",
                        "surface-dim": "#d8dadc",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-variant": "#e0e3e5",
                        "on-tertiary-fixed": "#221b00",
                        "inverse-primary": "#bdc2ff",
                        "inverse-on-surface": "#eff1f3",
                        "secondary-fixed-dim": "#ffb3ac",
                        "outline-variant": "#c6c5d4",
                        "surface-container-lowest": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "primary-fixed": "#e0e0ff",
                        "secondary": "#b6171e",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-secondary-container": "#fffbff",
                        "on-primary-container": "#8690ee",
                        "tertiary-fixed": "#ffe170",
                        "inverse-surface": "#2d3133",
                        "primary-container": "#1a237e",
                        "on-secondary-fixed-variant": "#930010",
                        "outline": "#767683",
                        "on-secondary": "#ffffff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "margin-desktop": "32px",
                        "max-width": "1440px",
                        "base": "8px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "body-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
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
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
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

        .step-active {
            color: #000666;
            font-weight: 700;
        }

        .step-inactive {
            color: #767683;
        }

        .ambient-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
    <!-- Top Navigation Bar -->
    <header
        class="bg-surface-container-lowest border-b border-outline-variant shadow-sm flex justify-between items-center w-full px-margin-desktop h-16 fixed top-0 z-50">
        <div class="flex items-center gap-4">
            <img alt="University Crest" class="h-10"
                src="https://lh3.googleusercontent.com/aida-public/AB6AXuAghbtq4XO9di0OXjLc5u9rtn4Z3GgpsoBRGFrZuHATYf_yNLJTPSTJj3jrG4urOr93Y6LrUWn0OH7WkfCYddzfX3V1N5500MB-ziqm5b3LY9aFxGP2VxKsRvQy21N0rpDV6nkoGhtXm2NSiQk8Hp50ygp4pmP-mkAYbfLqyjCIQNENQOJRRZ5GvdQTHeLUEy4obSB2vo5Aalzb_XBS-QMKB9QJU6LUkbGHk-h-BHOvJQ608kP7lyXmGmG9tQRMIaGriMrv_QS_hZE" />
            <span class="text-headline-md font-headline-md font-bold text-primary">AdminPortal</span>
        </div>
        <div class="hidden md:flex items-center gap-6">
            <div class="flex gap-4">
                <button
                    class="text-on-surface-variant hover:bg-surface-container-low px-3 py-2 rounded-lg transition-colors font-label-md text-label-md">Dashboard</button>
                <button
                    class="text-primary border-b-2 border-primary px-3 py-2 transition-colors font-label-md text-label-md">Staff
                    Records</button>
                <button
                    class="text-on-surface-variant hover:bg-surface-container-low px-3 py-2 rounded-lg transition-colors font-label-md text-label-md">Benefit
                    Management</button>
            </div>
            <div class="flex items-center gap-4 ml-6 border-l border-outline-variant pl-6">
                <span class="material-symbols-outlined text-primary cursor-pointer hover:opacity-80 transition-all"
                    data-icon="notifications">notifications</span>
                <span class="material-symbols-outlined text-primary cursor-pointer hover:opacity-80 transition-all"
                    data-icon="settings">settings</span>
                <div
                    class="h-8 w-8 rounded-full bg-primary-container flex items-center justify-center text-on-primary-container font-bold text-sm">
                    JS</div>
            </div>
        </div>
    </header>
    <!-- Side Navigation (Mobile Hidden) -->
    <aside
        class="fixed left-0 top-0 h-screen flex flex-col pt-20 pb-8 px-4 z-40 bg-surface-container-low border-r border-outline-variant hidden md:flex w-64">
        <div class="flex flex-col gap-2 flex-grow">
            <button
                class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all group">
                <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                <span class="font-label-md text-label-md">Dashboard</span>
            </button>
            <button
                class="flex items-center gap-3 px-4 py-3 bg-primary-container text-on-primary-container font-semibold rounded-lg transition-all scale-95 duration-200">
                <span class="material-symbols-outlined" data-icon="badge">badge</span>
                <span class="font-label-md text-label-md">Staff Records</span>
            </button>
            <button
                class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all">
                <span class="material-symbols-outlined" data-icon="card_membership">card_membership</span>
                <span class="font-label-md text-label-md">Benefit Management</span>
            </button>
            <button
                class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all">
                <span class="material-symbols-outlined" data-icon="fact_check">fact_check</span>
                <span class="font-label-md text-label-md">Verification Queue</span>
            </button>
            <button
                class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all">
                <span class="material-symbols-outlined" data-icon="analytics">analytics</span>
                <span class="font-label-md text-label-md">Reports</span>
            </button>
        </div>
        <button
            class="flex items-center gap-3 px-4 py-3 text-error hover:bg-error-container rounded-lg transition-all mt-auto">
            <span class="material-symbols-outlined" data-icon="logout">logout</span>
            <span class="font-label-md text-label-md">Sign Out</span>
        </button>
    </aside>
    <!-- Main Content Area -->
    <main class="pt-24 pb-12 md:ml-64 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="max-w-[1000px] mx-auto">
            <!-- Breadcrumb & Header -->
            <div class="mb-8">
                <nav class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
                    <span>Staff Records</span>
                    <span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
                    <span>Benefit Enrollment</span>
                    <span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
                    <span class="text-primary font-bold">Ward Registration</span>
                </nav>
                <h1 class="font-headline-lg text-headline-lg text-primary">Ward Registration Form</h1>
                <p class="text-body-md text-on-surface-variant mt-2">Please provide details of your dependents for
                    institutional benefit records. Accurate information ensures seamless healthcare and education
                    support.</p>
            </div>
            <!-- Multi-step Progress Indicator -->
            <div class="bg-surface-container-lowest p-6 rounded-xl ambient-shadow mb-8 border border-outline-variant">
                <div class="flex items-center justify-between relative max-w-2xl mx-auto">
                    <!-- Progress Line -->
                    <div class="absolute top-1/2 left-0 w-full h-0.5 bg-surface-container-high -translate-y-1/2 z-0">
                    </div>
                    <div class="absolute top-1/2 left-0 w-1/2 h-0.5 bg-primary -translate-y-1/2 z-0"></div>
                    <!-- Step 1 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">
                            1</div>
                        <span class="font-label-md text-label-md text-primary">Ward Details</span>
                    </div>
                    <!-- Step 2 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold ring-4 ring-primary-fixed">
                            2</div>
                        <span class="font-label-md text-label-md text-primary font-bold">Document Upload</span>
                    </div>
                    <!-- Step 3 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-high text-outline flex items-center justify-center font-bold">
                            3</div>
                        <span class="font-label-md text-label-md text-outline">Review &amp; Submit</span>
                    </div>
                </div>
            </div>
            <!-- Form Content (Asymmetric Grid Layout) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                <!-- Left: Ward Information Form -->
                <div class="lg:col-span-7 space-y-gutter">
                    <section
                        class="bg-surface-container-lowest p-8 rounded-xl ambient-shadow border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-surface-container pb-4">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="person_add">person_add</span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface">Dependent Details</h2>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Full Legal Name</label>
                                    <input
                                        class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                        placeholder="Johnathan Doe Junior" type="text" />
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Date of Birth</label>
                                    <div class="relative">
                                        <input
                                            class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                            type="date" />
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Relationship</label>
                                    <select
                                        class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md">
                                        <option>Select relationship</option>
                                        <option>Child</option>
                                        <option>Spouse</option>
                                        <option>Legal Ward</option>
                                        <option>Parent</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Gender</label>
                                    <div class="flex gap-4 mt-2">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Male</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Female</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Other</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-label-md text-on-surface">Special Health Requirements
                                    (Optional)</label>
                                <textarea
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                    placeholder="List any chronic conditions or allergies..." rows="3"></textarea>
                            </div>
                        </div>
                    </section>
                </div>
                <!-- Right: Document Upload & Status -->
                <div class="lg:col-span-5 space-y-gutter">
                    <!-- Upload Card -->
                    <section
                        class="bg-surface-container-lowest p-8 rounded-xl ambient-shadow border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-surface-container pb-4">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="cloud_upload">cloud_upload</span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface">Supporting Documents</h2>
                        </div>
                        <div class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center text-center group hover:border-primary hover:bg-surface-container transition-all cursor-pointer"
                            id="drop-zone">
                            <div
                                class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-primary text-3xl"
                                    data-icon="upload_file">upload_file</span>
                            </div>
                            <p class="font-label-md text-label-md text-on-surface">Drag and drop birth certificates or
                                legal IDs</p>
                            <p class="text-body-sm text-outline mt-1">PDF, JPG, or PNG (Max 5MB)</p>
                            <button
                                class="mt-4 px-6 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-opacity-90 transition-all">Browse
                                Files</button>
                        </div>
                        <!-- Status List -->
                        <div class="mt-8 space-y-4">
                            <div
                                class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="description">description</span>
                                    <div>
                                        <p class="text-label-md font-label-md text-on-surface">Birth_Certificate_JD.pdf
                                        </p>
                                        <p class="text-label-sm font-label-sm text-outline">2.4 MB</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-primary-fixed px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-primary text-sm"
                                        data-icon="check_circle"
                                        style="font-variation-settings: 'FILL' 1">check_circle</span>
                                    <span class="text-label-sm font-label-sm text-on-primary-fixed">Uploaded</span>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant opacity-70">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline"
                                        data-icon="id_card">id_card</span>
                                    <div>
                                        <p class="text-label-md font-label-md text-outline">Legal Guardianship Proof
                                        </p>
                                        <p class="text-label-sm font-label-sm text-outline">Required for non-biological
                                            wards</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-surface-container-high px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-outline text-sm"
                                        data-icon="error">error</span>
                                    <span class="text-label-sm font-label-sm text-outline">Missing</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Helpful Tips Card -->
                    <section class="bg-primary-container p-6 rounded-xl border border-primary-fixed-dim">
                        <div class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-on-primary-container"
                                data-icon="lightbulb">lightbulb</span>
                            <div>
                                <h3 class="font-label-md text-label-md text-on-primary-container">Important Notice</h3>
                                <p class="text-body-sm text-on-primary-container mt-1 opacity-90">Please ensure that
                                    the scanned copies of the birth certificate are clear and legible. Documents with
                                    blurred text or cropped edges may be rejected during the verification process.</p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
            <!-- Action Buttons Footer -->
            <div
                class="mt-12 flex flex-col md:flex-row items-center justify-between gap-6 pt-8 border-t border-outline-variant">
                <button class="flex items-center gap-2 text-primary font-label-md text-label-md hover:underline">
                    <span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
                    Back to Ward Details
                </button>
                <div class="flex gap-4 w-full md:w-auto">
                    <button
                        class="flex-1 md:flex-none px-8 py-3 rounded-lg border border-primary text-primary font-label-md text-label-md hover:bg-primary-fixed transition-all">Save
                        as Draft</button>
                    <button
                        class="flex-1 md:flex-none px-12 py-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md shadow-lg hover:shadow-xl hover:translate-y-[-2px] transition-all">Next:
                        Review Application</button>
                </div>
            </div>
        </div>
    </main>
    <!-- Visual Polish: Background Elements -->
    <div class="fixed top-0 right-0 -z-10 opacity-5 pointer-events-none">
        <svg fill="none" height="600" viewbox="0 0 600 600" width="600" xmlns="http://www.w3.org/2000/svg">
            <circle cx="300" cy="300" fill="url(#paint0_radial)" r="300"></circle>
            <defs>
                <radialgradient cx="0" cy="0"
                    gradienttransform="translate(300 300) rotate(90) scale(300)" gradientunits="userSpaceOnUse"
                    id="paint0_radial" r="1">
                    <stop stop-color="#000666"></stop>
                    <stop offset="1" stop-color="#000666" stop-opacity="0"></stop>
                </radialgradient>
            </defs>
        </svg>
    </div>
    <script>
        // Simple Interaction logic
        const dropZone = document.getElementById('drop-zone');

        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('bg-primary-fixed');
            dropZone.classList.add('border-primary');
        });

        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('bg-primary-fixed');
            dropZone.classList.remove('border-primary');
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('bg-primary-fixed');
            dropZone.classList.remove('border-primary');
            alert('File received! (Interaction simulation)');
        });
    </script>
</body>

</html>
