@props(['inv', 'ctx', 'eyebrow' => null])
@php
    $cover = $inv->coverMedia();
    $hasPhoto = $cover && $cover->isReady();
    $first = $inv->firstEvent();
    $guest = $ctx['guest'] ?? null;
@endphp
<header id="cover" class="inv-cover {{ $hasPhoto ? 'inv-cover--photo' : '' }}" role="banner">
    @if ($hasPhoto)
        <div class="inv-cover__photo">
            <img src="{{ $cover->url() }}" width="{{ $cover->width }}" height="{{ $cover->height }}" alt="" fetchpriority="high" decoding="async">
        </div>
    @endif
    {{ $slot }}
    <p class="inv-eyebrow">{{ $eyebrow ?? ($inv->isWedding() ? 'The Wedding of' : 'You are invited') }}</p>
    <h1 class="inv-names">{{ $inv->displayTitle() }}</h1>
    @if ($first)
        <p class="inv-date">{{ $first['start']->locale('id')->translatedFormat('l, d F Y') }}</p>
    @endif
    <div class="inv-to">
        Kepada Yth. Bapak/Ibu/Saudara/i
        <strong>{{ $guest?->name ?? 'Tamu Undangan' }}</strong>
    </div>
    <a href="#main" class="inv-btn" @click.prevent="open()">
        <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"/><path d="m4 6 8 7 8-7"/></svg>
        Buka Undangan
    </a>
</header>
