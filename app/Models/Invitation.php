<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class Invitation extends Model
{
    use HasUlids, SoftDeletes;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_TAKEN_DOWN = 'taken_down';

    public const TIMEZONES = ['WIB' => 'Asia/Jakarta', 'WITA' => 'Asia/Makassar', 'WIT' => 'Asia/Jayapura'];

    public const DEFAULT_WA_MESSAGE = "Kepada Yth.\n{nama}\n\nTanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk hadir di acara kami.\n\nInfo lengkap acara:\n{link}\n\nMerupakan suatu kehormatan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.\n\nTerima kasih.";

    protected $fillable = ['template_id', 'title', 'data', 'settings', 'slug'];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'settings' => 'array',
            'active_until' => 'datetime',
            'published_at' => 'datetime',
            'last_saved_at' => 'datetime',
            'views_count' => 'integer',
        ];
    }

    // ---------------------------------------------------------------- relations

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function gallery(): HasMany
    {
        return $this->media()->where('collection', 'gallery')->orderBy('sort')->orderBy('created_at');
    }

    // ---------------------------------------------------------------- state

    public function hasActivePlan(): bool
    {
        return $this->plan_id !== null && $this->active_until !== null && $this->active_until->isFuture();
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function isTakenDown(): bool
    {
        return $this->status === self::STATUS_TAKEN_DOWN;
    }

    /** Publicly reachable: published, not taken down, plan active. */
    public function isLive(): bool
    {
        return $this->isPublished() && $this->hasActivePlan() && $this->slug !== null;
    }

    /** Effective feature limits (paid plan, or generous trial limits while drafting). */
    public function features(): array
    {
        if ($this->plan) {
            return array_merge(Plan::DEFAULT_FEATURES, $this->plan->features ?? []);
        }

        return Plan::DRAFT_LIMITS;
    }

    public function feature(string $key): mixed
    {
        return $this->features()[$key] ?? null;
    }

    public function publicUrl(?Guest $guest = null): ?string
    {
        if (! $this->slug) {
            return null;
        }

        return route('invitation.show', array_filter([
            'slug' => $this->slug,
            'to' => $guest?->token,
        ]));
    }

    // ---------------------------------------------------------------- data helpers

    public function d(string $key, mixed $default = null): mixed
    {
        return Arr::get($this->data ?? [], $key, $default);
    }

    public function isWedding(): bool
    {
        return $this->d('type', 'wedding') === 'wedding';
    }

    public function displayTitle(): string
    {
        if ($this->isWedding()) {
            $a = $this->d('couple.groom.nickname') ?: $this->d('couple.groom.name');
            $b = $this->d('couple.bride.nickname') ?: $this->d('couple.bride.name');
            if ($this->d('couple.order') === 'bride_first') {
                [$a, $b] = [$b, $a];
            }

            return trim(($a ?: '…').' & '.($b ?: '…'));
        }

        return $this->d('host.title') ?: $this->title;
    }

    public function sectionEnabled(string $section): bool
    {
        if (! array_key_exists($section, $this->template?->schema['sections'] ?? [])) {
            return false;
        }

        if ($section === 'music' && ! $this->feature('music')) {
            return false;
        }
        if ($section === 'envelope' && ! $this->feature('envelope')) {
            return false;
        }

        return (bool) $this->d("sections.$section", $this->template->schema['sections'][$section]['default'] ?? true);
    }

    /**
     * Events with resolved CarbonImmutable start/end in their own timezone.
     *
     * @return Collection<int, array>
     */
    public function events(): Collection
    {
        return collect($this->d('events', []))
            ->filter(fn ($e) => ! empty($e['date']))
            ->values()
            ->map(function (array $e, int $i) {
                $tz = self::TIMEZONES[$e['timezone'] ?? 'WIB'] ?? 'Asia/Jakarta';
                try {
                    $start = CarbonImmutable::parse(($e['date']).' '.($e['time_start'] ?: '00:00'), $tz);
                    $end = ! empty($e['time_end'])
                        ? CarbonImmutable::parse($e['date'].' '.$e['time_end'], $tz)
                        : $start->addHours(2);
                } catch (\Throwable) {
                    return null;
                }
                if ($end->lessThanOrEqualTo($start)) {
                    $end = $start->addHours(2);
                }

                return $e + ['index' => $i, 'start' => $start, 'end' => $end, 'tz_label' => $e['timezone'] ?? 'WIB'];
            })
            ->filter()
            ->values();
    }

    public function firstEvent(): ?array
    {
        return $this->events()->sortBy('start')->first();
    }

    public function mediaUrl(?string $mediaId, string $variant = 'path'): ?string
    {
        if (! $mediaId) {
            return null;
        }
        $media = $this->relationLoaded('media')
            ? $this->media->firstWhere('id', $mediaId)
            : $this->media()->find($mediaId);

        return $media?->url($variant);
    }

    public function coverMedia(): ?Media
    {
        $id = $this->d('cover.media');
        $all = $this->relationLoaded('media') ? $this->media : $this->media()->get();

        return ($id ? $all->firstWhere('id', $id) : null)
            ?? $all->where('collection', 'cover')->where('status', 'ready')->first()
            ?? $all->where('collection', 'gallery')->where('status', 'ready')->sortBy('sort')->first();
    }

    public function waMessageTemplate(): string
    {
        return $this->settings['wa_message'] ?? self::DEFAULT_WA_MESSAGE;
    }
}
