@extends('layouts.app')

@section('title', 'Review Appraisal')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-6">
            <a href="{{ route('appraisal.staffappraisal') }}" class="text-body-sm text-primary underline">← Back to queue</a>
        </div>

        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">
                Review — {{ $appraisal->staff->fname }} {{ $appraisal->staff->lname }}
            </h1>
            <p class="text-body-md text-on-surface-variant">
                {{ $appraisal->cycle->name }} · Self-score {{ $appraisal->self_score ?? '—' }}/5
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($appraisal->self_overall_comment)
            <div class="mb-6 p-4 rounded-xl bg-surface-container-low text-body-sm text-on-surface-variant">
                <strong>Staff comment:</strong> “{{ $appraisal->self_overall_comment }}”
            </div>
        @endif

        <form method="POST" action="{{ route('appraisal.review.submit', $appraisal) }}" class="space-y-6">
            @csrf
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Goals / KPIs</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-3 py-2 font-label-md text-label-md">Goal</th>
                                <th class="px-3 py-2 font-label-md text-label-md w-20 text-center">Weight</th>
                                <th class="px-3 py-2 font-label-md text-label-md w-24 text-center">Self</th>
                                <th class="px-3 py-2 font-label-md text-label-md w-32">Your rating</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @foreach ($appraisal->goals as $goal)
                                <tr>
                                    <td class="px-3 py-2 font-body-sm text-on-surface-variant">{{ $goal->description }}</td>
                                    <td class="px-3 py-2 font-body-sm text-on-surface-variant text-center">{{ $goal->weight }}%</td>
                                    <td class="px-3 py-2 font-body-sm text-on-surface-variant text-center">{{ $goal->self_rating ?? '—' }}</td>
                                    <td class="px-3 py-2">
                                        <select name="goals[{{ $goal->id }}][supervisor_rating]" required
                                            class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">
                                            <option value="">Rate</option>
                                            @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}" @selected($goal->supervisor_rating === $i)>{{ $i }}</option>@endfor
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Competencies</h2>
                <div class="space-y-2">
                    @foreach ($appraisal->competencyRatings as $rating)
                        <div class="flex items-center gap-3">
                            <span class="flex-1 text-body-sm text-on-surface-variant">
                                {{ $rating->competency->name }} <span class="text-label-sm">(self: {{ $rating->self_rating ?? '—' }})</span>
                            </span>
                            <select name="competencies[{{ $rating->appraisal_competency_id }}][supervisor_rating]"
                                class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none">
                                <option value="">–</option>
                                @for ($i = 1; $i <= 5; $i++)<option value="{{ $i }}" @selected($rating->supervisor_rating === $i)>{{ $i }}</option>@endfor
                            </select>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <label class="font-label-md text-label-md text-on-surface-variant">Overall comment / recommendation</label>
                <textarea name="supervisor_comment" rows="4"
                    class="mt-2 w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ old('supervisor_comment') }}</textarea>
            </section>

            <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">
                Submit Review
            </button>
        </form>
    </main>
@endsection
