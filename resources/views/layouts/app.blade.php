<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#FAF7F2">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased selection:bg-wine/15 selection:text-wine">
    @include('layouts.navigation')

    @isset($header)
        <header class="border-b border-ink/[0.07] bg-white/80">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">{{ $header }}</div>
        </header>
    @endisset

    <main class="flex-1">{{ $slot }}</main>

    {{-- Lightweight Toasts --}}
    <div x-data="{ items: [] }"
         @toast.window="const id = Date.now(); items.push({ id, text: $event.detail?.message ?? $event.detail }); setTimeout(() => items = items.filter(i => i.id !== id), 2600)"
         class="pointer-events-none fixed inset-x-0 bottom-5 z-50 flex flex-col items-center gap-2 px-4 pb-[env(safe-area-inset-bottom)]" aria-live="polite">
        <template x-for="item in items" :key="item.id">
            <div class="pointer-events-auto inline-flex items-center gap-2 rounded-full bg-ink px-4 py-2.5 text-xs font-medium tracking-wide text-paper shadow-lg ring-1 ring-white/10" x-text="item.text"></div>
        </template>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
