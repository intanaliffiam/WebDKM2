<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        // Query utama
        $query = Peminjaman::with('pembayaran')
            ->withSum('pembayaran as total_dibayar', 'jumlah_bayar');

        // Filter tanggal pengajuan
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '>=',
                $request->tanggal_mulai
            );
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'tanggal_pengajuan',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian data peminjam
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_peminjam', 'like', "%{$cari}%")
                    ->orWhere('kode_peminjaman', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%")
                    ->orWhere('keperluan', 'like', "%{$cari}%");
            });
        }

        // Data peminjaman sesuai filter
        $peminjaman = $query
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan seluruh pengajuan
        $totalPengajuan = Peminjaman::count();

        $jumlahMenunggu = Peminjaman::where('status', 'menunggu')
            ->count();

        $jumlahDisetujui = Peminjaman::whereIn(
            'status',
            ['disetujui', 'belum_lunas', 'lunas']
        )->count();

        $jumlahDitolak = Peminjaman::where('status', 'ditolak')
            ->count();

        // Perhitungan pinjaman dan pembayaran
        $semuaPeminjaman = Peminjaman::withSum(
            'pembayaran as total_dibayar',
            'jumlah_bayar'
        )
        ->whereIn('status', ['disetujui', 'belum_lunas', 'lunas'])
        ->get();

        $totalPinjaman = $semuaPeminjaman->sum(
            'jumlah_pinjaman'
        );

        $totalPembayaran = $semuaPeminjaman->sum(
            'total_dibayar'
        );

        $sisaPiutang = $semuaPeminjaman->sum(function ($item) {
            return max(
                0,
                (float) $item->jumlah_pinjaman -
                (float) ($item->total_dibayar ?? 0)
            );
        });

        return view('ketua.laporan-peminjaman.index', compact(
            'peminjaman',
            'totalPengajuan',
            'jumlahMenunggu',
            'jumlahDisetujui',
            'jumlahDitolak',
            'totalPinjaman',
            'totalPembayaran',
            'sisaPiutang'
        ));
    }
}
