@php
    $allTemplates = \App\Models\Template::query()->where('is_active', true)->orderBy('sort')->get();
    $heroKeys = ['istana-marmer', 'maharaja-emas', 'sage-botanical'];
    $heroTemplates = collect($heroKeys)
        ->map(fn ($k) => $allTemplates->firstWhere('component', $k))
        ->filter()
        ->values();
    if ($heroTemplates->count() < 3) {
        $heroTemplates = $allTemplates->take(3);
    }
    $featured = $allTemplates->whereIn('component', ['maharaja-emas', 'istana-marmer', 'sage-botanical', 'andalusia', 'taman-malam', 'pesisir-bali', 'songket-minang', 'vogue-editorial'])->values();
    if ($featured->isEmpty()) {
        $featured = $allTemplates->take(8);
    }
    $plans = \App\Models\Plan::query()->where('is_active', true)->orderBy('sort')->get();
@endphp
<x-app-layout>
    {{-- ======================================== EDITORIAL HERO ======================================== --}}
    <section class="relative overflow-hidden border-b border-ink/[0.07]">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 pb-16 pt-10 sm:px-6 sm:pt-14 lg:grid-cols-[1.08fr_0.92fr] lg:gap-16 lg:px-8 lg:py-24">
            <div>
                <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">
                    <span class="h-px w-6 bg-wine/60" aria-hidden="true"></span>
                    Studio Undangan Digital Self-Service
                </p>

                <h1 class="mt-4 font-serif text-[2.65rem] font-medium leading-[1.04] tracking-[-0.015em] text-ink sm:text-6xl lg:text-[4.15rem]">
                    Undangan digital <em class="font-medium italic text-wine">berkelas</em>, siap dibagikan dalam menit.
                </h1>

                <p class="mt-5 max-w-lg text-[15px] leading-relaxed text-taupe sm:text-base">
                    Pilih dari {{ max(15, $allTemplates->count()) }} desain kurasi, lengkapi detail acara, atur daftar tamu dengan link WhatsApp personal, dan publikasikan sendiri tanpa menunggu admin.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('templates.index') }}" class="btn-ink">
                        Jelajahi Koleksi
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 10h12m-5-5 5 5-5 5"/></svg>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-outline">Undangan Saya</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-outline">Coba Gratis</a>
                    @endauth
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-4 border-t border-ink/[0.08] pt-6 sm:gap-6">
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.14em] text-taupe-light">Koleksi</dt>
                        <dd class="mt-1 font-serif text-xl font-semibold text-ink sm:text-2xl">{{ $allTemplates->count() ?: 15 }} Desain</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.14em] text-taupe-light">Tamu</dt>
                        <dd class="mt-1 font-serif text-xl font-semibold text-ink sm:text-2xl">Link Personal</dd>
                    </div>
                    <div>
                        <dt class="text-[11px] uppercase tracking-[0.14em] text-taupe-light">Pembayaran</dt>
                        <dd class="mt-1 font-serif text-xl font-semibold text-ink sm:text-2xl">QRIS &amp; VA</dd>
                    </div>
                </dl>
            </div>

            {{-- Curated 3-card stationery fan --}}
            @if ($heroTemplates->isNotEmpty())
                <div class="relative mx-auto w-full max-w-[440px] lg:max-w-none">
                    <div class="grid grid-cols-3 items-center gap-2.5 sm:gap-4">
                        @foreach ($heroTemplates as $tpl)
                            <a href="{{ route('templates.index', ['pratinjau' => $tpl->component]) }}"
                               class="group relative block overflow-hidden rounded-2xl bg-white shadow-[0_18px_40px_-24px_rgba(28,23,20,0.45)] ring-1 ring-ink/10 transition duration-300 hover:-translate-y-1.5 {{ $loop->iteration === 2 ? '-translate-y-4 sm:-translate-y-6 ring-gold/45' : '' }}">
                                <img src="{{ $tpl->thumbnailUrl() }}" alt="Template {{ $tpl->name }}" width="300" height="400"
                                     class="aspect-[3/4] w-full object-cover" loading="{{ $loop->iteration === 2 ? 'eager' : 'lazy' }}">
                                @if ($tpl->is_premium)
                                    <span class="badge-premium absolute left-2 top-2 !px-2 !py-0.5 !text-[10px]">Premium</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    <p class="mt-4 text-center text-xs text-taupe-light">Ketuk salah satu kartu untuk melihat pratinjau penuh di tampilan ponsel</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ======================================== CURATED TEMPLATE SHOWCASE ======================================== --}}
    @if ($featured->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">Koleksi Pilihan</p>
                    <h2 class="mt-2 font-serif text-3xl font-medium tracking-tight text-ink sm:text-4xl">Dirancang layaknya kartu cetak mewah</h2>
                </div>
                <a href="{{ route('templates.index') }}" class="inline-flex min-h-[40px] items-center gap-1.5 text-sm font-semibold text-ink underline decoration-ink/25 underline-offset-4 transition hover:text-wine hover:decoration-wine">
                    Lihat semua {{ $allTemplates->count() }} template &rarr;
                </a>
            </div>

            <div class="no-scrollbar -mx-4 mt-8 flex snap-x snap-mandatory gap-3.5 overflow-x-auto px-4 pb-2 sm:mx-0 sm:grid sm:grid-cols-2 sm:gap-5 sm:overflow-visible sm:px-0 sm:pb-0 lg:grid-cols-4">
                @foreach ($featured as $tpl)
                    <article class="card-atelier group w-[68vw] max-w-[240px] flex-none snap-start overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md sm:w-auto sm:max-w-none">
                        <a href="{{ route('templates.index', ['pratinjau' => $tpl->component]) }}" class="relative block overflow-hidden bg-linen">
                            <img src="{{ $tpl->thumbnailUrl() }}" alt="Pratinjau {{ $tpl->name }}" width="300" height="400" loading="lazy"
                                 class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                            @if ($tpl->is_premium)
                                <span class="badge-premium absolute left-2.5 top-2.5">Premium</span>
                            @endif
                        </a>
                        <div class="flex items-center justify-between gap-2 px-3.5 py-3">
                            <div class="min-w-0">
                                <h3 class="truncate text-sm font-semibold text-ink">{{ $tpl->name }}</h3>
                                <p class="text-[11px] uppercase tracking-[0.14em] text-taupe-light">{{ $tpl->category }}</p>
                            </div>
                            <a href="{{ route('templates.index', ['pratinjau' => $tpl->component]) }}"
                               class="inline-flex h-8 w-8 flex-none items-center justify-center rounded-full bg-paper text-ink ring-1 ring-ink/10 transition group-hover:bg-ink group-hover:text-paper"
                               aria-label="Pratinjau {{ $tpl->name }}">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 13 13 7m0 0H8m5 0v5"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ======================================== EDITORIAL WORKFLOW ======================================== --}}
    <section class="border-y border-ink/[0.07] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="max-w-xl">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">Alur Sederhana</p>
                <h2 class="mt-2 font-serif text-3xl font-medium tracking-tight text-ink sm:text-4xl">Empat langkah dari draf hingga terkirim ke tamu</h2>
            </div>

            <ol class="mt-10 grid gap-px overflow-hidden rounded-2xl bg-ink/[0.08] ring-1 ring-ink/[0.08] sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['01', 'Pilih Desain', 'Pratinjau langsung di ukuran layar ponsel, ganti tema kapan saja tanpa mengisi ulang data.'],
                    ['02', 'Lengkapi Acara', 'Editor 7 langkah dengan simpan otomatis: mempelai, lokasi peta, galeri WebP, musik, dan amplop digital.'],
                    ['03', 'Atur Daftar Tamu', 'Tambah manual atau impor CSV, lalu kirim link personal bertuliskan nama tamu lewat WhatsApp.'],
                    ['04', 'Publikasi & Pantau', 'Bayar instan via QRIS atau VA, dapatkan QR code, dan pantau RSVP serta ucapan secara real-time.'],
                ] as [$num, $title, $desc])
                    <li class="bg-paper p-6 sm:p-7">
                        <span class="font-serif text-2xl font-medium text-gold">{{ $num }}</span>
                        <h3 class="mt-3 text-base font-semibold text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-taupe">{{ $desc }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ======================================== TRANSPARENT PRICING ======================================== --}}
    @if ($plans->isNotEmpty())
        <section class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
            <div class="text-center">
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">Harga Transparan</p>
                <h2 class="mt-2 font-serif text-3xl font-medium tracking-tight text-ink sm:text-4xl">Satu kali bayar, tanpa biaya tersembunyi</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-taupe">Mulai susun draf undangan secara gratis. Bayar hanya ketika Anda siap memublikasikannya.</p>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2">
                @foreach ($plans as $plan)
                    @php $isPrem = $plan->feature('premium_templates'); @endphp
                    <div @class([
                        'flex flex-col rounded-2xl p-6 sm:p-8',
                        'bg-ink text-paper ring-1 ring-gold/40 shadow-[0_24px_50px_-28px_rgba(28,23,20,0.65)]' => $isPrem,
                        'card-atelier text-ink' => ! $isPrem,
                    ])>
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-serif text-2xl font-semibold">{{ $plan->name }}</h3>
                            @if ($isPrem)
                                <span class="rounded-full border border-gold/50 bg-gold/15 px-2.5 py-0.5 text-[11px] font-semibold text-gold-foil">Rekomendasi</span>
                            @endif
                        </div>
                        <p @class(['mt-1 text-sm', 'text-paper/70' => $isPrem, 'text-taupe' => ! $isPrem])>{{ $plan->tagline }}</p>
                        <div class="mt-5 flex items-baseline gap-2">
                            <span class="font-serif text-4xl font-semibold tabular-nums">{{ $plan->formattedPrice() }}</span>
                            <span @class(['text-xs', 'text-paper/60' => $isPrem, 'text-taupe-light' => ! $isPrem])>/ {{ $plan->duration_days }} hari aktif</span>
                        </div>
                        <ul @class(['mt-6 flex-1 space-y-2.5 border-t pt-5 text-sm', 'border-white/10 text-paper/90' => $isPrem, 'border-ink/[0.08] text-ink-soft' => ! $isPrem])>
                            <li>&#10003; Hingga {{ number_format($plan->feature('max_guests')) }} tamu personal</li>
                            <li>&#10003; Hingga {{ $plan->feature('max_photos') }} foto galeri WebP</li>
                            <li @class(['opacity-45' => ! $plan->feature('music')])>{{ $plan->feature('music') ? '✓' : '—' }} Musik latar MP3</li>
                            <li @class(['opacity-45' => ! $plan->feature('envelope')])>{{ $plan->feature('envelope') ? '✓' : '—' }} Amplop digital &amp; QRIS</li>
                            <li @class(['opacity-45' => ! $plan->feature('premium_templates')])>{{ $plan->feature('premium_templates') ? '✓' : '—' }} Akses seluruh template Premium</li>
                            <li @class(['opacity-45' => ! $plan->feature('remove_branding')])>{{ $plan->feature('remove_branding') ? '✓' : '—' }} Tanpa watermark footer</li>
                        </ul>
                        <a href="{{ route('templates.index') }}"
                           @class([
                               'mt-7 inline-flex min-h-[44px] w-full items-center justify-center rounded-full px-5 text-sm font-semibold transition active:scale-[0.98]',
                               'bg-gold-foil text-ink hover:bg-[#f7e7bb]' => $isPrem,
                               'bg-ink text-paper hover:bg-ink-soft' => ! $isPrem,
                           ])>
                            Pilih Template {{ $plan->name }}
                        </a>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ======================================== FOOTER ======================================== --}}
    <footer class="border-t border-ink/[0.07] bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 py-8 text-xs text-taupe sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5 text-ink">
                <x-application-logo class="h-6 w-6" />
                <span class="font-serif text-lg font-semibold">{{ config('app.name') }}</span>
                <span class="text-taupe-light">&middot; Undangan digital cepat &amp; elegan</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('templates.index') }}" class="hover:text-ink">Koleksi Template</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="hover:text-ink">Undangan Saya</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-ink">Masuk</a>
                    <a href="{{ route('register') }}" class="hover:text-ink">Daftar</a>
                @endauth
            </div>
        </div>
    </footer>
</x-app-layout>
