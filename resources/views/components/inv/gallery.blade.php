@props(['inv', 'class' => ''])
@php
    $photos = $inv->relationLoaded('media')
        ? $inv->media->where('collection', 'gallery')->where('status', 'ready')->sortBy('sort')->values()
        : $inv->gallery()->where('status', 'ready')->get();
    $placeholders = $photos->isEmpty() && ($inv->exists === false) ? 5 : 0;
@endphp
@if ($inv->sectionEnabled('gallery') && ($photos->isNotEmpty() || $placeholders))
    <section id="gallery" class="inv-section {{ $class }}" x-data="{ src: null }">
        <h2 class="inv-heading" data-animate="fade-up">Galeri</h2>
        <p class="inv-sub" data-animate="fade-up">Momen yang kami abadikan.</p>
        <div class="inv-gallery">
            @foreach ($photos as $photo)
                <a href="{{ $photo->url() }}" @click.prevent="src = '{{ $photo->url() }}'" data-animate="zoom">
                    <img src="{{ $photo->url('thumb') }}" width="480" height="{{ $photo->thumbHeight() ?? 480 }}" alt="Foto galeri {{ $loop->iteration }}" loading="lazy" decoding="async">
                </a>
            @endforeach
            @for ($i = 0; $i < $placeholders; $i++)
                <a href="#gallery" aria-label="Contoh foto" data-animate="zoom"><span class="inv-gallery__ph"></span></a>
            @endfor
        </div>
        <template x-if="src">
            <div class="inv-lightbox" @click.self="src = null" @keydown.escape.window="src = null" role="dialog" aria-modal="true" aria-label="Foto">
                <img :src="src" alt="Foto galeri diperbesar">
                <button type="button" @click="src = null" aria-label="Tutup">&times;</button>
            </div>
        </template>
    </section>
@endif
