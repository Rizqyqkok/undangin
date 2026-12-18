<div>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        {{-- Editorial header --}}
        <div class="flex flex-col gap-5 border-b border-ink/[0.08] pb-6 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-wine">Katalog Kurasi</p>
                <h1 class="mt-1.5 font-serif text-3xl font-medium tracking-tight text-ink sm:text-4xl">Pilih desain undangan</h1>
                <p class="mt-1 text-sm text-taupe">Ketuk desain untuk melihat pratinjau interaktif penuh sebelum digunakan.</p>
            </div>

            {{-- Single-row swipeable category pills on mobile --}}
            <div class="no-scrollbar -mx-4 flex gap-2 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:overflow-visible sm:px-0 sm:pb-0" role="tablist" aria-label="Filter kategori">
                <button type="button" wire:click="$set('category', '')" role="tab" aria-selected="{{ $category === '' ? 'true' : 'false' }}"
                        @class([
                            'min-h-[38px] flex-none whitespace-nowrap rounded-full px-4 text-xs font-semibold tracking-wide transition',
                            'bg-ink text-paper' => $category === '',
                            'bg-white text-taupe ring-1 ring-ink/[0.12] hover:bg-linen/70 hover:text-ink' => $category !== '',
                        ])>Semua</button>
                @foreach ($categories as $cat)
                    <button type="button" wire:click="$set('category', @js($cat))" role="tab" aria-selected="{{ $category === $cat ? 'true' : 'false' }}"
                            @class([
                                'min-h-[38px] flex-none whitespace-nowrap rounded-full px-4 text-xs font-semibold tracking-wide transition',
                                'bg-ink text-paper' => $category === $cat,
                                'bg-white text-taupe ring-1 ring-ink/[0.12] hover:bg-linen/70 hover:text-ink' => $category !== $cat,
                            ])>{{ $cat }}</button>
                @endforeach
            </div>
        </div>

        {{-- Responsive boutique grid: 2 columns on phones, 3 on tablet/laptop, 4 on wide screens --}}
        <div class="mt-7 grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4" wire:loading.class="opacity-60">
            @forelse ($templates as $template)
                <article wire:key="tpl-{{ $template->component }}"
                         class="card-atelier group flex flex-col overflow-hidden transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
                    <button type="button" wire:click="showPreview('{{ $template->component }}')"
                            class="relative block w-full overflow-hidden bg-linen text-left"
                            aria-label="Pratinjau {{ $template->name }}">
                        <img src="{{ $template->thumbnailUrl() }}" alt="" width="300" height="400"
                             loading="{{ $loop->iteration <= 4 ? 'eager' : 'lazy' }}" decoding="async"
                             class="aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-[1.03]">
                        @if ($template->is_premium)
                            <span class="badge-premium absolute left-2 top-2 sm:left-3 sm:top-3">
                                <svg class="h-2.5 w-2.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.5 5.2 5.7.8-4.1 4 1 5.7L10 14.5l-5.1 2.7 1-5.7-4.1-4 5.7-.8L10 1.5z"/></svg>
                                Premium
                            </span>
                        @endif
                    </button>

                    <div class="flex flex-1 flex-col p-3 sm:p-4">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-wine sm:text-[11px]">{{ $template->category }}</p>
                        <h2 class="mt-0.5 truncate font-serif text-lg font-semibold leading-snug text-ink sm:text-xl">{{ $template->name }}</h2>
                        <p class="mt-1 hidden line-clamp-2 text-xs leading-relaxed text-taupe sm:block">{{ $template->description }}</p>

                        <div class="mt-3 flex gap-1.5 pt-2 sm:mt-auto sm:gap-2 sm:pt-3.5">
                            <button type="button" wire:click="showPreview('{{ $template->component }}')"
                                    class="min-h-[38px] flex-1 rounded-full bg-paper px-2.5 text-xs font-semibold text-ink ring-1 ring-ink/[0.12] transition hover:bg-linen active:scale-[0.98] sm:min-h-[40px] sm:px-3">
                                Pratinjau
                            </button>
                            <button type="button" wire:click="useTemplate('{{ $template->component }}')" wire:loading.attr="disabled"
                                    class="min-h-[38px] flex-1 rounded-full bg-ink px-2.5 text-xs font-semibold text-paper transition hover:bg-wine active:scale-[0.98] disabled:opacity-50 sm:min-h-[40px] sm:px-3">
                                Pakai
                            </button>
                        </div>
                    </div>
                </article>
            @empty
                <div class="card-atelier col-span-full py-16 text-center">
                    <p class="font-serif text-xl text-ink">Belum ada template di kategori ini</p>
                    <button type="button" wire:click="$set('category', '')" class="btn-outline mt-4 !min-h-[40px] !text-xs">Tampilkan semua template</button>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Edge-to-edge full-screen preview on phones, framed studio preview on desktop --}}
    @if ($previewTemplate)
        <div class="fixed inset-0 z-50 flex h-[100dvh] flex-col bg-ink/85" role="dialog" aria-modal="true" aria-label="Pratinjau {{ $previewTemplate->name }}"
             x-data @keydown.escape.window="$wire.closePreview()">
            <div class="flex items-center justify-between gap-2 border-b border-ink/10 bg-paper px-3 py-2.5 sm:px-5 sm:py-3">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="truncate font-serif text-lg font-semibold text-ink sm:text-xl">{{ $previewTemplate->name }}</p>
                        @if ($previewTemplate->is_premium)
                            <span class="badge-premium !text-[10px]">Premium</span>
                        @endif
                    </div>
                    <p class="hidden text-xs text-taupe sm:block">Pratinjau interaktif dengan data contoh</p>
                </div>

                <div class="flex flex-none items-center gap-2">
                    <div class="hidden rounded-full bg-linen p-1 text-xs sm:flex" role="group" aria-label="Ukuran pratinjau">
                        <button type="button" wire:click="$set('mobile', true)" aria-pressed="{{ $mobile ? 'true' : 'false' }}"
                                @class(['rounded-full px-3 py-1.5 font-semibold transition', 'bg-white text-ink shadow-sm' => $mobile, 'text-taupe hover:text-ink' => ! $mobile])>Ponsel</button>
                        <button type="button" wire:click="$set('mobile', false)" aria-pressed="{{ $mobile ? 'false' : 'true' }}"
                                @class(['rounded-full px-3 py-1.5 font-semibold transition', 'bg-white text-ink shadow-sm' => ! $mobile, 'text-taupe hover:text-ink' => $mobile])>Desktop</button>
                    </div>
                    <button type="button" wire:click="useTemplate('{{ $previewTemplate->component }}')"
                            class="btn-wine !min-h-[38px] !px-4 !py-1.5 !text-xs sm:!min-h-[40px] sm:!px-5">
                        Gunakan
                    </button>
                    <button type="button" wire:click="closePreview"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white text-ink ring-1 ring-ink/[0.12] transition hover:bg-linen sm:h-10 sm:w-10"
                            aria-label="Tutup pratinjau">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex flex-1 items-center justify-center overflow-hidden p-0 sm:p-5">
                <div @class([
                    'h-full w-full overflow-hidden bg-white transition-all',
                    'sm:h-full sm:max-h-[820px] sm:w-[390px] sm:rounded-[2.2rem] sm:shadow-2xl sm:ring-[10px] sm:ring-[#120f0d]' => $mobile,
                    'sm:rounded-2xl sm:shadow-2xl' => ! $mobile,
                ])>
                    <iframe src="{{ route('templates.preview', $previewTemplate) }}" title="Pratinjau {{ $previewTemplate->name }}" class="h-full w-full border-0"></iframe>
                </div>
            </div>
        </div>
    @endif
</div>
