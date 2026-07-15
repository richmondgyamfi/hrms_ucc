@extends('layouts.app')

@section('title', 'Appraisal Oversight')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Appraisal Oversight</h1>
            <p class="text-body-md text-on-surface-variant">{{ $canManageCycles ? 'Manage cycles and review all appraisals.' : 'Read-only view of staff appraisals.' }}</p>
        </div>

        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                <ul class="list-disc list-inside space-y-1">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @if ($canManageCycles)
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Appraisal Cycles</h2>
                <form method="POST" action="{{ route('appraisal.cycles.store') }}"
                    class="grid grid-cols-1 md:grid-cols-5 gap-2 mb-5">
                    @csrf
                    <input name="name" required placeholder="Name" class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none md:col-span-2" />
                    <input name="period" required placeholder="Period e.g. 2026/2027" class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                    <input name="starts_on" type="date" class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                    <button class="h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Create & open</button>
                </form>
                <div class="space-y-2">
                    @foreach ($cycles as $cycle)
                        <div class="flex items-center justify-between p-3 rounded-lg border border-outline-variant">
                            <span class="text-body-sm">{{ $cycle->name }}
                                <span class="ml-2 px-2 py-0.5 rounded-full text-[11px] font-bold {{ $cycle->open ? 'bg-green-50 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $cycle->open ? 'Open' : 'Closed' }}
                                </span>
                            </span>
                            <form method="POST" action="{{ route('appraisal.cycles.toggle', $cycle) }}">@csrf
                                <button class="px-4 h-9 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">
                                    {{ $cycle->open ? 'Close' : 'Open' }}
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant"><h2 class="font-headline-sm text-headline-sm text-primary">All Appraisals</h2></div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Staff</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Cycle</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Final</th>
                            <th class="px-6 py-4 font-label-md text-label-md"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($appraisals as $appraisal)
                            <tr class="hover:bg-surface-container-low">
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->staff->fname }} {{ $appraisal->staff->lname }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->cycle->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->statusLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $appraisal->final_score ?? '—' }}/5</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('appraisal.detail', $appraisal) }}" class="text-primary underline text-body-sm">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No appraisals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-6">{{ $appraisals->links() }}</div>
    </main>
@endsection
