{{-- Expects: $ward --}}
@php
    $badge = match (true) {
        $ward->isDeceased() => 'bg-gray-50 text-gray-800 border-gray-200',
        $ward->isVerified() => 'bg-green-50 text-green-800 border-green-200',
        $ward->isRejected() => 'bg-red-50 text-red-800 border-red-200',
        default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
    };
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold whitespace-nowrap">
    {{ $ward->statusLabel() }}
</span>

@if ($ward->isDeceased())
    <span class="block text-label-sm text-on-surface-variant mt-1">{{ $ward->deceased_on->format('d M Y') }}</span>
@endif
