
@extends('layouts.ketua')

@section('title', 'Aktivitas Pengguna')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/ketua.css') }}">
@endpush

@section('content')

<div class="ketua-dashboard activity-page">

    {{-- HEADER --}}
    <div class="ketua-page-header">
        <div>
            <span class="ketua-eyebrow">PEMANTAUAN SISTEM</span>
            <h1>Aktivitas Pengguna</h1>
            <p>
                Pantau riwayat tindakan Admin Konten dan Bendahara
                dalam mengelola sistem masjid.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="ketua-stats-grid activity-stats-grid">

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-green">
                    <i class="fas fa-history"></i>
                </div>
                <span class="ketua-stat-label">Total Aktivitas</span>
            </div>

            <h2>{{ number_format($totalAktivitas, 0, ',', '.') }}</h2>
            <p>Seluruh tindakan yang tercatat</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-blue">
                    <i class="fas fa-user-shield"></i>
                </div>
                <span class="ketua-stat-label">Aktivitas Admin Konten</span>
            </div>

            <h2>{{ number_format($aktivitasAdmin, 0, ',', '.') }}</h2>
            <p>Aktivitas pengelolaan konten masjid</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-gold">
                    <i class="fas fa-wallet"></i>
                </div>
                <span class="ketua-stat-label">Aktivitas Bendahara</span>
            </div>

            <h2>{{ number_format($aktivitasBendahara, 0, ',', '.') }}</h2>
            <p>Aktivitas pengelolaan keuangan masjid</p>
        </div>

    </div>

    {{-- NOTIFIKASI INFORMASI --}}
    <div class="activity-info">
        <div class="activity-info-icon">
            <i class="fas fa-shield-alt"></i>
        </div>

        <div>
            <strong>Riwayat Aktivitas Sistem</strong>
            <p>
                Halaman ini digunakan untuk memantau tindakan pengguna.
                Catatan aktivitas bersifat informatif dan tidak dapat
                diubah atau dihapus melalui halaman ini.
            </p>
        </div>
    </div>

    {{-- RIWAYAT AKTIVITAS --}}
    <div class="ketua-content-card">

        <div class="ketua-card-header">
            <div>
                <h3>Riwayat Aktivitas</h3>
                <p>
                    Daftar tindakan yang dilakukan oleh Admin Konten
                    dan Bendahara.
                </p>
            </div>

            <span class="ketua-data-count">
                {{ $aktivitas->total() }} Data
            </span>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('ketua.aktivitas-pengguna.index') }}"
              method="GET"
              class="activity-filter-form">

            <div class="activity-filter-search">
                <label for="cari">Cari Aktivitas</label>

                <div class="activity-input-wrapper">
                    <i class="fas fa-search"></i>

                    <input
                        type="text"
                        id="cari"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Nama pengguna, aktivitas, atau modul..."
                    >
                </div>
            </div>

            <div class="activity-filter-group">
                <label for="role">Role Pengguna</label>

                <select name="role" id="role">
                    <option value="">Semua Role</option>

                    <option value="admin"
                        {{ request('role') == 'admin' ? 'selected' : '' }}>
                        Admin Konten
                    </option>

                    <option value="bendahara"
                        {{ request('role') == 'bendahara' ? 'selected' : '' }}>
                        Bendahara
                    </option>
                </select>
            </div>

            <div class="activity-filter-group">
                <label for="tanggal_mulai">Dari Tanggal</label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ request('tanggal_mulai') }}"
                >
            </div>

            <div class="activity-filter-group">
                <label for="tanggal_akhir">Sampai Tanggal</label>

                <input
                    type="date"
                    id="tanggal_akhir"
                    name="tanggal_akhir"
                    value="{{ request('tanggal_akhir') }}"
                >
            </div>

            <div class="activity-filter-actions">
                <button type="submit" class="ketua-btn-primary">
                    <i class="fas fa-filter"></i>
                    Terapkan
                </button>

                <a href="{{ route('ketua.aktivitas-pengguna.index') }}"
                   class="ketua-btn-reset">
                    <i class="fas fa-undo"></i>
                    Reset
                </a>
            </div>

        </form>

        {{-- TABEL --}}
        <div class="ketua-table-responsive activity-table-responsive">

            <table class="ketua-table activity-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Waktu</th>
                        <th>Metode</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($aktivitas as $item)

                        <tr>
                            <td>
                                {{ $aktivitas->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong class="activity-user-name">
                                    {{ $item->nama_pengguna ?? 'Pengguna tidak diketahui' }}
                                </strong>
                            </td>

                            <td>
                                @if($item->role === 'admin')
                                    <span class="activity-role activity-role-admin">
                                        <i class="fas fa-user-shield"></i>
                                        Admin Konten
                                    </span>

                                @elseif($item->role === 'bendahara')
                                    <span class="activity-role activity-role-bendahara">
                                        <i class="fas fa-wallet"></i>
                                        Bendahara
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="activity-description">
                                    {{ $item->aktivitas }}
                                </span>
                            </td>

                            <td>
                                <span class="activity-module">
                                    {{ ucwords(str_replace('-', ' ', $item->modul ?? '-')) }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-time">
                                    <strong>
                                        {{ $item->created_at->format('d/m/Y') }}
                                    </strong>
                                    <span>
                                        {{ $item->created_at->format('H:i:s') }} WIB
                                    </span>
                                </div>
                            </td>

                            <td>
                                <span class="activity-method">
                                    {{ strtoupper($item->method ?? '-') }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="ketua-empty-state">
                                    <div class="ketua-empty-icon">
                                        <i class="fas fa-clipboard-list"></i>
                                    </div>

                                    <h4>
                                        @if(request()->hasAny([
                                            'cari',
                                            'role',
                                            'tanggal_mulai',
                                            'tanggal_akhir'
                                        ]) && (
                                            request('cari') ||
                                            request('role') ||
                                            request('tanggal_mulai') ||
                                            request('tanggal_akhir')
                                        ))
                                            Aktivitas Tidak Ditemukan
                                        @else
                                            Belum Ada Aktivitas Pengguna
                                        @endif
                                    </h4>

                                    <p>
                                        Tidak ada catatan aktivitas yang sesuai
                                        dengan pencarian atau filter.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($aktivitas->hasPages())
            <div class="activity-pagination">
                {{ $aktivitas->links() }}
            </div>
        @endif

        <div class="ketua-card-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                Riwayat aktivitas ditampilkan dari yang terbaru.
            </span>
        </div>

    </div>

</div>

@endsection
