@props(['inv', 'ctx'])
{{-- Template: Songket Nusantara — Royal burgundy maroon & woven gold pucuk rebung songket brocade --}}
@php
    $pucuk = '<div class="sm-band" aria-hidden="true"><svg viewBox="0 0 480 28" preserveAspectRatio="none"><defs><pattern id="sm-tri" width="30" height="28" patternUnits="userSpaceOnUse"><path d="M15 2 L28 24 H2 Z" fill="none" stroke="#e5be67" stroke-width="1.1"/><path d="M15 8 L22 22 H8 Z" fill="#e5be67" fill-opacity=".24"/><circle cx="15" cy="18" r="1.6" fill="#f7dfa0"/></pattern></defs><rect width="480" height="28" fill="url(#sm-tri)"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Baralek Gadang' : 'Undangan Adat' }}">
    <span class="sm-frame" aria-hidden="true"></span>
    <span class="sm-gonjong" aria-hidden="true" data-crest>
        <svg viewBox="0 0 200 72">
            <path d="M12 52 C44 52 72 34 100 8 C128 34 156 52 188 52" fill="none" stroke="#e5be67" stroke-width="1.8" stroke-linecap="round"/>
            <path d="M36 58 C64 56 82 40 100 22 C118 40 136 56 164 58" fill="none" stroke="#f7dfa0" stroke-width="1.1" opacity=".8"/>
            <path d="M100 28 L112 44 L100 60 L88 44 Z" fill="#e5be67" fill-opacity=".22" stroke="#e5be67" stroke-width="1.2"/>
            <circle cx="100" cy="44" r="3" fill="#f7dfa0"/>
            <circle cx="62" cy="52" r="2" fill="#e5be67"/>
            <circle cx="138" cy="52" r="2" fill="#e5be67"/>
        </svg>
    </span>
    <span class="sm-cover-border sm-cover-border--t" aria-hidden="true"></span>
    <span class="sm-cover-border sm-cover-border--b" aria-hidden="true"></span>
</x-inv.cover>

<main id="main" tabindex="-1" class="sm-main">
    {!! $pucuk !!}
    <x-inv.quote :inv="$inv" />
    <x-inv.couple :inv="$inv" class="inv-section--alt sm-weave" />
    {!! $pucuk !!}
    <x-inv.countdown :inv="$inv" />
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt sm-weave" />
    {!! $pucuk !!}
    <x-inv.gallery :inv="$inv" />
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt sm-weave" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    {!! $pucuk !!}
    <x-inv.envelope :inv="$inv" class="inv-section--alt sm-weave" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
