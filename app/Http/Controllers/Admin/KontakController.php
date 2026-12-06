<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kontak;
use Illuminate\Http\Request;


class KontakController extends Controller
{
    public function index()
    {
        $kontak = Kontak::firstOrCreate([]);

        return view('admin.kontak.index', compact('kontak'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_masjid' => 'nullable|string|max:255',
            'nomor_whatsapp' => 'nullable|string|max:30',
            'nomor_telepon' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'alamat' => 'nullable|string',
            'google_maps' => 'nullable|string',
            'instagram' => 'nullable|string|max:255',
            'facebook' => 'nullable|string|max:255',
            'youtube' => 'nullable|string|max:255',
        ]);

        $kontak = Kontak::firstOrCreate([]);
        $kontak->update($validated);

        return redirect()
            ->route('admin.kontak.index')
            ->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}
