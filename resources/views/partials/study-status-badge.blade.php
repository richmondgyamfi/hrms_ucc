@php
    $badge = match ($record->status) {
        'approved' => 'bg-green-50 text-green-800 border-green-200',
        'rejected' => 'bg-red-50 text-red-800 border-red-200',
        'pending_hr' => 'bg-blue-50 text-blue-800 border-blue-200',
        default => 'bg-yellow-50 text-yellow-900 border-yellow-200',
    };
@endphp
<span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
    {{ $record->statusLabel() }}
</span>
