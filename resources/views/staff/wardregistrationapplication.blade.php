@extends('layouts.app')

<<<<<<< HEAD
@section('title', 'Study Leave Application')
=======
@section('title', 'Register a Dependant')
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)

@section('content')
    <!-- Main Content Area -->
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        {{-- <main class="pt-24 pb-12 md:ml-64 px-margin-mobile md:px-margin-desktop min-h-screen"> --}}
        <div class="max-w-[1000px] mx-auto">
            <!-- Breadcrumb & Header -->
            <div class="mb-8">
<<<<<<< HEAD
                <nav class="flex items-center gap-2 text-label-sm font-label-sm text-outline mb-2">
                    <span>Staff Records</span>
                    <span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
                    <span>Benefit Enrollment</span>
                    <span class="material-symbols-outlined text-sm" data-icon="chevron_right">chevron_right</span>
                    <span class="text-primary font-bold">Ward Registration</span>
                </nav>
                <h1 class="font-headline-lg text-headline-lg text-primary">Ward Registration Form</h1>
                <p class="text-body-md text-on-surface-variant mt-2">Please provide details of your dependents for
                    institutional benefit records. Accurate information ensures seamless healthcare and education
                    support.</p>
            </div>
            <!-- Multi-step Progress Indicator -->
            <div class="bg-surface-container-lowest p-6 rounded-xl ambient-shadow mb-8 border border-outline-variant">
                <div class="flex items-center justify-between relative max-w-2xl mx-auto">
                    <!-- Progress Line -->
                    <div class="absolute top-1/2 left-0 w-full h-0.5 bg-surface-container-high -translate-y-1/2 z-0">
                    </div>
                    <div class="absolute top-1/2 left-0 w-1/2 h-0.5 bg-primary -translate-y-1/2 z-0"></div>
                    <!-- Step 1 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold">
                            1</div>
                        <span class="font-label-md text-label-md text-primary">Ward Details</span>
                    </div>
                    <!-- Step 2 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold ring-4 ring-primary-fixed">
                            2</div>
                        <span class="font-label-md text-label-md text-primary font-bold">Document Upload</span>
                    </div>
                    <!-- Step 3 -->
                    <div class="relative z-10 flex flex-col items-center gap-2 group">
                        <div
                            class="w-10 h-10 rounded-full bg-surface-container-high text-outline flex items-center justify-center font-bold">
                            3</div>
                        <span class="font-label-md text-label-md text-outline">Review &amp; Submit</span>
                    </div>
=======
                <h1 class="font-headline-lg text-headline-lg text-primary">Register a Dependant</h1>
                <p class="text-body-md text-on-surface-variant mt-2">
                    Register your spouse, a child or a ward. Once HR verifies them they are given a dependant
                    number and you can print their chit.
                </p>
            </div>

            @include('wardregistration.partials.allowance', ['remaining' => $remaining])

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                    <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)
                </div>
            </div>
            <!-- Form Content (Asymmetric Grid Layout) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter">
                <!-- Left: Ward Information Form -->
                <div class="lg:col-span-7 space-y-gutter">
                    <section
                        class="bg-surface-container-lowest p-8 rounded-xl ambient-shadow border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-surface-container pb-4">
                            <span class="material-symbols-outlined text-primary" data-icon="person_add">person_add</span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface">Dependent Details</h2>
                        </div>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Full Legal Name</label>
                                    <input
                                        class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                        placeholder="Johnathan Doe Junior" type="text" />
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Date of Birth</label>
                                    <div class="relative">
                                        <input
                                            class="w-full rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                            type="date" />
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Relationship</label>
                                    <select
                                        class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md">
                                        <option>Select relationship</option>
                                        <option>Child</option>
                                        <option>Spouse</option>
                                        <option>Legal Ward</option>
                                        <option>Parent</option>
                                    </select>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="font-label-md text-label-md text-on-surface">Gender</label>
                                    <div class="flex gap-4 mt-2">
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Male</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Female</span>
                                        </label>
                                        <label class="flex items-center gap-2 cursor-pointer">
                                            <input class="text-primary focus:ring-primary h-4 w-4" name="gender"
                                                type="radio" />
                                            <span class="text-body-sm font-body-sm">Other</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="font-label-md text-label-md text-on-surface">Special Health Requirements
                                    (Optional)</label>
                                <textarea
                                    class="rounded-lg border-outline-variant focus:border-primary focus:ring-2 focus:ring-tertiary-fixed transition-all px-4 py-2 text-body-md"
                                    placeholder="List any chronic conditions or allergies..." rows="3"></textarea>
                            </div>
                        </div>
