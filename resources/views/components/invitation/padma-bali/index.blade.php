@props(['inv', 'ctx'])
{{-- Template: Padma Ubud — Balinese sacred lotus mandala, warm sandstone & temple bronze-gold --}}
@php
    $lotus = '<svg viewBox="0 0 180 96" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.3"><path d="M90 12 C104 34 104 60 90 78 C76 60 76 34 90 12 Z" fill="currentColor" fill-opacity=".18"/><path d="M90 78 C64 68 48 46 50 22 C70 32 84 52 90 78 Z" fill="currentColor" fill-opacity=".12"/><path d="M90 78 C116 68 132 46 130 22 C110 32 96 52 90 78 Z" fill="currentColor" fill-opacity=".12"/><path d="M90 78 C52 78 24 62 16 40 C42 44 68 58 90 78 Z"/><path d="M90 78 C128 78 156 62 164 40 C138 44 112 58 90 78 Z"/><path d="M34 86 Q90 94 146 86" opacity=".65"/><circle cx="90" cy="48" r="4" fill="#b87c2a" stroke="none"/></g></svg>';
    $divider = '<div class="pu-divider" aria-hidden="true"><svg viewBox="0 0 240 28"><line x1="8" y1="14" x2="90" y2="14" stroke="#b87c2a" stroke-opacity=".45" stroke-width="1"/><line x1="150" y1="14" x2="232" y2="14" stroke="#b87c2a" stroke-opacity=".45" stroke-width="1"/><path d="M120 4 C126 11 126 19 120 24 C114 19 114 11 120 4 Z" fill="#b87c2a" fill-opacity=".28" stroke="#9c4a2d" stroke-width="1"/><path d="M120 24 C108 21 100 15 98 9 C108 11 115 16 120 24 Z" fill="none" stroke="#b87c2a" stroke-width="1"/><path d="M120 24 C132 21 140 15 142 9 C132 11 125 16 120 24 Z" fill="none" stroke="#b87c2a" stroke-width="1"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Om Swastyastu · Pawiwahan' : 'Om Swastyastu' }}">
    <span class="pu-gate" aria-hidden="true">
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <rect x="18" y="18" width="384" height="704" rx="8" fill="none" stroke="#b87c2a" stroke-width="1.4" opacity=".65"/>
            <path d="M18 74 H54 V18 M402 74 H366 V18 M18 666 H54 V722 M402 666 H366 V722" fill="none" stroke="#9c4a2d" stroke-width="1.3" opacity=".55"/>
            <rect x="28" y="28" width="364" height="684" rx="4" fill="none" stroke="#b87c2a" stroke-width=".75" opacity=".4"/>
        </svg>
    </span>
    <span class="pu-mandala" aria-hidden="true" data-mandala>
        <svg viewBox="0 0 240 240">
            <circle cx="120" cy="120" r="108" fill="none" stroke="#b87c2a" stroke-opacity=".22" stroke-width="1" stroke-dasharray="4 6"/>
            <circle cx="120" cy="120" r="88" fill="none" stroke="#9c4a2d" stroke-opacity=".18" stroke-width=".9"/>
        </svg>
    </span>
    <span class="pu-lotus" data-lotus>{!! $lotus !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="pu-main">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt pu-carved" heading="Om Swastyastu" />
    <x-inv.countdown :inv="$inv" />
    {!! $divider !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt pu-carved" />
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt pu-carved" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt pu-carved" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
