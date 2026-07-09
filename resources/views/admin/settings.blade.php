<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>University Portal Admin - System Config</title>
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
                        "on-primary-container": "#8690ee",
                        "inverse-surface": "#2d3133",
                        "on-primary-fixed-variant": "#343d96",
                        "surface-tint": "#4c56af",
                        "on-tertiary": "#ffffff",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary": "#ffffff",
                        "background": "#f8f9fb",
                        "tertiary-fixed-dim": "#e9c400",
                        "outline-variant": "#c6c5d4",
                        "on-secondary-container": "#fffbff",
                        "surface-container-highest": "#e0e3e5",
                        "tertiary-fixed": "#ffe170",
                        "surface-dim": "#d8dadc",
                        "secondary": "#b6171e",
                        "primary-container": "#1a237e",
                        "on-surface": "#191c1e",
                        "tertiary-container": "#c9a800",
                        "secondary-fixed": "#ffdad6",
                        "secondary-container": "#da3433",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-secondary-fixed": "#410003",
                        "primary-fixed": "#e0e0ff",
                        "surface-container": "#eceef0",
                        "error-container": "#ffdad6",
                        "on-tertiary-fixed": "#221b00",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-surface-variant": "#454652",
                        "on-error-container": "#93000a",
                        "inverse-primary": "#bdc2ff",
                        "surface-container-high": "#e6e8ea",
                        "on-background": "#191c1e",
                        "on-primary-fixed": "#000767",
                        "surface-container-low": "#f2f4f6",
                        "surface-container-lowest": "#ffffff",
                        "inverse-on-surface": "#eff1f3",
                        "outline": "#767683",
                        "on-secondary-fixed-variant": "#930010",
                        "surface-bright": "#f8f9fb",
                        "on-tertiary-container": "#4c3e00",
                        "surface": "#f8f9fb",
                        "tertiary": "#705d00",
                        "error": "#ba1a1a",
                        "primary": "#000666",
                        "on-primary": "#ffffff",
                        "on-error": "#ffffff",
                        "surface-variant": "#e0e3e5"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "base": "8px",
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "gutter": "24px"
                    },
                    "fontFamily": {
                        "headline-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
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
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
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
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .standard-shadow {
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.1);
        }
    </style>
</head>

