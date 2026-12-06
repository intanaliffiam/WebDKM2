
@extends('layouts.bendahara')

@section('content')
<div class="dashboard-container kas-luar-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Kas Luar</h1>
            <p>Kelola dan pantau piutang Masjid Al-Mujahidin.</p>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Piutang</span>
                <h2>Rp {{ number_format($totalPiutang, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Peminjaman</span>
                <h2>Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Pembayaran</span>
                <h2>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Jumlah Peminjam</span>
                <h2>{{ number_format($jumlahPeminjam, 0, ',', '.') }} Orang</h2>
            </div>
        </div>

    </div>

    {{-- INFORMASI KAS LUAR --}}
    <div class="panel kas-luar-info">
        <div class="panel-header">
            <h3>Informasi Kas Luar</h3>
        </div>

        <p>
            Kas Luar merupakan piutang masjid, yaitu dana milik masjid
            yang sedang dipinjam oleh pihak lain dan belum dikembalikan.
        </p>
    </div>

    {{-- TABEL PEMINJAMAN --}}
    <div class="panel">
        <div class="panel-header">
            <h3>Daftar Piutang Peminjaman</h3>
            <span class="kas-luar-total">
                {{ $peminjaman->total() }} Data
            </span>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Peminjaman</th>
                        <th>Nama Peminjam</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Jumlah Pinjaman</th>
                        <th>Sudah Dibayar</th>
                        <th>Sisa Piutang</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($peminjaman->currentPage() - 1) * $peminjaman->perPage() }}
                            </td>

                            <td>{{ $item->kode_peminjaman }}</td>

                            <td>
                                <strong>{{ $item->nama_peminjam }}</strong>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong class="piutang-nominal">
                                    Rp {{ number_format($item->sisa_piutang, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="status-badge
                                    {{ $item->status == 'disetujui' ? 'status-success' : 'status-warning' }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="kas-luar-empty">
                                <div>
                                    <i class="fa-solid fa-folder-open"></i>
                                    <p>Belum ada data piutang peminjaman.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="kas-luar-pagination">
            {{ $peminjaman->links() }}
        </div>
    </div>

</div>
@endsection
