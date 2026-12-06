<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UtangMasjid extends Model
{
    protected $table = 'utang_masjid';

    protected $fillable = [
        'kode_utang',
        'nama_pemberi_utang',
        'nomor_telepon',
        'kategori',
        'jumlah_utang',
        'jumlah_dibayar',
        'keterangan',
        'tanggal_utang',
        'tanggal_jatuh_tempo',
        'status',
        'dicatat_oleh',
    ];

    protected $casts = [
        'jumlah_utang' => 'decimal:2',
        'jumlah_dibayar' => 'decimal:2',
        'tanggal_utang' => 'date',
        'tanggal_jatuh_tempo' => 'date',
    ];

    // Bendahara yang mencatat utang
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'dicatat_oleh'
        );
    }

    // Menghitung sisa utang
    public function getSisaUtangAttribute(): float
    {
        return max(
            0,
            (float) $this->jumlah_utang - (float) $this->jumlah_dibayar
        );
    }
}
