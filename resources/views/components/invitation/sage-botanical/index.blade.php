@props(['inv', 'ctx'])
{{-- Template: Sage Botanical — Organic eucalyptus sprigs, warm linen grain & brass hairline arch --}}
@php
    $branch = '<svg viewBox="0 0 180 220" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"><path d="M18 205 C42 152 74 96 146 26"/><path d="M62 130 C44 114 34 94 36 74" opacity=".75"/><path d="M98 82 C118 76 142 78 162 90" opacity=".75"/></g><g fill="currentColor"><ellipse cx="38" cy="166" rx="18" ry="9" transform="rotate(-38 38 166)" opacity=".28"/><ellipse cx="68" cy="156" rx="19" ry="9" transform="rotate(14 68 156)" opacity=".4"/><ellipse cx="52" cy="112" rx="17" ry="8.5" transform="rotate(-55 52 112)" opacity=".35"/><ellipse cx="90" cy="116" rx="20" ry="9.5" transform="rotate(8 90 116)" opacity=".45"/><ellipse cx="88" cy="68" rx="16" ry="8" transform="rotate(-42 88 68)" opacity=".32"/><ellipse cx="126" cy="74" rx="18" ry="8.5" transform="rotate(16 126 74)" opacity=".42"/><ellipse cx="122" cy="36" rx="14" ry="7" transform="rotate(-28 122 36)" opacity=".3"/><ellipse cx="152" cy="24" rx="12" ry="6" transform="rotate(-48 152 24)" opacity=".5"/><circle cx="72" cy="88" r="2.6" fill="#b9985a"/><circle cx="112" cy="54" r="2.2" fill="#b9985a"/><circle cx="48" cy="140" r="2" fill="#b9985a"/></g></svg>';
    $sprig = '<div class="sb-sprig" aria-hidden="true"><svg viewBox="0 0 220 28"><line x1="10" y1="14" x2="86" y2="14" stroke="#6f8775" stroke-opacity=".35" stroke-width="1"/><line x1="134" y1="14" x2="210" y2="14" stroke="#6f8775" stroke-opacity=".35" stroke-width="1"/><path d="M96 14 C104 6 116 6 124 14 C116 22 104 22 96 14 Z" fill="#6f8775" fill-opacity=".22" stroke="#4d6855" stroke-width="1"/><circle cx="110" cy="14" r="2.5" fill="#b9985a"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'The Wedding Celebration' : 'You Are Invited' }}">
    <span class="sb-arch" aria-hidden="true"></span>
    <span class="sb-leaf sb-leaf--tl" data-sway>{!! $branch !!}</span>
    <span class="sb-leaf sb-leaf--br" data-sway>{!! $branch !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="sb-main">
    <x-inv.quote :inv="$inv" />
    {!! $sprig !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt sb-linen" />
    <x-inv.countdown :inv="$inv" />
    {!! $sprig !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt sb-linen" />
    <x-inv.gallery :inv="$inv" />
    {!! $sprig !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt sb-linen" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt sb-linen" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
