<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Support\ReservedSlugs;
use App\Support\SchemaValidator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('layouts.app')]
class PublishPanel extends Component
{
    #[Locked]
    public Invitation $invitation;

    public string $slug = '';

    public ?bool $available = null;

    public ?string $slugMessage = null;

    public array $publishErrors = [];

    public function mount(Invitation $invitation): void
    {
        $this->authorize('view', $invitation);
        $this->invitation = $invitation->load('template', 'plan');
        $this->slug = $invitation->slug ?? $this->suggest();
        $this->checkSlug();
    }

    private function suggest(): string
    {
        $base = Str::slug($this->invitation->displayTitle(), '-');
        $base = trim(preg_replace('/[^a-z0-9-]+/', '', $base), '-') ?: 'undangan';

        return Str::limit($base, 40, '');
    }

    public function updatedSlug(): void
    {
        $this->slug = Str::lower(trim($this->slug));
        $this->checkSlug();
    }

    /** Real-time availability check (debounced from the input). */
    public function checkSlug(): void
    {
        $slug = $this->slug;
        [$this->available, $this->slugMessage] = match (true) {
            $slug === '' => [null, null],
            strlen($slug) < 3 => [false, 'Minimal 3 karakter.'],
            strlen($slug) > 50 => [false, 'Maksimal 50 karakter.'],
            ! preg_match(ReservedSlugs::VALIDATION_REGEX, $slug) => [false, 'Hanya huruf kecil, angka, dan tanda hubung (tidak di awal/akhir, tidak ganda).'],
            ReservedSlugs::isReserved($slug) => [false, 'Alamat ini tidak bisa digunakan.'],
            $slug === $this->invitation->slug => [true, 'Ini alamat undangan Anda saat ini.'],
            Invitation::withTrashed()->where('slug', $slug)->exists() => [false, 'Sudah dipakai, coba yang lain.'],
            default => [true, 'Tersedia!'],
        };
    }

    public function saveSlug(): void
    {
        $this->authorize('update', $this->invitation);
        $this->checkSlug();
        if (! $this->available) {
            return;
        }
        try {
            $this->invitation->slug = $this->slug;
            $this->invitation->save();
        } catch (\Illuminate\Database\UniqueConstraintViolationException) {
            [$this->available, $this->slugMessage] = [false, 'Baru saja dipakai orang lain, coba yang lain.'];

            return;
        }
        $this->checkSlug();
        $this->dispatch('toast', 'Alamat undangan disimpan');
    }

    public function publish(SchemaValidator $validator): void
    {
        $this->authorize('update', $this->invitation);
        $this->publishErrors = [];

        if (! $this->invitation->hasActivePlan()) {
            $this->publishErrors = ['Selesaikan pembayaran untuk mengaktifkan paket terlebih dahulu.'];

            return;
        }
        if (! $this->invitation->slug) {
            $this->saveSlug();
            if (! $this->invitation->slug) {
                $this->publishErrors = ['Atur alamat undangan terlebih dahulu.'];

                return;
            }
        }

        try {
            $validator->validate($this->invitation->template, $this->invitation->data ?? [], strict: true, invitation: $this->invitation);
        } catch (ValidationException $e) {
            $this->publishErrors = $e->validator->errors()->all();

            return;
        }

        $this->authorize('publish', $this->invitation);
        $this->invitation->status = Invitation::STATUS_PUBLISHED;
        $this->invitation->published_at ??= now();
        $this->invitation->save();
        $this->dispatch('toast', 'Undangan dipublikasikan!');
    }

    public function unpublish(): void
    {
        $this->authorize('update', $this->invitation);
        $this->invitation->status = Invitation::STATUS_DRAFT;
        $this->invitation->save();
        $this->dispatch('toast', 'Publikasi dibatalkan');
    }

    public function render()
    {
        $cover = $this->invitation->coverMedia();

        return view('livewire.publish-panel', [
            'url' => $this->invitation->publicUrl(),
            'cover' => $cover?->isReady() ? $cover : null,
            'guestCount' => $this->invitation->guests()->count(),
        ])->title('Publikasi · '.$this->invitation->displayTitle());
    }
}
