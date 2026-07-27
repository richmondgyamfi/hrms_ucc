@extends('legacy.layout')

@section('title', 'Staff Directory')
@section('heading', 'Staff Directory')

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
        <form method="GET" action="{{ route('legacy.staff.index') }}" class="p-4 border-b border-gray-200 flex gap-2">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">search</span>
                <input name="search" value="{{ $search }}" type="search"
                    placeholder="Staff number, name, email or unit"
                    class="w-full h-11 pl-11 pr-4 rounded-lg border border-gray-300 outline-none focus:ring-2 focus:ring-indigo-500" />
            </div>
            <button class="h-11 px-6 rounded-lg bg-indigo-900 text-white text-sm font-medium hover:opacity-90">Search</button>
            @if ($search !== '')
                <a href="{{ route('legacy.staff.index') }}"
                    class="h-11 px-5 inline-flex items-center rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-50">Clear</a>
            @endif
        </form>

        <div class="px-4 py-3 border-b border-gray-100 text-sm text-gray-500">
            @if ($staff->total() === 0)
                No staff found{{ $search !== '' ? ' for “'.$search.'”' : '' }}.
            @else
                Showing {{ $staff->firstItem() }}–{{ $staff->lastItem() }} of {{ number_format($staff->total()) }}
                staff{{ $search !== '' ? ' matching “'.$search.'”' : '' }}.
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Staff No.</th>
                        <th class="px-4 py-3 font-medium">Name</th>
                        <th class="px-4 py-3 font-medium">Unit</th>
                        <th class="px-4 py-3 font-medium">Designation</th>
                        <th class="px-4 py-3 font-medium">Group</th>
                        <th class="px-4 py-3 font-medium text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($staff as $member)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-semibold text-indigo-900 whitespace-nowrap">
                                <a href="{{ route('legacy.staff.show', $member) }}" class="hover:underline">
                                    {{ $member->staff_no }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                {{ $member->fullName() }}
                                @if ($member->email)
                                    <span class="block text-xs text-gray-500">{{ $member->email }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $member->unit?->long_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $member->job?->title ?? '—' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $member->staff_group ?? '—' }}</td>
                            <td class="px-4 py-3 text-right text-gray-600">{{ $member->staff_status ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-400">No staff match your search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($staff->hasPages())
            <div class="p-4 border-t border-gray-100">{{ $staff->links() }}</div>
        @endif
    </div>
@endsection
