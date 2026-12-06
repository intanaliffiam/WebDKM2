<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanJadwalSalat extends Model
{
    protected $table = 'pengaturan_jadwal_salats';

    protected $fillable = [
        'nama_masjid',
        'latitude',
        'longitude',
        'zona_waktu',
        'metode_perhitungan',
        'status_aktif',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'metode_perhitungan' => 'integer',
        'status_aktif' => 'boolean',
    ];
}
