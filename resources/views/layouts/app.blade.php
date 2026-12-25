<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'AMS' }}</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-slate-100">

        @include('layouts.sidebar')

        <div class="flex-1 min-w-0 flex flex-col transition-all duration-300"
             :class="sidebarOpen ? 'lg:ml-72' : 'ml-0'">
            @include('layouts.topbar')

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>
        </div>
    </div>
</body>
</html>