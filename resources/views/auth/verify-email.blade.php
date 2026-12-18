<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-serif text-3xl font-medium text-ink">Verifikasi email Anda</h1>
        <p class="mt-2 text-sm leading-relaxed text-taupe">Silakan buka tautan verifikasi yang telah kami kirim ke email Anda. Jika belum masuk, Anda dapat mengirim ulang tautannya.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl bg-emerald-50 p-3 text-xs font-medium text-emerald-800 ring-1 ring-emerald-200">
            Tautan verifikasi baru telah dikirim ke alamat email Anda.
        </div>
    @endif

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full sm:w-auto">Kirim Ulang Email</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-2 text-sm font-medium text-taupe underline-offset-4 hover:text-ink hover:underline sm:w-auto">Keluar</button>
        </form>
    </div>
</x-guest-layout>
