<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengaturanJadwalSalat;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;
use Throwable;

class JadwalSalatController extends Controller
{
    public function index(): View
    {
        $pengaturan = PengaturanJadwalSalat::firstOrCreate(
            ['id' => 1],
            [
                'nama_masjid' => 'Masjid Al-Mujahidin',
                'latitude' => -7.1263056,
                'longitude' => 108.2707222,
                'zona_waktu' => 'Asia/Jakarta',
                'metode_perhitungan' => 20,
                'status_aktif' => true,
            ]
        );

        $jadwal = [];
        $errorApi = null;

        if ($pengaturan->status_aktif) {
            try {
                $zonaWaktu = $pengaturan->zona_waktu ?: 'Asia/Jakarta';

                $tanggal = now($zonaWaktu)->format('d-m-Y');

                $response = Http::acceptJson()
                    ->timeout(20)
                    ->retry(2, 500)
                    ->get(
                        "https://api.aladhan.com/v1/timings/{$tanggal}",
                        [
                            'latitude' => $pengaturan->latitude,
                            'longitude' => $pengaturan->longitude,
                            'method' => $pengaturan->metode_perhitungan,
                            'timezonestring' => $zonaWaktu,
                        ]
                    );

                if (
                    $response->successful()
                    && (int) $response->json('code') === 200
                ) {
                    $timings = $response->json('data.timings', []);

                    $jadwal = [
                        'Subuh' => $timings['Fajr'] ?? '--:--',
                        'Zuhur' => $timings['Dhuhr'] ?? '--:--',
                        'Asar' => $timings['Asr'] ?? '--:--',
                        'Magrib' => $timings['Maghrib'] ?? '--:--',
                        'Isya' => $timings['Isha'] ?? '--:--',
                    ];

                } else {
                    $errorApi = 'Jadwal salat belum berhasil diambil dari layanan Aladhan.';
                }

            } catch (Throwable $e) {
                report($e);

                $errorApi = 'Layanan jadwal salat sedang tidak dapat diakses. Periksa koneksi internet dan coba kembali.';
            }

        } else {
            $errorApi = 'Jadwal salat sedang dinonaktifkan.';
        }

        return view('admin.jadwal-salat.index', [
            'pengaturan' => $pengaturan,
            'jadwal' => $jadwal,
            'errorApi' => $errorApi,
        ]);
    }
}