
@extends('layouts.bendahara')

@section('title', 'Detail Donasi')

@section('content')
<div class="dashboard-container detail-donasi-page">

    <div class="page-header">
        <div>
            <h1>Detail Donasi</h1>
            <p>Informasi lengkap donasi Masjid Al-Mujahidin.</p>
        </div>

        <a href="{{ route('bendahara.validasi-donasi.index') }}"
           class="btn-reset">
            <i class="fa-solid fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="content-card">

        <div class="detail-header">
            <div>
                <h2>Informasi Donatur</h2>
                <p>Rincian data donasi yang diterima.</p>
            </div>

            @if($donasi->status == 'menunggu')
                <span class="donasi-status menunggu">Menunggu</span>
            @elseif($donasi->status == 'terverifikasi')
                <span class="donasi-status terverifikasi">Terverifikasi</span>
            @else
                <span class="donasi-status ditolak">Ditolak</span>
            @endif
        </div>

        <div class="detail-grid">

            <div class="detail-item">
                <label>Nama Donatur</label>
                <strong>{{ $donasi->nama_donatur }}</strong>
            </div>

            <div class="detail-item">
                <label>Nomor Telepon</label>
                <strong>{{ $donasi->nomor_telepon ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <label>Email</label>
                <strong>{{ $donasi->email ?: '-' }}</strong>
            </div>

            <div class="detail-item">
                <label>Kategori Donasi</label>
                <strong>{{ $donasi->kategori_donasi }}</strong>
            </div>

            <div class="detail-item">
                <label>Jumlah Donasi</label>
                <strong class="nominal">
                    Rp {{ number_format($donasi->jumlah, 0, ',', '.') }}
                </strong>
            </div>

            <div class="detail-item">
                <label>Metode Pembayaran</label>
                <strong>{{ $donasi->metode_pembayaran }}</strong>
            </div>

            <div class="detail-item">
                <label>Tanggal Donasi</label>
                <strong>{{ $donasi->created_at?->format('d F Y, H:i') ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <label>Tanggal Validasi</label>
                <strong>
                    {{ $donasi->tanggal_validasi?->format('d F Y, H:i') ?? '-' }}
                </strong>
            </div>

            <div class="detail-item full">
                <label>Pesan dari Donatur</label>
                <p>{{ $donasi->pesan ?: 'Tidak ada pesan.' }}</p>
            </div>

            <div class="detail-item full">
                <label>Catatan Validasi</label>
                <p>{{ $donasi->catatan_validasi ?: 'Belum ada catatan validasi.' }}</p>
            </div>

            <div class="detail-item full">
                <label>Petugas yang Memvalidasi</label>
                <strong>{{ $donasi->validator?->name ?? '-' }}</strong>
            </div>

            <div class="detail-item full">
                <label>Bukti Transfer</label>

                @if($donasi->bukti_transfer)
                    <div class="proof-container">
                        <a href="{{ asset('storage/'.$donasi->bukti_transfer) }}"
                           target="_blank">
                            <img
                                src="{{ asset('storage/'.$donasi->bukti_transfer) }}"
                                alt="Bukti Transfer Donasi"
                            >
                        </a>

                        <a href="{{ asset('storage/'.$donasi->bukti_transfer) }}"
                           target="_blank"
                           class="proof-link">
                            <i class="fa-solid fa-up-right-from-square"></i>
                            Lihat Bukti Ukuran Penuh
                        </a>
                    </div>
                @else
                    <p>Tidak ada bukti transfer.</p>
                @endif
            </div>

        </div>

        @if($donasi->status == 'menunggu')
            <div class="detail-actions">
                <button
                    type="button"
                    class="donasi-btn-process"
                    onclick="bukaModalDonasi({{ $donasi->id }}, @js($donasi->nama_donatur))">
                    <i class="fa-solid fa-clipboard-check"></i>
                    Proses Validasi
                </button>
            </div>
        @endif

    </div>
</div>

{{-- MODAL VALIDASI --}}
@if($donasi->status == 'menunggu')
<div class="donasi-modal" id="modalDonasi">
    <div class="donasi-modal-content">

        <div class="donasi-modal-header">
            <div>
                <h3>Validasi Donasi</h3>
                <p id="namaDonaturModal">Periksa data donasi sebelum memproses.</p>
            </div>

            <button type="button"
                    class="donasi-modal-close"
                    onclick="tutupModalDonasi()">
                &times;
            </button>
        </div>

        <form
            action="{{ route('bendahara.validasi-donasi.validasi', $donasi->id) }}"
            method="POST">

            @csrf
            @method('PATCH')

            <div class="donasi-modal-body">

                <label>Keputusan Validasi</label>
                <select name="status" required>
                    <option value="">Pilih keputusan</option>
                    <option value="terverifikasi">Verifikasi Donasi</option>
                    <option value="ditolak">Tolak Donasi</option>
                </select>

                <label>Catatan Validasi</label>
                <textarea name="catatan_validasi"
                          rows="4"
                          placeholder="Tambahkan catatan jika diperlukan..."></textarea>

            </div>

            <div class="donasi-modal-footer">
                <button type="button"
                        class="donasi-btn-cancel"
                        onclick="tutupModalDonasi()">
                    Batal
                </button>

                <button type="submit" class="donasi-btn-save">
                    Simpan Keputusan
                </button>
            </div>
        </form>

    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    window.bukaModalDonasi = function() {
        const modal = document.getElementById('modalDonasi');

        if (modal) {
            modal.classList.add('show');
        }
    };

    window.tutupModalDonasi = function() {
        const modal = document.getElementById('modalDonasi');

        if (modal) {
            modal.classList.remove('show');
        }
    };

    const modal = document.getElementById('modalDonasi');

    if (modal) {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                window.tutupModalDonasi();
            }
        });
    }

});
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/bendahara/detail.css') }}">
@endpush
