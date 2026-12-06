<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PengurusController extends Controller
{
    public function index(): View
    {
        $pengurus = Pengurus::orderBy('urutan')
            ->orderBy('nama')
            ->get();

        return view('admin.pengurus.index', [
            'pengurus' => $pengurus,
            'pageTitle' => 'Data Pengurus',
        ]);
    }

    public function create(): View
    {
        return view('admin.pengurus.create', [
            'pageTitle' => 'Tambah Pengurus',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'periode' => ['nullable', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')
                ->store('pengurus', 'public');
        }

        Pengurus::create($validated);

        return redirect()
            ->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil ditambahkan.');
    }

    public function edit(Pengurus $penguru): View
    {
        return view('admin.pengurus.edit', [
            'pengurus' => $penguru,
            'pageTitle' => 'Edit Pengurus',
        ]);
    }

    public function update(Request $request, Pengurus $penguru): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'jabatan' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'periode' => ['nullable', 'string', 'max:50'],
            'urutan' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('foto')) {
            if ($penguru->foto) {
                Storage::disk('public')->delete($penguru->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('pengurus', 'public');
        }

        $penguru->update($validated);

        return redirect()
            ->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Pengurus $penguru): RedirectResponse
{
    if ($penguru->foto) {
        Storage::disk('public')->delete($penguru->foto);
    }

    $penguru->delete();

    return redirect()
        ->route('admin.pengurus.index')
        ->with('success', 'Data pengurus berhasil dihapus.');
}
}

