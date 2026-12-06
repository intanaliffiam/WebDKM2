<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Kegiatan;
use App\Models\Gallery;
use App\Models\InformasiDonasi;
use App\Models\AktivitasPengguna;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalArtikel = Artikel::count();

        $totalKegiatan = Kegiatan::count();

        $totalFotoGaleri = Gallery::count();

        $informasiDonasi = InformasiDonasi::where('status_aktif', true)
            ->exists();

        $aktivitasTerbaru = AktivitasPengguna::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalArtikel',
            'totalKegiatan',
            'totalFotoGaleri',
            'informasiDonasi',
            'aktivitasTerbaru'
        ));
    }
}
