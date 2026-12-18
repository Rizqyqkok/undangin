@props(['inv', 'ctx'])
{{-- Template: Sakura Bloom — soft blush florals. Self-contained folder: index.blade.php, theme.css, animations.js, manifest.json, thumbnail.svg --}}
@php
    $petal = '<svg class="sk-petal-svg" viewBox="0 0 120 120" aria-hidden="true"><g fill="currentColor"><path d="M60 8c10 18 10 34 0 46C50 42 50 26 60 8z"/><path d="M112 60c-18 10-34 10-46 0 12-10 28-10 46 0z" opacity=".8"/><path d="M60 112c-10-18-10-34 0-46 10 12 10 28 0 46z" opacity=".9"/><path d="M8 60c18-10 34-10 46 0-12 10-28 10-46 0z" opacity=".7"/></g><circle cx="60" cy="60" r="7" fill="#f6d38b"/></svg>';
@endphp
<x-inv.cover :inv="$inv" :ctx="$ctx">
    <span class="sk-corner sk-corner--tl" data-float>{!! $petal !!}</span>
    <span class="sk-corner sk-corner--br" data-float>{!! $petal !!}</span>
    <span class="sk-ring" aria-hidden="true"></span>
</x-inv.cover>

<main id="main" tabindex="-1">
    <x-inv.quote :inv="$inv" />
    <x-inv.couple :inv="$inv" class="inv-section--alt sk-floral" />
    <x-inv.countdown :inv="$inv" />
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    <x-inv.gallery :inv="$inv" />
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
