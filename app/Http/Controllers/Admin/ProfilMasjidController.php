<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilMasjid;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfilMasjidController extends Controller
{
    public function index(): View
    {
        $profil = ProfilMasjid::first();

        return view('admin.profil.index', compact('profil'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_masjid' => ['required', 'string', 'max:150'],
            'nama_resmi' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'kelurahan' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'sejarah' => ['nullable', 'string'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'maps_embed' => ['nullable', 'string'],

            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'foto_masjid' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $profil = ProfilMasjid::first();

        if (!$profil) {
            $profil = new ProfilMasjid();
        }

        foreach (['logo', 'foto_masjid'] as $field) {
            unset($validated[$field]);

            if ($request->hasFile($field)) {
                $oldFile = $profil->$field;

                $validated[$field] = $request->file($field)
                    ->store('profil-masjid', 'public');

                if ($oldFile) {
                    Storage::disk('public')->delete($oldFile);
                }
            }
        }

        $profil->fill($validated);
        $profil->save();

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil Masjid berhasil diperbarui.');
    }
}
