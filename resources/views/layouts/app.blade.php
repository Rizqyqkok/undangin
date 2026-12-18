<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('head')
</head>
<body class="min-h-screen bg-stone-50 font-sans text-stone-800 antialiased">
    @include('layouts.navigation')

    @isset($header)
        <header class="border-b border-stone-200 bg-white">
            <div class="mx-auto max-w-7xl px-4 py-5 sm:px-6 lg:px-8">{{ $header }}</div>
        </header>
    @endisset

    <main>{{ $slot }}</main>

    {{-- Toasts --}}
    <div x-data="{ items: [] }"
         @toast.window="const id = Date.now(); items.push({ id, text: $event.detail?.message ?? $event.detail }); setTimeout(() => items = items.filter(i => i.id !== id), 2600)"
         class="pointer-events-none fixed inset-x-0 bottom-4 z-50 flex flex-col items-center gap-2 px-4" aria-live="polite">
        <template x-for="item in items" :key="item.id">
            <div class="pointer-events-auto rounded-full bg-stone-900 px-4 py-2 text-sm text-white shadow-lg" x-text="item.text"></div>
        </template>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
