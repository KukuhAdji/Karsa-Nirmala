<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="theme-color" content="#09100E">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Karsa Nirmala'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Inter:wght@300;400;500;600;700&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,600;1,6..72,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body class="bg-[#09100E] text-[#EEF5F1] antialiased">
    <a href="#mainContent" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-[#8CFC6F] focus:px-5 focus:py-3 focus:font-semibold focus:text-[#0C5F00]">
        Lewati ke konten utama
    </a>

    <x-neural-canvas />

    <div class="kn-content-layer min-h-screen w-full overflow-x-hidden">
        <div class="mx-auto flex w-full max-w-[1440px] flex-col px-0 py-0 lg:px-6 lg:py-4">

            {{-- Slide-out Sidebar Sheet --}}
            <div
                id="mobileSidebar"
                role="dialog"
                aria-label="Menu navigasi Karsa Nirmala"
                aria-hidden="true"
                class="fixed inset-y-0 left-0 z-50 w-full max-w-xs -translate-x-full transform overflow-y-auto p-2 transition-transform duration-300 ease-out"
            >
                <x-sidebar />
            </div>

            {{-- Backdrop --}}
            <div
                id="sidebarBackdrop"
                class="pointer-events-none fixed inset-0 z-40 bg-black/70 opacity-0 transition-opacity duration-300 ease-out"
            ></div>

            {{-- Main Content Shell --}}
            <div class="flex flex-1 flex-col">
                <x-navbar />

                <main id="mainContent" class="animate-page-enter min-h-[calc(100vh-5.5rem)] px-4 pb-20 pt-4 sm:px-6 lg:px-8 lg:pt-6">
                    @isset($slot)
                        {{ $slot }}
                    @endisset

                    @yield('content')
                </main>
            </div>

        </div>
    </div>

    @stack('scripts')
</body>
</html>
