<x-app-layout>
    <section class="relative overflow-hidden bg-gradient-to-b from-rose-50 to-stone-50">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-rose-600">Undangan digital self-service</p>
                <h1 class="mt-3 text-4xl font-bold tracking-tight text-stone-900 sm:text-5xl">Buat undangan pernikahan online dalam 10 menit.</h1>
                <p class="mt-5 max-w-xl text-lg text-stone-600">Pilih template, isi data acara, tambahkan daftar tamu, bayar, dan bagikan link personal ke setiap tamu lewat WhatsApp — tanpa perlu bantuan admin.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('templates.index') }}" class="rounded-full bg-rose-600 px-6 py-3 font-semibold text-white shadow hover:bg-rose-700">Lihat Template</a>
                    @guest
                        <a href="{{ route('register') }}" class="rounded-full bg-white px-6 py-3 font-semibold text-stone-800 shadow-sm ring-1 ring-stone-200 hover:bg-stone-50">Daftar Gratis</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-white px-6 py-3 font-semibold text-stone-800 shadow-sm ring-1 ring-stone-200 hover:bg-stone-50">Undangan Saya</a>
                    @endguest
                </div>
                <dl class="mt-10 grid max-w-lg grid-cols-3 gap-6 text-sm">
                    <div><dt class="text-stone-500">RSVP & ucapan</dt><dd class="font-semibold">Real-time</dd></div>
                    <div><dt class="text-stone-500">Link tamu</dt><dd class="font-semibold">Personal &amp; aman</dd></div>
                    <div><dt class="text-stone-500">Pembayaran</dt><dd class="font-semibold">QRIS, VA, e-wallet</dd></div>
                </dl>
            </div>
            <div class="flex justify-center gap-4">
                @foreach (\App\Models\Template::where('is_active', true)->orderBy('sort')->take(3)->get() as $tpl)
                    <img src="{{ $tpl->thumbnailUrl() }}" alt="Template {{ $tpl->name }}" width="180" height="240"
                         class="w-28 rounded-2xl shadow-xl ring-1 ring-black/5 sm:w-40 {{ $loop->iteration === 2 ? '-translate-y-6' : '' }}">
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="text-center text-2xl font-bold">Cara kerjanya</h2>
        <ol class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
            @foreach ([['Pilih template', 'Pratinjau langsung di tampilan ponsel.'], ['Isi data', 'Mempelai, acara, galeri, musik, amplop digital.'], ['Tambah tamu', 'Manual atau impor CSV, link unik per tamu.'], ['Bayar', 'QRIS, virtual account, atau e-wallet.'], ['Bagikan', 'Kirim via WhatsApp, pantau RSVP & ucapan.']] as [$t, $d])
                <li class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-rose-100 font-bold text-rose-700">{{ $loop->iteration }}</span>
                    <h3 class="mt-3 font-semibold">{{ $t }}</h3>
                    <p class="mt-1 text-sm text-stone-600">{{ $d }}</p>
                </li>
            @endforeach
        </ol>
    </section>
</x-app-layout>
