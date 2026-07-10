@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="md:ml-64 pt-24 pb-12 px-margin-mobile md:px-margin-desktop min-h-screen">
        <div class="max-w-5xl mx-auto">
            <!-- Page Header -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
                <div>
                    <h1 class="font-headline-lg text-headline-lg text-primary">System Settings &amp; Configuration</h1>
                    <p class="text-body-md text-on-surface-variant mt-1">Manage global institutional parameters and
                        security protocols.</p>
                </div>
                <div class="flex gap-3">
                    <button
                        class="px-6 py-2.5 border border-primary text-primary rounded-lg font-label-md hover:bg-surface-container-high transition-colors">Discard</button>
                    <button
                        class="px-6 py-2.5 bg-primary text-on-primary rounded-lg font-label-md hover:bg-primary-container transition-all active:scale-95 standard-shadow flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">save</span>
                        Save Changes
                    </button>
                </div>
            </div>
            <!-- Settings Grid (Asymmetric Bento-style) -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter">
                <!-- Section 1: General Preferences -->
                <section
                    class="md:col-span-8 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary"
                            data-icon="settings_applications">settings_applications</span>
                        <h3 class="font-headline-sm text-headline-sm">General Preferences</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Institution Name</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md"
                                type="text" value="St. Edwards Global University" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Academic Year</label>
                            <select
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md">
                                <option>2023-2024 (Current)</option>
                                <option>2024-2025 (Planning)</option>
                            </select>
                        </div>
                        <div class="md:col-span-2 flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Primary Contact Email</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-lg border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary bg-background text-body-md"
                                type="email" value="admin@st-edwards.edu" />
                            <p class="text-[11px] text-on-surface-variant">System-wide notifications will be routed
                                through this address.</p>
                        </div>
                    </div>
                </section>
                <!-- Section 4: Maintenance (Quick Access) -->
                <section
                    class="md:col-span-4 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant flex flex-col">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-secondary" data-icon="construction">construction</span>
                        <h3 class="font-headline-sm text-headline-sm">Maintenance</h3>
                    </div>
                    <div class="space-y-6 flex-1">
                        <div
                            class="flex items-center justify-between p-4 bg-surface-container-low rounded-lg border border-outline-variant">
                            <div>
                                <p class="font-label-md text-on-surface">Maintenance Mode</p>
                                <p class="text-[12px] text-on-surface-variant">Restrict portal access</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input class="sr-only peer" type="checkbox" value="" />
                                <div
                                    class="w-11 h-6 bg-outline rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-secondary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all">
                                </div>
                            </label>
                        </div>
                        <button
                            class="w-full py-3 flex items-center justify-center gap-2 border border-outline text-on-surface rounded-lg font-label-md hover:bg-surface-container-high transition-colors">
                            <span class="material-symbols-outlined">analytics</span>
                            Access System Logs
                        </button>
                    </div>
                    <div class="mt-6 p-3 bg-secondary-fixed text-on-secondary-fixed rounded-lg text-center">
                        <p class="text-[11px] font-bold">LATEST BACKUP: 4 HOURS AGO</p>
                    </div>
                </section>
                <!-- Section 2: Security Settings -->
                <section
                    class="md:col-span-6 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-primary" data-icon="verified_user">verified_user</span>
                        <h3 class="font-headline-sm text-headline-sm">Security Settings</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-center justify-between">
                            <div class="flex gap-3">
                                <span class="material-symbols-outlined text-on-surface-variant">vibration</span>
                                <div>
                                    <p class="font-label-md text-on-surface">Two-Factor Authentication</p>
                                    <p class="text-body-sm text-on-surface-variant">Required for all faculty and admins
                                    </p>
                                </div>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input checked="" class="sr-only peer" type="checkbox" />
                                <div
                                    class="w-11 h-6 bg-outline rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-primary after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all">
                                </div>
                            </label>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Password Complexity</label>
                            <div class="flex gap-2">
                                <button
                                    class="flex-1 py-2 text-center text-label-md border border-outline-variant rounded-lg hover:bg-surface-container-high transition-all">Standard</button>
                                <button
                                    class="flex-1 py-2 text-center text-label-md border-2 border-primary bg-primary-fixed text-primary rounded-lg font-bold">Complex</button>
                                <button
                                    class="flex-1 py-2 text-center text-label-md border border-outline-variant rounded-lg hover:bg-surface-container-high transition-all">Extreme</button>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">Session Timeout (Minutes)</label>
                            <input class="w-full accent-primary" max="120" min="15" type="range"
                                value="60" />
                            <div class="flex justify-between text-[11px] text-on-surface-variant font-bold">
                                <span>15m</span>
                                <span class="text-primary">60 MINUTES</span>
                                <span>120m</span>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Section 3: Branding -->
                <section
                    class="md:col-span-6 bg-surface-container-lowest rounded-xl standard-shadow p-6 border border-outline-variant">
                    <div class="flex items-center gap-3 mb-6 border-b border-outline-variant pb-4">
                        <span class="material-symbols-outlined text-tertiary" data-icon="brush">brush</span>
                        <h3 class="font-headline-sm text-headline-sm">Branding</h3>
                    </div>
                    <div class="space-y-6">
                        <div class="flex flex-col gap-4">
                            <p class="font-label-md text-on-surface-variant">Institutional Color Palette</p>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg">
                                    <div class="w-8 h-8 rounded bg-[#1a237e] border border-outline"></div>
                                    <div>
                                        <p class="text-[11px] font-bold text-on-surface-variant">PRIMARY NAVY</p>
                                        <p class="text-[12px]">#1A237E</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-3 border border-outline-variant rounded-lg">
                                    <div class="w-8 h-8 rounded bg-[#b6171e] border border-outline"></div>
                                    <div>
                                        <p class="text-[11px] font-bold text-on-surface-variant">SECONDARY RED</p>
                                        <p class="text-[12px]">#B6171E</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="font-label-md text-on-surface-variant">University Crest</label>
                            <div
                                class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center gap-3 hover:border-primary transition-colors cursor-pointer group">
                                <div
                                    class="w-16 h-16 bg-surface-container-high rounded-full flex items-center justify-center text-on-surface-variant group-hover:text-primary transition-colors">
                                    <span class="material-symbols-outlined text-[32px]">upload_file</span>
                                </div>
                                <div class="text-center">
                                    <p class="font-label-md text-on-surface">Click to upload or drag and drop</p>
                                    <p class="text-[11px] text-on-surface-variant">SVG, PNG, JPG (max. 5MB)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Info Footer -->
            <footer
                class="mt-12 flex flex-col md:flex-row justify-between items-center text-on-surface-variant text-[12px] gap-4">
                <p>© 2024 University Portal Systems. All rights reserved.</p>
                <div class="flex gap-6">
                    <a class="hover:text-primary" href="#">System Status: <span
                            class="text-emerald-600 font-bold">Operational</span></a>
                    <a class="hover:text-primary underline" href="#">Privacy Policy</a>
                    <a class="hover:text-primary underline" href="#">Security Audit</a>
                </div>
            </footer>
        </div>
    </main>
@endsection
