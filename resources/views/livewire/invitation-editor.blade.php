@php
    $isWedding = ($data['type'] ?? 'wedding') === 'wedding';
    $mediaThumb = fn (?string $id) => $id ? $media->firstWhere('id', $id) : null;
    $steps = \App\Livewire\InvitationEditor::STEPS;
@endphp
<div>
    <x-invitation-tabs :invitation="$invitation" active="edit" />

    <div class="mx-auto grid max-w-7xl gap-8 px-4 py-6 sm:px-6 lg:grid-cols-[minmax(0,1fr)_400px] lg:px-8">
        {{-- ============================== FORM ============================== --}}
        <div class="min-w-0">
            {{-- stepper --}}
            <ol class="flex gap-1 overflow-x-auto rounded-xl bg-white p-1 text-sm shadow-sm ring-1 ring-stone-200" aria-label="Langkah editor">
                @foreach ($steps as $n => $label)
                    <li class="flex-1">
                        <button type="button" wire:click="goTo({{ $n }})" @if ($step === $n) aria-current="step" @endif
                                @class(['w-full whitespace-nowrap rounded-lg px-3 py-2 font-medium transition', 'bg-rose-600 text-white shadow' => $step === $n, 'text-stone-600 hover:bg-stone-100' => $step !== $n])>
                            <span class="mr-1 text-xs opacity-70">{{ $n }}</span>{{ $label }}
                        </button>
                    </li>
                @endforeach
            </ol>

            {{-- autosave status --}}
            <div class="mt-3 flex items-center justify-between text-xs" aria-live="polite">
                <span class="text-stone-500">
                    <span wire:loading.delay wire:target="data,save" class="text-amber-600">Menyimpan…</span>
                    <span wire:loading.remove wire:target="data,save">
                        @if ($dirtyInvalid)
                            <span class="font-medium text-red-600">Belum tersimpan — periksa isian yang ditandai merah.</span>
                        @elseif ($savedAt)
                            <span class="text-emerald-700">&#10003; Tersimpan otomatis {{ $savedAt }}</span> &middot; status draf
                        @else
                            Perubahan disimpan otomatis.
                        @endif
                    </span>
                </span>
                <span class="text-stone-400">Langkah {{ $step }} / {{ count($steps) }}</span>
            </div>

            <div class="mt-3 space-y-6 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 sm:p-6"
                 @input.debounce.700ms="if (['INPUT','TEXTAREA'].includes($event.target.tagName) && !['file','radio','checkbox'].includes($event.target.type)) $wire.save()"
                 @change="if (['date','time'].includes($event.target.type)) $wire.save()">
                {{-- ---------------- STEP 1: couple / host ---------------- --}}
                @if ($step === 1)
                    <div>
                        <h2 class="text-lg font-semibold">Jenis acara</h2>
                        <div class="mt-3 grid grid-cols-2 gap-3">
                            @foreach (['wedding' => ['Pernikahan', 'Mempelai pria & wanita'], 'event' => ['Acara lain', 'Ulang tahun, syukuran, aqiqah…']] as $value => [$t, $d])
                                <label @class(['cursor-pointer rounded-xl p-4 ring-2 transition', 'ring-rose-500 bg-rose-50' => ($data['type'] ?? '') === $value, 'ring-stone-200 hover:ring-stone-300' => ($data['type'] ?? '') !== $value])>
                                    <input type="radio" class="sr-only" wire:model.live="data.type" value="{{ $value }}">
                                    <span class="block font-semibold">{{ $t }}</span>
                                    <span class="text-xs text-stone-500">{{ $d }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if ($isWedding)
                        <div class="grid gap-6 md:grid-cols-2">
                            @foreach (['groom' => ['Mempelai Pria', 'groomPhoto'], 'bride' => ['Mempelai Wanita', 'bridePhoto']] as $role => [$title, $uploadProp])
                                <fieldset class="space-y-3 rounded-xl bg-stone-50 p-4">
                                    <legend class="px-1 text-sm font-semibold text-rose-700">{{ $title }}</legend>
                                    <x-field label="Nama lengkap & gelar" model="data.couple.{{ $role }}.name" maxlength="100" />
                                    <x-field label="Nama panggilan" model="data.couple.{{ $role }}.nickname" maxlength="30" hint="Ditampilkan besar di sampul." />
                                    <x-field label="Instagram (opsional)" model="data.couple.{{ $role }}.instagram" placeholder="username" maxlength="40" />
                                    @php $photo = $mediaThumb($data['couple'][$role]['photo'] ?? null); @endphp
                                    <div>
                                        <span class="mb-1 block text-sm font-medium text-stone-700">Foto (opsional)</span>
                                        <div class="flex items-center gap-3">
                                            @if ($photo)
                                                @if ($photo->isReady())
                                                    <img src="{{ $photo->url('thumb') }}" alt="" class="h-16 w-14 rounded-lg object-cover">
                                                @else
                                                    <span class="flex h-16 w-14 items-center justify-center rounded-lg bg-stone-200 text-[10px] text-stone-500">proses…</span>
                                                @endif
                                                <button type="button" wire:click="deleteMedia('{{ $photo->id }}')" class="text-xs text-red-600 hover:underline">Hapus</button>
                                            @endif
                                            <input type="file" wire:model="{{ $uploadProp }}" accept="image/jpeg,image/png,image/webp" class="text-xs file:mr-2 file:rounded-full file:border-0 file:bg-rose-100 file:px-3 file:py-1.5 file:text-rose-700">
                                        </div>
                                        <div wire:loading wire:target="{{ $uploadProp }}" class="mt-1 text-xs text-amber-600">Mengunggah…</div>
                                        @error($uploadProp) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>
                        <div>
                            <span class="mb-1 block text-sm font-medium text-stone-700">Urutan nama</span>
                            <select wire:model.live="data.couple.order" class="rounded-lg border-stone-300 text-sm">
                                <option value="groom_first">Pria &amp; Wanita</option>
                                <option value="bride_first">Wanita &amp; Pria</option>
                            </select>
                        </div>
                    @else
                        <div class="grid gap-4">
                            <x-field label="Judul acara" model="data.host.title" placeholder="Syukuran 1 Tahun Arka" maxlength="100" />
                            <x-field label="Tuan rumah" model="data.host.name" placeholder="Keluarga Bapak Fajar" maxlength="100" />
                            <x-field label="Deskripsi singkat" type="textarea" model="data.host.description" maxlength="600" />
                        </div>
                    @endif
                @endif

                {{-- ---------------- STEP 2: parents ---------------- --}}
                @if ($step === 2)
                    @if ($isWedding)
                        <p class="text-sm text-stone-600">Nama orang tua ditampilkan di bawah nama mempelai. Kosongkan jika tidak ingin ditampilkan.</p>
                        <div class="grid gap-6 md:grid-cols-2">
                            @foreach (['groom' => ['Orang tua mempelai pria', 'Putra pertama'], 'bride' => ['Orang tua mempelai wanita', 'Putri kedua']] as $role => [$title, $ph])
                                <fieldset class="space-y-3 rounded-xl bg-stone-50 p-4">
                                    <legend class="px-1 text-sm font-semibold text-rose-700">{{ $title }}</legend>
                                    <x-field label="Nama ayah" model="data.parents.{{ $role }}.father" maxlength="100" />
                                    <x-field label="Nama ibu" model="data.parents.{{ $role }}.mother" maxlength="100" />
                                    <x-field label="Keterangan anak" model="data.parents.{{ $role }}.child_order" placeholder="{{ $ph }}" maxlength="40" />
                                </fieldset>
                            @endforeach
                        </div>
                    @else
                        <p class="rounded-lg bg-stone-50 p-4 text-sm text-stone-600">Langkah ini khusus undangan pernikahan. Lanjutkan ke langkah berikutnya.</p>
                    @endif
                @endif

                {{-- ---------------- STEP 3: events ---------------- --}}
                @if ($step === 3)
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold">Rangkaian acara</h2>
                        <button type="button" wire:click="addEvent" class="rounded-lg bg-stone-900 px-3 py-1.5 text-sm font-semibold text-white disabled:opacity-40" @disabled(count($data['events']) >= 5)>+ Tambah acara</button>
                    </div>
                    @error('data.events') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @foreach ($data['events'] as $i => $event)
                        <fieldset wire:key="event-{{ $i }}" class="space-y-3 rounded-xl bg-stone-50 p-4">
                            <div class="flex items-center justify-between">
                                <legend class="text-sm font-semibold text-rose-700">Acara {{ $i + 1 }}</legend>
                                @if (count($data['events']) > 1)
                                    <button type="button" wire:click="removeEvent({{ $i }})" wire:confirm="Hapus acara ini?" class="text-xs text-red-600 hover:underline">Hapus</button>
                                @endif
                            </div>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1 block text-sm font-medium text-stone-700" for="ev-type-{{ $i }}">Jenis</label>
                                    <select id="ev-type-{{ $i }}" wire:model.live="data.events.{{ $i }}.type" class="block w-full rounded-lg border-stone-300 text-sm">
                                        <option value="akad">Akad nikah</option>
                                        <option value="pemberkatan">Pemberkatan</option>
                                        <option value="resepsi">Resepsi</option>
                                        <option value="acara">Acara lain</option>
                                    </select>
                                </div>
                                <x-field label="Nama acara" model="data.events.{{ $i }}.name" maxlength="60" />
                                <x-field label="Tanggal" type="date" model="data.events.{{ $i }}.date" />
                                <div class="grid grid-cols-3 gap-2">
                                    <x-field label="Mulai" type="time" model="data.events.{{ $i }}.time_start" />
                                    <x-field label="Selesai" type="time" model="data.events.{{ $i }}.time_end" />
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-stone-700" for="ev-tz-{{ $i }}">Zona</label>
                                        <select id="ev-tz-{{ $i }}" wire:model.live="data.events.{{ $i }}.timezone" class="block w-full rounded-lg border-stone-300 text-sm">
                                            <option>WIB</option><option>WITA</option><option>WIT</option>
                                        </select>
                                    </div>
                                </div>
                                <x-field label="Nama tempat" model="data.events.{{ $i }}.venue" maxlength="120" />
                                <x-field label="Link Google Maps" type="url" model="data.events.{{ $i }}.map_url" placeholder="https://maps.app.goo.gl/…" />
                                <x-field class="sm:col-span-2" label="Alamat lengkap" type="textarea" model="data.events.{{ $i }}.address" maxlength="300" />
                            </div>
                        </fieldset>
                    @endforeach
                @endif

                {{-- ---------------- STEP 4: gallery ---------------- --}}
                @if ($step === 4)
                    <div @if ($processing) wire:poll.2s @endif>
                        <h2 class="text-lg font-semibold">Foto sampul</h2>
                        <p class="text-sm text-stone-600">Tampil sebagai latar sampul dan gambar pratinjau saat link dibagikan (Open Graph).</p>
                        @php $cover = $mediaThumb($data['cover']['media'] ?? null); @endphp
                        <div class="mt-3 flex items-center gap-4">
                            @if ($cover)
                                @if ($cover->isReady())
                                    <img src="{{ $cover->url('thumb') }}" alt="Sampul" class="h-24 w-20 rounded-lg object-cover ring-1 ring-stone-200">
                                @else
                                    <span class="flex h-24 w-20 items-center justify-center rounded-lg bg-stone-100 text-xs text-stone-500">{{ $cover->status === 'failed' ? 'gagal' : 'proses…' }}</span>
                                @endif
                                <button type="button" wire:click="deleteMedia('{{ $cover->id }}')" class="text-xs text-red-600 hover:underline">Hapus</button>
                            @endif
                            <input type="file" wire:model="coverUpload" accept="image/jpeg,image/png,image/webp" class="text-sm file:mr-2 file:rounded-full file:border-0 file:bg-rose-100 file:px-3 file:py-1.5 file:text-rose-700">
                        </div>
                        <div wire:loading wire:target="coverUpload" class="mt-1 text-xs text-amber-600">Mengunggah…</div>
                        @error('coverUpload') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        <hr class="my-6 border-stone-200">

                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold">Galeri</h2>
                            <span class="text-xs text-stone-500">{{ $gallery->count() }} / {{ $features['max_photos'] }} foto</span>
                        </div>
                        <p class="text-sm text-stone-600">JPG/PNG/WebP maks. 8 MB per foto. Otomatis diubah ke WebP & diperkecil di latar belakang.</p>
                        <label class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-stone-300 p-6 text-center hover:border-rose-400">
                            <span class="text-sm font-semibold text-rose-700">Pilih foto</span>
                            <span class="text-xs text-stone-500">bisa pilih beberapa sekaligus</span>
                            <input type="file" class="sr-only" wire:model="galleryUploads" multiple accept="image/jpeg,image/png,image/webp">
                        </label>
                        <div wire:loading wire:target="galleryUploads" class="mt-2 text-xs text-amber-600">Mengunggah…</div>
                        @error('galleryUploads') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @error('galleryUploads.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        <ul class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-4">
                            @foreach ($gallery as $photo)
                                <li wire:key="g-{{ $photo->id }}" class="group relative overflow-hidden rounded-lg bg-stone-100 ring-1 ring-stone-200">
                                    @if ($photo->isReady())
                                        <img src="{{ $photo->url('thumb') }}" alt="Foto {{ $loop->iteration }}" class="aspect-square w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex aspect-square items-center justify-center text-xs text-stone-500">{{ $photo->status === 'failed' ? 'Gagal diproses' : 'Mengoptimasi…' }}</div>
                                    @endif
                                    <div class="absolute inset-x-0 bottom-0 flex justify-between bg-black/50 p-1 text-white opacity-100 sm:opacity-0 sm:group-hover:opacity-100">
                                        <span class="flex gap-1">
                                            <button type="button" wire:click="moveMedia('{{ $photo->id }}', -1)" class="rounded px-1.5 hover:bg-white/20" aria-label="Geser kiri">&larr;</button>
                                            <button type="button" wire:click="moveMedia('{{ $photo->id }}', 1)" class="rounded px-1.5 hover:bg-white/20" aria-label="Geser kanan">&rarr;</button>
                                        </span>
                                        <button type="button" wire:click="deleteMedia('{{ $photo->id }}')" class="rounded px-1.5 hover:bg-red-500" aria-label="Hapus foto">&times;</button>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ---------------- STEP 5: music ---------------- --}}
                @if ($step === 5)
                    <h2 class="text-lg font-semibold">Musik latar</h2>
                    @if (! $features['music'])
                        <p class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">Paket Anda tidak menyertakan musik latar.</p>
                    @else
                        <p class="text-sm text-stone-600">MP3 maks. 10 MB. Musik diputar setelah tamu menekan "Buka Undangan" (browser tidak mengizinkan autoplay).</p>
                        @php $music = $mediaThumb($data['music']['media'] ?? null); @endphp
                        @if ($music)
                            <div class="flex flex-wrap items-center gap-3 rounded-xl bg-stone-50 p-3">
                                <audio controls preload="none" src="{{ $music->url() }}" class="h-10"></audio>
                                <button type="button" wire:click="deleteMedia('{{ $music->id }}')" class="text-xs text-red-600 hover:underline">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="musicUpload" accept="audio/mpeg,.mp3" class="text-sm file:mr-2 file:rounded-full file:border-0 file:bg-rose-100 file:px-3 file:py-1.5 file:text-rose-700">
                        <div wire:loading wire:target="musicUpload" class="text-xs text-amber-600">Mengunggah…</div>
                        @error('musicUpload') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
                        <x-field label="Judul lagu (opsional)" model="data.music.title" maxlength="100" />
                    @endif
                @endif

                {{-- ---------------- STEP 6: envelope ---------------- --}}
                @if ($step === 6)
                    <h2 class="text-lg font-semibold">Amplop digital</h2>
                    @if (! $features['envelope'])
                        <p class="rounded-lg bg-amber-50 p-4 text-sm text-amber-800">Amplop digital tersedia di paket Premium. Anda tetap bisa mengisinya sekarang.</p>
                    @endif
                    <x-field label="Kalimat pengantar (opsional)" type="textarea" model="data.envelope.intro" maxlength="400" />
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold">Rekening / e-wallet</span>
                        <button type="button" wire:click="addAccount" class="rounded-lg bg-stone-900 px-3 py-1.5 text-sm font-semibold text-white disabled:opacity-40" @disabled(count($data['envelope']['accounts'] ?? []) >= 4)>+ Tambah</button>
                    </div>
                    @foreach ($data['envelope']['accounts'] ?? [] as $i => $acc)
                        <div wire:key="acc-{{ $i }}" class="grid gap-3 rounded-xl bg-stone-50 p-4 sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
                            <x-field label="Bank / e-wallet" model="data.envelope.accounts.{{ $i }}.bank" placeholder="BCA" maxlength="40" />
                            <x-field label="Nomor" model="data.envelope.accounts.{{ $i }}.number" inputmode="numeric" maxlength="40" />
                            <x-field label="Atas nama" model="data.envelope.accounts.{{ $i }}.holder" maxlength="80" />
                            <button type="button" wire:click="removeAccount({{ $i }})" class="mb-1 text-xs text-red-600 hover:underline">Hapus</button>
                        </div>
                    @endforeach
                    <div>
                        <span class="mb-1 block text-sm font-semibold">QRIS (opsional)</span>
                        @php $qris = $mediaThumb($data['envelope']['qris'] ?? null); @endphp
                        <div class="flex items-center gap-3" @if ($qris && ! $qris->isReady()) wire:poll.2s @endif>
                            @if ($qris)
                                @if ($qris->isReady())
                                    <img src="{{ $qris->url('thumb') }}" alt="QRIS" class="h-20 w-20 rounded-lg object-cover ring-1 ring-stone-200">
                                @else
                                    <span class="text-xs text-stone-500">proses…</span>
                                @endif
                                <button type="button" wire:click="deleteMedia('{{ $qris->id }}')" class="text-xs text-red-600 hover:underline">Hapus</button>
                            @endif
                            <input type="file" wire:model="qrisUpload" accept="image/jpeg,image/png,image/webp" class="text-sm file:mr-2 file:rounded-full file:border-0 file:bg-rose-100 file:px-3 file:py-1.5 file:text-rose-700">
                        </div>
                        @error('qrisUpload') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <x-field label="Alamat kirim kado (opsional)" type="textarea" model="data.envelope.address" maxlength="300" />
                @endif

                {{-- ---------------- STEP 7: sections & look ---------------- --}}
                @if ($step === 7)
                    <div>
                        <h2 class="text-lg font-semibold">Tampilkan bagian</h2>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($sectionsMeta as $key => $meta)
                                @php
                                    $locked = ($key === 'music' && ! $features['music']) || ($key === 'envelope' && ! $features['envelope']);
                                @endphp
                                <label class="flex items-center justify-between gap-3 rounded-xl bg-stone-50 px-4 py-3">
                                    <span class="text-sm font-medium">{{ $meta['label'] ?? $key }} @if ($locked)<span class="ml-1 text-xs text-amber-700">(Premium)</span>@endif</span>
                                    <input type="checkbox" wire:model.live="data.sections.{{ $key }}" class="h-5 w-5 rounded border-stone-300 text-rose-600 focus:ring-rose-500">
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="grid gap-4">
                        <x-field label="Kutipan / ayat" type="textarea" model="data.quote.text" maxlength="600" />
                        <x-field label="Sumber kutipan" model="data.quote.source" maxlength="80" />
                        <x-field label="Kalimat penutup (opsional)" type="textarea" model="data.closing.text" maxlength="600" />
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold">Ganti template</h2>
                        <div class="mt-3 grid grid-cols-3 gap-3">
                            @foreach ($templates as $tpl)
                                <button type="button" wire:click="changeTemplate('{{ $tpl->component }}')" wire:key="ct-{{ $tpl->component }}"
                                        @class(['overflow-hidden rounded-xl text-left ring-2 transition', 'ring-rose-500' => $tpl->id === $invitation->template_id, 'ring-transparent hover:ring-stone-300' => $tpl->id !== $invitation->template_id])>
                                    <img src="{{ $tpl->thumbnailUrl() }}" alt="" class="aspect-[3/4] w-full object-cover" loading="lazy">
                                    <span class="block px-2 py-1 text-xs font-medium">{{ $tpl->name }} @if ($tpl->is_premium)<span class="text-amber-600">★</span>@endif</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="mt-4 flex justify-between">
                <button type="button" wire:click="goTo({{ $step - 1 }})" @disabled($step === 1) class="rounded-lg px-4 py-2 text-sm font-semibold ring-1 ring-stone-200 hover:bg-white disabled:opacity-40">&larr; Sebelumnya</button>
                @if ($step < count($steps))
                    <button type="button" wire:click="goTo({{ $step + 1 }})" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-semibold text-white">Berikutnya &rarr;</button>
                @else
                    <a href="{{ route('invitations.guests', $invitation) }}" class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white">Lanjut: Daftar Tamu &rarr;</a>
                @endif
            </div>
        </div>

        {{-- ============================== LIVE PREVIEW ============================== --}}
        <aside class="lg:sticky lg:top-20 lg:self-start" wire:ignore
               x-data="{
                   timer: null,
                   loading: false,
                   refresh() {
                       clearTimeout(this.timer);
                       this.timer = setTimeout(() => {
                           this.loading = true;
                           try { this.$refs.frame.contentWindow.location.reload(); } catch (e) { this.$refs.frame.src = this.$refs.frame.src; }
                       }, 350);
                   }
               }"
               @preview-refresh.window="refresh()">
            <div class="mb-2 flex items-center justify-between text-xs text-stone-500">
                <span class="font-semibold uppercase tracking-wide">Pratinjau langsung</span>
                <span x-show="loading" x-cloak class="text-amber-600">memuat…</span>
                <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="hover:text-stone-800">Buka di tab baru &#8599;&#xFE0E;</a>
            </div>
            <div class="mx-auto h-[720px] max-h-[80vh] w-[375px] max-w-full overflow-hidden rounded-[2.2rem] bg-white shadow-2xl ring-8 ring-stone-900">
                <iframe x-ref="frame" src="{{ $previewUrl }}" title="Pratinjau undangan" class="h-full w-full border-0" @load="loading = false"></iframe>
            </div>
        </aside>
    </div>
</div>
