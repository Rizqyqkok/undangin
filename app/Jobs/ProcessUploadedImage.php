<?php

namespace App\Jobs;

use App\Models\Media;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

/**
 * Converts an uploaded image into optimized WebP variants (queued, database driver):
 *  - main:  max 1600px, WebP q80
 *  - thumb: max 640px,  WebP q75
 *  - og:    1200x630 JPEG (cover only — best compatibility for WhatsApp/Facebook previews)
 */
class ProcessUploadedImage implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public Media $media) {}

    public function handle(): void
    {
        $media = $this->media->fresh();
        if (! $media || ! $media->original_path) {
            return;
        }

        $disk = Storage::disk($media->disk);
        $manager = new ImageManager(new Driver);
        $source = $disk->get($media->original_path);
        $dir = dirname($media->original_path, 2).'/'.$media->collection;
        $base = $dir.'/'.$media->id;

        $image = $manager->read($source)->orient();
        $max = $media->collection === 'qris' ? 1000 : 1600;
        $image->scaleDown(width: $max, height: $max);
        $disk->put("$base.webp", (string) $image->toWebp(80), 'public');
        $width = $image->width();
        $height = $image->height();

        $thumb = $manager->read($source)->orient()->scaleDown(width: 640, height: 640);
        $disk->put("$base-thumb.webp", (string) $thumb->toWebp(75), 'public');

        $og = null;
        if (in_array($media->collection, ['cover', 'gallery'], true)) {
            $ogImage = $manager->read($source)->orient()->cover(1200, 630);
            $og = "$base-og.jpg";
            $disk->put($og, (string) $ogImage->toJpeg(82), 'public');
        }

        $disk->delete($media->original_path);

        $media->forceFill([
            'path' => "$base.webp",
            'thumb_path' => "$base-thumb.webp",
            'og_path' => $og,
            'original_path' => null,
            'mime' => 'image/webp',
            'size' => $disk->size("$base.webp"),
            'width' => $width,
            'height' => $height,
            'status' => 'ready',
        ])->save();
    }

    public function failed(\Throwable $e): void
    {
        Log::error('Image processing failed', ['media' => $this->media->id, 'error' => $e->getMessage()]);
        $this->media->forceFill(['status' => 'failed'])->save();
    }
}
