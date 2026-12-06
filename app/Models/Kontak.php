<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kontak extends Model
{
    protected $table = 'kontaks';

    protected $fillable = [
        'nama_masjid',
        'nomor_whatsapp',
        'nomor_telepon',
        'email',
        'alamat',
        'google_maps',
        'instagram',
        'facebook',
        'youtube',
    ];
}
