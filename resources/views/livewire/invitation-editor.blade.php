@php
    $isWedding = ($data['type'] ?? 'wedding') === 'wedding';
    $mediaThumb = fn (?string $id) => $id ? $media->firstWhere('id', $id) : null;
    $steps = \App\Livewire\InvitationEditor::STEPS;
@endphp
<div x-data="{ mobilePreview: false }" @keydown.escape.window="mobilePreview = false">
    <x-invitation-tabs :invitation="$invitation" active="edit" />

    <div class="mx-auto grid max-w-7xl gap-8 px-4 pb-28 pt-5 sm:px-6 lg:grid-cols-[minmax(0,1fr)_396px] lg:px-8 lg:pb-12 lg:pt-6">
        {{-- ============================== FORM ============================== --}}
        <div class="min-w-0">
            {{-- Horizontal swipeable stepper --}}
            <ol class="no-scrollbar flex gap-1.5 overflow-x-auto rounded-2xl bg-white p-1.5 text-xs ring-1 ring-ink/[0.08]" aria-label="Langkah editor">
                @foreach ($steps as $n => $label)
                    <li class="flex-none lg:flex-1">
                        <button type="button" wire:click="goTo({{ $n }})" @if ($step === $n) aria-current="step" @endif
                                @class([
                                    'flex min-h-[38px] w-full items-center justify-center gap-1.5 whitespace-nowrap rounded-xl px-3.5 font-semibold transition',
                                    'bg-ink text-paper' => $step === $n,
                                    'text-taupe hover:bg-paper hover:text-ink' => $step !== $n,
                                ])>
                            <span @class(['text-[11px] tabular-nums', 'text-gold-foil' => $step === $n, 'text-taupe-light' => $step !== $n])>{{ $n }}</span>
                            <span>{{ $label }}</span>
                        </button>
                    </li>
                @endforeach
            </ol>

            {{-- Autosave status --}}
            <div class="mt-3 flex items-center justify-between px-1 text-xs" aria-live="polite">
                <span class="text-taupe">
                    <span wire:loading.delay wire:target="data,save" class="font-medium text-amber-700">Menyimpan perubahan…</span>
                    <span wire:loading.remove wire:target="data,save">
                        @if ($dirtyInvalid)
                            <span class="font-semibold text-red-700">Belum tersimpan — periksa isian bertanda merah.</span>
                        @elseif ($savedAt)
                            <span class="font-medium text-emerald-700">&#10003; Tersimpan {{ $savedAt }}</span> &middot; draf
                        @else
                            Semua perubahan tersimpan otomatis.
                        @endif
                    </span>
                </span>
                <span class="tabular-nums text-taupe-light">{{ $step }} / {{ count($steps) }}</span>
            </div>

            <div class="card-atelier mt-3 space-y-6 p-4 sm:p-6"
                 @input.debounce.700ms="if (['INPUT','TEXTAREA'].includes($event.target.tagName) && !['file','radio','checkbox'].includes($event.target.type)) $wire.save()"
                 @change="if (['date','time'].includes($event.target.type)) $wire.save()">

                {{-- ---------------- STEP 1: couple / host ---------------- --}}
                @if ($step === 1)
                    <div>
                        <h2 class="font-serif text-2xl font-medium text-ink">Jenis acara</h2>
                        <div class="mt-3 grid grid-cols-2 gap-3">
                            @foreach (['wedding' => ['Pernikahan', 'Mempelai pria & wanita'], 'event' => ['Acara lain', 'Ulang tahun, syukuran, aqiqah…']] as $value => [$t, $d])
                                <label @class([
                                    'cursor-pointer rounded-2xl p-3.5 transition sm:p-4',
                                    'bg-wine-soft ring-2 ring-wine' => ($data['type'] ?? '') === $value,
                                    'bg-paper ring-1 ring-ink/10 hover:ring-ink/25' => ($data['type'] ?? '') !== $value,
                                ])>
                                    <input type="radio" class="sr-only" wire:model.live="data.type" value="{{ $value }}">
                                    <span class="block text-sm font-semibold text-ink">{{ $t }}</span>
                                    <span class="mt-0.5 block text-xs text-taupe">{{ $d }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    @if ($isWedding)
                        <div class="grid gap-5 md:grid-cols-2">
                            @foreach (['groom' => ['Mempelai Pria', 'groomPhoto'], 'bride' => ['Mempelai Wanita', 'bridePhoto']] as $role => [$title, $uploadProp])
                                <fieldset class="space-y-3.5 rounded-2xl bg-paper p-4 ring-1 ring-ink/[0.06]">
                                    <legend class="px-1 text-xs font-semibold uppercase tracking-[0.16em] text-wine">{{ $title }}</legend>
                                    <x-field label="Nama lengkap & gelar" model="data.couple.{{ $role }}.name" maxlength="100" />
                                    <x-field label="Nama panggilan" model="data.couple.{{ $role }}.nickname" maxlength="30" hint="Ditampilkan besar di sampul undangan." />
                                    <x-field label="Instagram (opsional)" model="data.couple.{{ $role }}.instagram" placeholder="username" maxlength="40" />
                                    @php $photo = $mediaThumb($data['couple'][$role]['photo'] ?? null); @endphp
                                    <div>
                                        <span class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft">Foto (opsional)</span>
                                        <div class="flex flex-wrap items-center gap-3">
                                            @if ($photo)
                                                @if ($photo->isReady())
                                                    <img src="{{ $photo->url('thumb') }}" alt="" class="h-16 w-14 rounded-xl object-cover ring-1 ring-ink/10">
                                                @else
                                                    <span class="flex h-16 w-14 items-center justify-center rounded-xl bg-linen text-[10px] text-taupe">proses…</span>
                                                @endif
                                                <button type="button" wire:click="deleteMedia('{{ $photo->id }}')" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                            @endif
                                            <input type="file" wire:model="{{ $uploadProp }}" accept="image/jpeg,image/png,image/webp" class="w-full text-xs text-taupe file:mr-2.5 file:rounded-full file:border-0 file:bg-ink file:px-3.5 file:py-1.5 file:text-xs file:font-semibold file:text-paper">
                                        </div>
                                        <div wire:loading wire:target="{{ $uploadProp }}" class="mt-1 text-xs text-amber-700">Mengunggah…</div>
                                        @error($uploadProp) <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>
                        <div class="max-w-xs">
                            <label class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft">Urutan tampilan nama</label>
                            <select wire:model.live="data.couple.order" class="input-atelier">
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
                        <div>
                            <h2 class="font-serif text-2xl font-medium text-ink">Nama orang tua</h2>
                            <p class="mt-1 text-sm text-taupe">Ditampilkan di bawah nama mempelai. Kosongkan jika tidak perlu ditampilkan.</p>
                        </div>
                        <div class="grid gap-5 md:grid-cols-2">
                            @foreach (['groom' => ['Orang tua mempelai pria', 'Putra pertama'], 'bride' => ['Orang tua mempelai wanita', 'Putri kedua']] as $role => [$title, $ph])
                                <fieldset class="space-y-3.5 rounded-2xl bg-paper p-4 ring-1 ring-ink/[0.06]">
                                    <legend class="px-1 text-xs font-semibold uppercase tracking-[0.16em] text-wine">{{ $title }}</legend>
                                    <x-field label="Nama ayah (tanpa 'Bapak')" model="data.parents.{{ $role }}.father" maxlength="100" />
                                    <x-field label="Nama ibu (tanpa 'Ibu')" model="data.parents.{{ $role }}.mother" maxlength="100" />
                                    <x-field label="Keterangan anak" model="data.parents.{{ $role }}.child_order" placeholder="{{ $ph }}" maxlength="40" />
                                </fieldset>
                            @endforeach
                        </div>
                    @else
                        <p class="rounded-2xl bg-paper p-5 text-sm text-taupe ring-1 ring-ink/[0.06]">Langkah ini khusus undangan pernikahan. Lanjutkan ke langkah berikutnya.</p>
                    @endif
                @endif

                {{-- ---------------- STEP 3: events ---------------- --}}
                @if ($step === 3)
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="font-serif text-2xl font-medium text-ink">Rangkaian acara</h2>
                        <button type="button" wire:click="addEvent" class="btn-ink !min-h-[38px] !px-4 !py-1.5 !text-xs" @disabled(count($data['events']) >= 5)>+ Tambah acara</button>
                    </div>
                    @error('data.events') <p class="text-sm text-red-700">{{ $message }}</p> @enderror
                    @foreach ($data['events'] as $i => $event)
                        <fieldset wire:key="event-{{ $i }}" class="space-y-3.5 rounded-2xl bg-paper p-4 ring-1 ring-ink/[0.06]">
                            <div class="flex items-center justify-between">
                                <legend class="text-xs font-semibold uppercase tracking-[0.16em] text-wine">Acara {{ $i + 1 }}</legend>
                                @if (count($data['events']) > 1)
                                    <button type="button" wire:click="removeEvent({{ $i }})" wire:confirm="Hapus acara ini?" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                                @endif
                            </div>
                            <div class="grid gap-3.5 sm:grid-cols-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft" for="ev-type-{{ $i }}">Jenis</label>
                                    <select id="ev-type-{{ $i }}" wire:model.live="data.events.{{ $i }}.type" class="input-atelier">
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
                                        <label class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft" for="ev-tz-{{ $i }}">Zona</label>
                                        <select id="ev-tz-{{ $i }}" wire:model.live="data.events.{{ $i }}.timezone" class="input-atelier">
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
                        <h2 class="font-serif text-2xl font-medium text-ink">Foto sampul</h2>
                        <p class="mt-1 text-sm text-taupe">Tampil sebagai latar sampul dan gambar pratinjau WhatsApp (Open Graph).</p>
                        @php $cover = $mediaThumb($data['cover']['media'] ?? null); @endphp
                        <div class="mt-3 flex flex-wrap items-center gap-4">
                            @if ($cover)
                                @if ($cover->isReady())
                                    <img src="{{ $cover->url('thumb') }}" alt="Sampul" class="h-24 w-20 rounded-xl object-cover ring-1 ring-ink/10">
                                @else
                                    <span class="flex h-24 w-20 items-center justify-center rounded-xl bg-linen text-xs text-taupe">{{ $cover->status === 'failed' ? 'gagal' : 'proses…' }}</span>
                                @endif
                                <button type="button" wire:click="deleteMedia('{{ $cover->id }}')" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                            @endif
                            <input type="file" wire:model="coverUpload" accept="image/jpeg,image/png,image/webp" class="text-xs text-taupe file:mr-2.5 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-paper">
                        </div>
                        <div wire:loading wire:target="coverUpload" class="mt-1.5 text-xs text-amber-700">Mengunggah…</div>
                        @error('coverUpload') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror

                        <hr class="my-6 border-ink/[0.08]">

                        <div class="flex items-center justify-between">
                            <h2 class="font-serif text-2xl font-medium text-ink">Galeri foto</h2>
                            <span class="rounded-full bg-paper px-2.5 py-0.5 text-xs font-semibold tabular-nums text-taupe ring-1 ring-ink/[0.08]">{{ $gallery->count() }} / {{ $features['max_photos'] }}</span>
                        </div>
                        <p class="mt-1 text-sm text-taupe">JPG/PNG/WebP maks. 8 MB per foto. Otomatis dioptimasi ke WebP agar ringan dibuka di HP tamu.</p>
                        <label class="mt-3 flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-ink/25 bg-paper px-4 py-7 text-center transition hover:border-wine hover:bg-wine-soft/40">
                            <span class="text-sm font-semibold text-wine">Pilih foto galeri</span>
                            <span class="mt-0.5 text-xs text-taupe">Bisa pilih beberapa foto sekaligus</span>
                            <input type="file" class="sr-only" wire:model="galleryUploads" multiple accept="image/jpeg,image/png,image/webp">
                        </label>
                        <div wire:loading wire:target="galleryUploads" class="mt-2 text-xs text-amber-700">Mengunggah…</div>
                        @error('galleryUploads') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                        @error('galleryUploads.*') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror

                        <ul class="mt-4 grid grid-cols-3 gap-2.5 sm:grid-cols-4 sm:gap-3">
                            @foreach ($gallery as $photo)
                                <li wire:key="g-{{ $photo->id }}" class="group relative overflow-hidden rounded-xl bg-linen ring-1 ring-ink/10">
                                    @if ($photo->isReady())
                                        <img src="{{ $photo->url('thumb') }}" alt="Foto {{ $loop->iteration }}" class="aspect-square w-full object-cover" loading="lazy">
                                    @else
                                        <div class="flex aspect-square items-center justify-center text-xs text-taupe">{{ $photo->status === 'failed' ? 'Gagal' : 'Optimasi…' }}</div>
                                    @endif
                                    <div class="absolute inset-x-0 bottom-0 flex justify-between bg-ink/70 p-1 text-white opacity-100 sm:opacity-0 sm:transition sm:group-hover:opacity-100">
                                        <span class="flex gap-1">
                                            <button type="button" wire:click="moveMedia('{{ $photo->id }}', -1)" class="rounded px-1.5 py-0.5 text-xs hover:bg-white/20" aria-label="Geser kiri">&larr;</button>
                                            <button type="button" wire:click="moveMedia('{{ $photo->id }}', 1)" class="rounded px-1.5 py-0.5 text-xs hover:bg-white/20" aria-label="Geser kanan">&rarr;</button>
                                        </span>
                                        <button type="button" wire:click="deleteMedia('{{ $photo->id }}')" class="rounded px-1.5 py-0.5 text-xs hover:bg-red-600" aria-label="Hapus foto">&times;</button>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- ---------------- STEP 5: music ---------------- --}}
                @if ($step === 5)
                    <h2 class="font-serif text-2xl font-medium text-ink">Musik latar</h2>
                    @if (! $features['music'])
                        <p class="rounded-2xl bg-gold-soft p-4 text-sm text-ink ring-1 ring-gold/30">Paket Anda tidak menyertakan musik latar.</p>
                    @else
                        <p class="text-sm text-taupe">MP3 maks. 10 MB. Musik otomatis mulai saat tamu mengetuk "Buka Undangan".</p>
                        @php $music = $mediaThumb($data['music']['media'] ?? null); @endphp
                        @if ($music)
                            <div class="flex flex-wrap items-center gap-3 rounded-2xl bg-paper p-3.5 ring-1 ring-ink/[0.06]">
                                <audio controls preload="none" src="{{ $music->url() }}" class="h-10 max-w-full"></audio>
                                <button type="button" wire:click="deleteMedia('{{ $music->id }}')" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                            </div>
                        @endif
                        <input type="file" wire:model="musicUpload" accept="audio/mpeg,.mp3" class="w-full text-xs text-taupe file:mr-2.5 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-paper">
                        <div wire:loading wire:target="musicUpload" class="text-xs text-amber-700">Mengunggah…</div>
                        @error('musicUpload') <p class="text-xs text-red-700">{{ $message }}</p> @enderror
                        <x-field label="Judul lagu (opsional)" model="data.music.title" maxlength="100" />
                    @endif
                @endif

                {{-- ---------------- STEP 6: envelope ---------------- --}}
                @if ($step === 6)
                    <h2 class="font-serif text-2xl font-medium text-ink">Amplop digital</h2>
                    @if (! $features['envelope'])
                        <p class="rounded-2xl bg-gold-soft p-4 text-sm text-ink ring-1 ring-gold/30">Amplop digital aktif pada paket <strong>Premium</strong>. Anda tetap dapat mengisinya terlebih dahulu.</p>
                    @endif
                    <x-field label="Kalimat pengantar (opsional)" type="textarea" model="data.envelope.intro" maxlength="400" />
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-soft">Rekening / e-wallet</span>
                        <button type="button" wire:click="addAccount" class="btn-ink !min-h-[36px] !px-3.5 !py-1 !text-xs" @disabled(count($data['envelope']['accounts'] ?? []) >= 4)>+ Tambah</button>
                    </div>
                    @foreach ($data['envelope']['accounts'] ?? [] as $i => $acc)
                        <div wire:key="acc-{{ $i }}" class="grid gap-3 rounded-2xl bg-paper p-4 ring-1 ring-ink/[0.06] sm:grid-cols-[1fr_1fr_1fr_auto] sm:items-end">
                            <x-field label="Bank / e-wallet" model="data.envelope.accounts.{{ $i }}.bank" placeholder="BCA" maxlength="40" />
                            <x-field label="Nomor" model="data.envelope.accounts.{{ $i }}.number" inputmode="numeric" maxlength="40" />
                            <x-field label="Atas nama" model="data.envelope.accounts.{{ $i }}.holder" maxlength="80" />
                            <button type="button" wire:click="removeAccount({{ $i }})" class="mb-2 text-left text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                        </div>
                    @endforeach
                    <div>
                        <span class="mb-1.5 block text-xs font-semibold tracking-wide text-ink-soft">QRIS (opsional)</span>
                        @php $qris = $mediaThumb($data['envelope']['qris'] ?? null); @endphp
                        <div class="flex flex-wrap items-center gap-3" @if ($qris && ! $qris->isReady()) wire:poll.2s @endif>
                            @if ($qris)
                                @if ($qris->isReady())
                                    <img src="{{ $qris->url('thumb') }}" alt="QRIS" class="h-20 w-20 rounded-xl object-cover ring-1 ring-ink/10">
                                @else
                                    <span class="text-xs text-taupe">proses…</span>
                                @endif
                                <button type="button" wire:click="deleteMedia('{{ $qris->id }}')" class="text-xs font-semibold text-red-700 hover:underline">Hapus</button>
                            @endif
                            <input type="file" wire:model="qrisUpload" accept="image/jpeg,image/png,image/webp" class="text-xs text-taupe file:mr-2.5 file:rounded-full file:border-0 file:bg-ink file:px-4 file:py-2 file:text-xs file:font-semibold file:text-paper">
                        </div>
                        @error('qrisUpload') <p class="mt-1 text-xs text-red-700">{{ $message }}</p> @enderror
                    </div>
                    <x-field label="Alamat kirim kado (opsional)" type="textarea" model="data.envelope.address" maxlength="300" />
                @endif

                {{-- ---------------- STEP 7: sections & look ---------------- --}}
                @if ($step === 7)
                    <div>
                        <h2 class="font-serif text-2xl font-medium text-ink">Bagian yang ditampilkan</h2>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach ($sectionsMeta as $key => $meta)
                                @php
                                    $locked = ($key === 'music' && ! $features['music']) || ($key === 'envelope' && ! $features['envelope']);
                                @endphp
                                <label class="flex min-h-[46px] cursor-pointer items-center justify-between gap-3 rounded-xl bg-paper px-4 py-2.5 ring-1 ring-ink/[0.06]">
                                    <span class="text-sm font-medium text-ink">{{ $meta['label'] ?? $key }} @if ($locked)<span class="ml-1 text-xs font-semibold text-gold">(Premium)</span>@endif</span>
                                    <input type="checkbox" wire:model.live="data.sections.{{ $key }}" class="h-5 w-5 rounded border-ink/25 text-wine focus:ring-wine">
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
                        <h2 class="font-serif text-2xl font-medium text-ink">Ganti desain template</h2>
                        <p class="mt-0.5 text-xs text-taupe">Data yang sudah diisi tidak akan hilang saat berganti template.</p>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($templates as $tpl)
                                <button type="button" wire:click="changeTemplate('{{ $tpl->component }}')" wire:key="ct-{{ $tpl->component }}"
                                        @class([
                                            'group relative overflow-hidden rounded-2xl bg-paper text-left transition',
                                            'ring-2 ring-wine shadow-sm' => $tpl->id === $invitation->template_id,
                                            'ring-1 ring-ink/10 hover:ring-ink/30' => $tpl->id !== $invitation->template_id,
                                        ])>
                                    <img src="{{ $tpl->thumbnailUrl() }}" alt="" width="300" height="400" class="aspect-[3/4] w-full object-cover" loading="lazy">
                                    @if ($tpl->is_premium)
                                        <span class="badge-premium absolute left-2 top-2 !px-2 !py-0.5 !text-[10px]">Premium</span>
                                    @endif
                                    <span class="block truncate px-2.5 py-2 text-xs font-semibold text-ink">{{ $tpl->name }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Desktop step navigation --}}
            <div class="mt-5 hidden justify-between lg:flex">
                <button type="button" wire:click="goTo({{ $step - 1 }})" @disabled($step === 1) class="btn-outline !min-h-[42px]">&larr; Sebelumnya</button>
                @if ($step < count($steps))
                    <button type="button" wire:click="goTo({{ $step + 1 }})" class="btn-ink !min-h-[42px]">Berikutnya &rarr;</button>
                @else
                    <a href="{{ route('invitations.guests', $invitation) }}" class="btn-wine !min-h-[42px]">Lanjut: Daftar Tamu &rarr;</a>
                @endif
            </div>
        </div>

        {{-- ============================== SINGLE LIVE PREVIEW (Desktop Sticky / Mobile Full-Screen Sheet) ============================== --}}
        <aside wire:ignore
               :class="mobilePreview ? 'fixed inset-0 z-50 flex h-[100dvh] flex-col bg-paper' : 'hidden lg:sticky lg:top-20 lg:block lg:self-start'"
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
            <div class="flex items-center justify-between border-b border-ink/[0.08] bg-paper px-4 py-3 text-xs text-taupe lg:mb-2 lg:border-0 lg:bg-transparent lg:px-0 lg:py-0">
                <span class="font-semibold uppercase tracking-[0.16em] text-ink">Pratinjau langsung</span>
                <div class="flex items-center gap-3">
                    <span x-show="loading" x-cloak class="font-medium text-amber-700">memuat…</span>
                    <a href="{{ $previewUrl }}" target="_blank" rel="noopener" class="font-medium hover:text-ink">Tab baru &#8599;&#xFE0E;</a>
                    <button type="button" @click="mobilePreview = false"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-ink ring-1 ring-ink/15 lg:hidden"
                            aria-label="Tutup pratinjau">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>
            </div>
            <div class="flex-1 overflow-hidden bg-white lg:mx-auto lg:h-[720px] lg:max-h-[80vh] lg:w-[386px] lg:max-w-full lg:flex-none lg:rounded-[2.2rem] lg:shadow-2xl lg:ring-[10px] lg:ring-[#120f0d]">
                <iframe x-ref="frame" src="{{ $previewUrl }}" title="Pratinjau undangan" class="h-full w-full border-0" @load="loading = false"></iframe>
            </div>
        </aside>
    </div>

    {{-- Mobile sticky bottom bar: Prev + 1-tap Live Preview + Next --}}
    <div class="fixed inset-x-0 bottom-0 z-30 border-t border-ink/[0.08] bg-white/95 px-3 py-2.5 pb-[calc(0.625rem+env(safe-area-inset-bottom))] backdrop-blur-sm lg:hidden">
        <div class="mx-auto flex max-w-lg items-center gap-2">
            <button type="button" wire:click="goTo({{ $step - 1 }})" @disabled($step === 1)
                    class="inline-flex h-11 w-11 flex-none items-center justify-center rounded-full bg-paper text-ink ring-1 ring-ink/[0.12] disabled:opacity-35"
                    aria-label="Langkah sebelumnya">
                &larr;
            </button>
            <button type="button" @click="mobilePreview = true"
                    class="inline-flex h-11 flex-1 items-center justify-center gap-1.5 rounded-full bg-linen text-xs font-semibold text-ink ring-1 ring-ink/10 active:scale-[0.98]">
                <svg class="h-4 w-4 text-wine" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
                Pratinjau
            </button>
            @if ($step < count($steps))
                <button type="button" wire:click="goTo({{ $step + 1 }})" class="btn-ink !min-h-[44px] flex-1 !px-4 !text-xs">Berikutnya &rarr;</button>
            @else
                <a href="{{ route('invitations.guests', $invitation) }}" class="btn-wine !min-h-[44px] flex-1 !px-4 !text-xs">Daftar Tamu &rarr;</a>
            @endif
        </div>
    </div>
</div>
