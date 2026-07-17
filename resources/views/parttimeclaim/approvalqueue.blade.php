@extends('layouts.app')

@section('title', 'Claim Approval')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Claim Approval</h1>
            <p class="text-body-md text-on-surface-variant">
                Part-time claims awaiting your decision. Approving at the Finance stage authorises payment.
            </p>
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
            @forelse ($claims as $claim)
                {{-- Read the eager-loaded steps; currentStep() would re-query per row. --}}
                @php($step = $claim->approvalSteps->firstWhere('status', \App\Models\ApprovalStep::STATUS_PENDING))
                @php($isFinance = $step?->stage === \App\Models\PartTimeClaim::STAGE_FINANCE)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
                        <div>
                            <h3 class="font-headline-sm text-headline-sm text-primary">{{ $claim->title }}</h3>
                            <p class="text-body-sm text-on-surface-variant">
                                {{ $claim->staff->fname }} {{ $claim->staff->lname }}
                                ({{ $claim->staff->staff_no }})
                                @if ($claim->period) · {{ $claim->period }} @endif
                                @if ($claim->department) · {{ $claim->department }} @endif
                            </p>
                            <p class="text-label-sm text-on-surface-variant mt-1">
                                you are acting as
                                <span class="font-semibold">{{ \App\Models\ApprovalStep::stageLabel($step?->stage ?? '') }}</span>
                                @if ($step && $step->approver_user_id && $step->approver_user_id !== auth()->id())
                                    (sub-approver for {{ $step->approver?->name }})
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-label-sm text-on-surface-variant uppercase">Total</p>
                            <p class="text-headline-sm font-bold text-primary">GHS {{ number_format($claim->total_amount, 2) }}</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto mb-4">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant">
                                    <th class="px-3 py-2 font-label-md text-label-md">Course / Description</th>
                                    <th class="px-3 py-2 font-label-md text-label-md text-right">Hours</th>
                                    <th class="px-3 py-2 font-label-md text-label-md text-right">Rate</th>
                                    <th class="px-3 py-2 font-label-md text-label-md text-right">Amount</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant">
                                @foreach ($claim->items as $item)
                                    <tr>
                                        <td class="px-3 py-2 font-body-sm text-on-surface-variant">{{ $item->description }}</td>
                                        <td class="px-3 py-2 font-body-sm text-on-surface-variant text-right">{{ $item->hours }}</td>
                                        <td class="px-3 py-2 font-body-sm text-on-surface-variant text-right">{{ number_format($item->rate, 2) }}</td>
                                        <td class="px-3 py-2 font-body-sm text-on-surface-variant text-right">{{ number_format($item->amount, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <form method="POST" action="{{ route('claim.action', $claim) }}"
                        class="flex flex-col md:flex-row items-stretch md:items-center gap-2">
                        @csrf
                        <input type="text" name="comment" placeholder="Comment (required to reject)"
                            class="flex-1 h-10 px-3 rounded border border-outline-variant text-body-sm outline-none focus:ring-2 focus:ring-tertiary-container" />
                        <button type="submit" name="decision" value="approve"
                            class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">
                            {{ $isFinance ? 'Approve & authorise payment' : 'Approve' }}
                        </button>
                        <button type="submit" name="decision" value="reject"
                            class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                    </form>
                </section>
            @empty
                <p class="text-body-sm text-on-surface-variant">No claims awaiting your action.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $claims->links() }}
        </div>
    </main>
@endsection
