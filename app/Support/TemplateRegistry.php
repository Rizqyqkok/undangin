<?php

namespace App\Support;

use App\Models\Template;
use Illuminate\Support\Facades\File;

/**
 * Discovers invitation templates from resources/views/components/invitation/{key}/manifest.json
 * and registers them in the templates table. Adding a template = adding a folder + running
 * `php artisan templates:sync`. No controller or migration changes required.
 */
class TemplateRegistry
{
    public const THUMBNAIL_CANDIDATES = ['thumbnail.webp', 'thumbnail.png', 'thumbnail.jpg', 'thumbnail.svg'];

    public static function basePath(?string $component = null): string
    {
        $base = resource_path('views/components/invitation');

        return $component ? $base.DIRECTORY_SEPARATOR.$component : $base;
    }

    /** @return array<string, array> manifest keyed by component */
    public function discover(): array
    {
        $found = [];
        foreach (File::directories(self::basePath()) as $dir) {
            $key = basename($dir);
            $manifestFile = $dir.DIRECTORY_SEPARATOR.'manifest.json';
            if (! preg_match('/^[a-z0-9-]+$/', $key) || ! is_file($manifestFile) || ! is_file($dir.DIRECTORY_SEPARATOR.'index.blade.php')) {
                continue;
            }
            $found[$key] = json_decode(File::get($manifestFile), true, flags: JSON_THROW_ON_ERROR);
        }

        return $found;
    }

    /** Upsert all discovered templates. Returns the list of synced component keys. */
    public function sync(): array
    {
        $shared = $this->sharedSchema();
        $synced = [];

        foreach ($this->discover() as $key => $manifest) {
            $schema = $manifest['schema'] ?? [];
            // Templates may extend the shared base schema and override/add fields or sections.
            if (($schema['extends'] ?? null) === 'base') {
                $resolved = [
                    'fields' => array_merge($shared['fields'], $schema['fields'] ?? []),
                    'sections' => array_merge($shared['sections'], $schema['sections'] ?? []),
                ];
                foreach ($schema['remove_sections'] ?? [] as $s) {
                    unset($resolved['sections'][$s]);
                }
                $schema = $resolved;
            }

            Template::updateOrCreate(['component' => $key], [
                'name' => $manifest['name'] ?? ucfirst($key),
                'category' => $manifest['category'] ?? 'Umum',
                'description' => $manifest['description'] ?? null,
                'schema' => $schema,
                'sample_data' => $manifest['sample_data'] ?? [],
                'is_premium' => (bool) ($manifest['is_premium'] ?? false),
                'sort' => (int) ($manifest['sort'] ?? 0),
            ]);
            $synced[] = $key;
        }

        return $synced;
    }

    public function sharedSchema(): array
    {
        return json_decode(File::get(self::basePath('_base-schema.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    public static function thumbnailFile(string $component): ?string
    {
        foreach (self::THUMBNAIL_CANDIDATES as $file) {
            $path = self::basePath($component).DIRECTORY_SEPARATOR.$file;
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }
}
