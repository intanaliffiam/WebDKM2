
@extends('layouts.bendahara')

@section('content')
<div class="dashboard-container kas-dalam-page">

    <div class="page-header">
        <div>
            <h1>Kas Dalam</h1>
            <p>Kelola seluruh uang masuk dan uang keluar masjid.</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <span>Total Pemasukan</span>
                <h2>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Pengeluaran</span>
                <h2>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Saldo Kas Dalam</span>
                <h2>Rp {{ number_format($saldo, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>

    <div class="panel" style="margin-bottom: 25px;">
        <div class="panel-header">
            <h3>Tambah Transaksi Kas Dalam</h3>
        </div>

        <form action="{{ route('bendahara.kas-dalam.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label>Jenis Transaksi</label>
                    <select name="jenis" required>
                        <option value="">Pilih jenis transaksi</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kategori</label>
                    <input type="text" name="kategori"
                           placeholder="Contoh: Operasional, Donasi, Listrik"
                           value="{{ old('kategori') }}" required>
                </div>

                <div class="form-group">
                    <label>Jumlah (Rp)</label>
                    <input type="number" name="jumlah" min="1"
                           placeholder="Masukkan jumlah uang"
                           value="{{ old('jumlah') }}" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Transaksi</label>
                    <input type="date" name="tanggal"
                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>

                <div class="form-group full-width">
                    <label>Keterangan</label>
                    <textarea name="keterangan" rows="3"
                              placeholder="Tambahkan keterangan transaksi">{{ old('keterangan') }}</textarea>
                </div>

                <div class="form-group full-width">
                    <label>Bukti Transaksi (Opsional)</label>
                    <input type="file" name="bukti_transaksi"
                           accept=".jpg,.jpeg,.png,.webp">
                    <small>Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
                </div>
            </div>

            <button type="submit" class="btn-primary">
                Simpan Transaksi
            </button>
        </form>
    </div>

    <div class="panel">
        <div class="panel-header">
            <h3>Riwayat Transaksi Kas Dalam</h3>
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                        <th>Bukti</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksi as $item)
                        <tr>
                            <td>{{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}</td>
                            <td>{{ $item->kode_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td>
                                <span class="status-badge {{ $item->jenis == 'pemasukan' ? 'status-success' : 'status-danger' }}">
                                    {{ ucfirst($item->jenis) }}
                                </span>
                            </td>
                            <td>{{ $item->kategori }}</td>
                            <td>
                                Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                            </td>
                            <td>{{ $item->keterangan ?: '-' }}</td>
                            <td>
                                @if($item->bukti_transaksi)
                                    <a href="{{ asset('storage/'.$item->bukti_transaksi) }}"
                                       target="_blank">Lihat Bukti</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('bendahara.kas-dalam.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;">
                                Belum ada transaksi kas dalam.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $transaksi->links() }}
        </div>
    </div>

</div>
@endsection
