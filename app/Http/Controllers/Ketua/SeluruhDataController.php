<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SeluruhDataController extends Controller
{
    public function index(Request $request)
    {
        $kategori = [
            'profil' => [
                'nama' => 'Profil Masjid',
                'grup' => 'Informasi Masjid',
                'tabel' => 'profil_masjid',
            ],
            'pengurus' => [
                'nama' => 'Data Pengurus',
                'grup' => 'Informasi Masjid',
                'tabel' => 'pengurus',
            ],
            'artikel' => [
                'nama' => 'Artikel',
                'grup' => 'Informasi Masjid',
                'tabel' => 'artikel',
            ],
            'kegiatan' => [
                'nama' => 'Kegiatan',
                'grup' => 'Informasi Masjid',
                'tabel' => 'kegiatan',
            ],
            'galeri' => [
                'nama' => 'Galeri',
                'grup' => 'Informasi Masjid',
                'tabel' => 'galleries',
            ],
            'informasi-donasi' => [
                'nama' => 'Informasi Donasi',
                'grup' => 'Informasi Masjid',
                'tabel' => 'informasi_donasi',
            ],
            'kontak' => [
                'nama' => 'Kontak',
                'grup' => 'Informasi Masjid',
                'tabel' => 'kontak',
            ],
            'donasi' => [
                'nama' => 'Data Donasi',
                'grup' => 'Keuangan',
                'tabel' => 'donasis',
            ],
            'transaksi' => [
                'nama' => 'Transaksi Keuangan',
                'grup' => 'Keuangan',
                'tabel' => 'transaksi_keuangan',
            ],
            'utang' => [
                'nama' => 'Utang Masjid',
                'grup' => 'Keuangan',
                'tabel' => 'utang_masjid',
            ],
            'peminjaman' => [
                'nama' => 'Data Peminjaman',
                'grup' => 'Peminjaman',
                'tabel' => 'peminjaman',
            ],
            'pembayaran-peminjaman' => [
                'nama' => 'Pembayaran Peminjaman',
                'grup' => 'Peminjaman',
                'tabel' => 'pembayaran_peminjaman',
            ],
        ];

        // Menghitung jumlah data setiap kategori
        foreach ($kategori as $key => $item) {
            $kategori[$key]['jumlah'] = Schema::hasTable($item['tabel'])
                ? DB::table($item['tabel'])->count()
                : 0;
        }

        $jenis = $request->input('jenis');

        $data = null;
        $kolom = [];
        $namaKategori = null;

        // Menampilkan data sesuai kategori yang dipilih
        if ($jenis && isset($kategori[$jenis])) {
            $item = $kategori[$jenis];
            $tabel = $item['tabel'];

            $namaKategori = $item['nama'];

            if (Schema::hasTable($tabel)) {

                $kolomTerlarang = [
                    'password',
                    'remember_token',
                    'user_agent',
                ];

                $kolom = array_values(array_diff(
                    Schema::getColumnListing($tabel),
                    $kolomTerlarang
                ));

                $query = DB::table($tabel)->select($kolom);

                // Pencarian data
                if ($request->filled('cari')) {
                    $cari = $request->cari;

                    $kolomCari = [];

                    foreach ($kolom as $namaKolom) {
                        $tipe = Schema::getColumnType($tabel, $namaKolom);

                        if (in_array($tipe, ['string', 'text', 'varchar', 'char'])) {
                            $kolomCari[] = $namaKolom;
                        }
                    }

                    if (!empty($kolomCari)) {
                        $query->where(function ($q) use ($kolomCari, $cari) {
                            foreach ($kolomCari as $namaKolom) {
                                $q->orWhere($namaKolom, 'like', "%{$cari}%");
                            }
                        });
                    }
                }

                // Urutkan berdasarkan data terbaru
                if (in_array('created_at', $kolom)) {
                    $query->orderByDesc('created_at');
                } elseif (in_array('id', $kolom)) {
                    $query->orderByDesc('id');
                }

                $data = $query->paginate(10)->withQueryString();
            }
        }

        $totalSeluruhData = collect($kategori)->sum('jumlah');

        return view('ketua.seluruh-data.index', compact(
            'kategori',
            'jenis',
            'data',
            'kolom',
            'namaKategori',
            'totalSeluruhData'
        ));
    }
}