<<<<<<< HEAD
                    </section>
                </div>
                <!-- Right: Document Upload & Status -->
                <div class="lg:col-span-5 space-y-gutter">
                    <!-- Upload Card -->
                    <section
                        class="bg-surface-container-lowest p-8 rounded-xl ambient-shadow border border-outline-variant">
                        <div class="flex items-center gap-2 mb-6 border-b border-surface-container pb-4">
                            <span class="material-symbols-outlined text-primary"
                                data-icon="cloud_upload">cloud_upload</span>
                            <h2 class="font-headline-sm text-headline-sm text-on-surface">Supporting Documents</h2>
                        </div>
                        <div class="border-2 border-dashed border-outline-variant rounded-xl p-8 flex flex-col items-center justify-center text-center group hover:border-primary hover:bg-surface-container transition-all cursor-pointer"
                            id="drop-zone">
                            <div
                                class="w-16 h-16 rounded-full bg-primary-fixed flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                                <span class="material-symbols-outlined text-primary text-3xl"
                                    data-icon="upload_file">upload_file</span>
                            </div>
                            <p class="font-label-md text-label-md text-on-surface">Drag and drop birth certificates or
                                legal IDs</p>
                            <p class="text-body-sm text-outline mt-1">PDF, JPG, or PNG (Max 5MB)</p>
                            <button
                                class="mt-4 px-6 py-2 bg-primary text-on-primary rounded-lg font-label-md text-label-md hover:bg-opacity-90 transition-all">Browse
                                Files</button>
                        </div>
                        <!-- Status List -->
                        <div class="mt-8 space-y-4">
                            <div
                                class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-primary"
                                        data-icon="description">description</span>
                                    <div>
                                        <p class="text-label-md font-label-md text-on-surface">Birth_Certificate_JD.pdf
                                        </p>
                                        <p class="text-label-sm font-label-sm text-outline">2.4 MB</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-primary-fixed px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-primary text-sm" data-icon="check_circle"
                                        style="font-variation-settings: 'FILL' 1">check_circle</span>
                                    <span class="text-label-sm font-label-sm text-on-primary-fixed">Uploaded</span>
                                </div>
                            </div>
                            <div
                                class="flex items-center justify-between p-3 bg-surface-container-low rounded-lg border border-outline-variant opacity-70">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-outline" data-icon="id_card">id_card</span>
                                    <div>
                                        <p class="text-label-md font-label-md text-outline">Legal Guardianship Proof
                                        </p>
                                        <p class="text-label-sm font-label-sm text-outline">Required for non-biological
                                            wards</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 bg-surface-container-high px-3 py-1 rounded-full">
                                    <span class="material-symbols-outlined text-outline text-sm"
                                        data-icon="error">error</span>
                                    <span class="text-label-sm font-label-sm text-outline">Missing</span>
                                </div>
                            </div>
                        </div>
                    </section>
                    <!-- Helpful Tips Card -->
                    <section class="bg-primary-container p-6 rounded-xl border border-primary-fixed-dim">
                        <div class="flex items-start gap-4">
                            <span class="material-symbols-outlined text-on-primary-container"
                                data-icon="lightbulb">lightbulb</span>
                            <div>
                                <h3 class="font-label-md text-label-md text-on-primary-container">Important Notice</h3>
                                <p class="text-body-sm text-on-primary-container mt-1 opacity-90">Please ensure that
                                    the scanned copies of the birth certificate are clear and legible. Documents with
                                    blurred text or cropped edges may be rejected during the verification process.</p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
            <!-- Action Buttons Footer -->
            <div
                class="mt-12 flex flex-col md:flex-row items-center justify-between gap-6 pt-8 border-t border-outline-variant">
                <button class="flex items-center gap-2 text-primary font-label-md text-label-md hover:underline">
                    <span class="material-symbols-outlined" data-icon="arrow_back">arrow_back</span>
                    Back to Ward Details
                </button>
                <div class="flex gap-4 w-full md:w-auto">
                    <button
                        class="flex-1 md:flex-none px-8 py-3 rounded-lg border border-primary text-primary font-label-md text-label-md hover:bg-primary-fixed transition-all">Save
                        as Draft</button>
                    <button
                        class="flex-1 md:flex-none px-12 py-3 rounded-lg bg-primary text-on-primary font-label-md text-label-md shadow-lg hover:shadow-xl hover:translate-y-[-2px] transition-all">Next:
                        Review Application</button>
                </div>
            </div>
=======
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Relationship</label>
                        @php
                            $options = [
                                \App\Models\Ward::RELATIONSHIP_CHILD => 'Biological Child',
                                \App\Models\Ward::RELATIONSHIP_SPOUSE => 'Spouse',
                                \App\Models\Ward::RELATIONSHIP_WARD => 'Legal Ward',
                                \App\Models\Ward::RELATIONSHIP_PARENT => 'Parent',
                            ];
                        @endphp
                        <select name="relationship" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">Select relationship</option>
                            @foreach ($options as $value => $label)
                                {{-- A capped relationship with no slots left is shown but not selectable. --}}
                                @php
                                    $exhausted = array_key_exists($value, $remaining) && $remaining[$value] === 0;
                                @endphp
                                <option value="{{ $value }}" @selected(old('relationship') === $value) @disabled($exhausted)>
                                    {{ $label }}@if ($exhausted) — no slots left @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="text-label-sm text-on-surface-variant">
                            A legal ward should include guardianship proof. A parent may be registered without
                            using a child or ward slot.
                        </p>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Special Health Requirements (optional)</label>
                        <textarea name="health_notes" rows="3"
                            class="w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ old('health_notes') }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Supporting Document (birth certificate / guardianship proof)</label>
                        <input name="document" type="file" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full h-12 px-2 rounded border border-outline-variant outline-none" />
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('staff.wardregistrationlist') }}"
                            class="px-6 py-2.5 rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">Cancel</a>
                        <button type="submit"
                            class="px-8 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit for Verification</button>
                    </div>
                </form>
            </section>
>>>>>>> fb770b2 (Give dependants numbers and chits, and build the real staff profile)
        </div>
    </main>
@endsection
