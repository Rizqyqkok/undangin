@props(['inv', 'ctx'])
{{-- Template: Pesisir Bali — Uluwatu coastal azure, tropical frangipani blossoms & sunlit horizon waves --}}
@php
    $kamboja = '<svg viewBox="0 0 120 120" aria-hidden="true"><g transform="translate(60 60)"><g fill="#ffffff" stroke="#1e5f7a" stroke-opacity=".22" stroke-width="1"><ellipse cx="0" cy="-26" rx="14" ry="24"/><ellipse cx="0" cy="-26" rx="14" ry="24" transform="rotate(72)"/><ellipse cx="0" cy="-26" rx="14" ry="24" transform="rotate(144)"/><ellipse cx="0" cy="-26" rx="14" ry="24" transform="rotate(216)"/><ellipse cx="0" cy="-26" rx="14" ry="24" transform="rotate(288)"/></g><circle r="11" fill="#f3c769" opacity=".9"/><circle r="5" fill="#d99a36" opacity=".65"/></g></svg>';
    $waveDiv = '<div class="pb-wave" aria-hidden="true"><svg viewBox="0 0 480 34" preserveAspectRatio="none"><path d="M0 18 Q60 4 120 18 T240 18 T360 18 T480 18" fill="none" stroke="#1e5f7a" stroke-opacity=".26" stroke-width="1.3"/><path d="M0 24 Q60 10 120 24 T240 24 T360 24 T480 24" fill="none" stroke="#c49a6c" stroke-opacity=".42" stroke-width="1"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'By the Ocean · Bali' : 'Coastal Celebration' }}">
    <span class="pb-window" aria-hidden="true"></span>
    <span class="pb-horizon" aria-hidden="true" data-wave>
        <svg viewBox="0 0 480 120" preserveAspectRatio="none">
            <path d="M0 44 Q80 14 160 44 T320 44 T480 44 V120 H0 Z" fill="#1e5f7a" fill-opacity=".09"/>
            <path d="M0 68 Q90 36 180 68 T360 68 T480 68 V120 H0 Z" fill="#1e5f7a" fill-opacity=".14"/>
        </svg>
    </span>
    <span class="pb-flower pb-flower--tl" data-drift>{!! $kamboja !!}</span>
    <span class="pb-flower pb-flower--br" data-drift>{!! $kamboja !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="pb-main">
    <x-inv.quote :inv="$inv" />
    {!! $waveDiv !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt pb-sea" heading="Bride & Groom" />
    <x-inv.countdown :inv="$inv" />
    {!! $waveDiv !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt pb-sea" />
    <x-inv.gallery :inv="$inv" />
    {!! $waveDiv !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt pb-sea" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt pb-sea" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
