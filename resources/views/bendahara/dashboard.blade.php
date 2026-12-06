
@extends('layouts.bendahara')

@section('title', 'Dashboard Bendahara')
@section('page-title', 'Dashboard')

@section('content')

<div class="dashboard-container">

    {{-- WELCOME --}}
    <section class="welcome-section">
        <div class="welcome-content">
            <span class="welcome-label">
                <i class="fa-solid fa-chart-line"></i>
                SISTEM INFORMASI KEUANGAN MASJID
            </span>

            <h1>Selamat Datang, {{ auth()->user()->name }}!</h1>

            <p>
                Kelola dan pantau keuangan Masjid Al-Mujahidin
                dengan mudah, transparan, dan terorganisir.
            </p>

            <div class="welcome-date">
                <i class="fa-regular fa-calendar"></i>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>

        <div class="welcome-decoration">
            <i class="fa-solid fa-mosque"></i>
        </div>
    </section>


    {{-- RINGKASAN KEUANGAN --}}
    <div class="section-heading">
        <div>
            <h2>Ringkasan Keuangan</h2>
            <p>Informasi kondisi keuangan masjid saat ini</p>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon green">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <span class="stat-label">TOTAL KAS</span>
            </div>

            <h3>Rp {{ number_format($totalKas, 0, ',', '.') }}</h3>
            <p>Kas Dalam + Kas Luar</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
                <span class="stat-label">KAS DALAM</span>
            </div>

            <h3>Rp {{ number_format($kasDalam, 0, ',', '.') }}</h3>
            <p>Uang tersedia di masjid</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
                <span class="stat-label">KAS LUAR</span>
            </div>

            <h3>Rp {{ number_format($kasLuar, 0, ',', '.') }}</h3>
            <p>Piutang masjid</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>
                <span class="stat-label">UTANG MASJID</span>
            </div>

            <h3>Rp {{ number_format($totalUtang, 0, ',', '.') }}</h3>
            <p>Kewajiban masjid</p>
        </div>

    </div>


    {{-- INFORMASI PENGELOLAAN --}}
    <div class="section-heading">
        <div>
            <h2>Informasi Pengelolaan</h2>
            <p>Ringkasan aktivitas yang perlu diperhatikan</p>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon green">
                    <i class="fa-solid fa-hand-holding-heart"></i>
                </div>
                <span class="stat-label">DONASI TERVERIFIKASI</span>
            </div>

            <h3>Rp {{ number_format($totalDonasi, 0, ',', '.') }}</h3>
            <p>Total donasi terverifikasi</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon gold">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <span class="stat-label">DONASI MENUNGGU</span>
            </div>

            <h3>{{ $donasiMenunggu }}</h3>
            <p>Donasi perlu divalidasi</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon blue">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                </div>
                <span class="stat-label">TRANSAKSI</span>
            </div>

            <h3>{{ $jumlahTransaksi }}</h3>
            <p>Total catatan transaksi</p>
        </div>


        <div class="stat-card">
            <div class="stat-card-top">
                <div class="stat-icon purple">
                    <i class="fa-solid fa-handshake"></i>
                </div>
                <span class="stat-label">PEMINJAMAN MENUNGGU</span>
            </div>

            <h3>{{ $peminjamanMenunggu }}</h3>
            <p>Pengajuan menunggu keputusan</p>
        </div>

    </div>


    {{-- TRANSAKSI TERBARU --}}
    <div class="content-grid">

        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Transaksi Terbaru</h2>
                    <p>Riwayat pemasukan dan pengeluaran</p>
                </div>
            </div>

            @forelse($transaksiTerbaru as $transaksi)

                <div class="finance-activity">
                    <div class="activity-icon {{ $transaksi->jenis === 'pemasukan' ? 'income' : 'expense' }}">
                        <i class="fa-solid {{ $transaksi->jenis === 'pemasukan' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                    </div>

                    <div class="activity-info">
                        <strong>{{ $transaksi->kategori }}</strong>
                        <span>{{ $transaksi->tanggal->format('d/m/Y') }}</span>
                    </div>

                    <div class="activity-amount {{ $transaksi->jenis === 'pemasukan' ? 'income-text' : 'expense-text' }}">
                        {{ $transaksi->jenis === 'pemasukan' ? '+' : '-' }}
                        Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                    </div>
                </div>

            @empty

                <div class="empty-state">
                    <i class="fa-solid fa-receipt"></i>
                    <p>Belum ada transaksi keuangan.</p>
                </div>

            @endforelse
        </section>


        {{-- DONASI TERBARU --}}
        <section class="panel">
            <div class="section-heading">
                <div>
                    <h2>Donasi Terbaru</h2>
                    <p>Informasi donasi dari pengunjung</p>
                </div>
            </div>

            @forelse($donasiTerbaru as $donasi)

                <div class="finance-activity">
                    <div class="activity-icon income">
                        <i class="fa-solid fa-heart"></i>
                    </div>

                    <div class="activity-info">
                        <strong>{{ $donasi->nama_donatur }}</strong>
                        <span>{{ $donasi->kategori_donasi }}</span>
                    </div>

                    <div class="activity-amount">
                        Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}
                    </div>
                </div>

            @empty

                <div class="empty-state">
                    <i class="fa-solid fa-heart"></i>
                    <p>Belum ada data donasi.</p>
                </div>

            @endforelse
        </section>

    </div>


    {{-- PEMINJAMAN TERBARU --}}
    <section class="panel loan-panel">

        <div class="section-heading">
            <div>
                <h2>Pengajuan Peminjaman Terbaru</h2>
                <p>Daftar pengajuan peminjaman dana masjid</p>
            </div>
        </div>

        @forelse($peminjamanTerbaru as $pinjaman)

            <div class="finance-activity">
                <div class="activity-icon gold">
                    <i class="fa-solid fa-handshake"></i>
                </div>

                <div class="activity-info">
                    <strong>{{ $pinjaman->nama_peminjam }}</strong>
                    <span>{{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}</span>
                </div>

                <div class="activity-amount">
                    Rp {{ number_format($pinjaman->jumlah_pinjaman, 0, ',', '.') }}
                </div>

                <span class="status-badge status-{{ $pinjaman->status }}">
                    {{ ucfirst(str_replace('_', ' ', $pinjaman->status)) }}
                </span>
            </div>

        @empty

            <div class="empty-state">
                <i class="fa-solid fa-handshake"></i>
                <p>Belum ada pengajuan peminjaman.</p>
            </div>

        @endforelse

    </section>

</div>

@endsection
