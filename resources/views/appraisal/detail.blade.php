@extends('layouts.app')

@section('title', 'Appraisal Detail')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-6">
            <a href="{{ route('appraisal.hrstaffappraisal') }}" class="text-body-sm text-primary underline">← Back</a>
        </div>

        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">
                {{ $appraisal->staff->fname }} {{ $appraisal->staff->lname }} — {{ $appraisal->cycle->name }}
            </h1>
            <p class="text-body-md text-on-surface-variant">
                Status: {{ $appraisal->statusLabel() }} ·
                Supervisor: {{ $appraisal->supervisor?->name ?? '—' }}
            </p>
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-6">
            <dl class="grid grid-cols-3 gap-4 text-body-sm">
                <div><dt class="text-on-surface-variant">Self</dt><dd class="font-semibold text-primary">{{ $appraisal->self_score ?? '—' }}/5</dd></div>
                <div><dt class="text-on-surface-variant">Supervisor</dt><dd class="font-semibold text-primary">{{ $appraisal->supervisor_score ?? '—' }}/5</dd></div>
                <div><dt class="text-on-surface-variant">Final</dt><dd class="font-semibold text-primary">{{ $appraisal->final_score ?? '—' }}/5</dd></div>
            </dl>
        </section>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-6">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Goals / KPIs</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-3 py-2 font-label-md text-label-md">Goal</th>
                            <th class="px-3 py-2 font-label-md text-label-md text-center">Weight</th>
                            <th class="px-3 py-2 font-label-md text-label-md text-center">Self</th>
                            <th class="px-3 py-2 font-label-md text-label-md text-center">Supervisor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($appraisal->goals as $goal)
                            <tr>
                                <td class="px-3 py-2 font-body-sm text-on-surface-variant">{{ $goal->description }}</td>
                                <td class="px-3 py-2 font-body-sm text-on-surface-variant text-center">{{ $goal->weight }}%</td>
                                <td class="px-3 py-2 font-body-sm text-on-surface-variant text-center">{{ $goal->self_rating ?? '—' }}</td>
                                <td class="px-3 py-2 font-body-sm text-on-surface-variant text-center">{{ $goal->supervisor_rating ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-3">Competencies</h2>
            <ul class="space-y-1 mb-4">
                @foreach ($appraisal->competencyRatings as $rating)
                    <li class="text-body-sm text-on-surface-variant">
                        {{ $rating->competency->name }}: self {{ $rating->self_rating ?? '—' }}, supervisor {{ $rating->supervisor_rating ?? '—' }}
                    </li>
                @endforeach
            </ul>
            @if ($appraisal->supervisor_comment)<p class="text-body-sm text-on-surface-variant"><strong>Supervisor:</strong> “{{ $appraisal->supervisor_comment }}”</p>@endif
            @if ($appraisal->staff_final_comment)<p class="text-body-sm text-on-surface-variant mt-1"><strong>Staff:</strong> “{{ $appraisal->staff_final_comment }}”</p>@endif
        </section>
    </main>
@endsection
