@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Canvas -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="flex-1 p-margin-desktop bg-surface"> --}}
        <header class="mb-8">
            <div class="flex items-center gap-2 text-on-surface-variant mb-2">
                <span class="font-label-sm text-label-sm uppercase tracking-widest">Clearance Workflow</span>
                <span class="material-symbols-outlined text-sm">chevron_right</span>
                <span class="font-label-sm text-label-sm uppercase tracking-widest text-primary font-bold">Final HR
                    Review</span>
            </div>
            <h2 class="font-headline-lg text-headline-lg text-on-surface">Final HR Clearance &amp; Certificate</h2>
            <p class="font-body-md text-body-md text-on-surface-variant mt-2">Comprehensive review of all
                departmental endorsements for <span class="font-bold text-primary">Dr. Julian Kwaku Mensah</span>
            </p>
        </header>
        <div class="grid grid-cols-12 gap-gutter">
            <!-- Clearance Matrix Bento -->
            <section class="col-span-12 lg:col-span-8 space-y-gutter">
                <!-- Progress Card -->
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Departmental Endorsement
                            Matrix</h3>
                        <span
                            class="px-3 py-1 bg-tertiary-fixed text-on-tertiary-fixed rounded-full text-label-sm font-label-sm">5
                            of 5 Verified</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                        <!-- Matrix Item 1 -->
                        <div
                            class="bg-surface-container-low p-4 rounded-lg border-l-4 border-success-container flex flex-col items-center text-center gap-2 group hover:shadow-md transition-shadow">
                            <div
                                class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="font-label-md text-label-md">HOD Office</span>
                            <span class="text-[10px] text-on-surface-variant opacity-60">Sept 12, 2024</span>
                        </div>
                        <!-- Matrix Item 2 -->
                        <div
                            class="bg-surface-container-low p-4 rounded-lg border-l-4 border-success-container flex flex-col items-center text-center gap-2 group hover:shadow-md transition-shadow">
                            <div
                                class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="font-label-md text-label-md">University Library</span>
                            <span class="text-[10px] text-on-surface-variant opacity-60">Sept 14, 2024</span>
                        </div>
                        <!-- Matrix Item 3 -->
                        <div
                            class="bg-surface-container-low p-4 rounded-lg border-l-4 border-success-container flex flex-col items-center text-center gap-2 group hover:shadow-md transition-shadow">
                            <div
                                class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="font-label-md text-label-md">Finance Dept.</span>
                            <span class="text-[10px] text-on-surface-variant opacity-60">Sept 15, 2024</span>
                        </div>
                        <!-- Matrix Item 4 -->
                        <div
                            class="bg-surface-container-low p-4 rounded-lg border-l-4 border-success-container flex flex-col items-center text-center gap-2 group hover:shadow-md transition-shadow">
                            <div
                                class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="font-label-md text-label-md">ICT Services</span>
                            <span class="text-[10px] text-on-surface-variant opacity-60">Sept 18, 2024</span>
                        </div>
                        <!-- Matrix Item 5 -->
                        <div
                            class="bg-surface-container-low p-4 rounded-lg border-l-4 border-success-container flex flex-col items-center text-center gap-2 group hover:shadow-md transition-shadow">
                            <div
                                class="h-12 w-12 rounded-full bg-green-100 flex items-center justify-center text-green-700">
                                <span class="material-symbols-outlined"
                                    style="font-variation-settings: 'FILL' 1;">check_circle</span>
                            </div>
                            <span class="font-label-md text-label-md">Estate Unit</span>
                            <span class="text-[10px] text-on-surface-variant opacity-60">Sept 20, 2024</span>
                        </div>
                    </div>
                </div>
                <!-- Staff Service History Table -->
                <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant">
                        <h3 class="font-headline-sm text-headline-sm text-on-surface">Staff Service History</h3>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-surface-container-low border-b border-outline-variant">
                            <tr>
                                <th class="p-4 font-label-md text-label-md text-on-surface-variant">Period</th>
                                <th class="p-4 font-label-md text-label-md text-on-surface-variant">Designation
                                </th>
                                <th class="p-4 font-label-md text-label-md text-on-surface-variant">Faculty/Unit
                                </th>
                                <th class="p-4 font-label-md text-label-md text-on-surface-variant">Key Milestone
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-body-sm text-body-sm">2020 — 2024</td>
                                <td class="p-4 font-body-sm text-body-sm font-semibold">Senior Lecturer</td>
                                <td class="p-4 font-body-sm text-body-sm">Humanities &amp; Soc. Sciences</td>
                                <td class="p-4"><span
                                        class="px-2 py-0.5 bg-secondary-fixed text-on-secondary-fixed text-[10px] rounded uppercase font-bold">Research
                                        Lead</span></td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-body-sm text-body-sm">2016 — 2020</td>
                                <td class="p-4 font-body-sm text-body-sm font-semibold">Lecturer I</td>
                                <td class="p-4 font-body-sm text-body-sm">Dept of Sociology</td>
                                <td class="p-4"><span
                                        class="px-2 py-0.5 bg-tertiary-fixed text-on-tertiary-fixed text-[10px] rounded uppercase font-bold">Dept.
                                        Head</span></td>
                            </tr>
                            <tr class="hover:bg-surface-container-low transition-colors">
                                <td class="p-4 font-body-sm text-body-sm">2012 — 2016</td>
                                <td class="p-4 font-body-sm text-body-sm font-semibold">Lecturer II</td>
                                <td class="p-4 font-body-sm text-body-sm">Faculty of Education</td>
                                <td class="p-4"><span
                                        class="px-2 py-0.5 bg-primary-fixed text-on-primary-fixed text-[10px] rounded uppercase font-bold">PhD
                                        Completion</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>
            <!-- Certificate Preview & Action -->
            <section class="col-span-12 lg:col-span-4 space-y-gutter">
                <div class="bg-surface-container-lowest p-6 rounded-xl shadow-sm border border-outline-variant">
                    <h3 class="font-headline-sm text-headline-sm text-on-surface mb-6">Digital Certificate Preview
                    </h3>
                    <div class="relative aspect-[3/4] bg-white shadow-2xl rounded-sm p-8 flex flex-col items-center justify-between text-center overflow-hidden border-[12px] border-double border-primary/20"
                        id="certificate-preview">
                        <!-- Background watermark logic -->
                        <div class="absolute inset-0 opacity-[0.03] flex items-center justify-center pointer-events-none">
                            <span class="material-symbols-outlined text-[300px]">verified</span>
                        </div>
                        <img alt="Institutional Logo" class="w-16 h-16 mb-4 opacity-80"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuBaQKy-K57zTak9lBLWnwZLzXYDn3WdQLymmkqzNkSxnCgTXtSnr1_hkDYSFBmJCc_bxXwnMkakyZXl3_BOc6KVdgQjd3TIlRN9qcX-QMXu70l1Uq5Ct-QX4QAqK3M85JZT2OqzfcDSsKO46HKohT98HGsAe_Ny6tIB-S5K7f3JVIgRlvoAXVBnkQe6JQ6m_9H_5Y9BhiyAEYfUpAjn2_6X2aBIM7MmT9-XumU__0Czv4nrCbHyMT_6vedh0aQ699XLQgM7FE7ICyw" />
                        <div>
                            <h4 class="font-serif text-2xl font-bold text-primary mb-1">University Administration
                            </h4>
                            <p class="text-[10px] tracking-widest uppercase font-semibold text-secondary mb-6">
                                Official Clearance Certificate</p>
                            <p class="text-xs text-on-surface-variant italic mb-2">This is to certify that</p>
                            <h5 class="text-lg font-bold text-on-surface border-b-2 border-primary/20 pb-2 mb-4">
                                DR. JULIAN K. MENSAH</h5>
                            <p class="text-[10px] leading-relaxed text-on-surface-variant px-4">
                                has successfully completed the institutional clearance procedure and is hereby
                                absolved of all financial and administrative liabilities to the University.
                            </p>
                        </div>
                        <div class="w-full flex justify-between items-end mt-8">
                            <div class="text-left">
                                <div class="w-20 h-0.5 bg-outline-variant mb-1"></div>
                                <p class="text-[8px] font-bold">REGISTRAR</p>
                            </div>
                            <div class="bg-primary text-white p-2 rounded">
                                <span class="material-symbols-outlined text-sm">qr_code_2</span>
                            </div>
                            <div class="text-right">
                                <div class="w-20 h-0.5 bg-outline-variant mb-1"></div>
                                <p class="text-[8px] font-bold">DIRECTOR OF HR</p>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8 space-y-4">
                        <button
                            class="w-full bg-primary text-on-primary font-headline-sm text-headline-sm py-4 rounded-xl shadow-lg hover:shadow-primary/20 hover:scale-[1.02] active:scale-95 transition-all flex items-center justify-center gap-3"
                            id="generateBtn">
                            <span class="material-symbols-outlined">description</span>
                            Generate Clearance Certificate
                        </button>
                        <p class="text-center font-label-sm text-label-sm text-on-surface-variant">Available for
                            download in PDF &amp; Print format</p>
                    </div>
                </div>
                <!-- Staff Metadata -->
                <div class="bg-surface-container-high p-6 rounded-xl border border-outline-variant">
                    <div class="flex items-center gap-4 mb-4">
                        <img alt="Staff Member Image" class="w-16 h-16 rounded-full border-2 border-white shadow-sm"
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB7dn3sMZq6GSlD7zAWxRRitTalRzAqKsoKtLTJE8aHfv0-ehPaD-PtHwna3tf6PpFxP8xg9hx966P-LYEWJAmZSjh4d7RLynCUjoMMT_UXZAkQhVCZw0wLQOIlQFyJMpIWWAc-IpKPl1pY4WmreThOEu1HN1OHTu-3OQz2VWwahUK-px34LUqkCUeGzbx5NktiBn2oyL0o524RuLOp12RseLZgcdkevMpfPLMhJPU_7nPiNpLMNSW4e-0GoD07_RVO8aUtSir6DD0" />
                        <div>
                            <h4 class="font-label-md text-label-md font-bold">Julian K. Mensah</h4>
                            <p class="text-xs text-on-surface-variant">Staff ID: UN-2012-449</p>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <div class="flex justify-between text-xs">
                            <span class="text-on-surface-variant">Employment Status:</span>
                            <span class="font-bold text-error">Resigned</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-on-surface-variant">Effective Date:</span>
                            <span class="font-bold">Sept 30, 2024</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-on-surface-variant">Last Unit:</span>
                            <span class="font-bold">Sociology</span>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        </div>
        </section>
        </div>
    </main>
@endsection
