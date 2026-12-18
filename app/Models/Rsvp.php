<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rsvp extends Model
{
    use HasUlids;

    public const ATTENDANCE = ['yes' => 'Hadir', 'no' => 'Tidak hadir', 'maybe' => 'Masih ragu'];

    protected $fillable = ['guest_id', 'name', 'attendance', 'pax', 'note', 'ip_hash'];

    protected function casts(): array
    {
        return ['pax' => 'integer'];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }
}
