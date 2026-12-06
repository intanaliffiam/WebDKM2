
@extends('layouts.admin')

@section('title', 'Jadwal Salat')
@section('page-title', 'Jadwal Salat')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/jadwal-salat.css') }}?v=3">
@endpush

@section('content')

<div class="dashboard-container prayer-page">

    {{-- HEADING --}}
    <section class="prayer-heading">

        <div>
            <span class="prayer-eyebrow">
                <i class="fa-solid fa-moon"></i>
                PUSAT INFORMASI MASJID
            </span>

            <h1>Pengaturan Jadwal Salat</h1>

            <p>
                Kelola lokasi dan pengaturan perhitungan jadwal salat
                Masjid Al-Mujahidin.
            </p>
        </div>

        <div class="prayer-heading-icon">
            <i class="fa-solid fa-mosque"></i>
        </div>

    </section>

    {{-- STATUS --}}
    <section class="prayer-status-card">

        <div class="status-left">

            <div class="status-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div>
                <strong>Pengaturan Jadwal Salat</strong>
                <p>Konfigurasi jadwal salat masjid.</p>
            </div>

        </div>

        <span class="status-badge">
            <i class="fa-solid fa-circle"></i>
            Konfigurasi awal
        </span>

    </section>

    {{-- LOKASI MASJID --}}
    <section class="prayer-card">

        <div class="prayer-card-heading">

            <div class="prayer-card-icon green">
                <i class="fa-solid fa-location-dot"></i>
            </div>

            <div>
                <h2>Lokasi Masjid</h2>
                <p>Lokasi digunakan sebagai dasar perhitungan waktu salat.</p>
            </div>

        </div>

        <div class="prayer-form-grid">

            <div class="prayer-field full">
                <label>Nama Masjid</label>

                <input
                    type="text"
                    value="{{ $pengaturan->nama_masjid }}"
                    readonly
                >
            </div>

            <div class="prayer-field">
                <label>Latitude</label>

                <input
                    type="text"
                    value="{{ $pengaturan->latitude }}"
                    readonly
                >
            </div>

            <div class="prayer-field">
                <label>Longitude</label>

                <input
                    type="text"
                    value="{{ $pengaturan->longitude }}"
                    readonly
                >
            </div>

            <div class="prayer-field">
                <label>Zona Waktu</label>

                <input
                    type="text"
                    value="{{ $pengaturan->zona_waktu }} (WIB)"
                    readonly
                >
            </div>

            <div class="prayer-field">
                <label>Metode Perhitungan</label>

                <input
                    type="text"
                    value="Aladhan - Method {{ $pengaturan->metode_perhitungan }}"
                    readonly
                >
            </div>

        </div>

        <div class="prayer-info-note">
            <i class="fa-solid fa-circle-info"></i>

            <span>
                Lokasi masjid digunakan untuk menghitung jadwal salat
                secara otomatis berdasarkan koordinat Masjid Al-Mujahidin.
            </span>
        </div>

    </section>

    {{-- JADWAL SALAT OTOMATIS --}}
    <section class="prayer-card">

        <div class="prayer-card-heading">

            <div class="prayer-card-icon gold">
                <i class="fa-solid fa-clock"></i>
            </div>

            <div>
                <h2>Jadwal Salat Hari Ini</h2>

                <p>
                    Waktu salat otomatis berdasarkan lokasi Masjid Al-Mujahidin.
                </p>
            </div>

        </div>

        @if(!empty($errorApi))

            <div class="prayer-info-note">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errorApi }}</span>
            </div>

        @elseif(!empty($jadwal))

            {{-- JAM DIGITAL --}}
            <div class="prayer-live-clock">

                <span class="live-label">
                    <i class="fa-solid fa-circle"></i>
                    WAKTU SEKARANG
                </span>

                <h2 id="liveClock">00:00:00</h2>

                <p id="liveDate">
                    Memuat tanggal...
                </p>

            </div>

            {{-- HITUNG MUNDUR --}}
            <div class="prayer-countdown">

                <span>MENUJU WAKTU SALAT BERIKUTNYA</span>

                <h3 id="nextPrayerName">
                    Memuat...
                </h3>

                <div id="prayerCountdown">
                    00:00:00
                </div>

                <p id="nextPrayerTime">
                    --:--
                </p>

            </div>

            {{-- DAFTAR WAKTU SALAT --}}
            <div class="prayer-preview-grid">

                @foreach([
                    'Subuh' => 'fa-cloud-moon',
                    'Zuhur' => 'fa-sun',
                    'Asar' => 'fa-cloud-sun',
                    'Magrib' => 'fa-sun',
                    'Isya' => 'fa-moon'
                ] as $nama => $ikon)

                    <div
                        class="prayer-time-item"
                        data-prayer="{{ $nama }}"
                        data-time="{{ substr($jadwal[$nama] ?? '', 0, 5) }}"
                    >

                        <div class="time-icon">
                            <i class="fa-solid {{ $ikon }}"></i>
                        </div>

                        <span>{{ $nama }}</span>

                        <strong>
                            {{ substr($jadwal[$nama] ?? '--:--', 0, 5) }}
                        </strong>

                        <small class="prayer-status"></small>

                    </div>

                @endforeach

            </div>

            <div class="prayer-preview-note">
                <i class="fa-solid fa-circle-check"></i>
                Jadwal diperoleh otomatis dari Aladhan API.
            </div>

        @else

            <div class="prayer-info-note">
                <i class="fa-solid fa-circle-exclamation"></i>
                Jadwal salat belum tersedia.
            </div>

        @endif

    </section>

    {{-- INFORMASI SISTEM --}}
    <section class="prayer-card">

        <div class="prayer-card-heading">

            <div class="prayer-card-icon blue">
                <i class="fa-solid fa-gear"></i>
            </div>

            <div>
                <h2>Informasi Sistem</h2>
                <p>Ringkasan konfigurasi jadwal salat.</p>
            </div>

        </div>

        <div class="system-info-list">

            <div>
                <span>Sumber jadwal</span>
                <strong>Aladhan API</strong>
            </div>

            <div>
                <span>Zona waktu</span>
                <strong>WIB (UTC+7)</strong>
            </div>

            <div>
                <span>Frekuensi pembaruan</span>
                <strong>Harian</strong>
            </div>

            <div>
                <span>Pengelola pengaturan</span>
                <strong>Admin Konten</strong>
            </div>

        </div>

    </section>

</div>

@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jadwal-salat-live.js') }}?v=1"></script>
@endpush
