<section class="space-y-5">
    <header>
        <h2 class="font-serif text-2xl font-medium text-ink">Hapus akun</h2>
        <p class="mt-1 text-sm leading-relaxed text-taupe">
            Setelah akun dihapus, seluruh undangan, daftar tamu, dan data terkait akan dihapus secara permanen. Pastikan Anda sudah mencadangkan data yang diperlukan sebelum melanjutkan.
        </p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-7">
            @csrf
            @method('delete')

            <h2 class="font-serif text-2xl font-medium text-ink">
                Yakin ingin menghapus akun Anda?
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-taupe">
                Tindakan ini bersifat permanen dan tidak dapat dibatalkan. Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun.
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="Kata sandi" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi Anda"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-2.5">
                <x-secondary-button x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-danger-button>
                    Ya, Hapus Permanen
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
