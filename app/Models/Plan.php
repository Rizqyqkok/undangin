<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasUlids;

    public const DEFAULT_FEATURES = [
        'max_guests' => 100,
        'max_photos' => 6,
        'music' => true,
        'envelope' => false,
        'premium_templates' => false,
        'remove_branding' => false,
    ];

    /** Limits applied to unpaid drafts so clients can try everything before paying. */
    public const DRAFT_LIMITS = [
        'max_guests' => 25,
        'max_photos' => 30,
        'music' => true,
        'envelope' => true,
        'premium_templates' => true,
        'remove_branding' => false,
    ];

    protected $fillable = ['slug', 'name', 'tagline', 'price', 'duration_days', 'features', 'is_active', 'sort'];

    protected function casts(): array
    {
        return [
            'features' => 'array',
            'is_active' => 'boolean',
            'price' => 'integer',
            'duration_days' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function feature(string $key, mixed $default = null): mixed
    {
        return ($this->features ?? [])[$key] ?? self::DEFAULT_FEATURES[$key] ?? $default;
    }

    public function formattedPrice(): string
    {
        return 'Rp'.number_format($this->price, 0, ',', '.');
    }
}
