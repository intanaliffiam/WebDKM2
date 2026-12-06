<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InformasiDonasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InformasiDonasiController extends Controller
{
    /**
     * Menampilkan halaman Informasi Donasi.
     */
    public function index(): View
    {
        $informasi = InformasiDonasi::first();

        return view('admin.informasi-donasi.index', [
            'informasi' => $informasi,
            'pageTitle' => 'Informasi Donasi',
        ]);
    }

    /**
     * Menyimpan atau memperbarui Informasi Donasi.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tujuan_donasi' => ['nullable', 'string'],
            'program_donasi' => ['nullable', 'string'],
            'nama_bank' => ['nullable', 'string', 'max:255'],
            'nomor_rekening' => ['nullable', 'string', 'max:100'],
            'atas_nama' => ['nullable', 'string', 'max:255'],
            'gambar_qris' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $informasi = InformasiDonasi::first();

        if (!$informasi) {
            $informasi = new InformasiDonasi();
        }

        if ($request->hasFile('gambar_qris')) {
            if ($informasi->gambar_qris) {
                Storage::disk('public')->delete($informasi->gambar_qris);
            }

            $validated['gambar_qris'] = $request
                ->file('gambar_qris')
                ->store('informasi-donasi', 'public');
        }

        $validated['status_aktif'] = $request->boolean('status_aktif');

        $informasi->fill($validated);
        $informasi->save();

        return redirect()
            ->route('admin.informasi-donasi.index')
            ->with('success', 'Informasi Donasi berhasil disimpan.');
    }
}
