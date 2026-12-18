@props(['inv', 'ctx'])
{{-- Template: Andalusia Islami — Alhambra Moorish pointed arch, Rub el Hizb 8-point rosettes & sapphire gold --}}
@php
    $star8 = '<svg viewBox="0 0 100 100" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.3"><rect x="20" y="20" width="60" height="60"/><rect x="20" y="20" width="60" height="60" transform="rotate(45 50 50)"/><circle cx="50" cy="50" r="18" opacity=".6"/><circle cx="50" cy="50" r="5" fill="currentColor" fill-opacity=".35"/></g></svg>';
    $divider = '<div class="an-divider" aria-hidden="true"><svg viewBox="0 0 260 32"><line x1="8" y1="16" x2="104" y2="16" stroke="#c39a45" stroke-opacity=".5" stroke-width="1"/><line x1="156" y1="16" x2="252" y2="16" stroke="#c39a45" stroke-opacity=".5" stroke-width="1"/><g transform="translate(130 16)" fill="none" stroke="#163b50" stroke-width="1.1"><rect x="-9" y="-9" width="18" height="18"/><rect x="-9" y="-9" width="18" height="18" transform="rotate(45)"/><circle r="3" fill="#c39a45" stroke="none"/></g></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Walimatul Ursy' : 'Undangan Silaturahmi' }}">
    <span class="an-arch" aria-hidden="true" data-arch>
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <path d="M22 720 V220 C22 140 94 74 210 24 C326 74 398 140 398 220 V720 Z" fill="none" stroke="#c39a45" stroke-width="1.6" opacity=".75"/>
            <path d="M34 708 V226 C34 152 102 90 210 42 C318 90 386 152 386 226 V708 Z" fill="none" stroke="#163b50" stroke-width="1" opacity=".32"/>
            <circle cx="210" cy="24" r="4" fill="#c39a45"/>
        </svg>
    </span>
    <span class="an-rosette an-rosette--tl" data-spin>{!! $star8 !!}</span>
    <span class="an-rosette an-rosette--br" data-spin>{!! $star8 !!}</span>
    <p class="an-bismillah" aria-hidden="true">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيم</p>
</x-inv.cover>

<main id="main" tabindex="-1" class="an-main">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt an-zellige" />
    <x-inv.countdown :inv="$inv" />
    {!! $divider !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt an-zellige" />
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt an-zellige" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt an-zellige" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
