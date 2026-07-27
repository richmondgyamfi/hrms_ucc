<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'UCC HR')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
</head>

@php($me = auth()->user())

<body class="bg-gray-100 min-h-screen text-gray-800">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden md:flex md:flex-col w-64 bg-indigo-900 text-white shrink-0">
            <div class="px-6 py-5 border-b border-white/10">
                <p class="font-bold leading-tight">University of Cape Coast</p>
                <p class="text-xs text-white/60">Human Resource</p>
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1 text-sm">
                @php($nav = fn ($route, $active) => 'flex items-center gap-3 px-3 py-2 rounded-lg '.($active ? 'bg-white/15 font-medium' : 'hover:bg-white/10'))
                <a href="{{ route('legacy.home') }}" class="{{ $nav('legacy.home', request()->routeIs('legacy.home')) }}">
                    <span class="material-symbols-outlined text-[20px]">home</span> Home
                </a>
                <a href="{{ route('legacy.profile') }}"
                    class="{{ $nav('legacy.profile', request()->routeIs('legacy.profile')) }}">
                    <span class="material-symbols-outlined text-[20px]">badge</span> My Profile
                </a>
                @if ($me->isHrStaff())
                    <a href="{{ route('legacy.staff.index') }}"
                        class="{{ $nav('legacy.staff.index', request()->routeIs('legacy.staff.*')) }}">
                        <span class="material-symbols-outlined text-[20px]">groups</span> Staff Directory
                    </a>
                @endif
            </nav>
            <div class="px-3 py-4 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="w-full flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-white/10 text-sm">
                        <span class="material-symbols-outlined text-[20px]">logout</span> Sign out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-gray-200">
                <div class="px-6 py-4 flex items-center justify-between">
                    <h1 class="text-lg font-semibold text-indigo-900">@yield('heading', 'UCC HR')</h1>
                    <div class="text-right">
                        <p class="text-sm font-medium">{{ $me->staff?->fullName() ?? $me->username }}</p>
                        <p class="text-xs text-gray-500">Staff No. {{ $me->staff_no }}</p>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>
