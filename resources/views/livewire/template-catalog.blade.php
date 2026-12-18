<div>
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-stone-900">Pilih template</h1>
                <p class="mt-1 text-stone-600">Klik pratinjau untuk melihat tampilan lengkap dengan data contoh.</p>
            </div>
            <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori">
                <button type="button" wire:click="$set('category', '')" role="tab" aria-selected="{{ $category === '' ? 'true' : 'false' }}"
                        @class(['rounded-full px-4 py-1.5 text-sm font-medium ring-1', 'bg-stone-900 text-white ring-stone-900' => $category === '', 'bg-white text-stone-700 ring-stone-200 hover:bg-stone-100' => $category !== ''])>Semua</button>
                @foreach ($categories as $cat)
                    <button type="button" wire:click="$set('category', @js($cat))" role="tab" aria-selected="{{ $category === $cat ? 'true' : 'false' }}"
                            @class(['rounded-full px-4 py-1.5 text-sm font-medium ring-1', 'bg-stone-900 text-white ring-stone-900' => $category === $cat, 'bg-white text-stone-700 ring-stone-200 hover:bg-stone-100' => $category !== $cat])>{{ $cat }}</button>
                @endforeach
            </div>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3" wire:loading.class="opacity-60">
            @forelse ($templates as $template)
                <article wire:key="tpl-{{ $template->component }}" class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:shadow-lg">
                    <button type="button" wire:click="showPreview('{{ $template->component }}')" class="relative block w-full bg-stone-100" aria-label="Pratinjau {{ $template->name }}">
                        <img src="{{ $template->thumbnailUrl() }}" alt="" width="300" height="400" loading="lazy" class="mx-auto aspect-[3/4] w-full object-cover transition duration-500 group-hover:scale-[1.02]">
                        @if ($template->is_premium)
                            <span class="absolute left-3 top-3 rounded-full bg-amber-400 px-2.5 py-0.5 text-xs font-bold text-amber-950">Premium</span>
                        @endif
                    </button>
                    <div class="flex items-start justify-between gap-3 p-4">
                        <div>
                            <h2 class="font-semibold text-stone-900">{{ $template->name }}</h2>
                            <p class="text-xs font-medium uppercase tracking-wide text-rose-600">{{ $template->category }}</p>
                            <p class="mt-1 line-clamp-2 text-sm text-stone-600">{{ $template->description }}</p>
                        </div>
                    </div>
                    <div class="flex gap-2 border-t border-stone-100 p-4 pt-3">
                        <button type="button" wire:click="showPreview('{{ $template->component }}')" class="flex-1 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-stone-700 ring-1 ring-stone-200 hover:bg-stone-50">Pratinjau</button>
                        <button type="button" wire:click="useTemplate('{{ $template->component }}')" wire:loading.attr="disabled" class="flex-1 rounded-lg bg-rose-600 px-3 py-2 text-sm font-semibold text-white hover:bg-rose-700">Gunakan</button>
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-stone-500">Belum ada template di kategori ini.</p>
            @endforelse
        </div>
    </div>

    {{-- Live preview modal with mobile (375px) / desktop toggle --}}
    @if ($previewTemplate)
        <div class="fixed inset-0 z-50 flex flex-col bg-stone-900/80 backdrop-blur-sm" role="dialog" aria-modal="true" aria-label="Pratinjau {{ $previewTemplate->name }}"
             x-data @keydown.escape.window="$wire.closePreview()">
            <div class="flex flex-wrap items-center justify-between gap-3 bg-white px-4 py-3 shadow">
                <div>
                    <p class="font-semibold">{{ $previewTemplate->name }} @if ($previewTemplate->is_premium)<span class="ml-1 rounded-full bg-amber-400 px-2 py-0.5 text-xs font-bold text-amber-950">Premium</span>@endif</p>
                    <p class="text-xs text-stone-500">Pratinjau dengan data contoh</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="flex rounded-lg bg-stone-100 p-1 text-sm" role="group" aria-label="Ukuran pratinjau">
                        <button type="button" wire:click="$set('mobile', true)" aria-pressed="{{ $mobile ? 'true' : 'false' }}" @class(['rounded-md px-3 py-1 font-medium', 'bg-white shadow' => $mobile])>Ponsel (375px)</button>
                        <button type="button" wire:click="$set('mobile', false)" aria-pressed="{{ $mobile ? 'false' : 'true' }}" @class(['rounded-md px-3 py-1 font-medium', 'bg-white shadow' => ! $mobile])>Desktop</button>
                    </div>
                    <button type="button" wire:click="useTemplate('{{ $previewTemplate->component }}')" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700">Gunakan template ini</button>
                    <button type="button" wire:click="closePreview" class="rounded-lg p-2 text-stone-500 hover:bg-stone-100" aria-label="Tutup pratinjau">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex flex-1 items-center justify-center overflow-auto p-4">
                <div @class(['h-full overflow-hidden bg-white shadow-2xl transition-all', 'w-[375px] max-h-[812px] rounded-[2.2rem] ring-8 ring-stone-950' => $mobile, 'w-full rounded-xl' => ! $mobile])>
                    <iframe src="{{ route('templates.preview', $previewTemplate) }}" title="Pratinjau {{ $previewTemplate->name }}" class="h-full w-full border-0" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    @endif
</div>
