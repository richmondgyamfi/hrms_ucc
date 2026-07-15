@extends('layouts.app')

@section('title', 'Reports')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="font-headline-lg text-headline-lg text-primary">HR Reports &amp; Analytics</h1>
                <p class="text-body-md text-on-surface-variant">Live figures across the HR modules.</p>
            </div>
            <a href="{{ route('reports.staff.export') }}"
                class="px-5 py-2.5 rounded-xl bg-primary text-on-primary font-label-md hover:opacity-90">Export staff CSV</a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @php
                $tiles = [
                    ['Total Staff', $report['staff_total']],
                    ['Appraisals Completed', $report['appraisals_completed']],
                    ['Clearances In Progress', $report['clearances_in_progress']],
                    ['Claims Paid (GHS)', number_format($report['claims_total_paid'], 2)],
                ];
            @endphp
            @foreach ($tiles as $tile)
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-5">
                    <p class="text-label-sm text-on-surface-variant uppercase">{{ $tile[0] }}</p>
                    <p class="text-headline-md font-bold text-primary mt-1">{{ $tile[1] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @php
                $breakdowns = [
                    'Staff by Status' => $report['staff_by_status'],
                    'Staff by Department (top 10)' => $report['staff_by_department'],
                    'Leave by Status' => $report['leave_by_status'],
                    'Promotions by Status' => $report['promotions_by_status'],
                    'Service Tickets by Status' => $report['tickets_by_status'],
                    'Wards by Status' => $report['wards_by_status'],
                ];
            @endphp
            @foreach ($breakdowns as $heading => $data)
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
                    <h2 class="font-headline-sm text-headline-sm text-primary mb-3">{{ $heading }}</h2>
                    @if (count($data))
                        <ul class="space-y-1">
                            @foreach ($data as $key => $value)
                                <li class="flex justify-between text-body-sm text-on-surface-variant">
                                    <span class="capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                    <span class="font-semibold">{{ $value }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-body-sm text-on-surface-variant">No data.</p>
                    @endif
                </section>
            @endforeach
        </div>
    </main>
@endsection
