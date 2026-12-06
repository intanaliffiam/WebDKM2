<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilMasjid extends Model
{
    protected $table = 'profil_masjid';

    protected $fillable = [
        'nama_masjid',
        'nama_resmi',
        'alamat',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'kode_pos',
        'telepon',
        'email',
        'website',
        'deskripsi',
        'sejarah',
        'visi',
        'misi',
        'logo',
        'foto_masjid',
        'latitude',
        'longitude',
        'maps_embed',
    ];
}