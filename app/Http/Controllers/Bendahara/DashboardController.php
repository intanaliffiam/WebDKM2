<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\TransaksiKeuangan;
use App\Models\Peminjaman;
use App\Models\UtangMasjid;
use App\Models\PembayaranPeminjaman;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): View
    {
        // Total pemasukan
        $totalPemasukan = TransaksiKeuangan::where(
            'jenis',
            'pemasukan'
        )->sum('jumlah');

        // Total pengeluaran
        $totalPengeluaran = TransaksiKeuangan::where(
            'jenis',
            'pengeluaran'
        )->sum('jumlah');

        // Kas Dalam
        $kasDalam = $totalPemasukan - $totalPengeluaran;

        // Total pinjaman yang telah disetujui
        $totalPinjaman = Peminjaman::whereIn(
            'status',
            ['disetujui', 'belum_lunas']
        )->sum('jumlah_pinjaman');

        // Total pembayaran pinjaman
        $totalPembayaran = PembayaranPeminjaman::whereHas(
            'peminjaman',
            function ($query) {
                $query->whereIn('status', [
                    'disetujui',
                    'belum_lunas'
                ]);
            }
        )->sum('jumlah_bayar');

        // Kas Luar sementara dihitung dari pinjaman
        // yang telah disetujui dikurangi pembayarannya
        $kasLuar = max(
            0,
            $totalPinjaman - $totalPembayaran
        );

        // Total Kas
        $totalKas = $kasDalam + $kasLuar;

        // Total Utang Masjid yang belum lunas
        $totalUtang = DB::table('utang_masjid')
            ->selectRaw('COALESCE(SUM(jumlah_utang - jumlah_dibayar), 0) as total')
            ->whereIn('status', ['belum_lunas', 'sebagian'])
            ->value('total');

        // Donasi menunggu validasi
        $donasiMenunggu = Donasi::where(
            'status',
            'menunggu'
        )->count();

        // Total donasi yang sudah divalidasi
        $totalDonasi = Donasi::where(
            'status',
            'terverifikasi'
        )->sum('jumlah');

        // Jumlah transaksi
        $jumlahTransaksi = TransaksiKeuangan::count();

        // Jumlah peminjaman menunggu
        $peminjamanMenunggu = Peminjaman::where(
            'status',
            'menunggu'
        )->count();

        // Transaksi terbaru
        $transaksiTerbaru = TransaksiKeuangan::with('pencatat')
            ->latest('tanggal')
            ->latest('id')
            ->limit(5)
            ->get();

        // Donasi terbaru
        $donasiTerbaru = Donasi::latest()
            ->limit(5)
            ->get();

        // Peminjaman terbaru
        $peminjamanTerbaru = Peminjaman::latest()
            ->limit(5)
            ->get();

        return view('bendahara.dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'kasDalam',
            'kasLuar',
            'totalKas',
            'totalUtang',
            'donasiMenunggu',
            'totalDonasi',
            'jumlahTransaksi',
            'peminjamanMenunggu',
            'transaksiTerbaru',
            'donasiTerbaru',
            'peminjamanTerbaru'
        ));
    }
}
