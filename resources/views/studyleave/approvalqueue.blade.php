@extends('layouts.app')

@php($phaseLabel = $phase === 'intention' ? 'Study Intention' : 'Study Leave')

@section('title', $phaseLabel . ' Approval')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">{{ $phaseLabel }} Approval</h1>
            <p class="text-body-md text-on-surface-variant">{{ $phaseLabel }} records awaiting your decision.</p>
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
            @forelse ($records as $record)
                {{-- Read the eager-loaded steps; currentStep() would re-query per row. --}}
                @php($step = $record->approvalSteps->firstWhere('status', \App\Models\ApprovalStep::STATUS_PENDING))
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $record->staff->fname }} {{ $record->staff->lname }}
                                <span class="text-label-md text-on-surface-variant">({{ $record->staff->staff_no }})</span>
                            </h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $record->staff->departmentNode?->name ?? '—' }}
                            </p>
                            <p class="text-label-sm text-on-surface-variant mt-1">
                                you are acting as
                                <span class="font-semibold">{{ \App\Models\ApprovalStep::stageLabel($step?->stage ?? '') }}</span>
                                @if ($step && $step->approver_user_id && $step->approver_user_id !== auth()->id())
                                    (sub-approver for {{ $step->approver?->name }})
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($phase === 'intention')
                        <dl class="grid grid-cols-1 md:grid-cols-3 gap-3 text-body-sm mb-4">
                            <div><dt class="text-on-surface-variant">Research Area</dt><dd class="font-semibold">{{ $record->research_area }}</dd></div>
                            <div><dt class="text-on-surface-variant">Institution</dt><dd class="font-semibold">{{ $record->institution }}</dd></div>
                            <div><dt class="text-on-surface-variant">Duration</dt><dd class="font-semibold">{{ $record->duration_months }} months</dd></div>
                        </dl>
                        @if ($record->rationale)
                            <p class="text-body-sm text-on-surface-variant mb-4">{{ $record->rationale }}</p>
                        @endif
                    @else
                        <dl class="grid grid-cols-1 md:grid-cols-3 gap-3 text-body-sm mb-4">
                            <div><dt class="text-on-surface-variant">Programme</dt><dd class="font-semibold">{{ $record->program }}</dd></div>
                            <div><dt class="text-on-surface-variant">Institution</dt><dd class="font-semibold">{{ $record->institution }}</dd></div>
                            <div><dt class="text-on-surface-variant">Dates</dt><dd class="font-semibold">{{ $record->start_date->format('Y-m-d') }} → {{ $record->end_date->format('Y-m-d') }}</dd></div>
                            <div><dt class="text-on-surface-variant">Funding</dt><dd class="font-semibold">{{ $record->fundingLabel() }}</dd></div>
                            <div><dt class="text-on-surface-variant">Bond</dt><dd class="font-semibold">{{ $record->bond_years }} years</dd></div>
                        </dl>
                    @endif

                    <form method="POST" action="{{ route('studyleave.action', [$phase, $record->id]) }}"
                        class="flex flex-col md:flex-row items-stretch md:items-center gap-2">
                        @csrf
                        <input type="text" name="comment" placeholder="Comment (required to reject)"
                            class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none focus:ring-2 focus:ring-tertiary-container" />
                        <button type="submit" name="decision" value="approve"
                            class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Approve</button>
                        <button type="submit" name="decision" value="reject"
                            class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                    </form>
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No records awaiting your action.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $records->links() }}</div>
    </main>
@endsection
