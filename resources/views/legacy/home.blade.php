@extends('legacy.layout')

@section('title', 'Home')
@section('heading', 'Home')

@section('content')
    <div class="bg-white rounded-xl border border-gray-200 p-8 max-w-3xl">
        <p class="text-sm text-gray-500 uppercase tracking-wide">Signed in as</p>
        <h2 class="text-2xl font-bold text-indigo-900 mt-1">{{ $staff?->fullName() ?? $user->username }}</h2>

        <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Staff Number</dt>
                <dd class="text-gray-900 font-medium">{{ $user->staff_no }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Unit</dt>
                <dd class="text-gray-900 font-medium">{{ $staff?->unit?->long_name ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Designation</dt>
                <dd class="text-gray-900 font-medium">{{ $staff?->job?->title ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Staff Group</dt>
                <dd class="text-gray-900 font-medium">{{ $staff?->staff_group ?? '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Privilege codes</dt>
                <dd class="text-gray-900 font-medium">{{ implode(', ', $user->roleCodes()) ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Password</dt>
                <dd class="font-medium {{ $user->hasSecurePassword() ? 'text-green-700' : 'text-red-700' }}">
                    {{ $user->hasSecurePassword() ? 'Secure (bcrypt)' : 'Needs updating' }}
                </dd>
            </div>
        </dl>

        <div class="mt-8 pt-6 border-t border-gray-200 flex gap-3">
            <a href="{{ route('password.change') }}"
                class="inline-block px-5 py-2.5 rounded-lg border border-indigo-900 text-indigo-900 text-sm font-medium hover:bg-indigo-50">
                Change password
            </a>
            @if ($user->isHrStaff())
                <a href="{{ route('legacy.staff.index') }}"
                    class="inline-block px-5 py-2.5 rounded-lg bg-indigo-900 text-white text-sm font-medium hover:opacity-90">
                    Open staff directory
                </a>
            @endif
        </div>
    </div>
@endsection
