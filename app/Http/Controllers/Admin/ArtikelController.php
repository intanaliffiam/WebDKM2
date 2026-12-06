<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ArtikelController extends Controller
{
    public function index(): View
    {
        $artikels = Artikel::latest()->get();

        return view('admin.artikel.index', [
            'artikels' => $artikels,
            'pageTitle' => 'Data Artikel',
        ]);
    }

    public function create(): View
    {
        return view('admin.artikel.create', [
            'pageTitle' => 'Tambah Artikel',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'penulis' => ['nullable', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,terbit'],
        ]);

        $validated['slug'] = Str::slug($validated['judul']);

        $slugAwal = $validated['slug'];
        $nomor = 1;

        while (Artikel::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $slugAwal . '-' . $nomor++;
        }

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')
                ->store('artikel', 'public');
        }

        $validated['tanggal_terbit'] = $validated['status'] === 'terbit'
            ? now()
            : null;

        Artikel::create($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel): View
    {
        return view('admin.artikel.edit', [
            'artikel' => $artikel,
            'pageTitle' => 'Edit Artikel',
        ]);
    }

    public function update(Request $request, Artikel $artikel): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'penulis' => ['nullable', 'string', 'max:100'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:draft,terbit'],
        ]);

        $slugBaru = Str::slug($validated['judul']);

        $slugAwal = $slugBaru;
        $nomor = 1;

        while (
            Artikel::where('slug', $slugBaru)
                ->where('id', '!=', $artikel->id)
                ->exists()
        ) {
            $slugBaru = $slugAwal . '-' . $nomor++;
        }

        $validated['slug'] = $slugBaru;

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar) {
                Storage::disk('public')->delete($artikel->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('artikel', 'public');
        } else {
            unset($validated['gambar']);
        }

        $validated['tanggal_terbit'] = $validated['status'] === 'terbit'
            ? ($artikel->tanggal_terbit ?? now())
            : null;

        $artikel->update($validated);

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel): RedirectResponse
    {
        if ($artikel->gambar) {
            Storage::disk('public')->delete($artikel->gambar);
        }

        $artikel->delete();

        return redirect()
            ->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}