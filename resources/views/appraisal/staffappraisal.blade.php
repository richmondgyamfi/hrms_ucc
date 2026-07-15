@extends('layouts.app')

@section('title', 'Appraisal Review Queue')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Supervisor Appraisal Review</h1>
            <p class="text-body-md text-on-surface-variant">Self-assessments awaiting your review.</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Staff</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Cycle</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Self-score</th>
                            <th class="px-6 py-4 font-label-md text-label-md"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($appraisals as $appraisal)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $appraisal->staff->fname }} {{ $appraisal->staff->lname }}
                                    <span class="text-label-sm">({{ $appraisal->staff->staff_no }})</span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->cycle->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->self_score ?? '—' }}/5</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('appraisal.review', $appraisal) }}"
                                        class="px-4 py-2 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Review</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No appraisals awaiting review.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-6">{{ $appraisals->links() }}</div>
    </main>
@endsection
