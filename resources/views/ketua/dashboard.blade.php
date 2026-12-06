
@extends('layouts.ketua')

@section('title', 'Dashboard Ketua DKM')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/ketua.css') }}">
@endpush

@section('content')

<div class="ketua-dashboard">

    {{-- HEADER HALAMAN --}}
    <div class="ketua-page-header">
        <div>
            <span class="ketua-eyebrow">PANEL KETUA DKM</span>
            <h1>Dashboard Ketua DKM</h1>
            <p>
                Ringkasan informasi keuangan dan pemantauan pengelolaan
                Masjid Al-Mujahidin.
            </p>
        </div>
    </div>

    {{-- RINGKASAN STATISTIK --}}
    <div class="ketua-stats-grid">

        {{-- KAS DALAM --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-green">
                    <i class="fas fa-wallet"></i>
                </div>
                <span class="ketua-stat-label">Kas Dalam</span>
            </div>

            <h2>Rp {{ number_format($kasDalam, 0, ',', '.') }}</h2>
            <p>Dana yang tersedia di kas masjid</p>
        </div>

        {{-- KAS LUAR --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-blue">
                    <i class="fas fa-hand-holding-dollar"></i>
                </div>
                <span class="ketua-stat-label">Kas Luar</span>
            </div>

            <h2>Rp {{ number_format($kasLuar, 0, ',', '.') }}</h2>
            <p>Total piutang peminjaman masjid</p>
        </div>

        {{-- TOTAL KAS --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-gold">
                    <i class="fas fa-coins"></i>
                </div>
                <span class="ketua-stat-label">Total Kas</span>
            </div>

            <h2>Rp {{ number_format($totalKas, 0, ',', '.') }}</h2>
            <p>Total kas dalam dan kas luar</p>
        </div>

        {{-- UTANG MASJID --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-red">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <span class="ketua-stat-label">Utang Masjid</span>
            </div>

            <h2>Rp {{ number_format($totalUtang, 0, ',', '.') }}</h2>
            <p>Total kewajiban keuangan masjid</p>
        </div>

        {{-- DATA DONASI --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-purple">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
                <span class="ketua-stat-label">Total Data Donasi</span>
            </div>

            <h2>{{ number_format($jumlahDonasi, 0, ',', '.') }}</h2>
            <p>Jumlah seluruh data donasi</p>
        </div>

        {{-- PEMINJAMAN MENUNGGU --}}
        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-orange">
                    <i class="fas fa-clock"></i>
                </div>
                <span class="ketua-stat-label">Menunggu Persetujuan</span>
            </div>

            <h2>{{ number_format($peminjamanMenunggu, 0, ',', '.') }}</h2>
            <p>Pengajuan yang membutuhkan keputusan</p>
        </div>

    </div>

    {{-- PENGAJUAN PEMINJAMAN TERBARU --}}
    <div class="ketua-content-card">

        <div class="ketua-card-header">
            <div>
                <h3>Pengajuan Peminjaman Terbaru</h3>
                <p>
                    Informasi lima pengajuan peminjaman terbaru
                    yang tercatat dalam sistem.
                </p>
            </div>

            <a href="{{ route('ketua.peminjaman.index') }}"
               class="ketua-btn-primary">
                Lihat Semua
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        {{-- TABEL --}}
        <div class="ketua-table-responsive">

            <table class="ketua-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pengajuan</th>
                        <th>Nama Peminjam</th>
                        <th>Jumlah Pinjaman</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($peminjamanTerbaru as $item)

                        <tr>
                            <td>
                                {{ $loop->iteration }}
                            </td>

                            <td>
                                <span class="ketua-kode">
                                    {{ $item->kode_peminjaman }}
                                </span>
                            </td>

                            <td>
                                <strong class="ketua-nama">
                                    {{ $item->nama_peminjam }}
                                </strong>
                            </td>

                            <td>
                                <strong class="ketua-nominal">
                                    Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="ketua-status status-menunggu">
                                        <i class="fas fa-clock"></i>
                                        Menunggu
                                    </span>

                                @elseif($item->status == 'disetujui')
                                    <span class="ketua-status status-disetujui">
                                        <i class="fas fa-check-circle"></i>
                                        Disetujui
                                    </span>

                                @elseif($item->status == 'ditolak')
                                    <span class="ketua-status status-ditolak">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>

                                @elseif($item->status == 'belum_lunas')
                                    <span class="ketua-status status-belum-lunas">
                                        <i class="fas fa-hourglass-half"></i>
                                        Belum Lunas
                                    </span>

                                @elseif($item->status == 'lunas')
                                    <span class="ketua-status status-lunas">
                                        <i class="fas fa-check-circle"></i>
                                        Lunas
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('ketua.peminjaman.show', $item->id) }}"
                                   class="ketua-btn-detail">
                                    <i class="fas fa-eye"></i>
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="ketua-empty-state">
                                    <div class="ketua-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h4>Belum Ada Pengajuan Peminjaman</h4>

                                    <p>
                                        Belum terdapat data pengajuan peminjaman
                                        yang tercatat dalam sistem.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="ketua-card-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                Menampilkan maksimal lima pengajuan terbaru.
            </span>
        </div>

    </div>

</div>

@endsection
