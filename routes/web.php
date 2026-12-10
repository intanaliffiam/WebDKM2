
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\Pengunjung\DonasiController;

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfilMasjidController;
use App\Http\Controllers\Admin\JadwalSalatController;
use App\Http\Controllers\Admin\InformasiDonasiController;
use App\Http\Controllers\Admin\PengurusController;
use App\Http\Controllers\Admin\ArtikelController;
use App\Http\Controllers\Admin\KegiatanGalleryController;
use App\Http\Controllers\Admin\KontakController;

use App\Http\Controllers\Bendahara\DashboardController as BendaharaDashboardController;
use App\Http\Controllers\Bendahara\KasDalamController;
use App\Http\Controllers\Bendahara\KasLuarController;
use App\Http\Controllers\Bendahara\UtangMasjidController;
use App\Http\Controllers\Bendahara\TransaksiKeuanganController;
use App\Http\Controllers\Bendahara\ValidasiDonasiController;
use App\Http\Controllers\Bendahara\PeminjamanController;
use App\Http\Controllers\Bendahara\LaporanKeuanganController;

use App\Http\Controllers\Ketua\DashboardController as KetuaDashboardController;
use App\Http\Controllers\Ketua\PeminjamanController as KetuaPeminjamanController;
use App\Http\Controllers\Ketua\AktivitasPenggunaController;
use App\Http\Controllers\Ketua\SeluruhDataController;
use App\Http\Controllers\Ketua\LaporanKeuanganController as KetuaLaporanKeuanganController;
use App\Http\Controllers\Ketua\LaporanDonasiController;
use App\Http\Controllers\Ketua\LaporanPeminjamanController;


// ========================================
// HALAMAN UTAMA PENGUNJUNG
// ========================================

Route::get('/', [PengunjungController::class, 'index'])
    ->name('beranda');


// ========================================
// HALAMAN PUBLIK - PUSAT INFORMASI
// ========================================

Route::get('/pusat-informasi', [PengunjungController::class, 'pusatInformasi'])
    ->name('pengunjung.pusat-informasi');

Route::get('/pengurus', [PengunjungController::class, 'pengurus'])
    ->name('pengunjung.pengurus');

Route::get('/donasi', [PengunjungController::class, 'donasi'])
    ->name('pengunjung.donasi');

    Route::post('/donasi/kirim', [DonasiController::class, 'store'])
    ->name('pengunjung.donasi.store');

Route::get('/kontak', [PengunjungController::class, 'kontak'])
    ->name('pengunjung.kontak');

    Route::get('/tentang-masjid', [PengunjungController::class, 'tentangMasjid'])
    ->name('pengunjung.tentang-masjid');

    Route::get('/laporan-keuangan', [PengunjungController::class, 'laporanKeuangan'])
    ->name('pengunjung.laporan-keuangan');
    Route::get('/kegiatan-galeri', [PengunjungController::class, 'kegiatanGaleri'])
    ->name('pengunjung.kegiatan-galeri');

Route::get('/kegiatan-galeri/{kegiatan}', [PengunjungController::class, 'detailKegiatan'])
    ->name('pengunjung.kegiatan-galeri.detail');

Route::get('/artikel', [PengunjungController::class, 'artikel'])
    ->name('pengunjung.artikel');

    Route::get('/artikel/{id}', [PengunjungController::class, 'detailArtikel'])
    ->whereNumber('id')
    ->name('pengunjung.artikel.detail');


// DAFTAR ARTIKEL
Route::get('/artikel', [PengunjungController::class, 'artikel'])
    ->name('pengunjung.artikel');

// DETAIL ARTIKEL
Route::get('/artikel/{id}', [PengunjungController::class, 'detailArtikel'])
    ->whereNumber('id')
    ->name('pengunjung.artikel.detail');


// ========================================
// HALAMAN KEGIATAN & GALERI PENGUNJUNG
// ========================================

Route::get('/kegiatan-galeri', [
    PengunjungController::class,
    'kegiatanGaleri'
])->name('pengunjung.kegiatan-galeri');

// DETAIL KEGIATAN
Route::get('/kegiatan-galeri/{kegiatan}', [
    PengunjungController::class,
    'detailKegiatan'
])->name('pengunjung.kegiatan-galeri.detail');


// ========================================
// HALAMAN LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});


// ========================================
// LOGOUT
// ========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ========================================
// DASHBOARD ADMIN KONTEN
// ========================================

Route::middleware(['auth', 'role:admin', 'catat.aktivitas'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // PROFIL MASJID
        Route::get('/profil', [ProfilMasjidController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilMasjidController::class, 'update'])
            ->name('profil.update');

        // JADWAL SALAT
        Route::get('/jadwal-salat', [JadwalSalatController::class, 'index'])
            ->name('jadwal-salat.index');

        // INFORMASI DONASI
        Route::get('/informasi-donasi', [InformasiDonasiController::class, 'index'])
            ->name('informasi-donasi.index');

        Route::put('/informasi-donasi', [InformasiDonasiController::class, 'update'])
            ->name('informasi-donasi.update');

        // PENGURUS
        Route::resource('pengurus', PengurusController::class);

        // ARTIKEL
        Route::resource('artikel', ArtikelController::class);

        // KEGIATAN & GALERI
        Route::delete(
            'kegiatan-galeri/foto/{foto}',
            [KegiatanGalleryController::class, 'destroyFoto']
        )->name('kegiatan-galeri.foto.destroy');

        Route::resource('kegiatan-galeri', KegiatanGalleryController::class)
            ->parameters(['kegiatan-galeri' => 'kegiatan']);

        // KONTAK
        Route::get('/kontak', [KontakController::class, 'index'])
            ->name('kontak.index');

        Route::put('/kontak', [KontakController::class, 'update'])
            ->name('kontak.update');

    });


