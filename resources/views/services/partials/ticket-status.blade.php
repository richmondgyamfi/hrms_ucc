@php
    $badge = match ($ticket->status) {
        'open' => 'bg-yellow-50 text-yellow-900 border-yellow-200',
        'in_progress' => 'bg-blue-50 text-blue-800 border-blue-200',
        'resolved' => 'bg-green-50 text-green-800 border-green-200',
        'closed' => 'bg-gray-100 text-gray-700 border-gray-200',
        'rejected', 'cancelled' => 'bg-red-50 text-red-800 border-red-200',
        default => 'bg-gray-100 text-gray-700 border-gray-200',
    };
@endphp
<span class="inline-flex items-center px-3 py-1 rounded-full border {{ $badge }} text-[12px] font-bold">
    {{ $ticket->statusLabel() }}
</span>
