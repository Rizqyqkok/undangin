<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
    <div class="flex flex-wrap items-end justify-between gap-4 border-b border-ink/[0.08] pb-6">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">Ruang Kerja</p>
            <h1 class="mt-1 font-serif text-3xl font-medium tracking-tight text-ink sm:text-4xl">Undangan Saya</h1>
            <p class="mt-1 text-sm text-taupe">Kelola desain, daftar tamu, pembayaran, dan statistik undangan Anda.</p>
        </div>
        <a href="{{ route('templates.index') }}" class="btn-ink">
            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M10 4v12M4 10h12"/></svg>
            Buat Undangan
        </a>
    </div>

    @if ($invitations->isEmpty())
        <div class="card-atelier mt-8 border border-dashed border-ink/15 px-6 py-16 text-center">
            <p class="font-serif text-2xl font-medium text-ink">Belum ada undangan</p>
            <p class="mx-auto mt-1.5 max-w-sm text-sm text-taupe">Mulai dengan memilih salah satu dari 15 desain kurasi kami. Anda dapat mencoba gratis sebelum memublikasikannya.</p>
            <a href="{{ route('templates.index') }}" class="btn-ink mt-6">Jelajahi Template</a>
        </div>
    @else
        <div class="mt-7 grid gap-5 lg:grid-cols-2">
            @foreach ($invitations as $inv)
                @php
                    $orderBadge = match ($inv->latest_order_status) {
                        'paid' => ['Lunas', 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200'],
                        'pending' => ['Menunggu bayar', 'bg-amber-50 text-amber-800 ring-1 ring-amber-200'],
                        'expired' => ['Kedaluwarsa', 'bg-linen text-taupe'],
                        'failed' => ['Gagal', 'bg-red-50 text-red-700 ring-1 ring-red-200'],
                        default => ['Belum dibayar', 'bg-linen text-taupe'],
                    };
                    $statusBadge = match ($inv->status) {
                        'published' => $inv->hasActivePlan() ? ['Live', 'bg-emerald-700 text-white'] : ['Masa aktif habis', 'bg-red-50 text-red-700 ring-1 ring-red-200'],
                        'taken_down' => ['Diturunkan', 'bg-red-700 text-white'],
                        default => ['Draf', 'bg-gold-soft text-ink ring-1 ring-gold/30'],
                    };
                @endphp
                <article wire:key="inv-{{ $inv->id }}" class="card-atelier flex flex-col justify-between p-4 sm:p-5">
                    <div class="flex gap-3.5 sm:gap-4">
                        <a href="{{ route('invitations.edit', $inv) }}" class="flex-none overflow-hidden rounded-xl bg-linen ring-1 ring-ink/10">
                            <img src="{{ $inv->template->thumbnailUrl() }}" alt="" width="88" height="118" loading="lazy"
                                 class="h-[112px] w-[84px] object-cover sm:h-[124px] sm:w-[92px]">
                        </a>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $orderBadge[1] }}">{{ $orderBadge[0] }}</span>
                            </div>
                            <h2 class="mt-2 truncate font-serif text-2xl font-semibold leading-tight text-ink">{{ $inv->displayTitle() }}</h2>
                            <p class="mt-0.5 truncate text-xs text-taupe">
                                {{ $inv->template->name }}
                                @if ($inv->plan)
                                    &middot; {{ $inv->plan->name }} (s/d {{ $inv->active_until?->translatedFormat('d M Y') }})
                                @endif
                            </p>
                            @if ($inv->slug)
                                <p class="mt-1 truncate font-mono text-[11px] text-taupe-light">{{ preg_replace('#^https?://#', '', url($inv->slug)) }}</p>
                            @else
                                <p class="mt-1 text-[11px] text-taupe-light">Link undangan belum diatur</p>
                            @endif
                        </div>
                    </div>

                    <dl class="mt-4 grid grid-cols-4 gap-2 text-center">
                        <div class="rounded-xl bg-paper px-2 py-2.5 ring-1 ring-ink/[0.06]">
                            <dt class="text-[10px] font-medium uppercase tracking-wider text-taupe-light">Dilihat</dt>
                            <dd class="mt-0.5 text-base font-bold tabular-nums text-ink">{{ number_format($inv->views_count) }}</dd>
                        </div>
                        <div class="rounded-xl bg-paper px-2 py-2.5 ring-1 ring-ink/[0.06]">
                            <dt class="text-[10px] font-medium uppercase tracking-wider text-taupe-light">Tamu</dt>
                            <dd class="mt-0.5 text-base font-bold tabular-nums text-ink">{{ $inv->guests_count }}</dd>
                        </div>
                        <div class="rounded-xl bg-paper px-2 py-2.5 ring-1 ring-ink/[0.06]">
                            <dt class="text-[10px] font-medium uppercase tracking-wider text-taupe-light">Hadir</dt>
                            <dd class="mt-0.5 text-base font-bold tabular-nums text-ink">{{ $inv->rsvp_yes_count }}<span class="text-xs font-normal text-taupe-light">/{{ $inv->rsvps_count }}</span></dd>
                        </div>
                        <div class="rounded-xl bg-paper px-2 py-2.5 ring-1 ring-ink/[0.06]">
                            <dt class="text-[10px] font-medium uppercase tracking-wider text-taupe-light">Ucapan</dt>
                            <dd class="mt-0.5 text-base font-bold tabular-nums text-ink">{{ $inv->wishes_count }}</dd>
                        </div>
                    </dl>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-ink/[0.07] pt-3.5 text-xs">
                        <a href="{{ route('invitations.edit', $inv) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-ink px-4 font-semibold text-paper transition hover:bg-ink-soft">Edit</a>
                        <a href="{{ route('invitations.guests', $inv) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-white px-3.5 font-semibold text-ink ring-1 ring-ink/[0.12] transition hover:bg-linen/70">Tamu</a>
                        @unless ($inv->hasActivePlan())
                            <a href="{{ route('invitations.checkout', $inv) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-wine px-4 font-semibold text-white transition hover:bg-wine-dark">Bayar</a>
                        @endunless
                        <a href="{{ route('invitations.publish', $inv) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-white px-3.5 font-semibold text-ink ring-1 ring-ink/[0.12] transition hover:bg-linen/70">Publikasi</a>
                        <a href="{{ route('invitations.stats', $inv) }}" class="inline-flex min-h-[38px] items-center rounded-full bg-white px-3.5 font-semibold text-ink ring-1 ring-ink/[0.12] transition hover:bg-linen/70">Statistik</a>
                        @unless ($inv->isPublished())
                            <button type="button" wire:click="delete('{{ $inv->id }}')" wire:confirm="Hapus undangan ini? Tindakan ini tidak dapat dibatalkan."
                                    class="ml-auto inline-flex min-h-[38px] items-center rounded-full px-3 font-medium text-red-700 transition hover:bg-red-50">Hapus</button>
                        @endunless
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
