<div>
    <x-invitation-tabs :invitation="$invitation" active="publish" />

    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div class="space-y-6">
            {{-- Custom Slug --}}
            <form wire:submit="saveSlug" class="card-atelier p-5 sm:p-6">
                <h2 class="font-serif text-2xl font-medium text-ink">Alamat undangan</h2>
                <label for="slug" class="mt-2 block text-xs font-medium text-taupe">Link cantik yang akan dibagikan kepada tamu</label>
                <div class="mt-2 flex overflow-hidden rounded-xl ring-1 ring-ink/15 focus-within:ring-2 focus-within:ring-wine">
                    <span class="flex items-center bg-paper px-3 text-xs font-medium text-taupe sm:text-sm">{{ preg_replace('#^https?://#', '', url('/')) }}/</span>
                    <input id="slug" wire:model.live.debounce.400ms="slug" maxlength="50" autocomplete="off" spellcheck="false"
                           class="min-h-[44px] min-w-0 flex-1 border-0 bg-white px-3 text-base text-ink focus:ring-0 sm:min-h-[40px] sm:text-sm" aria-describedby="slug-status" @disabled($invitation->isTakenDown())>
                </div>
                <p id="slug-status" class="mt-1.5 min-h-[1.25rem] text-xs" aria-live="polite">
                    <span wire:loading wire:target="slug" class="text-taupe">Memeriksa ketersediaan…</span>
                    <span wire:loading.remove wire:target="slug" @class(['font-medium text-emerald-700' => $available === true, 'font-medium text-red-700' => $available === false])>{{ $slugMessage }}</span>
                </p>
                <button class="btn-ink mt-3 !min-h-[40px] !px-5 !text-xs" @disabled(! $available || $slug === $invitation->slug)>Simpan Alamat</button>
            </form>

            {{-- Publish Status --}}
            <div class="card-atelier p-5 sm:p-6">
                <h2 class="font-serif text-2xl font-medium text-ink">Status publikasi</h2>
                @if ($invitation->isTakenDown())
                    <p class="mt-3 rounded-xl bg-red-50 p-3.5 text-sm text-red-800 ring-1 ring-red-200">Undangan ini diturunkan oleh admin{{ $invitation->takedown_reason ? ': '.$invitation->takedown_reason : '' }}.</p>
                @elseif ($invitation->isPublished())
                    <p class="mt-3 inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-800 ring-1 ring-emerald-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        Live sejak {{ $invitation->published_at?->translatedFormat('d M Y H:i') }}
                    </p>
                    @unless ($invitation->hasActivePlan())
                        <p class="mt-3 rounded-xl bg-gold-soft p-3.5 text-sm text-ink ring-1 ring-gold/30">Masa aktif paket habis — tamu melihat pesan "masa aktif berakhir". <a class="font-semibold text-wine underline" href="{{ route('invitations.checkout', $invitation) }}">Perpanjang</a></p>
                    @endunless
                    <div class="mt-4">
                        <button type="button" wire:click="unpublish" wire:confirm="Batalkan publikasi? Link akan berhenti bisa dibuka." class="inline-flex min-h-[40px] items-center rounded-full px-4 text-xs font-semibold text-red-700 ring-1 ring-red-200 transition hover:bg-red-50">Batalkan Publikasi</button>
                    </div>
                @else
                    <p class="mt-2 text-sm text-taupe">Undangan masih berstatus draf. Setelah dipublikasikan, link dapat dibuka oleh seluruh tamu.</p>
                    @unless ($invitation->hasActivePlan())
                        <p class="mt-3 rounded-xl bg-gold-soft p-3.5 text-sm text-ink ring-1 ring-gold/30">Diperlukan paket aktif sebelum publikasi. <a href="{{ route('invitations.checkout', $invitation) }}" class="font-semibold text-wine underline">Bayar sekarang</a></p>
                    @endunless
                    @if ($publishErrors)
                        <ul class="mt-3 space-y-1 rounded-xl bg-red-50 p-3.5 text-xs text-red-800 ring-1 ring-red-200" role="alert">
                            @foreach ($publishErrors as $e)<li>&bull; {{ $e }}</li>@endforeach
                        </ul>
                    @endif
                    <button type="button" wire:click="publish" wire:loading.attr="disabled" wire:target="publish" class="btn-wine mt-4" @disabled(! $invitation->hasActivePlan())>Publikasikan Sekarang</button>
                @endif
            </div>
        </div>

        {{-- Share & OG Preview --}}
        <div class="space-y-6">
            <div class="card-atelier p-5 sm:p-6" x-data>
                <h2 class="font-serif text-2xl font-medium text-ink">Bagikan &amp; QR Code</h2>
                @if ($url)
                    <div class="mt-3 flex gap-2">
                        <input readonly value="{{ $url }}" class="input-atelier min-w-0 flex-1 !bg-paper font-mono !text-xs" aria-label="Link undangan" @focus="$el.select()">
                        <button type="button" @click="$copy(@js($url))" class="btn-ink !min-h-[40px] !px-4 !text-xs">Salin</button>
                    </div>
                    <p class="mt-2 text-xs text-taupe">Untuk link personal bertuliskan nama tamu di sampul, gunakan tab <a class="font-semibold text-wine underline underline-offset-4" href="{{ route('invitations.guests', $invitation) }}">Tamu</a> ({{ $guestCount }} tamu terdaftar).</p>
                    <div class="mt-5 flex flex-wrap items-center gap-5">
                        <img src="{{ route('invitations.qr', $invitation) }}?v={{ md5($url) }}" alt="QR code link undangan" width="150" height="150" class="rounded-2xl bg-white p-2 ring-1 ring-ink/10">
                        <div class="space-y-2.5 text-sm">
                            <a href="{{ route('invitations.qr', ['invitation' => $invitation, 'download' => 1]) }}" class="block font-semibold text-wine hover:underline">&darr; Unduh QR (SVG)</a>
                            @if ($invitation->isLive())
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="block font-semibold text-ink hover:underline">Buka undangan &#8599;&#xFE0E;</a>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="mt-2 text-sm text-taupe">Simpan alamat undangan untuk mendapatkan link dan QR code.</p>
                @endif
            </div>

            <div class="card-atelier p-5 sm:p-6">
                <h2 class="font-serif text-2xl font-medium text-ink">Pratinjau tautan WhatsApp</h2>
                <p class="mt-1 text-xs text-taupe">Tampilan Open Graph saat link dibagikan. Halaman tidak diindeks mesin pencari (noindex).</p>
                <div class="mt-3 overflow-hidden rounded-2xl bg-[#e7ffdb] p-2.5">
                    <div class="overflow-hidden rounded-xl bg-white/90">
                        @if ($cover)
                            <img src="{{ $cover->url('og') }}" alt="" class="aspect-[1200/630] w-full object-cover">
                        @else
                            <div class="flex aspect-[1200/630] items-center justify-center bg-paper text-xs text-taupe-light">Tambahkan foto sampul untuk gambar pratinjau</div>
                        @endif
                        <div class="p-3">
                            <p class="text-sm font-semibold text-ink">{{ ($invitation->isWedding() ? 'The Wedding of ' : '').$invitation->displayTitle() }}</p>
                            <p class="line-clamp-2 text-xs text-taupe">{{ $invitation->firstEvent() ? $invitation->firstEvent()['start']->locale('id')->translatedFormat('l, d F Y') : '' }}</p>
                            <p class="mt-0.5 text-[11px] text-taupe-light">{{ parse_url(url('/'), PHP_URL_HOST) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
