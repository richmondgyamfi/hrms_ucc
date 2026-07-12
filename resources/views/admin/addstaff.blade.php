@extends('layouts.admin')

@section('title', 'Add Staff Account')

@section('content')
    <main class="flex-1 p-margin-mobile md:p-margin-desktop max-w-full md:max-w-[calc(1440px-256px)] mx-auto">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-xl bg-green-50 border border-green-200 text-green-800 text-body-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-8">
            <h2 class="font-headline-lg text-headline-lg text-primary">Add Staff</h2>
            <p class="font-body-md text-on-surface-variant">HR can create a staff login account. Login credentials will be emailed after submission.</p>
        </div>

        <div class="bg-surface-container-lowest rounded-xl border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant flex items-center justify-between gap-4">
                <div>
                    <h3 class="font-headline-sm text-headline-sm text-primary">Staff credentials setup</h3>
                    <p class="text-body-sm text-on-surface-variant">Fill in the staff details below. The staff will receive their login credentials via email.</p>
                </div>
                <span
                    class="inline-flex items-center gap-2 bg-primary/5 text-primary px-3 py-1 rounded-full text-[12px] font-bold">
                    <span class="material-symbols-outlined">mail</span>
                    Emails credentials
                </span>
            </div>

            @if ($errors->any())
                <div class="px-6 pt-4">
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-body-sm">
                        <p class="font-semibold mb-2">Please correct the following errors:</p>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form class="p-6" method="POST" action="{{ route('admin.addstaff.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Staff Number</label>
                        <input name="staff_no" type="text" value="{{ old('staff_no') }}" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="e.g. 123456" />
                        @error('staff_no')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Role</label>
                        <select name="role" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all">
                            <option value="">Select role</option>
                            <option value="7" {{ old('role') == '7' ? 'selected' : '' }}>Staff</option>
                            <option value="5" {{ old('role') == '5' ? 'selected' : '' }}>Head of Unit</option>
                            <option value="6" {{ old('role') == '6' ? 'selected' : '' }}>Moderator</option>
                        </select>
                        @error('role')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">First Name</label>
                        <input name="fname" type="text" value="{{ old('fname') }}" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="First name" />
                        @error('fname')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Last Name</label>
                        <input name="lname" type="text" value="{{ old('lname') }}" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="Last name" />
                        @error('lname')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Email</label>
                        <input name="email" type="email" value="{{ old('email') }}" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="name@domain.edu" />
                        @error('email')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Username</label>
                        <input name="username" type="text" value="{{ old('username') }}" required
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="username" />
                        @error('username')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Phone</label>
                        <input name="phone" type="text" value="{{ old('phone') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="+254 700 000000" />
                        @error('phone')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Department</label>
                        <input name="department" type="text" value="{{ old('department') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="e.g. Human Resources" />
                        @error('department')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Position</label>
                        <input name="position" type="text" value="{{ old('position') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all"
                            placeholder="e.g. Officer" />
                        @error('position')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Employment Type</label>
                        <select name="employment_type"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all">
                            <option value="">Select type</option>
                            <option value="Permanent" {{ old('employment_type') == 'Permanent' ? 'selected' : '' }}>Permanent</option>
                            <option value="Contract" {{ old('employment_type') == 'Contract' ? 'selected' : '' }}>Contract</option>
                            <option value="Part-time" {{ old('employment_type') == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                        </select>
                        @error('employment_type')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="font-label-md text-label-md text-on-surface-variant">Hire Date</label>
                        <input name="hire_date" type="date" value="{{ old('hire_date') }}"
                            class="w-full h-12 px-4 rounded border border-outline-variant focus:ring-2 focus:ring-tertiary-container focus:border-primary outline-none transition-all" />
                        @error('hire_date')
                            <p class="text-red-600 text-xs">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-end gap-3">
                    <a href="{{ route('admin.settings') }}"
                        class="px-6 py-3 rounded-xl border border-outline-variant font-label-md hover:bg-surface-container transition-colors text-center">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-10 py-3 rounded-xl bg-primary text-on-primary font-label-md shadow-xl hover:translate-y-[-2px] hover:shadow-2xl transition-all active:translate-y-[1px]">
                        Create Staff
                    </button>
                </div>

                <p class="mt-6 text-xs text-on-surface-variant italic">
                    A temporary password will be generated and emailed to the staff. Please instruct them to change it on first login.
                </p>
            </form>
        </div>
    </main>
@endsection
