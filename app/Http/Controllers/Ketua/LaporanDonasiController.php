<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;

class LaporanDonasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Donasi::query();

        // Filter berdasarkan tanggal awal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate(
                'created_at',
                '>=',
                $request->tanggal_mulai
            );
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate(
                'created_at',
                '<=',
                $request->tanggal_akhir
            );
        }

        // Filter berdasarkan status donasi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian nama donatur atau kategori
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_donatur', 'like', "%{$cari}%")
                    ->orWhere('kategori_donasi', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%");
            });
        }

        $donasi = (clone $query)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Ringkasan keseluruhan donasi
        $totalDonatur = Donasi::count();

        $jumlahMenunggu = Donasi::where('status', 'menunggu')
            ->count();

        $jumlahTerverifikasi = Donasi::where('status', 'terverifikasi')
            ->count();

        $jumlahDitolak = Donasi::where('status', 'ditolak')
            ->count();

        // Total nominal donasi yang sudah diverifikasi
        $totalDonasi = Donasi::where('status', 'terverifikasi')
            ->sum('jumlah');

        return view('ketua.laporan-donasi.index', compact(
            'donasi',
            'totalDonatur',
            'jumlahMenunggu',
            'jumlahTerverifikasi',
            'jumlahDitolak',
            'totalDonasi'
        ));
    }
}
