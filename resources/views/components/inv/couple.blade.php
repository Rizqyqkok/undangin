@props(['inv', 'class' => '', 'heading' => 'Bismillah'])
@php
    $showParents = $inv->sectionEnabled('parents');
    $people = ['groom' => 'Putra', 'bride' => 'Putri'];
    if ($inv->d('couple.order') === 'bride_first') {
        $people = ['bride' => 'Putri', 'groom' => 'Putra'];
    }
@endphp
@if ($inv->sectionEnabled('couple'))
    <section id="couple" class="inv-section {{ $class }}">
        @if ($inv->isWedding())
            <h2 class="inv-script" data-animate="fade-up">{{ $heading }}</h2>
            <p class="inv-sub" data-animate="fade-up">Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami bermaksud menyelenggarakan pernikahan putra-putri kami:</p>
            @foreach ($people as $role => $childLabel)
                @php $photo = $inv->mediaUrl($inv->d("couple.$role.photo"), 'thumb'); @endphp
                <div class="inv-person" data-animate="{{ $loop->first ? 'slide-left' : 'slide-right' }}">
                    @if ($photo)
                        <div class="inv-person__photo"><img src="{{ $photo }}" alt="Foto {{ $inv->d("couple.$role.name") }}" width="168" height="210" loading="lazy" decoding="async"></div>
                    @else
                        <div class="inv-person__photo inv-person__photo--empty" aria-hidden="true">{{ mb_substr($inv->d("couple.$role.nickname") ?: $inv->d("couple.$role.name", '?'), 0, 1) }}</div>
                    @endif
                    <h3 class="inv-person__name">{{ $inv->d("couple.$role.name") }}</h3>
                    @if ($showParents && ($inv->d("parents.$role.father") || $inv->d("parents.$role.mother")))
                        <p class="inv-person__parents">
                            {{ $inv->d("parents.$role.child_order") ?: $childLabel }} dari<br>
                            Bapak {{ $inv->d("parents.$role.father") }} &amp; Ibu {{ $inv->d("parents.$role.mother") }}
                        </p>
                    @endif
                    @if ($ig = ltrim((string) $inv->d("couple.$role.instagram"), '@'))
                        <a class="inv-person__ig" href="https://instagram.com/{{ urlencode($ig) }}" target="_blank" rel="noopener nofollow">&#64;{{ $ig }}</a>
                    @endif
                </div>
                @if ($loop->first)
                    <div class="inv-amp" aria-hidden="true" data-animate="zoom">&amp;</div>
                @endif
            @endforeach
        @else
            <h2 class="inv-script" data-animate="fade-up">{{ $inv->d('host.title') }}</h2>
            <hr class="inv-divider">
            @if ($inv->d('host.description'))
                <p class="inv-sub" data-animate="fade-up">{{ $inv->d('host.description') }}</p>
            @endif
            <p data-animate="fade-up">Diselenggarakan oleh<br><strong class="inv-person__name">{{ $inv->d('host.name') }}</strong></p>
        @endif
    </section>
@endif
