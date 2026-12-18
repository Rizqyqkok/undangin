@props(['inv', 'ctx', 'class' => ''])
@php
    $guest = $ctx['guest'] ?? null;
    $interactive = $ctx['mode'] === 'public';
    $wishes = $ctx['wishes'] ?? collect();
@endphp
@if ($inv->sectionEnabled('wishes'))
    <section id="wishes" class="inv-section {{ $class }}">
        <h2 class="inv-heading" data-animate="fade-up">Ucapan &amp; Doa</h2>
        <p class="inv-sub" data-animate="fade-up">Kirimkan doa dan ucapan terbaik Anda.</p>
        <div class="inv-card" data-animate="fade-up"
             x-data="wishes({ interactive: @js($interactive), listUrl: @js($ctx['urls']['wishes_list']), hasMore: @js($ctx['wishes_has_more'] ?? false) })">
            <form class="inv-form js-only" method="POST" action="{{ $ctx['urls']['wishes'] }}" @submit.prevent="submit($el)" novalidate>
                <input type="hidden" name="_token" value="">
                <input type="hidden" name="to" value="{{ $guest?->token }}">
                <div class="inv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div>
                    <label class="inv-label" for="wish-name">Nama</label>
                    <input id="wish-name" class="inv-input" name="name" value="{{ $guest?->name }}" maxlength="80" required autocomplete="name">
                </div>
                <div>
                    <label class="inv-label" for="wish-message">Ucapan</label>
                    <textarea id="wish-message" class="inv-input" name="message" maxlength="500" required x-ref="message"></textarea>
                </div>
                <p class="inv-alert" x-show="message" x-text="message" x-cloak role="status"></p>
                <p class="inv-alert inv-alert--error" x-show="error" x-text="error" x-cloak role="alert"></p>
                <button class="inv-btn" type="submit" :disabled="busy"><span x-text="busy ? 'Mengirim…' : 'Kirim Ucapan'">Kirim Ucapan</span></button>
            </form>

            <div class="inv-wishes" aria-live="polite">
                <template x-for="w in added" :key="w.id">
                    <article class="inv-wish"><b x-text="w.name"></b><time x-text="w.time"></time><p x-text="w.message"></p></article>
                </template>
                @forelse ($wishes as $wish)
                    <article class="inv-wish">
                        <b>{{ $wish->name }}</b>
                        <time datetime="{{ $wish->created_at?->toIso8601String() }}">{{ $wish->created_at?->locale('id')->diffForHumans() }}</time>
                        <p>{{ $wish->message }}</p>
                    </article>
                @empty
                    <p class="inv-sub" x-show="added.length === 0" style="margin:0 auto">Belum ada ucapan. Jadilah yang pertama!</p>
                @endforelse
                <template x-for="w in more" :key="w.id">
                    <article class="inv-wish"><b x-text="w.name"></b><time x-text="w.time"></time><p x-text="w.message"></p></article>
                </template>
            </div>
            <button type="button" class="inv-btn inv-btn--ghost inv-btn--sm js-only" style="margin-top:1rem" x-show="hasMore" @click="loadMore()" :disabled="loading">Muat lebih banyak</button>
        </div>
    </section>
@endif
