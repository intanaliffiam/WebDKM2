
@extends('layouts.ketua')

@section('title', 'Laporan Keuangan')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/ketua/laporan-keuangan.css') }}?v=2">

<div class="lk-page">

<div class="page-header">
    <div>
        <h1>Laporan Keuangan</h1>
        <p>Pantau kondisi keuangan dan transparansi pengelolaan dana masjid.</p>
    </div>
</div>

{{-- RINGKASAN KEUANGAN --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-wallet"></i>
        </div>
        <div>
            <span>Kas Dalam</span>
            <h3>Rp {{ number_format($saldoKasDalamKeseluruhan, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-hand-holding-dollar"></i>
        </div>
        <div>
            <span>Kas Luar / Piutang</span>
            <h3>Rp {{ number_format($sisaPiutangKeseluruhan, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-coins"></i>
        </div>
        <div>
            <span>Total Kas</span>
            <h3>Rp {{ number_format($totalKasKeseluruhan, 0, ',', '.') }}</h3>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-file-invoice-dollar"></i>
        </div>
        <div>
            <span>Sisa Utang Masjid</span>
            <h3>Rp {{ number_format($sisaUtangKeseluruhan, 0, ',', '.') }}</h3>
        </div>
    </div>

</div>

{{-- RINGKASAN PEMASUKAN DAN PENGELUARAN --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Ringkasan Keuangan</h3>
            <p>Informasi pemasukan, pengeluaran, piutang, dan donasi.</p>
        </div>
    </div>

    <div class="finance-summary-grid">

        <div class="finance-summary-item">
            <span>Total Pemasukan</span>
            <h3 class="text-success">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </h3>
        </div>

        <div class="finance-summary-item">
            <span>Total Pengeluaran</span>
            <h3 class="text-danger">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </h3>
        </div>

        <div class="finance-summary-item">
            <span>Total Donasi Terverifikasi</span>
            <h3>
                Rp {{ number_format($totalDonasi, 0, ',', '.') }}
            </h3>
        </div>

        <div class="finance-summary-item">
            <span>Total Pembayaran Piutang</span>
            <h3>
                Rp {{ number_format($totalPembayaranPinjaman, 0, ',', '.') }}
            </h3>
        </div>

    </div>

    <div class="finance-note">
        <i class="fas fa-circle-info"></i>
        <span>
            Total Kas merupakan penjumlahan Kas Dalam dan Kas Luar.
            Utang Masjid ditampilkan secara terpisah dan tidak dikurangkan
            dari Total Kas.
        </span>
    </div>

</div>


{{-- FILTER LAPORAN --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Filter Laporan</h3>
            <p>Pilih jenis laporan dan periode yang ingin ditampilkan.</p>
        </div>
    </div>

    <form action="{{ route('ketua.laporan-keuangan.index') }}"
          method="GET"
          class="filter-form">

        <div class="form-group">
            <label for="jenis">Jenis Laporan</label>

            <select name="jenis" id="jenis">
                <option value="semua" {{ $jenis == 'semua' ? 'selected' : '' }}>
                    Semua Laporan
                </option>

                <option value="kas-dalam" {{ $jenis == 'kas-dalam' ? 'selected' : '' }}>
                    Kas Dalam
                </option>

                <option value="kas-luar" {{ $jenis == 'kas-luar' ? 'selected' : '' }}>
                    Kas Luar / Piutang
                </option>

                <option value="utang-masjid" {{ $jenis == 'utang-masjid' ? 'selected' : '' }}>
                    Utang Masjid
                </option>

                <option value="donasi" {{ $jenis == 'donasi' ? 'selected' : '' }}>
                    Donasi
                </option>

                <option value="peminjaman" {{ $jenis == 'peminjaman' ? 'selected' : '' }}>
                    Peminjaman
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="tanggal_mulai">Dari Tanggal</label>

            <input type="date"
                   id="tanggal_mulai"
                   name="tanggal_mulai"
                   value="{{ $tanggalMulai }}">
        </div>

        <div class="form-group">
            <label for="tanggal_akhir">Sampai Tanggal</label>

            <input type="date"
                   id="tanggal_akhir"
                   name="tanggal_akhir"
                   value="{{ $tanggalAkhir }}">
        </div>

        <div class="filter-actions">

            <button type="submit" class="btn-primary">
                <i class="fas fa-filter"></i>
                Tampilkan
            </button>

            <a href="{{ route('ketua.laporan-keuangan.index') }}"
               class="btn-secondary">
                <i class="fas fa-sync-alt"></i>
                Reset
            </a>

        </div>

    </form>

    {{-- EXPORT --}}
    <div class="report-export">

        <span>
            <i class="fas fa-download"></i>
            Unduh laporan berdasarkan filter aktif
        </span>

        <div class="report-export-actions">

            <a href="{{ route('ketua.laporan-keuangan.export-excel', request()->query()) }}"
               class="btn-export btn-export-excel">
                <i class="fas fa-file-excel"></i>
                Export Excel
            </a>

            <a href="{{ route('ketua.laporan-keuangan.export-pdf', request()->query()) }}"
               class="btn-export btn-export-pdf">
                <i class="fas fa-file-pdf"></i>
                Export PDF
            </a>

        </div>

    </div>

</div>


{{-- TABEL TRANSAKSI KEUANGAN --}}
@if(in_array($jenis, ['semua', 'kas-dalam']))

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Riwayat Transaksi Kas Dalam</h3>
            <p>Daftar pemasukan dan pengeluaran masjid.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Transaksi</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transaksi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>

                        <td>
                            @if($item->jenis == 'pemasukan')
                                <span class="status-badge status-success">Pemasukan</span>
                            @else
                                <span class="status-badge status-danger">Pengeluaran</span>
                            @endif
                        </td>

                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada transaksi keuangan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

@endif


{{-- TABEL PEMINJAMAN / PIUTANG --}}
@if(in_array($jenis, ['semua', 'kas-luar', 'peminjaman']))

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Data Peminjaman / Kas Luar</h3>
            <p>Daftar pinjaman dan sisa piutang masjid.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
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
                    @php
                        $sudahDibayar = (float) ($item->total_dibayar ?? 0);
                        $sisa = max(0, (float) $item->jumlah_pinjaman - $sudahDibayar);
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->nama_peminjam }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                        </td>

                        <td>Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($sudahDibayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($sisa, 0, ',', '.') }}</td>

                        <td>
                            <span class="status-badge
                                {{ $item->status == 'lunas' ? 'status-success' : 'status-warning' }}">
                                {{ ucwords(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="empty-state">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="finance-table-footer">
        <span>Total Pinjaman: </span>
        <strong>Rp {{ number_format($totalPiutangAwal, 0, ',', '.') }}</strong>

        <span> | Sisa Piutang: </span>
        <strong>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</strong>
    </div>

</div>

@endif


{{-- TABEL UTANG MASJID --}}
@if(in_array($jenis, ['semua', 'utang-masjid']))

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Data Utang Masjid</h3>
            <p>Daftar kewajiban masjid kepada pihak lain.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Utang</th>
                    <th>Pemberi Utang</th>
                    <th>Kategori</th>
                    <th>Tanggal Utang</th>
                    <th>Total Utang</th>
                    <th>Sudah Dibayar</th>
                    <th>Sisa Utang</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($utang as $item)
                    @php
                        $sisa = max(0, (float) $item->jumlah_utang - (float) $item->jumlah_dibayar);
                    @endphp

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_utang }}</td>
                        <td>{{ $item->nama_pemberi_utang }}</td>
                        <td>{{ $item->kategori }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($item->tanggal_utang)->format('d/m/Y') }}
                        </td>

                        <td>Rp {{ number_format($item->jumlah_utang, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->jumlah_dibayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($sisa, 0, ',', '.') }}</td>

                        <td>
                            <span class="status-badge
                                {{ $item->status == 'lunas' ? 'status-success' : 'status-warning' }}">
                                {{ ucwords(str_replace('_', ' ', $item->status)) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-state">
                            Belum ada data utang masjid.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="finance-table-footer">
        <span>Total Utang: </span>
        <strong>Rp {{ number_format($totalUtang, 0, ',', '.') }}</strong>

        <span> | Sisa Utang: </span>
        <strong>Rp {{ number_format($sisaUtang, 0, ',', '.') }}</strong>
    </div>

</div>

@endif


{{-- TABEL DONASI --}}
@if(in_array($jenis, ['semua', 'donasi']))

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Data Donasi Terverifikasi</h3>
            <p>Daftar donasi yang sudah divalidasi Bendahara.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Donatur</th>
                    <th>Kategori</th>
                    <th>Metode Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($donasi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_donatur }}</td>
                        <td>{{ $item->kategori_donasi }}</td>
                        <td>{{ $item->metode_pembayaran }}</td>

                        <td>
                            {{ $item->created_at->format('d/m/Y') }}
                        </td>

                        <td>
                            Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="status-badge status-success">
                                Terverifikasi
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">
                            Belum ada donasi terverifikasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <div class="finance-table-footer">
        <span>Total Donasi Terverifikasi: </span>
        <strong>Rp {{ number_format($totalDonasi, 0, ',', '.') }}</strong>
    </div>

@endif

</div>

@endsection
