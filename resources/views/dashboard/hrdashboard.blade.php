@extends('layouts.app')

@section('title', 'HR Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">HR Dashboard</h1>
            <p class="text-body-md text-on-surface-variant">Items needing attention across HR modules.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            @foreach ($stats as $label => $value)
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-5">
                    <p class="text-label-sm text-on-surface-variant uppercase">{{ $label }}</p>
                    <p class="text-headline-md font-bold text-primary mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Go to</h2>
            <div class="flex flex-wrap gap-2">
                @php
                    $links = [
                        'Leave Approvals' => 'leave.hrleaveapproval',
                        'Promotion (HR)' => 'promotion.hrpromotionapproval',
                        'Ward Verification' => 'wardregistration.wardapproval',
                        'Appraisal Oversight' => 'appraisal.hrstaffappraisal',
                        'Clearance' => 'clearance.hrclearance',
                        'Circulars' => 'circular.circular',
                        'Reports' => 'reports.report',
                        'Staff Management' => 'admin.staffmanagement',
                    ];
                @endphp
                @foreach ($links as $label => $route)
                    <a href="{{ route($route) }}"
                        class="px-4 py-2 rounded-lg border border-outline-variant text-on-surface-variant text-label-md hover:bg-surface-container">{{ $label }}</a>
                @endforeach
            </div>
        </section>
    </main>
@endsection
