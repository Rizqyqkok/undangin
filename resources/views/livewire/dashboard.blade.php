<div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-stone-900">Undangan Saya</h1>
            <p class="text-sm text-stone-600">Kelola undangan, tamu, pembayaran, dan statistik.</p>
        </div>
        <a href="{{ route('templates.index') }}" class="rounded-full bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-rose-700">+ Buat undangan baru</a>
    </div>

    @if ($invitations->isEmpty())
        <div class="mt-10 rounded-2xl border-2 border-dashed border-stone-300 bg-white p-12 text-center">
            <p class="text-lg font-semibold">Belum ada undangan</p>
            <p class="mt-1 text-stone-600">Mulai dengan memilih template favorit Anda.</p>
            <a href="{{ route('templates.index') }}" class="mt-6 inline-block rounded-full bg-stone-900 px-5 py-2.5 text-sm font-semibold text-white">Lihat template</a>
        </div>
    @else
        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            @foreach ($invitations as $inv)
                @php
                    $orderBadge = match ($inv->latest_order_status) {
                        'paid' => ['Lunas', 'bg-emerald-100 text-emerald-800'],
                        'pending' => ['Menunggu pembayaran', 'bg-amber-100 text-amber-800'],
                        'expired' => ['Pembayaran kedaluwarsa', 'bg-stone-100 text-stone-600'],
                        'failed' => ['Pembayaran gagal', 'bg-red-100 text-red-700'],
                        default => ['Belum dibayar', 'bg-stone-100 text-stone-600'],
                    };
                    $statusBadge = match ($inv->status) {
                        'published' => $inv->hasActivePlan() ? ['Live', 'bg-emerald-600 text-white'] : ['Masa aktif habis', 'bg-red-100 text-red-700'],
                        'taken_down' => ['Diturunkan admin', 'bg-red-600 text-white'],
                        default => ['Draf', 'bg-amber-100 text-amber-800'],
                    };
                @endphp
                <article wire:key="inv-{{ $inv->id }}" class="flex gap-4 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-stone-200">
                    <img src="{{ $inv->template->thumbnailUrl() }}" alt="" width="96" height="128" class="h-32 w-24 flex-none rounded-xl object-cover ring-1 ring-stone-200">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $statusBadge[1] }}">{{ $statusBadge[0] }}</span>
                            <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $orderBadge[1] }}">{{ $orderBadge[0] }}</span>
                            @if ($inv->plan)
                                <span class="text-xs text-stone-500">{{ $inv->plan->name }} · s/d {{ $inv->active_until?->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <h2 class="mt-1 truncate text-lg font-semibold">{{ $inv->displayTitle() }}</h2>
                        <p class="truncate text-xs text-stone-500">{{ $inv->template->name }} · {{ $inv->slug ? url($inv->slug) : 'Link belum diatur' }}</p>
                        <dl class="mt-3 grid grid-cols-4 gap-2 text-center text-xs">
                            <div class="rounded-lg bg-stone-50 p-2"><dt class="text-stone-500">Dilihat</dt><dd class="text-base font-bold">{{ number_format($inv->views_count) }}</dd></div>
                            <div class="rounded-lg bg-stone-50 p-2"><dt class="text-stone-500">Tamu</dt><dd class="text-base font-bold">{{ $inv->guests_count }}</dd></div>
                            <div class="rounded-lg bg-stone-50 p-2"><dt class="text-stone-500">Hadir</dt><dd class="text-base font-bold">{{ $inv->rsvp_yes_count }}<span class="text-xs font-normal text-stone-500">/{{ $inv->rsvps_count }}</span></dd></div>
                            <div class="rounded-lg bg-stone-50 p-2"><dt class="text-stone-500">Ucapan</dt><dd class="text-base font-bold">{{ $inv->wishes_count }}</dd></div>
                        </dl>
                        <div class="mt-3 flex flex-wrap gap-2 text-sm">
                            <a href="{{ route('invitations.edit', $inv) }}" class="rounded-lg bg-stone-900 px-3 py-1.5 font-semibold text-white">Edit</a>
                            <a href="{{ route('invitations.guests', $inv) }}" class="rounded-lg px-3 py-1.5 font-medium ring-1 ring-stone-200 hover:bg-stone-50">Tamu</a>
                            @unless ($inv->hasActivePlan())
                                <a href="{{ route('invitations.checkout', $inv) }}" class="rounded-lg bg-rose-600 px-3 py-1.5 font-semibold text-white">Bayar</a>
                            @endunless
                            <a href="{{ route('invitations.publish', $inv) }}" class="rounded-lg px-3 py-1.5 font-medium ring-1 ring-stone-200 hover:bg-stone-50">Publikasi</a>
                            <a href="{{ route('invitations.stats', $inv) }}" class="rounded-lg px-3 py-1.5 font-medium ring-1 ring-stone-200 hover:bg-stone-50">Statistik</a>
                            @unless ($inv->isPublished())
                                <button type="button" wire:click="delete('{{ $inv->id }}')" wire:confirm="Hapus undangan ini? Tindakan ini tidak dapat dibatalkan."
                                        class="rounded-lg px-3 py-1.5 font-medium text-red-600 hover:bg-red-50">Hapus</button>
                            @endunless
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
