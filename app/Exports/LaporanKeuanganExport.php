<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanKeuanganExport implements FromArray, ShouldAutoSize, WithStyles, WithTitle
{
    protected array $laporan;

    public function __construct(array $laporan)
    {
        $this->laporan = $laporan;
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    public function array(): array
    {
        $d = $this->laporan;

        $rows = [
            ['LAPORAN KEUANGAN MASJID AL-MUJAHIDIN'],
            ['Jenis Laporan: ' . ucfirst(str_replace('-', ' ', $d['jenis']))],
            [
                'Periode: '
                . ($d['tanggalMulai'] ?: 'Awal')
                . ' s/d '
                . ($d['tanggalAkhir'] ?: 'Sekarang')
            ],
            [],
        ];

        if (in_array($d['jenis'], ['semua', 'kas-dalam'])) {
            $rows[] = ['LAPORAN KAS DALAM'];
            $rows[] = [
                'No.',
                'Kode Transaksi',
                'Tanggal',
                'Jenis',
                'Kategori',
                'Jumlah',
                'Keterangan',
            ];

            foreach ($d['transaksi'] as $i => $item) {
                $rows[] = [
                    $i + 1,
                    $item->kode_transaksi,
                    $item->tanggal,
                    ucfirst($item->jenis),
                    $item->kategori,
                    (float) $item->jumlah,
                    $item->keterangan ?? '-',
                ];
            }

            $rows[] = ['Total Pemasukan', '', '', '', '', (float) $d['totalPemasukan']];
            $rows[] = ['Total Pengeluaran', '', '', '', '', (float) $d['totalPengeluaran']];
            $rows[] = ['Saldo Kas Dalam', '', '', '', '', (float) $d['saldoKasDalam']];
            $rows[] = [];
        }

        if (in_array($d['jenis'], ['semua', 'kas-luar', 'peminjaman'])) {
            $rows[] = ['LAPORAN KAS LUAR / PIUTANG'];
            $rows[] = [
                'No.',
                'Kode Peminjaman',
                'Nama Peminjam',
                'Tanggal Pengajuan',
                'Jumlah Pinjaman',
                'Sudah Dibayar',
                'Sisa Piutang',
                'Status',
            ];

            foreach ($d['peminjaman'] as $i => $item) {
                $dibayar = (float) ($item->total_dibayar ?? 0);

                $rows[] = [
                    $i + 1,
                    $item->kode_peminjaman,
                    $item->nama_peminjam,
                    $item->tanggal_pengajuan,
                    (float) $item->jumlah_pinjaman,
                    $dibayar,
                    max(0, (float) $item->jumlah_pinjaman - $dibayar),
                    ucfirst(str_replace('_', ' ', $item->status)),
                ];
            }

            $rows[] = ['Total Pinjaman', '', '', '', (float) $d['totalPiutangAwal']];
            $rows[] = ['Total Pembayaran', '', '', '', '', (float) $d['totalPembayaranPinjaman']];
            $rows[] = ['Sisa Piutang', '', '', '', '', '', (float) $d['sisaPiutang']];
            $rows[] = [];
        }

        if (in_array($d['jenis'], ['semua', 'utang-masjid'])) {
            $rows[] = ['LAPORAN UTANG MASJID'];
            $rows[] = [
                'No.',
                'Kode Utang',
                'Pemberi Utang',
                'Kategori',
                'Tanggal',
                'Jumlah Utang',
                'Dibayar',
                'Sisa',
                'Status',
            ];

            foreach ($d['utang'] as $i => $item) {
                $rows[] = [
                    $i + 1,
                    $item->kode_utang,
                    $item->nama_pemberi_utang,
                    $item->kategori,
                    $item->tanggal_utang,
                    (float) $item->jumlah_utang,
                    (float) $item->jumlah_dibayar,
                    max(0, (float) $item->jumlah_utang - (float) $item->jumlah_dibayar),
                    ucfirst(str_replace('_', ' ', $item->status)),
                ];
            }

            $rows[] = ['Total Utang', '', '', '', '', (float) $d['totalUtang']];
            $rows[] = ['Total Pembayaran Utang', '', '', '', '', '', (float) $d['totalPembayaranUtang']];
            $rows[] = ['Sisa Utang', '', '', '', '', '', '', (float) $d['sisaUtang']];
            $rows[] = [];
        }

        if (in_array($d['jenis'], ['semua', 'donasi'])) {
            $rows[] = ['LAPORAN DONASI TERVERIFIKASI'];
            $rows[] = [
                'No.',
                'Nama Donatur',
                'Kategori',
                'Tanggal',
                'Metode Pembayaran',
                'Jumlah',
            ];

            foreach ($d['donasi'] as $i => $item) {
                $rows[] = [
                    $i + 1,
                    $item->nama_donatur,
                    $item->kategori_donasi,
                    $item->created_at?->format('d/m/Y') ?? '-',
                    $item->metode_pembayaran,
                    (float) $item->jumlah,
                ];
            }

            $rows[] = ['Total Donasi Terverifikasi', '', '', '', '', (float) $d['totalDonasi']];
            $rows[] = [];
        }

        if ($d['jenis'] === 'semua') {
            $rows[] = ['RINGKASAN KEUANGAN'];
            $rows[] = ['Saldo Kas Dalam', (float) $d['saldoKasDalam']];
            $rows[] = ['Sisa Piutang / Kas Luar', (float) $d['sisaPiutang']];
            $rows[] = ['TOTAL KAS', (float) $d['totalKas']];
            $rows[] = ['Sisa Utang Masjid (terpisah)', (float) $d['sisaUtang']];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);

        $sheet->getStyle('A1:I2000')->getAlignment()
            ->setVertical('center');

        return [
            1 => ['font' => ['bold' => true, 'size' => 16]],
        ];
    }
}
