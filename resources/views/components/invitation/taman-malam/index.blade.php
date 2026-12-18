@props(['inv', 'ctx'])
{{-- Template: Taman Malam — Midnight indigo celestial sky, crescent moon, astrolabe ring & twinkling stars --}}
@php
    $starDiv = '<div class="tm-divider" aria-hidden="true"><svg viewBox="0 0 240 28"><line x1="12" y1="14" x2="94" y2="14" stroke="#e6c47e" stroke-opacity=".35" stroke-width="1"/><line x1="146" y1="14" x2="228" y2="14" stroke="#e6c47e" stroke-opacity=".35" stroke-width="1"/><path d="M120 3 L122.5 11.5 L131 14 L122.5 16.5 L120 25 L117.5 16.5 L109 14 L117.5 11.5 Z" fill="#f3dca4"/><circle cx="102" cy="14" r="1.5" fill="#e6c47e"/><circle cx="138" cy="14" r="1.5" fill="#e6c47e"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Written in the Stars' : 'Starlight Invitation' }}">
    <span class="tm-nebula" aria-hidden="true"></span>
    <span class="tm-orbit" aria-hidden="true" data-orbit>
        <svg viewBox="0 0 360 360">
            <circle cx="180" cy="180" r="162" fill="none" stroke="#e6c47e" stroke-width=".9" stroke-opacity=".32" stroke-dasharray="3 6"/>
            <circle cx="180" cy="180" r="136" fill="none" stroke="#e6c47e" stroke-width=".7" stroke-opacity=".22"/>
            <circle cx="180" cy="18" r="3" fill="#f6e3b0"/>
            <circle cx="342" cy="180" r="2.2" fill="#e6c47e"/>
            <circle cx="180" cy="342" r="2.5" fill="#f6e3b0"/>
            <circle cx="18" cy="180" r="2" fill="#e6c47e"/>
        </svg>
    </span>
    <span class="tm-stars" aria-hidden="true">
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <g fill="#f7e5b6">
                <path data-twinkle d="M62 110 l2 7 l7 2 l-7 2 l-2 7 l-2-7 l-7-2 l7-2 z"/>
                <path data-twinkle d="M356 146 l1.8 6 l6 1.8 l-6 1.8 l-1.8 6 l-1.8-6 l-6-1.8 l6-1.8 z"/>
                <path data-twinkle d="M342 548 l2 7 l7 2 l-7 2 l-2 7 l-2-7 l-7-2 l7-2 z"/>
                <path data-twinkle d="M74 606 l1.5 5 l5 1.5 l-5 1.5 l-1.5 5 l-1.5-5 l-5-1.5 l5-1.5 z"/>
                <circle data-twinkle cx="122" cy="76" r="1.8" opacity=".8"/>
                <circle data-twinkle cx="298" cy="92" r="1.5" opacity=".7"/>
                <circle data-twinkle cx="48" cy="340" r="1.6" opacity=".6"/>
                <circle data-twinkle cx="378" cy="390" r="2" opacity=".75"/>
                <circle data-twinkle cx="148" cy="660" r="1.4" opacity=".6"/>
                <circle data-twinkle cx="290" cy="642" r="1.8" opacity=".7"/>
            </g>
        </svg>
    </span>
    <span class="tm-moon" aria-hidden="true" data-moon>
        <svg viewBox="0 0 72 72">
            <path d="M44 12 A24 24 0 1 0 60 48 A19 19 0 1 1 44 12 Z" fill="#f6e1aa"/>
            <path d="M52 18 l1.4 4.2 l4.2 1.4 l-4.2 1.4 l-1.4 4.2 l-1.4-4.2 l-4.2-1.4 l4.2-1.4 z" fill="#fff4d1"/>
        </svg>
    </span>
</x-inv.cover>

<main id="main" tabindex="-1" class="tm-main">
    <x-inv.quote :inv="$inv" />
    {!! $starDiv !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt tm-starfield" heading="Bride & Groom" />
    <x-inv.countdown :inv="$inv" />
    {!! $starDiv !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt tm-starfield" />
    <x-inv.gallery :inv="$inv" />
    {!! $starDiv !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt tm-starfield" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt tm-starfield" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
