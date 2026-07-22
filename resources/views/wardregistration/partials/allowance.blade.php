{{--
    What the staff member has left to register. Expects: $remaining (relationship => slots left)
--}}
@php
    $cards = [
        \App\Models\Ward::RELATIONSHIP_SPOUSE => ['label' => 'Spouse', 'icon' => 'favorite'],
        \App\Models\Ward::RELATIONSHIP_CHILD => ['label' => 'Biological children', 'icon' => 'child_care'],
        \App\Models\Ward::RELATIONSHIP_WARD => ['label' => 'Wards', 'icon' => 'supervisor_account'],
    ];
@endphp

<section class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    @foreach ($cards as $relationship => $card)
        @php
            $limit = \App\Services\DependantRegistry::LIMITS[$relationship];
            $left = $remaining[$relationship] ?? 0;
            $used = $limit - $left;
        @endphp
        <div class="p-4 rounded-xl border border-outline-variant bg-surface-container-lowest">
            <div class="flex items-center justify-between gap-2">
                <div class="flex items-center gap-2 text-on-surface-variant">
                    <span class="material-symbols-outlined text-[20px]">{{ $card['icon'] }}</span>
                    <span class="font-label-md text-label-md">{{ $card['label'] }}</span>
                </div>
                <span class="font-headline-sm text-headline-sm text-primary">{{ $used }}/{{ $limit }}</span>
            </div>
            <p class="mt-1 text-label-sm text-on-surface-variant">
                @if ($left > 0)
                    {{ $left }} {{ Str::plural('slot', $left) }} remaining
                @else
                    No slots remaining
                @endif
            </p>
        </div>
    @endforeach
</section>

<p class="mb-6 text-label-sm text-on-surface-variant">
    Up to {{ \App\Services\DependantRegistry::COMBINED_DEPENDANT_LIMIT }} children and wards in total.
    Parents may be registered without counting towards these. If a dependant has died, HR can record it and the
    slot is freed.
</p>
