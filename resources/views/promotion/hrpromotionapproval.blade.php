@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 p-margin-desktop min-h-[calc(100vh-64px)]"> --}}
        <!-- Summary Stats Section -->
        <section class="grid grid-cols-1 md:grid-cols-3 gap-gutter mb-margin-desktop">
            <div
                class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">Pending Reviews</p>
                    <h3 class="font-headline-lg text-headline-lg text-primary">12</h3>
                    <p class="text-body-sm text-tertiary mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="history">history</span>
                        4 Priority Cases
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-primary-fixed flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="pending_actions">pending_actions</span>
                </div>
            </div>
            <div
                class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-on-surface-variant mb-1 uppercase tracking-wider">Recommended Today
                    </p>
                    <h3 class="font-headline-lg text-headline-lg text-secondary">03</h3>
                    <p class="text-body-sm text-on-surface-variant mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="check_circle">check_circle</span>
                        Cycle completion: 65%
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-secondary-fixed flex items-center justify-center text-secondary group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="task_alt">task_alt</span>
                </div>
            </div>
            <div
                class="bg-primary p-6 rounded-xl shadow-sm border border-primary flex items-center justify-between group hover:shadow-md transition-all">
                <div>
                    <p class="text-label-md text-primary-fixed mb-1 uppercase tracking-wider">Cycle Deadline</p>
                    <h3 class="font-headline-lg text-headline-lg text-white">Oct 15</h3>
                    <p class="text-body-sm text-primary-fixed mt-2 flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm" data-icon="schedule">schedule</span>
                        14 Days Remaining
                    </p>
                </div>
                <div
                    class="w-14 h-14 rounded-full bg-white/10 flex items-center justify-center text-white group-hover:scale-110 transition-transform">
                    <span class="material-symbols-outlined text-3xl" data-icon="calendar_month">calendar_month</span>
                </div>
            </div>
        </section>
        <!-- Review Queue & Content Layout -->
        <div class="grid grid-cols-12 gap-gutter">
            <!-- Left Side: Queue List -->
            <section class="col-span-12 lg:col-span-8">
                <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center">
                        <h4 class="font-headline-sm text-headline-sm text-primary">Applications Queue</h4>
                        <div class="flex gap-2">
                            <button class="p-2 hover:bg-surface-container rounded-lg transition-colors"><span
                                    class="material-symbols-outlined" data-icon="filter_list">filter_list</span></button>
                            <button class="p-2 hover:bg-surface-container rounded-lg transition-colors"><span
                                    class="material-symbols-outlined" data-icon="search">search</span></button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-surface-container-low">
                                    <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Applicant</th>
                                    <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Department</th>
                                    <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase">
                                        Target Rank</th>
                                    <th
                                        class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase text-right">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <!-- Row 1 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group"
                                    onclick="toggleDetails()">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-primary-fixed-dim text-primary flex items-center justify-center font-bold">
                                                EH</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Dr. Elena Hernandez</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Sep 24, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Cognitive Neuroscience
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-fixed text-on-tertiary-fixed">Associate
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 2 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-secondary-fixed text-on-secondary-fixed-variant flex items-center justify-center font-bold">
                                                JW</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Prof. Julian Weaver</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Sep 28, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Bio-Engineering</td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-primary-fixed text-on-primary-fixed">Full
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                                <!-- Row 3 -->
                                <tr class="hover:bg-surface-container-low transition-colors cursor-pointer group">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-10 h-10 rounded-full bg-surface-variant text-on-surface-variant flex items-center justify-center font-bold">
                                                AK</div>
                                            <div>
                                                <p class="font-label-md text-on-surface">Dr. Aris Kouris</p>
                                                <p class="text-body-sm text-on-surface-variant">Submitted Oct 01, 2023
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-body-md text-on-surface-variant">Ancient History</td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-tertiary-fixed text-on-tertiary-fixed">Associate
                                            Professor</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex items-center justify-end gap-2"><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="View"><span
                                                    class="material-symbols-outlined text-body-md">visibility</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-primary transition-colors"
                                                title="Approve"><span
                                                    class="material-symbols-outlined text-body-md">check_circle</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-secondary transition-colors"
                                                title="Disapprove"><span
                                                    class="material-symbols-outlined text-body-md">cancel</span></button><button
                                                class="p-1.5 rounded hover:bg-surface-container text-on-surface-variant transition-colors"
                                                title="Return to User"><span
                                                    class="material-symbols-outlined text-body-md">assignment_return</span></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            <!-- Right Side: Recent Activity / Announcements -->
            <section class="col-span-12 lg:col-span-4 space-y-gutter">
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface-variant uppercase mb-4 tracking-wider">Quick
                        Actions</h4>
                    <div class="grid grid-cols-2 gap-3">
                        <button
                            class="flex flex-col items-center gap-2 p-4 rounded-xl border border-outline-variant hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary" data-icon="download">download</span>
                            <span class="text-label-sm">Bulk Export</span>
                        </button>
                        <button
                            class="flex flex-col items-center gap-2 p-4 rounded-xl border border-outline-variant hover:bg-surface-container transition-colors">
                            <span class="material-symbols-outlined text-primary" data-icon="mail">mail</span>
                            <span class="text-label-sm">Notify Faculty</span>
                        </button>
                    </div>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <h4 class="font-label-md text-label-md text-on-surface-variant uppercase mb-4 tracking-wider">
                        Review Committee</h4>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <img alt="Reviewer" class="w-10 h-10 rounded-full"
                                data-alt="A portrait of a confident female university professor with a professional smile, wearing a sophisticated dark blazer and a white shirt. The lighting is bright and clean, typical of a professional studio portrait, with a neutral gray background that emphasizes her authority and approachability."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuDZZz1UwRRrm6UtmivW1c6tMRJr9JtMUIt56Xz4obh08FVfs_F8jXLyylkouyBWJT6viojUz0IH3LLjw28JSSiBrTtF2Fs8olxZUV8Caot3qSaLqVcNfC5ubGZw7jLp3V2KDwxAQflO8z0T6Lr4S8MqpIxOzmxwtMcjLYD-dxX9XDhlGjLBqsoVNPU3F6Dsq017k8hhIIVcEfUidP6ZuIuOQgwEd4o7vqiCWTiryBhfcqHQ05zyoyfqAh7wOu783UoV3d8kxT7BrHc">
                            <div>
                                <p class="text-label-md text-on-surface">Dr. Sarah Jenkins</p>
                                <p class="text-label-sm text-on-surface-variant">Committee Chair</p>
                            </div>
                            <span class="ml-auto w-2 h-2 bg-green-500 rounded-full"></span>
                        </div>
                        <div class="flex items-center gap-3">
                            <img alt="Reviewer" class="w-10 h-10 rounded-full"
                                data-alt="A portrait of a senior academic male reviewer, appearing thoughtful and experienced. He has short hair and is wearing a crisp white dress shirt. The background is a soft-focus library setting with rows of books, projecting an image of deep intellectual expertise and institutional reliability."
                                src="https://lh3.googleusercontent.com/aida-public/AB6AXuB77aOHRb7T6dEA2v1p2mP6U7F_08dTciagxfkJG8EGAVXkuRSXbVpM_Ym7LfM5oYa6fwQUwQc3wzrtVz6Q_td_vR7nApf93lnZZl5zP1cV4-imUOfwTA9mm7m19PtMcjKt9-fMw5dyPj-AmfSucCZqiTc7mL_fRz-lp4wFtXPSWZqd7OkzreN_bo6ny7rRP7TLHcUZelhC7K3GWVhXWyoyhnY_hcqOYbrJFE9JBX2t1byIPQZH2img77hglRniVueXhqAHTn4a7lI">
                            <div>
                                <p class="text-label-md text-on-surface">Prof. Michael Chen</p>
                                <p class="text-label-sm text-on-surface-variant">Ex-officio</p>
                            </div>
                            <span class="ml-auto w-2 h-2 bg-outline-variant rounded-full"></span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
    @include('components.modal')

@endsection
