@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 md:ml-64 p-margin-desktop bg-background min-h-screen"> --}}
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-1">HR Dashboard</h1>
                <p class="text-on-surface-variant font-body-md">University-wide administrative management and
                    metrics overview.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <button
                    class="flex items-center gap-2 bg-surface-container-lowest border border-outline-variant text-primary px-4 py-2.5 rounded-xl font-label-md text-label-md hover:bg-surface-container shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">file_download</span>
                    Generate System Report
                </button>
                <button
                    class="flex items-center gap-2 bg-surface-container-lowest border border-outline-variant text-primary px-4 py-2.5 rounded-xl font-label-md text-label-md hover:bg-surface-container shadow-sm transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    Add New Record
                </button>
                <button
                    class="flex items-center gap-2 bg-primary text-on-primary px-4 py-2.5 rounded-xl font-label-md text-label-md shadow-lg hover:shadow-xl transition-all active:scale-95">
                    <span class="material-symbols-outlined text-[20px]">upload_file</span>
                    Upload Payroll
                </button>
            </div>
        </div>
        <!-- Stats Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-gutter">
            <div
                class="md:col-span-1 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-primary-container/10 rounded-lg">
                        <span class="material-symbols-outlined text-primary">groups</span>
                    </div>
                    <span
                        class="text-on-tertiary-container bg-tertiary-fixed text-[10px] px-2 py-0.5 rounded-full font-bold">+2.4%</span>
                </div>
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-1">Total
                    Staff</p>
                <h3 class="font-headline-lg text-headline-lg text-primary">1,284</h3>
            </div>
            <div
                class="md:col-span-1 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant hover:shadow-md transition-shadow">
                <div class="flex justify-between items-start mb-4">
                    <div class="p-2 bg-secondary-container/10 rounded-lg">
                        <span class="material-symbols-outlined text-secondary">contract</span>
                    </div>
                </div>
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-1">Active
                    Contracts</p>
                <h3 class="font-headline-lg text-headline-lg text-primary">1,142</h3>
            </div>
            <div
                class="md:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant relative overflow-hidden group">
                <div class="absolute right-0 top-0 h-full w-1/2 opacity-10 group-hover:opacity-20 transition-opacity">
                    <span class="material-symbols-outlined text-[160px] text-primary -mr-8 -mt-8">corporate_fare</span>
                </div>
                <p class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider mb-4">
                    Departmental Breakdown</p>
                <div class="space-y-3 relative z-10">
                    <div class="flex items-center gap-4">
                        <span class="text-body-sm font-medium w-24">Science</span>
                        <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                            <div class="bg-primary h-full rounded-full" style="width: 45%;"></div>
                        </div>
                        <span class="text-body-sm font-bold">45%</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-body-sm font-medium w-24">Arts</span>
                        <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                            <div class="bg-secondary h-full rounded-full" style="width: 30%;"></div>
                        </div>
                        <span class="text-body-sm font-bold">30%</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-body-sm font-medium w-24">Admin</span>
                        <div class="flex-1 bg-surface-container-high h-2 rounded-full overflow-hidden">
                            <div class="bg-tertiary h-full rounded-full" style="width: 25%;"></div>
                        </div>
                        <span class="text-body-sm font-bold">25%</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- Analytics & Monitoring Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter mb-gutter">
            <!-- Leave & Promotion Analytics -->
            <div class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                <div class="flex justify-between items-center mb-6">
                    <h4 class="font-headline-sm text-headline-sm text-primary">Leave &amp; Promotion Analytics</h4>
                    <div class="flex gap-2">
                        <select class="text-label-sm border-outline-variant rounded-lg bg-background px-2 py-1">
                            <option>Last 6 Months</option>
                            <option>Year to Date</option>
                        </select>
                    </div>
                </div>
                <div class="h-64 flex items-end justify-between gap-4 px-4">
                    <!-- Simulated Chart -->
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 40%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 60%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">JAN</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 60%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 45%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">FEB</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 55%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 80%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">MAR</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 75%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 30%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">APR</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 90%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 70%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">MAY</span>
                    </div>
                    <div class="flex-1 flex flex-col items-center gap-2">
                        <div class="w-full bg-primary/20 rounded-t-lg relative" style="height: 65%">
                            <div class="absolute bottom-0 w-full bg-primary rounded-t-lg" style="height: 85%">
                            </div>
                        </div>
                        <span class="text-[10px] font-bold text-on-surface-variant">JUN</span>
                    </div>
                </div>
                <div class="flex justify-center gap-6 mt-6">
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-primary rounded-full"></span>
                        <span class="text-label-sm">Promotions</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-3 h-3 bg-primary/20 rounded-full"></span>
                        <span class="text-label-sm">Leave Applications</span>
                    </div>
                </div>
            </div>
            <!-- Payroll Upload Status -->
            <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col">
                <h4 class="font-headline-sm text-headline-sm text-primary mb-6">Payroll Status: Oct 2023</h4>
                <div class="flex-1 flex flex-col items-center justify-center space-y-6">
                    <div class="relative w-40 h-40 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90">
                            <circle class="text-surface-container-high" cx="80" cy="80" fill="transparent"
                                r="70" stroke="currentColor" stroke-width="12"></circle>
                            <circle class="text-secondary" cx="80" cy="80" fill="transparent" r="70"
                                stroke="currentColor" stroke-dasharray="440" stroke-dashoffset="110" stroke-width="12">
                            </circle>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="font-headline-lg text-headline-lg text-secondary">75%</span>
                            <span class="text-label-sm text-on-surface-variant">Complete</span>
                        </div>
                    </div>
                    <div class="w-full space-y-4">
                        <div class="flex items-center justify-between text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-green-600 text-[18px]">check_circle</span>
                                Data Validation</span>
                            <span class="font-bold text-green-600">Done</span>
                        </div>
                        <div class="flex items-center justify-between text-body-sm">
                            <span class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-secondary text-[18px]">pending</span>
                                Disbursement</span>
                            <span class="font-bold text-secondary">In Progress</span>
                        </div>
                        <div class="flex items-center justify-between text-body-sm opacity-50">
                            <span class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-[18px]">schedule</span> Bank
                                Confirmation</span>
                            <span>Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Monitoring and Staff Records -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
            <!-- Left: Monitoring Sections -->
            <div class="space-y-gutter">
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-primary">verified_user</span>
                        <h4 class="font-headline-sm text-headline-sm text-primary">Clearance Monitoring</h4>
                    </div>
                    <ul class="space-y-4">
                        <li
                            class="flex items-center justify-between p-3 bg-background rounded-lg border border-outline-variant">
                            <div>
                                <p class="font-label-md text-label-md">Dept of Physics</p>
                                <p class="text-[10px] text-on-surface-variant">12 Pending Clearances</p>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant cursor-pointer">chevron_right</span>
                        </li>
                        <li
                            class="flex items-center justify-between p-3 bg-background rounded-lg border border-outline-variant">
                            <div>
                                <p class="font-label-md text-label-md">Library Services</p>
                                <p class="text-[10px] text-on-surface-variant">3 Pending Clearances</p>
                            </div>
                            <span
                                class="material-symbols-outlined text-on-surface-variant cursor-pointer">chevron_right</span>
                        </li>
                    </ul>
                </div>
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="material-symbols-outlined text-secondary">history_edu</span>
                        <h4 class="font-headline-sm text-headline-sm text-primary">Contract Renewals</h4>
                    </div>
                    <div class="space-y-3">
                        <div class="p-3 bg-secondary-container/5 rounded-lg border border-secondary/20">
                            <p class="text-label-md font-bold text-secondary">Expiring in 30 Days</p>
                            <div class="flex -space-x-2 mt-2">
                                <img class="w-8 h-8 rounded-full border-2 border-white"
                                    data-alt="A portrait of a male professor in his late 40s, looking professional and friendly. He is standing in a brightly lit academic setting. The lighting is crisp and modern, fitting a high-end corporate university aesthetic with a palette of deep navy and white."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuDba3GZ9k9bKP7pLf3a13XumCfJ3GvbJLmeZUYBEiP0HmSnkyoXQdRSUMamu5nuBgNAyepA5qAQ61UOm1DRrpbufHzIv3UehF2SR4-KPlTsx6be3xtiRwbofRv88thYhNwfcwYklS9ruoZ9gKYXTAh8N-Bxbk716xZmnFGD7L_WAWK2LMsEAEx5BLB9Pl0HdOj_5a3xZYCrEmHUVL9rd0j0JVsLtioY6yvjyQfUjuSOxQJ-IEpt7hj9p88i4gRpNtTHVSSo2zv3KKk">
                                <img class="w-8 h-8 rounded-full border-2 border-white"
                                    data-alt="A portrait of a female academic researcher in her 30s, smiling confidently. She is in a modern university library with soft architectural lighting. The scene uses professional, corporate-style lighting with clean lines and high-end university branding colors."
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuCRaMwwWC2phF9I6d73Y_lYisxCcXTulEVlY0IPvWF_hBwtrr8rVMwz_wXt0iawNnOccrPD8Cu6NhJ3B6u_KkfHU8Y2OXaF-sj4AbOqcubB0wm2SaXuSGiWqiNnaAM3GbqyLEv-W9TOHUUOcZR8vLyZ7d0pJsQHJPZ7XamRLqweDIaUUn3ZWWW8TxPr9SBoiralSVdHhXY8gaoAbO9MCaO4SKDcvDx2-aL2ghLY50NId-gR44QpCbaGy_lM_jgdnxvXqErzxRVH5GA">
                                <div
                                    class="w-8 h-8 rounded-full bg-secondary-container text-on-secondary-container text-[10px] flex items-center justify-center font-bold border-2 border-white">
                                    +18</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Right: Staff Records Table -->
            <div
                class="lg:col-span-2 bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden flex flex-col">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <h4 class="font-headline-sm text-headline-sm text-primary">Staff Records</h4>
                    <div class="flex gap-2">
                        <button class="p-2 hover:bg-surface-container-high rounded-lg text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">filter_list</span>
                        </button>
                        <button class="p-2 hover:bg-surface-container-high rounded-lg text-on-surface-variant">
                            <span class="material-symbols-outlined text-[20px]">sort</span>
                        </button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-surface-container-low border-b border-outline-variant">
                            <tr>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Employee</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Department</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Role</th>
                                <th
                                    class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                    Status</th>
                                <th class="px-6 py-4"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center font-bold">
                                            JD</div>
                                        <div>
                                            <p class="font-body-md font-bold">John Doe</p>
                                            <p class="text-body-sm text-on-surface-variant">ID: UN-4592</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-sm">School of Computing</td>
                                <td class="px-6 py-4 font-body-sm">Senior Lecturer</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ACTIVE</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center font-bold">
                                            SS</div>
                                        <div>
                                            <p class="font-body-md font-bold">Sarah Smith</p>
                                            <p class="text-body-sm text-on-surface-variant">ID: UN-8831</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-sm">Human Resources</td>
                                <td class="px-6 py-4 font-body-sm">Admin Manager</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold">ACTIVE</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary-container flex items-center justify-center font-bold">
                                            MK</div>
                                        <div>
                                            <p class="font-body-md font-bold">Michael King</p>
                                            <p class="text-body-sm text-on-surface-variant">ID: UN-2104</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-sm">Faculty of Law</td>
                                <td class="px-6 py-4 font-body-sm">Dean</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed-variant rounded-full text-[10px] font-bold">ON
                                        LEAVE</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-bold">
                                            EW</div>
                                        <div>
                                            <p class="font-body-md font-bold">Elena White</p>
                                            <p class="text-body-sm text-on-surface-variant">ID: UN-9012</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-body-sm">Social Sciences</td>
                                <td class="px-6 py-4 font-body-sm">Registrar</td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-3 py-1 bg-error-container text-on-error-container rounded-full text-[10px] font-bold">PROBATION</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <span
                                        class="material-symbols-outlined text-on-surface-variant cursor-pointer opacity-0 group-hover:opacity-100 transition-opacity">more_vert</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="p-4 bg-surface-container-low border-t border-outline-variant flex justify-center">
                    <button class="text-primary font-label-md text-label-md hover:underline">View All
                        Records</button>
                </div>
            </div>
        </div>
    </main>
@endsection
