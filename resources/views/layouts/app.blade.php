<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    {{-- <title>University Admin Portal - Staff Dashboard</title> --}}
    <title>@yield('title', 'HRMS')</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap"
        rel="stylesheet">

    @include('partials.scripts')
    @include('partials.styles')
</head>

<body
    class="bg-background dark:bg-inverse-surface text-on-surface dark:text-inverse-on-surface font-body-md overflow-x-hidden">
    @include('partials.topnav')

    <div id="sidebarBackdrop" class="sidebar-backdrop hidden md:hidden"></div>
    <div class="flex flex-col md:flex-row">
        @include('partials.sidenav')

        @yield('content')
    </div>

    @include('partials.mobilebottomnav')
    @include('partials.footer')

</body>

</html>
