@props(['inv', 'ctx'])
{{-- Template: Istana Marmer (ULTRA-PREMIUM) — Parisian Palais Carrara marble, gilded laurel wreath & embossed wax seal --}}
@php
    $groomInit = mb_substr($inv->d('couple.groom.nickname') ?: $inv->d('couple.groom.name', 'R'), 0, 1);
    $brideInit = mb_substr($inv->d('couple.bride.nickname') ?: $inv->d('couple.bride.name', 'C'), 0, 1);
    $mono = $inv->isWedding() ? strtoupper($groomInit.'&'.$brideInit) : strtoupper(mb_substr($inv->displayTitle(), 0, 2));
    $divider = '<div class="im-divider" aria-hidden="true"><svg viewBox="0 0 240 26"><line x1="8" y1="13" x2="96" y2="13" stroke="#b99352" stroke-opacity=".45" stroke-width="1"/><line x1="144" y1="13" x2="232" y2="13" stroke="#b99352" stroke-opacity=".45" stroke-width="1"/><path d="M120 4 C124 9 130 11 136 13 C130 15 124 17 120 22 C116 17 110 15 104 13 C110 11 116 9 120 4 Z" fill="none" stroke="#b99352" stroke-width="1.1"/><circle cx="120" cy="13" r="2.2" fill="#b99352"/></svg></div>';
@endphp

<x-inv.cover :inv="$inv" :ctx="$ctx" eyebrow="{{ $inv->isWedding() ? 'The Marriage Celebration of' : 'Cordial Invitation' }}">
    <span class="im-marble-veil" aria-hidden="true"></span>
    <span class="im-frame" aria-hidden="true" data-frame>
        <svg viewBox="0 0 420 740" preserveAspectRatio="none">
            <rect x="16" y="16" width="388" height="708" rx="4" fill="none" stroke="#b99352" stroke-width="1.2" opacity=".6"/>
            <rect x="24" y="24" width="372" height="692" rx="2" fill="none" stroke="#b99352" stroke-width=".7" opacity=".4"/>
            <path d="M16 58 C34 58 58 34 58 16 M404 58 C386 58 362 34 362 16 M16 682 C34 682 58 706 58 724 M404 682 C386 682 362 706 362 724" fill="none" stroke="#b99352" stroke-width="1.3" opacity=".75"/>
        </svg>
    </span>
    <div class="im-seal" aria-hidden="true" data-seal>
        <svg viewBox="0 0 140 140">
            <defs>
                <radialGradient id="im-wax" cx="38%" cy="32%" r="68%">
                    <stop offset="0%" stop-color="#e5c88c"/>
                    <stop offset="52%" stop-color="#c39a55"/>
                    <stop offset="100%" stop-color="#8b672c"/>
                </radialGradient>
            </defs>
            {{-- Botanical laurel wreath around seal --}}
            <g fill="none" stroke="#b99352" stroke-width="1.1" opacity=".8">
                <path d="M70 122 C36 116 18 88 22 54 C25 34 40 20 58 16"/>
                <path d="M70 122 C104 116 122 88 118 54 C115 34 100 20 82 16"/>
                <ellipse cx="26" cy="78" rx="7" ry="3" transform="rotate(-35 26 78)" fill="#b99352" fill-opacity=".2"/>
                <ellipse cx="24" cy="58" rx="7" ry="3" transform="rotate(-12 24 58)" fill="#b99352" fill-opacity=".2"/>
                <ellipse cx="32" cy="39" rx="7" ry="3" transform="rotate(24 32 39)" fill="#b99352" fill-opacity=".2"/>
                <ellipse cx="114" cy="78" rx="7" ry="3" transform="rotate(35 114 78)" fill="#b99352" fill-opacity=".2"/>
                <ellipse cx="116" cy="58" rx="7" ry="3" transform="rotate(12 116 58)" fill="#b99352" fill-opacity=".2"/>
                <ellipse cx="108" cy="39" rx="7" ry="3" transform="rotate(-24 108 39)" fill="#b99352" fill-opacity=".2"/>
            </g>
            {{-- Organic wax seal disc --}}
            <path d="M70 34 C86 33 102 44 105 60 C108 75 101 94 86 101 C72 108 52 105 42 93 C32 81 32 59 42 47 C50 38 60 35 70 34 Z" fill="url(#im-wax)"/>
            <circle cx="70" cy="70" r="28" fill="none" stroke="#f7e7c0" stroke-width="1.1" stroke-opacity=".75"/>
            <circle cx="70" cy="70" r="24" fill="none" stroke="#6f4f1c" stroke-width=".8" stroke-opacity=".45"/>
            <text x="70" y="75" text-anchor="middle" font-family="Playfair Display, Georgia, serif" font-size="15" font-weight="600" letter-spacing="1.5" fill="#fff8e8">{{ $mono }}</text>
        </svg>
    </div>
</x-inv.cover>

<main id="main" tabindex="-1" class="im-main">
    <x-inv.quote :inv="$inv" />
    {!! $divider !!}
    <x-inv.couple :inv="$inv" class="inv-section--alt im-marble" heading="Bride & Groom" />
    <x-inv.countdown :inv="$inv" />
    {!! $divider !!}
    <x-inv.events :inv="$inv" :ctx="$ctx" class="inv-section--alt im-marble" />
    <x-inv.gallery :inv="$inv" />
    {!! $divider !!}
    <x-inv.rsvp :inv="$inv" :ctx="$ctx" class="inv-section--alt im-marble" />
    <x-inv.wishes :inv="$inv" :ctx="$ctx" />
    {!! $divider !!}
    <x-inv.envelope :inv="$inv" class="inv-section--alt im-marble" />
    <x-inv.closing :inv="$inv" :ctx="$ctx" />
</main>
<x-inv.music :inv="$inv" />
