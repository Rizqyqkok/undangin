<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Guest extends Model
{
    use HasUlids;

    protected $fillable = ['name', 'phone', 'category', 'token'];

    protected function casts(): array
    {
        return ['opened_at' => 'datetime', 'sent_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Guest $guest) {
            $guest->token ??= static::generateToken();
        });
    }

    /** 20 chars of base62 (~119 bits of entropy): unguessable, short enough for WhatsApp. */
    public static function generateToken(): string
    {
        do {
            $token = Str::random(20);
        } while (static::where('token', $token)->exists());

        return $token;
    }

    public function getRouteKeyName(): string
    {
        return 'token';
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function rsvp(): HasOne
    {
        return $this->hasOne(Rsvp::class);
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }
        $digits = preg_replace('/\D+/', '', $phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return substr($digits, 0, 20);
    }

    public function personalizedMessage(string $template, string $link): string
    {
        return strtr($template, ['{nama}' => $this->name, '{link}' => $link]);
    }

    public function whatsappUrl(string $template, string $link): string
    {
        $text = rawurlencode($this->personalizedMessage($template, $link));

        return $this->phone
            ? "https://wa.me/{$this->phone}?text={$text}"
            : "https://wa.me/?text={$text}";
    }
}
