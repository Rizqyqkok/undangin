<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-serif text-3xl font-medium text-ink">Buat akun baru</h1>
        <p class="mt-1 text-sm text-taupe">Gratis mencoba semua template sebelum publikasi.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="name" value="Nama lengkap" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="Rina Ayu" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
            <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full">Daftar Gratis</x-primary-button>
    </form>

    <p class="mt-6 border-t border-ink/[0.07] pt-5 text-center text-sm text-taupe">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-wine underline-offset-4 hover:underline">Masuk</a>
    </p>
</x-guest-layout>
