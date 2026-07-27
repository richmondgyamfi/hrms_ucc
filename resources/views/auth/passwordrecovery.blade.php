<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Password Recovery | University Admin Portal</title>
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
                        "on-tertiary-fixed-variant": "#544600",
                        "secondary-fixed-dim": "#ffb3ac",
                        "inverse-on-surface": "#eff1f3",
                        "surface-container-lowest": "#ffffff",
                        "inverse-surface": "#2d3133",
                        "surface-container-low": "#f2f4f6",
                        "secondary-fixed": "#ffdad6",
                        "on-error": "#ffffff",
                        "on-surface-variant": "#454652",
                        "outline-variant": "#c6c5d4",
                        "surface-container-high": "#e6e8ea",
                        "surface-bright": "#f8f9fb",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed": "#410003",
                        "on-primary": "#ffffff",
                        "surface-dim": "#d8dadc",
                        "on-tertiary-container": "#4c3e00",
                        "inverse-primary": "#bdc2ff",
                        "on-secondary-container": "#fffbff",
                        "tertiary": "#705d00",
                        "secondary-container": "#da3433",
                        "on-primary-fixed-variant": "#343d96",
                        "error-container": "#ffdad6",
                        "primary-container": "#1a237e",
                        "on-tertiary-fixed": "#221b00",
                        "primary": "#000666",
                        "on-tertiary": "#ffffff",
                        "tertiary-container": "#c9a800",
                        "on-error-container": "#93000a",
                        "tertiary-fixed": "#ffe170",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-fixed-dim": "#e9c400",
                        "surface-container-highest": "#e0e3e5",
                        "surface-variant": "#e0e3e5",
                        "on-primary-fixed": "#000767",
                        "error": "#ba1a1a",
                        "surface-container": "#eceef0",
                        "outline": "#767683",
                        "background": "#f8f9fb",
                        "surface-tint": "#4c56af",
                        "surface": "#f8f9fb",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-surface": "#191c1e",
                        "on-background": "#191c1e",
                        "secondary": "#b6171e",
                        "primary-fixed": "#e0e0ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "max-width": "1440px",
                        "gutter": "24px",
                        "base": "8px",
                        "margin-mobile": "16px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "body-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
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
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
                            "fontWeight": "400"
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
        body {
            font-family: 'Inter', sans-serif;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .step-transition {
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .hidden-step {
            opacity: 0;
            transform: translateX(20px);
            pointer-events: none;
            position: absolute;
        }

        .active-step {
            opacity: 1;
            transform: translateX(0);
            position: relative;
        }
    </style>
</head>

<body class="bg-background text-on-background min-h-screen flex items-center justify-center p-4">
    <!-- Background Decoration -->
    <div class="fixed inset-0 overflow-hidden -z-10 pointer-events-none">
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-primary-fixed opacity-20 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-secondary-fixed opacity-20 rounded-full blur-3xl"></div>
    </div>
    <!-- Main Recovery Container -->
    <main class="w-full max-w-[480px]">
        <div
            class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] overflow-hidden border border-outline-variant">
            <!-- Top Branding Header -->
            <div class="p-8 pb-4 flex flex-col items-center">
                <img alt="University Logo" class="h-20 w-auto mb-6"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBI8N2zxbtHrafoobNNTv1Wg6KGXBTC0R7OTXGLQOsqc3RdxRcBaU28ikBwIAiGFaBkGS1KZaqAUAsScGG6g63q81frPSK2uqKitGyHUNJUCAuX72AjR1dU2Rvlche5ZE9zF4qfIdBP4OwhdYG6tqqlfwcbV4C74FnXaaDFG97IaV4Zh_VD01uNVAh9jKfxuSfAuxnmETZ89fQkWf_wqiPxLeQhZW9cZ6ari5sMpD_6fXcYl8jbrBj_lJlPq_0xdpUt-J5iKuLiuWA" />
                <h1 class="font-headline-md text-headline-md text-primary">Password Recovery</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-2 text-center">Secure access to the
                    University Admin Portal</p>
            </div>
            <!-- Recovery Canvas -->
            <div class="relative p-8 pt-4 overflow-hidden">
                <!-- STEP 1: Email Input -->
                <div class="step-transition active-step space-y-6" id="step-1">
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Enter your staff number. If it has an email on file, we'll send a secure link to reset your
                        password.
                    </p>

                    @if (session('status'))
                        <div class="p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-body-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.recovery.send') }}" class="w-full space-y-4"
                        id="recovery-form">
                        @csrf
                        <div class="space-y-2">
                            <label class="block font-label-md text-label-md text-on-surface" for="username">Staff
                                Number</label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">badge</span>
                                <input
                                    class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-tertiary-fixed focus:border-primary transition-all font-body-md text-body-md"
                                    id="username" name="username" value="{{ old('username') }}" placeholder="e.g. 12345"
                                    required autofocus type="text" />
                            </div>
                            @error('username')
                                <p class="font-body-sm text-body-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <button
                            class="w-full py-4 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:opacity-90 active:scale-[0.98] transition-all flex justify-center items-center gap-2"
                            type="submit">
                            Send Reset Link
                            <span class="material-symbols-outlined">arrow_forward</span>
                        </button>
                    </form>
                    <div class="flex justify-center">
                        <a class="font-label-md text-label-md text-primary hover:underline flex items-center gap-1"
                            href="#">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                            Back to Login
                        </a>
                    </div>
                </div>
                <!-- STEP 2: New Password Input (Visualized as Success/Next Phase) -->
                <div class="step-transition hidden-step space-y-6" id="step-2">
                    <div class="bg-primary-fixed/30 p-4 rounded-lg flex gap-3 border border-primary-fixed">
                        <span class="material-symbols-outlined text-primary"
                            style="font-variation-settings: 'FILL' 1;">verified</span>
                        <p class="font-body-sm text-body-sm text-on-primary-fixed-variant">
                            Reset link sent! Please check your inbox. If you've received the code, you can now set your
                            new password below.
                        </p>
                    </div>
                    <div class="space-y-4">
                        <div class="space-y-2">
                            <label class="block font-label-md text-label-md text-on-surface" for="new-password">New
                                Password</label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                                <input
                                    class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-tertiary-fixed focus:border-primary transition-all font-body-md text-body-md"
                                    id="new-password" placeholder="••••••••••••" type="password" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="block font-label-md text-label-md text-on-surface"
                                for="confirm-password">Confirm New Password</label>
                            <div class="relative">
                                <span
                                    class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock_reset</span>
                                <input
                                    class="w-full pl-10 pr-4 py-3 bg-surface-container-low border border-outline-variant rounded-lg focus:outline-none focus:ring-2 focus:ring-tertiary-fixed focus:border-primary transition-all font-body-md text-body-md"
                                    id="confirm-password" placeholder="••••••••••••" type="password" />
                            </div>
                        </div>
                    </div>
                    <!-- Security Tips Card -->
                    <div class="p-4 bg-surface-container-high rounded-lg border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-primary mb-2 flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">security</span>
                            Security Requirements
                        </h3>
                        <ul class="space-y-1">
                            <li class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-tertiary text-[14px]">check_circle</span>
                                At least 12 characters long
                            </li>
                            <li class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-tertiary text-[14px]">check_circle</span>
                                Mix of uppercase, numbers &amp; symbols
                            </li>
                            <li class="flex items-center gap-2 font-label-sm text-label-sm text-on-surface-variant">
                                <span class="material-symbols-outlined text-tertiary text-[14px]">check_circle</span>
                                Do not use common administrative words
                            </li>
                        </ul>
                    </div>
                    <button
                        class="w-full py-4 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:opacity-90 active:scale-[0.98] transition-all"
                        onclick="handleSuccess()">
                        Reset Password
                    </button>
                    <button
                        class="w-full py-2 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors"
                        onclick="goToStep(1)">
                        Cancel and Go Back
                    </button>
                </div>
                <!-- SUCCESS STATE -->
                <div class="step-transition hidden-step text-center space-y-6" id="success-state">
                    <div class="flex justify-center">
                        <div class="w-20 h-20 bg-tertiary/10 rounded-full flex items-center justify-center">
                            <span class="material-symbols-outlined text-tertiary text-[48px]"
                                style="font-variation-settings: 'FILL' 1;">task_alt</span>
                        </div>
                    </div>
                    <div>
                        <h2 class="font-headline-sm text-headline-sm text-on-surface">Password Updated</h2>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-2">Your administrative
                            credentials have been successfully updated. You can now log in to the portal.</p>
                    </div>
                    <button
                        class="w-full py-4 bg-primary text-on-primary font-label-md text-label-md rounded-lg shadow-sm hover:opacity-90 transition-all">
                        Proceed to Login
                    </button>
                </div>
            </div>
        </div>
        <!-- System Status Footer -->
        <footer class="mt-8 flex flex-col md:flex-row justify-between items-center px-4 gap-4">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 bg-[#4CAF50] rounded-full animate-pulse"></div>
                <span class="font-label-sm text-label-sm text-on-surface-variant">Authentication Systems
                    Operational</span>
            </div>
            <div class="flex gap-4">
                <a class="font-label-sm text-label-sm text-outline hover:text-primary transition-colors"
                    href="#">Privacy Policy</a>
                <a class="font-label-sm text-label-sm text-outline hover:text-primary transition-colors"
                    href="#">Help Desk</a>
            </div>
        </footer>
    </main>
    <script>
        function goToStep(stepNumber) {
            const steps = ['step-1', 'step-2', 'success-state'];
            steps.forEach(stepId => {
                const el = document.getElementById(stepId);
                el.classList.add('hidden-step');
                el.classList.remove('active-step');
            });

            const activeEl = document.getElementById(`step-${stepNumber}`);
            activeEl.classList.remove('hidden-step');
            activeEl.classList.add('active-step');
        }

        function handleSuccess() {
            const steps = ['step-1', 'step-2'];
            steps.forEach(stepId => {
                const el = document.getElementById(stepId);
                el.classList.add('hidden-step');
                el.classList.remove('active-step');
            });

            const successEl = document.getElementById('success-state');
            successEl.classList.remove('hidden-step');
            successEl.classList.add('active-step');
        }
    </script>
</body>

</html>
