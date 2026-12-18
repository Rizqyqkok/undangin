<div>
    <x-invitation-tabs :invitation="$invitation" active="stats" />

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-6 sm:px-6 lg:px-8">
        <dl class="grid grid-cols-2 gap-3 sm:gap-4 md:grid-cols-3 lg:grid-cols-6">
            @foreach ([
                ['Dilihat', $stats['views'], 'pengunjung unik/hari'],
                ['Tamu dibuka', $stats['opened'].' / '.$stats['guests'], $stats['sent'].' terkirim via WA'],
                ['Hadir', $stats['yes'], $stats['pax'].' orang total'],
                ['Tidak hadir', $stats['no'], null],
                ['Ragu', $stats['maybe'], null],
                ['Ucapan', $stats['wishes'], null],
            ] as [$label, $value, $sub])
                <div class="card-atelier p-4">
                    <dt class="text-[11px] font-semibold uppercase tracking-[0.14em] text-taupe-light">{{ $label }}</dt>
                    <dd class="mt-1.5 font-serif text-3xl font-semibold tabular-nums text-ink">{{ $value }}</dd>
                    @if ($sub)<dd class="mt-0.5 text-[11px] text-taupe">{{ $sub }}</dd>@endif
                </div>
            @endforeach
        </dl>

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- RSVP --}}
            <section class="card-atelier overflow-hidden">
                <div class="flex items-center justify-between border-b border-ink/[0.07] p-4 sm:px-5">
                    <h2 class="font-serif text-2xl font-medium text-ink">Konfirmasi RSVP</h2>
                    <a href="{{ route('invitations.rsvps.export', $invitation) }}" class="btn-ink !min-h-[36px] !px-4 !py-1.5 !text-xs">&darr; Ekspor CSV</a>
                </div>
                <ul class="divide-y divide-ink/[0.06]">
                    @forelse ($rsvps as $r)
                        <li wire:key="r-{{ $r->id }}" class="flex items-center justify-between gap-3 px-4 py-3.5 text-sm sm:px-5">
                            <div class="min-w-0">
                                <p class="truncate font-semibold text-ink">{{ $r->name }} @if ($r->guest)<span class="ml-1 rounded-full bg-paper px-2 py-0.5 text-[10px] font-medium text-taupe ring-1 ring-ink/[0.08]">terdaftar</span>@endif</p>
                                <p class="text-xs text-taupe-light">{{ $r->updated_at->locale('id')->diffForHumans() }}</p>
                            </div>
                            <span @class([
                                'flex-none rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
                                'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200' => $r->attendance === 'yes',
                                'bg-red-50 text-red-700 ring-1 ring-red-200' => $r->attendance === 'no',
                                'bg-gold-soft text-ink ring-1 ring-gold/30' => $r->attendance === 'maybe',
                            ])>
                                {{ \App\Models\Rsvp::ATTENDANCE[$r->attendance] }}@if ($r->attendance === 'yes') · {{ $r->pax }} org @endif
                            </span>
                        </li>
                    @empty
                        <li class="px-4 py-12 text-center text-sm text-taupe">Belum ada konfirmasi RSVP.</li>
                    @endforelse
                </ul>
                <div class="border-t border-ink/[0.07] p-4">{{ $rsvps->links() }}</div>
            </section>

            {{-- Wishes Moderation --}}
            <section class="card-atelier overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-ink/[0.07] p-4 sm:px-5">
                    <h2 class="font-serif text-2xl font-medium text-ink">Moderasi ucapan</h2>
                    <select wire:model.live="wishFilter" class="input-atelier !min-h-[36px] !w-auto !py-1 !text-xs" aria-label="Filter ucapan">
                        <option value="all">Semua</option>
                        <option value="visible">Ditampilkan</option>
                        <option value="hidden">Disembunyikan</option>
                    </select>
                </div>
                <ul class="divide-y divide-ink/[0.06]">
                    @forelse ($wishes as $w)
                        <li wire:key="w-{{ $w->id }}" @class(['px-4 py-3.5 text-sm sm:px-5', 'bg-paper/80 opacity-70' => ! $w->is_visible])>
                            <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                <div class="min-w-0">
                                    <p class="font-semibold text-ink">{{ $w->name }} <span class="text-xs font-normal text-taupe-light">&middot; {{ $w->created_at->locale('id')->diffForHumans() }}</span></p>
                                    <p class="mt-1 whitespace-pre-line break-words text-sm text-ink-soft">{{ $w->message }}</p>
                                </div>
                                <div class="flex flex-none gap-1.5">
                                    <button type="button" wire:click="toggleWish('{{ $w->id }}')" class="min-h-[32px] rounded-full bg-white px-3 text-xs font-semibold text-ink ring-1 ring-ink/[0.12] hover:bg-paper">{{ $w->is_visible ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                    <button type="button" wire:click="deleteWish('{{ $w->id }}')" wire:confirm="Hapus ucapan ini?" class="min-h-[32px] rounded-full px-3 text-xs font-semibold text-red-700 hover:bg-red-50">Hapus</button>
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="px-4 py-12 text-center text-sm text-taupe">Belum ada ucapan masuk.</li>
                    @endforelse
                </ul>
                <div class="border-t border-ink/[0.07] p-4">{{ $wishes->links() }}</div>
            </section>
        </div>
    </div>
</div>
