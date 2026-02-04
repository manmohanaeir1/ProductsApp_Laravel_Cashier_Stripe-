<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-zinc-900 antialiased">
        <header class="sticky top-0 z-50 border-b border-zinc-200/80 bg-white/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-sm font-semibold tracking-tight">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-zinc-900 text-white">
                        {{ strtoupper(substr(config('app.name', 'L'), 0, 1)) }}
                    </span>
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>

                <nav class="flex items-center gap-2 text-sm">
                    <a
                        href="{{ route('pricing') }}"
                        class="rounded-full px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900"
                    >
                        Pricing
                    </a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-12">
            @yield('content')
        </main>
    </body>
</html>
