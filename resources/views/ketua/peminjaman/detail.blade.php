
@extends('layouts.ketua')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="page-header">
    <div>
        <h1>Detail Pengajuan Peminjaman</h1>
        <p>Informasi lengkap pengajuan peminjaman dana masjid.</p>
    </div>

    <a href="{{ route('ketua.peminjaman.index') }}" class="btn-secondary">
        Kembali
    </a>
</div>


{{-- INFORMASI STATUS --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Informasi Pengajuan</h3>
            <p>Kode: {{ $peminjaman->kode_peminjaman }}</p>
        </div>

        @if($peminjaman->status == 'menunggu')
            <span class="status-badge status-warning">Menunggu Persetujuan</span>
        @elseif($peminjaman->status == 'disetujui')
            <span class="status-badge status-success">Disetujui</span>
        @elseif($peminjaman->status == 'ditolak')
            <span class="status-badge status-danger">Ditolak</span>
        @elseif($peminjaman->status == 'belum_lunas')
            <span class="status-badge status-warning">Belum Lunas</span>
        @elseif($peminjaman->status == 'lunas')
            <span class="status-badge status-success">Lunas</span>
        @endif
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <span>Nama Peminjam</span>
            <strong>{{ $peminjaman->nama_peminjam }}</strong>
        </div>

        <div class="detail-item">
            <span>Nomor Telepon</span>
            <strong>{{ $peminjaman->nomor_telepon ?: '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Alamat</span>
            <strong>{{ $peminjaman->alamat ?: '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Jumlah Pinjaman</span>
            <strong>
                Rp {{ number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Tanggal Pengajuan</span>
            <strong>
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d-m-Y') }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Tanggal Jatuh Tempo</span>
            <strong>
                {{ $peminjaman->tanggal_jatuh_tempo
                    ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d-m-Y')
                    : '-' }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Dicatat Oleh</span>
            <strong>{{ $peminjaman->pencatat->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Keperluan Peminjaman</span>
            <strong>{{ $peminjaman->keperluan }}</strong>
        </div>

    </div>

</div>


{{-- RINGKASAN PEMBAYARAN --}}
<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-card-content">
            <p>Total Pinjaman</p>
            <h2>
                Rp {{ number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') }}
            </h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-content">
            <p>Total Dibayar</p>
            <h2>
                Rp {{ number_format($totalDibayar, 0, ',', '.') }}
            </h2>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-card-content">
            <p>Sisa Pinjaman</p>
            <h2>
                Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}
            </h2>
        </div>
    </div>

</div>


{{-- RIWAYAT PEMBAYARAN --}}
<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Riwayat Pembayaran</h3>
            <p>Daftar pembayaran yang telah dicatat oleh Bendahara.</p>
        </div>
    </div>

    <div class="table-responsive">

        <table class="data-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Pembayaran</th>
                    <th>Tanggal Pembayaran</th>
                    <th>Metode</th>
                    <th>Jumlah Dibayar</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>

                @forelse($peminjaman->pembayaran as $pembayaran)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $pembayaran->kode_pembayaran }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}
                        </td>

                        <td>{{ $pembayaran->metode_pembayaran }}</td>

                        <td>
                            Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                        </td>

                        <td>{{ $pembayaran->keterangan ?: '-' }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada pembayaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>


{{-- INFORMASI KEPUTUSAN --}}
@if($peminjaman->tanggal_keputusan)

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Informasi Keputusan</h3>
        </div>
    </div>

    <div class="detail-grid">

        <div class="detail-item">
            <span>Diputuskan Oleh</span>
            <strong>{{ $peminjaman->penyetuju->name ?? '-' }}</strong>
        </div>

        <div class="detail-item">
            <span>Tanggal Keputusan</span>
            <strong>
                {{ \Carbon\Carbon::parse($peminjaman->tanggal_keputusan)->format('d-m-Y H:i') }}
            </strong>
        </div>

        <div class="detail-item">
            <span>Catatan Keputusan</span>
            <strong>{{ $peminjaman->catatan_keputusan ?: '-' }}</strong>
        </div>

    </div>

</div>

@endif


{{-- FORM PERSETUJUAN --}}
@if($peminjaman->status == 'menunggu')

<div class="content-card">

    <div class="content-card-header">
        <div>
            <h3>Keputusan Ketua DKM</h3>
            <p>Berikan keputusan terhadap pengajuan peminjaman ini.</p>
        </div>
    </div>

    <form action="{{ route('ketua.peminjaman.setujui', $peminjaman->id) }}"
          method="POST">
        @csrf
        @method('PATCH')

        <div class="form-group">
            <label>Catatan Keputusan (Opsional)</label>

            <textarea
                name="catatan_keputusan"
                rows="3"
                placeholder="Tambahkan catatan jika diperlukan..."
            >{{ old('catatan_keputusan') }}</textarea>
        </div>

        <button type="submit" class="btn-primary"
                onclick="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
            Setujui Pengajuan
        </button>

    </form>

    <div style="margin-top: 20px;">
        <form action="{{ route('ketua.peminjaman.tolak', $peminjaman->id) }}"
              method="POST">
            @csrf
            @method('PATCH')

            <div class="form-group">
                <label>Alasan Penolakan</label>

                <textarea
                    name="catatan_keputusan"
                    rows="3"
                    required
                    placeholder="Tuliskan alasan penolakan..."
                >{{ old('catatan_keputusan') }}</textarea>
            </div>

            <button type="submit" class="btn-danger"
                    onclick="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                Tolak Pengajuan
            </button>

        </form>
    </div>

</div>

@endif

@endsection
