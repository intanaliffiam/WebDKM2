<?php

namespace App\Http\Controllers\Bendahara;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PeminjamanController extends Controller
{
    // ========================================
    // DAFTAR PEMINJAMAN
    // ========================================

    public function index(Request $request)
    {
        $pinjamanDisetujui = Peminjaman::whereIn('status', [
            'disetujui',
            'belum_lunas',
            'lunas'
        ])->withSum('pembayaran as total_dibayar', 'jumlah_bayar');

        $semuaPinjaman = (clone $pinjamanDisetujui)->get();

        $totalPinjaman = $semuaPinjaman->sum('jumlah_pinjaman');

        $totalPembayaran = $semuaPinjaman->sum(function ($item) {
            return $item->total_dibayar ?? 0;
        });

        $sisaPinjaman = $semuaPinjaman->sum(function ($item) {
            return max(
                0,
                (float) $item->jumlah_pinjaman - (float) ($item->total_dibayar ?? 0)
            );
        });

        $jumlahPengajuan = Peminjaman::where('status', 'menunggu')->count();

        $jumlahPinjamanAktif = Peminjaman::whereIn('status', [
            'disetujui',
            'belum_lunas'
        ])->count();

        $query = Peminjaman::withSum(
            'pembayaran as total_dibayar',
            'jumlah_bayar'
        );

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_peminjaman', 'like', "%{$cari}%")
                    ->orWhere('nama_peminjam', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%");
            });
        }

        $peminjaman = $query
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $peminjaman->getCollection()->transform(function ($item) {
            $totalDibayar = (float) ($item->total_dibayar ?? 0);

            // Pengajuan yang belum disetujui belum dihitung sebagai piutang.
            $item->sisa_pinjaman = in_array($item->status, [
                'disetujui',
                'belum_lunas'
            ])
                ? max(0, (float) $item->jumlah_pinjaman - $totalDibayar)
                : 0;

            return $item;
        });

        return view('bendahara.peminjaman.index', compact(
            'totalPinjaman',
            'totalPembayaran',
            'sisaPinjaman',
            'jumlahPengajuan',
            'jumlahPinjamanAktif',
            'peminjaman'
        ));
    }

    // ========================================
    // FORM TAMBAH PENGAJUAN
    // ========================================

    public function create()
    {
        return view('bendahara.peminjaman.create');
    }

    // ========================================
    // SIMPAN PENGAJUAN BARU
    // ========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peminjam' => ['required', 'string', 'max:150'],
            'nomor_telepon' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
            'jumlah_pinjaman' => ['required', 'numeric', 'min:1'],
            'keperluan' => ['required', 'string'],
            'tanggal_pengajuan' => ['required', 'date'],
            'tanggal_jatuh_tempo' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_pengajuan'
            ],
        ], [
            'nama_peminjam.required' => 'Nama peminjam wajib diisi.',
            'jumlah_pinjaman.required' => 'Jumlah pinjaman wajib diisi.',
            'jumlah_pinjaman.min' => 'Jumlah pinjaman harus lebih dari 0.',
            'keperluan.required' => 'Keperluan peminjaman wajib diisi.',
            'tanggal_pengajuan.required' => 'Tanggal pengajuan wajib diisi.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal pengajuan.',
        ]);

        DB::transaction(function () use ($validated) {
            $peminjaman = new Peminjaman();

            $peminjaman->kode_peminjaman =
                'PJM-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

            $peminjaman->nama_peminjam = $validated['nama_peminjam'];
            $peminjaman->nomor_telepon = $validated['nomor_telepon'] ?? null;
            $peminjaman->alamat = $validated['alamat'] ?? null;
            $peminjaman->jumlah_pinjaman = $validated['jumlah_pinjaman'];
            $peminjaman->keperluan = $validated['keperluan'];
            $peminjaman->tanggal_pengajuan = $validated['tanggal_pengajuan'];
            $peminjaman->tanggal_jatuh_tempo = $validated['tanggal_jatuh_tempo'] ?? null;

            // Pengajuan harus menunggu keputusan Ketua DKM.
            $peminjaman->status = 'menunggu';
            $peminjaman->disetujui_oleh = null;
            $peminjaman->tanggal_keputusan = null;
            $peminjaman->catatan_keputusan = null;
            $peminjaman->dicatat_oleh = auth()->id();

            $peminjaman->save();
        });

        return redirect()
            ->route('bendahara.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil ditambahkan dan menunggu persetujuan Ketua DKM.');
    }

    // ========================================
    // DETAIL PEMINJAMAN
    // ========================================

    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'penyetuju',
            'pencatat',
            'pembayaran' => function ($query) {
                $query->latest('tanggal_bayar')->latest('id');
            },
        ]);

        $totalDibayar = $peminjaman->pembayaran->sum('jumlah_bayar');

        $sisaPinjaman = in_array($peminjaman->status, [
            'disetujui',
            'belum_lunas'
        ])
            ? max(0, (float) $peminjaman->jumlah_pinjaman - (float) $totalDibayar)
            : 0;

        return view('bendahara.peminjaman.detail', compact(
            'peminjaman',
            'totalDibayar',
            'sisaPinjaman'
        ));
    }

    // ========================================
    // CATAT PEMBAYARAN
    // ========================================

    public function storePembayaran(Request $request, Peminjaman $peminjaman)
    {
        if (!in_array($peminjaman->status, ['disetujui', 'belum_lunas'])) {
            return back()->with(
                'error',
                'Peminjaman ini belum dapat menerima pembayaran.'
            );
        }

        $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'tanggal_bayar' => ['required', 'date'],
            'metode_pembayaran' => ['required', 'string', 'max:50'],
            'bukti_pembayaran' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048'
            ],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $fileBukti = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $fileBukti = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran-peminjaman', 'public');
        }

        try {
            DB::transaction(function () use ($request, $peminjaman, $fileBukti) {
                $pinjaman = Peminjaman::whereKey($peminjaman->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (!in_array($pinjaman->status, ['disetujui', 'belum_lunas'])) {
                    throw new \Exception(
                        'Peminjaman ini tidak dapat menerima pembayaran.'
                    );
                }

                $totalDibayar = $pinjaman->pembayaran()->sum('jumlah_bayar');

                $sisaPinjaman = (float) $pinjaman->jumlah_pinjaman
                    - (float) $totalDibayar;

                $jumlahBayar = (float) $request->jumlah_bayar;

                if ($jumlahBayar > $sisaPinjaman) {
                    throw new \Exception(
                        'Jumlah pembayaran melebihi sisa pinjaman sebesar Rp ' .
                        number_format(max(0, $sisaPinjaman), 0, ',', '.')
                    );
                }

                $pinjaman->pembayaran()->create([
                    'kode_pembayaran' => 'BYR-' .
                        now()->format('YmdHis') . '-' .
                        strtoupper(Str::random(4)),
                    'jumlah_bayar' => $jumlahBayar,
                    'tanggal_bayar' => $request->tanggal_bayar,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'bukti_pembayaran' => $fileBukti,
                    'dicatat_oleh' => auth()->id(),
                    'keterangan' => $request->keterangan,
                ]);

                $totalSetelahBayar = $pinjaman->pembayaran()
                    ->sum('jumlah_bayar');

                $pinjaman->update([
                    'status' => $totalSetelahBayar >= (float) $pinjaman->jumlah_pinjaman
                        ? 'lunas'
                        : 'belum_lunas',
                ]);
            });
        } catch (\Exception $e) {
            if ($fileBukti) {
                Storage::disk('public')->delete($fileBukti);
            }

            return back()
                ->with('error', $e->getMessage())
                ->withInput();
        }

        return redirect()
            ->route('bendahara.peminjaman.show', $peminjaman->id)
            ->with('success', 'Pembayaran peminjaman berhasil dicatat.');
    }

    // ========================================
