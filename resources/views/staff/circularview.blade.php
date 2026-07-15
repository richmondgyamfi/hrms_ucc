@extends('layouts.app')

@section('title', $circular->title)

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="max-w-3xl mx-auto">
            <div class="mb-6">
                <a href="{{ route('staff.circular') }}" class="text-body-sm text-primary underline">← Back to Circulars</a>
            </div>

            <article class="bg-surface-container-lowest rounded-xl border border-outline-variant p-8">
                <div class="mb-4 text-body-sm text-green-700 flex items-center gap-1">✓ You have read this circular.</div>
                <h1 class="font-headline-lg text-headline-lg text-primary mb-3">{{ $circular->title }}</h1>
                <div class="flex flex-wrap gap-3 text-label-sm text-on-surface-variant mb-6">
                    <span>Issued: {{ $circular->published_at?->format('M d, Y') }}</span>
                    <span>By: {{ $circular->publisher?->name ?? 'HR' }}</span>
                    @if ($circular->category)<span>Category: {{ $circular->category }}</span>@endif
                </div>

                <div class="prose max-w-none text-on-surface text-body-md leading-relaxed whitespace-pre-line">{{ $circular->body }}</div>

                @if ($circular->attachment_path)
                    <div class="mt-6">
                        <a href="{{ Storage::disk('public')->url($circular->attachment_path) }}" target="_blank"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-primary text-primary hover:bg-primary/5">
                            📎 Download attachment
                        </a>
                    </div>
                @endif
            </article>
        </div>
    </main>
@endsection
