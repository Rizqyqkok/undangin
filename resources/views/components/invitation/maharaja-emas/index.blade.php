@props(['inv', 'ctx'])
{{-- Template: Maharaja Emas (ULTRA-PREMIUM) — Royal obsidian & 24K liquid gold foil filigree --}}
@php
    $crest = '<svg class="me-crest-svg" viewBox="0 0 180 68" aria-hidden="true"><defs><linearGradient id="me-g1" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#9e7424"/><stop offset="30%" stop-color="#f8e3a1"/><stop offset="50%" stop-color="#fff4cc"/><stop offset="70%" stop-color="#d6aa46"/><stop offset="100%" stop-color="#9e7424"/></linearGradient></defs><g fill="none" stroke="url(#me-g1)" stroke-width="1.3" stroke-linecap="round"><path d="M12 46 Q48 46 66 28 Q78 16 90 8 Q102 16 114 28 Q132 46 168 46"/><path d="M28 52 Q58 52 74 36 Q82 28 90 20 Q98 28 106 36 Q122 52 152 52" opacity=".7"/><path d="M90 8 L96 20 L90 32 L84 20 Z" fill="url(#me-g1)" fill-opacity=".25"/><circle cx="90" cy="46" r="3" fill="url(#me-g1)"/><circle cx="72" cy="46" r="1.6" fill="url(#me-g1)"/><circle cx="108" cy="46" r="1.6" fill="url(#me-g1)"/><path d="M44 46 C48 36 58 34 62 42 M136 46 C132 36 122 34 118 42" opacity=".8"/><path d="M68 58 Q90 66 112 58" opacity=".6"/></g></svg>';
    $divider = '<div class="me-divider" aria-hidden="true"><svg viewBox="0 0 260 28"><defs><linearGradient id="me-div-g" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#d4af37" stop-opacity="0"/><stop offset="25%" stop-color="#d4af37"/><stop offset="50%" stop-color="#fff0b8"/><stop offset="75%" stop-color="#d4af37"/><stop offset="100%" stop-color="#d4af37" stop-opacity="0"/></linearGradient></defs><line x1="8" y1="14" x2="106" y2="14" stroke="url(#me-div-g)" stroke-width="1"/><line x1="154" y1="14" x2="252" y2="14" stroke="url(#me-div-g)" stroke-width="1"/><path d="M130 4 L140 14 L130 24 L120 14 Z" fill="none" stroke="#ebd081" stroke-width="1.2"/><path d="M130 9 L135 14 L130 19 L125 14 Z" fill="#ebd081"/><circle cx="112" cy="14" r="2" fill="#d4af37"/><circle cx="148" cy="14" r="2" fill="#d4af37"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Royal Wedding Invitation' : 'Exclusive Invitation' }}">
    <span class="me-glow" aria-hidden="true"></span>
    <span class="me-arch" aria-hidden="true" data-arch>
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <defs>
                <linearGradient id="me-arch-g" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#f8e3a1"/>
                    <stop offset="50%" stop-color="#c99a3a"/>
                    <stop offset="100%" stop-color="#f8e3a1"/>
                </linearGradient>
            </defs>
            <path d="M22 720 V210 C22 92 108 26 210 26 C312 26 398 92 398 210 V720 Z" fill="none" stroke="url(#me-arch-g)" stroke-width="1.6" opacity=".72"/>
            <path d="M34 708 V215 C34 106 114 40 210 40 C306 40 386 106 386 215 V708 Z" fill="none" stroke="url(#me-arch-g)" stroke-width=".9" stroke-dasharray="3 5" opacity=".48"/>
            <path d="M22 688 L46 688 M374 688 L398 688" stroke="url(#me-arch-g)" stroke-width="1" opacity=".5"/>
        </svg>
    </span>
    <span class="me-sparkles" aria-hidden="true">
        <i class="me-dot me-dot--1" data-sparkle></i>
        <i class="me-dot me-dot--2" data-sparkle></i>
        <i class="me-dot me-dot--3" data-sparkle></i>
        <i class="me-dot me-dot--4" data-sparkle></i>
        <i class="me-dot me-dot--5" data-sparkle></i>
        <i class="me-dot me-dot--6" data-sparkle></i>
    </span>
    <span class="me-crest" data-crest>{!! $crest !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="me-main">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt me-damask" />
    {!! $divider !!}
    <x-inv.countdown :inv="$inv" />
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt me-damask" />
    {!! $divider !!}
    <x-inv.gallery :inv="$inv" />
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    {!! $divider !!}
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt me-damask" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
