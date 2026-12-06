<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class KasLuarController extends Controller
{
    // ========================================
    // HALAMAN KAS LUAR
    // ========================================

    public function index()
    {
        $query = Peminjaman::whereIn('status', [
            'disetujui',
            'belum_lunas'
        ])->withSum(
            'pembayaran as total_dibayar',
            'jumlah_bayar'
        );

        // Ambil seluruh pinjaman aktif untuk menghitung total piutang
        $semuaPeminjaman = (clone $query)->get();

        $totalPiutang = $semuaPeminjaman->sum(function ($item) {
            $totalDibayar = $item->total_dibayar ?? 0;

            return max(0, $item->jumlah_pinjaman - $totalDibayar);
        });

        $jumlahPeminjam = $semuaPeminjaman->count();

        $totalPinjaman = $semuaPeminjaman->sum('jumlah_pinjaman');

        $totalPembayaran = $semuaPeminjaman->sum('total_dibayar');

        // Riwayat pinjaman
        $peminjaman = (clone $query)
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->paginate(10);

        // Hitung sisa piutang masing-masing peminjam
        $peminjaman->getCollection()->transform(function ($item) {
            $item->sisa_piutang = max(
                0,
                $item->jumlah_pinjaman - ($item->total_dibayar ?? 0)
            );

            return $item;
        });

        return view('bendahara.kas-luar.index', compact(
            'totalPiutang',
            'jumlahPeminjam',
            'totalPinjaman',
            'totalPembayaran',
            'peminjaman'
        ));
    }
}
