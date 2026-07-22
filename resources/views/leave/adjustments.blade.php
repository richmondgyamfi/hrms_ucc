@extends('layouts.app')

@section('title', 'Leave Adjustments')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Leave Adjustments</h2>
            <p class="font-body-md text-on-surface-variant">
                Days moved into a balance by carry-over, and days taken off for leave beyond entitlement.
                Every record is kept for reporting, decided or not.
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

        {{-- HOD notices awaiting HR --}}
        <section class="mb-10 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Notices Awaiting HR</h3>
                <p class="text-body-sm text-on-surface-variant">
                    Raised by a HOD for days taken beyond entitlement. Nothing comes off a balance until you
                    approve it here.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Staff</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Leave Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-center">Days</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-center">Deduct from</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Raised by</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Reason</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Decision</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($pending as $adjustment)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $adjustment->staff?->full_name }}
                                    <span class="block text-label-sm">{{ $adjustment->staff?->staff_no }}</span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->leaveType?->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-center text-red-700">{{ abs($adjustment->days) }}</td>
                                <td class="px-6 py-4 font-body-sm text-center text-on-surface-variant">{{ $adjustment->year }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->requestedBy?->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->reason }}</td>
                                <td class="px-6 py-4">
                                    <form method="POST" action="{{ route('leave.adjustments.decide', $adjustment) }}"
                                        class="flex flex-col md:flex-row items-stretch md:items-center gap-2 justify-end">
                                        @csrf
                                        <input type="text" name="decision_note" placeholder="Note (required to reject)"
                                            class="h-10 px-3 rounded border border-outline-variant text-body-sm outline-none" />
                                        <button type="submit" name="decision" value="approve"
                                            class="px-4 h-10 rounded-lg bg-primary text-on-primary text-label-md hover:opacity-90">Approve</button>
                                        <button type="submit" name="decision" value="reject"
                                            class="px-4 h-10 rounded-lg border border-red-300 text-red-700 text-label-md hover:bg-red-50">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No notices awaiting a decision.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Record a carry-over --}}
        <section class="mb-10 bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h3 class="font-headline-sm text-headline-sm text-primary">Record a Carry-over</h3>
                <p class="text-body-sm text-on-surface-variant">
                    Move unused days into a year. Only against an official letter — its reference goes on the
                    record.
                </p>
            </div>

            <form method="POST" action="{{ route('leave.adjustments.carryover') }}" class="p-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Staff</label>
                        <select name="staff_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($staff as $member)
                                <option value="{{ $member->id }}">{{ $member->full_name }} ({{ $member->staff_no }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Leave Type</label>
                        <select name="leave_type_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Into year</label>
                        <input type="number" name="year" value="{{ $year }}" min="2000" max="2100" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Days to carry</label>
                        <input type="number" name="days" min="1" max="365" required
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Letter reference</label>
                        <input type="text" name="reference" required placeholder="e.g. REG/LTR/2026/114"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="text-label-sm text-on-surface-variant">Note (optional)</label>
                        <input type="text" name="reason" maxlength="1000"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit" class="px-8 py-3 rounded-xl bg-primary text-on-primary hover:opacity-90">
                        Record Carry-over
                    </button>
                </div>
            </form>
        </section>

        {{-- History --}}
        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Decided Adjustments — {{ $year }}</h3>
                    <p class="text-body-sm text-on-surface-variant">Kept permanently, including rejected notices.</p>
                </div>
                <form method="GET" action="{{ route('leave.adjustments') }}" class="flex items-end gap-2">
                    <input type="number" name="year" value="{{ $year }}" min="2000" max="2100"
                        class="w-28 h-12 px-4 rounded border border-outline-variant outline-none" />
                    <button type="submit" class="h-12 px-5 rounded-xl border border-outline-variant hover:bg-surface-container">
                        Show
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Staff</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Leave Type</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-center">Days</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Reference</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Decided by</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($history as $adjustment)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $adjustment->staff?->full_name }}
                                    <span class="block text-label-sm">{{ $adjustment->staff?->staff_no }}</span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->typeLabel() }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->leaveType?->name }}</td>
                                <td class="px-6 py-4 font-body-sm text-center {{ $adjustment->days < 0 ? 'text-red-700' : 'text-green-700' }}">
                                    {{ $adjustment->days > 0 ? '+' : '' }}{{ $adjustment->days }}
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $adjustment->reference ?? '—' }}</td>
                                <td class="px-6 py-4 font-body-sm">
                                    <span
                                        class="inline-block px-2 py-1 rounded text-label-sm {{ $adjustment->isApproved() ? 'bg-green-50 text-green-800' : 'bg-surface-container text-on-surface-variant' }}">
                                        {{ $adjustment->statusLabel() }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                    {{ $adjustment->decidedBy?->name ?? '—' }}
                                    @if ($adjustment->decided_at)
                                        <span class="block text-label-sm">{{ $adjustment->decided_at->format('d M Y') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No adjustments recorded for {{ $year }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-6">
                {{ $history->links() }}
            </div>
        </section>
    </main>
@endsection
