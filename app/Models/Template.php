<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Template extends Model
{
    use HasUlids;

    protected $fillable = [
        'name', 'component', 'category', 'description', 'thumbnail',
        'schema', 'sample_data', 'is_premium', 'is_active', 'sort',
    ];

    protected function casts(): array
    {
        return [
            'schema' => 'array',
            'sample_data' => 'array',
            'is_premium' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'component';
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    /** Blade component name, e.g. "invitation.sakura" -> resources/views/components/invitation/sakura/index.blade.php */
    public function bladeComponent(): string
    {
        return 'invitation.'.$this->component;
    }

    public function thumbnailUrl(): string
    {
        $file = \App\Support\TemplateRegistry::thumbnailFile($this->component);
        $params = $file ? ['v' => filemtime($file)] : [];

        return route('templates.thumbnail', [$this, ...$params]);
    }

    /** Sections this template supports (and can be toggled). */
    public function sections(): array
    {
        return array_keys($this->schema['sections'] ?? []);
    }

    public static function categories(): array
    {
        return static::query()->where('is_active', true)->distinct()->orderBy('category')->pluck('category')->all();
    }
}
