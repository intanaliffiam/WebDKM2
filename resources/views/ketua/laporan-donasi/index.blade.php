
@extends('layouts.ketua')

@section('title', 'Laporan Donasi')

@section('content')

<div class="page-header">
    <div>
        <h1>Laporan Donasi</h1>
        <p>Pantau seluruh data dan perkembangan donasi Masjid Al-Mujahidin.</p>
    </div>
</div>

{{-- RINGKASAN DONASI --}}
<div class="finance-summary-grid">

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-users"></i>
        </div>
        <div>
            <span>Total Donatur</span>
            <h3>{{ number_format($totalDonatur, 0, ',', '.') }}</h3>
            <small>Seluruh data donatur</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-circle-check"></i>
        </div>
        <div>
            <span>Donasi Terverifikasi</span>
            <h3>{{ number_format($jumlahTerverifikasi, 0, ',', '.') }}</h3>
            <small>Donasi telah divalidasi</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-clock"></i>
        </div>
        <div>
            <span>Menunggu Validasi</span>
            <h3>{{ number_format($jumlahMenunggu, 0, ',', '.') }}</h3>
            <small>Belum divalidasi Bendahara</small>
        </div>
    </div>

    <div class="finance-summary-card">
        <div class="finance-summary-icon">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <div>
            <span>Donasi Ditolak</span>
            <h3>{{ number_format($jumlahDitolak, 0, ',', '.') }}</h3>
            <small>Donasi tidak diterima</small>
        </div>
    </div>

</div>

{{-- TOTAL DONASI --}}
<div class="content-card">
    <div class="content-card-header">
        <div>
            <h3>Total Donasi Terverifikasi</h3>
            <p>Akumulasi nominal donasi yang sudah divalidasi Bendahara</p>
        </div>
    </div>

    <h2 style="font-size: 30px; color: #08785c; margin: 15px 0;">
        Rp {{ number_format($totalDonasi, 0, ',', '.') }}
    </h2>

    <div class="finance-note">
        <i class="fa-solid fa-circle-info"></i>
        Ketua DKM hanya dapat melihat laporan donasi.
        Proses validasi tetap dilakukan oleh Bendahara.
    </div>
</div>

{{-- FILTER DAN DATA DONASI --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Data Donasi</h3>
            <p>Daftar seluruh donasi yang tercatat dalam sistem</p>
        </div>
    </div>

    <form action="{{ route('ketua.laporan-donasi.index') }}"
          method="GET"
          class="filter-form">

        <div class="filter-group">
            <label>Cari Donatur</label>
            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Nama atau kategori donasi...">
        </div>

        <div class="filter-group">
            <label>Status Donasi</label>
            <select name="status">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>
                    Terverifikasi
                </option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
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

            <a href="{{ route('ketua.laporan-donasi.index') }}"
               class="btn-secondary">
                Reset
            </a>
        </div>

    </form>

    {{-- TABEL DONASI --}}
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Donatur</th>
                    <th>Kategori</th>
                    <th>Nominal</th>
                    <th>Metode Pembayaran</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($donasi as $item)
                    <tr>
                        <td>{{ $donasi->firstItem() + $loop->index }}</td>

                        <td>
                            <strong>{{ $item->nama_donatur }}</strong>
                            @if($item->nomor_telepon)
                                <br>
                                <small>{{ $item->nomor_telepon }}</small>
                            @endif
                        </td>

                        <td>{{ $item->kategori_donasi }}</td>

                        <td>
                            <strong>
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>{{ $item->metode_pembayaran }}</td>

                        <td>
                            {{ $item->created_at?->format('d/m/Y') ?? '-' }}
                        </td>

                        <td>
                            @if($item->status == 'terverifikasi')
                                <span class="status-badge status-success">
                                    Terverifikasi
                                </span>
                            @elseif($item->status == 'menunggu')
                                <span class="status-badge status-warning">
                                    Menunggu
                                </span>
                            @elseif($item->status == 'ditolak')
                                <span class="status-badge status-danger">
                                    Ditolak
                                </span>
                            @else
                                <span class="status-badge status-info">
                                    {{ ucfirst($item->status) }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 30px;">
                            Belum ada data donasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrapper">
        {{ $donasi->links() }}
    </div>

</div>

@endsection
