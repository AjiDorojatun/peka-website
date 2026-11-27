<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aspiration extends Model
{
    public const CATEGORIES = [
        'Akses Pasar',
        'Digitalisasi',
        'Permodalan',
        'Edukasi & Mentoring',
        'Regulasi UMKM',
        'Kolaborasi',
    ];

    public const BUSINESS_TYPES = [
        'Perintis Usaha',
        'Pelaku UMKM',
        'Pengusaha Komersial',
        'Masyarakat Umum',
    ];

    public const STATUSES = [
        'baru' => 'Baru Masuk',
        'ditinjau' => 'Sedang Ditinjau',
        'dalam_aksi' => 'Dalam Aksi',
        'selesai' => 'Selesai / Terealisasi',
    ];

    protected $fillable = [
        'sender_name',
        'business_name',
        'business_type',
        'city',
        'contact_whatsapp',
        'category',
        'title',
        'message',
        'status',
        'admin_response',
        'upvotes',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }
}
