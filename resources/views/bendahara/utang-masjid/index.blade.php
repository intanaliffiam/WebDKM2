
@extends('layouts.bendahara')

@section('title', 'Utang Masjid')

@section('content')
<div class="dashboard-container utang-masjid-page">

    {{-- HEADER --}}
    <div class="page-header utang-page-header">
        <div>
            <h1>Utang Masjid</h1>
            <p>Kelola kewajiban dan pembayaran utang Masjid Al-Mujahidin.</p>
        </div>

        <button type="button" class="utang-primary-button"
            onclick="bukaModal('modalTambahUtang')">
            <i class="fa-solid fa-plus"></i>
            Tambah Utang
        </button>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="utang-alert utang-alert-success">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="utang-alert utang-alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="stats-grid utang-stats-grid">

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Utang</p>
                <h3>Rp {{ number_format($totalUtang, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </div>
            <div class="stat-card-info">
                <p>Total Sudah Dibayar</p>
                <h3>Rp {{ number_format($totalDibayar, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="stat-card-info">
                <p>Sisa Utang</p>
                <h3>Rp {{ number_format($sisaUtang, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-card-icon">
                <i class="fa-solid fa-users"></i>
            </div>
            <div class="stat-card-info">
                <p>Pemberi Utang Aktif</p>
                <h3>{{ number_format($jumlahPemberiUtang, 0, ',', '.') }} Orang</h3>
            </div>
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="utang-info-card">
        <div class="utang-info-icon">
            <i class="fa-solid fa-circle-info"></i>
        </div>
        <div>
            <h3>Informasi Utang Masjid</h3>
            <p>
                Utang Masjid merupakan kewajiban keuangan masjid kepada pihak
                luar yang harus dibayarkan kembali. Sisa utang dihitung dari
                total utang dikurangi jumlah pembayaran yang telah dilakukan.
            </p>
        </div>
    </div>

    {{-- DAFTAR UTANG --}}
    <div class="utang-list-section">

        <div class="utang-list-header">
            <div>
                <h2>Daftar Utang Masjid</h2>
                <p>Seluruh catatan kewajiban keuangan masjid.</p>
            </div>

            <span class="utang-data-count">{{ $utang->total() }} Data</span>
        </div>

        @forelse($utang as $item)
            <article class="utang-card">

                <div class="utang-card-top">
                    <div class="utang-card-identity">
                        <div class="utang-card-icon">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>

                        <div>
                            <span class="utang-code">{{ $item->kode_utang }}</span>
                            <h3>{{ $item->nama_pemberi_utang }}</h3>
                            <p>{{ $item->kategori }}</p>
                        </div>
                    </div>

                    @if($item->status == 'lunas')
                        <span class="utang-status status-success">Lunas</span>
                    @elseif($item->status == 'sebagian')
                        <span class="utang-status status-warning">Sebagian</span>
                    @else
                        <span class="utang-status status-danger">Belum Lunas</span>
                    @endif
                </div>

                <div class="utang-card-details">
                    <div class="utang-detail-item">
                        <span>Tanggal Utang</span>
                        <strong>{{ \Carbon\Carbon::parse($item->tanggal_utang)->format('d/m/Y') }}</strong>
                    </div>

                    <div class="utang-detail-item">
                        <span>Jatuh Tempo</span>
                        <strong>
                            {{ $item->tanggal_jatuh_tempo
                                ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d/m/Y')
                                : 'Belum ditentukan' }}
                        </strong>
                    </div>

                    <div class="utang-detail-item">
                        <span>Total Utang</span>
                        <strong>Rp {{ number_format($item->jumlah_utang, 0, ',', '.') }}</strong>
                    </div>

                    <div class="utang-detail-item">
                        <span>Sudah Dibayar</span>
                        <strong>Rp {{ number_format($item->jumlah_dibayar, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <div class="utang-card-balance">
                    <div>
                        <span>Sisa Utang</span>
                        <h3>Rp {{ number_format($item->sisa_utang_hitung, 0, ',', '.') }}</h3>
                    </div>

                    @if($item->jumlah_utang > 0)
                        <div class="utang-progress">
                            <div class="utang-progress-bar"
                                style="width: {{ min(100, ($item->jumlah_dibayar / $item->jumlah_utang) * 100) }}%">
                            </div>
                        </div>
                        <small>
                            {{ number_format(min(100, ($item->jumlah_dibayar / $item->jumlah_utang) * 100), 1) }}% telah dibayar
                        </small>
                    @endif
                </div>

                @if($item->keterangan)
                    <div class="utang-card-note">
                        <i class="fa-solid fa-note-sticky"></i>
                        {{ $item->keterangan }}
                    </div>
                @endif

                <div class="utang-card-actions">

                    @if($item->sisa_utang_hitung > 0)
                        <button type="button" class="utang-action-button bayar"
                            onclick="bukaModalBayar(
                                '{{ route('bendahara.utang-masjid.pembayaran', $item->id) }}',
                                '{{ $item->sisa_utang_hitung }}',
                                '{{ $item->nama_pemberi_utang }}'
                            )">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            Catat Pembayaran
                        </button>
                    @endif

                    <button type="button" class="utang-action-button edit"
                        onclick="bukaModalEdit(this)"
                        data-url="{{ route('bendahara.utang-masjid.update', $item->id) }}"
                        data-nama="{{ $item->nama_pemberi_utang }}"
                        data-telepon="{{ $item->nomor_telepon }}"
                        data-kategori="{{ $item->kategori }}"
                        data-jumlah="{{ $item->jumlah_utang }}"
                        data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal_utang)->format('Y-m-d') }}"
                        data-jatuh-tempo="{{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('Y-m-d') : '' }}"
                        data-keterangan="{{ $item->keterangan }}">
                        <i class="fa-solid fa-pen"></i>
                        Edit
                    </button>

                    <form action="{{ route('bendahara.utang-masjid.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus catatan utang ini?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="utang-action-button hapus">
                            <i class="fa-solid fa-trash"></i>
                            Hapus
                        </button>
                    </form>

                </div>

            </article>
        @empty
            <div class="utang-empty-state">
                <i class="fa-solid fa-folder-open"></i>
                <h3>Belum Ada Data Utang</h3>
                <p>Silakan tambahkan catatan utang masjid melalui tombol Tambah Utang.</p>
            </div>
        @endforelse

        <div class="utang-pagination">
            {{ $utang->links() }}
        </div>

    </div>
</div>


{{-- =========================================
     MODAL TAMBAH UTANG
========================================= --}}
<div class="utang-modal" id="modalTambahUtang">
    <div class="utang-modal-backdrop" onclick="tutupModal('modalTambahUtang')"></div>

    <div class="utang-modal-content">
        <div class="utang-modal-header">
            <div>
                <h2>Tambah Utang Masjid</h2>
                <p>Masukkan informasi kewajiban keuangan masjid.</p>
            </div>
            <button type="button" class="utang-modal-close"
                onclick="tutupModal('modalTambahUtang')">&times;</button>
        </div>

        <form action="{{ route('bendahara.utang-masjid.store') }}" method="POST">
            @csrf

            <div class="utang-modal-body">
                <div class="utang-input-grid">

                    <div class="utang-input-group">
                        <label>Nama Pemberi Utang *</label>
                        <input type="text" name="nama_pemberi_utang"
                            value="{{ old('nama_pemberi_utang') }}" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon"
                            value="{{ old('nomor_telepon') }}">
                    </div>

                    <div class="utang-input-group">
                        <label>Kategori Utang *</label>
                        <input type="text" name="kategori"
                            placeholder="Contoh: Material bangunan"
                            value="{{ old('kategori') }}" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Jumlah Utang *</label>
                        <input type="number" name="jumlah_utang"
                            min="1" step="0.01"
                            value="{{ old('jumlah_utang') }}" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Tanggal Utang *</label>
                        <input type="date" name="tanggal_utang"
                            value="{{ old('tanggal_utang', now()->format('Y-m-d')) }}" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Tanggal Jatuh Tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo"
                            value="{{ old('tanggal_jatuh_tempo') }}">
                    </div>

                    <div class="utang-input-group full">
                        <label>Keterangan</label>
                        <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>
                    </div>

                </div>
            </div>

            <div class="utang-modal-footer">
                <button type="button" class="utang-secondary-button"
                    onclick="tutupModal('modalTambahUtang')">Batal</button>
                <button type="submit" class="utang-primary-button">
                    <i class="fa-solid fa-save"></i> Simpan Utang
                </button>
            </div>
        </form>
    </div>
</div>


{{-- =========================================
     MODAL EDIT UTANG
========================================= --}}
<div class="utang-modal" id="modalEditUtang">
    <div class="utang-modal-backdrop" onclick="tutupModal('modalEditUtang')"></div>

    <div class="utang-modal-content">
        <div class="utang-modal-header">
            <div>
                <h2>Edit Data Utang</h2>
                <p>Perbarui informasi catatan utang masjid.</p>
            </div>
            <button type="button" class="utang-modal-close"
                onclick="tutupModal('modalEditUtang')">&times;</button>
        </div>

        <form id="formEditUtang" method="POST">
            @csrf
            @method('PUT')

            <div class="utang-modal-body">
                <div class="utang-input-grid">

                    <div class="utang-input-group">
                        <label>Nama Pemberi Utang *</label>
                        <input type="text" name="nama_pemberi_utang" id="editNama" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Nomor Telepon</label>
                        <input type="text" name="nomor_telepon" id="editTelepon">
                    </div>

                    <div class="utang-input-group">
                        <label>Kategori *</label>
                        <input type="text" name="kategori" id="editKategori" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Jumlah Utang *</label>
                        <input type="number" name="jumlah_utang" id="editJumlah"
                            min="1" step="0.01" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Tanggal Utang *</label>
                        <input type="date" name="tanggal_utang" id="editTanggal" required>
                    </div>

                    <div class="utang-input-group">
                        <label>Tanggal Jatuh Tempo</label>
                        <input type="date" name="tanggal_jatuh_tempo" id="editJatuhTempo">
                    </div>

                    <div class="utang-input-group full">
                        <label>Keterangan</label>
                        <textarea name="keterangan" id="editKeterangan" rows="3"></textarea>
                    </div>

                </div>
            </div>

            <div class="utang-modal-footer">
                <button type="button" class="utang-secondary-button"
                    onclick="tutupModal('modalEditUtang')">Batal</button>
                <button type="submit" class="utang-primary-button">
                    <i class="fa-solid fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>


{{-- =========================================
     MODAL PEMBAYARAN
========================================= --}}
<div class="utang-modal" id="modalBayarUtang">
    <div class="utang-modal-backdrop" onclick="tutupModal('modalBayarUtang')"></div>

    <div class="utang-modal-content utang-modal-small">
        <div class="utang-modal-header">
            <div>
                <h2>Catat Pembayaran</h2>
                <p id="bayarNamaPemberi">Pembayaran utang masjid.</p>
            </div>
            <button type="button" class="utang-modal-close"
                onclick="tutupModal('modalBayarUtang')">&times;</button>
        </div>

        <form id="formBayarUtang" method="POST">
            @csrf

            <div class="utang-modal-body">
                <div class="utang-sisa-info">
                    <span>Sisa utang saat ini</span>
                    <strong id="bayarSisaUtang">Rp 0</strong>
                </div>

                <div class="utang-input-group">
                    <label>Jumlah Pembayaran *</label>
                    <input type="number" name="jumlah_bayar" id="bayarJumlah"
                        min="1" step="0.01" required>
                </div>
            </div>

            <div class="utang-modal-footer">
                <button type="button" class="utang-secondary-button"
                    onclick="tutupModal('modalBayarUtang')">Batal</button>
                <button type="submit" class="utang-primary-button">
                    <i class="fa-solid fa-check"></i> Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>


{{-- =========================================
     JAVASCRIPT MODAL
========================================= --}}
<script>
    function bukaModal(id) {
        document.getElementById(id).classList.add('active');
        document.body.classList.add('utang-modal-open');
    }

    function tutupModal(id) {
        document.getElementById(id).classList.remove('active');
        document.body.classList.remove('utang-modal-open');
    }

    function bukaModalEdit(button) {
        const data = button.dataset;

        document.getElementById('formEditUtang').action = data.url;
        document.getElementById('editNama').value = data.nama || '';
        document.getElementById('editTelepon').value = data.telepon || '';
        document.getElementById('editKategori').value = data.kategori || '';
        document.getElementById('editJumlah').value = data.jumlah || '';
        document.getElementById('editTanggal').value = data.tanggal || '';
        document.getElementById('editJatuhTempo').value = data.jatuhTempo || '';
        document.getElementById('editKeterangan').value = data.keterangan || '';

        bukaModal('modalEditUtang');
    }

    function bukaModalBayar(url, sisa, nama) {
        const angkaSisa = Number(sisa);

        document.getElementById('formBayarUtang').action = url;
        document.getElementById('bayarJumlah').value = '';
        document.getElementById('bayarJumlah').max = angkaSisa;
        document.getElementById('bayarSisaUtang').textContent =
            'Rp ' + angkaSisa.toLocaleString('id-ID');

        document.getElementById('bayarNamaPemberi').textContent =
            'Pemberi utang: ' + nama;

        bukaModal('modalBayarUtang');
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.utang-modal.active').forEach(function(modal) {
                modal.classList.remove('active');
            });

            document.body.classList.remove('utang-modal-open');
        }
    });
</script>

@endsection
