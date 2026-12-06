
@extends('layouts.ketua')

@section('title', 'Persetujuan Peminjaman')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/ketua.css') }}">
@endpush

@section('content')

<div class="ketua-dashboard">

    {{-- HEADER --}}
    <div class="ketua-page-header">
        <div>
            <span class="ketua-eyebrow">PENGELOLAAN KEUANGAN</span>
            <h1>Persetujuan Peminjaman</h1>
            <p>
                Tinjau dan berikan keputusan atas pengajuan
                peminjaman dana Masjid Al-Mujahidin.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="ketua-stats-grid approval-stats">

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-orange">
                    <i class="fas fa-clock"></i>
                </div>
                <span class="ketua-stat-label">Menunggu Persetujuan</span>
            </div>

            <h2>{{ number_format($jumlahMenunggu, 0, ',', '.') }}</h2>
            <p>Pengajuan yang perlu ditinjau</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-green">
                    <i class="fas fa-check-circle"></i>
                </div>
                <span class="ketua-stat-label">Disetujui</span>
            </div>

            <h2>{{ number_format($jumlahDisetujui, 0, ',', '.') }}</h2>
            <p>Pengajuan yang telah disetujui</p>
        </div>

        <div class="ketua-stat-card">
            <div class="ketua-stat-top">
                <div class="ketua-stat-icon icon-red">
                    <i class="fas fa-times-circle"></i>
                </div>
                <span class="ketua-stat-label">Ditolak</span>
            </div>

            <h2>{{ number_format($jumlahDitolak, 0, ',', '.') }}</h2>
            <p>Pengajuan yang telah ditolak</p>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="ketua-alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="ketua-alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="ketua-alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Periksa kembali data:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- DAFTAR PENGAJUAN --}}
    <div class="ketua-content-card">

        <div class="ketua-card-header">
            <div>
                <h3>Daftar Pengajuan Peminjaman</h3>
                <p>
                    Periksa informasi peminjam dan tentukan keputusan
                    atas setiap pengajuan.
                </p>
            </div>

            <span class="ketua-data-count">
                {{ $peminjaman->total() }} Data
            </span>
        </div>

        {{-- INFORMASI --}}
        <div class="approval-info">
            <div class="approval-info-icon">
                <i class="fas fa-info-circle"></i>
            </div>

            <div>
                <strong>Informasi Persetujuan</strong>
                <p>
                    Setiap pengajuan perlu ditinjau sebelum diberikan
                    keputusan. Pengajuan yang disetujui dapat dilanjutkan
                    ke proses pencairan oleh Bendahara.
                </p>
            </div>
        </div>

        {{-- FILTER --}}
        <form action="{{ route('ketua.peminjaman.index') }}"
              method="GET"
              class="ketua-filter-form">

            <div class="ketua-search-box">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    name="cari"
                    placeholder="Cari kode atau nama peminjam..."
                    value="{{ request('cari') }}"
                >
            </div>

            <select name="status" class="ketua-filter-select">
                <option value="">Semua Status</option>

                <option value="menunggu"
                    {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>

                <option value="disetujui"
                    {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                    Disetujui
                </option>

                <option value="ditolak"
                    {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>

                <option value="belum_lunas"
                    {{ request('status') == 'belum_lunas' ? 'selected' : '' }}>
                    Belum Lunas
                </option>

                <option value="lunas"
                    {{ request('status') == 'lunas' ? 'selected' : '' }}>
                    Lunas
                </option>
            </select>

            <button type="submit" class="ketua-btn-primary">
                <i class="fas fa-filter"></i>
                Terapkan
            </button>

            <a href="{{ route('ketua.peminjaman.index') }}"
               class="ketua-btn-reset">
                <i class="fas fa-undo"></i>
                Reset
            </a>

        </form>

        {{-- TABEL --}}
        <div class="ketua-table-responsive">

            <table class="ketua-table approval-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Pengajuan</th>
                        <th>Nama Peminjam</th>
                        <th>Jumlah Pinjaman</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($peminjaman as $item)

                        <tr>
                            <td>
                                {{ $peminjaman->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="ketua-kode">
                                    {{ $item->kode_peminjaman }}
                                </span>
                            </td>

                            <td>
                                <strong class="ketua-nama">
                                    {{ $item->nama_peminjam }}
                                </strong>
                            </td>

                            <td>
                                <strong class="ketua-nominal">
                                    Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                            </td>

                            <td>
                                @if($item->status == 'menunggu')
                                    <span class="ketua-status status-menunggu">
                                        <i class="fas fa-clock"></i>
                                        Menunggu
                                    </span>

                                @elseif($item->status == 'disetujui')
                                    <span class="ketua-status status-disetujui">
                                        <i class="fas fa-check-circle"></i>
                                        Disetujui
                                    </span>

                                @elseif($item->status == 'ditolak')
                                    <span class="ketua-status status-ditolak">
                                        <i class="fas fa-times-circle"></i>
                                        Ditolak
                                    </span>

                                @elseif($item->status == 'belum_lunas')
                                    <span class="ketua-status status-belum-lunas">
                                        <i class="fas fa-hourglass-half"></i>
                                        Belum Lunas
                                    </span>

                                @elseif($item->status == 'lunas')
                                    <span class="ketua-status status-lunas">
                                        <i class="fas fa-check-circle"></i>
                                        Lunas
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="approval-action-group">

                                    <a href="{{ route('ketua.peminjaman.show', $item->id) }}"
                                       class="ketua-btn-detail">
                                        <i class="fas fa-eye"></i>
                                        Detail
                                    </a>

                                    @if($item->status == 'menunggu')

                                        <button
                                            type="button"
                                            class="approval-btn-approve"
                                            data-action="{{ route('ketua.peminjaman.setujui', $item->id) }}"
                                            data-name="{{ $item->nama_peminjam }}"
                                            onclick="bukaModalKeputusan(this, 'setujui')">
                                            <i class="fas fa-check"></i>
                                            Setujui
                                        </button>

                                        <button
                                            type="button"
                                            class="approval-btn-reject"
                                            data-action="{{ route('ketua.peminjaman.tolak', $item->id) }}"
                                            data-name="{{ $item->nama_peminjam }}"
                                            onclick="bukaModalKeputusan(this, 'tolak')">
                                            <i class="fas fa-times"></i>
                                            Tolak
                                        </button>

                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7">
                                <div class="ketua-empty-state">
                                    <div class="ketua-empty-icon">
                                        <i class="fas fa-folder-open"></i>
                                    </div>

                                    <h4>
                                        @if(request()->filled('cari') || request()->filled('status'))
                                            Data Pengajuan Tidak Ditemukan
                                        @else
                                            Belum Ada Pengajuan Peminjaman
                                        @endif
                                    </h4>

                                    <p>
                                        @if(request()->filled('cari') || request()->filled('status'))
                                            Tidak ada pengajuan yang sesuai dengan pencarian atau filter.
                                        @else
                                            Pengajuan dari Bendahara akan ditampilkan di halaman ini.
                                        @endif
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($peminjaman->hasPages())
            <div class="pagination-wrapper">
                {{ $peminjaman->links() }}
            </div>
        @endif

        <div class="ketua-card-footer">
            <span>
                <i class="fas fa-info-circle"></i>
                Pengajuan yang telah diputuskan tidak dapat diproses ulang.
            </span>
        </div>

    </div>

</div>

{{-- MODAL KEPUTUSAN --}}
<div class="approval-modal" id="modalKeputusan">

    <div class="approval-modal-content">

        <div class="approval-modal-header">
            <div>
                <h3 id="judulModalKeputusan">Persetujuan Peminjaman</h3>
                <p id="deskripsiModalKeputusan">
                    Periksa kembali keputusan sebelum menyimpan.
                </p>
            </div>

            <button type="button"
                    class="approval-modal-close"
                    onclick="tutupModalKeputusan()">
                &times;
            </button>
        </div>

        <form id="formKeputusan" method="POST">

            @csrf
            @method('PATCH')

            <div class="approval-modal-body">

                <div class="approval-selected-name">
                    <span>Nama Peminjam</span>
                    <strong id="namaPeminjamModal">-</strong>
                </div>

                <label for="catatan_keputusan" id="labelCatatan">
                    Catatan Keputusan
                </label>

                <textarea
                    name="catatan_keputusan"
                    id="catatan_keputusan"
                    rows="4"
                    placeholder="Tambahkan catatan keputusan..."
                ></textarea>

                <small id="catatanHint">
                    Catatan bersifat opsional.
                </small>

            </div>

            <div class="approval-modal-footer">

                <button type="button"
                        class="ketua-btn-reset"
                        onclick="tutupModalKeputusan()">
                    Batal
                </button>

                <button type="submit"
                        id="tombolSimpanKeputusan"
                        class="approval-btn-approve">
                    Simpan Keputusan
                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
function bukaModalKeputusan(button, jenis) {
    const modal = document.getElementById('modalKeputusan');
    const form = document.getElementById('formKeputusan');
    const nama = button.dataset.name;
    const action = button.dataset.action;

    const judul = document.getElementById('judulModalKeputusan');
    const deskripsi = document.getElementById('deskripsiModalKeputusan');
    const namaPeminjam = document.getElementById('namaPeminjamModal');
    const catatan = document.getElementById('catatan_keputusan');
    const hint = document.getElementById('catatanHint');
    const tombol = document.getElementById('tombolSimpanKeputusan');
    const label = document.getElementById('labelCatatan');

    form.action = action;
    form.reset();

    namaPeminjam.textContent = nama;

    if (jenis === 'setujui') {
        judul.textContent = 'Setujui Pengajuan';
        deskripsi.textContent = 'Pastikan data pengajuan sudah diperiksa sebelum disetujui.';

        label.textContent = 'Catatan Keputusan';
        catatan.required = false;
        catatan.placeholder = 'Tambahkan catatan jika diperlukan...';
        hint.textContent = 'Catatan bersifat opsional.';

        tombol.innerHTML = '<i class="fas fa-check"></i> Ya, Setujui';
        tombol.className = 'approval-btn-approve';

    } else {
        judul.textContent = 'Tolak Pengajuan';
        deskripsi.textContent = 'Berikan alasan yang jelas untuk penolakan pengajuan.';

        label.textContent = 'Alasan Penolakan *';
        catatan.required = true;
        catatan.placeholder = 'Tuliskan alasan penolakan...';
        hint.textContent = 'Alasan penolakan wajib diisi.';

        tombol.innerHTML = '<i class="fas fa-times"></i> Ya, Tolak';
        tombol.className = 'approval-btn-reject';
    }

    modal.classList.add('show');
}

function tutupModalKeputusan() {
    document.getElementById('modalKeputusan').classList.remove('show');
}

document.getElementById('modalKeputusan').addEventListener('click', function(event) {
    if (event.target === this) {
        tutupModalKeputusan();
    }
});
</script>
@endpush
