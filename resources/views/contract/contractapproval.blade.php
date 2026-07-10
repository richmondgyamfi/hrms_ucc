@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-64 pt-20 p-margin-desktop min-h-screen"> --}}
        <div class="max-w-max-width mx-auto">
            <!-- Page Header -->
            <div class="flex justify-between items-end mb-8">
                <div>
                    <nav class="flex text-xs text-on-surface-variant mb-2 gap-2">
                        <span>Main</span>
                        <span>/</span>
                        <span class="font-semibold text-primary">HR Contract Monitoring</span>
                    </nav>
                    <h1 class="font-headline-lg text-headline-lg text-primary">HR Contract Monitoring Dashboard</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant mt-1">Institutional oversight of
                        academic and administrative employment agreements.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="flex items-center gap-2 px-5 py-2.5 border border-primary text-primary rounded-xl font-label-md text-label-md hover:bg-primary/5 transition-all">
                        <span class="material-symbols-outlined text-[20px]" data-icon="upload_file">upload_file</span>
                        Bulk Import Contracts
                    </button>
                    <button
                        class="flex items-center gap-2 px-5 py-2.5 bg-primary text-on-primary rounded-xl font-label-md text-label-md shadow-sm hover:opacity-90 transition-all">
                        <span class="material-symbols-outlined text-[20px]" data-icon="add">add</span>
                        New Contract
                    </button>
                </div>
            </div>
            <!-- Bento Metrics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter mb-8">
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-error-container/30 rounded-lg">
                            <span class="material-symbols-outlined text-secondary"
                                data-icon="event_upcoming">event_upcoming</span>
                        </div>
                        <span class="text-secondary font-label-md text-label-md">+12%</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                            Expiring in 30 Days</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">42</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-tertiary-fixed/30 rounded-lg">
                            <span class="material-symbols-outlined text-tertiary"
                                data-icon="pending_actions">pending_actions</span>
                        </div>
                        <span class="text-on-surface-variant font-label-md text-label-md">-3%</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">
                            Pending Renewals</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">128</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-white p-6 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between hover:shadow-md transition-shadow">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-surface-container-high rounded-lg">
                            <span class="material-symbols-outlined text-primary" data-icon="timer">timer</span>
                        </div>
                        <span class="text-on-surface-variant font-label-md text-label-md">Goal: 5d</span>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-on-surface-variant font-label-md text-label-md uppercase tracking-wider">Avg
                            Processing Time</h3>
                        <p class="text-[32px] font-bold text-primary mt-1">6.4d</p>
                    </div>
                </div>
                <div
                    class="md:col-span-1 bg-primary p-6 rounded-xl shadow-sm flex flex-col justify-between text-on-primary hover:opacity-95 transition-all">
                    <div class="flex justify-between items-start">
                        <div class="p-3 bg-white/10 rounded-lg">
                            <span class="material-symbols-outlined" data-icon="verified">verified</span>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-white/70 font-label-md text-label-md uppercase tracking-wider">Compliance Rate
                        </h3>
                        <p class="text-[32px] font-bold mt-1">98.2%</p>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-gutter">
                <!-- Management Queue (Approvals) -->
                <div class="lg:col-span-2 space-y-gutter">
                    <div class="bg-white rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                        <div class="p-6 border-b border-outline-variant flex justify-between items-center">
                            <h2 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2">
                                <span class="material-symbols-outlined" data-icon="rule">rule</span>
                                Management Approval Queue
                            </h2>
                            <button class="text-primary font-label-md text-label-md hover:underline">View All</button>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-surface-container-low">
                                    <tr>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Faculty/Staff</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Department</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Expiry Date</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">
                                            Status</th>
                                        <th
                                            class="px-6 py-4 font-label-md text-label-md text-on-surface-variant uppercase tracking-wider text-right">
                                            Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-outline-variant">
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile" class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvuhyXESgzSZPyxXdL9TbTcvMoF3b0KiWIxNyAzzQzJUlSJk9CVM5ptIKz-C8_iz5entpRDZfFZPtToiZdap52IeOYW5Q5XuXtkQDCxTXRlue_FnjmPB5rNZ5lpeE28_X7svLctTM3EkvB8myxeSbWujmo4KqqnxiPIQVRW9GcKXaVQ_P_UmGSayfB971T9-_PyoUnSkL3501cJ6HuePPwIwb2OMK7Zd4XqAEZAwFTKlCJ4yE0KzvLzx2TgFqqxjcDf3L_IK4wyUU">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Dr. Julian
                                                        Forrester</div>
                                                    <div class="text-xs text-on-surface-variant">Senior Lecturer (L7)
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Computer
                                            Science</td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-secondary font-semibold">14
                                            Oct 2024</td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-error-container text-on-error-container">Critical</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"
                                                    title="Send Notification">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span>
                                                </button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"
                                                    title="Generate Letter">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span>
                                                </button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"
                                                    title="Approve Renewal">
                                                    <span class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile" class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuD76ZCpv9fHtZAo3FYnNuEGZY9ltuvAwdIljKR1ryj--JAEKTnjk9VVac_4gwYbB_y27u1RCXZHpAIRtuLIcLqlNDFJszWFjthU15uani3dbMhmC9FfSJA5_9L1Xw7btuOP0bi24M7wdMWemfWCptSwuveEx1EdOUTYw2YHGg6AKOWU2fQfo7sdr7kkPgUuooVPArTYgUlf_LrjNagQsS1fBKu_PS7-W9b38zyDG7YdWiMRMdyYncGkbe4R4qyNUrJw4Q4mAPlv-S8">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Sarah
                                                        Williams</div>
                                                    <div class="text-xs text-on-surface-variant">Lab Coordinator</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Biomedical
                                            Sciences</td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">22 Oct 2024
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-tertiary-fixed text-on-tertiary-fixed">Pending
                                                Review</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span></button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span></button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-surface-container-low transition-colors group">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-9 h-9 rounded-full bg-surface-container-highest flex-shrink-0">
                                                    <img alt="Staff Profile"
                                                        class="w-full h-full object-cover rounded-full"
                                                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuCRDi46KPK8j8a4KFo-1lXh6L5DVRWYfGGB-MU8zUZnE-93zjWjsBrEC8D2O_4yKhbbTGOJSs8kXM0CPUSzbD2kJIZK7CdZOt6HY9EZpOPMH4GFnMlhUvtrNcZ6GDsHA_44P79cx0CD473axK69K-ZvPpXsrqlKgUzeZazs8YkHa-2zS9g92ifG8uU4AV3BOzH4n6dmZt7OZHlha3gCC_lIlGUrg0RAthwN89LWXZAjTOBE8O5GNgh-4NL0RDY8XtZdb8CfJl50iX4">
                                                </div>
                                                <div>
                                                    <div class="font-label-md text-label-md text-primary">Robert
                                                        Kingston</div>
                                                    <div class="text-xs text-on-surface-variant">Assistant Professor
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">Mathematics
                                        </td>
                                        <td class="px-6 py-4 font-body-sm text-body-sm text-on-surface">05 Nov 2024
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-surface-container-highest text-on-surface-variant">Drafting</span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div
                                                class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="mail">mail</span></button>
                                                <button class="p-2 text-primary hover:bg-primary/10 rounded-lg"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="description">description</span></button>
                                                <button class="p-2 text-white bg-primary rounded-lg shadow-sm"><span
                                                        class="material-symbols-outlined text-[20px]"
                                                        data-icon="check">check</span></button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Visual Data Card -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                            <h3 class="font-headline-sm text-headline-sm text-primary mb-4">Renewal Breakdown</h3>
                            <div class="h-48 flex items-end justify-between px-4 pb-2 border-b border-outline-variant">
                                <div class="w-12 bg-primary rounded-t-lg relative group" style="height: 85%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        85%</div>
                                </div>
                                <div class="w-12 bg-primary/60 rounded-t-lg relative group" style="height: 40%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        40%</div>
                                </div>
                                <div class="w-12 bg-secondary rounded-t-lg relative group" style="height: 15%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        15%</div>
                                </div>
                                <div class="w-12 bg-tertiary-container rounded-t-lg relative group" style="height: 60%;">
                                    <div
                                        class="absolute -top-8 left-1/2 -translate-x-1/2 bg-inverse-surface text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity">
                                        60%</div>
                                </div>
                            </div>
                            <div
                                class="flex justify-between mt-4 text-[10px] font-bold text-on-surface-variant uppercase tracking-tighter">
                                <span>FT Academic</span>
                                <span>Support Staff</span>
                                <span>Visiting Prof</span>
                                <span>Research</span>
                            </div>
                        </div>
                        <div class="bg-primary-container p-6 rounded-xl shadow-sm relative overflow-hidden group">
                            <div class="relative z-10">
                                <h3 class="text-on-primary font-headline-sm text-headline-sm">Renewal Compliance</h3>
                                <p class="text-on-primary-container text-body-sm mt-2">Generate the monthly compliance
                                    report for the University Senate.</p>
                                <button
                                    class="mt-8 px-6 py-2.5 bg-white text-primary font-label-md text-label-md rounded-xl shadow-sm hover:scale-105 transition-transform flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]"
                                        data-icon="file_download">file_download</span>
                                    Generate Report
                                </button>
                            </div>
                            <span
                                class="material-symbols-outlined absolute -bottom-8 -right-8 text-[160px] text-white/5 rotate-12 group-hover:rotate-0 transition-transform duration-700"
                                data-icon="security">security</span>
                        </div>
                    </div>
                </div>
                <!-- Expiry Calendar & Alerts Sidebar -->
                <div class="lg:col-span-1 space-y-gutter">
                    <!-- Expiry Calendar -->
                    <div class="bg-white rounded-xl shadow-sm border border-outline-variant p-6">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="font-headline-sm text-headline-sm text-primary">Expiry Calendar</h3>
                            <div class="flex gap-1">
                                <button class="p-1 hover:bg-surface-container rounded transition-colors"><span
                                        class="material-symbols-outlined text-[20px]"
                                        data-icon="chevron_left">chevron_left</span></button>
                                <button class="p-1 hover:bg-surface-container rounded transition-colors"><span
                                        class="material-symbols-outlined text-[20px]"
                                        data-icon="chevron_right">chevron_right</span></button>
                            </div>
                        </div>
                        <div class="text-center font-label-md text-label-md text-primary mb-4">October 2024</div>
                        <div class="grid grid-cols-7 gap-2 text-center text-[11px] font-bold text-on-surface-variant mb-2">
                            <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
                        </div>
                        <div class="grid grid-cols-7 gap-2">
                            <!-- Simple calendar placeholder -->
                            <div class="aspect-square flex items-center justify-center text-[12px] opacity-20">29</div>
                            <div class="aspect-square flex items-center justify-center text-[12px] opacity-20">30</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium bg-surface-container rounded-lg">
                                1</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                2</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                3</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                4</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                5</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                6</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                7</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                8</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                9</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                10</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                11</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                12</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                13</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-bold bg-secondary text-white rounded-lg shadow-sm">
                                14</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                15</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                16</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                17</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                18</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                19</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                20</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                21</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-bold border-2 border-secondary text-secondary rounded-lg">
                                22</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                23</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                24</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                25</div>
                            <div
                                class="aspect-square flex items-center justify-center text-[12px] font-medium hover:bg-surface-container rounded-lg cursor-pointer">
                                26</div>
                        </div>
                        <div class="mt-6 space-y-3">
                            <div
                                class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border-l-4 border-secondary">
                                <div class="text-[10px] font-bold text-secondary uppercase">Oct 14</div>
                                <div class="text-[12px] font-medium text-primary">Dr. Julian Forrester Expiry</div>
                            </div>
                            <div
                                class="flex items-center gap-3 p-3 bg-surface-container-low rounded-lg border-l-4 border-tertiary">
                                <div class="text-[10px] font-bold text-tertiary uppercase">Oct 22</div>
                                <div class="text-[12px] font-medium text-primary">Sarah Williams Expiry</div>
                            </div>
                        </div>
                    </div>
                    <!-- Quick Actions Cluster -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-4">
                            Bulk Operations</h3>
                        <div class="space-y-3">
                            <button
                                class="w-full flex justify-between items-center p-4 bg-surface-container-low hover:bg-surface-container transition-all rounded-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                        <span class="material-symbols-outlined" data-icon="send">send</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-label-md text-label-md text-primary">Send Notifications</div>
                                        <div class="text-[11px] text-on-surface-variant">42 Staff members pending</div>
                                    </div>
                                </div>
                                <span
                                    class="material-symbols-outlined text-outline group-hover:translate-x-1 transition-transform"
                                    data-icon="chevron_right">chevron_right</span>
                            </button>
                            <button
                                class="w-full flex justify-between items-center p-4 bg-surface-container-low hover:bg-surface-container transition-all rounded-xl group">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-white rounded-lg flex items-center justify-center text-primary group-hover:scale-110 transition-transform">
                                        <span class="material-symbols-outlined" data-icon="post_add">post_add</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-label-md text-label-md text-primary">Generate Renewal Letters
                                        </div>
                                        <div class="text-[11px] text-on-surface-variant">Batch process 15 docs</div>
                                    </div>
                                </div>
                                <span
                                    class="material-symbols-outlined text-outline group-hover:translate-x-1 transition-transform"
                                    data-icon="chevron_right">chevron_right</span>
                            </button>
                        </div>
                    </div>
                    <!-- Team Activity -->
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-outline-variant">
                        <h3 class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider mb-4">
                            Approval Feed</h3>
                        <div
                            class="space-y-6 relative before:absolute before:left-3 before:top-2 before:bottom-2 before:w-[1px] before:bg-outline-variant">
                            <div class="relative pl-10">
                                <div
                                    class="absolute left-0 top-0 w-6 h-6 bg-primary text-white rounded-full flex items-center justify-center ring-4 ring-white">
                                    <span class="material-symbols-outlined text-[14px]"
                                        data-icon="done_all">done_all</span>
                                </div>
                                <p class="text-[13px] font-medium text-primary">Contract Renewed</p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">Dean Approved: Prof. Aris Thorne
                                </p>
                                <p class="text-[10px] text-outline mt-1 uppercase">2 hours ago</p>
                            </div>
                            <div class="relative pl-10">
                                <div
                                    class="absolute left-0 top-0 w-6 h-6 bg-tertiary text-white rounded-full flex items-center justify-center ring-4 ring-white">
                                    <span class="material-symbols-outlined text-[14px]"
                                        data-icon="priority_high">priority_high</span>
                                </div>
                                <p class="text-[13px] font-medium text-primary">Flagged for Review</p>
                                <p class="text-[11px] text-on-surface-variant mt-0.5">Budget Variance: Lab Services
                                    Unit</p>
                                <p class="text-[10px] text-outline mt-1 uppercase">5 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
