@extends('layouts.app')

@section('title', 'Study Leave Application')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Study Leave — Phase 2: Formal Application</h1>
            <p class="text-body-md text-on-surface-variant">Submit the formal application once your intention is approved.</p>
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
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Formal Application</h2>

                @if ($approvedIntention)
                    <div class="mb-4 p-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-body-sm">
                        Approved intention: <strong>{{ $approvedIntention->research_area }}</strong>
                        ({{ $approvedIntention->duration_months }} months)
                    </div>
                    <form method="POST" action="{{ route('staff.studyleaveform.store') }}" class="space-y-4">
                        @csrf
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Programme</label>
                            <input name="program" type="text" required value="{{ old('program') }}"
                                placeholder="e.g. PhD in Advanced Particle Physics"
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Institution</label>
                            <input name="institution" type="text" required
                                value="{{ old('institution', $approvedIntention->institution) }}"
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">Start Date</label>
                                <input name="start_date" type="date" required value="{{ old('start_date') }}"
                                    class="w-full h-12 px-3 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                            </div>
                            <div class="space-y-2">
                                <label class="font-label-md text-label-md text-on-surface-variant">End Date</label>
                                <input name="end_date" type="date" required value="{{ old('end_date') }}"
                                    class="w-full h-12 px-3 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                            </div>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Funding Type</label>
                            <select name="funding_type" required
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                                <option value="full">Full Funding (100%)</option>
                                <option value="partial">Partial Funding (50%)</option>
                                <option value="sabbatical">Sabbatical Salary Only</option>
                                <option value="self">Self-Funded</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Sponsor (optional)</label>
                            <input name="sponsor" type="text" value="{{ old('sponsor') }}"
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                        </div>
                        <p class="text-body-sm text-on-surface-variant">
                            A bond of 2× the years of study will be applied automatically.
                        </p>
                        <button type="submit"
                            class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit Application</button>
                    </form>
                @else
                    <div class="p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-900 text-body-sm">
                        You need an <strong>approved study leave intention</strong> before you can submit a formal
                        application. <a href="{{ route('staff.studyleaveintension') }}" class="underline">Submit an intention</a>.
                    </div>
                @endif
            </section>

            <section
                class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="font-headline-sm text-headline-sm text-primary">My Applications</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Programme</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Dates</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Funding</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-center">Bond</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($applications as $app)
                                <tr>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $app->program }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                        {{ $app->start_date->format('Y-m-d') }} → {{ $app->end_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $app->fundingLabel() }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $app->bond_years }} yr</td>
                                    <td class="px-6 py-4">@include('partials.study-status-badge', ['record' => $app])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                        No applications yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection
