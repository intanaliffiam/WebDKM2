
@extends('layouts.bendahara')

@section('content')
<div class="dashboard-container transaksi-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Transaksi Keuangan</h1>
            <p>Riwayat seluruh pemasukan, pengeluaran, dan pencatatan utang Masjid Al-Mujahidin.</p>
        </div>
    </div>


    {{-- RINGKASAN --}}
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


    {{-- DAFTAR TRANSAKSI --}}
    <div class="panel">

        <div class="panel-header">
            <h3>Riwayat Transaksi</h3>

            <span class="transaksi-count">
                {{ $transaksi->total() }} Data
            </span>
        </div>


        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('bendahara.transaksi-keuangan.index') }}"
              class="transaksi-filter">

            {{-- PENCARIAN --}}
            <div class="filter-field">
                <label>Pencarian</label>

                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Kode, kategori, atau keterangan">
            </div>


            {{-- JENIS TRANSAKSI --}}
            <div class="filter-field">
                <label>Jenis Transaksi</label>

                <select name="jenis">
                    <option value="">Semua Transaksi</option>

                    <option value="pemasukan"
                        @selected(request('jenis') == 'pemasukan')>
                        Pemasukan
                    </option>

                    <option value="pengeluaran"
                        @selected(request('jenis') == 'pengeluaran')>
                        Pengeluaran
                    </option>

                    <option value="utang"
                        @selected(request('jenis') == 'utang')>
                        Pencatatan Utang
                    </option>
                </select>
            </div>


            {{-- TANGGAL MULAI --}}
            <div class="filter-field">
                <label>Dari Tanggal</label>

                <input type="date"
                       name="tanggal_mulai"
                       value="{{ request('tanggal_mulai') }}">
            </div>


            {{-- TANGGAL AKHIR --}}
            <div class="filter-field">
                <label>Sampai Tanggal</label>

                <input type="date"
                       name="tanggal_akhir"
                       value="{{ request('tanggal_akhir') }}">
            </div>


            {{-- TOMBOL FILTER --}}
            <div class="filter-actions">

                <button type="submit" class="btn-filter">
                    <i class="fa-solid fa-filter"></i>
                    Terapkan
                </button>

                <a href="{{ route('bendahara.transaksi-keuangan.index') }}"
                   class="btn-reset">
                    Reset
                </a>

            </div>

        </form>


        {{-- TABEL TRANSAKSI --}}
        <div class="table-responsive">

            <table class="data-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Kategori</th>
                        <th>Keterangan</th>
                        <th>Jumlah</th>
                        <th>Bukti</th>
                    </tr>
                </thead>


                <tbody>

                    @forelse($transaksi as $item)

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                {{ $loop->iteration + ($transaksi->currentPage() - 1) * $transaksi->perPage() }}
                            </td>


                            {{-- KODE --}}
                            <td>
                                {{ $item->kode_transaksi }}
                            </td>


                            {{-- TANGGAL --}}
                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                            </td>


                            {{-- JENIS --}}
                            <td>

                                @if($item->jenis == 'pemasukan')

                                    <span class="transaksi-badge masuk">
                                        Pemasukan
                                    </span>

                                @elseif($item->jenis == 'pengeluaran')

                                    <span class="transaksi-badge keluar">
                                        Pengeluaran
                                    </span>

                                @else

                                    <span class="transaksi-badge">
                                        Utang
                                    </span>

                                @endif

                            </td>


                            {{-- KATEGORI --}}
                            <td>
                                {{ $item->kategori }}
                            </td>


                            {{-- KETERANGAN --}}
                            <td>
                                {{ $item->keterangan ?: '-' }}
                            </td>


                            {{-- JUMLAH --}}
                            <td>
                                <strong>
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </strong>
                            </td>


                            {{-- BUKTI --}}
                            <td>

                                @if($item->bukti_transaksi)

                                    <a href="{{ asset('storage/'.$item->bukti_transaksi) }}"
                                       target="_blank">
                                        Lihat Bukti
                                    </a>

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" style="text-align:center;padding:35px;">
                                Belum ada transaksi yang ditemukan.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="transaksi-pagination">
            {{ $transaksi->links() }}
        </div>

    </div>

</div>
@endsection
