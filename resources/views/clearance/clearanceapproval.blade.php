<!DOCTYPE html>

<html class="light" lang="en">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Departmental Clearance Workspace | University Admin Portal</title>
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

        .active-tab {
            font-variation-settings: 'FILL' 1;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #c6c5d4;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-background text-on-surface font-body-md min-h-screen flex flex-col">
    <!-- TopAppBar -->
    <header
        class="bg-surface-container-lowest dark:bg-surface-dim border-b border-outline-variant dark:border-outline shadow-sm dark:shadow-none fixed top-0 w-full z-50">
        <div class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-max-width mx-auto h-16">
            <div class="flex items-center gap-4">
                <img alt="University Crest" class="h-10 w-auto"
                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBygqMdMkUY4x_pDu0cZ7t8_4rthjkewAPbBeWy9L7UfB3wQxH2f2fKFhIG4hUG0EhjE9LmswsIuU_tySKs3ffYzol0CPbKIKAbmykvK4hbdECeohWGH2OZpvKfHGBerfydU165D1nGECwrMv4IUOf3NU2Ts4dbv96EeZj1ZctyjT8E0ICt8TrVAw-ul7WbI5WFWRclLlZO45yB56xXj3UmFOw2UczIqLGtXKTck1SPiFvaLXQeNa9ZxMX0qKRiiT3yYUE4VVQAAhw" />
                <span
                    class="font-headline-md text-headline-md font-bold text-primary dark:text-primary-fixed">University
                    Admin Portal</span>
            </div>
            <nav class="hidden md:flex items-center gap-6">
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low transition-colors px-2 py-1"
                    href="#">Dashboard</a>
                <a class="font-label-md text-label-md text-primary dark:text-primary-fixed border-b-2 border-primary dark:border-primary-fixed pb-1"
                    href="#">Clearance Workflow</a>
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low transition-colors px-2 py-1"
                    href="#">Staff Directory</a>
                <a class="font-label-md text-label-md text-on-surface-variant dark:text-surface-variant hover:bg-surface-container-low transition-colors px-2 py-1"
                    href="#">Reports</a>
            </nav>
            <div class="flex items-center gap-4">
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors"
                    data-icon="notifications">notifications</button>
                <button
                    class="material-symbols-outlined text-on-surface-variant hover:bg-surface-container-low p-2 rounded-full transition-colors"
                    data-icon="settings">settings</button>
                <div class="h-8 w-8 rounded-full overflow-hidden border border-outline-variant">
                    <img alt="Administrator Profile"
                        data-alt="A professional headshot of a middle-aged male university administrator with a friendly expression. He is wearing a dark navy blazer and a crisp white shirt, set against a blurred academic office background with soft daylighting. The style is professional and clean, fitting a modern light-mode corporate interface."
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDr8--88q9v8yFKNgEWzM6_AKMP_zGVWdVxNWlg09XL7okvItF3s8n6K6anZ1sezcreIdSSmfxaWpaqfK7GiaUqLrSoF35HlxaCBPiGNsz4QASPJrO0mvKq7cwXDzQGdagHEFdRiu6JvZAO9On-5Fag0b44BXixRhuNrJr2aAdfFjIBSwKlFUJC7Tu_chXK0nKZ4tcalT98m3OOXy4RUKKjTI-RvCh4dgJEKn2lPbtlzPIgi57I_3UHNlkKALhyYvz_nzUBQNta65g" />
                </div>
            </div>
        </div>
    </header>
    <div class="flex flex-1 pt-16 h-screen overflow-hidden">
        <!-- SideNavBar -->
        <aside
            class="bg-surface-container-low dark:bg-surface-container border-r border-outline-variant dark:border-outline flex flex-col h-full w-64 z-40 hidden lg:flex">
            <div class="p-6">
                <div class="flex items-center gap-3 mb-1">
                    <div class="h-8 w-8 bg-primary rounded flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-[20px]"
                            data-icon="account_balance">account_balance</span>
                    </div>
                    <div>
                        <h2 class="font-headline-sm text-headline-sm font-bold text-primary dark:text-primary-fixed">
                            Admin Services</h2>
                        <p class="text-xs text-on-surface-variant">Staff Clearance Portal</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-4 space-y-1 overflow-y-auto custom-scrollbar">
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="dashboard">dashboard</span>
                    <span class="font-label-md text-label-md">Overview</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 bg-primary-container dark:bg-primary-fixed-variant text-on-primary-container dark:text-on-primary-fixed rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined active-tab" data-icon="library_books"
                        style="font-variation-settings: 'FILL' 1;">library_books</span>
                    <span class="font-label-md text-label-md">Library Clearance</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined"
                        data-icon="account_balance_wallet">account_balance_wallet</span>
                    <span class="font-label-md text-label-md">Finance Audit</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="devices">devices</span>
                    <span class="font-label-md text-label-md">ICT Assets</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="verified_user">verified_user</span>
                    <span class="font-label-md text-label-md">Final Approval</span>
                </a>
                <div class="pt-6 pb-2 px-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-outline">Quick Actions</p>
                </div>
                <button
                    class="w-full flex items-center justify-center gap-2 bg-primary text-white py-3 rounded-xl hover:opacity-90 active:scale-95 transition-all">
                    <span class="material-symbols-outlined text-[18px]" data-icon="add">add</span>
                    <span class="font-label-md text-label-md">Initiate New Request</span>
                </button>
            </nav>
            <div class="p-4 border-t border-outline-variant space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-container-high rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="help">help</span>
                    <span class="font-label-md text-label-md">Help Center</span>
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-secondary hover:bg-error-container rounded-xl transition-all"
                    href="#">
                    <span class="material-symbols-outlined" data-icon="logout">logout</span>
                    <span class="font-label-md text-label-md">Sign Out</span>
                </a>
            </div>
        </aside>
        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col md:flex-row h-full overflow-hidden bg-background">
            <!-- Left Sidebar: Request Queue -->
            <section
                class="w-full md:w-80 border-r border-outline-variant bg-surface-container-lowest flex flex-col h-full overflow-hidden">
                <div class="p-4 border-b border-outline-variant flex justify-between items-center">
                    <h3 class="font-headline-sm text-headline-sm text-primary">Queue</h3>
                    <span
                        class="bg-primary-container text-on-primary-container text-[10px] font-bold px-2 py-0.5 rounded-full">12
                        Pending</span>
                </div>
                <!-- Search and Filters -->
                <div class="p-4 space-y-2">
                    <div class="relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-sm"
                            data-icon="search">search</span>
                        <input
                            class="w-full pl-9 pr-3 py-2 text-sm border-outline-variant rounded-lg focus:ring-1 focus:ring-primary focus:border-primary bg-surface-container-low outline-none"
                            placeholder="Search staff..." type="text" />
                    </div>
                </div>
                <!-- Request List -->
                <div class="flex-1 overflow-y-auto custom-scrollbar p-2 space-y-2">
                    <!-- Selected Item -->
                    <div
                        class="p-3 bg-primary-container text-on-primary-container rounded-xl cursor-pointer border-l-4 border-primary shadow-sm">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-[10px] font-bold opacity-80 uppercase tracking-tighter">REF:
                                CL-2024-089</span>
                            <span class="text-[10px] bg-white/20 px-1.5 py-0.5 rounded">2d ago</span>
                        </div>
                        <p class="font-label-md text-label-md mb-0.5">Dr. Evelyn Mensah</p>
                        <p class="text-xs opacity-80 truncate">Senior Lecturer, Humanities</p>
                    </div>
                    <!-- Other Items -->
                    <div
                        class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                                CL-2024-092</span>
                            <span class="text-[10px] text-outline">5h ago</span>
                        </div>
                        <p class="font-label-md text-label-md text-on-surface mb-0.5">Prof. Kwame Appiah</p>
                        <p class="text-xs text-on-surface-variant truncate">Physics Department</p>
                    </div>
                    <div
                        class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                                CL-2024-095</span>
                            <span class="text-[10px] text-outline">Just now</span>
                        </div>
                        <p class="font-label-md text-label-md text-on-surface mb-0.5">Sarah Thompson</p>
                        <p class="text-xs text-on-surface-variant truncate">Registry Office</p>
                    </div>
                    <div
                        class="p-3 hover:bg-surface-container-low rounded-xl cursor-pointer transition-colors border border-transparent">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-[10px] font-bold text-outline uppercase tracking-tighter">REF:
                                CL-2024-098</span>
                            <span class="text-[10px] text-outline">1d ago</span>
                        </div>
                        <p class="font-label-md text-label-md text-on-surface mb-0.5">John Dumelo</p>
                        <p class="text-xs text-on-surface-variant truncate">Accounts Section</p>
                    </div>
                </div>
            </section>
            <!-- Center Content: Workspace -->
            <section class="flex-1 overflow-y-auto p-gutter custom-scrollbar">
                <div class="max-w-4xl mx-auto space-y-gutter">
                    <!-- Staff Header Card -->
                    <div
                        class="bg-surface-container-lowest rounded-xl p-6 shadow-sm border border-outline-variant flex flex-col md:flex-row gap-6 items-center">
                        <div class="h-24 w-24 rounded-2xl overflow-hidden border-2 border-primary-fixed shrink-0">
                            <img alt="Dr. Evelyn Mensah"
                                data-alt="A portrait of a professional African woman in her late 30s, Dr. Evelyn Mensah, with a scholarly and professional look. She is wearing modern glasses and a smart maroon business suit. The background is a brightly lit, clean university library with soft bokeh. High-end professional lighting, light mode aesthetic, corporate blue and gold accents."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuD1ZoJ5IbrmG1ax5KXOHV-jfp5pB-lmGq-MMnHieaBqqj2Fi6LxltggS8EIeEJsVDyBWfeerK5Imvb7U23-bcstxfeSMW2DzNfzqeGkxwD9zfS4X51udlZkFCcvRIQCVkdqMjYNDnfiruggJiMjx1zOurxTd98xRoKZCxrriuYV1zs5fM0eengsw8RB2-JdfmfPlsTnpRP8BsINacWTzxEdLt9alGtqjbBeuwDxtsy09uEB-IL0AoLI9Ku19xSItk12pCCpvfSox6Y" />
                        </div>
                        <div class="flex-1 text-center md:text-left">
                            <div class="flex flex-col md:flex-row md:items-center gap-2 mb-2">
                                <h1 class="font-headline-md text-headline-md text-on-surface">Dr. Evelyn Mensah</h1>
                                <span
                                    class="bg-tertiary-fixed text-on-tertiary-fixed text-[10px] px-2 py-0.5 rounded-full font-bold self-center">STAFF
                                    ID: UCC-8842-X</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-on-surface-variant">
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-sm" data-icon="work">work</span>
                                    Senior Lecturer | Humanities Faculty
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-sm"
                                        data-icon="calendar_today">calendar_today</span>
                                    Tenure: 12 Years (Joining: 2012)
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-sm" data-icon="mail">mail</span>
                                    e.mensah@university.edu.gh
                                </div>
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="material-symbols-outlined text-sm"
                                        data-icon="account_tree">account_tree</span>
                                    Status: Resigning (Relocation)
                                </div>
                            </div>
                        </div>
                        <div
                            class="shrink-0 flex flex-col items-center justify-center p-4 bg-surface-container rounded-xl border border-outline-variant/30">
                            <p class="text-[10px] font-bold text-outline mb-1 uppercase tracking-widest">Global Status
                            </p>
                            <div class="h-16 w-16 relative flex items-center justify-center">
                                <svg class="absolute inset-0 transform -rotate-90" viewbox="0 0 36 36">
                                    <path class="text-outline-variant"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="transparent" stroke="currentColor" stroke-width="3"></path>
                                    <path class="text-primary"
                                        d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"
                                        fill="transparent" stroke="currentColor" stroke-dasharray="65, 100"
                                        stroke-linecap="round" stroke-width="3"></path>
                                </svg>
                                <span class="font-bold text-primary text-sm">65%</span>
                            </div>
                            <p class="text-[10px] mt-1 text-on-surface-variant font-medium">4/6 Clearances</p>
                        </div>
                    </div>
                    <!-- Bento Grid for Obligations & Global Status -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                        <!-- Main Card: Outstanding Obligations (2 columns) -->
                        <div
                            class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant flex flex-col h-full">
                            <div class="p-4 border-b border-outline-variant flex justify-between items-center">
                                <div class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="library_books">library_books</span>
                                    <h3 class="font-headline-sm text-headline-sm text-on-surface">Library Obligations
                                    </h3>
                                </div>
                                <button class="text-primary text-xs font-bold hover:underline">Refresh Records</button>
                            </div>
                            <div class="flex-1 p-4">
                                <table class="w-full text-left">
                                    <thead class="bg-surface-container-low text-label-md text-on-surface-variant">
                                        <tr>
                                            <th class="px-3 py-2 font-semibold">Asset / Detail</th>
                                            <th class="px-3 py-2 font-semibold">Condition</th>
                                            <th class="px-3 py-2 font-semibold">Due Date</th>
                                            <th class="px-3 py-2 font-semibold text-right">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-outline-variant/30 text-body-sm">
                                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                                            <td class="px-3 py-4">
                                                <p class="font-bold">Introduction to African Studies</p>
                                                <span class="text-[10px] text-outline">ISBN: 978-0195-123</span>
                                            </td>
                                            <td class="px-3 py-4">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-error-container text-on-error-container">UNRETURNED</span>
                                            </td>
                                            <td class="px-3 py-4 text-on-surface-variant italic">Aug 12, 2024</td>
                                            <td class="px-3 py-4 text-right">
                                                <button
                                                    class="material-symbols-outlined text-primary hover:scale-110 transition-transform"
                                                    data-icon="notifications_active">notifications_active</button>
                                            </td>
                                        </tr>
                                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                                            <td class="px-3 py-4">
                                                <p class="font-bold">Dell Latitude 5420 (Asset Tag: UCC-LIB-004)</p>
                                                <span class="text-[10px] text-outline">Librarian's Assigned
                                                    Laptop</span>
                                            </td>
                                            <td class="px-3 py-4">
                                                <span
                                                    class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-tertiary-fixed text-on-tertiary-fixed">PENDING
                                                    INSPECTION</span>
                                            </td>
                                            <td class="px-3 py-4 text-on-surface-variant">N/A</td>
                                            <td class="px-3 py-4 text-right">
                                                <button
                                                    class="material-symbols-outlined text-primary hover:scale-110 transition-transform"
                                                    data-icon="check_circle">check_circle</button>
                                            </td>
                                        </tr>
                                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                                            <td class="px-3 py-4">
                                                <p class="font-bold">Overdue Membership Fines</p>
                                                <span class="text-[10px] text-outline">2023 Academic Cycle</span>
                                            </td>
                                            <td class="px-3 py-4">
                                                <span class="font-bold text-secondary">GHS 125.00</span>
                                            </td>
                                            <td class="px-3 py-4 text-on-surface-variant">Dec 2023</td>
                                            <td class="px-3 py-4 text-right">
                                                <button
                                                    class="material-symbols-outlined text-secondary hover:scale-110 transition-transform"
                                                    data-icon="payments">payments</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div
                                    class="mt-6 p-4 bg-surface-container rounded-xl border border-dashed border-outline-variant">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="material-symbols-outlined text-on-surface-variant"
                                            data-icon="edit_note">edit_note</span>
                                        <h4 class="font-bold text-sm text-on-surface">Unit Head Internal Notes</h4>
                                    </div>
                                    <textarea
                                        class="w-full bg-white border-outline-variant rounded-lg text-sm p-3 focus:ring-1 focus:ring-primary h-20 outline-none"
                                        placeholder="Add internal observation notes here..."></textarea>
                                </div>
                            </div>
                        </div>
                        <!-- Side Card: Global Clearance Status -->
                        <div class="lg:col-span-1 space-y-gutter">
                            <div
                                class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-4">
                                <h3
                                    class="font-label-md text-label-md text-on-surface-variant mb-4 uppercase tracking-widest border-b border-outline-variant pb-2">
                                    Unit Statuses</h3>
                                <div class="space-y-4">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-green-600"
                                                data-icon="verified"
                                                style="font-variation-settings: 'FILL' 1;">verified</span>
                                            <span class="text-sm font-medium">Finance Office</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-green-600">CLEARED</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-green-600"
                                                data-icon="verified"
                                                style="font-variation-settings: 'FILL' 1;">verified</span>
                                            <span class="text-sm font-medium">ICT Directorate</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-green-600">CLEARED</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-tertiary-container"
                                                data-icon="pending"
                                                style="font-variation-settings: 'FILL' 1;">pending</span>
                                            <span class="text-sm font-medium">Security Unit</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-tertiary-container">PENDING</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-primary"
                                                data-icon="hourglass_empty">hourglass_empty</span>
                                            <span class="text-sm font-medium">Staff Housing</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-outline">NOT STARTED</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <span class="material-symbols-outlined text-secondary" data-icon="cancel"
                                                style="font-variation-settings: 'FILL' 1;">cancel</span>
                                            <span class="text-sm font-medium">Medical Center</span>
                                        </div>
                                        <span class="text-[10px] font-bold text-secondary">FLAGGED</span>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-primary text-white rounded-xl p-4 shadow-lg">
                                <h4 class="font-bold text-sm mb-2 flex items-center gap-2">
                                    <span class="material-symbols-outlined" data-icon="info">info</span>
                                    Action Required
                                </h4>
                                <p class="text-xs opacity-90 leading-relaxed mb-4">
                                    As the Head Librarian, your decision here is final for the Library Unit's clearance
                                    process. Ensure all physical assets are confirmed.
                                </p>
                                <div class="space-y-2">
                                    <button
                                        class="w-full bg-white text-primary font-bold py-2.5 rounded-lg hover:bg-white/90 active:scale-95 transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-sm"
                                            data-icon="check_circle">check_circle</span>
                                        Approve Clearance
                                    </button>
                                    <button
                                        class="w-full bg-secondary text-white font-bold py-2.5 rounded-lg hover:opacity-90 active:scale-95 transition-all flex items-center justify-center gap-2 border border-white/20">
                                        <span class="material-symbols-outlined text-sm" data-icon="flag">flag</span>
                                        Flag with Dues
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- History Timeline -->
                    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant p-6">
                        <h3
                            class="font-label-md text-label-md text-on-surface-variant mb-6 uppercase tracking-widest flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm" data-icon="history">history</span>
                            Activity Log
                        </h3>
                        <div
                            class="space-y-6 relative before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-px before:bg-outline-variant">
                            <div class="relative pl-8">
                                <div
                                    class="absolute left-0 top-1 w-6 h-6 rounded-full bg-green-100 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-green-600 text-xs"
                                        data-icon="check">check</span>
                                </div>
                                <p class="text-sm font-bold">ICT Directorate Clearance Granted</p>
                                <p class="text-xs text-on-surface-variant">Cleared by Director Kwesi Boateng. All
                                    hardware assets returned and wiped.</p>
                                <p class="text-[10px] text-outline mt-1 italic">Today, 09:14 AM</p>
                            </div>
                            <div class="relative pl-8">
                                <div
                                    class="absolute left-0 top-1 w-6 h-6 rounded-full bg-primary-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-xs"
                                        data-icon="mail">mail</span>
                                </div>
                                <p class="text-sm font-bold">Automatic Reminder Sent</p>
                                <p class="text-xs text-on-surface-variant">System notification sent to staff regarding
                                    outstanding library books.</p>
                                <p class="text-[10px] text-outline mt-1 italic">Yesterday, 04:30 PM</p>
                            </div>
                            <div class="relative pl-8">
                                <div
                                    class="absolute left-0 top-1 w-6 h-6 rounded-full bg-surface-container flex items-center justify-center">
                                    <span class="material-symbols-outlined text-on-surface-variant text-xs"
                                        data-icon="person_add">person_add</span>
                                </div>
                                <p class="text-sm font-bold">Clearance Workflow Initiated</p>
                                <p class="text-xs text-on-surface-variant">Staff resignation submitted. Unit workflows
                                    automatically triggered.</p>
                                <p class="text-[10px] text-outline mt-1 italic">Aug 20, 2024, 11:20 AM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <!-- Footer -->
    <footer
        class="bg-surface-container-lowest dark:bg-surface-dim border-t border-outline-variant dark:border-outline w-full py-4 px-margin-desktop z-50">
        <div class="flex justify-between items-center max-w-max-width mx-auto">
            <div class="flex items-center gap-4">
                <span class="text-label-md font-label-md font-bold text-primary dark:text-primary-fixed">Admin
                    Portal</span>
                <p class="font-body-sm text-body-sm text-on-surface-variant dark:text-surface-variant">© 2024
                    University Administration. All rights reserved.</p>
            </div>
            <div class="flex items-center gap-6">
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors underline decoration-transparent hover:decoration-primary"
                    href="#">Privacy Policy</a>
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors underline decoration-transparent hover:decoration-primary"
                    href="#">Terms of Service</a>
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors underline decoration-transparent hover:decoration-primary"
                    href="#">Institutional Guidelines</a>
                <a class="font-label-sm text-label-sm text-on-surface-variant dark:text-surface-variant hover:text-primary transition-colors underline decoration-transparent hover:decoration-primary"
                    href="#">IT Support</a>
            </div>
        </div>
    </footer>
    <script>
        // Simple micro-interaction for queue selection
        document.querySelectorAll('section:first-of-type .p-3').forEach(item => {
            item.addEventListener('click', function() {
                document.querySelectorAll('section:first-of-type .p-3').forEach(i => {
                    i.classList.remove('bg-primary-container', 'text-on-primary-container',
                        'border-l-4', 'border-primary', 'shadow-sm');
                    i.classList.add('hover:bg-surface-container-low');
                    i.querySelector('span:first-child').classList.add('text-outline');
                    i.querySelector('span:first-child').classList.remove('opacity-80');
                });
                this.classList.add('bg-primary-container', 'text-on-primary-container', 'border-l-4',
                    'border-primary', 'shadow-sm');
                this.classList.remove('hover:bg-surface-container-low');
                this.querySelector('span:first-child').classList.remove('text-outline');
                this.querySelector('span:first-child').classList.add('opacity-80');
            });
        });
    </script>
</body>

</html>
