@props(['inv', 'ctx'])
{{-- Template: Lavender Mist — Provence dreamy wisteria lilac, delicate lavender sprigs & soft halo --}}
@php
    $lavender = '<svg viewBox="0 0 140 220" aria-hidden="true"><g fill="none" stroke="#6c5188" stroke-width="1.2" stroke-linecap="round"><path d="M22 212 Q46 130 98 24"/><path d="M36 168 Q62 128 84 96" opacity=".6"/></g><g fill="#8c6bb0"><ellipse cx="98" cy="24" rx="5" ry="9" transform="rotate(24 98 24)" opacity=".85"/><ellipse cx="84" cy="40" rx="5" ry="9" transform="rotate(-18 84 40)" opacity=".75"/><ellipse cx="96" cy="48" rx="5" ry="9" transform="rotate(34 96 48)" opacity=".8"/><ellipse cx="74" cy="60" rx="5.5" ry="9.5" transform="rotate(-20 74 60)" opacity=".7"/><ellipse cx="88" cy="68" rx="5.5" ry="9.5" transform="rotate(30 88 68)" opacity=".78"/><ellipse cx="64" cy="82" rx="5.5" ry="9.5" transform="rotate(-22 64 82)" opacity=".65"/><ellipse cx="78" cy="90" rx="5.5" ry="9.5" transform="rotate(28 78 90)" opacity=".72"/><ellipse cx="56" cy="106" rx="5" ry="8.5" transform="rotate(-24 56 106)" opacity=".55"/><ellipse cx="70" cy="114" rx="5" ry="8.5" transform="rotate(26 70 114)" opacity=".6"/></g><g fill="#cbb482"><circle cx="106" cy="36" r="2"/><circle cx="66" cy="70" r="1.8"/><circle cx="88" cy="104" r="1.8"/></g></svg>';
    $divider = '<div class="lm-divider" aria-hidden="true"><svg viewBox="0 0 220 26"><line x1="12" y1="13" x2="88" y2="13" stroke="#8c6bb0" stroke-opacity=".32" stroke-width="1"/><line x1="132" y1="13" x2="208" y2="13" stroke="#8c6bb0" stroke-opacity=".32" stroke-width="1"/><circle cx="110" cy="13" r="4.5" fill="#9c7cc0" fill-opacity=".28" stroke="#78569b" stroke-width="1"/><circle cx="98" cy="13" r="2" fill="#cbb482"/><circle cx="122" cy="13" r="2" fill="#cbb482"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'A Provence Love Story' : 'Sweet Invitation' }}">
    <span class="lm-halo" aria-hidden="true"></span>
    <span class="lm-oval" aria-hidden="true"></span>
    <span class="lm-sprig lm-sprig--tl" data-sway>{!! $lavender !!}</span>
    <span class="lm-sprig lm-sprig--br" data-sway>{!! $lavender !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="lm-main">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt lm-mist" heading="Mempelai" />
    <x-inv.countdown :inv="$inv" />
    {!! $divider !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt lm-mist" />
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt lm-mist" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt lm-mist" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
