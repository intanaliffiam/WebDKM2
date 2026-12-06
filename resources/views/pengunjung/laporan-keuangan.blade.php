
@extends('layouts.pengunjung')

@section('title', 'Laporan Keuangan Masjid')

@section('content')

<section class="finance-page">

    <div class="finance-heading">
        <span class="finance-eyebrow">TRANSPARANSI MASJID</span>
        <h1>Laporan Keuangan</h1>
        <p>Informasi transparansi keuangan Masjid Al-Mujahiddin.</p>
    </div>

    <div class="finance-summary">

        <div class="finance-card">
            <h4>Kas Dalam</h4>
            <h2>Rp {{ number_format($kasDalam, 0, ',', '.') }}</h2>
            <p>Saldo uang yang tersedia</p>
        </div>

        <div class="finance-card">
            <h4>Kas Luar</h4>
            <h2>Rp {{ number_format($kasLuar, 0, ',', '.') }}</h2>
            <p>Piutang peminjaman</p>
        </div>

        <div class="finance-card">
            <h4>Total Kas</h4>
            <h2>Rp {{ number_format($totalKas, 0, ',', '.') }}</h2>
            <p>Kas dalam + kas luar</p>
        </div>

        <div class="finance-card">
            <h4>Utang Masjid</h4>
            <h2>Rp {{ number_format($totalUtang, 0, ',', '.') }}</h2>
            <p>Sisa kewajiban masjid</p>
        </div>

    </div>

    <div class="finance-detail">
        <h3>Ringkasan Keuangan</h3>

        <div class="finance-detail-grid">
            <div class="finance-detail-item">
                <span>Total Pemasukan</span>
                <strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong>
            </div>

            <div class="finance-detail-item">
                <span>Total Pengeluaran</span>
                <strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
            </div>

            <div class="finance-detail-item">
                <span>Total Donasi Terverifikasi</span>
                <strong>Rp {{ number_format($totalDonasi, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    <div class="finance-table-card">
        <h3>Transaksi Keuangan Terbaru</h3>

        <div class="finance-table-wrapper">
            <table class="finance-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Jenis</th>
                        <th style="text-align:right;">Jumlah</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $transaksi->kategori }}</td>
                            <td>{{ $transaksi->keterangan ?? '-' }}</td>
                            <td>{{ ucfirst($transaksi->jenis) }}</td>
                            <td style="text-align:right;">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">
                                Belum ada transaksi keuangan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</section>

@endsection
