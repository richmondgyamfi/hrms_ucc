@extends('layouts.app')

@section('title', 'Contract Renewal')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Staff Contract Renewal</h1>
            <p class="text-body-md text-on-surface-variant">
                Route: <strong>{{ $staff->isAcademic() ? 'Academic (HOD → Dean → Provost → HR)' : 'Non-academic (HOD → Director → Registrar → HR)' }}</strong>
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

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <section class="lg:col-span-1 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Contract Status</h2>
                @if ($contract)
                    @php $days = $contract->daysUntilExpiry(); @endphp
                    <dl class="space-y-3 text-body-sm">
                        <div class="flex justify-between">
                            <dt class="text-on-surface-variant">Current End Date</dt>
                            <dd class="font-semibold text-primary">{{ $contract->end_date->format('Y-m-d') }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-on-surface-variant">Time to Expiry</dt>
                            <dd class="font-semibold {{ $days <= 180 ? 'text-orange-700' : '' }}">
                                {{ $days >= 0 ? $days.' days' : 'Expired' }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-on-surface-variant">Employment Type</dt>
                            <dd class="font-semibold">{{ $staff->employment_type ?? '—' }}</dd>
                        </div>
                    </dl>
                @else
                    <p class="text-body-sm text-on-surface-variant">No active contract on record.</p>
                @endif
            </section>

            <section class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Renewal Application</h2>
                @if ($eligible)
                    <form method="POST" action="{{ route('staff.contractrenewal.store') }}" class="space-y-4">
                        @csrf
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Renewal Term</label>
                            <select name="requested_term_years" required
                                class="w-full h-12 px-4 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">
                                <option value="1">1 Year</option>
                                <option value="2">2 Years</option>
                                <option value="3">3 Years</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="font-label-md text-label-md text-on-surface-variant">Justification</label>
                            <textarea name="justification" rows="5"
                                placeholder="Summarise your contributions during the current term…"
                                class="w-full px-4 py-2 rounded border border-outline-variant outline-none focus:ring-2 focus:ring-tertiary-container">{{ old('justification') }}</textarea>
                        </div>
                        <button type="submit"
                            class="px-8 py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Submit Application</button>
                    </form>
                @else
                    <div class="p-4 rounded-lg bg-yellow-50 border border-yellow-200 text-yellow-900 text-body-sm">
                        {{ $reason }}
                    </div>
                @endif
            </section>
        </div>

        <section class="mt-6 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
            <div class="p-6 border-b border-outline-variant">
                <h2 class="font-headline-sm text-headline-sm text-primary">My Renewal Applications</h2>
            </div>
            <div class="divide-y divide-outline-variant">
                @forelse ($renewals as $renewal)
                    <div class="p-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-label-md text-on-surface">{{ $renewal->requested_term_years }}-year renewal</p>
                                <p class="text-body-sm text-on-surface-variant">Applied {{ $renewal->created_at->format('Y-m-d') }}</p>
                            </div>
                            @include('partials.study-status-badge', ['record' => $renewal])
                        </div>
                        @if ($renewal->isReturned())
                            <form method="POST" action="{{ route('staff.contractrenewal.resubmit', $renewal) }}"
                                class="mt-4 space-y-3 bg-orange-50/40 p-4 rounded-lg">
                                @csrf
                                <textarea name="justification" rows="3"
                                    class="w-full px-4 py-2 rounded border border-outline-variant outline-none">{{ $renewal->justification }}</textarea>
                                <button type="submit"
                                    class="px-6 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Resubmit</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="px-6 py-10 text-center text-body-sm text-on-surface-variant">No renewal applications yet.</p>
                @endforelse
            </div>
        </section>
    </main>
@endsection
