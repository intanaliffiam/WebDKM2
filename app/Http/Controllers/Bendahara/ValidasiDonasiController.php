<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ValidasiDonasiController extends Controller
{
    // ========================================
    // HALAMAN VALIDASI DONASI
    // ========================================

    public function index(Request $request)
    {
        $totalDonasi = Donasi::count();

        $donasiMenunggu = Donasi::where('status', 'menunggu')->count();

        $donasiTerverifikasi = Donasi::where('status', 'terverifikasi')->count();

        $donasiDitolak = Donasi::where('status', 'ditolak')->count();

        $totalDanaTerverifikasi = Donasi::where('status', 'terverifikasi')
            ->sum('jumlah');

        $query = Donasi::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_donatur', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%")
                    ->orWhere('kategori_donasi', 'like', "%{$cari}%");
            });
        }

        $donasi = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('bendahara.validasi-donasi.index', compact(
            'totalDonasi',
            'donasiMenunggu',
            'donasiTerverifikasi',
            'donasiDitolak',
            'totalDanaTerverifikasi',
            'donasi'
        ));
    }

    // ========================================
    // DETAIL DONASI
    // ========================================

    public function show(Donasi $donasi)
    {
        $donasi->load('validator');

        return view('bendahara.validasi-donasi.detail', compact('donasi'));
    }

    // ========================================
    // PROSES VALIDASI DONASI
    // SEKALIGUS CATAT KE KAS DALAM
    // ========================================

    public function validasi(Request $request, Donasi $donasi)
    {
        $request->validate([
            'status' => 'required|in:terverifikasi,ditolak',
            'catatan_validasi' => 'nullable|string|max:1000',
        ]);

        $hasil = DB::transaction(function () use ($request, $donasi) {

            // Ambil ulang donasi dan kunci agar tidak diproses bersamaan
            $dataDonasi = Donasi::whereKey($donasi->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cegah validasi ulang
            if ($dataDonasi->status !== 'menunggu') {
                return false;
            }

            // Simpan keputusan Bendahara
            $dataDonasi->update([
                'status' => $request->status,
                'divalidasi_oleh' => auth()->id(),
                'tanggal_validasi' => now(),
                'catatan_validasi' => $request->catatan_validasi,
            ]);

            // Jika ditolak, jangan catat ke Kas Dalam
            if ($request->status === 'ditolak') {
                return true;
            }

            // Kode unik berdasarkan ID donasi
            $kodeTransaksi = 'DON-' . $dataDonasi->id;

            // Tanggal pembayaran, jika kosong gunakan tanggal donasi
            $tanggal = $dataDonasi->tanggal_pembayaran
                ? $dataDonasi->tanggal_pembayaran->format('Y-m-d')
                : $dataDonasi->created_at->format('Y-m-d');

            // Catat otomatis sebagai pemasukan Kas Dalam
            // firstOrCreate mencegah transaksi ganda
            TransaksiKeuangan::firstOrCreate(
                [
                    'kode_transaksi' => $kodeTransaksi,
                ],
                [
                    'jenis' => 'pemasukan',
                    'kategori' => 'Donasi - ' . $dataDonasi->kategori_donasi,
                    'jumlah' => $dataDonasi->jumlah,
                    'keterangan' => 'Donasi dari '
                        . $dataDonasi->nama_donatur
                        . ' (Donasi #' . $dataDonasi->id . ')',
                    'tanggal' => $tanggal,
                    'bukti_transaksi' => $dataDonasi->bukti_transfer,
                    'dicatat_oleh' => auth()->id(),
                ]
            );

            return true;
        });

        if (!$hasil) {
            return redirect()
                ->route('bendahara.validasi-donasi.index')
                ->with('error', 'Donasi ini sudah pernah diproses.');
        }

        $pesan = $request->status === 'terverifikasi'
            ? 'Donasi berhasil diverifikasi dan otomatis dicatat ke Kas Dalam.'
            : 'Donasi berhasil ditolak. Tidak ada pemasukan yang dicatat.';

        return redirect()
            ->route('bendahara.validasi-donasi.index')
            ->with('success', $pesan);
    }
}
