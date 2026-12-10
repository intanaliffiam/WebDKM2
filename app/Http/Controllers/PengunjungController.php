<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengurus;
use App\Models\Kontak;
use App\Models\ProfilMasjid;
use App\Models\PengaturanJadwalSalat;
use App\Models\Kegiatan;
use App\Models\Gallery;
use App\Models\Artikel;
use App\Models\InformasiDonasi;
use App\Models\TransaksiKeuangan;
use App\Models\Peminjaman;
use App\Models\UtangMasjid;
use App\Models\Donasi;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class PengunjungController extends Controller
{
    // =====================================
    // HALAMAN BERANDA PENGUNJUNG
    // =====================================

    public function index()
    {
        $kontak = Kontak::first();
        $profil = ProfilMasjid::first();

        $pengaturanJadwal = PengaturanJadwalSalat::where(
            'status_aktif',
            true
        )->first();

        $jadwalSalat = [
            'subuh' => '--:--',
            'syuruq' => '--:--',
            'zuhur' => '--:--',
            'asar' => '--:--',
            'magrib' => '--:--',
            'isya' => '--:--',
        ];

        $tanggalHijriah = null;

        if ($pengaturanJadwal) {

            $tanggal = Carbon::now(
                $pengaturanJadwal->zona_waktu
            )->format('d-m-Y');

            $cacheKey = 'jadwal_salat_pengunjung_' . md5(
                $tanggal .
                $pengaturanJadwal->latitude .
                $pengaturanJadwal->longitude .
                $pengaturanJadwal->metode_perhitungan
            );

            try {

                $dataApi = Cache::remember(
                    $cacheKey,
                    now()->addHours(12),
                    function () use ($pengaturanJadwal, $tanggal) {

                        $response = Http::timeout(15)->get(
                            "https://api.aladhan.com/v1/timings/{$tanggal}",
                            [
                                'latitude' => $pengaturanJadwal->latitude,
                                'longitude' => $pengaturanJadwal->longitude,
                                'method' => $pengaturanJadwal->metode_perhitungan,
                            ]
                        );

                        $response->throw();

                        return $response->json('data');
                    }
                );

                if (!empty($dataApi['timings'])) {

                    $timings = $dataApi['timings'];

                    $jadwalSalat = [
                        'subuh' => $timings['Fajr'] ?? '--:--',
                        'syuruq' => $timings['Sunrise'] ?? '--:--',
                        'zuhur' => $timings['Dhuhr'] ?? '--:--',
                        'asar' => $timings['Asr'] ?? '--:--',
                        'magrib' => $timings['Maghrib'] ?? '--:--',
                        'isya' => $timings['Isha'] ?? '--:--',
                    ];

                    if (!empty($dataApi['date']['hijri'])) {

                        $hijri = $dataApi['date']['hijri'];

                        $tanggalHijriah =
                            ($hijri['day'] ?? '') . ' ' .
                            ($hijri['month']['en'] ?? '') . ' ' .
                            ($hijri['year'] ?? '');
                    }
                }

            } catch (\Throwable $e) {
                report($e);
            }
        }

        // KEGIATAN TERBARU BESERTA GALERI
        $kegiatans = Kegiatan::with([
            'galleries' => function ($query) {
                $query->latest();
            }
        ])
            ->orderByDesc('tanggal')
            ->take(3)
            ->get();

        // ARTIKEL TERBARU
        $artikels = Artikel::where('status', 'terbit')
            ->whereNotNull('tanggal_terbit')
            ->orderByDesc('tanggal_terbit')
            ->take(3)
            ->get();

        // DATA PENGURUS
        $daftarPengurus = Pengurus::orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('pengunjung.beranda', compact(
            'kontak',
            'profil',
            'jadwalSalat',
            'tanggalHijriah',
            'kegiatans',
            'artikels',
            'daftarPengurus'
        ));
    }


    // =====================================
    // HALAMAN PUSAT INFORMASI
    // =====================================

    public function pusatInformasi()
    {
        return view('pengunjung.pusat-informasi');
    }


    // =====================================
    // HALAMAN DATA PENGURUS
    // =====================================

    public function pengurus()
    {
        $daftarPengurus = Pengurus::orderBy('urutan')
            ->orderBy('nama')
            ->get();

        $profil = ProfilMasjid::first();

        return view('pengunjung.pengurus', compact(
            'daftarPengurus',
            'profil'
        ));
    }


    // =====================================
    // HALAMAN INFORMASI DONASI
    // =====================================

    public function donasi()
    {
        $informasi = InformasiDonasi::where('status_aktif', true)
            ->first();

        return view('pengunjung.donasi', compact('informasi'));
    }


    // =====================================
    // HALAMAN KONTAK MASJID
    // =====================================

    public function kontak()
    {
        $kontak = Kontak::first();

        return view('pengunjung.kontak', compact('kontak'));
    }


    // =====================================
    // HALAMAN TENTANG MASJID
    // =====================================

    public function tentangMasjid()
    {
        $profil = ProfilMasjid::first();
        $kontak = Kontak::first();

        return view('pengunjung.tentang-masjid', compact(
            'profil',
            'kontak'
        ));
    }


    // =====================================
    // HALAMAN LAPORAN KEUANGAN PUBLIK
    // =====================================

    public function laporanKeuangan()
    {
        // KAS DALAM
        $totalPemasukan = TransaksiKeuangan::where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $kasDalam = $totalPemasukan - $totalPengeluaran;


        // KAS LUAR (PIUTANG)
        $peminjaman = Peminjaman::with('pembayaran')
            ->whereIn('status', ['disetujui', 'belum_lunas'])
            ->get();

        $kasLuar = $peminjaman->sum(function ($item) {
            $totalDibayar = $item->pembayaran->sum('jumlah_bayar');

            return max(
                0,
                (float) $item->jumlah_pinjaman - (float) $totalDibayar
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


        // DONASI TERVERIFIKASI
        $totalDonasi = Donasi::where('status', 'terverifikasi')
            ->sum('jumlah');


        // TRANSAKSI TERBARU
        $transaksiTerbaru = TransaksiKeuangan::latest('tanggal')
            ->latest('id')
            ->take(10)
            ->get();


        return view('pengunjung.laporan-keuangan', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'kasDalam',
            'kasLuar',
            'totalKas',
            'totalUtang',
            'totalDonasi',
            'transaksiTerbaru'
        ));
    }


// =====================================
// HALAMAN KEGIATAN & GALERI
// =====================================

public function kegiatanGaleri(Request $request)
{
    // FILTER TAB
    $tab = $request->query('tab', 'semua');

    if (!in_array($tab, ['semua', 'kegiatan', 'galeri'])) {
        $tab = 'semua';
    }

    $kategori = $request->query('kategori');
    $cari = trim($request->query('cari', ''));

    // DAFTAR KATEGORI
    $kategoris = Kegiatan::whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->distinct()
        ->orderBy('kategori')
        ->pluck('kategori');

    // DATA KEGIATAN
    $kegiatans = Kegiatan::with([
        'galleries' => function ($query) {
            $query->latest();
        }
    ])
        ->when($kategori, function ($query) use ($kategori) {
            $query->where('kategori', $kategori);
        })
        ->when($cari !== '', function ($query) use ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        })
        ->orderByDesc('tanggal')
        ->paginate(9, ['*'], 'kegiatan_page')
        ->withQueryString();

    // DATA GALERI
    $galeris = Gallery::with('kegiatan')
        ->when($kategori, function ($query) use ($kategori) {
            $query->whereHas('kegiatan', function ($k) use ($kategori) {
                $k->where('kategori', $kategori);
            });
        })
        ->when($cari !== '', function ($query) use ($cari) {
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhereHas('kegiatan', function ($k) use ($cari) {
                        $k->where('judul', 'like', "%{$cari}%")
                            ->orWhere('deskripsi', 'like', "%{$cari}%");
                    });
            });
        })
        ->latest()
        ->paginate(12, ['*'], 'galeri_page')
        ->withQueryString();

    return view('pengunjung.kegiatan-galeri', compact(
        'tab',
        'kategori',
        'cari',
        'kategoris',
        'kegiatans',
        'galeris'
    ));
}

    // =====================================
    // DETAIL KEGIATAN
    // =====================================

    public function detailKegiatan(Kegiatan $kegiatan)
    {
        $kegiatan->load([
            'galleries' => function ($query) {
                $query->latest();
            }
        ]);

        return view('pengunjung.detail-kegiatan', compact(
            'kegiatan'
        ));
    }


