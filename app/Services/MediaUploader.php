<?php

namespace App\Services;

use App\Jobs\ProcessUploadedImage;
use App\Models\Invitation;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaUploader
{
    public const SINGLE_COLLECTIONS = ['cover', 'groom', 'bride', 'qris', 'music'];

    public const IMAGE_RULES = ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:8192', 'dimensions:min_width=200,min_height=200,max_width=8000,max_height=8000'];

    public const AUDIO_RULES = ['required', 'file', 'mimes:mp3,mpga', 'mimetypes:audio/mpeg,audio/mp3', 'max:10240'];

    public static function disk(): string
    {
        return config('filesystems.media_disk', 'public');
    }

    public function storeImage(Invitation $invitation, UploadedFile $file, string $collection): Media
    {
        $this->removeSingle($invitation, $collection);

        $id = (string) Str::ulid();
        $ext = strtolower($file->guessExtension() ?: 'jpg');
        $path = $file->storeAs("invitations/{$invitation->id}/originals", "$id.$ext", ['disk' => self::disk()]);

        $media = new Media([
            'collection' => $collection,
            'disk' => self::disk(),
            'original_path' => $path,
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
            'status' => 'processing',
            'sort' => (int) $invitation->media()->where('collection', $collection)->max('sort') + 1,
        ]);
        $media->id = $id;
        $invitation->media()->save($media);

        ProcessUploadedImage::dispatch($media);

        return $media;
    }

    public function storeAudio(Invitation $invitation, UploadedFile $file): Media
    {
        $this->removeSingle($invitation, 'music');

        $id = (string) Str::ulid();
        $path = $file->storeAs("invitations/{$invitation->id}/music", "$id.mp3", ['disk' => self::disk(), 'visibility' => 'public']);

        $media = new Media([
            'collection' => 'music',
            'disk' => self::disk(),
            'path' => $path,
            'mime' => 'audio/mpeg',
            'size' => $file->getSize(),
            'status' => 'ready',
        ]);
        $media->id = $id;
        $invitation->media()->save($media);

        return $media;
    }

    private function removeSingle(Invitation $invitation, string $collection): void
    {
        if (in_array($collection, self::SINGLE_COLLECTIONS, true)) {
            $invitation->media()->where('collection', $collection)->get()->each->delete();
        }
    }
}
