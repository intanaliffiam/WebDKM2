@extends('layouts.pengunjung')

@section('title', 'Informasi Donasi | Masjid Al-Mujahiddin')

@section('content')

<link rel="stylesheet" href="{{ asset('assets/css/pengunjung/donasi.css') }}">

<section class="donasi-page">
    <div class="donasi-container">

        <div class="donasi-heading">
            <span>DUKUNG KEGIATAN MASJID</span>
            <h1>Informasi Donasi</h1>
            <p>
                Mari bersama-sama mendukung kegiatan dan kemakmuran
                Masjid Al-Mujahiddin melalui donasi dan sedekah.
            </p>
        </div>

        @if($informasi)
            <div class="donasi-main-card">
                <div class="donasi-card-header">
                    <span>MASJID AL-MUJAHIDDIN</span>
                    <h2>{{ $informasi->judul }}</h2>
                </div>

                <div class="donasi-card-body">

                    @if($informasi->deskripsi)
                        <div class="donasi-description">
                            {{ $informasi->deskripsi }}
                        </div>
                    @endif

                    @if($informasi->tujuan_donasi)
                        <h3 class="donasi-section-title">Tujuan Donasi</h3>
                        <div class="donasi-purpose">
                            {{ $informasi->tujuan_donasi }}
                        </div>
                    @endif

                    @if($informasi->program_donasi)
                        <h3 class="donasi-section-title">Program Donasi</h3>
                        <div class="donasi-program">
                            <div class="donasi-program-item">
                                <i class="fas fa-hand-holding-heart"></i>
                                {{ $informasi->program_donasi }}
                            </div>
                        </div>
                    @endif

                    <h3 class="donasi-section-title">
                        Metode Penyaluran Donasi
                    </h3>

                    <div class="donasi-payment">

                        <div class="donasi-bank-card">
                            <h3>
                                <i class="fas fa-university"></i>
                                Transfer Bank
                            </h3>

                            @if($informasi->nama_bank)
                                <div class="donasi-bank-name">
                                    {{ $informasi->nama_bank }}
                                </div>
                            @endif

                            @if($informasi->nomor_rekening)
                                <div class="donasi-detail">
                                    <small>NOMOR REKENING</small>
                                    <strong>{{ $informasi->nomor_rekening }}</strong>
                                </div>
                            @endif

                            @if($informasi->atas_nama)
                                <div class="donasi-detail">
                                    <small>ATAS NAMA</small>
                                    <strong>{{ $informasi->atas_nama }}</strong>
                                </div>
                            @endif
                        </div>

                        <div class="donasi-qris-card">
                            <h3>
                                <i class="fas fa-qrcode"></i>
                                Pembayaran QRIS
                            </h3>

                            <div class="donasi-qris-image">
                                @if($informasi->gambar_qris)
                                    <img
                                        src="{{ asset('storage/' . $informasi->gambar_qris) }}"
                                        alt="QRIS Donasi Masjid Al-Mujahiddin"
                                    >
                                @else
                                    <div class="donasi-qris-placeholder">
                                        <i class="fas fa-qrcode"></i>
                                        QRIS belum tersedia.
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    <div class="donasi-note">
                        <i class="fas fa-info-circle"></i>
                        <p>
                            Pastikan transfer dilakukan ke rekening
                            resmi yang tercantum. Donasi yang diberikan
                            akan mendukung program dan kegiatan
                            Masjid Al-Mujahiddin.
                        </p>
                    </div>

                </div>
            </div>
        @else
            <div class="donasi-empty">
                <i class="fas fa-hand-holding-heart"></i>
                <h2>Informasi Donasi Belum Tersedia</h2>
                <p>
                    Mohon maaf, informasi donasi belum dipublikasikan
                    oleh pengurus masjid. Silakan kunjungi kembali
                    halaman ini nanti.
                </p>
            </div>
        @endif

        {{-- FORMULIR PENGIRIMAN DONASI --}}
        <div class="donasi-form-card">

            <div class="donasi-form-header">
                <span>KONFIRMASI PEMBAYARAN</span>
                <h2>Kirim Bukti Donasi</h2>
                <p>
                    Isi data berikut setelah melakukan pembayaran agar
                    donasi dapat diverifikasi oleh Bendahara.
                </p>
            </div>

            <div class="donasi-form-body">

                @if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            alert(@json(session('success')));
        });
    </script>
