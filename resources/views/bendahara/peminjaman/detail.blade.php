
@extends('layouts.bendahara')

@section('title', 'Detail Peminjaman')

@section('content')
<div class="dashboard-container peminjaman-page">

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Detail Peminjaman</h1>
            <p>Informasi lengkap peminjaman dan riwayat pembayaran.</p>
        </div>

        <a href="{{ route('bendahara.peminjaman.index') }}" class="btn-reset">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- INFORMASI PEMINJAMAN --}}
    <div class="content-card detail-pinjaman-card">
        <div class="content-card-header">
            <div>
                <h2>Informasi Peminjaman</h2>
                <p>Kode: {{ $peminjaman->kode_peminjaman }}</p>
            </div>

            @php
                $statusClass = [
                    'menunggu' => 'warning',
                    'disetujui' => 'success',
                    'ditolak' => 'danger',
                    'belum_lunas' => 'info',
                    'lunas' => 'success',
                ][$peminjaman->status] ?? 'secondary';

                $statusLabel = [
                    'menunggu' => 'Menunggu',
                    'disetujui' => 'Disetujui',
                    'ditolak' => 'Ditolak',
                    'belum_lunas' => 'Belum Lunas',
                    'lunas' => 'Lunas',
                ][$peminjaman->status] ?? ucfirst($peminjaman->status);
            @endphp

            <span class="status-badge {{ $statusClass }}">
                {{ $statusLabel }}
            </span>
        </div>

        <div class="detail-pinjaman-grid">
            <div class="detail-item">
                <span>Nama Peminjam</span>
                <strong>{{ $peminjaman->nama_peminjam }}</strong>
            </div>

            <div class="detail-item">
                <span>Nomor Telepon</span>
                <strong>{{ $peminjaman->nomor_telepon ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Pengajuan</span>
                <strong>
                    {{ $peminjaman->tanggal_pengajuan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d F Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Jatuh Tempo</span>
                <strong>
                    {{ $peminjaman->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d F Y')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item detail-full">
                <span>Alamat</span>
                <strong>{{ $peminjaman->alamat ?? '-' }}</strong>
            </div>

            <div class="detail-item detail-full">
                <span>Keperluan Peminjaman</span>
                <strong>{{ $peminjaman->keperluan }}</strong>
            </div>
        </div>
    </div>

    {{-- RINGKASAN PEMBAYARAN --}}
    <div class="stats-grid detail-payment-grid">

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div class="stat-card-info">
                <p>Jumlah Pinjaman</p>
                <h3>Rp {{ number_format($peminjaman->jumlah_pinjaman, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Dibayar</p>
                <h3>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-card-info">
                <p>Sisa Pinjaman</p>
                <h3>Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</h3>
            </div>
        </div>

    </div>

    {{-- INFORMASI KEPUTUSAN --}}
    <div class="content-card">
        <div class="content-card-header">
            <div>
                <h2>Informasi Keputusan Ketua DKM</h2>
                <p>Informasi persetujuan atau penolakan pengajuan.</p>
            </div>
        </div>

        <div class="detail-pinjaman-grid">
            <div class="detail-item">
                <span>Diputuskan Oleh</span>
                <strong>{{ $peminjaman->penyetuju->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Keputusan</span>
                <strong>
                    {{ $peminjaman->tanggal_keputusan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_keputusan)->format('d F Y H:i')
                        : '-' }}
                </strong>
            </div>

            <div class="detail-item detail-full">
                <span>Catatan Keputusan</span>
                <strong>{{ $peminjaman->catatan_keputusan ?? '-' }}</strong>
            </div>
        </div>
    </div>

    {{-- FORM TAMBAH PEMBAYARAN --}}
    @if(in_array($peminjaman->status, ['disetujui', 'belum_lunas']) && $sisaPinjaman > 0)

        <div class="content-card pembayaran-form-card">

            <div class="content-card-header">
                <div>
                    <h2>Tambah Pembayaran</h2>
                    <p>Catat pembayaran cicilan yang diterima dari peminjam.</p>
                </div>
            </div>

            <div class="sisa-pinjaman-info">
                <span>Sisa pinjaman yang harus dibayar</span>
                <strong>Rp {{ number_format($sisaPinjaman, 0, ',', '.') }}</strong>
            </div>

            <form
                action="{{ route('bendahara.peminjaman.pembayaran.store', $peminjaman->id) }}"
                method="POST"
                enctype="multipart/form-data"
            >
                @csrf

                <div class="pembayaran-form-grid">

                    <div class="form-group">
                        <label>Jumlah Pembayaran <span>*</span></label>
                        <input
                            type="number"
                            name="jumlah_bayar"
                            value="{{ old('jumlah_bayar') }}"
                            min="1"
                            max="{{ floor($sisaPinjaman) }}"
                            step="1"
                            placeholder="Masukkan jumlah pembayaran"
                            required
                        >
                        @error('jumlah_bayar')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Tanggal Pembayaran <span>*</span></label>
                        <input
                            type="date"
                            name="tanggal_bayar"
                            value="{{ old('tanggal_bayar', date('Y-m-d')) }}"
                            required
                        >
                        @error('tanggal_bayar')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Metode Pembayaran <span>*</span></label>
                        <select name="metode_pembayaran" required>
                            <option value="">Pilih Metode</option>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="QRIS" {{ old('metode_pembayaran') == 'QRIS' ? 'selected' : '' }}>QRIS</option>
                            <option value="Lainnya" {{ old('metode_pembayaran') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('metode_pembayaran')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Bukti Pembayaran</label>
                        <input
                            type="file"
                            name="bukti_pembayaran"
                            accept=".jpg,.jpeg,.png"
                        >
                        <small>Format JPG, JPEG, atau PNG. Maksimal 2 MB.</small>
                        @error('bukti_pembayaran')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group form-full">
                        <label>Keterangan</label>
                        <textarea
                            name="keterangan"
                            rows="3"
                            placeholder="Tambahkan keterangan pembayaran jika diperlukan..."
                        >{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <div class="pembayaran-form-actions">
                    <button type="submit" class="btn-simpan-pembayaran">
                        <i class="fas fa-save"></i> Simpan Pembayaran
                    </button>
                </div>

            </form>
        </div>

    @elseif($peminjaman->status === 'lunas')

        <div class="content-card">
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                Peminjaman ini sudah lunas. Tidak ada pembayaran yang perlu dicatat lagi.
            </div>
        </div>

    @elseif(in_array($peminjaman->status, ['menunggu', 'ditolak']))

        <div class="content-card">
            <div class="alert-error">
                <i class="fas fa-info-circle"></i>
                Pembayaran belum dapat dicatat karena pengajuan belum disetujui Ketua DKM.
            </div>
        </div>

    @endif

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="content-card">
        <div class="content-card-header">
            <div>
                <h2>Riwayat Pembayaran</h2>
                <p>Daftar pembayaran yang telah dicatat untuk peminjaman ini.</p>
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
                        <th>Jumlah Pembayaran</th>
                        <th>Bukti</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjaman->pembayaran as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $item->kode_pembayaran }}</strong>
                            </td>

                            <td>
                                {{ $item->tanggal_bayar
                                    ? \Carbon\Carbon::parse($item->tanggal_bayar)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            <td>{{ $item->metode_pembayaran }}</td>

                            <td>
                                <strong>
                                    Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                @if($item->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-detail-peminjaman">
                                        <i class="fas fa-image"></i> Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>

                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-table">
                                <i class="fas fa-receipt"></i>
                                <p>Belum ada riwayat pembayaran.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
