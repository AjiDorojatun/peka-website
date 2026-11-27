<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'badge',
        'tagline',
        'description',
        'benefits',
        'target_audience',
        'icon',
        'accent_color',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'benefits' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function umkmPartners(): HasMany
    {
        return $this->hasMany(UmkmPartner::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
