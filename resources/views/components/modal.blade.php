<!-- Publish Modal -->
<div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/50 backdrop-blur-sm hidden"
    id="new-circular-modal" role="dialog" aria-modal="true" aria-labelledby="new-circular-title">
    <div class="bg-surface-container-lowest w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200"
        onclick="event.stopPropagation()">
        <div class="p-6 border-b border-outline-variant flex justify-between items-center bg-primary text-on-primary">
            <h3 class="font-headline-sm text-headline-sm" id="new-circular-title">Publish New Circular</h3>
            <button class="hover:bg-white/20 p-1 rounded-full transition-colors" type="button"
                onclick="toggleModal('new-circular-modal')">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="p-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-label-md font-label-md mb-2">Circular Title</label>
                    <input class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary"
                        placeholder="e.g. Annual Staff Performance Review 2024" type="text" />
                </div>
                <div>
                    <label class="block text-label-md font-label-md mb-2">Reference Number</label>
                    <input class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary"
                        placeholder="UCC/REG/CIRC/..." type="text" />
                </div>
                <div>
                    <label class="block text-label-md font-label-md mb-2">Category</label>
                    <select
                        class="w-full border-outline-variant rounded-xl p-3 focus:ring-primary focus:border-primary">
                        <option>Administrative</option>
                        <option>Academic Affairs</option>
                        <option>Human Resources</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-label-md font-label-md mb-2">Upload Document (PDF/DOCX)</label>
                <div
                    class="border-2 border-dashed border-outline-variant rounded-2xl p-8 flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[48px] text-on-surface-variant mb-2">upload_file</span>
                    <p class="text-body-md font-medium">Click to upload or drag and drop</p>
                    <p class="text-xs text-on-surface-variant">Max file size: 10MB</p>
                </div>
            </div>
        </div>
        <div
            class="p-6 border-t border-outline-variant bg-surface-container-low flex flex-col sm:flex-row justify-end gap-3">
            <button
                class="px-6 py-2 rounded-xl font-label-md text-label-md border border-outline-variant hover:bg-white transition-all"
                type="button" onclick="toggleModal('new-circular-modal')">Cancel</button>
            <button
                class="px-6 py-2 rounded-xl font-label-md text-label-md bg-primary text-on-primary hover:opacity-90 transition-all"
                type="button">Publish Now</button>
        </div>
    </div>
</div>


<!-- Approval/Rejection Modals (Logic Handled via micro-interactions) -->
<div class="fixed inset-0 bg-black/40 z-[100] hidden items-center justify-center backdrop-blur-sm transition-all"
    id="modal-overlay">
    <div class="bg-surface-container-lowest w-full max-w-lg rounded-xl card-shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-outline-variant bg-primary text-on-primary" id="modal-header">
            <h3 class="font-headline-sm text-headline-sm" id="modal-title">Approve Request</h3>
        </div>
        <div class="p-6">
            <p class="text-body-md text-on-surface-variant mb-4" id="modal-desc">Provide comments for
                <strong><span id="staff-name-placeholder"></span></strong>'s leave request.
            </p>
            <textarea
                class="w-full rounded-lg border-outline-variant focus:ring-primary focus:border-primary min-h-[120px] text-body-sm"
                id="modal-comment" placeholder="Optional comments or reason for decision..."></textarea>
            <div class="mt-6 flex justify-end gap-3">
                <button
                    class="px-4 py-2 text-on-surface-variant font-label-md hover:bg-surface-container-low rounded-lg transition-colors"
                    onclick="closeModal()">Cancel</button>
                <button
                    class="px-6 py-2 bg-primary text-on-primary font-label-md rounded-lg hover:opacity-90 transition-opacity"
                    id="modal-action-btn">Confirm Action</button>
            </div>
        </div>
    </div>
</div>


