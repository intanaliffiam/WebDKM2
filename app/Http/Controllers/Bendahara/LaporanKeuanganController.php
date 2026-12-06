<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TransaksiKeuangan;
use App\Models\Peminjaman;
use App\Models\UtangMasjid;
use App\Models\Donasi;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanKeuanganExport;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanKeuanganController extends Controller
{
    /**
     * Mengambil data laporan berdasarkan filter.
     * Dipakai bersama oleh halaman, Excel, dan PDF.
     */
    private function dataLaporan(Request $request): array
    {
        $jenis = $request->input('jenis', 'semua');

        $jenisDiizinkan = [
            'semua',
            'kas-dalam',
            'kas-luar',
            'utang-masjid',
            'donasi',
            'peminjaman',
        ];

        if (!in_array($jenis, $jenisDiizinkan)) {
            $jenis = 'semua';
        }

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        // 1. KAS DALAM
        $transaksi = TransaksiKeuangan::query()
            ->when(!in_array($jenis, ['semua', 'kas-dalam']), function ($query) {
                $query->whereRaw('1 = 0');
            })
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('tanggal', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('tanggal', '<=', $tanggalAkhir);
            })
            ->latest('tanggal')
            ->get();

        $totalPemasukan = $transaksi
            ->where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = $transaksi
            ->where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldoKasDalam = $totalPemasukan - $totalPengeluaran;


        // 2. KAS LUAR / PIUTANG
        $peminjaman = Peminjaman::withSum(
            'pembayaran as total_dibayar',
            'jumlah_bayar'
        )
            ->whereIn('status', [
                'disetujui',
                'belum_lunas',
                'lunas',
            ])
            ->when(
                !in_array($jenis, ['semua', 'kas-luar', 'peminjaman']),
                function ($query) {
                    $query->whereRaw('1 = 0');
                }
            )
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('tanggal_pengajuan', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('tanggal_pengajuan', '<=', $tanggalAkhir);
            })
            ->latest('tanggal_pengajuan')
            ->get();

        $totalPiutangAwal = $peminjaman->sum('jumlah_pinjaman');
        $totalPembayaranPinjaman = $peminjaman->sum('total_dibayar');

        $sisaPiutang = max(
            0,
            $totalPiutangAwal - $totalPembayaranPinjaman
        );


        // 3. UTANG MASJID
        $utang = UtangMasjid::query()
            ->when(
                $jenis !== 'semua' && $jenis !== 'utang-masjid',
                function ($query) {
                    $query->whereRaw('1 = 0');
                }
            )
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('tanggal_utang', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('tanggal_utang', '<=', $tanggalAkhir);
            })
            ->latest('tanggal_utang')
            ->get();

        $totalUtang = $utang->sum('jumlah_utang');
        $totalPembayaranUtang = $utang->sum('jumlah_dibayar');

        $sisaUtang = max(
            0,
            $totalUtang - $totalPembayaranUtang
        );


        // 4. DONASI TERVERIFIKASI
        $donasi = Donasi::query()
            ->where('status', 'terverifikasi')
            ->when(
                $jenis !== 'semua' && $jenis !== 'donasi',
                function ($query) {
                    $query->whereRaw('1 = 0');
                }
            )
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('created_at', '>=', $tanggalMulai);
            })
            ->when($tanggalAkhir, function ($query) use ($tanggalAkhir) {
                $query->whereDate('created_at', '<=', $tanggalAkhir);
            })
            ->latest()
            ->get();

        $totalDonasi = $donasi->sum('jumlah');


        // 5. TOTAL KAS
        // Total Kas = Kas Dalam + Kas Luar.
        // Utang Masjid tidak dikurangkan dari Total Kas.
        $totalKas = $saldoKasDalam + $sisaPiutang;

        return compact(
            'jenis',
            'tanggalMulai',
            'tanggalAkhir',
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKasDalam',
            'peminjaman',
            'totalPiutangAwal',
            'totalPembayaranPinjaman',
            'sisaPiutang',
            'utang',
            'totalUtang',
            'totalPembayaranUtang',
            'sisaUtang',
            'donasi',
            'totalDonasi',
            'totalKas'
        );
    }

    /**
     * Halaman laporan keuangan.
     */
    public function index(Request $request)
    {
        return view(
            'bendahara.laporan-keuangan.index',
            $this->dataLaporan($request)
        );
    }

    /**
     * Export Excel.
     */
    public function exportExcel(Request $request)
    {
        $data = $this->dataLaporan($request);

        $namaFile = 'laporan-keuangan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(
            new LaporanKeuanganExport($data),
            $namaFile
        );
    }

    /**
     * Export PDF.
     */
    public function exportPdf(Request $request)
    {
        $data = $this->dataLaporan($request);

        $pdf = Pdf::loadView(
            'bendahara.laporan-keuangan.pdf',
            $data
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'laporan-keuangan-' . now()->format('Ymd-His') . '.pdf'
        );
    }
}
