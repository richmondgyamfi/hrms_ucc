@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 min-h-screen"> --}}
        
        <!-- Dashboard Content -->
        <div class="p-margin-desktop max-w-max-width mx-auto">
            <!-- Alert Banner for Escalations -->
            <div class="mb-8 flex items-center gap-4 p-4 bg-error-container border-l-4 border-error rounded-lg shadow-sm">
                <span class="material-symbols-outlined text-error text-[32px]">warning</span>
                <div class="flex-1">
                    <h4 class="font-headline-sm text-headline-sm text-on-error-container">Critical SLA Breach Detected
                    </h4>
                    <p class="text-body-sm text-on-error-container opacity-90">14 tickets in 'IT Support' and 6 in
                        'Maintenance' have exceeded the 4-hour initial response window. Immediate escalation required.
                    </p>
                </div>
                <button
                    class="bg-error text-on-error px-4 py-2 rounded-lg font-label-md text-label-md hover:shadow-lg transition-all">View
                    Urgent Tickets</button>
            </div>
            <!-- Page Header -->
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="font-headline-lg text-headline-lg text-primary">Service Performance &amp; Analytics</h2>
                    <p class="text-on-surface-variant font-body-md mt-1">Real-time monitoring of institutional service
                        levels and operational efficiency.</p>
                </div>
                <div class="flex gap-2">
                    <button
                        class="flex items-center gap-2 px-4 py-2 border border-outline-variant rounded-lg font-label-md text-label-md hover:bg-surface-container transition-all">
                        <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        Last 30 Days
                    </button>
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-primary-container transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">download</span>
                        Export Report
                    </button>
                </div>
            </div>
            <!-- Key Metrics Bento Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-primary p-2 bg-primary-fixed rounded-lg">confirmation_number</span>
                        <span class="text-label-sm text-green-600 bg-green-50 px-2 py-0.5 rounded-full">+12.5%</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">Total Ticket Volume</p>
                    <p class="text-headline-md font-headline-md mt-1">1,284</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-3/4 h-full bg-primary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-secondary p-2 bg-secondary-fixed rounded-lg">speed</span>
                        <span class="text-label-sm text-secondary bg-error-container px-2 py-0.5 rounded-full">-2.1%</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">SLA Achievement</p>
                    <p class="text-headline-md font-headline-md mt-1">92.4% <span
                            class="text-body-sm text-on-surface-variant font-normal">/ 95% target</span></p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-[92%] h-full bg-secondary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span class="material-symbols-outlined text-tertiary p-2 bg-tertiary-fixed rounded-lg">timer</span>
                        <span class="text-label-sm text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Fast</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">Avg. Resolution Time</p>
                    <p class="text-headline-md font-headline-md mt-1">3h 42m</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-1/2 h-full bg-tertiary"></div>
                    </div>
                </div>
                <div
                    class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm flex flex-col">
                    <div class="flex justify-between items-start mb-4">
                        <span
                            class="material-symbols-outlined text-on-surface-variant p-2 bg-surface-container-highest rounded-lg">person_check</span>
                        <span
                            class="text-label-sm text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">Stable</span>
                    </div>
                    <p class="text-on-surface-variant font-label-md text-label-md">First Contact Resolution</p>
                    <p class="text-headline-md font-headline-md mt-1">78.1%</p>
                    <div class="mt-4 h-1 bg-surface-container rounded-full overflow-hidden">
                        <div class="w-[78%] h-full bg-primary-container"></div>
                    </div>
                </div>
            </div>
            <!-- Main Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Ticket Volume by Department -->
                <div
                    class="lg:col-span-2 bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Ticket Volume by Department</h3>
                        <div class="flex gap-2">
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-primary"></span> IT</span>
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-secondary"></span> Maintenance</span>
                            <span class="flex items-center gap-1 text-label-sm"><span
                                    class="w-2 h-2 rounded-full bg-tertiary"></span> Admin</span>
                        </div>
                    </div>
                    <div class="h-64 flex items-end justify-between gap-4 px-4">
                        <!-- Simulated Bar Chart -->
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 60%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80" style="height: 30%">
                            </div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Mon</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 80%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80" style="height: 40%">
                            </div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Tue</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 55%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 25%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Wed</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 90%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 50%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Thu</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 70%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 60%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Fri</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 20%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 15%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Sat</p>
                        </div>
                        <div class="flex-1 flex flex-col justify-end gap-2 group cursor-pointer h-full">
                            <div class="w-full bg-primary rounded-t transition-all hover:opacity-80" style="height: 15%">
                            </div>
                            <div class="w-full bg-secondary rounded-t transition-all hover:opacity-80"
                                style="height: 10%"></div>
                            <p
                                class="text-center text-[10px] mt-2 font-bold uppercase tracking-wider text-on-surface-variant">
                                Sun</p>
                        </div>
                    </div>
                </div>
                <!-- Category Heatmap -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-sm">
                    <h3 class="font-headline-sm text-headline-sm text-primary mb-6">Service Category Heatmap</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-primary text-on-primary rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">computer</span>
                            <div>
                                <p class="text-label-sm opacity-80">IT Infrastructure</p>
                                <p class="text-headline-sm">High Load</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-secondary-container text-on-secondary-container rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">build</span>
                            <div>
                                <p class="text-label-sm opacity-80">Maintenance</p>
                                <p class="text-headline-sm">Urgent</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-tertiary-container text-on-tertiary-container rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">description</span>
                            <div>
                                <p class="text-label-sm opacity-80">Registrar Ops</p>
                                <p class="text-headline-sm">Moderate</p>
                            </div>
                        </div>
                        <div
                            class="p-4 bg-surface-container-highest text-on-surface-variant rounded-lg flex flex-col justify-between aspect-square">
                            <span class="material-symbols-outlined">security</span>
                            <div>
                                <p class="text-label-sm opacity-80">Campus Safety</p>
                                <p class="text-headline-sm">Low Load</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Priority Management Table -->
            <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
                <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                    <div>
                        <h3 class="font-headline-sm text-headline-sm text-primary">Priority Management</h3>
                        <p class="text-body-sm text-on-surface-variant">Recently escalated or high-priority service
                            tickets requiring intervention.</p>
                    </div>
                    <div class="flex gap-2">
                        <div class="bg-surface-container rounded-lg p-1 flex">
                            <button class="px-3 py-1 bg-white rounded-md shadow-sm text-label-md text-primary">All
                                Tickets</button>
                            <button
                                class="px-3 py-1 text-label-md text-on-surface-variant hover:text-primary transition-colors">Assigned
                                to Me</button>
                        </div>
                        <button
                            class="material-symbols-outlined p-2 text-on-surface-variant hover:bg-surface-container transition-colors rounded-lg">filter_list</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-surface-container-low border-b border-outline-variant">
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Ticket ID
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Subject</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Department
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Officer</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">SLA Status
                                </th>
                                <th class="px-6 py-4 font-label-md text-label-md text-on-surface-variant">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2940</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">Main Server Room Cooling Failure</p>
                                    <p class="text-xs text-secondary font-bold">Priority: CRITICAL</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">Maintenance</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A portrait of a male campus facility officer wearing a high-visibility utility vest over a light blue shirt. He is in a brightly lit industrial maintenance workshop with tools organized in the background. The aesthetic is clean, professional, and duty-focused with a bright, crisp lighting profile."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDOm4kbe-PkYAW7q-RVwBuRj1JZIPmFaYyv3DnUsqYSvzLA62wpnIwb-AYOZbE9e36fYIuLJUWFfwl1vxIhAvjBnJo9S09ZC8hRyQlUmysXMr6nmwRPc9rPyaBuwLe9fxfbuwCNkJX5kEQQgGEKRgjdadmSyVd849zV-QLyNuvGlzYg8_R6w7z8D57s-EpS-8ELM1glww4J7v95X6wJz-ZLko5N_yzI60-INwyfHKDgrE2c7NasQ5ybMSTcZOrrrlgcnyXGcTyqmRE">
                                    <span class="text-body-sm">John D. Miller</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-error font-bold text-xs uppercase flex items-center gap-1">
                                            <span class="w-2 h-2 rounded-full bg-error animate-pulse"></span> EXCEEDED
                                            BY 45M
                                        </span>
                                        <div class="w-32 h-1 bg-error-container rounded-full"></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2942</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">LMS Login Portal Performance Issues</p>
                                    <p class="text-xs text-primary font-bold">Priority: HIGH</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">IT
                                        Support</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A professional headshot of a female IT specialist with a friendly expression. She is wearing a modern headset and a crisp white collared shirt. The background is a soft-focus technology office with cool blue and white tones, creating a highly modern and service-oriented corporate look."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuDp8WfOYzUn_9blhuOgGeeu5roOW962oKLLtTeppdvPivb9LUW-sYBzfyJkJMFDMgvOF7Jorm9oxnU3hRtyA5oVzhy0LshbidpvHAhVYtTEFvjlp4-GtslRA04Tzay5RRMoFEm8TKSURkIpUsrzZgaxfFiF-9Xt9PeU_H-KhoAKAt5qJPR41c48Y_0VR7JbOI1If23g79yVMbsVGMR8duMzkLkMRMebKTWGwdX8ny4i6WGYZF18G5IHKjwe-dcdYK_MF-Myao-FRQ4">
                                    <span class="text-body-sm">Sarah Jenkins</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-on-surface-variant font-bold text-xs uppercase">12m
                                            Remaining</span>
                                        <div class="w-32 h-1 bg-surface-container rounded-full overflow-hidden">
                                            <div class="w-[90%] h-full bg-secondary"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="px-6 py-4 font-label-md text-primary">#SR-2945</td>
                                <td class="px-6 py-4">
                                    <p class="text-body-md font-medium">Faculty Payroll Discrepancy (Dept of Physics)
                                    </p>
                                    <p class="text-xs text-on-surface-variant font-bold">Priority: MEDIUM</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="bg-surface-container text-on-surface-variant px-2 py-1 rounded-md text-[10px] font-bold uppercase">Finance/HR</span>
                                </td>
                                <td class="px-6 py-4 flex items-center gap-2">
                                    <img class="w-8 h-8 rounded-full border border-outline-variant"
                                        data-alt="A portrait of a confident African American female administrator in a professional academic setting. She is wearing a grey blazer over a dark top, with a clean and organized library or administrative office blurred in the background. The lighting is soft and professional, emphasizing a reliable and high-trust atmosphere."
                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBtwUpBOY0rKR7g56SkrUpC287Ee0N35T_AFnUmTYSftknzxCxLV4XKbmAjkORnA762OldsLTfsVbn0gHY_rPeJQEo3GgX_ByKWGclgCot285zDmYsBnJjscBJf7bpgkPytMZJdX7gbwgIqy5Olo7hdMARCDa5Q1i7_poNlI109RJIzYPHPoJu9WnHdI4tg5BT-8sQk4SGBRXp176bjYEwpbw4FDpch_35fEv8k08ErHHUsVzob3GQSG2VcGJW4LzIolbLnRKZ7GxY">
                                    <span class="text-body-sm">Dr. Alicia Vance</span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-green-600 font-bold text-xs uppercase">On Track</span>
                                        <div class="w-32 h-1 bg-surface-container rounded-full overflow-hidden">
                                            <div class="w-[45%] h-full bg-primary"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <button
                                        class="bg-primary text-on-primary px-3 py-1.5 rounded-lg text-label-sm font-semibold hover:opacity-80 transition-all">Update</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="p-4 bg-surface-container-low border-t border-outline-variant flex justify-between items-center">
                    <p class="text-label-sm text-on-surface-variant">Showing 3 of 156 active priority tickets</p>
                    <div class="flex gap-2">
                        <button
                            class="material-symbols-outlined p-1 rounded hover:bg-surface-container transition-colors disabled:opacity-50"
                            disabled="">chevron_left</button>
                        <button
                            class="material-symbols-outlined p-1 rounded hover:bg-surface-container transition-colors">chevron_right</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
