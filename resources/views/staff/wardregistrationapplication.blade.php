@extends('layouts.app')

@section('title', 'Ward Registration')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="max-w-2xl mx-auto">
            <div class="mb-8">
                <h1 class="font-headline-lg text-headline-lg text-primary">Ward Registration Form</h1>
                <p class="text-body-md text-on-surface-variant mt-2">Register a dependent for institutional benefit eligibility.</p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                    <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                </div>
            @endif

            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <form method="POST" action="{{ route('staff.wardregistrationapplication.store') }}"
                    enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Full Legal Name</label>
                        <input name="full_name" type="text" required value="{{ old('full_name') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Date of Birth</label>
                            <input name="date_of_birth" type="date" required value="{{ old('date_of_birth') }}"
                                class="w-full h-12 px-3 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Gender</label>
                            <select name="gender" required
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Relationship</label>
                        <select name="relationship" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            <option value="">Select relationship</option>
                            <option value="child">Child</option>
                            <option value="spouse">Spouse</option>
                            <option value="legal_ward">Legal Ward</option>
                            <option value="parent">Parent</option>
                        </select>
                        <p class="text-label-sm text-on-surface-variant">Note: a Legal Ward should include guardianship proof; children's education benefit may have an age limit.</p>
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
        </div>
    </main>
@endsection
