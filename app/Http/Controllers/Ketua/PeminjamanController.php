<?php

namespace App\Http\Controllers\Ketua;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // ========================================
    // DAFTAR PENGAJUAN PEMINJAMAN
    // ========================================

    public function index(Request $request)
    {
        $jumlahMenunggu = Peminjaman::where('status', 'menunggu')->count();

        $jumlahDisetujui = Peminjaman::where('status', 'disetujui')->count();

        $jumlahDitolak = Peminjaman::where('status', 'ditolak')->count();

        $query = Peminjaman::with(['penyetuju', 'pencatat']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_peminjaman', 'like', "%{$cari}%")
                    ->orWhere('nama_peminjam', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%");
            });
        }

        $peminjaman = $query
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('ketua.peminjaman.index', compact(
            'jumlahMenunggu',
            'jumlahDisetujui',
            'jumlahDitolak',
            'peminjaman'
        ));
    }


    // ========================================
    // DETAIL PENGAJUAN
    // ========================================

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'penyetuju',
            'pencatat',
            'pembayaran' => function ($query) {
                $query->latest('tanggal_bayar')->latest('id');
            },
        ]);

        $totalDibayar = $peminjaman->pembayaran->sum('jumlah_bayar');

        $sisaPinjaman = max(
            0,
            (float) $peminjaman->jumlah_pinjaman - (float) $totalDibayar
        );

        return view('ketua.peminjaman.detail', compact(
            'peminjaman',
            'totalDibayar',
            'sisaPinjaman'
        ));
    }


    // ========================================
    // MENYETUJUI PENGAJUAN
    // ========================================

    public function setujui(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan_keputusan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($peminjaman, $validated) {

            $data = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu') {
                throw new \RuntimeException(
                    'Pengajuan ini sudah memiliki keputusan.'
                );
            }

            $data->update([
                'status' => 'disetujui',
                'disetujui_oleh' => auth()->id(),
                'tanggal_keputusan' => now(),
                'catatan_keputusan' =>
                    $validated['catatan_keputusan'] ?? null,
            ]);
        });

        return redirect()
            ->route('ketua.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil disetujui.');
    }


    // ========================================
    // MENOLAK PENGAJUAN
    // ========================================

    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan_keputusan' => 'required|string|max:1000',
        ], [
            'catatan_keputusan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($peminjaman, $validated) {

            $data = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data->status !== 'menunggu') {
                throw new \RuntimeException(
                    'Pengajuan ini sudah memiliki keputusan.'
                );
            }

            $data->update([
                'status' => 'ditolak',
                'disetujui_oleh' => auth()->id(),
                'tanggal_keputusan' => now(),
                'catatan_keputusan' => $validated['catatan_keputusan'],
            ]);
        });

        return redirect()
            ->route('ketua.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil ditolak.');
    }
}
