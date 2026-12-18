@props(['invitation', 'active'])
@php
    $tabs = [
        'edit' => ['Editor', route('invitations.edit', $invitation)],
        'guests' => ['Tamu', route('invitations.guests', $invitation)],
        'checkout' => ['Pembayaran', route('invitations.checkout', $invitation)],
        'publish' => ['Publikasi', route('invitations.publish', $invitation)],
        'stats' => ['Statistik', route('invitations.stats', $invitation)],
    ];
    $statusColors = [
        'draft' => 'bg-gold-soft text-ink ring-1 ring-gold/30',
        'published' => 'bg-emerald-50 text-emerald-800 ring-1 ring-emerald-200',
        'taken_down' => 'bg-red-50 text-red-800 ring-1 ring-red-200',
    ];
    $statusLabels = ['draft' => 'Draf', 'published' => 'Dipublikasikan', 'taken_down' => 'Diturunkan admin'];
@endphp
<div class="border-b border-ink/[0.08] bg-white">
    <div class="mx-auto max-w-7xl px-4 pt-4 sm:px-6 sm:pt-5 lg:px-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1 text-xs font-medium text-taupe hover:text-ink">&larr; Undangan Saya</a>
                <h1 class="mt-0.5 truncate font-serif text-2xl font-semibold text-ink sm:text-[1.75rem]">{{ $invitation->displayTitle() }}</h1>
                <div class="mt-1.5 flex flex-wrap items-center gap-1.5 text-[11px]">
                    <span class="rounded-full px-2.5 py-0.5 font-semibold {{ $statusColors[$invitation->status] ?? '' }}">{{ $statusLabels[$invitation->status] ?? $invitation->status }}</span>
                    <span class="rounded-full bg-paper px-2.5 py-0.5 font-medium text-taupe ring-1 ring-ink/[0.08]">{{ $invitation->template->name }}</span>
                    @if ($invitation->hasActivePlan())
                        <span class="rounded-full bg-wine-soft px-2.5 py-0.5 font-semibold text-wine">{{ $invitation->plan->name }} &middot; s/d {{ $invitation->active_until->translatedFormat('d M Y') }}</span>
                    @else
                        <span class="rounded-full bg-linen px-2.5 py-0.5 font-medium text-taupe">Belum berbayar</span>
                    @endif
                </div>
            </div>
            @if ($invitation->isLive())
                <a href="{{ $invitation->publicUrl() }}" target="_blank" rel="noopener"
                   class="btn-ink !min-h-[38px] !px-4 !py-1.5 !text-xs">
                    Buka Undangan &#8599;&#xFE0E;
                </a>
            @endif
        </div>

        <nav class="no-scrollbar -mb-px -mx-4 mt-4 flex gap-5 overflow-x-auto px-4 text-sm sm:mx-0 sm:gap-7 sm:px-0" aria-label="Menu undangan">
            @foreach ($tabs as $key => [$label, $url])
                <a href="{{ $url }}"
                   @class([
                       'min-h-[42px] whitespace-nowrap border-b-2 pb-2.5 pt-1 text-sm font-semibold transition',
                       'border-wine text-wine' => $active === $key,
                       'border-transparent text-taupe hover:text-ink' => $active !== $key,
                   ])
                   @if ($active === $key) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</div>
