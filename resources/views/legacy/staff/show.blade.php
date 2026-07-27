@extends('legacy.layout')

@section('title', $staff->fullName())
@section('heading', 'Staff Record')

@section('content')
    <div class="mb-4">
        <a href="{{ url()->previous() }}" class="text-sm text-indigo-900 hover:underline inline-flex items-center gap-1">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span> Back to directory
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-bold text-indigo-900">
                        {{ $staff->titleRef?->name ? $staff->titleRef->name.' ' : '' }}{{ $staff->fullName() }}
                    </h2>
                    <p class="text-sm text-gray-500">Staff No. {{ $staff->staff_no }}</p>
                </div>
                <dl class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-4 text-sm">
                    @foreach ([
                        'Email' => $staff->email ?? $staff->ucc_mail,
                        'Phone' => $staff->phone,
                        'Gender' => $staff->gender,
                        'Date of Birth' => $staff->dob?->format('d M Y'),
                        'Staff Group' => $staff->staff_group,
                        'Employment Status' => $staff->staff_status,
                        'Appointment Date' => $staff->appoint_date?->format('d M Y'),
                        'SSNIT' => $staff->ssnit,
                    ] as $label => $value)
                        <div>
                            <dt class="text-gray-500">{{ $label }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $value ?: '—' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </section>

            <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="font-semibold text-indigo-900">Relatives &amp; Next of Kin ({{ $staff->relatives->count() }})</h3>
                </div>
                @if ($staff->relatives->isEmpty())
                    <p class="p-6 text-sm text-gray-500">None on record.</p>
                @else
                    <table class="w-full text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th class="px-6 py-3 font-medium">Name</th>
                                <th class="px-6 py-3 font-medium">Relationship</th>
                                <th class="px-6 py-3 font-medium">Next of Kin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($staff->relatives as $relative)
                                <tr>
                                    <td class="px-6 py-3">{{ $relative->fullName() }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $relative->relation ?? '—' }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $relative->isNextOfKin() ? 'Yes' : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-indigo-900 mb-4">Placement</h3>
                <dl class="space-y-3 text-sm">
                    <div>
                        <dt class="text-gray-500">Unit</dt>
                        <dd class="text-gray-900 font-medium">{{ $staff->unit?->long_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Parent unit</dt>
                        <dd class="text-gray-900 font-medium">{{ $staff->unit?->parent?->long_name ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Designation</dt>
                        <dd class="text-gray-900 font-medium">{{ $staff->job?->title ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Scale</dt>
                        <dd class="text-gray-900 font-medium">{{ $staff->scale?->grade ?? '—' }}</dd>
                    </div>
                </dl>
            </section>

            <section class="bg-white rounded-xl border border-gray-200 p-6">
                <h3 class="font-semibold text-indigo-900 mb-4">Login Account</h3>
                @if ($staff->account)
                    <p class="text-sm text-gray-900">Username: <span class="font-medium">{{ $staff->account->username }}</span></p>
                    <p class="text-sm text-gray-600 mt-1">{{ $staff->account->isActive() ? 'Active' : 'Inactive' }}</p>
                    <p class="text-sm mt-1 {{ $staff->account->hasSecurePassword() ? 'text-green-700' : 'text-red-700' }}">
                        Password: {{ $staff->account->hasSecurePassword() ? 'Secure' : 'Needs updating' }}
                    </p>
                @else
                    <p class="text-sm text-gray-500">No login account.</p>
                @endif
            </section>
        </aside>
    </div>
@endsection
