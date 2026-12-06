
@extends('layouts.bendahara')

@section('title', 'Peminjaman')

@section('content')
<div class="dashboard-container peminjaman-page">

    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <h1>Data Peminjaman</h1>
            <p>Kelola pengajuan, pantau persetujuan Ketua DKM, dan catat pembayaran pinjaman masjid.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="peminjaman-notice success">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="peminjaman-notice error">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="peminjaman-notice error">
            <i class="fas fa-circle-exclamation"></i>
            <div>
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Peminjaman Disetujui</p>
                <h3>Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Pembayaran</p>
                <h3>Rp {{ number_format($totalPembayaran, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-card-info">
                <p>Sisa Piutang</p>
                <h3>Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-card-info">
                <p>Menunggu Keputusan Ketua</p>
                <h3>{{ number_format($jumlahPengajuan, 0, ',', '.') }}</h3>
            </div>
        </div>

    </div>

    {{-- DAFTAR PEMINJAMAN --}}
    <div class="content-card">

        {{-- JUDUL DAN TOMBOL TAMBAH --}}
        <div class="content-card-header peminjaman-card-heading">
            <div>
                <h2>Daftar Peminjaman</h2>
                <p>Data pengajuan, keputusan Ketua DKM, dan pembayaran pinjaman.</p>
            </div>

            <a href="{{ route('bendahara.peminjaman.create') }}"
               class="btn-tambah-peminjaman">
                <i class="fas fa-plus"></i>
                Tambah Pengajuan
            </a>
        </div>

        {{-- INFORMASI ALUR --}}
        
<div class="peminjaman-info">
    <div class="peminjaman-info-icon">
        <i class="fas fa-info-circle"></i>
    </div>

    <div class="peminjaman-info-text">
        <strong>Informasi Pengajuan</strong>
        <p>
            Setiap pengajuan peminjaman akan diteruskan kepada Ketua DKM
            untuk ditinjau dan mendapatkan persetujuan. Pencatatan
            pengembalian dana dapat dilakukan setelah pengajuan disetujui
            dan pinjaman dicairkan.
        </p>
    </div>
</div>


        {{-- FILTER DAN PENCARIAN --}}
        <form action="{{ route('bendahara.peminjaman.index') }}"
              method="GET"
              class="filter-form">

            <div class="filter-search">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari kode atau nama peminjam..."
                >
            </div>

            <select name="status">
                <option value="">Semua Status</option>

                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                    Menunggu Persetujuan
                </option>

                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                    Disetujui
                </option>

                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>

                <option value="belum_lunas" {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>
                    Belum Lunas
                </option>

                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>
                    Lunas
                </option>
            </select>

            <button type="submit" class="btn-filter">
                <i class="fas fa-filter"></i>
                Filter
            </button>

            <a href="{{ route('bendahara.peminjaman.index') }}" class="btn-reset">
                <i class="fas fa-rotate-left"></i>
                Reset
            </a>

        </form>

        {{-- TABEL --}}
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
                        <th>Sisa Pinjaman</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman as $item)

                        <tr>
                            <td>
                                {{ $peminjaman->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $item->kode_peminjaman }}</strong>
                            </td>

                            <td>
                                <strong>{{ $item->nama_peminjam }}</strong>
                                <small class="table-subtext">
                                    {{ $item->nomor_telepon ?? '-' }}
                                </small>
                            </td>

                            <td>
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>
                                Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($item->sisa_pinjaman ?? 0, 0, ',', '.') }}
                                </strong>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                @php
                                    $statusClass = [
                                        'menunggu' => 'warning',
                                        'disetujui' => 'success',
                                        'ditolak' => 'danger',
                                        'belum_lunas' => 'info',
                                        'lunas' => 'success',
                                    ][$item->status] ?? 'secondary';

                                    $statusLabel = [
                                        'menunggu' => 'Menunggu Ketua',
                                        'disetujui' => 'Disetujui',
                                        'ditolak' => 'Ditolak',
                                        'belum_lunas' => 'Belum Lunas',
                                        'lunas' => 'Lunas',
                                    ][$item->status] ?? ucfirst($item->status);
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="peminjaman-action-group">

                                    {{-- DETAIL --}}
                                    <a href="{{ route('bendahara.peminjaman.show', $item->id) }}"
                                       class="btn-detail-peminjaman"
                                       title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>

                                    {{-- EDIT DAN HAPUS HANYA UNTUK PENGAJUAN --}}
                                    @if(in_array($item->status, ['menunggu', 'ditolak']))

                                        <a href="{{ route('bendahara.peminjaman.edit', $item->id) }}"
                                           class="btn-edit-peminjaman"
                                           title="Edit Pengajuan">
                                            <i class="fas fa-pen"></i>
                                            Edit
                                        </a>

                                        <form action="{{ route('bendahara.peminjaman.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus pengajuan peminjaman ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn-hapus-peminjaman"
                                                    title="Hapus Pengajuan">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-table">
                                <i class="fas fa-folder-open"></i>
                                <p>Belum ada data peminjaman.</p>
                                <small>Silakan tambahkan pengajuan peminjaman baru.</small>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        @if($peminjaman->hasPages())
            <div class="table-pagination">
                {{ $peminjaman->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
