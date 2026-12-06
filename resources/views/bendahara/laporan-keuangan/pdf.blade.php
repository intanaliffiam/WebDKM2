
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan Masjid Al-Mujahidin</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h1 {
            text-align: center;
            font-size: 17px;
            margin-bottom: 4px;
        }

        .subtitle {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
            color: #555;
        }

        h2 {
            font-size: 12px;
            margin-top: 20px;
            margin-bottom: 8px;
            color: #08785c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #aaa;
            padding: 5px;
            text-align: left;
        }

        th {
            background: #e8f2ee;
            font-weight: bold;
        }

        .summary {
            margin: 8px 0 12px;
            padding: 8px;
            border: 1px solid #ccc;
            line-height: 1.7;
        }

        .right {
            text-align: right;
        }

        .footer {
            margin-top: 25px;
            text-align: right;
            font-size: 8px;
            color: #666;
        }
    </style>
</head>
<body>

    <h1>LAPORAN KEUANGAN</h1>
    <div class="subtitle">MASJID AL-MUJAHIDIN</div>

    <div class="periode">
        Periode:
        {{ $tanggalMulai ?: 'Awal' }}
        sampai
        {{ $tanggalAkhir ?: 'Sekarang' }}
        <br>
        Jenis:
        {{ ucfirst(str_replace('-', ' ', $jenis)) }}
    </div>

    @if(in_array($jenis, ['semua', 'kas-dalam']))
        <h2>1. Laporan Kas Dalam</h2>

        <table>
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
                @forelse($transaksi as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->kode_transaksi }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                        <td>{{ ucfirst($item->jenis) }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            Total Pemasukan: <strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong><br>
            Total Pengeluaran: <strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong><br>
            Saldo Kas Dalam: <strong>Rp {{ number_format($saldoKasDalam, 0, ',', '.') }}</strong>
        </div>
    @endif

    @if(in_array($jenis, ['semua', 'kas-luar', 'peminjaman']))
        <h2>2. Laporan Kas Luar / Piutang</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode Peminjaman</th>
                    <th>Nama Peminjam</th>
                    <th>Tanggal</th>
                    <th>Pinjaman</th>
                    <th>Dibayar</th>
                    <th>Sisa Piutang</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjaman as $i => $item)
                    @php
                        $dibayar = $item->total_dibayar ?? 0;
                        $sisa = max(0, $item->jumlah_pinjaman - $dibayar);
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($dibayar, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td>{{ ucfirst(str_replace('_', ' ', $item->status)) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8">Belum ada data piutang.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            Total Pinjaman: <strong>Rp {{ number_format($totalPiutangAwal, 0, ',', '.') }}</strong><br>
            Total Pembayaran: <strong>Rp {{ number_format($totalPembayaranPinjaman, 0, ',', '.') }}</strong><br>
            Sisa Piutang: <strong>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</strong>
        </div>
    @endif

    @if(in_array($jenis, ['semua', 'utang-masjid']))
        <h2>3. Laporan Utang Masjid</h2>

        <table>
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
                @forelse($utang as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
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
                    <tr><td colspan="9">Belum ada data utang.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            Total Utang: <strong>Rp {{ number_format($totalUtang, 0, ',', '.') }}</strong><br>
            Total Pembayaran Utang: <strong>Rp {{ number_format($totalPembayaranUtang, 0, ',', '.') }}</strong><br>
            Sisa Utang: <strong>Rp {{ number_format($sisaUtang, 0, ',', '.') }}</strong>
        </div>
    @endif

    @if(in_array($jenis, ['semua', 'donasi']))
        <h2>4. Laporan Donasi Terverifikasi</h2>

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Donatur</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Metode Pembayaran</th>
                    <th>Jumlah</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donasi as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $item->nama_donatur }}</td>
                        <td>{{ $item->kategori_donasi }}</td>
                        <td>{{ $item->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $item->metode_pembayaran }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada donasi terverifikasi.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="summary">
            Total Donasi Terverifikasi:
            <strong>Rp {{ number_format($totalDonasi, 0, ',', '.') }}</strong>
        </div>
    @endif

    @if($jenis === 'semua')
        <h2>5. Ringkasan Keuangan</h2>

        <div class="summary">
            Saldo Kas Dalam:
            <strong>Rp {{ number_format($saldoKasDalam, 0, ',', '.') }}</strong><br>

            Sisa Piutang / Kas Luar:
            <strong>Rp {{ number_format($sisaPiutang, 0, ',', '.') }}</strong><br>

            Total Kas:
            <strong>Rp {{ number_format($totalKas, 0, ',', '.') }}</strong><br>

            Sisa Utang Masjid (terpisah):
            <strong>Rp {{ number_format($sisaUtang, 0, ',', '.') }}</strong>
        </div>
    @endif

    <div class="footer">
        Dicetak pada {{ now()->format('d/m/Y H:i') }}
    </div>

</body>
</html>
