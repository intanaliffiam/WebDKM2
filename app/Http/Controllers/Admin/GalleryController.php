<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    // MENAMPILKAN DATA GALERI
    public function index()
    {
        $galleries = Gallery::latest()->get();

        return view('admin.galeri.index', compact('galleries'));
    }

    // FORM TAMBAH GALERI
    public function create()
    {
        return view('admin.galeri.create');
    }

    // MENYIMPAN GALERI
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('galeri', 'public');

        $validated['user_id'] = Auth::id();

        Gallery::create($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    // FORM EDIT GALERI
    public function edit(Gallery $galeri)
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    // MEMPERBARUI GALERI
    public function update(Request $request, Gallery $galeri)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'nullable|string|max:100',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'deskripsi' => 'nullable|string',
        ]);

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar) {
                Storage::disk('public')->delete($galeri->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('galeri', 'public');
        }

        $galeri->update($validated);

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Data galeri berhasil diperbarui.');
    }

    // MENGHAPUS GALERI
    public function destroy(Gallery $galeri)
    {
        if ($galeri->gambar) {
            Storage::disk('public')->delete($galeri->gambar);
        }

        $galeri->delete();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
