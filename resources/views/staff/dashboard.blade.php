@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        <div class="mb-8">
            <h1 class="font-headline-lg text-headline-lg text-primary">
                Welcome{{ $staff ? ', '.$staff->fname : '' }}
            </h1>
            <p class="text-body-md text-on-surface-variant">Your self-service overview.</p>
        </div>

        @unless ($staff)
            <div class="mb-6 p-4 rounded-xl bg-yellow-50 border border-yellow-200 text-yellow-900 text-body-sm">
                Your account is not linked to a staff profile yet. Contact HR.
            </div>
        @endunless

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
            @foreach ($cards as $label => $value)
                <div class="bg-surface-container-lowest rounded-xl border border-outline-variant p-5">
                    <p class="text-label-sm text-on-surface-variant uppercase">{{ $label }}</p>
                    <p class="text-headline-sm font-bold text-primary mt-1">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <section class="bg-surface-container-lowest rounded-xl border border-outline-variant p-6">
            <h2 class="font-headline-sm text-headline-sm text-primary mb-4">Quick Actions</h2>
            <div class="flex flex-wrap gap-2">
                @php
                    $links = [
                        'Apply for Leave' => 'staff.leaveapplication',
                        'Submit Claim' => 'staff.claimsform',
                        'Apply for Promotion' => 'staff.applypromotion',
                        'Service Request' => 'staff.servicerequest',
                        'Appraisal' => 'staff.staffappraisal',
                        'Clearance' => 'staff.staffclearance',
                        'Register Ward' => 'staff.wardregistrationapplication',
                        'Circulars' => 'staff.circular',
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
