<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\TransaksiKeuangan;
use App\Models\UtangMasjid;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TransaksiKeuanganController extends Controller
{
    public function index(Request $request)
    {
        // ========================================
        // RINGKASAN KAS
        // Hanya menghitung transaksi kas.
        // Catatan utang baru tidak masuk perhitungan.
        // ========================================

        $totalPemasukan = TransaksiKeuangan::where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldo = $totalPemasukan - $totalPengeluaran;


        // ========================================
        // AMBIL TRANSAKSI KAS
        // ========================================

        $query = TransaksiKeuangan::query();

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_transaksi', 'like', "%{$cari}%")
                    ->orWhere('kategori', 'like', "%{$cari}%")
                    ->orWhere('keterangan', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $transaksiKas = $query->get();


        // ========================================
        // AMBIL CATATAN UTANG BARU
        // Catatan ini bukan pemasukan/pengeluaran.
        // ========================================

        $transaksiUtang = collect();

        // Catatan utang ditampilkan saat filter jenis
        // kosong atau pengguna memilih "utang".
        if (!$request->filled('jenis') || $request->jenis === 'utang') {

            $queryUtang = UtangMasjid::query();

            if ($request->filled('cari')) {
                $cari = $request->cari;

                $queryUtang->where(function ($q) use ($cari) {
                    $q->where('kode_utang', 'like', "%{$cari}%")
                        ->orWhere('nama_pemberi_utang', 'like', "%{$cari}%")
                        ->orWhere('kategori', 'like', "%{$cari}%")
                        ->orWhere('keterangan', 'like', "%{$cari}%");
                });
            }

            if ($request->filled('tanggal_mulai')) {
                $queryUtang->whereDate('tanggal_utang', '>=', $request->tanggal_mulai);
            }

            if ($request->filled('tanggal_akhir')) {
                $queryUtang->whereDate('tanggal_utang', '<=', $request->tanggal_akhir);
            }

            $transaksiUtang = $queryUtang->get()->map(function ($utang) {

                $item = new \stdClass();

                $item->id = $utang->id;
                $item->kode_transaksi = $utang->kode_utang;
                $item->tanggal = $utang->tanggal_utang;
                $item->jenis = 'utang';
                $item->kategori = 'Pencatatan Utang';
                $item->keterangan =
                    'Utang kepada ' . $utang->nama_pemberi_utang
                    . ' - ' . ($utang->keterangan ?: 'Tidak ada keterangan');

                $item->jumlah = $utang->jumlah_utang;
                $item->bukti_transaksi = null;

                return $item;
            });
        }


        // ========================================
        // GABUNGKAN TRANSAKSI KAS DAN CATATAN UTANG
        // ========================================

        $semuaTransaksi = $transaksiKas
            ->concat($transaksiUtang)
            ->sortByDesc(function ($item) {
                return strtotime($item->tanggal);
            })
            ->values();


        // ========================================
        // PAGINATION MANUAL
        // ========================================

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $dataHalaman = $semuaTransaksi
            ->slice(($currentPage - 1) * $perPage, $perPage)
            ->values();

        $transaksi = new LengthAwarePaginator(
            $dataHalaman,
            $semuaTransaksi->count(),
            $perPage,
            $currentPage,
            [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        return view('bendahara.transaksi-keuangan.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'transaksi'
        ));
    }
}