<div class="fixed inset-0 z-[100] translate-x-full transition-transform duration-300 ease-in-out" id="sidePanel">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="toggleDetails()"></div>
    <div
        class="absolute right-0 top-0 h-full w-full max-w-2xl bg-surface shadow-2xl flex flex-col border-l border-outline-variant">
        <!-- Panel Header -->
        <div
            class="px-8 py-6 border-b border-outline-variant bg-surface flex justify-between items-center sticky top-0">
            <div>
                <h3 class="font-headline-md text-headline-md text-primary">Application Detail</h3>
                <p class="text-body-md text-on-surface-variant">Dr. Elena Hernandez • Cognitive Neuroscience</p>
            </div>
            <button class="p-2 hover:bg-surface-container rounded-full transition-colors" onclick="toggleDetails()">
                <span class="material-symbols-outlined" data-icon="close">close</span>
            </button>
        </div>
        <!-- Panel Content -->
        <div class="flex-grow overflow-y-auto custom-scrollbar px-8 py-6 space-y-8">
            <!-- Publication List Section -->
            <div>
                <h4
                    class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                    Key Publications (Past 3 Years)</h4>
                <ul class="space-y-4">
                    <li class="bg-surface-container-low p-4 rounded-lg border border-outline-variant/30">
                        <p class="font-label-md text-on-surface">Neural Correlates of Memory Consolidation</p>
                        <p class="text-body-sm text-on-surface-variant">Nature Neuroscience • 2022 • 142 Citations
                        </p>
                    </li>
                    <li class="bg-surface-container-low p-4 rounded-lg border border-outline-variant/30">
                        <p class="font-label-md text-on-surface">Plasticity in the Aging Brain: A Longitudinal
                            Study</p>
                        <p class="text-body-sm text-on-surface-variant">Journal of Neuroscience • 2021 • 89
                            Citations</p>
                    </li>
                </ul>
            </div>
            <!-- Teaching Evaluation Scores -->
            <div>
                <h4
                    class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                    Teaching Evaluations</h4>
                <div class="grid grid-cols-3 gap-4">
                    <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                        <p class="text-headline-sm text-secondary">4.8/5.0</p>
                        <p class="text-label-sm text-on-surface-variant mt-1">Course Content</p>
                    </div>
                    <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                        <p class="text-headline-sm text-secondary">4.9/5.0</p>
                        <p class="text-label-sm text-on-surface-variant mt-1">Engagement</p>
                    </div>
                    <div class="text-center p-4 rounded-lg border border-outline-variant bg-white">
                        <p class="text-headline-sm text-secondary">4.7/5.0</p>
                        <p class="text-label-sm text-on-surface-variant mt-1">Availability</p>
                    </div>
                </div>
            </div>
            <!-- Recommendation Reports -->
            <div>
                <h4
                    class="font-label-md text-label-md text-primary uppercase border-b border-outline-variant pb-2 mb-4">
                    Committee Recommendations</h4>
                <div class="space-y-4">
                    <div class="flex gap-4 p-4 rounded-lg border-l-4 border-primary bg-primary-fixed/30">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="record_voice_over">record_voice_over</span>
                        <div>
                            <p class="font-label-md">External Reviewer A (Stanford University)</p>
                            <p class="text-body-sm italic mt-1 text-on-surface-variant">"Dr. Hernandez has
                                established herself as a global leader in neural plasticity. Her work is
                                foundational..."</p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Decision Panel (Floating at bottom of scroll container) -->
            <div
                class="bg-surface-container p-6 rounded-xl border border-outline-variant shadow-sm space-y-4 sticky bottom-0">
                <h4 class="font-label-md text-label-md text-primary uppercase">Executive Decision</h4>
                <div class="space-y-2">
                    <label class="block text-label-sm font-medium text-on-surface-variant">Approval
                        Comments</label>
                    <textarea
                        class="w-full rounded-xl border-outline-variant focus:ring-primary focus:border-primary placeholder:text-outline-variant text-body-md"
                        placeholder="Enter justification for recommendation..." rows="3"></textarea>
                </div>
                <div class="flex gap-4">
                    <button
                        class="flex-1 py-3 px-4 rounded-xl border-2 border-primary text-primary font-label-md hover:bg-primary/5 transition-colors">
                        Decline
                    </button>
                    <button
                        class="flex-1 py-3 px-4 rounded-xl bg-primary text-white font-label-md shadow-lg shadow-primary/20 hover:opacity-90 transition-opacity">
                        Recommend Promotion
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- Ticket Generation Modal -->
<div class="fixed inset-0 z-[100] hidden items-center justify-center p-4" id="ticketModal">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-primary/40 backdrop-blur-sm" onclick="closeModal()"></div>
    <!-- Modal Content -->
    <div
        class="relative bg-white w-full max-w-2xl rounded-xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-300">
        <div
            class="px-8 py-6 border-b border-outline-variant flex justify-between items-center bg-surface-container-lowest">
            <div>
                <h2 class="font-headline-md text-headline-md text-primary" id="modalCategoryTitle">Generate Ticket
                </h2>
                <p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Service
                    Request Form</p>
            </div>
            <button
                class="w-10 h-10 rounded-full hover:bg-surface-container flex items-center justify-center transition-colors"
                onclick="closeModal()">
                <span class="material-symbols-outlined" data-icon="close">close</span>
            </button>
        </div>
        <form class="p-8 space-y-6">
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-2">Problem Description</label>
                <textarea
                    class="w-full rounded-lg border-outline-variant focus:ring-2 focus:ring-tertiary-fixed focus:border-primary h-32 p-4 font-body-md text-body-md"
                    placeholder="Please provide specific details about your request or issue..."></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter">
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-2">Priority Level</label>
                    <select
                        class="w-full rounded-lg border-outline-variant focus:ring-2 focus:ring-tertiary-fixed focus:border-primary p-3 font-body-md text-body-md">
                        <option value="low">Low - Minor inconvenience</option>
                        <option selected="" value="medium">Medium - Affects daily work</option>
                        <option value="high">High - Immediate attention needed</option>
                        <option value="critical">Critical - Service breakdown</option>
                    </select>
                </div>
                <div>
                    <label class="block font-label-md text-label-md text-on-surface mb-2">Service
                        Department</label>
                    <input
                        class="w-full rounded-lg bg-surface-container border-none p-3 font-body-md text-body-md text-on-surface-variant font-semibold"
                        id="modalCategoryInput" readonly="" type="text">
                </div>
            </div>
            <div>
                <label class="block font-label-md text-label-md text-on-surface mb-2">Attachments</label>
                <div
                    class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center bg-surface-container-low hover:bg-surface-container transition-colors cursor-pointer group">
                    <span
                        class="material-symbols-outlined text-4xl text-on-surface-variant mb-2 group-hover:text-primary transition-colors"
                        data-icon="upload_file">upload_file</span>
                    <p class="font-label-md text-label-md text-on-surface mb-1">Click to upload or drag and drop
                    </p>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">PNG, JPG, PDF, or DOCX (max 10MB)
                    </p>
                </div>
            </div>
            <div class="flex gap-4 pt-4">
                <button
                    class="flex-1 py-4 border border-outline-variant rounded-lg font-label-md text-label-md text-on-surface hover:bg-surface-container transition-colors"
                    onclick="closeModal()" type="button">
                    Cancel
                </button>
                <button
                    class="flex-1 py-4 bg-primary text-on-primary rounded-lg font-label-md text-label-md shadow-lg hover:shadow-xl transition-all active:scale-[0.98]"
                    type="submit">
                    Submit Request
                </button>
            </div>
        </form>
    </div>
</div>
