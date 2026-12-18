@props(['inv', 'ctx'])
{{-- Template: Minimalis — Serene Kinfolk monochrome gallery editorial. Ideal for weddings and intimate events. --}}
@php
    $rule = '<div class="mn-divider" aria-hidden="true"><span></span><i></i><span></span></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Save the Date' : 'You Are Invited' }}">
    <span class="mn-frame" aria-hidden="true"></span>
    <span class="mn-ticks" aria-hidden="true">
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <path d="M18 36 H36 V18 M402 36 H384 V18 M18 704 H36 V722 M402 704 H384 V722" fill="none" stroke="currentColor" stroke-width="1" opacity=".35"/>
        </svg>
    </span>
    <span class="mn-line mn-line--t" aria-hidden="true" data-line></span>
    <span class="mn-line mn-line--b" aria-hidden="true" data-line></span>
</x-inv.cover>

<main id="main" tabindex="-1" class="mn-main">
    <x-inv.quote :inv="$inv" />
    {!! $rule !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt" heading="{{ $inv->isWedding() ? 'Mempelai' : 'Acara' }}" />
    <x-inv.events :inv="$inv" :ctx="$ctx" />
    {!! $rule !!}
    <x-inv.countdown :inv="$inv" class="inv-section--alt" />
    <x-inv.gallery :inv="$inv" />
    {!! $rule !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    {!! $rule !!}
    <x-inv.envelope :inv="$inv" class="inv-section--alt" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
