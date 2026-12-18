@props(['inv', 'ctx'])
{{-- Template: Sakura Bloom — Porcelain blush, arched rose-gold hairline & cherry blossom boughs --}}
@php
    $bough = '<svg class="sk-petal-svg" viewBox="0 0 180 200" aria-hidden="true"><g fill="none" stroke="#9e6d68" stroke-opacity=".55" stroke-width="1.3" stroke-linecap="round"><path d="M10 188 C42 138 78 96 154 24"/><path d="M58 126 C40 108 32 88 34 68"/><path d="M98 80 C120 74 140 78 158 92"/></g><g fill="currentColor"><g transform="translate(132 42)"><ellipse cx="0" cy="-12" rx="6.5" ry="11" opacity=".88"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(72)" opacity=".82"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(144)" opacity=".88"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(216)" opacity=".78"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(288)" opacity=".85"/><circle r="4.5" fill="#e6b86a"/></g><g transform="translate(76 98) scale(1.18)"><ellipse cx="0" cy="-12" rx="6.5" ry="11" opacity=".82"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(72)" opacity=".74"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(144)" opacity=".82"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(216)" opacity=".72"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(288)" opacity=".78"/><circle r="4.5" fill="#e6b86a"/></g><g transform="translate(36 74) scale(.76)"><ellipse cx="0" cy="-12" rx="6.5" ry="11" opacity=".78"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(72)" opacity=".72"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(144)" opacity=".78"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(216)" opacity=".7"/><ellipse cx="0" cy="-12" rx="6.5" ry="11" transform="rotate(288)" opacity=".76"/><circle r="4.2" fill="#e6b86a"/></g><ellipse cx="146" cy="88" rx="7" ry="4" transform="rotate(22 146 88)" opacity=".55"/><ellipse cx="106" cy="54" rx="5.5" ry="3.2" transform="rotate(-35 106 54)" opacity=".5"/></g></svg>';
    $divider = '<div class="sk-divider" aria-hidden="true"><svg viewBox="0 0 220 26"><line x1="12" y1="13" x2="88" y2="13" stroke="#b96d79" stroke-opacity=".35" stroke-width="1"/><line x1="132" y1="13" x2="208" y2="13" stroke="#b96d79" stroke-opacity=".35" stroke-width="1"/><g transform="translate(110 13)" fill="#e29ba7"><circle cx="0" cy="-5" r="3"/><circle cx="4.8" cy="-1.5" r="3"/><circle cx="3" cy="4.2" r="3"/><circle cx="-3" cy="4.2" r="3"/><circle cx="-4.8" cy="-1.5" r="3"/><circle r="2.2" fill="#e6b86a"/></g></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx">
    <span class="sk-arch" aria-hidden="true"></span>
    <span class="sk-corner sk-corner--tl" data-float>{!! $bough !!}</span>
    <span class="sk-corner sk-corner--br" data-float>{!! $bough !!}</span>
    <span class="sk-ring" aria-hidden="true"></span>
</x-inv.cover>

<main id="main" tabindex="-1">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt sk-floral" />
    <x-inv.countdown :inv="$inv" />
    {!! $divider !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt sk-floral" />
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt sk-floral" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt sk-floral" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
