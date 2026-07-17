{{--
    A sortable column header. Clicking toggles direction on the active column and starts
    ascending on any other. Current filters ride along so sorting never drops the search.

    Expects: $column, $label, $sort (active column), $dir (active direction)
--}}
@php
    $isActive = $sort === $column;
    $nextDir = $isActive && $dir === 'asc' ? 'desc' : 'asc';
    $query = array_merge(request()->except(['sort', 'dir', 'page']), ['sort' => $column, 'dir' => $nextDir]);
@endphp

<th class="px-4 py-4 font-label-md text-label-md">
    <a href="{{ route('admin.staffmanagement', $query) }}"
        class="inline-flex items-center gap-1 hover:text-primary transition-colors {{ $isActive ? 'text-primary font-bold' : '' }}"
        aria-sort="{{ $isActive ? ($dir === 'asc' ? 'ascending' : 'descending') : 'none' }}">
        {{ $label }}
        <span class="material-symbols-outlined text-[16px] leading-none {{ $isActive ? '' : 'opacity-30' }}">
            {{ $isActive && $dir === 'desc' ? 'arrow_downward' : 'arrow_upward' }}
        </span>
    </a>
</th>
