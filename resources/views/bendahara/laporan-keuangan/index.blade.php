
@extends('layouts.bendahara')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="dashboard-container laporan-keuangan-page">


<div class="page-header">
    <div>
        <h1>Laporan Keuangan</h1>
        <p>Pantau dan kelola laporan keuangan Masjid Al-Mujahidin.</p>
    </div>

    <div class="laporan-export-buttons">
        <a href="{{ route('bendahara.laporan-keuangan.export-excel', request()->query()) }}"
           class="btn-export btn-export-excel">
            <i class="fas fa-file-excel"></i>
            Export Excel
        </a>

        <a href="{{ route('bendahara.laporan-keuangan.export-pdf', request()->query()) }}"
           class="btn-export btn-export-pdf">
            <i class="fas fa-file-pdf"></i>
            Export PDF
        </a>
    </div>
</div>


    {{-- FILTER LAPORAN --}}
    <div class="content-card laporan-filter-card">
        <div class="content-card-header">
            <div>
                <h2>Filter Laporan</h2>
                <p>Tentukan jenis dan periode laporan yang ingin ditampilkan.</p>
            </div>
        </div>

        <form method="GET"
              action="{{ route('bendahara.laporan-keuangan.index') }}"
              class="laporan-filter-form">

            <div class="form-group">
                <label>Jenis Laporan</label>
                <select name="jenis">
                    <option value="semua" {{ $jenis == 'semua' ? 'selected' : '' }}>Semua Laporan</option>
                    <option value="kas-dalam" {{ $jenis == 'kas-dalam' ? 'selected' : '' }}>Kas Dalam</option>
                    <option value="kas-luar" {{ $jenis == 'kas-luar' ? 'selected' : '' }}>Kas Luar</option>
                    <option value="utang-masjid" {{ $jenis == 'utang-masjid' ? 'selected' : '' }}>Utang Masjid</option>
                    <option value="donasi" {{ $jenis == 'donasi' ? 'selected' : '' }}>Donasi</option>
                    <option value="peminjaman" {{ $jenis == 'peminjaman' ? 'selected' : '' }}>Peminjaman</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}">
            </div>

            <div class="form-group">
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}">
            </div>

            <div class="laporan-filter-actions">
                <button type="submit" class="btn-filter">
                    <i class="fas fa-filter"></i> Tampilkan
                </button>

                <a href="{{ route('bendahara.laporan-keuangan.index') }}" class="btn-reset">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- RINGKASAN KEUANGAN --}}
    @if($jenis == 'semua' || $jenis == 'kas-dalam' || $jenis == 'kas-luar')

    <div class="stats-grid laporan-stats-grid">

        @if($jenis == 'semua' || $jenis == 'kas-dalam')
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-arrow-down"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Pemasukan Kas Dalam</p>
                <h3>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-arrow-up"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Pengeluaran Kas Dalam</p>
                <h3>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-wallet"></i>
            </div>
            <div class="stat-card-info">
                <p>Saldo Kas Dalam</p>
                <h3>Rp {{ number_format($saldoKasDalam, 0, ',', '.') }}</h3>
            </div>
        </div>
        @endif

        @if($jenis == 'semua' || $jenis == 'kas-luar')
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Piutang</p>
                <h3>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</h3>
            </div>
        </div>
        @endif

        @if($jenis == 'semua')
        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Kas</p>
                <h3>Rp {{ number_format($totalKas, 0, ',', '.') }}</h3>
            </div>
        </div>
        @endif

    </div>
    @endif

    {{-- LAPORAN KAS DALAM --}}
    @if(in_array($jenis, ['semua', 'kas-dalam']))
    <div class="content-card laporan-section">
        <div class="content-card-header">
            <div>
                <h2>Laporan Kas Dalam</h2>
                <p>Rincian pemasukan dan pengeluaran uang masjid.</p>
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
                        <th>Jumlah</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="empty-table">Belum ada transaksi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- LAPORAN KAS LUAR --}}
    @if(in_array($jenis, ['semua', 'kas-luar', 'peminjaman']))
    <div class="content-card laporan-section">
        <div class="content-card-header">
            <div>
                <h2>Laporan Kas Luar / Piutang</h2>
                <p>Rincian pinjaman yang menjadi piutang masjid.</p>
            </div>
        </div>

        <p class="laporan-summary">
            Total pinjaman: <strong>Rp {{ number_format($totalPiutangAwal, 0, ',', '.') }}</strong>
            &nbsp; | &nbsp;
            Total dibayar: <strong>Rp {{ number_format($totalPembayaranPinjaman, 0, ',', '.') }}</strong>
            &nbsp; | &nbsp;
            Sisa piutang: <strong>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</strong>
        </p>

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
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->total_dibayar ?? 0, 0, ',', '.') }}</td>
                        <td>
                            Rp {{ number_format(max(0, $item->jumlah_pinjaman - ($item->total_dibayar ?? 0)), 0, ',', '.') }}
                        </td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="empty-table">Belum ada data piutang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- LAPORAN UTANG MASJID --}}
    @if(in_array($jenis, ['semua', 'utang-masjid']))
    <div class="content-card laporan-section">
        <div class="content-card-header">
            <div>
                <h2>Laporan Utang Masjid</h2>
                <p>Rincian kewajiban masjid kepada pihak lain.</p>
            </div>
        </div>

        <p class="laporan-summary">
            Total utang: <strong>Rp {{ number_format($totalUtang, 0, ',', '.') }}</strong>
            &nbsp; | &nbsp;
            Total dibayar: <strong>Rp {{ number_format($totalPembayaranUtang, 0, ',', '.') }}</strong>
            &nbsp; | &nbsp;
            Sisa utang: <strong>Rp {{ number_format($sisaUtang, 0, ',', '.') }}</strong>
        </p>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Utang</th>
                        <th>Pemberi Utang</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Jumlah Utang</th>
                        <th>Dibayar</th>
                        <th>Sisa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($utang as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode_utang }}</td>
                        <td>{{ $item->nama_pemberi_utang }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_utang)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah_utang, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item->jumlah_dibayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format(max(0, $item->jumlah_utang - $item->jumlah_dibayar), 0, ',', '.') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="empty-table">Belum ada data utang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- LAPORAN DONASI --}}
    @if(in_array($jenis, ['semua', 'donasi']))
    <div class="content-card laporan-section">
        <div class="content-card-header">
            <div>
                <h2>Laporan Donasi</h2>
                <p>Daftar donasi yang telah terverifikasi oleh Bendahara.</p>
            </div>
        </div>

        <p class="laporan-summary">
            Total donasi terverifikasi:
            <strong>Rp {{ number_format($totalDonasi, 0, ',', '.') }}</strong>
        </p>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Donatur</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donasi as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama_donatur }}</td>
                        <td>{{ $item->kategori_donasi }}</td>
                        <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $item->metode_pembayaran }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="empty-table">Belum ada donasi terverifikasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- RINGKASAN UTANG --}}
    @if($jenis == 'semua' || $jenis == 'utang-masjid')
    <div class="content-card laporan-section">
        <h2>Ringkasan Utang Masjid</h2>
        <p>Total kewajiban yang masih harus dibayar:</p>
        <h3 class="laporan-total-utang">
            Rp {{ number_format($sisaUtang, 0, ',', '.') }}
        </h3>
        <small>Utang Masjid ditampilkan terpisah dan tidak dikurangkan dari Total Kas.</small>
    </div>
    @endif

</div>
@endsection
