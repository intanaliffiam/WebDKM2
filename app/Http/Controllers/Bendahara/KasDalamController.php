<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\TransaksiKeuangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KasDalamController extends Controller
{
    // ========================================
    // HALAMAN KAS DALAM
    // ========================================

    public function index()
    {
        $totalPemasukan = TransaksiKeuangan::where('jenis', 'pemasukan')
            ->sum('jumlah');

        $totalPengeluaran = TransaksiKeuangan::where('jenis', 'pengeluaran')
            ->sum('jumlah');

        $saldo = $totalPemasukan - $totalPengeluaran;

        $transaksi = TransaksiKeuangan::latest('tanggal')
            ->latest('id')
            ->paginate(10);

        return view('bendahara.kas-dalam.index', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'transaksi'
        ));
    }


    // ========================================
    // SIMPAN TRANSAKSI
    // ========================================

    public function store(Request $request)
    {
        $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:100',
            'jumlah' => 'required|numeric|min:1',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti_transaksi' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $bukti = null;

        if ($request->hasFile('bukti_transaksi')) {
            $bukti = $request->file('bukti_transaksi')
                ->store('bukti-transaksi', 'public');
        }

        TransaksiKeuangan::create([
            'kode_transaksi' => 'TRX-' . strtoupper(Str::random(8)),
            'jenis' => $request->jenis,
            'kategori' => $request->kategori,
            'jumlah' => $request->jumlah,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'bukti_transaksi' => $bukti,
            'dicatat_oleh' => auth()->id(),
        ]);

        return redirect()
            ->route('bendahara.kas-dalam.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }


    // ========================================
    // HAPUS TRANSAKSI
    // ========================================

    public function destroy(TransaksiKeuangan $transaksi)
    {
        if ($transaksi->bukti_transaksi) {
            Storage::disk('public')->delete($transaksi->bukti_transaksi);
        }

        $transaksi->delete();

        return redirect()
            ->route('bendahara.kas-dalam.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }
}
