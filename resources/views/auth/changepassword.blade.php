<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Change Password — UCC HR</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center py-10">
    <div class="w-full max-w-md px-6">
        <div class="bg-white rounded-xl border border-gray-200 p-8">
            <h1 class="text-xl font-bold text-indigo-900">Change your password</h1>

            @if ($forced)
                <div class="mt-4 p-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
                    Your account is using an old, insecure password. Please set a new one to continue.
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 p-4 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.change.update') }}" class="mt-6 space-y-5">
                @csrf

                @unless ($forced)
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Current
                            password</label>
                        <input type="password" name="current_password" id="current_password" required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 outline-none" />
                    </div>
                @endunless

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">New password</label>
                    <input type="password" name="password" id="password" required autofocus
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 outline-none" />
                    <p class="mt-1 text-xs text-gray-500">At least 8 characters, with letters and numbers.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Confirm new
                        password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 outline-none" />
                </div>

                <div class="flex items-center justify-end pt-2">
                    @unless ($forced)
                        <a href="{{ route('legacy.home') }}" class="mr-auto text-sm text-gray-500 hover:underline">Cancel</a>
                    @endunless
                    <button type="submit"
                        class="px-6 py-2.5 rounded-lg bg-indigo-900 text-white text-sm font-medium hover:opacity-90">
                        Update password
                    </button>
                </div>
            </form>

            {{-- Sign-out is its own form so it is never nested inside the change-password form. --}}
            @if ($forced)
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="text-sm text-gray-500 hover:underline">Sign out instead</button>
                </form>
            @endif
        </div>
    </div>
</body>

</html>
