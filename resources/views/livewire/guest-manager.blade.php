<div>
    <x-invitation-tabs :invitation="$invitation" active="guests" />

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8" x-data="{ toolTab: 'add' }">
        @unless ($invitation->slug)
            <div class="rounded-2xl bg-gold-soft p-4 text-sm text-ink ring-1 ring-gold/35">
                Atur alamat link undangan di tab <a href="{{ route('invitations.publish', $invitation) }}" class="font-semibold text-wine underline underline-offset-4">Publikasi</a> agar link personal tiap tamu bisa dibagikan.
            </div>
        @endunless

        {{-- Mobile tool switcher (hidden on lg where all 3 cards sit side by side) --}}
        <div class="grid grid-cols-3 gap-1.5 rounded-2xl bg-white p-1.5 text-xs ring-1 ring-ink/[0.08] lg:hidden">
            <button type="button" @click="toolTab = 'add'" :class="toolTab === 'add' ? 'bg-ink text-paper' : 'text-taupe'" class="min-h-[38px] rounded-xl font-semibold transition">{{ $editingId ? 'Edit Tamu' : 'Tambah' }}</button>
            <button type="button" @click="toolTab = 'csv'" :class="toolTab === 'csv' ? 'bg-ink text-paper' : 'text-taupe'" class="min-h-[38px] rounded-xl font-semibold transition">Impor CSV</button>
            <button type="button" @click="toolTab = 'wa'" :class="toolTab === 'wa' ? 'bg-ink text-paper' : 'text-taupe'" class="min-h-[38px] rounded-xl font-semibold transition">Pesan WA</button>
        </div>

        <div class="grid gap-5 lg:grid-cols-3">
            {{-- Add / Edit guest --}}
            <form wire:submit="saveGuest" :class="toolTab === 'add' || @js((bool) $editingId) ? 'block' : 'hidden lg:block'" class="card-atelier space-y-3.5 p-5">
                <div class="flex items-center justify-between">
                    <h2 class="font-serif text-xl font-semibold text-ink">{{ $editingId ? 'Edit tamu' : 'Tambah tamu' }}</h2>
                    <span class="rounded-full bg-paper px-2.5 py-0.5 text-[11px] font-semibold tabular-nums text-taupe ring-1 ring-ink/[0.08]">{{ $total }} / {{ number_format($max) }}</span>
                </div>
                <x-field label="Nama tamu" model="name" :live="false" maxlength="120" required />
                <x-field label="No. WhatsApp (opsional)" model="phone" :live="false" placeholder="0812xxxx" inputmode="tel" />
                <div>
                    <x-field label="Kategori (opsional)" model="category" :live="false" placeholder="Keluarga, Teman kantor…" list="guest-categories" maxlength="40" />
                    <datalist id="guest-categories">
                        @foreach ($categories as $c)<option wire:key="dl-{{ md5($c) }}" value="{{ $c }}"></option>@endforeach
                    </datalist>
                </div>
                <div class="flex gap-2 pt-1">
                    <button class="btn-wine !min-h-[42px] flex-1" wire:loading.attr="disabled" wire:target="saveGuest">{{ $editingId ? 'Simpan' : 'Tambah Tamu' }}</button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="btn-outline !min-h-[42px] !px-4">Batal</button>
                    @endif
                </div>
            </form>

            {{-- Import CSV --}}
            <form wire:submit="import" :class="toolTab === 'csv' ? 'block' : 'hidden lg:block'" class="card-atelier space-y-3.5 p-5">
                <h2 class="font-serif text-xl font-semibold text-ink">Impor CSV</h2>
                <p class="text-xs leading-relaxed text-taupe">Kolom: <code class="rounded bg-paper px-1.5 py-0.5 text-ink ring-1 ring-ink/[0.08]">nama, telepon, kategori</code>. Pemisah koma atau titik koma.</p>
                <a href="{{ route('guests.template') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-wine underline-offset-4 hover:underline">&darr; Unduh template CSV</a>
                <input type="file" wire:model="csv" accept=".csv,text/csv" class="block w-full text-xs text-taupe file:mr-2.5 file:rounded-full file:border-0 file:bg-ink file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-paper">
                @error('csv') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                <div wire:loading wire:target="csv" class="text-xs text-amber-700">Mengunggah file…</div>
                @if ($csv)
                    <button wire:key="import-ready" type="submit" wire:loading.attr="disabled" wire:target="import" class="btn-ink !min-h-[42px] w-full">
                        <span wire:loading.remove wire:target="import">Impor Daftar Tamu</span>
                        <span wire:loading wire:target="import">Mengimpor…</span>
                    </button>
                @else
                    <button wire:key="import-empty" type="button" disabled class="btn-ink !min-h-[42px] w-full">Impor Daftar Tamu</button>
                @endif
                @if ($importReport)
                    <p class="rounded-xl bg-emerald-50 p-3 text-xs text-emerald-800 ring-1 ring-emerald-200">
                        {{ $importReport['imported'] }} diimpor, {{ $importReport['skipped'] }} dilewati (kosong/duplikat).
                        @if ($importReport['limitHit']) <strong>Batas paket tercapai.</strong> @endif
                    </p>
                @endif
            </form>

            {{-- WA template --}}
            <form wire:submit="saveWaMessage" :class="toolTab === 'wa' ? 'block' : 'hidden lg:block'" class="card-atelier space-y-3.5 p-5">
                <h2 class="font-serif text-xl font-semibold text-ink">Template WhatsApp</h2>
                <p class="text-xs text-taupe">Gunakan <code class="rounded bg-paper px-1.5 py-0.5 text-ink ring-1 ring-ink/[0.08]">{nama}</code> dan <code class="rounded bg-paper px-1.5 py-0.5 text-ink ring-1 ring-ink/[0.08]">{link}</code>.</p>
                <textarea wire:model="waMessage" rows="6" maxlength="1500" class="input-atelier !min-h-[130px]" aria-label="Template pesan WhatsApp"></textarea>
                @error('waMessage') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                <div class="flex gap-2">
                    <button class="btn-ink !min-h-[42px] flex-1">Simpan</button>
                    <button type="button" wire:click="resetWaMessage" class="btn-outline !min-h-[42px] !px-4">Reset</button>
                </div>
            </form>
        </div>

        {{-- Guest List --}}
        <div class="card-atelier overflow-hidden" x-data>
            <div class="flex flex-col gap-3 border-b border-ink/[0.07] p-4 sm:flex-row sm:flex-wrap sm:items-center">
                <div class="flex flex-col gap-2 sm:flex-row sm:flex-1">
                    <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama / nomor…" aria-label="Cari tamu" class="input-atelier !min-h-[40px] flex-1 sm:max-w-xs">
                    <select wire:model.live="categoryFilter" class="input-atelier !min-h-[40px] w-full sm:w-44" aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $c)<option wire:key="cat-{{ md5($c) }}" value="{{ $c }}">{{ $c }}</option>@endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @disabled(! $invitation->slug) class="btn-outline !min-h-[38px] !px-3.5 !py-1.5 !text-xs"
                            @click="$wire.bulkLinks(false).then(t => t ? $copy(t) : null)">
                        Salin link {{ count($selected) ? '('.count($selected).')' : '(semua)' }}
                    </button>
                    <button type="button" @disabled(! $invitation->slug) class="btn-outline !min-h-[38px] !px-3.5 !py-1.5 !text-xs"
                            @click="$wire.bulkLinks(true).then(t => t ? $copy(t) : null)">Salin pesan</button>
                    @if (count($selected))
                        <button type="button" wire:click="deleteSelected" wire:confirm="Hapus {{ count($selected) }} tamu terpilih?" class="inline-flex min-h-[38px] items-center rounded-full bg-red-50 px-3.5 text-xs font-semibold text-red-700 ring-1 ring-red-200 hover:bg-red-100">Hapus ({{ count($selected) }})</button>
                    @endif
                </div>
            </div>

            {{-- Mobile native stacked cards (zero horizontal table scroll!) --}}
            <ul class="divide-y divide-ink/[0.07] md:hidden">
                @forelse ($guests as $guest)
                    @php $link = $invitation->publicUrl($guest); @endphp
                    <li wire:key="mguest-{{ $guest->id }}" class="space-y-3 p-4">
                        <div class="flex items-start gap-3">
                            <input type="checkbox" wire:model.live="selected" value="{{ $guest->id }}" class="mt-1 h-4 w-4 rounded border-ink/25 text-wine focus:ring-wine" aria-label="Pilih {{ $guest->name }}">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="truncate font-semibold text-ink">{{ $guest->name }}</p>
                                    @if ($guest->rsvp)
                                        <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-800 ring-1 ring-emerald-200">RSVP: {{ \App\Models\Rsvp::ATTENDANCE[$guest->rsvp->attendance] }}</span>
                                    @elseif ($guest->opened_at)
                                        <span class="rounded-full bg-sky-50 px-2 py-0.5 text-[11px] font-semibold text-sky-800 ring-1 ring-sky-200">Dibuka</span>
                                    @elseif ($guest->sent_at)
                                        <span class="rounded-full bg-linen px-2 py-0.5 text-[11px] font-semibold text-ink-soft">Terkirim</span>
                                    @else
                                        <span class="text-[11px] text-taupe-light">Belum dikirim</span>
                                    @endif
                                </div>
                                <div class="mt-0.5 flex flex-wrap items-center gap-2 text-xs text-taupe">
                                    <span>{{ $guest->phone ?: 'Tanpa nomor WA' }}</span>
                                    @if ($guest->category)
                                        <span class="rounded-full bg-paper px-2 py-0.5 text-[11px] ring-1 ring-ink/[0.08]">{{ $guest->category }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 pl-7">
                            @if ($link)
                                <a href="{{ $guest->whatsappUrl($waMessage, $link) }}" target="_blank" rel="noopener" wire:click="markSent('{{ $guest->id }}')"
                                   class="inline-flex min-h-[38px] flex-1 items-center justify-center gap-1.5 rounded-full bg-emerald-700 px-3.5 text-xs font-semibold text-white">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.3.4c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.4.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>
                                    Kirim WA
                                </a>
                                <button type="button" @click="$copy(@js($link))" class="inline-flex min-h-[38px] items-center rounded-full bg-paper px-3.5 text-xs font-semibold text-ink ring-1 ring-ink/[0.12]">Salin Link</button>
                            @endif
                            <button type="button" wire:click="edit('{{ $guest->id }}')" @click="toolTab = 'add'; window.scrollTo({ top: 0, behavior: 'smooth' })" class="inline-flex min-h-[38px] items-center rounded-full px-3 text-xs font-medium text-taupe hover:text-ink">Edit</button>
                            <button type="button" wire:click="delete('{{ $guest->id }}')" wire:confirm="Hapus {{ $guest->name }}?" class="inline-flex min-h-[38px] items-center rounded-full px-3 text-xs font-medium text-red-700">Hapus</button>
                        </div>
                    </li>
                @empty
                    <li class="px-4 py-12 text-center text-sm text-taupe">Belum ada tamu. Tambahkan manual atau impor dari CSV.</li>
                @endforelse
            </ul>

            {{-- Desktop clean table --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="min-w-full text-sm">
                    <thead class="bg-paper text-left text-[11px] font-semibold uppercase tracking-[0.14em] text-taupe">
                        <tr>
                            <th class="w-10 px-4 py-3"><span class="sr-only">Pilih</span></th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">WhatsApp</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink/[0.06]">
                        @forelse ($guests as $guest)
                            @php $link = $invitation->publicUrl($guest); @endphp
                            <tr wire:key="guest-{{ $guest->id }}" class="transition hover:bg-paper/70">
                                <td class="px-4 py-3"><input type="checkbox" wire:model.live="selected" value="{{ $guest->id }}" class="h-4 w-4 rounded border-ink/25 text-wine focus:ring-wine" aria-label="Pilih {{ $guest->name }}"></td>
                                <td class="px-4 py-3 font-semibold text-ink">{{ $guest->name }}</td>
                                <td class="px-4 py-3 tabular-nums text-taupe">{{ $guest->phone ?: '—' }}</td>
                                <td class="px-4 py-3">@if ($guest->category)<span class="rounded-full bg-paper px-2.5 py-0.5 text-xs text-ink-soft ring-1 ring-ink/[0.08]">{{ $guest->category }}</span>@endif</td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($guest->rsvp)
                                        <span class="rounded-full bg-emerald-50 px-2.5 py-0.5 font-semibold text-emerald-800 ring-1 ring-emerald-200">RSVP: {{ \App\Models\Rsvp::ATTENDANCE[$guest->rsvp->attendance] }}</span>
                                    @elseif ($guest->opened_at)
                                        <span class="rounded-full bg-sky-50 px-2.5 py-0.5 font-semibold text-sky-800 ring-1 ring-sky-200">Dibuka</span>
                                    @elseif ($guest->sent_at)
                                        <span class="rounded-full bg-linen px-2.5 py-0.5 font-semibold text-ink-soft">Terkirim</span>
                                    @else
                                        <span class="text-taupe-light">Belum dikirim</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @if ($link)
                                        <a href="{{ $guest->whatsappUrl($waMessage, $link) }}" target="_blank" rel="noopener" wire:click="markSent('{{ $guest->id }}')"
                                           class="inline-flex items-center gap-1 rounded-full bg-emerald-700 px-3 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-800">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.3.4c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.4.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>
                                            WhatsApp
                                        </a>
                                        <button type="button" @click="$copy(@js($link))" class="ml-1 rounded-full bg-white px-3 py-1.5 text-xs font-semibold text-ink ring-1 ring-ink/[0.12] hover:bg-paper">Salin link</button>
                                    @endif
                                    <button type="button" wire:click="edit('{{ $guest->id }}')" class="ml-1 rounded-full px-2.5 py-1.5 text-xs font-medium text-taupe hover:bg-paper hover:text-ink">Edit</button>
                                    <button type="button" wire:click="delete('{{ $guest->id }}')" wire:confirm="Hapus {{ $guest->name }}?" class="rounded-full px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-12 text-center text-taupe">Belum ada tamu. Tambahkan manual atau impor dari CSV.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-ink/[0.07] p-4">{{ $guests->links() }}</div>
        </div>
    </div>
</div>
