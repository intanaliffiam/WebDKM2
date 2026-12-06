<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\TransaksiKeuangan;
use App\Models\UtangMasjid;
use App\Models\Peminjaman;
use App\Models\Donasi;

class DashboardController extends Controller
{
    public function index()
    {
        // KAS DALAM
        $totalPemasukan = TransaksiKeuangan::where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $kasDalam = $totalPemasukan - $totalPengeluaran;

        // KAS LUAR
        $semuaPeminjaman = Peminjaman::with('pembayaran')
            ->whereIn('status', ['disetujui', 'belum_lunas'])
            ->get();

        $kasLuar = $semuaPeminjaman->sum(function ($item) {
            $sudahDibayar = $item->pembayaran->sum('jumlah_bayar');

            return max(
                0,
                (float) $item->jumlah_pinjaman - (float) $sudahDibayar
            );
        });

        // TOTAL KAS
        $totalKas = $kasDalam + $kasLuar;

        // UTANG MASJID
        $utangMasjid = UtangMasjid::all();

        $totalUtang = $utangMasjid->sum(function ($item) {
            return max(
                0,
                (float) $item->jumlah_utang - (float) $item->jumlah_dibayar
            );
        });

        // DONASI
        $jumlahDonasi = Donasi::count();

        // PENGAJUAN MENUNGGU
        $peminjamanMenunggu = Peminjaman::where('status', 'menunggu')
            ->count();

        // PEMINJAMAN TERBARU
        $peminjamanTerbaru = Peminjaman::latest('tanggal_pengajuan')
            ->latest('id')
            ->take(5)
            ->get();

        return view('ketua.dashboard', compact(
            'kasDalam',
            'kasLuar',
            'totalKas',
            'totalUtang',
            'jumlahDonasi',
            'peminjamanMenunggu',
            'peminjamanTerbaru'
        ));
    }
}
