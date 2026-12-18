<div>
    <x-invitation-tabs :invitation="$invitation" active="publish" />

    <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:px-6 lg:grid-cols-2 lg:px-8">
        <div class="space-y-6">
            {{-- slug --}}
            <form wire:submit="saveSlug" class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Alamat undangan</h2>
                <label for="slug" class="mt-3 block text-sm text-stone-600">Link yang dibagikan ke tamu</label>
                <div class="mt-1 flex rounded-lg shadow-sm ring-1 ring-stone-300 focus-within:ring-2 focus-within:ring-rose-500">
                    <span class="flex items-center rounded-l-lg bg-stone-50 px-3 text-sm text-stone-500">{{ preg_replace('#^https?://#', '', url('/')) }}/</span>
                    <input id="slug" wire:model.live.debounce.400ms="slug" maxlength="50" autocomplete="off" spellcheck="false"
                           class="min-w-0 flex-1 rounded-r-lg border-0 text-sm focus:ring-0" aria-describedby="slug-status" @disabled($invitation->isTakenDown())>
                </div>
                <p id="slug-status" class="mt-1 min-h-[1.25rem] text-xs" aria-live="polite">
                    <span wire:loading wire:target="slug" class="text-stone-500">Memeriksa…</span>
                    <span wire:loading.remove wire:target="slug" @class(['text-emerald-700' => $available === true, 'text-red-600' => $available === false])>{{ $slugMessage }}</span>
                </p>
                <button class="mt-3 rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white disabled:opacity-40" @disabled(! $available || $slug === $invitation->slug)>Simpan alamat</button>
            </form>

            {{-- publish --}}
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Status publikasi</h2>
                @if ($invitation->isTakenDown())
                    <p class="mt-3 rounded-lg bg-red-50 p-3 text-sm text-red-800">Undangan ini diturunkan oleh admin{{ $invitation->takedown_reason ? ': '.$invitation->takedown_reason : '' }}.</p>
                @elseif ($invitation->isPublished())
                    <p class="mt-3 text-sm text-emerald-800">&#9679; Live sejak {{ $invitation->published_at?->translatedFormat('d M Y H:i') }}.</p>
                    @unless ($invitation->hasActivePlan())
                        <p class="mt-2 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">Masa aktif paket habis — tamu melihat pesan "masa aktif berakhir". <a class="font-semibold underline" href="{{ route('invitations.checkout', $invitation) }}">Perpanjang</a></p>
                    @endunless
                    <button type="button" wire:click="unpublish" wire:confirm="Batalkan publikasi? Link akan berhenti bisa dibuka." class="mt-4 rounded-lg px-4 py-2 text-sm font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-50">Batalkan publikasi</button>
                @else
                    <p class="mt-3 text-sm text-stone-600">Undangan masih draf. Setelah dipublikasikan, link bisa dibuka oleh tamu.</p>
                    @unless ($invitation->hasActivePlan())
                        <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-900">Perlu paket aktif. <a href="{{ route('invitations.checkout', $invitation) }}" class="font-semibold underline">Bayar sekarang</a></p>
                    @endunless
                    @if ($publishErrors)
                        <ul class="mt-3 space-y-1 rounded-lg bg-red-50 p-3 text-xs text-red-800" role="alert">
                            @foreach ($publishErrors as $e)<li>&bull; {{ $e }}</li>@endforeach
                        </ul>
                    @endif
                    <button type="button" wire:click="publish" wire:loading.attr="disabled" wire:target="publish" class="mt-4 rounded-xl bg-rose-600 px-5 py-2.5 font-semibold text-white shadow hover:bg-rose-700 disabled:opacity-50" @disabled(! $invitation->hasActivePlan())>Publikasikan sekarang</button>
                @endif
            </div>
        </div>

        {{-- share --}}
        <div class="space-y-6">
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200" x-data>
                <h2 class="font-semibold">Bagikan</h2>
                @if ($url)
                    <div class="mt-3 flex gap-2">
                        <input readonly value="{{ $url }}" class="min-w-0 flex-1 rounded-lg border-stone-300 bg-stone-50 text-sm" aria-label="Link undangan" @focus="$el.select()">
                        <button type="button" @click="$copy(@js($url))" class="rounded-lg bg-stone-900 px-4 text-sm font-semibold text-white">Salin</button>
                    </div>
                    <p class="mt-2 text-xs text-stone-500">Untuk link personal per tamu (nama tampil di sampul) gunakan tab <a class="underline" href="{{ route('invitations.guests', $invitation) }}">Tamu</a> &mdash; {{ $guestCount }} tamu terdaftar.</p>
                    <div class="mt-5 flex flex-wrap items-center gap-5">
                        <img src="{{ route('invitations.qr', $invitation) }}?v={{ md5($url) }}" alt="QR code link undangan" width="160" height="160" class="rounded-xl ring-1 ring-stone-200">
                        <div class="space-y-2 text-sm">
                            <a href="{{ route('invitations.qr', ['invitation' => $invitation, 'download' => 1]) }}" class="block font-semibold text-rose-700 hover:underline">&darr; Unduh QR (SVG)</a>
                            @if ($invitation->isLive())
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="block font-semibold text-stone-700 hover:underline">Buka undangan &#8599;&#xFE0E;</a>
                            @endif
                        </div>
                    </div>
                @else
                    <p class="mt-3 text-sm text-stone-500">Simpan alamat undangan untuk mendapatkan link & QR code.</p>
                @endif
            </div>

            {{-- OG preview --}}
            <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Pratinjau saat dibagikan</h2>
                <p class="text-xs text-stone-500">Seperti yang terlihat di WhatsApp / media sosial (Open Graph). Halaman tidak diindeks mesin pencari (noindex).</p>
                <div class="mt-3 overflow-hidden rounded-xl bg-[#e7ffdb] p-2">
                    <div class="overflow-hidden rounded-lg bg-white/80">
                        @if ($cover)
                            <img src="{{ $cover->url('og') }}" alt="" class="aspect-[1200/630] w-full object-cover">
                        @else
                            <div class="flex aspect-[1200/630] items-center justify-center bg-stone-100 text-xs text-stone-400">Tambahkan foto sampul untuk gambar pratinjau</div>
                        @endif
                        <div class="p-3">
                            <p class="text-sm font-semibold">{{ ($invitation->isWedding() ? 'The Wedding of ' : '').$invitation->displayTitle() }}</p>
                            <p class="line-clamp-2 text-xs text-stone-600">{{ $invitation->firstEvent() ? $invitation->firstEvent()['start']->locale('id')->translatedFormat('l, d F Y') : '' }}</p>
                            <p class="text-xs text-stone-400">{{ parse_url(url('/'), PHP_URL_HOST) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
