<div>
    <x-invitation-tabs :invitation="$invitation" active="stats" />

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <dl class="grid grid-cols-2 gap-4 md:grid-cols-4 lg:grid-cols-6">
            @foreach ([
                ['Dilihat', $stats['views'], 'pengunjung unik/hari'],
                ['Tamu dibuka', $stats['opened'].' / '.$stats['guests'], $stats['sent'].' terkirim via WA'],
                ['Hadir', $stats['yes'], $stats['pax'].' orang total'],
                ['Tidak hadir', $stats['no'], null],
                ['Ragu', $stats['maybe'], null],
                ['Ucapan', $stats['wishes'], null],
            ] as [$label, $value, $sub])
                <div class="rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
                    <dt class="text-xs font-medium uppercase tracking-wide text-stone-500">{{ $label }}</dt>
                    <dd class="mt-1 text-2xl font-bold">{{ $value }}</dd>
                    @if ($sub)<dd class="text-xs text-stone-500">{{ $sub }}</dd>@endif
                </div>
            @endforeach
        </dl>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- RSVP --}}
            <section class="rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
                <div class="flex items-center justify-between border-b border-stone-100 p-4">
                    <h2 class="font-semibold">RSVP</h2>
                    <a href="{{ route('invitations.rsvps.export', $invitation) }}" class="rounded-lg bg-stone-900 px-3 py-1.5 text-sm font-semibold text-white">&darr; Ekspor CSV</a>
                </div>
                <ul class="divide-y divide-stone-100">
                    @forelse ($rsvps as $r)
                        <li wire:key="r-{{ $r->id }}" class="flex items-center justify-between gap-3 px-4 py-3 text-sm">
                            <div>
                                <p class="font-medium">{{ $r->name }} @if ($r->guest)<span class="ml-1 rounded bg-stone-100 px-1.5 text-[10px] text-stone-600">tamu terdaftar</span>@endif</p>
                                <p class="text-xs text-stone-500">{{ $r->updated_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <span @class(['rounded-full px-2 py-0.5 text-xs font-semibold', 'bg-emerald-100 text-emerald-800' => $r->attendance === 'yes', 'bg-red-100 text-red-700' => $r->attendance === 'no', 'bg-amber-100 text-amber-800' => $r->attendance === 'maybe'])>
                                {{ \App\Models\Rsvp::ATTENDANCE[$r->attendance] }}@if ($r->attendance === 'yes') · {{ $r->pax }} org @endif
                            </span>
                        </li>
                    @empty
                        <li class="px-4 py-10 text-center text-sm text-stone-500">Belum ada RSVP.</li>
                    @endforelse
                </ul>
                <div class="border-t border-stone-100 p-4">{{ $rsvps->links() }}</div>
            </section>

            {{-- Wishes moderation --}}
            <section class="rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-100 p-4">
                    <h2 class="font-semibold">Moderasi ucapan</h2>
                    <select wire:model.live="wishFilter" class="rounded-lg border-stone-300 text-sm" aria-label="Filter ucapan">
                        <option value="all">Semua</option>
                        <option value="visible">Ditampilkan</option>
                        <option value="hidden">Disembunyikan</option>
                    </select>
                </div>
                <ul class="divide-y divide-stone-100">
                    @forelse ($wishes as $w)
                        <li wire:key="w-{{ $w->id }}" @class(['px-4 py-3 text-sm', 'bg-stone-50 opacity-70' => ! $w->is_visible])>
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-medium">{{ $w->name }} <span class="text-xs font-normal text-stone-500">· {{ $w->created_at->locale('id')->diffForHumans() }}</span></p>
                                    <p class="mt-1 whitespace-pre-line break-words text-stone-700">{{ $w->message }}</p>
                                </div>
                                <div class="flex flex-none gap-1">
                                    <button type="button" wire:click="toggleWish('{{ $w->id }}')" class="rounded-lg px-2 py-1 text-xs font-semibold ring-1 ring-stone-200 hover:bg-white">{{ $w->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    <button type="button" wire:click="deleteWish('{{ $w->id }}')" wire:confirm="Hapus ucapan ini?" class="rounded-lg px-2 py-1 text-xs font-semibold text-red-600 hover:bg-red-50">Hapus</button>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="px-4 py-10 text-center text-sm text-stone-500">Belum ada ucapan.</li>
                    @endforelse
                </ul>
                <div class="border-t border-stone-100 p-4">{{ $wishes->links() }}</div>
            </section>
        </div>
    </div>
</div>
