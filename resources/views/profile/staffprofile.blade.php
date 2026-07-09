<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Staff Profile | Dr. Elena Sterling | University Academic Portal</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&amp;display=swap"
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
                        "on-tertiary-container": "#4c3e00",
                        "secondary-container": "#da3433",
                        "on-secondary": "#ffffff",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#8690ee",
                        "primary": "#000666",
                        "background": "#f8f9fb",
                        "tertiary": "#705d00",
                        "primary-fixed-dim": "#bdc2ff",
                        "on-tertiary-fixed-variant": "#544600",
                        "on-secondary-fixed-variant": "#930010",
                        "tertiary-container": "#c9a800",
                        "on-secondary-fixed": "#410003",
                        "inverse-surface": "#2d3133",
                        "surface-container": "#eceef0",
                        "inverse-on-surface": "#eff1f3",
                        "on-primary-fixed": "#000767",
                        "surface-dim": "#d8dadc",
                        "outline": "#767683",
                        "on-primary": "#ffffff",
                        "primary-container": "#1a237e",
                        "on-surface-variant": "#454652",
                        "surface-container-highest": "#e0e3e5",
                        "on-error": "#ffffff",
                        "on-tertiary-fixed": "#221b00",
                        "on-background": "#191c1e",
                        "error-container": "#ffdad6",
                        "primary-fixed": "#e0e0ff",
                        "secondary-fixed-dim": "#ffb3ac",
                        "on-surface": "#191c1e",
                        "on-tertiary": "#ffffff",
                        "surface-variant": "#e0e3e5",
                        "surface-container-low": "#f2f4f6",
                        "surface-bright": "#f8f9fb",
                        "outline-variant": "#c6c5d4",
                        "secondary": "#b6171e",
                        "on-secondary-container": "#fffbff",
                        "surface-tint": "#4c56af",
                        "surface-container-high": "#e6e8ea",
                        "on-error-container": "#93000a",
                        "surface": "#f8f9fb",
                        "tertiary-fixed": "#ffe170",
                        "secondary-fixed": "#ffdad6",
                        "tertiary-fixed-dim": "#e9c400",
                        "error": "#ba1a1a",
                        "on-primary-fixed-variant": "#343d96",
                        "inverse-primary": "#bdc2ff"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.125rem",
                        "lg": "0.25rem",
                        "xl": "0.5rem",
                        "full": "0.75rem"
                    },
                    "spacing": {
                        "margin-desktop": "32px",
                        "margin-mobile": "16px",
                        "max-width": "1440px",
                        "gutter": "24px",
                        "base": "8px"
                    },
                    "fontFamily": {
                        "headline-lg-mobile": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-md": ["Inter"],
                        "label-md": ["Inter"],
                        "headline-sm": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "body-lg": ["Inter"],
                        "body-sm": ["Inter"]
                    },
                    "fontSize": {
                        "headline-lg-mobile": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "700"
                        }],
                        "body-md": ["16px", {
                            "lineHeight": "24px",
                            "fontWeight": "400"
                        }],
                        "headline-md": ["24px", {
                            "lineHeight": "32px",
                            "fontWeight": "600"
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
                        "headline-lg": ["32px", {
                            "lineHeight": "40px",
                            "letterSpacing": "-0.02em",
                            "fontWeight": "700"
                        }],
                        "label-sm": ["12px", {
                            "lineHeight": "16px",
                            "fontWeight": "500"
                        }],
                        "body-lg": ["18px", {
                            "lineHeight": "28px",
                            "fontWeight": "400"
                        }],
                        "body-sm": ["14px", {
                            "lineHeight": "20px",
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
        }

        .academic-shadow {
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.1);
        }

        .active-tab-indicator {
            position: absolute;
            left: 0;
            width: 4px;
            height: 100%;
            background-color: #1a237e;
            border-radius: 0 4px 4px 0;
        }
    </style>
</head>

<body class="bg-background text-on-surface min-h-screen">
    <!-- TopNavBar -->
    <header class="bg-surface docked full-width top-0 border-b border-outline-variant shadow-sm z-50 sticky">
        <div class="flex justify-between items-center w-full px-margin-desktop max-w-max-width mx-auto h-20">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-12 w-auto object-contain"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCG51ufxlyL5W6m9pakI03hCRYP9vQN7ObbqjDQCA8G4z8FcDanBX1SzPdt01INYGGzGQiMfGVT6Wsz8tgrhqmznDlg-p1LnGdAJYgXTCj2HVvQL9qkLfH5VYrLaIG75KPWlW5cY0btVcbOOmgZs6m9I5DWDMAyFbnGKx_uqZW3cQO4yFkT4kk7U0qBMamDLKzeKf1QQzih80ihuyhDg6lYYSLIGFTPbWMTthFVYtaCos0D8p5AokHScfkWCMPY4TtfFmS_3IUFjno" />
                <span class="font-headline-md text-headline-md font-bold text-primary">University Academic Portal</span>
            </div>
            <nav class="hidden md:flex gap-8">
                <a class="font-headline-sm text-headline-sm text-on-surface-variant hover:text-secondary transition-colors cursor-pointer"
                    href="#">Directory</a>
                <a class="font-headline-sm text-headline-sm text-on-surface-variant hover:text-secondary transition-colors cursor-pointer"
                    href="#">Research</a>
                <a class="font-headline-sm text-headline-sm text-on-surface-variant hover:text-secondary transition-colors cursor-pointer"
                    href="#">Admissions</a>
                <a class="font-headline-sm text-headline-sm text-on-surface-variant hover:text-secondary transition-colors cursor-pointer"
                    href="#">Campus Life</a>
            </nav>
            <div class="flex items-center gap-6">
                <div
                    class="hidden lg:flex items-center bg-surface-container rounded-full px-4 py-2 border border-outline-variant">
                    <span class="material-symbols-outlined text-on-surface-variant mr-2">search</span>
                    <input class="bg-transparent border-none focus:ring-0 text-body-sm w-48"
                        placeholder="Search Directory..." type="text" />
                </div>
                <div class="flex gap-4">
                    <span
                        class="material-symbols-outlined text-primary cursor-pointer transition-transform duration-200 active:scale-95">notifications</span>
                    <span
                        class="material-symbols-outlined text-primary cursor-pointer transition-transform duration-200 active:scale-95">settings</span>
                </div>
                <div class="h-10 w-10 rounded-full overflow-hidden border border-outline-variant">
                    <img class="w-full h-full object-cover"
                        data-alt="A professional headshot of a university staff member in a neutral office setting, wearing corporate attire, soft three-point lighting, light mode aesthetic, high-quality digital photography."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAgZ-vvX7lWWBj6R6MK8iL0caPKPH24PTB3J8Oyza4OBI5RaflJf0Ld2CAJY45-yuGl1U3KatTNNaevy5w2Kl58FaWgLxVGMMXdT2y2w3KntxsyERXeVm3CMyGyuRciSk5daL0Bn-AtrBg5gUCT8mSq7tB2RrdHrO_ez7MHuqCevKlZhdwMYvbvo4sY5_OmgHszyM1Hm3v1GG7VcEcvFRlXcoYjqV-TTWvPTlh4Tuf88J6OioEa6waKlObucbbzpShrJOej4xe-3uc" />
                </div>
            </div>
        </div>
    </header>
    <div class="max-w-max-width mx-auto flex">
        <!-- SideNavBar -->
        <aside
            class="hidden lg:flex flex-col border-r border-outline-variant bg-surface-container-low h-[calc(100vh-80px)] w-64 fixed left-0 top-20 shadow-md">
            <div class="p-6 border-b border-outline-variant">
                <div class="flex items-center gap-3 mb-1">
                    <span class="font-headline-sm text-headline-sm font-bold text-primary">Faculty Portal</span>
                </div>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Academic Division</p>
            </div>
            <nav class="flex-1 py-4 overflow-y-auto">
                <div
                    class="bg-secondary-container text-on-secondary-container rounded-lg mx-2 my-1 relative flex items-center px-4 py-3 cursor-pointer duration-200 ease-in-out">
                    <span class="material-symbols-outlined mr-3">account_circle</span>
                    <span class="font-label-md text-label-md">Profile Overview</span>
                </div>
                <div
                    class="text-on-surface-variant hover:bg-surface-container-highest mx-2 my-1 rounded-lg flex items-center px-4 py-3 cursor-pointer transition-all duration-200 ease-in-out">
                    <span class="material-symbols-outlined mr-3">school</span>
                    <span class="font-label-md text-label-md">Qualifications</span>
                </div>
                <div
                    class="text-on-surface-variant hover:bg-surface-container-highest mx-2 my-1 rounded-lg flex items-center px-4 py-3 cursor-pointer transition-all duration-200 ease-in-out">
                    <span class="material-symbols-outlined mr-3">work</span>
                    <span class="font-label-md text-label-md">Employment</span>
                </div>
                <div
                    class="text-on-surface-variant hover:bg-surface-container-highest mx-2 my-1 rounded-lg flex items-center px-4 py-3 cursor-pointer transition-all duration-200 ease-in-out">
                    <span class="material-symbols-outlined mr-3">science</span>
                    <span class="font-label-md text-label-md">Research</span>
                </div>
                <div
                    class="text-on-surface-variant hover:bg-surface-container-highest mx-2 my-1 rounded-lg flex items-center px-4 py-3 cursor-pointer transition-all duration-200 ease-in-out">
                    <span class="material-symbols-outlined mr-3">account_balance</span>
                    <span class="font-label-md text-label-md">Roles</span>
                </div>
            </nav>
            <div class="p-4 border-t border-outline-variant">
                <div
                    class="text-on-surface-variant hover:bg-surface-container-high transition-all mx-2 my-1 rounded-lg flex items-center px-4 py-2 cursor-pointer">
                    <span class="material-symbols-outlined mr-3">help</span>
                    <span class="font-label-md text-label-md">Support</span>
                </div>
                <div
                    class="text-on-surface-variant hover:bg-surface-container-high transition-all mx-2 my-1 rounded-lg flex items-center px-4 py-2 cursor-pointer">
                    <span class="material-symbols-outlined mr-3">logout</span>
                    <span class="font-label-md text-label-md">Logout</span>
                </div>
            </div>
        </aside>
        <!-- Main Content Canvas -->
        <main class="flex-1 ml-0 lg:ml-64 p-margin-mobile md:p-margin-desktop mt-4">
            <!-- Hero Section -->
            <section
                class="bg-white rounded-xl academic-shadow p-6 md:p-8 mb-8 border border-outline-variant relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full -mr-32 -mt-32"></div>
                <div class="flex flex-col md:flex-row items-center md:items-start gap-8 relative z-10">
                    <div class="relative">
                        <div
                            class="w-32 h-32 md:w-48 md:h-48 rounded-xl overflow-hidden border-4 border-white academic-shadow">
                            <img class="w-full h-full object-cover"
                                data-alt="A dignified and authoritative portrait of Dr. Elena Sterling, a middle-aged female researcher with intelligent eyes and a confident smile. She is standing in a brightly lit laboratory environment with clean glassware in the background. The aesthetic is clean, academic, and modern, using deep navy and crisp white tones."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyY5jB9ATC56Y0iMj7jXAg8XwDdyV9w6zGFKPlNLDxoFUW7iifAxp7OP5ojHrj_oSukW9vlSFHPdmiYYo3wGUuy3jX15xpwLgzPELtxcFe50JDFucq19kiGb874YBFLrhtKjHqKqYBlV2sFr4dwsDdRHQfvBXltSn6s2Hov3ZvaecnPQnJp9nf4sutS3fg4nVoWWQjw5CdcWXDsMObEKWsWn_DGkqnjqYyhfiuXT6S3lbP2IWCWGFm8duFNSl1oMqDZSIB5ChwZd4" />
                        </div>
                        <div
                            class="absolute -bottom-2 -right-2 bg-green-500 text-white px-4 py-1 rounded-full text-xs font-bold academic-shadow flex items-center border-2 border-white">
                            <span class="w-2 h-2 bg-white rounded-full mr-2 animate-pulse"></span>
                            ACTIVE
                        </div>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                            <div>
                                <h1 class="font-headline-lg text-headline-lg text-primary mb-1">Dr. Elena Sterling</h1>
                                <p class="font-body-lg text-body-lg text-secondary font-semibold">Senior Research Fellow
                                </p>
                            </div>
                            <div class="flex gap-3 justify-center">
                                <button
                                    class="px-6 py-2 bg-primary text-white rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all academic-shadow active:scale-95">Edit
                                    Profile</button>
                                <button
                                    class="px-6 py-2 border-2 border-primary text-primary rounded-lg font-label-md text-label-md hover:bg-surface-container-high transition-all active:scale-95">Download
                                    CV</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6 border-t border-outline-variant pt-6">
                            <div class="flex items-center gap-3">
                                <div class="bg-surface-container-high p-2 rounded-lg text-primary">
                                    <span class="material-symbols-outlined">badge</span>
                                </div>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Employee ID</p>
                                    <p class="font-body-md text-body-md font-semibold">EMP-2024-0892</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="bg-surface-container-high p-2 rounded-lg text-primary">
                                    <span class="material-symbols-outlined">apartment</span>
                                </div>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant">Department</p>
                                    <p class="font-body-md text-body-md font-semibold">Dept. of Molecular Biology</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Bento Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Left Column (Contact & Interests) -->
                <div class="lg:col-span-1 flex flex-col gap-8">
                    <!-- Personal Information -->
                    <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                        <div class="flex items-center justify-between mb-6 border-b border-outline-variant pb-3">
                            <h2 class="font-headline-sm text-headline-sm text-primary">Personal Info</h2>
                            <span
                                class="material-symbols-outlined text-outline cursor-pointer hover:text-primary">edit</span>
                        </div>
                        <ul class="space-y-4">
                            <li class="flex items-start gap-4">
                                <span class="material-symbols-outlined text-primary mt-1">mail</span>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">University
                                        Email</p>
                                    <p class="font-body-md text-body-md font-medium text-primary-container underline">
                                        e.sterling@university.edu</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="material-symbols-outlined text-primary mt-1">call</span>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Internal
                                        Phone</p>
                                    <p class="font-body-md text-body-md font-medium">+1 (555) 012-9842</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-4">
                                <span class="material-symbols-outlined text-primary mt-1">location_on</span>
                                <div>
                                    <p class="font-label-sm text-label-sm text-on-surface-variant uppercase">Office
                                        Location</p>
                                    <p class="font-body-md text-body-md font-medium">Bio-Engineering Block B, Room 402
                                    </p>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <!-- Research Interests -->
                    <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                        <h2
                            class="font-headline-sm text-headline-sm text-primary mb-4 border-b border-outline-variant pb-3">
                            Research Focus</h2>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span
                                class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">Genomics</span>
                            <span
                                class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">CRISPR</span>
                            <span
                                class="px-3 py-1 bg-tertiary-container text-on-tertiary-container rounded-full text-xs font-bold">Molecular
                                Sequencing</span>
                            <span
                                class="px-3 py-1 bg-surface-container-highest text-on-surface-variant rounded-full text-xs font-bold">Gene
                                Therapy</span>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
                            Dr. Sterling specializes in advanced gene editing techniques and their application in
                            oncology research. Her current work focuses on CRISPR-Cas9 precision and minimizing
                            off-target effects in complex cellular environments.
                        </p>
                    </div>
                </div>
                <!-- Right Column (Academic & Professional) -->
                <div class="lg:col-span-2 flex flex-col gap-8">
                    <!-- Academic Qualifications -->
                    <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                        <h2
                            class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                            <span class="material-symbols-outlined mr-2">school</span>
                            Academic Qualifications
                        </h2>
                        <div class="space-y-6">
                            <div
                                class="flex gap-4 p-4 hover:bg-surface-container-low transition-colors rounded-lg border border-transparent hover:border-outline-variant">
                                <div
                                    class="bg-primary/10 w-12 h-12 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                                    <span class="material-symbols-outlined">workspace_premium</span>
                                </div>
                                <div>
                                    <h3 class="font-headline-sm text-headline-sm text-on-surface">PhD in Genetics</h3>
                                    <p class="text-secondary font-semibold font-label-md">University of Oxford</p>
                                    <p class="text-on-surface-variant text-body-sm mt-1">Specialization in Cellular
                                        Mutagenesis • 2012 — 2016</p>
                                </div>
                            </div>
                            <div
                                class="flex gap-4 p-4 hover:bg-surface-container-low transition-colors rounded-lg border border-transparent hover:border-outline-variant">
                                <div
                                    class="bg-primary/10 w-12 h-12 rounded-full flex items-center justify-center text-primary flex-shrink-0">
                                    <span class="material-symbols-outlined">workspace_premium</span>
                                </div>
                                <div>
                                    <h3 class="font-headline-sm text-headline-sm text-on-surface">MSc in Biochemistry
                                    </h3>
                                    <p class="text-secondary font-semibold font-label-md">Massachusetts Institute of
                                        Technology (MIT)</p>
                                    <p class="text-on-surface-variant text-body-sm mt-1">Thesis: Protein Synthesis and
                                        Folding Mechanisms • 2008 — 2010</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Employment History -->
                    <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                        <h2
                            class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                            <span class="material-symbols-outlined mr-2">history</span>
                            Employment History
                        </h2>
                        <div class="relative border-l-2 border-outline-variant ml-6 pl-8 space-y-8">
                            <div class="relative">
                                <div
                                    class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-primary ring-4 ring-white">
                                </div>
                                <h3 class="font-label-md text-label-md font-bold text-on-surface">Senior Research
                                    Fellow</h3>
                                <p class="text-on-surface-variant text-body-sm">Current University • 2020 — Present</p>
                            </div>
                            <div class="relative">
                                <div
                                    class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-outline ring-4 ring-white">
                                </div>
                                <h3 class="font-label-md text-label-md font-bold text-on-surface">Post-Doctoral
                                    Researcher</h3>
                                <p class="text-on-surface-variant text-body-sm">Stanford University Genomics Lab • 2017
                                    — 2020</p>
                            </div>
                            <div class="relative">
                                <div
                                    class="absolute -left-[41px] top-1 w-4 h-4 rounded-full bg-outline ring-4 ring-white">
                                </div>
                                <h3 class="font-label-md text-label-md font-bold text-on-surface">Graduate Teaching
                                    Assistant</h3>
                                <p class="text-on-surface-variant text-body-sm">University of Oxford • 2013 — 2016</p>
                            </div>
                        </div>
                    </div>
                    <!-- Current Roles -->
                    <div class="bg-white rounded-xl p-6 border border-outline-variant academic-shadow">
                        <h2
                            class="font-headline-sm text-headline-sm text-primary mb-6 border-b border-outline-variant pb-3 flex items-center">
                            <span class="material-symbols-outlined mr-2">assignment_ind</span>
                            Current Roles &amp; Responsibilities
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant">
                                <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-2">groups</span>
                                    Committees
                                </h4>
                                <p class="text-body-sm text-on-surface-variant">Lead, Bio-Ethics Advisory Council</p>
                                <p class="text-body-sm text-on-surface-variant">Member, Institutional Biosafety
                                    Committee</p>
                            </div>
                            <div class="p-4 bg-surface-container rounded-lg border border-outline-variant">
                                <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-2">menu_book</span>
                                    Teaching
                                </h4>
                                <p class="text-body-sm text-on-surface-variant">MOL-501: Advanced Genetics (PhD)</p>
                                <p class="text-body-sm text-on-surface-variant">BIO-320: Molecular Lab Methods</p>
                            </div>
                            <div
                                class="p-4 bg-surface-container rounded-lg border border-outline-variant md:col-span-2">
                                <h4 class="font-label-md text-label-md text-primary mb-2 flex items-center">
                                    <span class="material-symbols-outlined text-sm mr-2">settings_account_box</span>
                                    Administrative Duties
                                </h4>
                                <p class="text-body-sm text-on-surface-variant">Coordinator for the Genomics Core
                                    Research Facility, overseeing procurement and regulatory compliance for
                                    high-throughput sequencing equipment.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
    <!-- Footer -->
    <footer class="bg-surface-container-highest full-width border-t border-outline-variant mt-12">
        <div
            class="w-full py-8 px-margin-desktop max-w-max-width mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 opacity-70 grayscale"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCG51ufxlyL5W6m9pakI03hCRYP9vQN7ObbqjDQCA8G4z8FcDanBX1SzPdt01INYGGzGQiMfGVT6Wsz8tgrhqmznDlg-p1LnGdAJYgXTCj2HVvQL9qkLfH5VYrLaIG75KPWlW5cY0btVcbOOmgZs6m9I5DWDMAyFbnGKx_uqZW3cQO4yFkT4kk7U0qBMamDLKzeKf1QQzih80ihuyhDg6lYYSLIGFTPbWMTthFVYtaCos0D8p5AokHScfkWCMPY4TtfFmS_3IUFjno" />
                <span class="font-label-md text-label-md font-bold text-primary">© 2024 University Academic Affairs.
                    All rights reserved.</span>
            </div>
            <div class="flex gap-6">
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors"
                    href="#">Privacy Policy</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors"
                    href="#">Terms of Service</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors"
                    href="#">Accessibility</a>
                <a class="font-body-sm text-body-sm text-on-surface-variant hover:text-secondary transition-colors"
                    href="#">Contact Support</a>
            </div>
        </div>
    </footer>
    <script>
        // Simple Micro-interactions
        document.querySelectorAll('.cursor-pointer').forEach(el => {
            el.addEventListener('mousedown', () => {
                el.classList.add('scale-95');
            });
            el.addEventListener('mouseup', () => {
                el.classList.remove('scale-95');
            });
            el.addEventListener('mouseleave', () => {
                el.classList.remove('scale-95');
            });
        });

        // Hover animation for tabs
        const navItems = document.querySelectorAll('aside nav div');
        navItems.forEach(item => {
            item.addEventListener('click', () => {
                navItems.forEach(i => {
                    i.classList.remove('bg-secondary-container', 'text-on-secondary-container');
                    i.classList.add('text-on-surface-variant',
                    'hover:bg-surface-container-highest');
                });
                item.classList.remove('text-on-surface-variant', 'hover:bg-surface-container-highest');
                item.classList.add('bg-secondary-container', 'text-on-secondary-container');
            });
        });
    </script>
</body>

</html>
