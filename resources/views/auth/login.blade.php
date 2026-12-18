<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-serif text-3xl font-medium text-ink">Selamat datang kembali</h1>
        <p class="mt-1 text-sm text-taupe">Masuk untuk mengelola undangan dan daftar tamu Anda.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="block text-xs font-semibold tracking-wide text-ink-soft">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-taupe underline-offset-4 hover:text-wine hover:underline" href="{{ route('password.request') }}">Lupa kata sandi?</a>
                @endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="inline-flex min-h-[36px] cursor-pointer items-center gap-2">
            <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-ink/25 text-wine focus:ring-wine" name="remember">
            <span class="text-sm text-taupe">Ingat saya di perangkat ini</span>
        </label>

        <x-primary-button class="w-full">Masuk</x-primary-button>
    </form>

    <p class="mt-6 border-t border-ink/[0.07] pt-5 text-center text-sm text-taupe">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-wine underline-offset-4 hover:underline">Daftar gratis</a>
    </p>
</x-guest-layout>