@endif

                @if($errors->any())
                    <div class="donasi-alert donasi-alert-error">
                        <strong>Periksa kembali data yang kamu masukkan:</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    action="{{ route('pengunjung.donasi.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    <div class="donasi-form-grid">

                        <div class="donasi-form-group">
                            <label for="nama_donatur">
                                Nama Donatur <span>*</span>
                            </label>
                            <input
                                type="text"
                                id="nama_donatur"
                                name="nama_donatur"
                                value="{{ old('nama_donatur') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="150"
                                required
                            >
                            @error('nama_donatur')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group">
                            <label for="nomor_telepon">
                                Nomor WhatsApp <span>*</span>
                            </label>
                            <input
                                type="tel"
                                id="nomor_telepon"
                                name="nomor_telepon"
                                value="{{ old('nomor_telepon') }}"
                                placeholder="Contoh: 08xxxxxxxxxx"
                                maxlength="30"
                                required
                            >
                            @error('nomor_telepon')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group">
                            <label for="kategori_donasi">
                                Kategori Donasi <span>*</span>
                            </label>
                            <select id="kategori_donasi" name="kategori_donasi" required>
                                <option value="">Pilih kategori donasi</option>
                                <option value="Infaq" @selected(old('kategori_donasi') == 'Infaq')>Infaq</option>
                                <option value="Sedekah" @selected(old('kategori_donasi') == 'Sedekah')>Sedekah</option>
                                <option value="Pembangunan" @selected(old('kategori_donasi') == 'Pembangunan')>Pembangunan Masjid</option>
                                <option value="Operasional" @selected(old('kategori_donasi') == 'Operasional')>Operasional Masjid</option>
                                <option value="Kegiatan" @selected(old('kategori_donasi') == 'Kegiatan')>Kegiatan Masjid</option>
                                <option value="Lainnya" @selected(old('kategori_donasi') == 'Lainnya')>Lainnya</option>
                            </select>
                            @error('kategori_donasi')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group">
                            <label for="jumlah">
                                Jumlah Donasi (Rp) <span>*</span>
                            </label>
                            <input
                                type="number"
                                id="jumlah"
                                name="jumlah"
                                value="{{ old('jumlah') }}"
                                placeholder="Contoh: 50000"
                                min="1000"
                                step="any"
                                required
                            >
                            @error('jumlah')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group">
                            <label for="metode_pembayaran">
                                Metode Pembayaran <span>*</span>
                            </label>
                            <select id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">Pilih metode pembayaran</option>
                                <option value="transfer" @selected(old('metode_pembayaran') == 'transfer')>Transfer Bank</option>
                                <option value="qris" @selected(old('metode_pembayaran') == 'qris')>QRIS</option>
                            </select>
                            @error('metode_pembayaran')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group">
                            <label for="tanggal_pembayaran">
                                Tanggal Pembayaran <span>*</span>
                            </label>
                            <input
                                type="date"
                                id="tanggal_pembayaran"
                                name="tanggal_pembayaran"
                                value="{{ old('tanggal_pembayaran') }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >
                            @error('tanggal_pembayaran')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group donasi-form-full">
                            <label for="bukti_transfer">
                                Bukti Pembayaran <span>*</span>
                            </label>
                            <input
                                type="file"
                                id="bukti_transfer"
                                name="bukti_transfer"
                                accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                required
                            >
                            <small class="donasi-input-hint">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                            @error('bukti_transfer')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="donasi-form-group donasi-form-full">
                            <label for="pesan">Pesan / Doa (Opsional)</label>
                            <textarea
                                id="pesan"
                                name="pesan"
                                rows="4"
                                maxlength="1000"
                                placeholder="Tuliskan pesan atau doa jika ada..."
                            >{{ old('pesan') }}</textarea>
                            @error('pesan')
                                <small class="donasi-field-error">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>

                    <div class="donasi-form-submit">
                        <p>
                            <i class="fas fa-shield-alt"></i>
                            Data dan bukti pembayaran akan diperiksa oleh Bendahara masjid.
                        </p>

                        <button type="submit">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Donasi
                        </button>
                    </div>

                </form>
            </div>
        </div>

        {{-- TOMBOL KEMBALI --}}
        <div class="donasi-back-wrapper">
            <a href="{{ url('/#pusat-informasi') }}" class="donasi-back">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Pusat Informasi
            </a>
        </div>

    </div>
</section>

@endsection