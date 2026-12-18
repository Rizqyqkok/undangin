@props(['inv', 'ctx', 'class' => ''])
@php
    $guest = $ctx['guest'] ?? null;
    $interactive = $ctx['mode'] === 'public';
@endphp
@if ($inv->sectionEnabled('rsvp'))
    <section id="rsvp" class="inv-section {{ $class }}">
        <h2 class="inv-heading" data-animate="fade-up">Konfirmasi Kehadiran</h2>
        <p class="inv-sub" data-animate="fade-up">Mohon konfirmasi kehadiran Anda melalui formulir berikut.</p>
        <div class="inv-card" data-animate="fade-up">
            <form class="inv-form js-only" method="POST" action="{{ $ctx['urls']['rsvp'] }}"
                  x-data="rsvpForm({ interactive: @js($interactive) })" @submit.prevent="submit($el)" novalidate>
                <input type="hidden" name="_token" value="">
                <input type="hidden" name="to" value="{{ $guest?->token }}">
                <div class="inv-hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                <div>
                    <label class="inv-label" for="rsvp-name">Nama</label>
                    <input id="rsvp-name" class="inv-input" name="name" value="{{ $guest?->name }}" maxlength="80" required autocomplete="name">
                </div>
                <fieldset style="border:0;padding:0;margin:0">
                    <legend class="inv-label">Kehadiran</legend>
                    <div class="inv-radios">
                        @foreach (\App\Models\Rsvp::ATTENDANCE as $value => $label)
                            <label><input type="radio" name="attendance" value="{{ $value }}" @checked($loop->first) x-model="attendance"> {{ $label }}</label>
                        @endforeach
                    </div>
                </fieldset>
                <div x-show="attendance === 'yes'">
                    <label class="inv-label" for="rsvp-pax">Jumlah tamu</label>
                    <select id="rsvp-pax" class="inv-input" name="pax">
                        @for ($i = 1; $i <= 5; $i++)
                            <option value="{{ $i }}">{{ $i }} orang</option>
                        @endfor
                    </select>
                </div>
                <p class="inv-alert" x-show="message" x-text="message" x-cloak role="status"></p>
                <p class="inv-alert inv-alert--error" x-show="error" x-text="error" x-cloak role="alert"></p>
                <button class="inv-btn" type="submit" :disabled="busy">
                    <span x-text="busy ? 'Mengirim…' : 'Kirim Konfirmasi'">Kirim Konfirmasi</span>
                </button>
            </form>
            <div class="nojs-only">
                <p>Formulir interaktif membutuhkan JavaScript.</p>
                @if ($ctx['urls']['respond'])
                    <a class="inv-btn" href="{{ $ctx['urls']['respond'] }}">Isi RSVP &amp; Ucapan</a>
                @endif
            </div>
        </div>
    </section>
@endif
