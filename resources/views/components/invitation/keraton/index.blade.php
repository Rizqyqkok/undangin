@props(['inv', 'ctx'])
{{-- Template: Keraton — Javanese royal, deep green with gold batik ornaments. --}}
@php
    $kawung = '<svg viewBox="0 0 100 100" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.4"><ellipse cx="50" cy="22" rx="12" ry="20"/><ellipse cx="50" cy="78" rx="12" ry="20"/><ellipse cx="22" cy="50" rx="20" ry="12"/><ellipse cx="78" cy="50" rx="20" ry="12"/><circle cx="50" cy="50" r="5"/></g></svg>';
@endphp
<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Pawiwahan' : 'Undangan' }}">
    <span class="kr-gunungan" aria-hidden="true" data-gunungan>
        <svg viewBox="0 0 120 160"><path d="M60 4 112 120c-14 22-38 36-52 36S22 142 8 120z" fill="none" stroke="currentColor" stroke-width="2"/><path d="M60 30 92 112c-9 14-22 22-32 22s-23-8-32-22z" fill="currentColor" opacity=".18"/><path d="M60 40v100M40 90h40M46 70h28M50 110h20" stroke="currentColor" stroke-width="1.5"/></svg>
    </span>
    <span class="kr-kawung kr-kawung--l" data-spin>{!! $kawung !!}</span>
    <span class="kr-kawung kr-kawung--r" data-spin>{!! $kawung !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="kr-main">
    <x-inv.quote :inv="$inv" />
    <div class="kr-band" aria-hidden="true"></div>
    <x-inv.couple :inv="$inv" />
    <x-inv.countdown :inv="$inv" class="inv-section--alt" />
    <x-inv.events :inv="$inv" :ctx="$ctx" />
    <div class="kr-band" aria-hidden="true"></div>
    <x-inv.gallery :inv="$inv" class="inv-section--alt" />
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    <x-inv.envelope :inv="$inv" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
