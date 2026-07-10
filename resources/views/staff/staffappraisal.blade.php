@extends('layouts.app')

@section('title', 'Staff Self-Assessment')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="ml-72 min-h-screen flex flex-col"> --}}

        <!-- Appraisal Content -->
        <div class="p-margin-desktop max-w-5xl mx-auto w-full">
            <!-- Multi-step Stepper -->
            <div class="mb-10 flex border-b border-outline-variant">
                <button class="px-6 py-4 text-label-md font-label-md text-primary border-b-2 border-primary">1. Goals
                    &amp; KPIs</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">2.
                    Competency</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">3.
                    Narrative</button>
                <button
                    class="px-6 py-4 text-label-md font-label-md text-on-surface-variant hover:bg-surface-container-low transition-colors">4.
                    Development</button>
            </div>
            <div class="space-y-gutter">
                <!-- Section 1: Goal Setting & KPI Tracking -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] overflow-hidden border border-outline-variant">
                    <div
                        class="px-6 py-4 border-b border-outline-variant bg-surface-container-low flex justify-between items-center">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 1: Goal Setting &amp; KPI
                            Tracking</h3>
                        <button class="text-primary flex items-center gap-1 text-label-md font-label-md hover:underline">
                            <span class="material-symbols-outlined" data-icon="add_circle">add_circle</span> Add Goal
                        </button>
                    </div>
                    <div class="p-6">
                        <table class="w-full border-collapse">
                            <thead>
                                <tr class="text-left border-b border-outline-variant">
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Agreed Goal / KPI</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Weight</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Progress</th>
                                    <th
                                        class="pb-4 text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                                        Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Publish 2 Q1 Journal Papers
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Academic research output for
                                            2023/24 cycle</div>
                                    </td>
                                    <td class="py-4 text-body-md">40%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 50%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">50%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container/20 text-tertiary font-label-sm text-xs rounded-full uppercase">On
                                            Track</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Curriculum Redesign: CS-402
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Update course materials for
                                            AI integration</div>
                                    </td>
                                    <td class="py-4 text-body-md">30%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 100%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">100%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-green-100 text-green-800 font-label-sm text-xs rounded-full uppercase">Completed</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-surface-container-low transition-colors">
                                    <td class="py-4 pr-4">
                                        <div class="text-body-md font-bold text-on-surface">Supervise 5 Honors Theses
                                        </div>
                                        <div class="text-body-sm text-on-surface-variant">Guiding final year students
                                            through research</div>
                                    </td>
                                    <td class="py-4 text-body-md">30%</td>
                                    <td class="py-4 w-48">
                                        <div class="flex items-center gap-3">
                                            <div class="w-full bg-surface-container rounded-full h-2">
                                                <div class="bg-primary h-2 rounded-full" style="width: 80%"></div>
                                            </div>
                                            <span class="text-label-sm font-label-sm text-primary">80%</span>
                                        </div>
                                    </td>
                                    <td class="py-4">
                                        <span
                                            class="px-3 py-1 bg-tertiary-container/20 text-tertiary font-label-sm text-xs rounded-full uppercase">On
                                            Track</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
                <!-- Section 2: Competency Evaluation -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] overflow-hidden border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 2: Competency Evaluation
                        </h3>
                    </div>
                    <div class="p-6 space-y-8">
                        <p class="text-body-md text-on-surface-variant italic">Rate your performance in the following
                            core academic pillars using the scale: 1 (Poor) to 5 (Outstanding).</p>
                        <div class="space-y-6">
                            <!-- Research -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">Research &amp; Scholarship</h4>
                                        <p class="text-body-sm text-on-surface-variant">Quality and quantity of
                                            publications, grants, and scholarly activities.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="research" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Teaching -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">Teaching &amp; Instruction</h4>
                                        <p class="text-body-sm text-on-surface-variant">Instructional design, student
                                            evaluations, and pedagogical innovation.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="teaching" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Service -->
                            <div class="p-4 rounded-lg bg-surface-container-low border border-outline-variant/30">
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                                    <div>
                                        <h4 class="text-body-md font-bold text-primary">University &amp; Community
                                            Service</h4>
                                        <p class="text-body-sm text-on-surface-variant">Committee work, public
                                            outreach, and administrative contributions.</p>
                                    </div>
                                    <div class="flex gap-4">
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">1</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">2</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input checked=""
                                                class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span class="text-label-sm font-label-sm text-primary">3</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">4</span>
                                        </label>
                                        <label class="flex flex-col items-center gap-1 cursor-pointer group">
                                            <input class="w-6 h-6 text-primary focus:ring-primary border-outline-variant"
                                                name="service" type="radio" />
                                            <span
                                                class="text-label-sm font-label-sm text-on-surface-variant group-hover:text-primary">5</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section 3: Self-Assessment Narrative -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 3: Self-Assessment Narrative
                        </h3>
                    </div>
                    <div class="p-6">
                        <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Reflect on your
                            achievements, challenges, and significant contributions during this appraisal cycle.</label>
                        <textarea class="w-full h-40 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                            placeholder="Enter your reflection here..."></textarea>
                        <p class="mt-2 text-label-sm text-on-surface-variant text-right">Words: 0/500</p>
                    </div>
                </section>
                <!-- Section 4: Development Plan -->
                <section
                    class="bg-surface-container-lowest rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.1)] border border-outline-variant">
                    <div class="px-6 py-4 border-b border-outline-variant bg-surface-container-low">
                        <h3 class="text-headline-sm font-headline-sm text-primary">Section 4: Development Plan</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Short-term
                                Goals (Next 12 months)</label>
                            <textarea class="w-full h-24 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                                placeholder="What are your primary objectives for the coming year?"></textarea>
                        </div>
                        <div>
                            <label class="block text-label-md font-label-md text-on-surface-variant mb-2">Training
                                &amp; Support Required</label>
                            <textarea class="w-full h-24 rounded-lg border-outline-variant focus:border-primary focus:ring-primary text-body-md"
                                placeholder="Identify any resources, training, or mentorship needed to achieve your goals."></textarea>
                        </div>
                    </div>
                </section>
                <!-- Sticky Action Footer -->
                <div
                    class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col md:flex-row justify-between items-center gap-4 sticky bottom-8 shadow-lg">
                    <div class="flex items-center gap-2 text-on-surface-variant">
                        <span class="material-symbols-outlined text-green-600" data-icon="cloud_done">cloud_done</span>
                        <span class="text-label-md font-label-md">Last saved at 10:45 AM</span>
                    </div>
                    <div class="flex gap-4">
                        <button
                            class="px-8 py-3 border border-primary text-primary text-label-md font-label-md rounded-lg hover:bg-surface-container-low transition-colors">
                            Save Draft
                        </button>
                        <button
                            class="px-8 py-3 bg-primary text-on-primary text-label-md font-label-md rounded-lg shadow hover:opacity-90 transition-opacity flex items-center gap-2">
                            Submit to HOD
                            <span class="material-symbols-outlined" data-icon="send">send</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- System Footer -->
        <footer class="mt-auto py-8 border-t border-outline-variant bg-surface-container-low">
            <div class="px-margin-desktop flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <img alt="University Crest Logo" class="h-8 w-8 grayscale opacity-50"
                        src="https://lh3.googleusercontent.com/aida-public/AB6AXuAWJyAaIK3_VJcxdMMSC-EuGkUsis52yHluI0sXkwhgAi7BgKwUvt0PH6FA-AmCwgiWxqe6kT7WNlEifL9_M4XXORLzA5cfedVPy2iLg50IPp-vBDXjaVcR5-ROdEu8swlXwEcsH32EDphnvRnH9AlNiyaMUFcNk0v4_w70gVVP-_lkqoEUAoWAIq1MzCGnqiJJ5kEhSRSFDcqrjrOJsZIYoQrI9XRnzrfe5nYugz1qSSs08sfTDsslFcXB1cF6CDl_IsiFrmcZHWE" />
                    <p class="text-label-sm font-label-sm text-on-surface-variant">© 2024 University Staff Appraisal
                        System | Academic Affairs Division</p>
                </div>
                <div class="flex gap-6 text-label-sm font-label-sm text-on-surface-variant">
                    <a class="hover:text-primary underline" href="#">Privacy Policy</a>
                    <a class="hover:text-primary underline" href="#">Staff Handbook</a>
                    <a class="hover:text-primary underline" href="#">Help Desk</a>
                </div>
            </div>
        </footer>
    </main>
@endsection
