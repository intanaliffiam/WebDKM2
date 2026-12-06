<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranPeminjaman extends Model
{
    protected $table = 'pembayaran_peminjaman';

    protected $fillable = [
        'peminjaman_id',
        'kode_pembayaran',
        'jumlah_bayar',
        'tanggal_bayar',
        'metode_pembayaran',
        'bukti_pembayaran',
        'dicatat_oleh',
        'keterangan',
    ];

    protected $casts = [
        'jumlah_bayar' => 'decimal:2',
        'tanggal_bayar' => 'date',
    ];

    // Data peminjaman yang dibayar
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(
            Peminjaman::class,
            'peminjaman_id'
        );
    }

    // Bendahara yang mencatat pembayaran
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dicatat_oleh'
        );
    }
}
