<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'kode_peminjaman',
        'nama_peminjam',
        'nomor_telepon',
        'alamat',
        'jumlah_pinjaman',
        'keperluan',
        'tanggal_pengajuan',
        'tanggal_jatuh_tempo',
        'status',
        'disetujui_oleh',
        'tanggal_keputusan',
        'catatan_keputusan',
        'dicatat_oleh',
    ];

    protected $casts = [
        'jumlah_pinjaman' => 'decimal:2',
        'tanggal_pengajuan' => 'date',
        'tanggal_jatuh_tempo' => 'date',
        'tanggal_keputusan' => 'datetime',
    ];

    // Ketua DKM yang menyetujui atau menolak
    public function penyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // Bendahara yang mencatat pengajuan
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    // Riwayat pembayaran pinjaman
    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            PembayaranPeminjaman::class,
            'peminjaman_id'
        );
    }
}
