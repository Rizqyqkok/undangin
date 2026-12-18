@props(['inv', 'ctx'])
{{-- Template: Keraton (PREMIUM) — Royal Javanese emerald velvet, 24K sculpted Gunungan & Kawung gold damask --}}
@php
    $kawung = '<svg viewBox="0 0 120 120" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="1.3"><ellipse cx="60" cy="26" rx="14" ry="22"/><ellipse cx="60" cy="94" rx="14" ry="22"/><ellipse cx="26" cy="60" rx="22" ry="14"/><ellipse cx="94" cy="60" rx="22" ry="14"/><circle cx="60" cy="60" r="10" opacity=".6"/><circle cx="60" cy="60" r="4" fill="currentColor"/><circle cx="60" cy="26" r="2.2" fill="currentColor"/><circle cx="60" cy="94" r="2.2" fill="currentColor"/><circle cx="26" cy="60" r="2.2" fill="currentColor"/><circle cx="94" cy="60" r="2.2" fill="currentColor"/></g></svg>';
    $divider = '<div class="kr-divider" aria-hidden="true"><svg viewBox="0 0 260 28"><defs><linearGradient id="kr-dg" x1="0%" y1="0%" x2="100%" y2="0%"><stop offset="0%" stop-color="#d8b352" stop-opacity="0"/><stop offset="28%" stop-color="#d8b352"/><stop offset="50%" stop-color="#fae5a5"/><stop offset="72%" stop-color="#d8b352"/><stop offset="100%" stop-color="#d8b352" stop-opacity="0"/></linearGradient></defs><line x1="8" y1="14" x2="102" y2="14" stroke="url(#kr-dg)" stroke-width="1"/><line x1="158" y1="14" x2="252" y2="14" stroke="url(#kr-dg)" stroke-width="1"/><g transform="translate(130 14)" fill="none" stroke="#f0d27d" stroke-width="1.1"><ellipse cx="0" cy="-6" rx="3.2" ry="5.5"/><ellipse cx="0" cy="6" rx="3.2" ry="5.5"/><ellipse cx="-6" cy="0" rx="5.5" ry="3.2"/><ellipse cx="6" cy="0" rx="5.5" ry="3.2"/><circle r="2" fill="#fae5a5" stroke="none"/></g></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'Pawiwahan Ageng' : 'Undangan' }}">
    <span class="kr-glow" aria-hidden="true"></span>
    <span class="kr-arch" aria-hidden="true">
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <defs>
                <linearGradient id="kr-ag" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fae5a5"/>
                    <stop offset="50%" stop-color="#c69834"/>
                    <stop offset="100%" stop-color="#fae5a5"/>
                </linearGradient>
            </defs>
            <path d="M22 720 V206 C22 106 102 36 210 20 C318 36 398 106 398 206 V720 Z" fill="none" stroke="url(#kr-ag)" stroke-width="1.5" opacity=".75"/>
            <path d="M32 710 V212 C32 118 108 50 210 34 C312 50 388 118 388 212 V710 Z" fill="none" stroke="url(#kr-ag)" stroke-width=".85" stroke-dasharray="3 5" opacity=".45"/>
        </svg>
    </span>
    <span class="kr-gunungan" aria-hidden="true" data-gunungan>
        <svg viewBox="0 0 140 176">
            <defs>
                <linearGradient id="kr-gg" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#fff0bc"/>
                    <stop offset="50%" stop-color="#dab454"/>
                    <stop offset="100%" stop-color="#9e7420"/>
                </linearGradient>
            </defs>
            <path d="M70 6 C92 48 122 92 128 134 C112 154 90 166 70 166 C50 166 28 154 12 134 C18 92 48 48 70 6 Z" fill="url(#kr-gg)" fill-opacity=".12" stroke="url(#kr-gg)" stroke-width="1.8"/>
            <path d="M70 24 C86 58 108 94 114 128 C100 144 84 152 70 152 C56 152 40 144 26 128 C32 94 54 58 70 24 Z" fill="none" stroke="url(#kr-gg)" stroke-width="1" opacity=".72"/>
            <path d="M70 36 V148 M46 92 Q70 76 94 92 M40 116 Q70 98 100 116 M54 70 Q70 58 86 70" fill="none" stroke="url(#kr-gg)" stroke-width="1.25" stroke-linecap="round"/>
            <circle cx="70" cy="96" r="5" fill="url(#kr-gg)"/>
            <path d="M36 146 H104 M48 156 H92" stroke="url(#kr-gg)" stroke-width="1.2" opacity=".8"/>
        </svg>
    </span>
    <span class="kr-kawung kr-kawung--l" data-spin>{!! $kawung !!}</span>
    <span class="kr-kawung kr-kawung--r" data-spin>{!! $kawung !!}</span>
</x-inv.cover>

<main id="main" tabindex="-1" class="kr-main">
    <x-inv.quote :inv="$inv" />
    <div class="kr-band" aria-hidden="true"></div>
    <x-inv.couple :inv="$inv" class="inv-section--alt kr-damask" />
    {!! $divider !!}
    <x-inv.countdown :inv="$inv" />
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt kr-damask" />
    <div class="kr-band" aria-hidden="true"></div>
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt kr-damask" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    <x-inv.envelope :inv="$inv" class="inv-section--alt kr-damask" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
