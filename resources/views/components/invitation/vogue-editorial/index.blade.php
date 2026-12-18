@props(['inv', 'ctx'])
{{-- Template: Vogue Editorial — High-fashion editorial spread, Didone serif, sharp hairline grid & burgundy accent --}}
@php
    $first = $inv->firstEvent();
    $issueYear = $first ? $first['start']->format('Y') : now()->format('Y');
    $rule = '<div class="ve-rule" aria-hidden="true"><span></span><b>&diams;</b><span></span></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'The Wedding Issue · No. 01' : 'Special Edition · '.$issueYear }}">
    <div class="ve-masthead" aria-hidden="true" data-rule>
        <span>VOL. I</span>
        <span>EDITION {{ $issueYear }}</span>
        <span>JAKARTA</span>
    </div>
    <span class="ve-grid-frame" aria-hidden="true"></span>
    <span class="ve-bar ve-bar--top" aria-hidden="true" data-rule></span>
    <span class="ve-bar ve-bar--bot" aria-hidden="true" data-rule></span>
</x-inv.cover>

<main id="main" tabindex="-1" class="ve-main">
    <x-inv.quote :inv="$inv" />
    {!! $rule !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt" heading="The Couple" />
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
