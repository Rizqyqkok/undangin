<?php

namespace App\Support;

use App\Models\Invitation;
use App\Models\Template;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Turns a template's JSON schema (templates.schema) into Laravel validation rules.
 *
 * Schema format:
 * {
 *   "fields": {
 *     "couple.groom.name": {"type": "string", "max": 100, "required": "type=wedding", "label": "..."},
 *     "events":            {"type": "list", "min": 1, "max": 4, "required": true},
 *     "events.*.date":     {"type": "date", "required": true},
 *     ...
 *   },
 *   "sections": {"gallery": {"label": "Galeri", "default": true}, ...}
 * }
 *
 * Supported types: string, text, enum, date, time, url, list, bool, integer, media.
 * "required" may be true or "otherField=value". Required rules are only enforced in strict mode
 * (publishing); drafts are validated leniently so autosave never blocks the user.
 */
class SchemaValidator
{
    public function rules(Template $template, bool $strict = false, ?Invitation $invitation = null): array
    {
        $rules = [];

        foreach ($template->schema['fields'] ?? [] as $path => $def) {
            $rules[$path] = $this->fieldRules($def, $strict, $invitation);
        }

        foreach (array_keys($template->schema['sections'] ?? []) as $section) {
            $rules["sections.$section"] = ['nullable', 'boolean'];
        }

        return $rules;
    }

    public function attributes(Template $template): array
    {
        $attributes = [];
        foreach ($template->schema['fields'] ?? [] as $path => $def) {
            if (isset($def['label'])) {
                $attributes[$path] = strtolower($def['label']);
            }
        }

        return $attributes;
    }

    /**
     * Validate and strip unknown keys. Returns the sanitized data.
     *
     * @throws ValidationException
     */
    public function validate(Template $template, array $data, bool $strict = false, ?Invitation $invitation = null, string $prefix = ''): array
    {
        $rules = $this->rules($template, $strict, $invitation);
        $attributes = $this->attributes($template);

        if ($prefix !== '') {
            $rules = collect($rules)->mapWithKeys(fn ($r, $k) => ["$prefix.$k" => $r])->all();
            $attributes = collect($attributes)->mapWithKeys(fn ($r, $k) => ["$prefix.$k" => $r])->all();
            $data = [$prefix => $data];
        }

        $messages = [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'date_format' => 'Format :attribute tidak valid.',
            'url' => ':attribute harus berupa tautan http/https yang valid.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.array' => 'Minimal :min :attribute diperlukan.',
            'max.array' => 'Maksimal :max :attribute.',
            'in' => 'Pilihan :attribute tidak valid.',
        ];

        $validated = Validator::make($data, $rules, $messages, $attributes)->validate();

        return $prefix !== '' ? ($validated[$prefix] ?? []) : $validated;
    }

    private function fieldRules(array $def, bool $strict, ?Invitation $invitation): array
    {
        $rules = [];

        $required = $def['required'] ?? false;
        if ($strict && $required === true) {
            $rules[] = 'required';
        } elseif ($strict && is_string($required) && str_contains($required, '=')) {
            [$other, $value] = explode('=', $required, 2);
            $rules[] = "required_if:$other,$value";
        } else {
            $rules[] = 'nullable';
        }

        switch ($def['type'] ?? 'string') {
            case 'string':
            case 'text':
                $rules[] = 'string';
                $rules[] = 'max:'.($def['max'] ?? ($def['type'] === 'text' ? 1000 : 150));
                break;
            case 'enum':
                $rules[] = Rule::in($def['values'] ?? []);
                break;
            case 'date':
                $rules[] = 'date_format:Y-m-d';
                break;
            case 'time':
                $rules[] = 'date_format:H:i';
                break;
            case 'url':
                $rules[] = 'url:http,https';
                $rules[] = 'max:'.($def['max'] ?? 500);
                break;
            case 'bool':
                $rules[] = 'boolean';
                break;
            case 'integer':
                $rules[] = 'integer';
                if (isset($def['min'])) {
                    $rules[] = 'min:'.$def['min'];
                }
                if (isset($def['max'])) {
                    $rules[] = 'max:'.$def['max'];
                }
                break;
            case 'list':
                $rules[] = 'array';
                if (isset($def['max'])) {
                    $rules[] = 'max:'.$def['max'];
                }
                if ($strict && isset($def['min'])) {
                    $rules[] = 'min:'.$def['min'];
                }
                break;
            case 'media':
                $rules[] = 'string';
                $rules[] = 'size:26';
                if ($invitation) {
                    $exists = Rule::exists('media', 'id')->where('invitation_id', $invitation->id);
                    if (isset($def['collection'])) {
                        $exists->where('collection', $def['collection']);
                    }
                    $rules[] = $exists;
                }
                break;
        }

        return $rules;
    }
}
