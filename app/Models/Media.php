<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasUlids;

    protected $table = 'media';

    public const IMAGE_COLLECTIONS = ['gallery', 'cover', 'groom', 'bride', 'qris'];

    protected $fillable = [
        'collection', 'disk', 'original_path', 'path', 'thumb_path', 'og_path',
        'mime', 'size', 'width', 'height', 'status', 'sort',
    ];

    protected function casts(): array
    {
        return ['size' => 'integer', 'width' => 'integer', 'height' => 'integer'];
    }

    protected static function booted(): void
    {
        static::deleting(function (Media $media) {
            $paths = array_filter([$media->original_path, $media->path, $media->thumb_path, $media->og_path]);
            if ($paths) {
                Storage::disk($media->disk)->delete($paths);
            }
        });
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    public function isImage(): bool
    {
        return in_array($this->collection, self::IMAGE_COLLECTIONS, true);
    }

    public function url(string $variant = 'path'): ?string
    {
        $path = match ($variant) {
            'thumb' => $this->thumb_path ?: $this->path,
            'og' => $this->og_path ?: $this->path,
            default => $this->path,
        };

        if (! $path) {
            return null;
        }

        return Storage::disk($this->disk)->url($path);
    }

    public function thumbHeight(int $width = 480): ?int
    {
        if (! $this->width || ! $this->height) {
            return null;
        }

        return (int) round($this->height * min($width, $this->width) / $this->width);
    }
}
