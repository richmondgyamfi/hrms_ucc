<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>UCC HR — Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">
    <header class="bg-indigo-900 text-white">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
            <h1 class="text-lg font-bold">University of Cape Coast — HR</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20">Sign out</button>
            </form>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-10">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 p-8">
            <p class="text-sm text-gray-500 uppercase tracking-wide">Signed in as</p>
            <h2 class="text-2xl font-bold text-indigo-900 mt-1">
                {{ $staff?->fullName() ?? $user->username }}
            </h2>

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

            <div class="mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('password.change') }}"
                    class="inline-block px-5 py-2.5 rounded-lg border border-indigo-900 text-indigo-900 text-sm font-medium hover:bg-indigo-50">
                    Change password
                </a>
            </div>
        </div>

        <p class="mt-6 text-xs text-gray-400">
            The HR modules are being rebuilt onto the production database. This landing confirms your sign-in.
        </p>
    </main>
</body>

</html>
