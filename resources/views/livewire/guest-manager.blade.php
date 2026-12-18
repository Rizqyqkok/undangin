<div>
    <x-invitation-tabs :invitation="$invitation" active="guests" />

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        @unless ($invitation->slug)
            <div class="rounded-xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
                Atur alamat link undangan di tab <a href="{{ route('invitations.publish', $invitation) }}" class="font-semibold underline">Publikasi</a> agar link personal tiap tamu bisa dibuat.
            </div>
        @endunless

        <div class="grid gap-6 lg:grid-cols-3">
            {{-- add / edit --}}
            <form wire:submit="saveGuest" class="space-y-3 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">{{ $editingId ? 'Edit tamu' : 'Tambah tamu' }}</h2>
                <x-field label="Nama" model="name" :live="false" maxlength="120" required />
                <x-field label="No. WhatsApp (opsional)" model="phone" :live="false" placeholder="0812xxxx" inputmode="tel" />
                <div>
                    <x-field label="Kategori (opsional)" model="category" :live="false" placeholder="Keluarga, Teman kantor…" list="guest-categories" maxlength="40" />
                    <datalist id="guest-categories">
                        @foreach ($categories as $c)<option wire:key="dl-{{ md5($c) }}" value="{{ $c }}"></option>@endforeach
                    </datalist>
                </div>
                <div class="flex gap-2">
                    <button class="flex-1 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700" wire:loading.attr="disabled" wire:target="saveGuest">{{ $editingId ? 'Simpan' : 'Tambah' }}</button>
                    @if ($editingId)
                        <button type="button" wire:click="cancelEdit" class="rounded-lg px-4 py-2 text-sm ring-1 ring-stone-200">Batal</button>
                    @endif
                </div>
                <p class="text-xs text-stone-500">{{ $total }} / {{ number_format($max) }} tamu</p>
            </form>

            {{-- import --}}
            <form wire:submit="import" class="space-y-3 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Impor CSV</h2>
                <p class="text-sm text-stone-600">Kolom: <code class="rounded bg-stone-100 px-1">nama, telepon, kategori</code>. Pemisah koma atau titik koma.</p>
                <a href="{{ route('guests.template') }}" class="inline-block text-sm font-semibold text-rose-700 hover:underline">&darr; Unduh template CSV</a>
                <input type="file" wire:model="csv" accept=".csv,text/csv" class="block w-full text-sm file:mr-2 file:rounded-full file:border-0 file:bg-rose-100 file:px-3 file:py-1.5 file:text-rose-700">
                @error('csv') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <div wire:loading wire:target="csv" class="text-xs text-amber-600">Mengunggah file…</div>
                @if ($csv)
                    <button wire:key="import-ready" type="submit" wire:loading.attr="disabled" wire:target="import" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">
                        <span wire:loading.remove wire:target="import">Impor</span>
                        <span wire:loading wire:target="import">Mengimpor…</span>
                    </button>
                @else
                    <button wire:key="import-empty" type="button" disabled class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white opacity-50">Impor</button>
                @endif
                @if ($importReport)
                    <p class="rounded-lg bg-emerald-50 p-3 text-xs text-emerald-800">
                        {{ $importReport['imported'] }} diimpor, {{ $importReport['skipped'] }} dilewati (kosong/duplikat).
                        @if ($importReport['limitHit']) <strong>Batas paket tercapai.</strong> @endif
                    </p>
                @endif
            </form>

            {{-- WA template --}}
            <form wire:submit="saveWaMessage" class="space-y-3 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                <h2 class="font-semibold">Template pesan WhatsApp</h2>
                <p class="text-xs text-stone-500">Gunakan <code class="rounded bg-stone-100 px-1">{nama}</code> dan <code class="rounded bg-stone-100 px-1">{link}</code>.</p>
                <textarea wire:model="waMessage" rows="7" maxlength="1500" class="block w-full rounded-lg border-stone-300 text-sm" aria-label="Template pesan WhatsApp"></textarea>
                @error('waMessage') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                <div class="flex gap-2">
                    <button class="flex-1 rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white">Simpan</button>
                    <button type="button" wire:click="resetWaMessage" class="rounded-lg px-3 py-2 text-sm ring-1 ring-stone-200">Reset</button>
                </div>
            </form>
        </div>

        {{-- list --}}
        <div class="rounded-2xl bg-white shadow-sm ring-1 ring-stone-200" x-data>
            <div class="flex flex-wrap items-center gap-3 border-b border-stone-100 p-4">
                <input type="search" wire:model.live.debounce.400ms="search" placeholder="Cari nama / nomor…" aria-label="Cari tamu" class="w-56 rounded-lg border-stone-300 text-sm">
                <select wire:model.live="categoryFilter" class="rounded-lg border-stone-300 text-sm" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)<option wire:key="cat-{{ md5($c) }}" value="{{ $c }}">{{ $c }}</option>@endforeach
                </select>
                <div class="ml-auto flex flex-wrap gap-2">
                    <button type="button" @disabled(! $invitation->slug) class="rounded-lg bg-white px-3 py-2 text-sm font-semibold ring-1 ring-stone-200 hover:bg-stone-50 disabled:opacity-40"
                            @click="$wire.bulkLinks(false).then(t => t ? $copy(t) : null)">
                        Salin link {{ count($selected) ? '('.count($selected).' dipilih)' : '(semua)' }}
                    </button>
                    <button type="button" @disabled(! $invitation->slug) class="rounded-lg bg-white px-3 py-2 text-sm font-semibold ring-1 ring-stone-200 hover:bg-stone-50 disabled:opacity-40"
                            @click="$wire.bulkLinks(true).then(t => t ? $copy(t) : null)">Salin pesan</button>
                    @if (count($selected))
                        <button type="button" wire:click="deleteSelected" wire:confirm="Hapus {{ count($selected) }} tamu terpilih?" class="rounded-lg px-3 py-2 text-sm font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-50">Hapus terpilih</button>
                    @endif
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-stone-50 text-left text-xs uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="w-10 px-4 py-3"><span class="sr-only">Pilih</span></th>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">WhatsApp</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($guests as $guest)
                            @php $link = $invitation->publicUrl($guest); @endphp
                            <tr wire:key="guest-{{ $guest->id }}" class="hover:bg-stone-50/60">
                                <td class="px-4 py-3"><input type="checkbox" wire:model.live="selected" value="{{ $guest->id }}" class="rounded border-stone-300 text-rose-600" aria-label="Pilih {{ $guest->name }}"></td>
                                <td class="px-4 py-3 font-medium">{{ $guest->name }}</td>
                                <td class="px-4 py-3 text-stone-600">{{ $guest->phone ?: '—' }}</td>
                                <td class="px-4 py-3">@if ($guest->category)<span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs">{{ $guest->category }}</span>@endif</td>
                                <td class="px-4 py-3 text-xs">
                                    @if ($guest->rsvp)
                                        <span class="rounded-full bg-emerald-100 px-2 py-0.5 font-semibold text-emerald-800">RSVP: {{ \App\Models\Rsvp::ATTENDANCE[$guest->rsvp->attendance] }}</span>
                                    @elseif ($guest->opened_at)
                                        <span class="rounded-full bg-sky-100 px-2 py-0.5 font-semibold text-sky-800">Dibuka</span>
                                    @elseif ($guest->sent_at)
                                        <span class="rounded-full bg-stone-100 px-2 py-0.5 font-semibold text-stone-700">Terkirim</span>
                                    @else
                                        <span class="text-stone-400">Belum dikirim</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    @if ($link)
                                        <a href="{{ $guest->whatsappUrl($waMessage, $link) }}" target="_blank" rel="noopener" wire:click="markSent('{{ $guest->id }}')"
                                           class="inline-flex items-center gap-1 rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.1-4.5-3.9-4.7-4.1-.1-.2-1.1-1.5-1.1-2.8s.7-2 1-2.3c.2-.3.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 2c.1.2.1.4 0 .5l-.4.6-.3.4c-.1.1-.3.3-.1.6.2.3.7 1.2 1.6 1.9 1.1.9 2 1.2 2.3 1.4.3.1.5.1.6-.1l.9-1c.2-.3.4-.2.6-.1l1.9.9c.3.1.5.2.5.3.1.2.1.7-.1 1.3z"/></svg>
                                            WhatsApp
                                        </a>
                                        <button type="button" @click="$copy(@js($link))" class="rounded-lg px-2.5 py-1.5 text-xs font-semibold ring-1 ring-stone-200 hover:bg-white">Salin link</button>
                                    @endif
                                    <button type="button" wire:click="edit('{{ $guest->id }}')" class="rounded-lg px-2 py-1.5 text-xs text-stone-600 hover:bg-stone-100">Edit</button>
                                    <button type="button" wire:click="delete('{{ $guest->id }}')" wire:confirm="Hapus {{ $guest->name }}?" class="rounded-lg px-2 py-1.5 text-xs text-red-600 hover:bg-red-50">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-4 py-10 text-center text-stone-500">Belum ada tamu. Tambahkan manual atau impor dari CSV.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-stone-100 p-4">{{ $guests->links() }}</div>
        </div>
    </div>
</div>
