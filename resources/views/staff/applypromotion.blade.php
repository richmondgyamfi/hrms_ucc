@extends('layouts.app')

@section('title', 'Apply for Promotion')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Apply for Promotion</h1>
            <p class="text-body-md text-on-surface-variant">Submit a promotion application for assessment and approval.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-1 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Current Standing</h2>
                <dl class="space-y-3 text-body-sm">
                    <div class="flex justify-between">
                        <dt class="text-on-surface-variant">Current Rank</dt>
                        <dd class="font-semibold text-primary">{{ $current?->title ?? 'Not set' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-on-surface-variant">Staff Group</dt>
                        <dd class="font-semibold">{{ $current?->staff_group ?? '—' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-on-surface-variant">Years in Rank</dt>
                        <dd class="font-semibold">{{ $yearsInRank ?? '—' }}</dd>
                    </div>
                </dl>
                <p class="text-body-sm text-on-surface-variant mt-4">
                    Eligibility is based on the minimum years-in-rank required for your target position. Publications and
                    service record are considered by the approvers.
                </p>
            </section>

            <section class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Application</h2>
                <form method="POST" action="{{ route('staff.applypromotion.store') }}" enctype="multipart/form-data"
                    class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Target Rank</label>
                        <select name="target_job_position_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                            <option value="">Select target rank</option>
                            @foreach ($targetPositions as $position)
                                <option value="{{ $position->id }}" @selected(old('target_job_position_id') == $position->id)>
                                    {{ $position->title }} ({{ $position->staff_group }})
                                    @if ($position->rank_years)- requires {{ $position->rank_years }} yr(s) @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Justification</label>
                        <textarea name="justification" rows="5"
                            class="w-full px-4 py-2 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none"
                            placeholder="Summarise your case: teaching, publications, service…">{{ old('justification') }}</textarea>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Supporting Document (PDF/DOC,
                            optional)</label>
                        <input name="document" type="file" accept=".pdf,.doc,.docx"
                            class="w-full h-12 px-2 rounded border border-outline-variant outline-none" />
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">
                        Submit Application
                    </button>
                </form>
            </section>
        </div>
    </main>
@endsection
