@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen"> --}}
        <!-- TopAppBar (Shared Component) -->
        <div class="p-margin-desktop max-w-[1440px] mx-auto space-y-gutter">
            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">HR Promotion Dashboard</h2>
                    <p class="text-body-lg text-on-surface-variant">Manage the 2024-2025 academic promotion cycle and
                        eligibility rules.</p>
                </div>
                <div class="flex items-center gap-3">
                    <div
                        class="bg-tertiary-container/10 text-tertiary px-4 py-2 rounded-full border border-tertiary-container flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                            <span
                                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-tertiary opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-tertiary"></span>
                        </span>
                        <span class="text-label-md font-bold uppercase tracking-tight">Cycle Active: Window Open</span>
                    </div>
                </div>
            </div>
            <!-- Bento Grid Layout -->
            <div class="grid grid-cols-12 gap-gutter">
                <!-- Promotion Cycle Setup (Col 1-4) -->
                <section class="col-span-12 lg:col-span-4 space-y-gutter">
                    <div class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Cycle Setup</h3>
                            <span class="material-symbols-outlined text-primary">calendar_month</span>
                        </div>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant uppercase">Start
                                    Date</label>
                                <div
                                    class="flex items-center gap-2 p-3 bg-surface rounded-lg border border-outline-variant">
                                    <span class="material-symbols-outlined text-outline text-sm">event</span>
                                    <span class="font-body-md text-body-md">September 01, 2024</span>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <label class="text-label-sm font-label-sm text-on-surface-variant uppercase">End
                                    Date</label>
                                <div
                                    class="flex items-center gap-2 p-3 bg-surface rounded-lg border border-outline-variant">
                                    <span class="material-symbols-outlined text-outline text-sm">event_busy</span>
                                    <span class="font-body-md text-body-md">November 15, 2024</span>
                                </div>
                            </div>
                            <div class="pt-4 border-t border-outline-variant">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-body-sm">Days Remaining</span>
                                    <span class="font-bold text-primary">42 Days</span>
                                </div>
                                <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                                    <div class="bg-primary h-full w-3/4"></div>
                                </div>
                            </div>
                            <button
                                class="w-full py-2.5 border-2 border-primary text-primary rounded-lg font-bold hover:bg-primary hover:text-white transition-all">
                                Update Window
                            </button>
                        </div>
                    </div>
                    <!-- Eligibility Configuration -->
                    <div class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Eligibility Config</h3>
                            <span class="material-symbols-outlined text-primary">rule</span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Years in Rank</p>
                                    <p class="text-body-sm text-on-surface-variant">Minimum requirement</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">5</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Min. Publications</p>
                                    <p class="text-body-sm text-on-surface-variant">Peer-reviewed journals</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">12</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-surface rounded-lg">
                                <div>
                                    <p class="font-label-md text-label-md text-primary">Service Score</p>
                                    <p class="text-body-sm text-on-surface-variant">Committee participation</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="font-bold text-headline-sm">B+</span>
                                    <button class="text-primary"><span
                                            class="material-symbols-outlined">edit</span></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Promotion Statistics (Col 5-12) -->
                <section class="col-span-12 lg:col-span-8 space-y-gutter">
                    <div class="bg-surface-container-lowest rounded-xl p-6 card-shadow border border-outline-variant/30">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Application Volume &amp;
                                Approval Rates</h3>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-primary rounded-full"></div>
                                    <span class="text-label-sm">Volume</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-3 h-3 bg-secondary rounded-full"></div>
                                    <span class="text-label-sm">Approval Rate</span>
                                </div>
                                <select class="bg-surface border-none text-label-sm rounded-lg focus:ring-primary">
                                    <option>Last 3 Cycles</option>
                                    <option>Last 5 Cycles</option>
                                </select>
                            </div>
                        </div>
                        <!-- Simulated Chart -->
                        <div class="h-64 flex items-end justify-between gap-4 px-2">
                            <!-- Science -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[80%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[65%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Sciences</span>
                            </div>
                            <!-- Engineering -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[95%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[82%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Engineering</span>
                            </div>
                            <!-- Humanities -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[60%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[75%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Humanities</span>
                            </div>
                            <!-- Medicine -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[85%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[50%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Medicine</span>
                            </div>
                            <!-- Business -->
                            <div class="flex-1 flex flex-col items-center gap-2 group">
                                <div class="w-full flex items-end justify-center gap-1 h-48">
                                    <div
                                        class="w-1/3 bg-primary/20 rounded-t-sm h-[70%] group-hover:bg-primary transition-colors">
                                    </div>
                                    <div
                                        class="w-1/3 bg-secondary/20 rounded-t-sm h-[90%] group-hover:bg-secondary transition-colors">
                                    </div>
                                </div>
                                <span class="text-label-sm text-on-surface-variant">Business</span>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-6 mt-8 border-t border-outline-variant pt-6">
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Total
                                    Applications</p>
                                <p class="text-headline-md font-bold text-primary">342</p>
                                <p class="text-body-sm text-tertiary flex items-center gap-1"><span
                                        class="material-symbols-outlined text-sm">trending_up</span> 12% vs last year
                                </p>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Avg.
                                    Processing Time</p>
                                <p class="text-headline-md font-bold text-primary">18 Days</p>
                                <p class="text-body-sm text-secondary flex items-center gap-1"><span
                                        class="material-symbols-outlined text-sm">schedule</span> +2 days delay</p>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-on-surface-variant uppercase">Projected
                                    Closures</p>
                                <p class="text-headline-md font-bold text-primary">Dec 20</p>
                                <p class="text-body-sm text-on-surface-variant">On schedule</p>
                            </div>
                        </div>
                    </div>
                    <!-- Final Approval Processing List -->
                    <div
                        class="bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant/30 overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Final HR Approval Queue</h3>
                            <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-label-sm font-bold">14
                                Pending Actions</span>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-surface">
                                    <tr class="text-left border-b border-outline-variant">
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Candidate</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Dept / Level</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Review Score</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                            Status</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">
                                            Action</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img alt="Candidate" class="w-10 h-10 rounded-full"
                                                    data-alt="A professional headshot of a female professor in her late 40s, with a friendly and intelligent expression. She is wearing formal academic attire, including a blazer. The background is a brightly lit, blurred university hallway. The style is crisp and corporate with high-end photography qualities, matching a light-mode academic dashboard aesthetic."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDyFjGSNrhcP0TWxGj-smzkrknM5c3HvCY2xoWd_dhRua5udsMLonVZNUQh6Z8cQwMX3rcZ3QVZjM5_2hxKGicQPGd5cGh4K9gu67k9tFYXOleozh3NijB0i8y4nntTe1FQU-4gfwKcb4FwnNiQu1WbRYUk8VPCtPw6ciIqzIYny5y64qQGyhBGo2kqze9kHReEJh7bIdiW4xTu7KduJh7h_VoD0H5tIOfcSuUNy32x1HGDh3RnKBiohqYbjZGX-O7SNUJXZ0tx_Cw">
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Dr. Elena Rodriguez
                                                    </p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-4492</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Molecular Biology</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Full Professor</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.9</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <img alt="Candidate" class="w-10 h-10 rounded-full"
                                                    data-alt="A professional headshot of a male professor in his early 50s, wearing glasses and a crisp dress shirt. He has a thoughtful and composed demeanor. The lighting is soft and natural, suggesting a modern office environment. The image is rendered with a high-fidelity, clean corporate look suitable for a premium academic software interface."
                                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuBGXQX1D5Lj5a_t8zukHLcQzu8wld0pS5OerjX-iup4rRG8bVKmoMYUyv9Cc9wM_ncgx28mE49akvf4Uo90izfzeGLvx8ASaT94MGs839n18WWabiNYUHvZAIDpj7SA3BnaDfQqbMLjKpOieLrenJQuvz_dQnpXUxD9wdOy3rYaT0R6_4DrmL9CVAovTs10sBGB6kgOFAfFSS4I4PMm5LxwYteODIqWRB4VHj3kMzxd1uEji1wU9D_rrq3qCElv92iPNxenNSCbLRc">
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Prof. Marcus Kovic
                                                    </p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-5120</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Cybersecurity</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Associate Prof.</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span
                                                        class="material-symbols-outlined text-outline-variant text-sm">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.2</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors cursor-pointer">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 rounded-full bg-surface-variant flex items-center justify-center font-bold text-primary">
                                                    ST</div>
                                                <div>
                                                    <p class="font-body-md font-bold text-primary">Dr. Sarah Tan</p>
                                                    <p class="text-body-sm text-on-surface-variant">ID: PRO-3811</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="font-body-md">Art History</p>
                                            <p class="text-body-sm text-on-surface-variant">To: Full Professor</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="flex -space-x-1">
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 1;">star</span>
                                                    <span class="material-symbols-outlined text-tertiary text-sm"
                                                        style="font-variation-settings: 'FILL' 0.5;">star</span>
                                                </div>
                                                <span class="font-bold text-primary">4.6</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-label-sm font-bold uppercase tracking-tighter">Cleared
                                                Deans</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <button
                                                class="bg-primary text-white px-4 py-2 rounded-lg font-bold text-label-md hover:opacity-90 active:scale-95 transition-all">Sign
                                                Off</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 bg-surface border-t border-outline-variant text-center">
                            <button class="text-primary font-bold text-label-md hover:underline">View All Pending
                                Approvals (11 more)</button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    @include('components.modal')
@endsection
