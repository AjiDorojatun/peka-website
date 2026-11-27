<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    public const TYPES = [
        'Workshop Digital',
        'Temu UMKM',
        'Talkshow Ekonomi',
        'Bazar Produk Lokal',
    ];

    protected $fillable = [
        'program_id',
        'title',
        'slug',
        'event_type',
        'location',
        'event_date',
        'quota',
        'description',
        'registration_link',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
