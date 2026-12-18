@props(['inv', 'ctx'])
{{-- Template: Senja Terracotta — Boho sunset arch, warm clay tones & feathery pampas --}}
@php
    $pampas = '<svg viewBox="0 0 140 220" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-linecap="round"><path d="M22 215 Q42 130 98 20" stroke-width="1.6"/><path d="M52 132 Q32 110 26 92 M60 112 Q84 98 100 94 M68 92 Q48 74 44 58 M76 74 Q98 64 114 62 M84 56 Q68 42 66 28 M92 40 Q108 34 120 34" stroke-width="1.2" opacity=".7"/></g><g fill="currentColor" opacity=".32"><ellipse cx="64" cy="96" rx="18" ry="8" transform="rotate(-38 64 96)"/><ellipse cx="82" cy="64" rx="20" ry="9" transform="rotate(-32 82 64)"/><ellipse cx="98" cy="36" rx="16" ry="7" transform="rotate(-26 98 36)"/></g></svg>';
    $sunDiv = '<div class="st-divider" aria-hidden="true"><svg viewBox="0 0 220 34"><line x1="12" y1="26" x2="82" y2="26" stroke="#b8563a" stroke-opacity=".35" stroke-width="1"/><line x1="138" y1="26" x2="208" y2="26" stroke="#b8563a" stroke-opacity=".35" stroke-width="1"/><path d="M90 26 A20 20 0 0 1 130 26" fill="#d98967" fill-opacity=".35" stroke="#b8563a" stroke-width="1.1"/><g stroke="#b8563a" stroke-width="1" stroke-linecap="round" opacity=".7"><line x1="110" y1="2" x2="110" y2="6"/><line x1="94" y1="8" x2="97" y2="11"/><line x1="126" y1="8" x2="123" y2="11"/></g></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Forever Begins at Sunset' : 'Warm Invitation' }}">
    <span class="st-sun" aria-hidden="true" data-sun></span>
    <span class="st-arch-shape" aria-hidden="true"></span>
    <span class="st-pampas st-pampas--l" data-breeze>{!! $pampas !!}</span>
    <span class="st-pampas st-pampas--r" data-breeze>{!! $pampas !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="st-main">
    <x-inv.quote :inv="$inv" />
    {!! $sunDiv !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt st-clay" heading="Mempelai" />
    <x-inv.countdown :inv="$inv" />
    {!! $sunDiv !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt st-clay" />
    <x-inv.gallery :inv="$inv" />
    {!! $sunDiv !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt st-clay" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt st-clay" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
