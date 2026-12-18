@php
    /** @var \App\Models\Invitation $inv */
    $mode = $ctx['mode'];
    $component = $inv->template->component;
@endphp
<!DOCTYPE html>
<html lang="id" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>{{ $ctx['og']['title'] }}</title>
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="description" content="{{ $ctx['og']['description'] }}">
    <meta name="theme-color" content="{{ $ctx['theme_color'] ?? '#ffffff' }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta property="og:title" content="{{ $ctx['og']['title'] }}">
    <meta property="og:description" content="{{ $ctx['og']['description'] }}">
    @if ($ctx['og']['url'])
        <meta property="og:url" content="{{ $ctx['og']['url'] }}">
        <link rel="canonical" href="{{ $ctx['og']['url'] }}">
    @endif
    @if ($ctx['og']['image'])
        <meta property="og:image" content="{{ $ctx['og']['image'] }}">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
    @else
        <meta name="twitter:card" content="summary">
    @endif
    <meta name="twitter:title" content="{{ $ctx['og']['title'] }}">
    <meta name="twitter:description" content="{{ $ctx['og']['description'] }}">
    <script>document.documentElement.className = document.documentElement.className.replace('no-js', 'js');</script>
    @if (! empty($ctx['preload_image']))
        <link rel="preload" as="image" href="{{ $ctx['preload_image'] }}" fetchpriority="high">
    @endif
    @if (! empty($ctx['fonts_url']))
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="{{ $ctx['fonts_url'] }}">
    @endif
    @vite(['resources/css/invitation.css', 'resources/js/invitation.js'])
    <style>{!! $ctx['theme_css'] !!}</style>
</head>
<body class="t-{{ $component }}" data-template="{{ $component }}" data-mode="{{ $mode }}"
      x-data="invitation({{ \Illuminate\Support\Js::from($ctx['client']) }})"
      :class="{ 'is-locked': locked }">
    @if ($mode === 'sample')
        <div class="inv-banner">Pratinjau template &middot; data contoh</div>
    @elseif ($mode === 'preview')
        <div class="inv-banner">Mode pratinjau &middot; {{ $inv->isPublished() ? 'Sudah dipublikasikan' : 'Draf' }}</div>
    @endif

    <div class="inv-app" :class="{ 'is-open': opened }">
        <x-dynamic-component :component="$inv->template->bladeComponent()" :inv="$inv" :ctx="$ctx" />
    </div>
</body>
</html>
