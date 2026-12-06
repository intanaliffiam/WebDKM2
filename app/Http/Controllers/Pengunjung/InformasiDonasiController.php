<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\InformasiDonasi;
use Illuminate\View\View;

class InformasiDonasiController extends Controller
{
    public function index(): View
    {
        $informasi = InformasiDonasi::where('status_aktif', true)->first();

        return view('pengunjung.informasi-donasi', [
            'informasi' => $informasi,
            'pageTitle' => 'Informasi Donasi',
        ]);
    }
}
