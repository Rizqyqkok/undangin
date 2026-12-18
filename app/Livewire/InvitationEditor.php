<?php

namespace App\Livewire;

use App\Models\Invitation;
use App\Models\Media;
use App\Models\Template;
use App\Services\MediaUploader;
use App\Support\InvitationFactory;
use App\Support\SchemaValidator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\URL as UrlFacade;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class InvitationEditor extends Component
{
    use WithFileUploads;

    public const STEPS = [
        1 => 'Mempelai',
        2 => 'Orang Tua',
        3 => 'Acara',
        4 => 'Galeri',
        5 => 'Musik',
        6 => 'Amplop',
        7 => 'Tampilan',
    ];

    #[Locked]
    public Invitation $invitation;

    public array $data = [];

    #[Url]
    public int $step = 1;

    public ?string $savedAt = null;

    public bool $dirtyInvalid = false;

    // uploads
    public $coverUpload;

    public $groomPhoto;

    public $bridePhoto;

    public $galleryUploads = [];

    public $musicUpload;

    public $qrisUpload;

    public function mount(Invitation $invitation): void
    {
        $this->authorize('update', $invitation);
        $this->invitation = $invitation->load('template', 'plan');
        $this->data = $this->normalize($invitation->data ?? []);
        $this->savedAt = $invitation->last_saved_at?->format('H:i:s');
        $this->step = max(1, min(count(self::STEPS), $this->step));
    }

    public function updated(string $property): void
    {
        if (str_starts_with($property, 'data')) {
            $this->save();
        }
    }

    public function goTo(int $step): void
    {
        $this->step = max(1, min(count(self::STEPS), $step));
    }

    public function save(): void
    {
        $this->authorize('update', $this->invitation);

        try {
            $clean = app(SchemaValidator::class)->validate(
                $this->invitation->template, $this->data, strict: false, invitation: $this->invitation, prefix: 'data'
            );
        } catch (ValidationException $e) {
            $this->setErrorBag($e->validator->errors());
            $this->dirtyInvalid = true;

            return;
        }

        $this->resetErrorBag();
        $this->dirtyInvalid = false;

        $this->invitation->data = $clean;
        $this->invitation->title = mb_substr($this->invitation->displayTitle(), 0, 190);
        $this->invitation->last_saved_at = now();
        $this->invitation->save();

        $this->savedAt = now()->format('H:i:s');
        $this->dispatch('preview-refresh');
    }

    // ------------------------------------------------------------------ list helpers

    public function addEvent(): void
    {
        if (count($this->data['events'] ?? []) >= 5) {
            return;
        }
        $this->data['events'][] = InvitationFactory::blankEvent();
        $this->save();
    }

    public function removeEvent(int $index): void
    {
        unset($this->data['events'][$index]);
        $this->data['events'] = array_values($this->data['events']);
        $this->save();
    }

    public function addAccount(): void
    {
        if (count($this->data['envelope']['accounts'] ?? []) >= 4) {
            return;
        }
        $this->data['envelope']['accounts'][] = ['bank' => '', 'number' => '', 'holder' => ''];
    }

    public function removeAccount(int $index): void
    {
        unset($this->data['envelope']['accounts'][$index]);
        $this->data['envelope']['accounts'] = array_values($this->data['envelope']['accounts']);
        $this->save();
    }

    public function changeTemplate(string $component): void
    {
        $this->authorize('update', $this->invitation);
        $template = Template::where('component', $component)->where('is_active', true)->firstOrFail();
        $this->invitation->template()->associate($template);
        $this->invitation->save();
        $this->invitation->setRelation('template', $template);
        $this->save();
        $this->dispatch('toast', "Template diganti ke {$template->name}");
    }

    // ------------------------------------------------------------------ uploads

    public function updatedCoverUpload(MediaUploader $uploader): void
    {
        $this->storeSingleImage('coverUpload', 'cover', 'cover.media', $uploader);
    }

    public function updatedGroomPhoto(MediaUploader $uploader): void
    {
        $this->storeSingleImage('groomPhoto', 'groom', 'couple.groom.photo', $uploader);
    }

    public function updatedBridePhoto(MediaUploader $uploader): void
    {
        $this->storeSingleImage('bridePhoto', 'bride', 'couple.bride.photo', $uploader);
    }

    public function updatedQrisUpload(MediaUploader $uploader): void
    {
        $this->storeSingleImage('qrisUpload', 'qris', 'envelope.qris', $uploader);
    }

    public function updatedGalleryUploads(MediaUploader $uploader): void
    {
        $this->authorize('update', $this->invitation);
        $max = (int) $this->invitation->feature('max_photos');
        $current = $this->invitation->media()->where('collection', 'gallery')->count();

        $this->validate([
            'galleryUploads' => ['array', 'max:'.max(0, $max - $current)],
            'galleryUploads.*' => MediaUploader::IMAGE_RULES,
        ], [
            'galleryUploads.max' => "Maksimal {$max} foto untuk paket ini (sisa ".max(0, $max - $current).').',
        ], ['galleryUploads.*' => 'foto']);

        foreach ($this->galleryUploads as $file) {
            $uploader->storeImage($this->invitation, $file, 'gallery');
        }
        $this->galleryUploads = [];
        $this->dispatch('toast', 'Foto diunggah, sedang dioptimasi…');
    }

    public function updatedMusicUpload(MediaUploader $uploader): void
    {
        $this->authorize('update', $this->invitation);
        if (! $this->invitation->feature('music')) {
            $this->addError('musicUpload', 'Paket Anda tidak mendukung musik.');

            return;
        }
        $this->validate(['musicUpload' => MediaUploader::AUDIO_RULES], [], ['musicUpload' => 'file musik']);
        $media = $uploader->storeAudio($this->invitation, $this->musicUpload);
        $this->musicUpload = null;
        Arr::set($this->data, 'music.media', $media->id);
        if (empty($this->data['music']['title'])) {
            $this->data['music']['title'] = null;
        }
        $this->save();
    }

    public function deleteMedia(string $id): void
    {
        $this->authorize('update', $this->invitation);
        $media = $this->invitation->media()->findOrFail($id);

        foreach (['cover.media', 'couple.groom.photo', 'couple.bride.photo', 'envelope.qris', 'music.media'] as $path) {
            if (Arr::get($this->data, $path) === $media->id) {
                Arr::set($this->data, $path, null);
            }
        }
        $media->delete();
        $this->save();
    }

    public function moveMedia(string $id, int $direction): void
    {
        $this->authorize('update', $this->invitation);
        $items = $this->invitation->gallery()->get()->values();
        $index = $items->search(fn ($m) => $m->id === $id);
        $swap = $index + $direction;
        if ($index === false || ! isset($items[$swap])) {
            return;
        }
        $order = $items->pluck('id')->all();
        [$order[$index], $order[$swap]] = [$order[$swap], $order[$index]];
        foreach ($order as $i => $mediaId) {
            Media::whereKey($mediaId)->update(['sort' => $i + 1]);
        }
        $this->dispatch('preview-refresh');
    }

    private function storeSingleImage(string $prop, string $collection, string $dataPath, MediaUploader $uploader): void
    {
        $this->authorize('update', $this->invitation);
        $this->validate([$prop => MediaUploader::IMAGE_RULES], [], [$prop => 'foto']);
        $media = $uploader->storeImage($this->invitation, $this->{$prop}, $collection);
        $this->{$prop} = null;
        Arr::set($this->data, $dataPath, $media->id);
        $this->save();
    }

    // ------------------------------------------------------------------ view

    private function normalize(array $data): array
    {
        $data['type'] ??= 'wedding';
        $data['couple'] = array_replace_recursive([
            'order' => 'groom_first',
            'groom' => ['name' => '', 'nickname' => '', 'instagram' => '', 'photo' => null],
            'bride' => ['name' => '', 'nickname' => '', 'instagram' => '', 'photo' => null],
        ], $data['couple'] ?? []);
        $data['parents'] = array_replace_recursive([
            'groom' => ['father' => '', 'mother' => '', 'child_order' => ''],
            'bride' => ['father' => '', 'mother' => '', 'child_order' => ''],
        ], $data['parents'] ?? []);
        $data['host'] = array_replace(['title' => '', 'name' => '', 'description' => ''], $data['host'] ?? []);
        $data['events'] = array_values($data['events'] ?? []) ?: [InvitationFactory::blankEvent()];
        $data['envelope'] = array_replace(['intro' => '', 'qris' => null, 'address' => '', 'accounts' => []], $data['envelope'] ?? []);
        $data['music'] = array_replace(['media' => null, 'title' => ''], $data['music'] ?? []);
        $data['quote'] = array_replace(['text' => '', 'source' => ''], $data['quote'] ?? []);
        $data['closing'] = array_replace(['text' => ''], $data['closing'] ?? []);
        $data['cover'] = array_replace(['media' => null], $data['cover'] ?? []);
        foreach (array_keys($this->invitation->template->schema['sections'] ?? []) as $s) {
            $data['sections'][$s] = (bool) ($data['sections'][$s] ?? true);
        }

        return $data;
    }

    public function render()
    {
        $media = $this->invitation->media()->orderBy('sort')->orderBy('created_at')->get();

        return view('livewire.invitation-editor', [
            'media' => $media,
            'gallery' => $media->where('collection', 'gallery')->values(),
            'processing' => $media->contains(fn ($m) => $m->status === 'processing'),
            'previewUrl' => UrlFacade::temporarySignedRoute('invitations.preview', now()->addHours(6), $this->invitation),
            'templates' => Template::where('is_active', true)->orderBy('sort')->get(),
            'features' => $this->invitation->features(),
            'sectionsMeta' => $this->invitation->template->schema['sections'] ?? [],
        ])->title('Edit · '.$this->invitation->displayTitle());
    }
}
