
@extends('layouts.bendahara')

@section('content')
<div class="dashboard-container validasi-donasi-page">

    {{-- HEADER --}}
    <div class="page-header">
        <div>
            <h1>Validasi Donasi</h1>
            <p>Periksa dan verifikasi donasi yang masuk ke Masjid Al-Mujahidin.</p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="donasi-alert success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="donasi-alert danger">
            <i class="fa-solid fa-circle-exclamation"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="donasi-alert danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Donasi Masuk</span>
                <h2>{{ number_format($totalDonasi, 0, ',', '.') }} Donasi</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Menunggu Validasi</span>
                <h2>{{ number_format($donasiMenunggu, 0, ',', '.') }} Donasi</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Terverifikasi</span>
                <h2>{{ number_format($donasiTerverifikasi, 0, ',', '.') }} Donasi</h2>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-info">
                <span>Total Dana Terverifikasi</span>
                <h2>Rp {{ number_format($totalDanaTerverifikasi, 0, ',', '.') }}</h2>
            </div>
        </div>

    </div>

    {{-- DAFTAR DONASI --}}
    <div class="panel">

        <div class="panel-header">
            <h3>Daftar Donasi Masuk</h3>

            <span class="donasi-count">
                {{ $donasi->total() }} Data
            </span>
        </div>

        {{-- FILTER --}}
        <form method="GET"
              action="{{ route('bendahara.validasi-donasi.index') }}"
              class="donasi-filter">

            <div class="donasi-filter-field">
                <label>Cari Donatur</label>
                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Nama, nomor telepon, kategori">
            </div>

            <div class="donasi-filter-field">
                <label>Status Donasi</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="menunggu" @selected(request('status') == 'menunggu')>
                        Menunggu
                    </option>
                    <option value="terverifikasi" @selected(request('status') == 'terverifikasi')>
                        Terverifikasi
                    </option>
                    <option value="ditolak" @selected(request('status') == 'ditolak')>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="donasi-filter-actions">
                <button type="submit" class="donasi-btn-filter">
                    <i class="fa-solid fa-filter"></i>
                    Terapkan
                </button>

                <a href="{{ route('bendahara.validasi-donasi.index') }}"
                   class="donasi-btn-reset">
                    Reset
                </a>
            </div>

        </form>

        {{-- TABEL --}}
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Donatur</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Jumlah Donasi</th>
                        <th>Metode</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($donasi as $item)
                        <tr>
                            <td>
                                {{ $loop->iteration + ($donasi->currentPage() - 1) * $donasi->perPage() }}
                            </td>

                            <td>
                                <strong>{{ $item->nama_donatur }}</strong>
                                <small class="donatur-contact">
                                    {{ $item->nomor_telepon ?: '-' }}
                                </small>
                            </td>

                            <td>{{ $item->kategori_donasi }}</td>

                            <td>
                                {{ $item->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>{{ $item->metode_pembayaran }}</td>

                            <td>
                                @if($item->bukti_transfer)
                                    <a href="{{ asset('storage/'.$item->bukti_transfer) }}"
                                       target="_blank"
                                       class="donasi-proof-link">
                                        <i class="fa-solid fa-image"></i>
                                        Lihat Bukti
                                    </a>
                                @else
                                    <span class="donasi-no-proof">Tidak ada</span>
                                @endif
                            </td>

                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="donasi-status menunggu">Menunggu</span>
                                @elseif($item->status == 'terverifikasi')
                                    <span class="donasi-status terverifikasi">Terverifikasi</span>
                                @else
                                    <span class="donasi-status ditolak">Ditolak</span>
                                @endif
                            </td>

                            
<td>
    <div class="donasi-action-group">

        {{-- TOMBOL DETAIL --}}
        <a href="{{ route('bendahara.validasi-donasi.show', $item->id) }}"
           class="donasi-btn-detail">
            <i class="fa-solid fa-eye"></i>
            Detail
        </a>

        {{-- TOMBOL PROSES --}}
        @if($item->status == 'menunggu')
            <button type="button"
                    class="donasi-btn-process"
                    onclick="bukaModalDonasi({{ $item->id }}, @js($item->nama_donatur))">
                <i class="fa-solid fa-clipboard-check"></i>
                Proses
            </button>
        @endif

    </div>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="donasi-empty">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Belum ada data donasi.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="donasi-pagination">
            {{ $donasi->links() }}
        </div>

    </div>
</div>

{{-- MODAL VALIDASI --}}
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

        <form id="formValidasiDonasi" method="POST">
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

@push('styles')
<link rel="stylesheet" href="{{ asset('css/validasi-donasi.css') }}">
@endpush

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    window.bukaModalDonasi = function(id, nama) {
        const modal = document.getElementById('modalDonasi');
        const form = document.getElementById('formValidasiDonasi');

        if (!modal || !form) {
            console.error('Modal validasi donasi tidak ditemukan.');
            return;
        }

        form.action = "{{ url('/bendahara/validasi-donasi') }}/" + id;

        document.getElementById('namaDonaturModal').textContent =
            'Donatur: ' + nama;

        modal.classList.add('show');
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

@section('scripts')
<script>
function bukaModalDonasi(id, nama) {
    const modal = document.getElementById('modalDonasi');
    const form = document.getElementById('formValidasiDonasi');

    form.action = "{{ url('/bendahara/validasi-donasi') }}/" + id;

    document.getElementById('namaDonaturModal').textContent =
        'Donatur: ' + nama;

    modal.classList.add('show');
}

function tutupModalDonasi() {
    document.getElementById('modalDonasi').classList.remove('show');
}

document.getElementById('modalDonasi').addEventListener('click', function(e) {
    if (e.target === this) {
        tutupModalDonasi();
    }
});
</script>
@endsection
