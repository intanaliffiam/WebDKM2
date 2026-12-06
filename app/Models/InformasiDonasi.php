<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiDonasi extends Model
{
    protected $table = 'informasi_donasis';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tujuan_donasi',
        'program_donasi',
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'gambar_qris',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }
}
