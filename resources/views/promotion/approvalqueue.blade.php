@extends('layouts.app')

@section('title', 'Promotion Approval')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Promotion Approval</h1>
            <p class="text-body-md text-on-surface-variant">Promotion applications awaiting your decision.</p>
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
                {{-- Read the eager-loaded steps; currentStep() would re-query per row. --}}
                @php($step = $app->approvalSteps->firstWhere('status', \App\Models\ApprovalStep::STATUS_PENDING))
                @php($canAssignAssessors = in_array($step?->stage, ['provost', 'registrar', 'hr'], true))
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $app->staff->fname }} {{ $app->staff->lname }}
                                <span class="text-label-md text-on-surface-variant">({{ $app->staff->staff_no }})</span>
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $app->currentJobPosition?->title ?? '—' }} →
                                <span class="font-semibold text-primary">{{ $app->targetJobPosition?->title ?? '—' }}</span>
                                · {{ $app->years_in_rank }} yr(s) in rank
                            </p>
                            <p class="text-label-sm text-on-surface-variant mt-1">
                                {{ $app->staff->departmentNode?->name ?? '—' }} ·
                                you are acting as
                                <span class="font-semibold">{{ \App\Models\ApprovalStep::stageLabel($step?->stage ?? '') }}</span>
                                @if ($step && $step->approver_user_id && $step->approver_user_id !== auth()->id())
                                    (sub-approver for {{ $step->approver?->name }})
                                @endif
                            </p>
                        </div>
                        @if ($app->document_path)
                            <a href="{{ Storage::disk('public')->url($app->document_path) }}" target="_blank"
                                class="text-primary text-body-sm underline">Supporting document</a>
                        @endif
                    </div>

                    @if ($app->justification)
                        <p class="text-body-sm text-on-surface-variant mb-4">{{ $app->justification }}</p>
                    @endif

                    @if ($app->assessors->isNotEmpty())
                        <div class="mb-4">
                            <h4 class="font-label-md text-primary mb-1">Assessor Reviews</h4>
                            <ul class="space-y-1">
                                @foreach ($app->assessors as $assessor)
                                    <li class="text-body-sm text-on-surface-variant">
                                        <span class="font-semibold">{{ $assessor->name }}</span> —
                                        @if ($assessor->hasReviewed())
                                            {{ $assessor->recommendation ?? 'reviewed' }}
                                            @if ($assessor->review)<span class="block text-label-sm">“{{ $assessor->review }}”</span>@endif
                                        @else
                                            <span class="italic">awaiting review</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('promotion.action', $app) }}"
                        class="flex flex-col md:flex-row items-stretch md:items-center gap-2">
                        @csrf
                        <input type="text" name="comment" placeholder="Comment (required to reject or return)"
                            class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none focus:ring-2 focus:ring-tertiary-container" />
                        <button type="submit" name="decision" value="approve"
                            class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Approve</button>
                        <button type="submit" name="decision" value="reject"
                            class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                        <button type="submit" name="decision" value="return_applicant"
                            class="px-4 h-10 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">Return to applicant</button>
                        @if ($app->hasPreviousStep())
                            <button type="submit" name="decision" value="return_stage"
                                class="px-4 h-10 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">Return a stage</button>
                        @endif
                    </form>

                    @if ($canAssignAssessors)
                        <form method="POST" action="{{ route('promotion.assessors.store', $app) }}"
                            class="mt-3 flex flex-col md:flex-row items-stretch md:items-center gap-2">
                            @csrf
                            <input type="text" name="name" placeholder="Assessor name"
                                class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <input type="email" name="email" placeholder="Assessor email"
                                class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                            <button type="submit"
                                class="px-4 h-10 rounded-lg border border-primary text-primary text-label-md hover:bg-primary/5">
                                Assign assessor
                            </button>
                        </form>
                    @endif
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No applications awaiting your action.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $applications->links() }}
        </div>
    </main>
@endsection
