@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <!-- Dashboard Layout Grid -->
        <div class="flex-1 p-margin-desktop grid grid-cols-12 gap-gutter h-[calc(100vh-80px)] overflow-hidden">
            <!-- Left Column: Appraisal Queue -->
            <section class="col-span-3 flex flex-col gap-4 overflow-hidden">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-headline-sm font-headline-sm text-primary">Pending Reviews</h3>
                    <span
                        class="bg-primary-container text-on-primary-container px-2 py-0.5 rounded text-label-sm font-label-sm">12
                        Active</span>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar flex flex-col gap-3 pr-2">
                    <!-- Appraisal Card 1 (Active/Selected) -->
                    <div
                        class="bg-surface-container-lowest p-4 rounded-xl border-l-4 border-primary shadow-[0_4px_12px_rgba(0,6,102,0.1)] cursor-pointer hover:bg-white transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant px-2 py-0.5 rounded">Pending
                                Review</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 24</span>
                        </div>
                        <p class="font-bold text-primary text-body-md truncate">Dr. Kwame Mensah</p>
                        <p class="text-label-sm text-on-surface-variant">Dept. of Computer Science</p>
                    </div>
                    <!-- Appraisal Card 2 -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-surface-container-highest text-on-surface-variant px-2 py-0.5 rounded">Drafted</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 22</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">Prof. Sarah Boateng</p>
                        <p class="text-label-sm text-on-surface-variant">Biological Sciences</p>
                    </div>
                    <!-- Appraisal Card 3 -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-tertiary-fixed text-on-tertiary-fixed-variant px-2 py-0.5 rounded">Submitted</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 21</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">Mrs. Esther Appiah</p>
                        <p class="text-label-sm text-on-surface-variant">Registrar's Office</p>
                    </div>
                    <!-- More cards for visual density -->
                    <div
                        class="bg-white p-4 rounded-xl border border-outline-variant hover:border-primary-container hover:shadow-sm cursor-pointer transition-all">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="text-label-sm font-label-sm bg-secondary-fixed text-on-secondary-fixed-variant px-2 py-0.5 rounded">Pending
                                Review</span>
                            <span class="text-label-sm font-label-sm text-outline">Oct 19</span>
                        </div>
                        <p class="font-bold text-on-surface text-body-md truncate">John Doe</p>
                        <p class="text-label-sm text-on-surface-variant">Security Unit</p>
                    </div>
                </div>
            </section>
            <!-- Center Column: Profile & Self-Assessment -->
            <section class="col-span-5 flex flex-col gap-6 overflow-hidden">
                <div class="bg-white rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.05)] border border-outline-variant p-6">
                    <div class="flex gap-6 items-start">
                        <img alt="Staff member profile"
                            class="w-24 h-24 rounded-lg object-cover border border-outline-variant"
                            data-alt="A professional portrait of a university staff member in business attire. The subject is a person of West African descent, smiling warmly. High-quality corporate photography lighting with a soft-focus library background that matches the university's academic atmosphere. Minimalist and authoritative lighting."
                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAanZOvNB1xmHXivSf0lYRSWhzD61Hq4IMC0PbOJey4tYRtfuwIkZEShBvibhQmDagREm8EFCNYYLScDf3131U5HDTJt-0HZvoQRralQ-3LtXYt3nbn0dW93TF5QRUsprkA2z6b16DKZr88MiFjro804VabX_4WaL7fmNS6_7tFIPwuNxeLhtvLxDWrzvyH8c4AG4PoO57frKewF_n5TDhSBpKc2UJO5-awh_Fp9lU-vRercAl6VajxFXNN2OZW1jt9s8MeNeUvd1Y" />
                        <div class="flex-1">
                            <div class="flex justify-between items-start">
                                <h3 class="text-headline-md font-headline-md text-primary">Dr. Kwame Mensah</h3>
                                <button class="text-primary hover:bg-primary-fixed p-1 rounded transition-colors">
                                    <span class="material-symbols-outlined" data-icon="open_in_new">open_in_new</span>
                                </button>
                            </div>
                            <p class="text-body-md text-on-surface-variant mb-1">Senior Lecturer • Staff ID: UCC-8829
                            </p>
                            <div class="flex gap-2 mt-2">
                                <span
                                    class="text-label-sm font-label-sm text-primary-container bg-primary-fixed px-3 py-1 rounded-full">Permanent
                                    Staff</span>
                                <span
                                    class="text-label-sm font-label-sm text-tertiary-fixed-variant bg-tertiary-fixed px-3 py-1 rounded-full">Review
                                    Period: 2023/24</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Self Assessment Details -->
                <div
                    class="flex-1 bg-white rounded-xl shadow-[0_4px_12px_rgba(0,6,102,0.05)] border border-outline-variant flex flex-col overflow-hidden">
                    <div
                        class="p-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-low">
                        <h4 class="text-label-md font-label-md text-on-surface-variant uppercase tracking-wider">
                            Self-Assessment Data</h4>
                        <span class="text-label-sm font-label-sm text-outline">Submitted on Oct 24, 2024</span>
                    </div>
                    <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-6">
                        <!-- Goal 1 -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-primary">1. Research Output &amp; Publications</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "This year, I successfully published 3 papers in peer-reviewed journals (Q1 ranking) and
                                completed the first draft of my upcoming textbook on Distributed Systems. I also
                                supervised 5 Master's thesis projects to completion."
                            </div>
                        </div>
                        <!-- Goal 2 -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-primary">2. Community Engagement</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "Represented the Department in the National STEM Outreach program. Led the team that
                                organized the regional hackathon for secondary school students, reaching over 200
                                participants."
                            </div>
                        </div>
                        <!-- Challenges -->
                        <div class="space-y-2">
                            <h5 class="text-body-md font-bold text-secondary">Identified Challenges</h5>
                            <div
                                class="bg-surface-container-low p-4 rounded-lg border border-outline-variant italic text-body-sm text-on-surface-variant">
                                "The main challenge remains the lack of high-performance computing resources in the
                                departmental lab, which delayed some of the large-scale simulations for my third
                                publication."
                            </div>
                        </div>
                        <!-- Metric Preview -->
                        <div class="grid grid-cols-2 gap-4 pt-4">
                            <div class="border border-outline-variant rounded-lg p-3">
                                <p class="text-label-sm text-outline mb-1">Self-Rating (Avg)</p>
                                <p class="text-headline-sm font-bold text-primary">4.8 / 5.0</p>
                            </div>
                            <div class="border border-outline-variant rounded-lg p-3">
                                <p class="text-label-sm text-outline mb-1">Completion Rate</p>
                                <p class="text-headline-sm font-bold text-primary">92%</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Right Column: Supervisor Assessment Panel -->
            <section
                class="col-span-4 bg-surface-container-low rounded-xl border border-outline-variant flex flex-col overflow-hidden">
                <div class="p-6 bg-primary text-on-primary">
                    <h3 class="text-headline-sm font-headline-sm">Supervisor Assessment</h3>
                    <p class="text-label-sm opacity-80 mt-1">Reviewing as Head of Department</p>
                </div>
                <div class="flex-1 overflow-y-auto custom-scrollbar p-6 space-y-8">
                    <!-- Scoring Scales -->
                    <div class="space-y-6">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Performance
                            Scoring (1-5)</label>
                        <div class="space-y-4">
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-body-sm font-semibold">Quality of Work</span>
                                    <span class="text-primary font-bold">4.0</span>
                                </div>
                                <div class="flex gap-2">
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">1</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">2</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">3</button>
                                    <button class="flex-1 h-8 rounded bg-primary text-white text-label-sm">4</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">5</button>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between mb-1">
                                    <span class="text-body-sm font-semibold">Reliability &amp; Ethics</span>
                                    <span class="text-primary font-bold">5.0</span>
                                </div>
                                <div class="flex gap-2">
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">1</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">2</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">3</button>
                                    <button
                                        class="flex-1 h-8 rounded bg-surface-container-highest hover:bg-primary-container hover:text-white transition-all text-label-sm">4</button>
                                    <button class="flex-1 h-8 rounded bg-primary text-white text-label-sm">5</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Recommendation -->
                    <div class="space-y-4">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Recommendation</label>
                        <select
                            class="w-full bg-white border border-outline-variant rounded-lg p-3 text-body-sm focus:ring-2 focus:ring-primary outline-none">
                            <option value="">Select Action</option>
                            <option selected="" value="promote">Promote to Senior Lecturer Grade II</option>
                            <option value="increment">Annual Salary Increment</option>
                            <option value="training">Training Required</option>
                            <option value="no-action">Satisfactory (No further action)</option>
                        </select>
                    </div>
                    <!-- Comments -->
                    <div class="space-y-4">
                        <label
                            class="block text-label-md font-label-md text-on-surface-variant uppercase tracking-tight">Formal
                            Reviewer Comments</label>
                        <textarea
                            class="w-full bg-white border border-outline-variant rounded-lg p-4 text-body-sm h-32 focus:ring-2 focus:ring-primary outline-none"
                            placeholder="Provide detailed reasoning for your recommendation..."></textarea>
                    </div>
                </div>
                <!-- Footer Actions -->
                <div class="p-6 bg-white border-t border-outline-variant grid grid-cols-2 gap-4">
                    <button
                        class="flex items-center justify-center gap-2 border border-secondary text-secondary py-3 px-4 rounded-lg text-label-md font-label-md hover:bg-error-container transition-colors">
                        <span class="material-symbols-outlined text-[20px]"
                            data-icon="assignment_return">assignment_return</span>
                        Return to Staff
                    </button>
                    <button
                        class="flex items-center justify-center gap-2 bg-primary text-white py-3 px-4 rounded-lg text-label-md font-label-md hover:bg-primary-container transition-all shadow-md">
                        <span class="material-symbols-outlined text-[20px]" data-icon="check_circle">check_circle</span>
                        Approve
                    </button>
                </div>
            </section>
        </div>
    </main>
@endsection
