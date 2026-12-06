<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Donasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonasiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_donatur' => 'required|string|max:150',
            'nomor_telepon' => 'required|string|max:30',
            'kategori_donasi' => 'required|string|max:100',
            'jumlah' => 'required|numeric|min:1000',
            'metode_pembayaran' => 'required|in:transfer,qris',
            'tanggal_pembayaran' => 'required|date|before_or_equal:today',
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'pesan' => 'nullable|string|max:1000',
        ], [
            'nama_donatur.required' => 'Nama donatur wajib diisi.',
            'nomor_telepon.required' => 'Nomor telepon wajib diisi.',
            'jumlah.min' => 'Minimal donasi adalah Rp1.000.',
            'tanggal_pembayaran.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
            'bukti_transfer.required' => 'Bukti pembayaran wajib diunggah.',
            'bukti_transfer.image' => 'File harus berupa gambar.',
            'bukti_transfer.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);

        $path = $request->file('bukti_transfer')
            ->store('bukti-donasi', 'public');

        try {
            Donasi::create([
                'nama_donatur' => $validated['nama_donatur'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'kategori_donasi' => $validated['kategori_donasi'],
                'jumlah' => $validated['jumlah'],
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
                'bukti_transfer' => $path,
                'pesan' => $validated['pesan'] ?? null,
                'status' => 'menunggu',
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()
            ->route('pengunjung.donasi')
            ->with('success', 'Terima kasih! Donasi berhasil dikirim dan sedang menunggu verifikasi Bendahara.');
    }
}