// =====================================
// HALAMAN ARTIKEL PENGUNJUNG
// =====================================

public function artikel(Request $request)
{
    $kontak = Kontak::first();

    // ARTIKEL UNGGULAN
    $artikelUnggulan = Artikel::where('status', 'terbit')
        ->whereNotNull('tanggal_terbit')
        ->orderByDesc('tanggal_terbit')
        ->first();

    // KATEGORI ARTIKEL
    $kategoris = Artikel::where('status', 'terbit')
        ->whereNotNull('kategori')
        ->where('kategori', '!=', '')
        ->distinct()
        ->orderBy('kategori')
        ->pluck('kategori');

    // ARTIKEL TERBARU
    $artikels = Artikel::where('status', 'terbit')
        ->whereNotNull('tanggal_terbit')

        ->when($artikelUnggulan, function ($query) use ($artikelUnggulan) {
            $query->where('id', '!=', $artikelUnggulan->id);
        })

        ->when($request->filled('kategori'), function ($query) use ($request) {
            $query->where('kategori', $request->kategori);
        })

        ->when($request->filled('cari'), function ($query) use ($request) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('isi', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%");
            });
        })

        ->orderByDesc('tanggal_terbit')
        ->paginate(6)
        ->withQueryString();

    // ARTIKEL PILIHAN
    $artikelPilihan = Artikel::where('status', 'terbit')
        ->whereNotNull('tanggal_terbit')
        ->when($artikelUnggulan, function ($query) use ($artikelUnggulan) {
            $query->where('id', '!=', $artikelUnggulan->id);
        })
        ->orderByDesc('tanggal_terbit')
        ->take(4)
        ->get();

    return view('pengunjung.artikel', compact(
        'kontak',
        'artikelUnggulan',
        'artikels',
        'kategoris',
        'artikelPilihan'
    ));
}


// =====================================
// DETAIL ARTIKEL PENGUNJUNG
// =====================================

public function detailArtikel($id)
{
    $kontak = Kontak::first();

    // AMBIL ARTIKEL YANG SUDAH DITERBITKAN
    $artikel = Artikel::where('status', 'terbit')
        ->whereNotNull('tanggal_terbit')
        ->findOrFail($id);

    // ARTIKEL TERKAIT
    $artikelTerkait = Artikel::where('status', 'terbit')
        ->whereNotNull('tanggal_terbit')
        ->where('id', '!=', $artikel->id)
        ->when($artikel->kategori, function ($query) use ($artikel) {
            $query->where('kategori', $artikel->kategori);
        })
        ->latest('tanggal_terbit')
        ->take(3)
        ->get();

    return view('pengunjung.detail-artikel', compact(
        'kontak',
        'artikel',
        'artikelTerkait'
    ));
}


}