<body class="bg-background text-on-surface">
    <!-- TopNavBar -->
    <header
        class="fixed top-0 left-0 w-full z-50 bg-surface-container-lowest border-b border-outline-variant shadow-sm h-16">
        <div class="flex justify-between items-center w-full px-margin-desktop py-base max-w-max-width mx-auto h-full">
            <div class="flex items-center gap-4">
                <span class="font-headline-md text-headline-md font-bold text-primary">University Portal Admin</span>
            </div>
            <div class="flex items-center gap-6">
                <div class="relative hidden md:block">
                    <input
                        class="pl-10 pr-4 py-2 rounded-lg border border-outline-variant bg-surface-container-low focus:ring-2 focus:ring-primary-fixed focus:outline-none text-body-sm w-64"
                        placeholder="Search config..." type="text" />
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                </div>
                <div class="flex items-center gap-4">
                    <span
                        class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container-high p-2 rounded-full transition-colors"
                        data-icon="notifications">notifications</span>
                    <span
                        class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:bg-surface-container-high p-2 rounded-full transition-colors"
                        data-icon="help_outline">help_outline</span>
                    <div class="w-8 h-8 rounded-full overflow-hidden border border-outline-variant">
                        <img class="w-full h-full object-cover"
                            data-alt="A professional headshot of a university administrator, dressed in business attire with a neutral, soft-lit background. The lighting is warm and clear, suggesting a high-trust, institutional setting. The image uses a clean, high-definition aesthetic consistent with a modern corporate portal."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuA4SkbxbqGJbZ6Gds7yVjRE5089tlEd2zc5G_ItjcNzKZf1dY4-jvQqnTIhrjR-TWbu1_8XPadTrkXvRTqQDGW4ALl0cCiF1pl6Aj9twM3dHGcjCRUYU1Oc7p5RiJ0xFFK6NzxYvnbaL_PNq9Tov6RE6YRTcoQ7qOPucfXDb-UgtqUI2TmAXU9EWKvUc9p8RI5Ym5ss-OcdiNMv3KrFeTxBRP1llLskKS0ZBOAs2PGpKKUpabTM5rlfkUVBk93fPvzdW39-bBUg4mY" />
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- SideNavBar -->
    <aside
        class="h-full w-64 fixed left-0 top-0 pt-20 bg-surface-container-low border-r border-outline-variant flex flex-col p-4 gap-2 z-40 hidden md:flex">
        <div class="px-4 mb-6">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined"
                        style="font-variation-settings: 'FILL' 1;">account_balance</span>
                </div>
                <div>
                    <h2 class="font-headline-sm text-label-md text-primary font-bold">Admin Panel</h2>
                    <p class="text-[10px] text-on-surface-variant uppercase tracking-wider">Institutional Control</p>
                </div>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a class="flex items-center gap-3 px-4 py-3 text-primary font-bold bg-primary-fixed rounded-full transition-all scale-95"
                href="#">
                <span class="material-symbols-outlined" data-icon="settings">settings</span>
                <span class="font-label-md">System Config</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-full transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="group">group</span>
                <span class="font-label-md text-label-md">User Roles</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-full transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="security">security</span>
                <span class="font-label-md text-label-md">Security</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-full transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="notifications_active">notifications_active</span>
                <span class="font-label-md text-label-md">Notifications</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest rounded-full transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="palette">palette</span>
                <span class="font-label-md text-label-md">Branding</span>
            </a>
        </nav>
        <div class="mt-auto pt-6 border-t border-outline-variant space-y-1">
            <button
                class="w-full mb-4 py-2 bg-primary text-on-primary rounded-lg font-label-md hover:bg-primary-container transition-colors">
                Audit Logs
            </button>
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:text-on-surface transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="menu_book">menu_book</span>
                <span class="font-label-md text-label-md">Documentation</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:text-on-surface transition-all"
                href="#">
                <span class="material-symbols-outlined" data-icon="contact_support">contact_support</span>
                <span class="font-label-md text-label-md">Support</span>
            </a>
        </div>
    </aside>
    <!-- Main Content Area -->
    <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="max-w-5xl mx-auto">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">System Settings &amp; Configuration</h1>
                    <p class="text-body-md text-on-surface-variant mt-1">Manage global institutional parameters and
                        security protocols.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2.5 border border-primary text-primary rounded-lg font-label-md hover:bg-surface-container-high transition-colors">Discard</button>
                    <button
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:bg-primary-container transition-all active:scale-95 standard-shadow flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">save</span>
                        Save Changes
                    </button>
                </div>
            </div>
            <!-- Settings Grid (Asymmetric Bento-style) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                <!-- Section 1: General Preferences -->
                <section
                    class="md:col-span-8 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="settings_applications">settings_applications</span>
                        <h3 class="font-headline-sm text-headline-sm">General Preferences</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Institution Name</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md"
                                type="text" value="St. Edwards Global University" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Academic Year</label>
                            <select
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md">
                                <option>2023-2024 (Current)</option>
                                <option>2024-2025 (Planning)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Primary Contact Email</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md"
                                type="email" value="admin@st-edwards.edu" />
                            <p class="text-[11px] text-on-surface-variant">System-wide notifications will be routed
                                through this address.</p>
                        </div>
                    </div>
                </section>
                <!-- Section 4: Maintenance (Quick Access) -->
                <section
                    class="md:col-span-4 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant flex flex-col">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-secondary"
                            data-icon="construction">construction</span>
                        <h3 class="font-headline-sm text-headline-sm">Maintenance</h3>
                    </div>
                    <div class="space-y-6 flex-1">
                        <div
                            class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg border border-outline-variant">
                            <div>
                                <p class="font-label-md text-on-surface">Maintenance Mode</p>
                                <p class="text-[12px] text-on-surface-variant">Restrict portal access</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" value="" />
                                <div
                                    class="w-11 h-6 bg-outline rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-secondary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all">
                                </div>
                            </label>
                        </div>
                        <button
                            class="w-full py-3 flex items-center justify-center gap-2 border border-outline text-on-surface rounded-lg font-label-md hover:bg-surface-container-high transition-colors">
                            <span class="material-symbols-outlined">analytics</span>
                            Access System Logs
                        </button>
                    </div>
                    <div class="mt-6 p-3 bg-secondary-fixed text-on-secondary-fixed rounded-lg text-center">
                        <p class="text-[11px] font-bold">LATEST BACKUP: 4 HOURS AGO</p>
                    </div>
                </section>
                <!-- Section 2: Security Settings -->
                <section
                    class="md:col-span-6 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="verified_user">verified_user</span>
                        <h3 class="font-headline-sm text-headline-sm">Security Settings</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">vibration</span>
                                <div>
                                    <p class="font-label-md text-on-surface">Two-Factor Authentication</p>
                                    <p class="text-body-sm text-on-surface-variant">Required for all faculty and admins
                                    </p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input checked="" class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-11 h-6 bg-outline rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all">
                                </div>
                            </label>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Password Complexity</label>
                            <div class="flex gap-2">
                                <button
                                    class="flex-1 py-2 text-center text-label-md border border-outline-variant rounded-lg hover:bg-surface-container-high transition-all">Standard</button>
                                <button
                                    class="flex-1 py-2 text-center text-label-md border-2 border-primary bg-primary-fixed text-primary rounded-lg font-bold">Complex</button>
                                <button
                                    class="flex-1 py-2 text-center text-label-md border border-outline-variant rounded-lg hover:bg-surface-container-high transition-all">Extreme</button>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Session Timeout (Minutes)</label>
                            <input class="w-full accent-primary" max="120" min="15" type="range"
                                value="60" />
                            <div class="flex justify-between text-[11px] text-on-surface-variant font-bold">
                                <span>15m</span>
                                <span class="text-primary">60 MINUTES</span>
                                <span>120m</span>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section 3: Branding -->
                <section
                    class="md:col-span-6 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-tertiary" data-icon="brush">brush</span>
                        <h3 class="font-headline-sm text-headline-sm">Branding</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="flex flex-col gap-4">
                            <p class="font-label-md text-on-surface-variant">Institutional Color Palette</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg">
                                    <div class="w-8 h-8 rounded bg-[#1a237e] border border-outline"></div>
                                    <div>
                                        <p class="text-[11px] font-bold text-on-surface-variant">PRIMARY NAVY</p>
                                        <p class="text-[12px]">#1A237E</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg">
                                    <div class="w-8 h-8 rounded bg-[#b6171e] border border-outline"></div>
                                    <div>
                                        <p class="text-[11px] font-bold text-on-surface-variant">SECONDARY RED</p>
                                        <p class="text-[12px]">#B6171E</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">University Crest</label>
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center gap-3 hover:border-primary transition-colors cursor-pointer group">
                                <div
                                    class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[32px]">upload_file</span>
                                </div>
                                <div class="text-center">
                                    <p class="font-label-md text-on-surface">Click to upload or drag and drop</p>
                                    <p class="text-[11px] text-on-surface-variant">SVG, PNG, JPG (max. 5MB)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Info Footer -->
            <footer
                class="mt-12 flex flex-col md:flex-row justify-between items-center text-on-surface-variant text-[12px] gap-4">
                <p>© 2024 University Portal Systems. All rights reserved.</p>
                <div class="flex gap-6">
                    <a class="hover:text-primary" href="#">System Status: <span
                            class="text-emerald-600 font-bold">Operational</span></a>
                    <a class="hover:text-primary underline" href="#">Privacy Policy</a>
                    <a class="hover:text-primary underline" href="#">Security Audit</a>
                </div>
            </footer>
        </div>
    </main>
    <script>
        // Simple micro-interaction for buttons
        document.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const ripple = document.createElement('div');
                ripple.className = 'absolute bg-white/20 rounded-full animate-ping';
                ripple.style.width = '10px';
                ripple.style.height = '10px';
                this.appendChild(ripple);
                setTimeout(() => ripple.remove(), 500);
            });
        });

        // Theme Toggle (Simplified Placeholder)
        function toggleTheme() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
</body>

</html>
