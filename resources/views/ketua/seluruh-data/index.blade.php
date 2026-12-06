
@extends('layouts.ketua')

@section('title', 'Seluruh Data')

@section('content')

<div class="ketua-dashboard seluruh-data-page">

    {{-- HEADER --}}
    <div class="ketua-page-header">
        <div>
            <span class="ketua-eyebrow">PEMANTAUAN SISTEM</span>
            <h1>Seluruh Data</h1>
            <p>Pantau seluruh data pengelolaan Masjid Al-Mujahidin.</p>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="ketua-stats-grid seluruh-data-stats">

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-green">
                    <i class="fas fa-database"></i>
                </div>
                <span class="ketua-stat-label">Total Seluruh Data</span>
            </div>
            <h2>{{ number_format($totalSeluruhData, 0, ',', '.') }}</h2>
            <p>Seluruh data yang tersimpan</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-blue">
                    <i class="fas fa-mosque"></i>
                </div>
                <span class="ketua-stat-label">Informasi Masjid</span>
            </div>
            <h2>{{ collect($kategori)->where('grup', 'Informasi Masjid')->sum('jumlah') }}</h2>
            <p>Data informasi dan kegiatan masjid</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-gold">
                    <i class="fas fa-wallet"></i>
                </div>
                <span class="ketua-stat-label">Data Keuangan</span>
            </div>
            <h2>{{ collect($kategori)->where('grup', 'Keuangan')->sum('jumlah') }}</h2>
            <p>Data donasi dan keuangan masjid</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-purple">
                    <i class="fas fa-handshake"></i>
                </div>
                <span class="ketua-stat-label">Data Peminjaman</span>
            </div>
            <h2>{{ collect($kategori)->where('grup', 'Peminjaman')->sum('jumlah') }}</h2>
            <p>Data pinjaman dan pengembalian</p>
        </div>

    </div>

    {{-- KATEGORI DATA --}}
    <div class="ketua-content-card category-section">

        <div class="ketua-card-header">
            <div>
                <h3>Kategori Data</h3>
                <p>Pilih kategori untuk melihat data secara lebih terperinci.</p>
            </div>
            <span class="ketua-data-count">
                {{ count($kategori) }} Kategori
            </span>
        </div>

        @php
            $grupKategori = [
                'Informasi Masjid' => 'fa-mosque',
                'Keuangan' => 'fa-wallet',
                'Peminjaman' => 'fa-handshake',
            ];
        @endphp

        @foreach($grupKategori as $grup => $icon)

            <div class="data-category-section">

                <h4 class="data-category-heading">
                    <i class="fas {{ $icon }}"></i>
                    {{ $grup }}
                </h4>

                <div class="data-category-grid">

                    @foreach($kategori as $key => $item)

                        @if($item['grup'] === $grup)

                            <a href="{{ route('ketua.seluruh-data.index', ['jenis' => $key]) }}"
                               class="data-category-card {{ $jenis === $key ? 'active' : '' }}">

                                <div class="data-category-icon">
                                    @switch($key)
                                        @case('profil')
                                            <i class="fas fa-mosque"></i>
                                            @break
                                        @case('pengurus')
                                            <i class="fas fa-users"></i>
                                            @break
                                        @case('artikel')
                                            <i class="fas fa-newspaper"></i>
                                            @break
                                        @case('kegiatan')
                                            <i class="fas fa-calendar-alt"></i>
                                            @break
                                        @case('galeri')
                                            <i class="fas fa-images"></i>
                                            @break
                                        @case('informasi-donasi')
                                            <i class="fas fa-info-circle"></i>
                                            @break
                                        @case('kontak')
                                            <i class="fas fa-address-book"></i>
                                            @break
                                        @case('donasi')
                                            <i class="fas fa-hand-holding-heart"></i>
                                            @break
                                        @case('transaksi')
                                            <i class="fas fa-money-bill-wave"></i>
                                            @break
                                        @case('utang')
                                            <i class="fas fa-file-invoice-dollar"></i>
                                            @break
                                        @case('peminjaman')
                                            <i class="fas fa-handshake"></i>
                                            @break
                                        @case('pembayaran-peminjaman')
                                            <i class="fas fa-money-check-alt"></i>
                                            @break
                                    @endswitch
                                </div>

                                <div class="data-category-info">
                                    <strong>{{ $item['nama'] }}</strong>
                                    <span>{{ number_format($item['jumlah']) }} data</span>
                                </div>

                                <i class="fas fa-chevron-right category-arrow"></i>

                            </a>

                        @endif

                    @endforeach

                </div>
            </div>

        @endforeach

    </div>

    {{-- DETAIL DATA --}}
    @if($jenis && $namaKategori)

        <div class="ketua-content-card detail-data-section">

            <div class="ketua-card-header">
                <div>
                    <span class="ketua-eyebrow">DETAIL KATEGORI</span>
                    <h3>{{ $namaKategori }}</h3>
                    <p>Daftar data yang tersimpan dalam sistem.</p>
                </div>

                <a href="{{ route('ketua.seluruh-data.index') }}"
                   class="data-back-button">
                    <i class="fas fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

            {{-- PENCARIAN --}}
            <form action="{{ route('ketua.seluruh-data.index') }}"
                  method="GET"
                  class="data-search-form">

                <input type="hidden" name="jenis" value="{{ $jenis }}">

                <div class="data-search-input">
                    <label for="cari">Cari Data</label>
                    <div class="data-search-control">
                        <i class="fas fa-search"></i>
                        <input
                            type="text"
                            id="cari"
                            name="cari"
                            value="{{ request('cari') }}"
                            placeholder="Masukkan kata kunci..."
                        >
                    </div>
                </div>

                <div class="data-search-actions">
                    <button type="submit" class="ketua-btn-primary">
                        <i class="fas fa-search"></i>
                        Cari
                    </button>

                    <a href="{{ route('ketua.seluruh-data.index', ['jenis' => $jenis]) }}"
                       class="ketua-btn-reset">
                        <i class="fas fa-undo"></i>
                        Reset
                    </a>
                </div>

            </form>

            {{-- TABEL --}}
            <div class="data-table-container">

                @if($data && $data->count())

                    <div class="data-table-scroll">
                        <table class="data-detail-table">

                            <thead>
                                <tr>
                                    <th class="data-number-column">No.</th>

                                    @foreach($kolom as $namaKolom)
                                        <th>
                                            {{ ucwords(str_replace('_', ' ', $namaKolom)) }}
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($data as $index => $baris)

                                    <tr>
                                        <td class="data-number-column">
                                            {{ $data->firstItem() + $index }}
                                        </td>

                                        @foreach($kolom as $namaKolom)

                                            @php
                                                $nilai = $baris->{$namaKolom};
                                            @endphp

                                            <td>
                                                @if(is_null($nilai))
                                                    <span class="data-null">-</span>

                                                @elseif(
                                                    in_array($namaKolom, [
                                                        'created_at',
                                                        'updated_at',
                                                        'tanggal',
                                                        'tanggal_pengajuan',
                                                        'tanggal_jatuh_tempo',
                                                        'tanggal_bayar',
                                                        'tanggal_utang',
                                                        'tanggal_validasi',
                                                        'tanggal_keputusan'
                                                    ]) && strtotime($nilai) !== false
                                                )
                                                    {{ \Carbon\Carbon::parse($nilai)->format('d/m/Y H:i') }}

                                                @elseif(
                                                    in_array($namaKolom, [
                                                        'jumlah',
                                                        'jumlah_pinjaman',
                                                        'jumlah_bayar',
                                                        'jumlah_utang',
                                                        'jumlah_dibayar'
                                                    ]) && is_numeric($nilai)
                                                )
                                                    <span class="data-nominal">
                                                        Rp {{ number_format((float) $nilai, 0, ',', '.') }}
                                                    </span>

                                                @elseif(
                                                    in_array($namaKolom, [
                                                        'bukti_transfer',
                                                        'bukti_transaksi',
                                                        'bukti_pembayaran'
                                                    ])
                                                )
                                                    <span class="data-file-name">
                                                        {{ basename($nilai) }}
                                                    </span>

                                                @else
                                                    <span class="data-cell-text">
                                                        {{ \Illuminate\Support\Str::limit((string) $nilai, 70) }}
                                                    </span>
                                                @endif
                                            </td>

                                        @endforeach
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>
                    </div>

                @else

                    <div class="ketua-empty-state">
                        <div class="ketua-empty-icon">
                            <i class="fas fa-folder-open"></i>
                        </div>
                        <h4>Belum Ada Data</h4>
                        <p>Belum ada data yang tersimpan pada kategori ini.</p>
                    </div>

                @endif

            </div>

            {{-- PAGINATION --}}
            @if($data && $data->hasPages())
                <div class="data-pagination">
                    {{ $data->links() }}
                </div>
            @endif

            <div class="ketua-card-footer">
                <span>
                    <i class="fas fa-info-circle"></i>
                    Data ditampilkan untuk keperluan pemantauan Ketua DKM.
                </span>
            </div>

        </div>

    @endif

</div>

@endsection
