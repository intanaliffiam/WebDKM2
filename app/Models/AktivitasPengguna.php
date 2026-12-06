<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AktivitasPengguna extends Model
{
    protected $table = 'aktivitas_pengguna';

    protected $fillable = [
        'user_id',
        'nama_pengguna',
        'role',
        'aktivitas',
        'modul',
        'deskripsi',
        'method',
        'url',
        'ip_address',
        'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
