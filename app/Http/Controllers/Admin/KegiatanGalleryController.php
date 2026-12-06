<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class KegiatanGalleryController extends Controller
{
    // HALAMAN UTAMA KEGIATAN & GALERI
    public function index()
    {
        $kegiatans = Kegiatan::with('galleries')
            ->latest()
            ->get();

        $totalKegiatan = Kegiatan::count();
        $totalFoto = Gallery::count();

        return view('admin.kegiatan-galeri.index', compact(
            'kegiatans',
            'totalKegiatan',
            'totalFoto'
        ));
    }

    // FORM TAMBAH KEGIATAN
    public function create()
    {
        return view('admin.kegiatan-galeri.create');
    }

    // SIMPAN KEGIATAN DAN FOTO
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $validated, &$uploadedFiles) {
                $kegiatan = Kegiatan::create([
                    'user_id' => Auth::id(),
                    'judul' => $validated['judul'],
                    'kategori' => $validated['kategori'],
                    'tanggal' => $validated['tanggal'],
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ]);

                foreach ($request->file('foto', []) as $foto) {
                    $path = $foto->store('galeri', 'public');
                    $uploadedFiles[] = $path;

                    $kegiatan->galleries()->create([
                        'user_id' => Auth::id(),
                        'judul' => $kegiatan->judul,
                        'kategori' => $kegiatan->kategori,
                        'gambar' => $path,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.kegiatan-galeri.index')
            ->with('success', 'Kegiatan dan dokumentasi berhasil ditambahkan.');
    }

    // FORM EDIT KEGIATAN
    public function edit(Kegiatan $kegiatan)
    {
        $kegiatan->load('galleries');

        return view('admin.kegiatan-galeri.edit', compact('kegiatan'));
    }

    // PERBARUI KEGIATAN
    public function update(Request $request, Kegiatan $kegiatan)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'tanggal' => 'required|date',
            'deskripsi' => 'nullable|string',
            'foto.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $uploadedFiles = [];

        try {
            DB::transaction(function () use ($request, $validated, $kegiatan, &$uploadedFiles) {
                $kegiatan->update([
                    'judul' => $validated['judul'],
                    'kategori' => $validated['kategori'],
                    'tanggal' => $validated['tanggal'],
                    'deskripsi' => $validated['deskripsi'] ?? null,
                ]);

                $kegiatan->galleries()->update([
                    'judul' => $kegiatan->judul,
                    'kategori' => $kegiatan->kategori,
                ]);

                foreach ($request->file('foto', []) as $foto) {
                    $path = $foto->store('galeri', 'public');
                    $uploadedFiles[] = $path;

                    $kegiatan->galleries()->create([
                        'user_id' => Auth::id(),
                        'judul' => $kegiatan->judul,
                        'kategori' => $kegiatan->kategori,
                        'gambar' => $path,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $e;
        }

        return redirect()
            ->route('admin.kegiatan-galeri.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    // HAPUS SATU FOTO
    public function destroyFoto(Gallery $foto)
    {
        if ($foto->gambar) {
            Storage::disk('public')->delete($foto->gambar);
        }

        $foto->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    // HAPUS KEGIATAN BESERTA FOTO
    public function destroy(Kegiatan $kegiatan)
    {
        foreach ($kegiatan->galleries as $foto) {
            if ($foto->gambar) {
                Storage::disk('public')->delete($foto->gambar);
            }
        }

        $kegiatan->delete();

        return redirect()
            ->route('admin.kegiatan-galeri.index')
            ->with('success', 'Kegiatan dan seluruh dokumentasinya berhasil dihapus.');
    }
}
