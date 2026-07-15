@extends('layouts.app')

@section('title', 'Study Leave Intention')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Study Leave — Phase 1: Intention</h1>
            <p class="text-body-md text-on-surface-variant">
                Declare your intent to pursue study leave. Once approved you can submit the formal application.
                Your route: <strong>{{ $staff->isAcademic() ? 'Academic (HOD → Dean → Provost → HR)' : 'Non-academic (HOD → Director → HR)' }}</strong>.
            </p>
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
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Submit Intention</h2>
                <form method="POST" action="{{ route('staff.studyleaveintension.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Research / Study Area</label>
                        <input name="research_area" type="text" required value="{{ old('research_area') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Institution</label>
                        <input name="institution" type="text" required value="{{ old('institution') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Duration (months)</label>
                        <input name="duration_months" type="number" min="1" max="120" required
                            value="{{ old('duration_months') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Rationale</label>
                        <textarea name="rationale" rows="4"
                            class="w-full px-4 py-2 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">{{ old('rationale') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit Intention</button>
                </form>
            </section>

            <section
                class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="font-headline-sm text-headline-sm text-primary">My Intentions</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Research Area</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Institution</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-center">Months</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($intentions as $intention)
                                <tr>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $intention->research_area }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $intention->institution }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $intention->duration_months }}</td>
                                    <td class="px-6 py-4">
                                        @include('partials.study-status-badge', ['record' => $intention])
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                        No intentions submitted yet.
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
