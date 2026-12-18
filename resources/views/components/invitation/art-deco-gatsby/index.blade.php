@props(['inv', 'ctx'])
{{-- Template: Art Deco Gatsby — Peacock midnight-teal, brushed champagne brass sunbursts & stepped geometric framing --}}
@php
    $decoDiv = '<div class="ad-divider" aria-hidden="true"><svg viewBox="0 0 260 30"><line x1="8" y1="15" x2="96" y2="15" stroke="#ddb665" stroke-opacity=".5" stroke-width="1"/><line x1="164" y1="15" x2="252" y2="15" stroke="#ddb665" stroke-opacity=".5" stroke-width="1"/><g fill="none" stroke="#ddb665" stroke-width="1.1"><polygon points="130,3 144,15 130,27 116,15"/><polygon points="130,8 138,15 130,22 122,15" fill="#ddb665" fill-opacity=".28"/><path d="M102 15 L112 7 M102 15 L112 23 M158 15 L148 7 M158 15 L148 23"/></g></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'A Grand Celebration' : 'Gala Invitation' }}">
    <span class="ad-frame" aria-hidden="true" data-frame>
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <path d="M46 18 H374 L402 46 V694 L374 722 H46 L18 694 V46 Z" fill="none" stroke="#ddb665" stroke-width="1.5" opacity=".78"/>
            <path d="M54 28 H366 L392 54 V686 L366 712 H54 L28 686 V54 Z" fill="none" stroke="#ddb665" stroke-width=".85" opacity=".45"/>
            {{-- Stepped Art Deco corners --}}
            <path d="M18 82 H44 V44 H82 M402 82 H376 V44 H338 M18 658 H44 V696 H82 M402 658 H376 V696 H338" fill="none" stroke="#f5dfa0" stroke-width="1.2" opacity=".75"/>
        </svg>
    </span>
    <span class="ad-sunburst" aria-hidden="true" data-fan>
        <svg viewBox="0 0 220 96">
            <g fill="none" stroke="#ddb665" stroke-width="1.15" opacity=".88">
                <path d="M110 86 L18 32 M110 86 L38 18 M110 86 L62 10 M110 86 L86 5 M110 86 L110 3 M110 86 L134 5 M110 86 L158 10 M110 86 L182 18 M110 86 L202 32"/>
                <path d="M36 86 A74 74 0 0 1 184 86" stroke-width="1.4"/>
                <path d="M56 86 A54 54 0 0 1 164 86" opacity=".7"/>
                <path d="M78 86 A32 32 0 0 1 142 86" fill="#ddb665" fill-opacity=".18"/>
                <line x1="20" y1="86" x2="200" y2="86" stroke-width="1.3"/>
            </g>
        </svg>
    </span>
</x-inv.cover>

<main id="main" tabindex="-1" class="ad-main">
    <x-inv.quote :inv="$inv" />
    {!! $decoDiv !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt ad-fan-bg" heading="The Couple" />
    <x-inv.countdown :inv="$inv" />
    {!! $decoDiv !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt ad-fan-bg" />
    <x-inv.gallery :inv="$inv" />
    {!! $decoDiv !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt ad-fan-bg" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    {!! $decoDiv !!}
    <x-inv.envelope :inv="$inv" class="inv-section--alt ad-fan-bg" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