// FORM EDIT PEMINJAMAN
// ========================================

public function edit(Peminjaman $peminjaman)
{
    if (!in_array($peminjaman->status, ['menunggu', 'ditolak'])) {
        return redirect()
            ->route('bendahara.peminjaman.index')
            ->with('error', 'Peminjaman yang sudah disetujui tidak dapat diedit.');
    }

    return view('bendahara.peminjaman.edit', compact('peminjaman'));
}


// ========================================
// UPDATE PEMINJAMAN
// ========================================

public function update(Request $request, Peminjaman $peminjaman)
{
    if (!in_array($peminjaman->status, ['menunggu', 'ditolak'])) {
        return redirect()
            ->route('bendahara.peminjaman.index')
            ->with('error', 'Peminjaman yang sudah disetujui tidak dapat diubah.');
    }

    $validated = $request->validate([
        'nama_peminjam' => ['required', 'string', 'max:150'],
        'nomor_telepon' => ['nullable', 'string', 'max:30'],
        'alamat' => ['nullable', 'string'],
        'jumlah_pinjaman' => ['required', 'numeric', 'min:1'],
        'keperluan' => ['required', 'string'],
        'tanggal_pengajuan' => ['required', 'date'],
        'tanggal_jatuh_tempo' => [
            'nullable',
            'date',
            'after_or_equal:tanggal_pengajuan'
        ],
    ]);

    // Pengajuan yang sebelumnya ditolak harus diajukan ulang
    if ($peminjaman->status === 'ditolak') {
        $validated['status'] = 'menunggu';
        $validated['disetujui_oleh'] = null;
        $validated['tanggal_keputusan'] = null;
        $validated['catatan_keputusan'] = null;
    }

    $peminjaman->update($validated);

    return redirect()
        ->route('bendahara.peminjaman.index')
        ->with('success', 'Data pengajuan peminjaman berhasil diperbarui.');
}


// ========================================
// HAPUS PEMINJAMAN
// ========================================

public function destroy(Peminjaman $peminjaman)
{
    if (!in_array($peminjaman->status, ['menunggu', 'ditolak'])) {
        return redirect()
            ->route('bendahara.peminjaman.index')
            ->with('error', 'Peminjaman yang sudah disetujui tidak dapat dihapus.');
    }

    if ($peminjaman->pembayaran()->exists()) {
        return redirect()
            ->route('bendahara.peminjaman.index')
            ->with('error', 'Peminjaman yang sudah memiliki pembayaran tidak dapat dihapus.');
    }

    $peminjaman->delete();

    return redirect()
        ->route('bendahara.peminjaman.index')
        ->with('success', 'Pengajuan peminjaman berhasil dihapus.');
}
}
