@extends('layouts.app')

@section('title', 'Part-time Claim')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Part-time Teaching Claim</h1>
            <p class="text-body-md text-on-surface-variant">Submit a claim for part-time teaching (hours × rate).</p>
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

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6 mb-8">
            <form method="POST" action="{{ route('staff.claimsform.store') }}" id="claimForm" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Claim Title</label>
                        <input name="title" type="text" required value="{{ old('title') }}"
                            placeholder="e.g. Part-time teaching — Semester 1"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Period (optional)</label>
                        <input name="period" type="text" value="{{ old('period') }}" placeholder="e.g. 2025/2026 Sem 1"
                            class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-headline-sm text-headline-sm text-primary">Line Items</h3>
                        <button type="button" id="addItem"
                            class="px-4 h-10 rounded-lg border border-primary text-primary text-label-md hover:bg-primary/5">
                            + Add item
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low text-on-surface-variant">
                                    <th class="px-3 py-2 font-label-md text-label-md">Course / Description</th>
                                    <th class="px-3 py-2 font-label-md text-label-md w-28">Hours</th>
                                    <th class="px-3 py-2 font-label-md text-label-md w-32">Rate (GHS)</th>
                                    <th class="px-3 py-2 font-label-md text-label-md w-32 text-right">Amount</th>
                                    <th class="px-3 py-2 w-10"></th>
                                </tr>
                            </thead>
                            <tbody id="itemRows" class="divide-y divide-outline-variant"></tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="px-3 py-3 text-right font-label-md text-on-surface-variant">Total</td>
                                    <td class="px-3 py-3 text-right font-bold text-primary" id="grandTotal">GHS 0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <button type="submit"
                    class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">
                    Submit Claim
                </button>
            </form>
        </section>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h2 class="font-headline-sm text-headline-sm text-primary">My Claims</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container-low text-on-surface-variant">
                            <th class="px-6 py-4 font-label-md text-label-md">Title</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Period</th>
                            <th class="px-6 py-4 font-label-md text-label-md text-right">Total</th>
                            <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @forelse ($claims as $claim)
                            <tr>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $claim->title }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $claim->period ?? '—' }}</td>
                                <td class="px-6 py-4 font-body-sm text-on-surface-variant text-right">
                                    GHS {{ number_format($claim->total_amount, 2) }}</td>
                                <td class="px-6 py-4">
                                    @php
                                        $badge = match ($claim->status) {
                                            'paid' => 'bg-green-50 text-green-800 border-green-200',
                                            'rejected' => 'bg-red-50 text-red-800 border-red-200',
                                            'pending_finance' => 'bg-blue-50 text-blue-800 border-blue-200',
                                            default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
                                        {{ $claim->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                    No claims submitted yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        (function() {
            let index = 0;
            const rows = document.getElementById('itemRows');
            const grandTotal = document.getElementById('grandTotal');

            function recalc() {
                let total = 0;
                rows.querySelectorAll('tr').forEach((tr) => {
                    const hours = parseFloat(tr.querySelector('.i-hours').value) || 0;
                    const rate = parseFloat(tr.querySelector('.i-rate').value) || 0;
                    const amount = hours * rate;
                    tr.querySelector('.i-amount').textContent = 'GHS ' + amount.toFixed(2);
                    total += amount;
                });
                grandTotal.textContent = 'GHS ' + total.toFixed(2);
            }

            function addRow() {
                const tr = document.createElement('tr');
                tr.innerHTML =
                    '<td class="px-3 py-2"><input name="items[' + index +
                    '][description]" required class="w-full h-10 px-3 rounded border border-outline-variant outline-none" placeholder="e.g. MTH101 Calculus"></td>' +
                    '<td class="px-3 py-2"><input name="items[' + index +
                    '][hours]" type="number" step="0.5" min="0.5" required class="i-hours w-full h-10 px-3 rounded border border-outline-variant outline-none"></td>' +
                    '<td class="px-3 py-2"><input name="items[' + index +
                    '][rate]" type="number" step="0.01" min="0" required class="i-rate w-full h-10 px-3 rounded border border-outline-variant outline-none"></td>' +
                    '<td class="px-3 py-2 text-right i-amount">GHS 0.00</td>' +
                    '<td class="px-3 py-2 text-center"><button type="button" class="i-remove text-red-600">&times;</button></td>';
                rows.appendChild(tr);
                tr.querySelectorAll('.i-hours, .i-rate').forEach((el) => el.addEventListener('input', recalc));
                tr.querySelector('.i-remove').addEventListener('click', () => {
                    tr.remove();
                    recalc();
                });
                index++;
            }

            document.getElementById('addItem').addEventListener('click', addRow);
            addRow(); // start with one row
        })();
    </script>
@endsection
