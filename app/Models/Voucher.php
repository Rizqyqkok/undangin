<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Voucher extends Model
{
    use HasUlids;

    protected $fillable = [
        'code', 'type', 'value', 'max_discount', 'plan_id', 'max_uses',
        'used_count', 'starts_at', 'expires_at', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    protected function code(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(set: fn ($v) => strtoupper(trim($v)));
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /** Returns null when usable for the plan, otherwise a human readable reason. */
    public function unusableReason(Plan $plan): ?string
    {
        return match (true) {
            ! $this->is_active => 'Voucher tidak aktif.',
            $this->starts_at && $this->starts_at->isFuture() => 'Voucher belum berlaku.',
            $this->expires_at && $this->expires_at->isPast() => 'Voucher sudah kedaluwarsa.',
            $this->max_uses !== null && $this->used_count >= $this->max_uses => 'Kuota voucher sudah habis.',
            $this->plan_id !== null && $this->plan_id !== $plan->id => 'Voucher tidak berlaku untuk paket ini.',
            default => null,
        };
    }

    public function discountFor(int $amount): int
    {
        $discount = $this->type === 'percent'
            ? intdiv($amount * min(100, $this->value), 100)
            : $this->value;

        if ($this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }

        // Midtrans requires gross_amount >= 1
        return max(0, min($discount, $amount - 1));
    }
}
