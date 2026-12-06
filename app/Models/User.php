<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Memeriksa role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isBendahara(): bool
    {
        return $this->role === 'bendahara';
    }

    public function isKetuaDkm(): bool
    {
        return $this->role === 'ketua_dkm';
    }

    public function isPengunjung(): bool
    {
        return $this->role === 'pengunjung';
    }

    // Donasi yang divalidasi
    public function donasiDivalidasi(): HasMany
    {
        return $this->hasMany(Donasi::class, 'divalidasi_oleh');
    }

    // Transaksi yang dicatat
    public function transaksiKeuangan(): HasMany
    {
        return $this->hasMany(
            TransaksiKeuangan::class,
            'dicatat_oleh'
        );
    }

    // Peminjaman yang dicatat Bendahara
    public function peminjamanDicatat(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'dicatat_oleh'
        );
    }

    // Peminjaman yang diputuskan Ketua DKM
    public function peminjamanDiputuskan(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'disetujui_oleh'
        );
    }

    // Pembayaran peminjaman yang dicatat
    public function pembayaranPeminjaman(): HasMany
    {
        return $this->hasMany(
            PembayaranPeminjaman::class,
            'dicatat_oleh'
        );
    }

    // Utang masjid yang dicatat
    public function utangMasjid(): HasMany
    {
        return $this->hasMany(
            UtangMasjid::class,
            'dicatat_oleh'
        );
    }
}