// ========================================
// DASHBOARD BENDAHARA
// ========================================

Route::middleware(['auth', 'role:bendahara', 'catat.aktivitas'])
    ->prefix('bendahara')
    ->name('bendahara.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [BendaharaDashboardController::class, 'index'])
            ->name('dashboard');


        // KAS DALAM
        Route::get('/kas-dalam', [KasDalamController::class, 'index'])
            ->name('kas-dalam.index');

        Route::post('/kas-dalam', [KasDalamController::class, 'store'])
            ->name('kas-dalam.store');

        Route::delete('/kas-dalam/{transaksi}', [KasDalamController::class, 'destroy'])
            ->name('kas-dalam.destroy');


        // KAS LUAR
        Route::get('/kas-luar', [KasLuarController::class, 'index'])
            ->name('kas-luar.index');


        // UTANG MASJID
        Route::get('/utang-masjid', [UtangMasjidController::class, 'index'])
            ->name('utang-masjid.index');

        Route::post('/utang-masjid', [UtangMasjidController::class, 'store'])
            ->name('utang-masjid.store');

        Route::put('/utang-masjid/{utang}', [UtangMasjidController::class, 'update'])
            ->name('utang-masjid.update');

        Route::post('/utang-masjid/{utang}/pembayaran', [UtangMasjidController::class, 'pembayaran'])
            ->name('utang-masjid.pembayaran');

        Route::delete('/utang-masjid/{utang}', [UtangMasjidController::class, 'destroy'])
            ->name('utang-masjid.destroy');


        // TRANSAKSI KEUANGAN
        Route::get('/transaksi-keuangan', [TransaksiKeuanganController::class, 'index'])
            ->name('transaksi-keuangan.index');


        // VALIDASI DONASI
        Route::get('/validasi-donasi', [ValidasiDonasiController::class, 'index'])
            ->name('validasi-donasi.index');

            // DETAIL DONASI
Route::get('/validasi-donasi/{donasi}', [ValidasiDonasiController::class, 'show'])
    ->name('validasi-donasi.show');

        Route::patch('/validasi-donasi/{donasi}', [ValidasiDonasiController::class, 'validasi'])
            ->name('validasi-donasi.validasi');


        
// PEMINJAMAN
Route::get('/peminjaman', [PeminjamanController::class, 'index'])
    ->name('peminjaman.index');

Route::get('/peminjaman/tambah', [PeminjamanController::class, 'create'])
    ->name('peminjaman.create');

Route::post('/peminjaman', [PeminjamanController::class, 'store'])
    ->name('peminjaman.store');

Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
    ->name('peminjaman.show');

Route::post(
    '/peminjaman/{peminjaman}/pembayaran',
    [PeminjamanController::class, 'storePembayaran']
)->name('peminjaman.pembayaran.store');

Route::get('/peminjaman/{peminjaman}/edit', [PeminjamanController::class, 'edit'])
    ->name('peminjaman.edit');

Route::put('/peminjaman/{peminjaman}', [PeminjamanController::class, 'update'])
    ->name('peminjaman.update');

Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy'])
    ->name('peminjaman.destroy');


        // LAPORAN KEUANGAN
        Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'index'])
            ->name('laporan-keuangan.index');

        Route::get('/laporan-keuangan/export-excel', [LaporanKeuanganController::class, 'exportExcel'])
            ->name('laporan-keuangan.export-excel');

        Route::get('/laporan-keuangan/export-pdf', [LaporanKeuanganController::class, 'exportPdf'])
            ->name('laporan-keuangan.export-pdf');

    });


// ========================================
// DASHBOARD KETUA DKM
// ========================================

Route::middleware(['auth', 'role:ketua_dkm'])
    ->prefix('ketua')
    ->name('ketua.')
    ->group(function () {

        // DASHBOARD
        Route::get('/dashboard', [KetuaDashboardController::class, 'index'])
            ->name('dashboard');

// AKTIVITAS PENGGUNA
Route::get('/aktivitas-pengguna', [AktivitasPenggunaController::class, 'index'])
    ->name('aktivitas-pengguna.index');

    // SELURUH DATA
Route::get('/seluruh-data', [SeluruhDataController::class, 'index'])
    ->name('seluruh-data.index');

    // LAPORAN KEUANGAN
Route::get('/laporan-keuangan', [KetuaLaporanKeuanganController::class, 'index'])
    ->name('laporan-keuangan.index');

//LAPORAN DONASI
  Route::get('/laporan-donasi', [LaporanDonasiController::class, 'index'])
    ->name('laporan-donasi.index');

    //LAPORAN PEMINJAMAN 
    Route::get('/laporan-peminjaman', [LaporanPeminjamanController::class, 'index'])
    ->name('laporan-peminjaman.index');

Route::get('/laporan-keuangan/export-excel', [KetuaLaporanKeuanganController::class, 'exportExcel'])
    ->name('laporan-keuangan.export-excel');

Route::get('/laporan-keuangan/export-pdf', [KetuaLaporanKeuanganController::class, 'exportPdf'])
    ->name('laporan-keuangan.export-pdf');

        // PERSETUJUAN PEMINJAMAN
        Route::get('/peminjaman', [KetuaPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::get('/peminjaman/{peminjaman}', [KetuaPeminjamanController::class, 'show'])
            ->name('peminjaman.show');

        Route::patch('/peminjaman/{peminjaman}/setujui', [KetuaPeminjamanController::class, 'setujui'])
            ->name('peminjaman.setujui');

        Route::patch('/peminjaman/{peminjaman}/tolak', [KetuaPeminjamanController::class, 'tolak'])
            ->name('peminjaman.tolak');

    });
