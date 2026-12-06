<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donasi extends Model
{
    protected $table = 'donasis';

    protected $fillable = [
        'nama_donatur',
        'nomor_telepon',
        'email',
        'kategori_donasi',
        'jumlah',
        'metode_pembayaran',
        'tanggal_pembayaran',
        'bukti_transfer',
        'pesan',
        'status',
        'divalidasi_oleh',
        'tanggal_validasi',
        'catatan_validasi',
    ];

    protected $casts = [
    'jumlah' => 'decimal:2',
    'tanggal_pembayaran' => 'date',
    'tanggal_validasi' => 'datetime',
];

    // Bendahara yang memvalidasi donasi
    public function validator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'divalidasi_oleh'
        );
    }
}
