@extends('layouts.app')

@section('title', 'Promotion Tracking')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Track Your Promotions</h1>
            <p class="text-body-md text-on-surface-variant">Status and workflow progress for your promotion applications.</p>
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

        <div class="space-y-6">
            @forelse ($applications as $app)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                    <div class="p-6 border-b border-outline-variant flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $app->currentJobPosition?->title ?? 'Current' }} →
                                {{ $app->targetJobPosition?->title ?? 'Target' }}
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                Applied {{ $app->created_at->format('Y-m-d') }} · {{ $app->years_in_rank }} yr(s) in rank
                            </p>
                        </div>
                        @php
                            $badge = match ($app->status) {
                                'approved' => 'bg-green-50 text-green-800 border-green-200',
                                'rejected' => 'bg-red-50 text-red-800 border-red-200',
                                'returned' => 'bg-orange-50 text-orange-900 border-orange-200',
                                default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                            };
                        @endphp
                        <span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
                            {{ $app->statusLabel() }}
                        </span>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-label-md text-primary mb-2">Status History</h4>
                            <ul class="space-y-2">
                                @forelse ($app->actions as $action)
                                    <li class="text-body-sm text-on-surface-variant">
                                        <span class="font-semibold uppercase text-[11px]">{{ $action->stage }}</span>
                                        · {{ str_replace('_', ' ', $action->action) }}
                                        · {{ $action->created_at->format('Y-m-d H:i') }}
                                        @if ($action->comment)
                                            <span class="block text-label-sm">“{{ $action->comment }}”</span>
                                        @endif
                                    </li>
                                @empty
                                    <li class="text-body-sm text-on-surface-variant">No actions yet.</li>
                                @endforelse
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-label-md text-primary mb-2">Assessors</h4>
                            @forelse ($app->assessors as $assessor)
                                <div class="text-body-sm text-on-surface-variant mb-2">
                                    {{ $assessor->name }} —
                                    {{ $assessor->hasReviewed() ? ($assessor->recommendation ?? 'reviewed') : 'pending review' }}
                                </div>
                            @empty
                                <p class="text-body-sm text-on-surface-variant">No assessors assigned.</p>
                            @endforelse
                        </div>
                    </div>

                    @if ($app->isReturned())
                        <div class="p-6 border-t border-outline-variant bg-orange-50/40">
                            <h4 class="font-label-md text-primary mb-2">This application was returned to you</h4>
                            <form method="POST" action="{{ route('staff.promotion.resubmit', $app) }}"
                                enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <textarea name="justification" rows="3" placeholder="Update your justification (optional)"
                                    class="w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ $app->justification }}</textarea>
                                <input name="document" type="file" accept=".pdf,.doc,.docx"
                                    class="w-full h-11 px-2 rounded border border-outline-variant outline-none" />
                                <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">
                                    Resubmit
                                </button>
                            </form>
                        </div>
                    @endif
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">You have no promotion applications yet.</p>
            @endforelse
        </div>
    </main>
@endsection
