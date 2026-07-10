@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen pb-12"> --}}
        <!-- Main Content Area -->
        <div class="max-w-[1440px] mx-auto px-margin-desktop mt-8">
            <header class="mb-8">
                <h2 class="font-headline-lg text-headline-lg text-primary">Management Overview</h2>
                <p class="font-body-md text-body-md text-on-surface-variant">Review pending actions and departmental
                    performance metrics.</p>
            </header>
            <div class="bento-grid">
                <!-- Requests Awaiting Approval (Main Focus) -->
                <div
                    class="col-span-12 lg:col-span-8 bg-surface-container-lowest rounded-xl card-shadow overflow-hidden border border-outline-variant flex flex-col">
                    <div class="px-6 py-4 border-b border-outline-variant flex justify-between items-center bg-white">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Requests Awaiting Approval</h3>
                        <span class="bg-secondary text-on-secondary px-3 py-1 rounded-full text-label-sm font-bold">12
                            Pending</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-surface-container-low">
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Staff Member</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Type</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                        Submission Date</th>
                                    <th
                                        class="px-6 py-3 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">
                                        Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                AM</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Prof. Alan
                                                    Miller</div>
                                                <div class="text-[12px] text-on-surface-variant">Faculty of Science
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Annual Leave
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 24, 2023
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                            </button>
                                            <button
                                                class="p-1.5 rounded-lg text-secondary hover:bg-secondary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">cancel</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                LW</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Dr. Linda
                                                    Wright</div>
                                                <div class="text-[12px] text-on-surface-variant">Administration</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Promotion
                                        Review</td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 23,
                                        2023</td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">visibility</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-8 h-8 rounded-full bg-surface-container-highest flex items-center justify-center font-bold text-primary">
                                                SK</div>
                                            <div>
                                                <div class="font-label-md text-label-md text-on-surface">Steven King
                                                </div>
                                                <div class="text-[12px] text-on-surface-variant">Research Dept.</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Clearance
                                        Request</td>
                                    <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface-variant">Oct 22,
                                        2023</td>
                                    <td class="px-6 py-4 text-right">
                                        <div
                                            class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button
                                                class="p-1.5 rounded-lg text-primary hover:bg-primary-container/10 transition-colors">
                                                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 bg-white mt-auto border-t border-outline-variant text-center">
                        <a class="font-label-md text-label-md text-primary hover:underline" href="#">View All
                            Requests</a>
                    </div>
                </div>
                <!-- Appraisal Completion Rates (Donut) -->
                <div
                    class="col-span-12 lg:col-span-4 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6 flex flex-col items-center justify-center text-center">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6 w-full text-left">Appraisal
                        Completion</h3>
                    <div class="relative w-48 h-48 mb-6">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-highest" cx="96" cy="96" fill="transparent"
                                r="80" stroke="currentColor" stroke-width="16"></circle>
                            <circle class="text-primary transition-all duration-1000" cx="96" cy="96"
                                fill="transparent" r="80" stroke="currentColor" stroke-dasharray="502.65"
                                stroke-dashoffset="125.66" stroke-width="16"></circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-headline-lg text-headline-lg text-primary">75%</span>
                            <span class="font-label-sm text-label-sm text-on-surface-variant">Completed</span>
                        </div>
                    </div>
                    <div class="space-y-2 w-full">
                        <div class="flex justify-between items-center text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="w-3 h-3 rounded-full bg-primary"></span>Done</span>
                            <span class="font-bold">240</span>
                        </div>
                        <div class="flex justify-between items-center text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="w-3 h-3 rounded-full bg-surface-container-highest"></span>Pending</span>
                            <span class="font-bold">80</span>
                        </div>
                    </div>
                </div>
                <!-- Staff Leave Overview (Heatmap/Calendar View) -->
                <div
                    class="col-span-12 lg:col-span-7 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Staff Leave Overview</h3>
                        <div class="flex items-center gap-2">
                            <button class="p-1 hover:bg-surface-container-high rounded-lg"><span
                                    class="material-symbols-outlined">chevron_left</span></button>
                            <span class="font-label-md text-label-md">November 2023</span>
                            <button class="p-1 hover:bg-surface-container-high rounded-lg"><span
                                    class="material-symbols-outlined">chevron_right</span></button>
                        </div>
                    </div>
                    <div class="grid grid-cols-7 gap-2">
                        <!-- Days Header -->
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">M</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">T</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">W</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">T</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">F</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">S</div>
                        <div class="text-center font-label-sm text-label-sm text-on-surface-variant">S</div>
                        <!-- Simple Heatmap Generation -->
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            1</div>
                        <div
                            class="h-10 bg-primary-container/20 rounded-lg flex items-center justify-center text-body-sm text-primary font-bold">
                            2</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            3</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            4</div>
                        <div
                            class="h-10 bg-primary-container/60 rounded-lg flex items-center justify-center text-body-sm text-white font-bold">
                            5</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            6</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            7</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            8</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            9</div>
                        <div
                            class="h-10 bg-primary-container/40 rounded-lg flex items-center justify-center text-body-sm text-primary font-bold">
                            10</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            11</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            12</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            13</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            14</div>
                        <div
                            class="h-10 bg-primary-container rounded-lg flex items-center justify-center text-body-sm text-white font-bold">
                            15</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            16</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            17</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            18</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            19</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            20</div>
                        <div class="h-10 bg-surface-container rounded-lg flex items-center justify-center text-body-sm">
                            21</div>
                    </div>
                    <p class="mt-4 text-body-sm text-on-surface-variant flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        Darker shades indicate higher staff absence density.
                    </p>
                </div>
                <!-- HR Reports (Quick Links) -->
                <div
                    class="col-span-12 lg:col-span-5 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-4">HR Reports</h3>
                    <div class="space-y-3">
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">analytics</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Performance Q3 Summary</div>
                                <div class="text-[12px] text-on-surface-variant">PDF • 4.2 MB • Updated 2 days ago
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">fact_check</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Monthly Attendance Audit</div>
                                <div class="text-[12px] text-on-surface-variant">XLSX • 1.8 MB • Updated today</div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                        <div
                            class="flex items-center p-3 rounded-lg border border-outline-variant hover:bg-surface-container-low transition-colors group cursor-pointer">
                            <span
                                class="material-symbols-outlined p-2 bg-primary/10 text-primary rounded-lg mr-4">groups</span>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Staff Distribution Report</div>
                                <div class="text-[12px] text-on-surface-variant">PDF • 2.5 MB • Updated 1 week ago
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant group-hover:text-primary transition-colors">download</span>
                        </div>
                    </div>
                    <button
                        class="w-full mt-6 py-2 border-2 border-primary/20 text-primary rounded-lg font-label-md text-label-md hover:bg-primary/5 transition-colors">
                        Generate New Report
                    </button>
                </div>
                <!-- Promotion Applications -->
                <div
                    class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Promotion Applications</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-xl">
                            <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover"
                                    data-alt="A professional headshot of a female university lecturer in her late 30s, wearing glasses and a navy blazer. The setting is a brightly lit academic office with bookshelves blurred in the background, creating a high-key corporate aesthetic with soft, professional lighting. The color palette is composed of deep navies and crisp whites, conveying authority and scholarly focus."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuA9NIJpdUqr5zghmRZx6h6RTQMSemaHCVZsq1L_hfu1wyZDEjnsuGEKd6zfpJ1LNuEqsW9BmV0hqW1X8Vjg7hMlodlcnxuVjyBUSFsjKaLxyAU0Cv-qRJoIUrlwHtMhws9CIgdyROPp5UOPXCkDTXMtOlywagCl_XyRedB88JO6kS1-G_UStftWVqSgJ8zmwN4C_wAqRnqayzgX6k1yLhaDWgEpL5kU5SythP3LalSmAJCJ_hpzSOQmEwovscvTG1WQrH07gAP9-fA">
                            </div>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Dr. Sarah Johnson</div>
                                <div class="text-body-sm text-on-surface-variant">Assistant Professor → Associate</div>
                                <div class="mt-2 w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-primary w-2/3 h-full"></div>
                                </div>
                                <div class="flex justify-between mt-1">
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Review
                                        Phase</span>
                                    <span class="text-[10px] uppercase font-bold text-primary">66%</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-4 p-4 bg-surface-container-low rounded-xl">
                            <div class="w-12 h-12 rounded-full overflow-hidden flex-shrink-0">
                                <img class="w-full h-full object-cover"
                                    data-alt="A portrait of a male university administrator in his early 50s, looking confident and smiling slightly. He is dressed in business casual attire with a light blue shirt. The background is a modern university corridor with clean glass walls and neutral tones, under soft natural light. The aesthetic is professional, clean, and trustworthy, matching a corporate academic environment."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDu56dfeb4qX20b1s6mNt4aM-oTmcGBgBcXoBqzLUdEPY8QprZBMspMefu2PJ-cu2isS75oPWyh-xQ2d8u0ZUC7NkiSnXBZ1Rh6zXq4ylxsEr0j6kkYqZV88K7Pm-6Uzk3MUDCHaSHTzrULSeHYZfYnaYZ-JGSii51k2lsLgf6xvMJ3mM3yCXWNntlapRlU-FtrmrqNauMUx0s_l94Ol4eJW60dJ9Gu__nPg6ZW5zSVnkBv1XZ0MTGSGrMKQuk0-jT9Fd98khQHDog">
                            </div>
                            <div class="flex-1">
                                <div class="font-label-md text-label-md">Mark Thompson</div>
                                <div class="text-body-sm text-on-surface-variant">Senior Registrar → Head of Registry
                                </div>
                                <div class="mt-2 w-full bg-surface-container-highest h-1.5 rounded-full overflow-hidden">
                                    <div class="bg-primary w-1/4 h-full"></div>
                                </div>
                                <div class="flex justify-between mt-1">
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Initial
                                        Screening</span>
                                    <span class="text-[10px] uppercase font-bold text-primary">25%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Department Statistics (Charts) -->
                <div
                    class="col-span-12 lg:col-span-6 bg-surface-container-lowest rounded-xl card-shadow border border-outline-variant p-6">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Staff Workload Distribution</h3>
                    <div class="flex items-end justify-between h-48 gap-4 px-2">
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 40%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Science</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 85%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Arts</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 60%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Admin</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 95%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Res.</span>
                        </div>
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-full bg-primary/20 hover:bg-primary transition-all duration-300 rounded-t-lg"
                                style="height: 30%"></div>
                            <span class="mt-2 font-label-sm text-label-sm">Library</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
