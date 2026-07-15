@extends('layouts.app')

@section('title', 'Clearance Queue')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Clearance Endorsements</h1>
            <p class="text-body-md text-on-surface-variant">Clearance items awaiting your unit's endorsement.</p>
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
            @forelse ($items as $item)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $item->clearance->staff->fname }} {{ $item->clearance->staff->lname }}
                                <span class="text-label-md text-on-surface-variant">({{ $item->clearance->staff->staff_no }})</span>
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $item->unit->name }} · {{ $item->clearance->typeLabel() }}
                                @if ($item->isFlagged()) · <span class="text-red-700 font-semibold">Flagged: {{ $item->note }}</span> @endif
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row gap-2">
                        <form method="POST" action="{{ route('clearance.item.clear', $item) }}" class="flex gap-2 flex-1">
                            @csrf
                            <input name="note" placeholder="Note (optional)"
                                class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button class="px-4 h-10 rounded-lg bg-green-600 text-white text-label-md hover:opacity-90">Clear</button>
                        </form>
                        <form method="POST" action="{{ route('clearance.item.flag', $item) }}" class="flex gap-2 flex-1">
                            @csrf
                            <input name="note" required placeholder="Outstanding obligation"
                                class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Flag issue</button>
                        </form>
                    </div>
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No clearance items awaiting your action.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $items->links() }}</div>
    </main>
@endsection
