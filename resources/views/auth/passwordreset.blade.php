<!DOCTYPE html>

<html lang="en" class="light">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Reset Password | University Portal</title>
    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet" />
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-bright": "#f8f9fb",
                        "error": "#ba1a1a",
                        "secondary-fixed": "#ffdad6",
                        "on-tertiary-container": "#4c3e00",
                        "tertiary-fixed-dim": "#e9c400",
                        "secondary": "#b6171e",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed": "#410003",
                        "on-tertiary": "#ffffff",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-primary": "#bdc2ff",
                        "surface": "#f8f9fb",
                        "secondary-container": "#da3433",
                        "on-surface": "#191c1e",
                        "inverse-surface": "#2d3133",
                        "on-error": "#ffffff",
                        "surface-container-high": "#e6e8ea",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-primary-container": "#8690ee",
                        "on-tertiary-fixed": "#221b00",
                        "on-error-container": "#93000a",
                        "surface-container-low": "#f2f4f6",
                        "outline": "#767683",
                        "primary-fixed": "#e0e0ff",
                        "primary-container": "#1a237e",
                        "surface-dim": "#d8dadc",
                        "surface-tint": "#4c56af",
                        "surface-container-highest": "#e0e3e5",
                        "on-primary": "#ffffff",
                        "outline-variant": "#c6c5d4",
                        "primary": "#000666",
                        "surface-variant": "#e0e3e5",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-fixed": "#000767",
                        "error-container": "#ffdad6",
                        "tertiary-fixed": "#ffe170",
                        "on-surface-variant": "#454652",
                        "inverse-on-surface": "#eff1f3",
                        "background": "#f8f9fb",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-background": "#191c1e",
                        "tertiary": "#705d00",
                        "tertiary-container": "#c9a800",
                        "surface-container": "#eceef0",
                        "on-secondary-container": "#fffbff",
                        "on-secondary": "#ffffff",
                        "on-secondary-fixed-variant": "#930010"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "margin-desktop": "32px",
                        "gutter": "24px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "label-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "body-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-md": ["14px", {
                            "lineHeight": "16px",
                            "letterSpacing": "0.05em",
                            "fontWeight": "600"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "headline-sm": ["20px", {
                            "lineHeight": "28px",
                            "fontWeight": "600"
                        }],
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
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
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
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
        }

        .auth-card-shadow {
            box-shadow: 0 4px 12px rgba(0, 6, 102, 0.1);
        }

        .strength-bar {
            transition: width 0.3s ease-in-out, background-color 0.3s ease;
        }
    </style>
</head>

<body class="bg-surface-bright font-body-md text-on-surface min-h-screen flex flex-col">
    <!-- Header Navigation Shell (Contextually filtered as TopNavBar in portal but simplified for Auth flow) -->
    <header class="w-full top-0 bg-surface border-b border-outline-variant">
        <div class="flex justify-between items-center h-16 px-margin-desktop max-w-max-width mx-auto">
            <div class="flex items-center gap-4">
                <div class="h-10 w-10 bg-primary rounded-lg flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined"
                        style="font-variation-settings: 'FILL' 1;">account_balance</span>
                </div>
                <span class="font-headline-md text-headline-md font-bold text-primary">UCC HRMS Portal</span>
            </div>
            <div class="hidden md:flex items-center gap-6">
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">language</span>
                <span
                    class="material-symbols-outlined text-on-surface-variant cursor-pointer hover:text-primary transition-colors">help_outline</span>
            </div>
        </div>
    </header>
    <main class="flex-grow flex items-center justify-center py-12 px-margin-mobile">
        <!-- Auth Card Container -->
        <div
            class="w-full max-w-[480px] bg-surface-container-lowest rounded-xl auth-card-shadow p-8 md:p-10 border border-outline-variant/30 relative overflow-hidden">
            <!-- Decorative Brand Accent -->
            <div class="absolute top-0 left-0 w-full h-1.5 bg-primary"></div>
            <div class="flex flex-col items-center text-center mb-8">
                <img class="h-16 w-auto mb-6"
                    data-alt="A professional university heraldic crest or seal in deep navy and gold metallic finish, centered against a clean white background. The emblem features intricate scholarly symbols such as an open book, a torch of knowledge, and a laurel wreath, reflecting academic tradition and institutional authority. High-end graphic design with subtle embossing effects."
                    src="{{ asset('/ucc_logo.png') }}" alt="UCC Logo">
                <h1 class="font-headline-lg text-headline-lg text-primary mb-2">Create New Password</h1>
                <p class="font-body-md text-body-md text-on-surface-variant px-4">Please choose a strong password to
                    secure your institutional account.</p>
            </div>
            @if ($errors->any())
                <div class="mb-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-body-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="space-y-6" id="reset-password-form" method="POST"
                action="{{ route('password.reset.confirm') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}" />
                <input type="hidden" name="username" value="{{ $username }}" />
                <!-- New Password Field -->
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="new-password">New
                        Password</label>
                    <div class="relative">
                        <input
                            class="w-full h-12 px-4 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-tertiary focus:border-primary transition-all outline-none"
                            id="new-password" name="password" oninput="checkPasswordStrength(this.value)"
                            placeholder="••••••••" required type="password" />
                        <button
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary p-1"
                            onclick="toggleVisibility('new-password')" type="button">
                            <span class="material-symbols-outlined text-[20px]" id="eye-icon-new">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Password Strength Indicator -->
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="font-label-sm text-label-sm text-on-surface-variant">Security Strength</span>
                        <span class="font-label-sm text-label-sm text-on-surface-variant"
                            id="strength-label">Weak</span>
                    </div>
                    <div class="h-1.5 w-full bg-surface-container-high rounded-full overflow-hidden">
                        <div class="strength-bar h-full w-0 bg-error" id="strength-bar"></div>
                    </div>
                    <ul class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2">
                        <li class="flex items-center gap-2 text-on-surface-variant transition-colors duration-200"
                            id="req-length">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span class="font-label-sm text-label-sm">8+ characters</span>
                        </li>
                        <li class="flex items-center gap-2 text-on-surface-variant transition-colors duration-200"
                            id="req-upper">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span class="font-label-sm text-label-sm">Uppercase letter</span>
                        </li>
                        <li class="flex items-center gap-2 text-on-surface-variant transition-colors duration-200"
                            id="req-number">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span class="font-label-sm text-label-sm">One number</span>
                        </li>
                        <li class="flex items-center gap-2 text-on-surface-variant transition-colors duration-200"
                            id="req-special">
                            <span class="material-symbols-outlined text-[16px]">check_circle</span>
                            <span class="font-label-sm text-label-sm">Special character</span>
                        </li>
                    </ul>
                </div>
                <!-- Confirm Password Field -->
                <div class="space-y-2">
                    <label class="block font-label-md text-label-md text-on-surface" for="confirm-password">Confirm New
                        Password</label>
                    <div class="relative">
                        <input
                            class="w-full h-12 px-4 bg-surface-container-low border border-outline-variant rounded-lg focus:ring-2 focus:ring-tertiary focus:border-primary transition-all outline-none"
                            id="confirm-password" name="password_confirmation" placeholder="••••••••" required
                            type="password" />
                        <button
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary p-1"
                            onclick="toggleVisibility('confirm-password')" type="button">
                            <span class="material-symbols-outlined text-[20px]" id="eye-icon-confirm">visibility</span>
                        </button>
                    </div>
                </div>

                <button
                    class="w-full h-12 bg-primary text-on-primary font-label-md text-label-md rounded-lg hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2"
                    type="submit">
                    <span>Reset Password</span>
                    <span class="material-symbols-outlined">lock_reset</span>
                </button>
                <div class="text-center pt-2">
                    <a class="inline-flex items-center gap-2 font-label-md text-label-md text-primary hover:underline underline-offset-4 transition-all"
                        href="#">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        Back to Login
                    </a>
                </div>
            </form>
        </div>
    </main>
    <!-- Shared Component: Footer -->
    <footer class="w-full bottom-0 bg-surface-container-low border-t border-outline-variant">
        <div
            class="flex flex-col md:flex-row justify-between items-center py-base px-margin-desktop max-w-max-width mx-auto gap-4">
            <div class="flex items-center gap-2">
                <span class="font-label-md text-label-md font-semibold text-primary">University Administration</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant hidden md:inline">|</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant">© 2024 University Administration. All
                    rights reserved.</span>
            </div>
            <div class="flex items-center gap-6">
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors underline-offset-4"
                    href="#">Privacy Policy</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors underline-offset-4"
                    href="#">Support Center</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors underline-offset-4"
                    href="#">IT Standards</a>
            </div>
        </div>
    </footer>
    <script>
        function toggleVisibility(id) {
            const input = document.getElementById(id);
            const icon = document.getElementById('eye-icon-' + (id.includes('confirm') ? 'confirm' : 'new'));
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerText = 'visibility_off';
            } else {
                input.type = 'password';
                icon.innerText = 'visibility';
            }
        }

        function checkPasswordStrength(val) {
            const bar = document.getElementById('strength-bar');
            const label = document.getElementById('strength-label');
            const reqs = {
                length: val.length >= 8,
                upper: /[A-Z]/.test(val),
                number: /[0-9]/.test(val),
                special: /[^A-Za-z0-9]/.test(val)
            };

            // Update UI requirements
            updateReq('req-length', reqs.length);
            updateReq('req-upper', reqs.upper);
            updateReq('req-number', reqs.number);
            updateReq('req-special', reqs.special);

            const score = Object.values(reqs).filter(Boolean).length;

            const levels = [{
                    width: '0%',
                    color: 'bg-error',
                    text: 'Weak'
                },
                {
                    width: '25%',
                    color: 'bg-error',
                    text: 'Weak'
                },
                {
                    width: '50%',
                    color: 'bg-tertiary-container',
                    text: 'Fair'
                },
                {
                    width: '75%',
                    color: 'bg-tertiary',
                    text: 'Strong'
                },
                {
                    width: '100%',
                    color: 'bg-primary-container text-on-primary-container',
                    text: 'Excellent'
                }
            ];

            const current = levels[score];
            bar.style.width = current.width;
            bar.className = `strength-bar h-full ${current.color}`;
            label.innerText = current.text;
        }

        function updateReq(id, isValid) {
            const el = document.getElementById(id);
            if (isValid) {
                el.classList.remove('text-on-surface-variant');
                el.classList.add('text-primary');
            } else {
                el.classList.add('text-on-surface-variant');
                el.classList.remove('text-primary');
            }
        }
    </script>
</body>

</html>
