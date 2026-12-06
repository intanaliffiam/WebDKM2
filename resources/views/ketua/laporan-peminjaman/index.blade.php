
@extends('layouts.ketua')

@section('title', 'Laporan Peminjaman')

@section('content')

<div class="page-header">
    <div>
        <h1>Laporan Peminjaman</h1>
        <p>Pantau data pengajuan, pembayaran, dan sisa piutang peminjaman masjid.</p>
    </div>
</div>

{{-- RINGKASAN --}}
<div class="finance-summary-grid">

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-file-lines"></i>
        </div>
        <div>
            <span>Total Pengajuan</span>
            <h3>{{ number_format($totalPengajuan, 0, ',', '.') }}</h3>
            <small>Seluruh pengajuan peminjaman</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div>
            <span>Menunggu Persetujuan</span>
            <h3>{{ number_format($jumlahMenunggu, 0, ',', '.') }}</h3>
            <small>Belum diputuskan Ketua DKM</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <span>Disetujui</span>
            <h3>{{ number_format($jumlahDisetujui, 0, ',', '.') }}</h3>
            <small>Termasuk lunas dan belum lunas</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div>
            <span>Ditolak</span>
            <h3>{{ number_format($jumlahDitolak, 0, ',', '.') }}</h3>
            <small>Pengajuan tidak disetujui</small>
        </div>
    </div>

</div>

{{-- RINGKASAN KEUANGAN --}}
<div class="content-card">
    <div class="content-card-header">
        <div>
            <h3>Ringkasan Keuangan Peminjaman</h3>
            <p>Informasi dana yang dipinjamkan dan pengembaliannya</p>
        </div>
    </div>

    <div class="finance-summary-grid">

        <div>
            <span>Total Pinjaman</span>
            <h3 style="color:#08785c;">
                Rp {{ number_format($totalPinjaman, 0, ',', '.') }}
            </h3>
        </div>

        <div>
            <span>Total Pembayaran</span>
            <h3 style="color:#08785c;">
                Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
            </h3>
        </div>

        <div>
            <span>Sisa Piutang</span>
            <h3 style="color:#b7791f;">
                Rp {{ number_format($sisaPiutang, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    <div class="finance-note">
        <i class="fa-solid fa-circle-info"></i>
        Sisa piutang merupakan dana pinjaman yang belum dikembalikan
        kepada masjid. Pencatatan pembayaran dilakukan oleh Bendahara.
    </div>
</div>

{{-- DATA PEMINJAMAN --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Data Peminjaman</h3>
            <p>Daftar seluruh pengajuan peminjaman yang tercatat</p>
        </div>
    </div>

    {{-- FILTER --}}
    <form action="{{ route('ketua.laporan-peminjaman.index') }}"
          method="GET"
          class="filter-form">

        <div class="filter-group">
            <label>Cari Peminjam</label>
            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Nama atau kode peminjaman...">
        </div>

        <div class="filter-group">
            <label>Status</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>Belum Lunas</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="filter-group">
            <label>Tanggal Mulai</label>
            <input type="date"
                   name="tanggal_mulai"
                   value="{{ request('tanggal_mulai') }}">
        </div>

        <div class="filter-group">
            <label>Tanggal Akhir</label>
            <input type="date"
                   name="tanggal_akhir"
                   value="{{ request('tanggal_akhir') }}">
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-primary">
                <i class="fa-solid fa-filter"></i> Filter
            </button>

            <a href="{{ route('ketua.laporan-peminjaman.index') }}"
               class="btn-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL --}}
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Peminjaman</th>
                    <th>Nama Peminjam</th>
                    <th>Keperluan</th>
                    <th>Jumlah Pinjaman</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa Piutang</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($peminjaman as $item)
                    @php
                        $sudahDibayar = (float) ($item->total_dibayar ?? 0);
                        $sisa = max(0, (float) $item->jumlah_pinjaman - $sudahDibayar);
                    @endphp

                    <tr>
                        <td>{{ $peminjaman->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $item->kode_peminjaman }}</strong>
                        </td>

                        <td>
                            <strong>{{ $item->nama_peminjam }}</strong>
                            @if($item->nomor_telepon)
                                <br>
                                <small>{{ $item->nomor_telepon }}</small>
                            @endif
                        </td>

                        <td>{{ $item->keperluan }}</td>

                        <td>
                            Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($sudahDibayar, 0, ',', '.') }}
                        </td>

                        <td>
                            <strong>
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>

                        <td>
                            @if($item->status == 'menunggu')
                                <span class="status-badge status-warning">Menunggu</span>
                            @elseif($item->status == 'disetujui')
                                <span class="status-badge status-success">Disetujui</span>
                            @elseif($item->status == 'belum_lunas')
                                <span class="status-badge status-warning">Belum Lunas</span>
                            @elseif($item->status == 'lunas')
                                <span class="status-badge status-success">Lunas</span>
                            @elseif($item->status == 'ditolak')
                                <span class="status-badge status-danger">Ditolak</span>
                            @else
                                <span class="status-badge status-info">{{ ucfirst($item->status) }}</span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:30px;">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $peminjaman->links() }}
    </div>

</div>

@endsection
