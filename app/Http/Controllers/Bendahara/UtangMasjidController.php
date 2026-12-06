<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\UtangMasjid;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UtangMasjidController extends Controller
{
    // ========================================
    // HALAMAN UTANG MASJID
    // ========================================

    
public function index()
{
    $semuaUtang = UtangMasjid::all();

    // Ambil utang yang masih aktif
    $utangAktif = $semuaUtang->whereIn('status', [
        'belum_lunas',
        'sebagian'
    ]);

    // Total nilai utang yang masih aktif
    $totalUtang = $utangAktif->sum('jumlah_utang');

    // Total seluruh pembayaran yang pernah dilakukan
    $totalDibayar = $semuaUtang->sum('jumlah_dibayar');

    // Total sisa utang yang belum dibayar
    $sisaUtang = $semuaUtang->sum(function ($item) {
        return max(
            0,
            (float) $item->jumlah_utang - (float) $item->jumlah_dibayar
        );
    });

    // Jumlah pemberi utang yang masih aktif
    $jumlahPemberiUtang = $utangAktif
        ->pluck('nama_pemberi_utang')
        ->unique()
        ->count();

    $utang = UtangMasjid::latest('tanggal_utang')
        ->latest('id')
        ->paginate(10);

    $utang->getCollection()->transform(function ($item) {
        $item->sisa_utang_hitung = max(
            0,
            (float) $item->jumlah_utang - (float) $item->jumlah_dibayar
        );

        return $item;
    });

    return view('bendahara.utang-masjid.index', compact(
        'totalUtang',
        'totalDibayar',
        'sisaUtang',
        'jumlahPemberiUtang',
        'utang'
    ));
}



    // ========================================
    // TAMBAH DATA UTANG
    // ========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pemberi_utang' => 'required|string|max:150',
            'nomor_telepon' => 'nullable|string|max:30',
            'kategori' => 'required|string|max:100',
            'jumlah_utang' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'tanggal_utang' => 'required|date',
            'tanggal_jatuh_tempo' => 'nullable|date|after_or_equal:tanggal_utang',
        ]);

        do {
            $kodeUtang = 'UTG-' . now()->format('Ymd') . '-'
                . strtoupper(Str::random(5));
        } while (UtangMasjid::where('kode_utang', $kodeUtang)->exists());

        // Hanya menyimpan data utang.
        // Tidak membuat transaksi pemasukan atau menambah Kas Dalam.

        UtangMasjid::create([
            'kode_utang' => $kodeUtang,
            'nama_pemberi_utang' => $validated['nama_pemberi_utang'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'kategori' => $validated['kategori'],
            'jumlah_utang' => $validated['jumlah_utang'],
            'jumlah_dibayar' => 0,
            'keterangan' => $validated['keterangan'] ?? null,
            'tanggal_utang' => $validated['tanggal_utang'],
            'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'] ?? null,
            'status' => 'belum_lunas',
            'dicatat_oleh' => auth()->id(),
        ]);

        return redirect()
            ->route('bendahara.utang-masjid.index')
            ->with('success', 'Data utang berhasil ditambahkan.');
    }


    // ========================================
    // EDIT DATA UTANG
    // ========================================

    public function update(Request $request, UtangMasjid $utang)
    {
        $validated = $request->validate([
            'nama_pemberi_utang' => 'required|string|max:150',
            'nomor_telepon' => 'nullable|string|max:30',
            'kategori' => 'required|string|max:100',
            'jumlah_utang' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'tanggal_utang' => 'required|date',
            'tanggal_jatuh_tempo' => 'nullable|date|after_or_equal:tanggal_utang',
        ]);

        if (
            (float) $validated['jumlah_utang']
            < (float) $utang->jumlah_dibayar
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'jumlah_utang' =>
                        'Jumlah utang tidak boleh lebih kecil dari jumlah yang sudah dibayar.',
                ]);
        }

        $utang->update($validated);

        $this->perbaruiStatus($utang);
        $utang->save();

        return redirect()
            ->route('bendahara.utang-masjid.index')
            ->with('success', 'Data utang berhasil diperbarui.');
    }


    // ========================================
    // CATAT PEMBAYARAN UTANG
    // ========================================

    public function pembayaran(Request $request, UtangMasjid $utang)
    {
        $validated = $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'tanggal_bayar' => 'nullable|date',
        ], [
            'jumlah_bayar.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah_bayar.numeric' => 'Jumlah pembayaran harus berupa angka.',
            'jumlah_bayar.min' => 'Pembayaran harus lebih dari nol.',
        ]);

        DB::transaction(function () use ($utang, $validated) {

            // Mengunci data utang agar tidak terjadi pembayaran bersamaan.
            $data = UtangMasjid::whereKey($utang->id)
                ->lockForUpdate()
                ->firstOrFail();

            $sisa = max(
                0,
                (float) $data->jumlah_utang - (float) $data->jumlah_dibayar
            );

            $jumlahBayar = (float) $validated['jumlah_bayar'];

            if ($jumlahBayar > $sisa) {
                throw ValidationException::withMessages([
                    'jumlah_bayar' =>
                        'Pembayaran melebihi sisa utang sebesar Rp '
                        . number_format($sisa, 0, ',', '.'),
                ]);
            }

            // Tambahkan pembayaran ke data utang.
            $data->jumlah_dibayar =
                (float) $data->jumlah_dibayar + $jumlahBayar;

            // Perbarui status menjadi sebagian atau lunas.
            $this->perbaruiStatus($data);
            $data->save();

            // Tentukan kategori transaksi berdasarkan status utang.
            $kategoriTransaksi = $data->status === 'lunas'
                ? 'Pelunasan Utang'
                : 'Pembayaran Utang';

            // Buat kode transaksi otomatis.
            do {
                $kodeTransaksi = 'TRX-' . now()->format('Ymd') . '-'
                    . strtoupper(Str::random(5));
            } while (
                TransaksiKeuangan::where('kode_transaksi', $kodeTransaksi)->exists()
            );

            // Catat pembayaran sebagai PENGELUARAN.
            TransaksiKeuangan::create([
                'kode_transaksi' => $kodeTransaksi,
                'jenis' => 'pengeluaran',
                'kategori' => $kategoriTransaksi,
                'jumlah' => $jumlahBayar,
                'keterangan' =>
                    $kategoriTransaksi . ' untuk '
                    . $data->nama_pemberi_utang
                    . ' (' . $data->kode_utang . ')',
                'tanggal' => $validated['tanggal_bayar']
                    ?? now()->toDateString(),
                'dicatat_oleh' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('bendahara.utang-masjid.index')
            ->with('success', 'Pembayaran utang berhasil dicatat dan masuk ke Transaksi Keuangan.');
    }


    // ========================================
    // HAPUS DATA UTANG
    // ========================================

    public function destroy(UtangMasjid $utang)
    {
        if ((float) $utang->jumlah_dibayar > 0) {
            return redirect()
                ->route('bendahara.utang-masjid.index')
                ->with('error', 'Data utang tidak dapat dihapus karena sudah memiliki riwayat pembayaran.');
        }

        $utang->delete();

        return redirect()
            ->route('bendahara.utang-masjid.index')
            ->with('success', 'Data utang berhasil dihapus.');
    }


    // ========================================
    // PERBARUI STATUS OTOMATIS
    // ========================================

    private function perbaruiStatus(UtangMasjid $utang): void
    {
        $dibayar = (float) $utang->jumlah_dibayar;
        $total = (float) $utang->jumlah_utang;

        if ($dibayar <= 0) {
            $utang->status = 'belum_lunas';
        } elseif ($dibayar >= $total) {
            $utang->status = 'lunas';
        } else {
            $utang->status = 'sebagian';
        }
    }
}
