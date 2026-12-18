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
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased selection:bg-wine/15 selection:text-wine">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-10 sm:px-6">
        <a href="{{ route('home') }}" class="group mb-7 flex items-center gap-2.5 text-ink">
            <x-application-logo class="h-10 w-10 transition duration-200 group-hover:scale-[1.03]" />
            <span class="font-serif text-3xl font-semibold tracking-tight">{{ config('app.name') }}</span>
        </a>

        <div class="card-atelier w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>

        <p class="mt-6 text-center text-xs text-taupe-light">
            <a href="{{ route('templates.index') }}" class="hover:text-ink">&larr; Lihat koleksi template</a>
        </p>
    </div>
    @livewireScripts
</body>
</html>
