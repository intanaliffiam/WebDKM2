<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\AktivitasPengguna;
use Illuminate\Http\Request;

class AktivitasPenggunaController extends Controller
{
    public function index(Request $request)
    {
        $query = AktivitasPengguna::query()
            ->whereIn('role', ['admin', 'bendahara']);

        // Filter berdasarkan role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter berdasarkan tanggal mulai
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }

        // Filter berdasarkan tanggal akhir
        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('created_at', '<=', $request->tanggal_akhir);
        }

        // Pencarian aktivitas
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_pengguna', 'like', "%{$cari}%")
                    ->orWhere('aktivitas', 'like', "%{$cari}%")
                    ->orWhere('modul', 'like', "%{$cari}%")
                    ->orWhere('deskripsi', 'like', "%{$cari}%");
            });
        }

        // Data aktivitas terbaru
        $aktivitas = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan aktivitas
        $totalAktivitas = AktivitasPengguna::whereIn('role', ['admin', 'bendahara'])->count();

        $aktivitasAdmin = AktivitasPengguna::where('role', 'admin')->count();

        $aktivitasBendahara = AktivitasPengguna::where('role', 'bendahara')->count();

        return view('ketua.aktivitas-pengguna.index', compact(
            'aktivitas',
            'totalAktivitas',
            'aktivitasAdmin',
            'aktivitasBendahara'
        ));
    }
}
