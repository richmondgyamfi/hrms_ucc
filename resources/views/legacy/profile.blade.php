@extends('legacy.layout')

@section('title', 'My Profile')
@section('heading', 'My Profile')

@section('content')
    @if ($staff === null)
        <div class="bg-white rounded-xl border border-gray-200 p-8 max-w-2xl">
            <p class="text-gray-700">Your login account is not linked to a staff record. Please contact HR.</p>
            <p class="mt-2 text-sm text-gray-500">Username: {{ $user->username }} · Staff No. {{ $user->staff_no }}</p>
        </div>
    @else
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
                            'Marital Status' => $staff->mstatus,
                            'Hometown' => $staff->hometown,
                            'Region' => $staff->region,
                            'SSNIT' => $staff->ssnit,
                            'Ghana Card' => $staff->ghana_card_no ?? $staff->ghcard_no,
                        ] as $label => $value)
                            <div>
                                <dt class="text-gray-500">{{ $label }}</dt>
                                <dd class="text-gray-900 font-medium">{{ $value ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <div class="px-6 pb-4 -mt-2">
                        <p class="text-xs text-gray-400">To correct any of these details, contact HR.</p>
                    </div>
                </section>

                <section class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="font-semibold text-indigo-900">
                            Family &amp; Next of Kin ({{ $staff->relatives->count() }})
                        </h3>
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
                            <dt class="text-gray-500">Staff Group</dt>
                            <dd class="text-gray-900 font-medium">{{ $staff->staff_group ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Appointment Date</dt>
                            <dd class="text-gray-900 font-medium">{{ $staff->appoint_date?->format('d M Y') ?? '—' }}</dd>
                        </div>
                    </dl>
                </section>

                <section class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-semibold text-indigo-900 mb-1">Leave Balance</h3>
                    <p class="text-xs text-gray-500 mb-4">{{ $year }}</p>
                    @forelse ($leaveBalances as $balance)
                        <div class="flex items-baseline justify-between py-1">
                            <span class="text-sm text-gray-600">Entitlement</span>
                            <span class="text-lg font-bold text-indigo-900">{{ $balance->weight }}
                                <span class="text-xs font-normal text-gray-500">days</span></span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No balance recorded for {{ $year }}.</p>
                    @endforelse
                </section>

                <section class="bg-white rounded-xl border border-gray-200 p-6">
                    <h3 class="font-semibold text-indigo-900 mb-3">Account</h3>
                    <p class="text-sm {{ $user->hasSecurePassword() ? 'text-green-700' : 'text-red-700' }}">
                        Password: {{ $user->hasSecurePassword() ? 'Secure' : 'Needs updating' }}
                    </p>
                    <a href="{{ route('password.change') }}"
                        class="mt-3 inline-block px-4 py-2 rounded-lg border border-indigo-900 text-indigo-900 text-sm font-medium hover:bg-indigo-50">
                        Change password
                    </a>
                </section>
            </aside>
        </div>
    @endif
@endsection
