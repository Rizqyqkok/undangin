<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-serif text-3xl font-medium text-ink">Reset kata sandi</h1>
        <p class="mt-1 text-sm text-taupe">Masukkan alamat email akun Anda, kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>
        <x-primary-button class="w-full">Kirim Tautan Reset</x-primary-button>
    </form>
</x-guest-layout>
