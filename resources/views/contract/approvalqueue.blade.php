@extends('layouts.app')

@section('title', 'Contract Renewal Approval')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Contract Renewal Approval</h1>
            <p class="text-body-md text-on-surface-variant">Renewal applications awaiting your decision.</p>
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
            @forelse ($renewals as $renewal)
                {{-- Read the eager-loaded steps; currentStep() would re-query per row. --}}
                @php($step = $renewal->approvalSteps->firstWhere('status', \App\Models\ApprovalStep::STATUS_PENDING))
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">
                                {{ $renewal->staff->fname }} {{ $renewal->staff->lname }}
                                <span class="text-label-md text-on-surface-variant">({{ $renewal->staff->staff_no }})</span>
                            </h3>
                            <p class="text-label-sm text-on-surface-variant">
                                {{ $renewal->staff->departmentNode?->name ?? '—' }} · you are acting as
                                <span class="font-semibold">{{ \App\Models\ApprovalStep::stageLabel($step?->stage ?? '') }}</span>
                                @if ($step && $step->approver_user_id && $step->approver_user_id !== auth()->id())
                                    (sub-approver for {{ $step->approver?->name }})
                                @endif
                            </p>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $renewal->academic ? 'Academic route' : 'Non-academic route' }}
                                · Requested {{ $renewal->requested_term_years }} year(s)
                                @if ($renewal->contract) · current expiry {{ $renewal->contract->end_date->format('Y-m-d') }} @endif
                            </p>
                        </div>
                    </div>

                    @if ($renewal->justification)
                        <p class="text-body-sm text-on-surface-variant mb-4">{{ $renewal->justification }}</p>
                    @endif

                    <form method="POST" action="{{ route('contract.action', $renewal) }}"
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
                    </form>
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No applications awaiting your action.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $renewals->links() }}</div>
    </main>
@endsection
