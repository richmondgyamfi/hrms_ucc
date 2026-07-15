@extends('layouts.app')

@section('title', 'Circulars')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Circulars Feed</h1>
            <p class="text-body-md text-on-surface-variant">Institutional announcements and notices.</p>
        </div>

        <div class="space-y-4">
            @forelse ($circulars as $circular)
                <a href="{{ route('staff.circular.show', $circular) }}"
                    class="block bg-surface-container-lowest rounded-xl border border-outline-variant p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                @unless ($circular->read_by_me)
                                    <span class="w-2 h-2 rounded-full bg-primary" title="Unread"></span>
                                @endunless
                                <h3 class="font-headline-sm text-headline-sm text-primary">{{ $circular->title }}</h3>
                            </div>
                            <p class="text-body-sm text-on-surface-variant line-clamp-2">{{ \Illuminate\Support\Str::limit(strip_tags($circular->body), 180) }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <span class="text-label-sm text-on-surface-variant">{{ $circular->published_at?->format('M d, Y') }}</span>
                            @if ($circular->attachment_path)
                                <span class="block text-label-sm text-primary">📎 attachment</span>
                            @endif
                        </div>
                    </div>
                    <p class="text-label-sm text-on-surface-variant mt-2">
                        {{ $circular->category }} · {{ $circular->publisher?->name ?? 'HR' }}
                    </p>
                </a>
            @empty
                <p class="text-body-sm text-on-surface-variant">No circulars published yet.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $circulars->links() }}</div>
    </main>
@endsection
