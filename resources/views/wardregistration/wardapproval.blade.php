@extends('layouts.app')

@section('title', 'Ward Verification')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Ward Verification &amp; Benefit Eligibility</h1>
            <p class="text-body-md text-on-surface-variant">Verify staff ward registrations for benefit eligibility.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="space-y-4">
            @forelse ($wards as $ward)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $ward->full_name }}
                                <span class="font-label-md text-on-surface-variant">({{ $ward->dependant_no }})</span>
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $ward->relationshipLabel() }} · Age {{ $ward->age }} · {{ ucfirst($ward->gender) }} ·
                                Staff:
                                <a href="{{ route('wardregistration.register', $ward->staff) }}" class="text-primary hover:underline">
                                    {{ $ward->staff->fname }} {{ $ward->staff->lname }} ({{ $ward->staff->staff_no }})
                                </a>
                            </p>
                            @if ($ward->health_notes)<p class="text-body-sm text-on-surface-variant mt-1">Health: {{ $ward->health_notes }}</p>@endif
                        </div>
                        @if ($ward->document_path)
                            <a href="{{ Storage::disk('public')->url($ward->document_path) }}" target="_blank"
                                class="text-primary text-body-sm underline">Supporting document</a>
                        @else
                            <span class="text-label-sm text-on-surface-variant italic">No document attached</span>
                        @endif
                    </div>
                    <div class="flex flex-col md:flex-row gap-2">
                        <form method="POST" action="{{ route('wardregistration.verify', $ward) }}">@csrf
                            <button class="px-5 h-10 rounded-lg bg-green-600 text-white text-label-md hover:opacity-90">Verify (eligible)</button>
                        </form>
                        <form method="POST" action="{{ route('wardregistration.reject', $ward) }}" class="flex gap-2 flex-1">
                            @csrf
                            <input name="reason" required placeholder="Rejection reason"
                                class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                        </form>
                    </div>
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No ward registrations awaiting verification.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $wards->links() }}</div>
    </main>
@endsection
