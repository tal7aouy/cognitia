<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? config('app.name', 'Cognitia') }} — Cognitia</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700|jetbrains-mono:400,500&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-full bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none" aria-hidden="true">
        <div class="absolute -top-32 left-1/4 h-96 w-96 rounded-full bg-violet-600/20 blur-3xl"></div>
        <div class="absolute top-1/3 right-0 h-80 w-80 rounded-full bg-cyan-500/10 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-fuchsia-600/10 blur-3xl"></div>
    </div>

    <div class="min-h-screen flex">
        @include('layouts.cognitia-sidebar')

        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-20 border-b border-white/5 bg-slate-950/70 backdrop-blur-xl">
                <div class="flex items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                    <div>
                        @if (isset($title))
                            <h1 class="text-lg font-semibold tracking-tight text-white">{{ $title }}</h1>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline text-sm text-slate-400">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-sm text-slate-400 hover:text-white transition">Sign out</button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-6">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    @include('layouts.cognitia-mobile-nav')

    @livewireScripts
</body>
</html>
