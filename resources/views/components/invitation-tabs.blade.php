@props(['invitation', 'active'])
@php
    $tabs = [
        'edit' => ['Editor', route('invitations.edit', $invitation)],
        'guests' => ['Tamu', route('invitations.guests', $invitation)],
        'checkout' => ['Pembayaran', route('invitations.checkout', $invitation)],
        'publish' => ['Publikasi', route('invitations.publish', $invitation)],
        'stats' => ['Statistik', route('invitations.stats', $invitation)],
    ];
    $statusColors = ['draft' => 'bg-amber-100 text-amber-800', 'published' => 'bg-emerald-100 text-emerald-800', 'taken_down' => 'bg-red-100 text-red-800'];
    $statusLabels = ['draft' => 'Draf', 'published' => 'Dipublikasikan', 'taken_down' => 'Diturunkan admin'];
@endphp
<div class="border-b border-stone-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 pt-5 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="min-w-0">
                <a href="{{ route('dashboard') }}" class="text-xs font-medium text-stone-500 hover:text-stone-700">&larr; Undangan Saya</a>
                <h1 class="truncate text-xl font-bold text-stone-900">{{ $invitation->displayTitle() }}</h1>
                <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                    <span class="rounded-full px-2 py-0.5 font-semibold {{ $statusColors[$invitation->status] ?? '' }}">{{ $statusLabels[$invitation->status] ?? $invitation->status }}</span>
                    <span class="text-stone-500">Template: {{ $invitation->template->name }}</span>
                    @if ($invitation->hasActivePlan())
                        <span class="rounded-full bg-rose-50 px-2 py-0.5 font-semibold text-rose-700">{{ $invitation->plan->name }} &middot; aktif s/d {{ $invitation->active_until->translatedFormat('d M Y') }}</span>
                    @else
                        <span class="rounded-full bg-stone-100 px-2 py-0.5 font-semibold text-stone-600">Belum berbayar</span>
                    @endif
                </div>
            </div>
            @if ($invitation->isLive())
                <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener" class="rounded-full bg-stone-900 px-4 py-2 text-sm font-semibold text-white hover:bg-stone-700">Buka undangan &#8599;&#xFE0E;</a>
            @endif
        </div>
        <nav class="-mb-px mt-4 flex gap-6 overflow-x-auto text-sm" aria-label="Menu undangan">
            @foreach ($tabs as $key => [$label, $url])
                <a href="{{ $url }}"
                   @class(['whitespace-nowrap border-b-2 pb-3 font-medium', 'border-rose-600 text-rose-700' => $active === $key, 'border-transparent text-stone-500 hover:text-stone-800' => $active !== $key])
                   @if ($active === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</div>
