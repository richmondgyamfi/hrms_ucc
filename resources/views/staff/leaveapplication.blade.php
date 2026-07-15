@extends('layouts.app')

@section('title', 'Leave Application')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">Leave Application</h1>
            <p class="text-body-md text-on-surface-variant">Request time off and track your approval status.</p>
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
            {{-- Balances --}}
            <section class="lg:col-span-3">
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4">
                    @foreach ($balances as $slug => $b)
                        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-5">
                            <p class="text-label-sm text-on-surface-variant uppercase tracking-wider">{{ $b['type']->name }}</p>
                            <h3 class="text-headline-sm font-bold text-primary">{{ $b['remaining'] }} <span
                                    class="text-label-md font-normal text-on-surface-variant">/ {{ $b['entitlement'] }} days</span>
                            </h3>
                            <p class="text-label-sm text-on-surface-variant mt-1">{{ $b['used'] }} used</p>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Apply form --}}
            <section class="lg:col-span-1 bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Apply for Leave</h2>
                <form method="POST" action="{{ route('staff.leaveapplication.store') }}" class="space-y-4">
                    @csrf
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Leave Type</label>
                        <select name="leave_type_id" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">
                            <option value="">Select type</option>
                            @foreach ($leaveTypes as $type)
                                <option value="{{ $type->id }}" @selected(old('leave_type_id') == $type->id)>{{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Start Date</label>
                        <input name="start_date" type="date" required value="{{ old('start_date') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">End Date</label>
                        <input name="end_date" type="date" required value="{{ old('end_date') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none" />
                    </div>
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Reason (optional)</label>
                        <textarea name="reason" rows="3"
                            class="w-full px-4 py-2 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none">{{ old('reason') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-3 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">
                        Submit Application
                    </button>
                    <p class="text-body-sm text-on-surface-variant">
                        Days are counted
                        @if ($staff->isSeniorMember())
                            including weekends (Senior Member).
                        @else
                            on working days only (Mon–Fri).
                        @endif
                    </p>
                </form>
            </section>

            {{-- Recent applications --}}
            <section
                class="lg:col-span-2 bg-surface-container-lowest rounded-xl border border-outline-variant overflow-hidden">
                <div class="p-6 border-b border-outline-variant">
                    <h2 class="font-headline-sm text-headline-sm text-primary">My Recent Applications</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-surface-container-low text-on-surface-variant">
                                <th class="px-6 py-4 font-label-md text-label-md">Type</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Dates</th>
                                <th class="px-6 py-4 font-label-md text-label-md text-center">Days</th>
                                <th class="px-6 py-4 font-label-md text-label-md">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant">
                            @forelse ($applications as $app)
                                <tr>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">{{ $app->leaveType->name }}</td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant">
                                        {{ $app->start_date->format('Y-m-d') }} → {{ $app->end_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 font-body-sm text-on-surface-variant text-center">{{ $app->days }}</td>
                                    <td class="px-6 py-4">
                                        @php
                                            $badge = match ($app->status) {
                                                'approved' => 'bg-green-50 text-green-800 border-green-200',
                                                'rejected' => 'bg-red-50 text-red-800 border-red-200',
                                                'pending_hr' => 'bg-blue-50 text-blue-800 border-blue-200',
                                                default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
                                            };
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
                                            {{ $app->statusLabel() }}
                                        </span>
                                        @if ($app->isRejected() && $app->rejection_reason)
                                            <p class="text-label-sm text-on-surface-variant mt-1">{{ $app->rejection_reason }}</p>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-body-sm text-on-surface-variant">
                                        No leave applications yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>
@endsection
