<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UmkmPartner extends Model
{
    public const SECTORS = [
        'Kuliner & F&B',
        'Fashion & Kriya',
        'Jasa & Kreatif',
        'Pertanian & Agro',
        'Teknologi & Digital',
        'Perdagangan',
    ];

    public const SCALES = [
        'Perintis Usaha',
        'UMKM Mikro/Kecil',
        'Pengusaha Komersial',
    ];

    public const STATUSES = [
        'pending' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'featured' => 'Unggulan PEKA',
    ];

    protected $fillable = [
        'program_id',
        'business_name',
        'owner_name',
        'business_scale',
        'sector',
        'city',
        'whatsapp',
        'instagram_or_web',
        'description',
        'status',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
