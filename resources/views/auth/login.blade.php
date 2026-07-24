<!DOCTYPE html>

<html lang="en" class="light">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Login | UCC HRMS</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&amp;display=swap"
        rel="stylesheet" />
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
                        "on-tertiary-fixed-variant": "#7c2e00",
                        "background": "#faf8ff",
                        "tertiary-fixed-dim": "#ffb695",
                        "tertiary": "#953a00",
                        "on-primary-fixed": "#00174a",
                        "success": "#16a34a",
                        "surface-container-high": "#e7e7f3",
                        "primary": "#004dc8",
                        "on-secondary-fixed-variant": "#38485d",
                        "surface-dim": "#d9d9e4",
                        "on-secondary-fixed": "#0b1c30",
                        "on-tertiary-fixed": "#351000",
                        "surface-container-highest": "#e1e2ed",
                        "error-container": "#ffdad6",
                        "surface-bright": "#faf8ff",
                        "on-background": "#191b23",
                        "inverse-surface": "#2e3039",
                        "secondary-fixed": "#d3e4fe",
                        "surface-border": "rgba(40, 102, 235, 0.05)",
                        "on-surface-variant": "#434654",
                        "surface-container-low": "#f3f3fe",
                        "primary-fixed-dim": "#b3c5ff",
                        "on-secondary": "#ffffff",
                        "on-error-container": "#93000a",
                        "error": "#ba1a1a",
                        "secondary-fixed-dim": "#b7c8e1",
                        "secondary": "#505f76",
                        "on-primary-fixed-variant": "#003ea6",
                        "warning": "#ca8a04",
                        "secondary-container": "#d0e1fb",
                        "inverse-on-surface": "#f0f0fb",
                        "tertiary-fixed": "#ffdbcc",
                        "outline-variant": "#c3c6d7",
                        "primary-container": "#2866eb",
                        "surface": "#faf8ff",
                        "primary-fixed": "#dbe1ff",
                        "on-surface": "#191b23",
                        "on-error": "#ffffff",
                        "on-secondary-container": "#54647a",
                        "surface-tint": "#0054d8",
                        "surface-variant": "#e1e2ed",
                        "tertiary-container": "#bd4b00",
                        "outline": "#737686",
                        "background-light": "#f6f6f8",
                        "on-tertiary": "#ffffff",
                        "on-primary": "#ffffff",
                        "surface-container": "#ededf8",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#f3f3ff",
                        "inverse-primary": "#b3c5ff",
                        "background-dark": "#111621",
                        "on-tertiary-container": "#fff0eb"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "stack-gap": "2rem",
                        "card-padding": "1.5rem",
                        "page-padding": "2.5rem",
                        "section-gap": "2.5rem",
                        "container-max": "1400px"
                    },
                    "fontFamily": {
                        "headline-md": ["Inter"],
                        "display-xl": ["Inter"],
                        "body-md": ["Inter"],
                        "label-sm": ["Inter"],
                        "label-xs": ["Inter"],
                        "body-lg": ["Inter"]
                    },
                    "fontSize": {
                        "headline-md": ["20px", {
                            "lineHeight": "1.2",
                            "fontWeight": "700"
                        }],
                        "display-xl": ["36px", {
                            "lineHeight": "1.2",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "900"
                        }],
                        "body-md": ["14px", {
                            "lineHeight": "1.4",
                            "fontWeight": "500"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "1",
                            "fontWeight": "700"
                        }],
                        "label-xs": ["10px", {
                            "lineHeight": "1",
                            "fontWeight": "800"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "1.5",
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
            background-color: #f6f6f8;
            -webkit-font-smoothing: antialiased;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }

        .login-card {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(40, 102, 235, 0.05);
        }

        .brand-accent {
            background-color: #00174a;
            /* Institutional Navy */
        }

        .brand-text {
            color: #00174a;
        }

        .gold-accent {
            color: #ca8a04;
            /* Institutional Gold approach */
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-6 bg-background">
    <!-- Background Image -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('/uccbackground.jpg');"></div>
    <!-- Overlay for readability -->
    <div class="absolute inset-0 bg-black/40"></div>

    <!-- Main Container -->
    <main class="relative z-10 w-full max-w-[480px]">
        <!-- Login Card -->
        <div class="login-card bg-surface-container-lowest rounded-xl p-4 md:p-8 transition-all duration-300">
            <!-- Logo Section -->
            <div class="flex flex-col items-center mb-1">
                {{-- get image from public folder --}}
                <img alt="UCC Logo" class="w-10 h-auto mb-1" src="{{ asset('/ucc_logo.png') }}" />
                <h1 class="font-display-xl text-display-xl brand-text text-center">UCC HRMS</h1>
                <p class="font-body-md text-body-md text-secondary mb-1">Human Resource Management Portal</p>
            </div>
            <!-- Login Form -->
            @if ($errors->any())
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 font-body-md text-body-md">
                    {{ $errors->first() }}
                </div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 font-body-md text-body-md">
                    {{ session('error') }}
                </div>
            @endif
            @if (session('status'))
                <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-700 font-body-md text-body-md">
                    {{ session('status') }}
                </div>
            @endif
            <form class="space-y-6" id="loginForm" method="POST" action="{{ route('login.post') }}">
                @csrf
                <!-- Email Field -->
                <div>
                    <label
                        class="block font-label-sm text-label-sm text-on-surface-variant mb-2 uppercase tracking-wider"
                        for="username">Staff Number</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">badge</span>
                        <input
                            class="w-full pl-10 pr-4 py-3 bg-surface-container-low border-none rounded-lg focus:ring-2 focus:ring-primary/20 font-body-md text-body-md transition-all placeholder:text-outline"
                            id="username" name="username" value="{{ old('username') }}" placeholder="e.g. 12345"
                            required autofocus type="text" />
                    </div>
                    @error('username')
                        <p class="mt-2 font-body-sm text-body-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <!-- Password Field -->
                <div>
                    <label
                        class="block font-label-sm text-label-sm text-on-surface-variant mb-2 uppercase tracking-wider"
                        for="password">Password</label>
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline">lock</span>
                        <input
                            class="w-full pl-10 pr-12 py-3 bg-surface-container-low border-none rounded-lg focus:ring-2 focus:ring-primary/20 font-body-md text-body-md transition-all placeholder:text-outline"
                            id="password" name="password" placeholder="••••••••" required="" type="password" />
                        <button
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-outline hover:text-primary transition-colors"
                            type="button">
                            <span class="material-symbols-outlined">visibility</span>
                        </button>
                    </div>
                </div>
                <!-- Remember & Forgot -->
                <div class="flex items-center justify-between">
                    <label class="flex items-center cursor-pointer group">
                        <input class="w-4 h-4 rounded border-outline text-primary focus:ring-primary/30 transition-all"
                            type="checkbox" name="remember" value="1" />
                        <span class="ml-2 font-body-md text-body-md text-secondary group-hover:text-on-surface">Remember
                            me</span>
                    </label>
                    <a class="font-label-sm text-label-sm text-primary hover:underline transition-all"
                        href="{{ route('password.recovery') }}">Forgot password?</a>
                </div>
                <!-- Sign In Button -->
                <button
                    class="w-full py-4 brand-accent text-white font-headline-md text-headline-md rounded-lg shadow-lg shadow-primary/20 hover:opacity-90 active:scale-[0.98] transition-all flex items-center justify-center gap-2"
                    type="submit">
                    <span class="material-symbols-outlined">login</span>
                    Sign In
                </button>
                <!-- Social Login -->
                <a href="{{ url('/auth/google') }}"
                    class="w-full brand-accent hover:bg-primary/90 text-white font-bold py-4 rounded-lg shadow-lg shadow-primary/20 transition-all flex items-center justify-center gap-2 group">
                    <span>Sign in with Google</span>
                    <span class="material-symbols-outlined text-lg group-hover:translate-x-1 transition-transform">
                        arrow_forward
                    </span>
                </a>
                {{-- <button
                    class="w-full py-3 bg-white border border-outline-variant hover:bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface flex items-center justify-center gap-3 transition-all duration-200"
                    type="button">
                    <img alt="Google" class="w-5 h-5"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAMS6U_ePV3BWaaOhT2g3hshzdj4FX-pnLKYLjmn1HAdHdnFAT1fBCnkVHgBNatcBjp_kw8q4TZjKnReY5t_UUT5Q6gopl4Hna_ZAanlrSe8jTV30sdHQWl9NJnsSQ9xyQG9jq4xRKZ9kATkbqdxLL-HS4fxrx6IduI_skgj0mDHDMEw21e62u9RSXbCcl8X1qz1pnEFVGhvcKbxZDEeIk8WRnhz9voSPANESq3Bl8o6Gg5Ea3F7no70IMbAvcgavY7oL6MSBkZLLg" />
                    Sign in with Google
                </button> --}}
            </form>
            <!-- Footer Link -->
            <div class="mt-2 text-center">
                <p class="font-body-md text-body-md text-secondary">
                    Don't have an account?
                    <a class="text-primary font-bold hover:underline transition-all inline-flex items-center gap-1"
                        href="#">
                        Contact HRIS
                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                    </a>
                </p>
                <p class="font-label-xs text-label-xs text-outline">Designed by UCC MIS.</p>

            </div>
        </div>
    </main>
    <script>
        // Submit the form normally; show a spinner while the request is in flight.
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = e.target.querySelector('button[type="submit"]');
            btn.innerHTML =
                '<span class="material-symbols-outlined animate-spin">progress_activity</span> Authenticating...';
            btn.classList.add('opacity-80', 'cursor-not-allowed');
        });

        // Toggle password visibility
        const toggleBtn = document.querySelector('button[type="button"] .material-symbols-outlined');
        const passwordInput = document.getElementById('password');

        document.querySelector('button[type="button"]').addEventListener('click', () => {
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleBtn.textContent = 'visibility_off';
            } else {
                passwordInput.type = 'password';
                toggleBtn.textContent = 'visibility';
            }
        });
    </script>
</body>

</html>
