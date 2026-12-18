<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-serif text-3xl font-medium text-ink">Konfirmasi kata sandi</h1>
        <p class="mt-1 text-sm text-taupe">Masukkan kata sandi Anda untuk melanjutkan ke halaman ini.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf
        <div>
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>
        <x-primary-button class="w-full">Konfirmasi</x-primary-button>
    </form>
</x-guest-layout>
