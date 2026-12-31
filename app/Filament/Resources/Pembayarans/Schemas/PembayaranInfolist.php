<?php

namespace App\Filament\Resources\Pembayarans\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PembayaranInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $whiteBox = [
            'style' => '
                display: block;
                background-color: #ffffff !important;
                border: 1px solid #e5e7eb;
                border-radius: 8px;
                padding: 12px;
                margin-bottom: 4px;
                box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            ',
        ];

        return $schema->components([

            /*
             |--------------------------------------------------------------------------
             | 1. RINCIAN PEMESANAN
             |--------------------------------------------------------------------------
             */

            Section::make('Rincian Pemesanan')
                ->schema([

                    Grid::make(2)
                        ->schema([

                            TextEntry::make('pemesanan.paketWisata.nama_paket')
                                ->label('Paket Wisata')
                                ->placeholder('-')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('harga_paket_per_orang')
                                ->label('Harga Paket Per Orang')
                                ->getStateUsing(function ($record) {
                                    $harga = $record->pemesanan
                                        ?->paketWisata
                                        ?->harga;

                                    return $harga !== null
                                        ? 'Rp ' . number_format(
                                            (float) $harga,
                                            0,
                                            ',',
                                            '.'
                                        )
                                        : '-';
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('jumlah_wisatawan')
                                ->label('Jumlah Wisatawan')
                                ->getStateUsing(
                                    fn ($record) =>
                                        $record->pemesanan?->jumlah_wisatawan
                                            ? $record->pemesanan->jumlah_wisatawan . ' Orang'
                                            : '-'
                                )
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('total_harga_paket')
                                ->label('Total Harga Paket')
                                ->getStateUsing(function ($record) {
                                    $pemesanan = $record->pemesanan;

                                    if (! $pemesanan?->paketWisata) {
                                        return '-';
                                    }

                                    $total = (float) $pemesanan->paketWisata->harga
                                        * (int) $pemesanan->jumlah_wisatawan;

                                    return 'Rp ' . number_format(
                                        $total,
                                        0,
                                        ',',
                                        '.'
                                    );
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('total_layanan')
                                ->label('Total Layanan Tambahan')
                                ->getStateUsing(function ($record) {
                                    $total = $record->pemesanan
                                        ?->layananTambahan
                                        ?->sum('subtotal') ?? 0;

                                    return 'Rp ' . number_format(
                                        (float) $total,
                                        0,
                                        ',',
                                        '.'
                                    );
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('total_tagihan')
                                ->label('Total Tagihan Keseluruhan')
                                ->getStateUsing(function ($record) {
                                    $pemesanan = $record->pemesanan;

                                    if (! $pemesanan) {
                                        return '-';
                                    }

                                    $totalPaket = (float) (
                                        $pemesanan->paketWisata?->harga ?? 0
                                    ) * (int) $pemesanan->jumlah_wisatawan;

                                    $totalLayanan = (float) (
                                        $pemesanan->layananTambahan
                                            ?->sum('subtotal') ?? 0
                                    );

                                    $totalTagihan = $totalPaket + $totalLayanan;

                                    return 'Rp ' . number_format(
                                        $totalTagihan,
                                        0,
                                        ',',
                                        '.'
                                    );
                                })
                                ->weight('bold')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('total_terbayar')
                                ->label('Total Pembayaran Terverifikasi')
                                ->getStateUsing(function ($record) {
                                    $totalTerbayar = $record->pemesanan
                                        ?->pembayarans
                                        ?->where('status_pembayaran', 'Terverifikasi')
                                        ->sum('nominal') ?? 0;

                                    return 'Rp ' . number_format(
                                        (float) $totalTerbayar,
                                        0,
                                        ',',
                                        '.'
                                    );
                                })
                                ->weight('bold')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('sisa_tagihan')
                                ->label('Sisa Tagihan')
                                ->getStateUsing(function ($record) {
                                    $pemesanan = $record->pemesanan;

                                    if (! $pemesanan) {
                                        return '-';
                                    }

                                    $totalPaket = (float) (
                                        $pemesanan->paketWisata?->harga ?? 0
                                    ) * (int) $pemesanan->jumlah_wisatawan;

                                    $totalLayanan = (float) (
                                        $pemesanan->layananTambahan
                                            ?->sum('subtotal') ?? 0
                                    );

                                    $totalTagihan = $totalPaket + $totalLayanan;

                                    $totalTerbayar = $pemesanan->pembayarans
                                        ?->where('status_pembayaran', 'Terverifikasi')
                                        ->sum('nominal') ?? 0;

                                    $sisa = max(
                                        0,
                                        $totalTagihan - (float) $totalTerbayar
                                    );

                                    return 'Rp ' . number_format(
                                        $sisa,
                                        0,
                                        ',',
                                        '.'
                                    );
                                })
                                ->weight('bold')
                                ->color(function ($record) {
                                    $pemesanan = $record->pemesanan;

                                    if (! $pemesanan) {
                                        return 'gray';
                                    }

                                    $totalPaket = (float) (
                                        $pemesanan->paketWisata?->harga ?? 0
                                    ) * (int) $pemesanan->jumlah_wisatawan;

                                    $totalLayanan = (float) (
                                        $pemesanan->layananTambahan
                                            ?->sum('subtotal') ?? 0
                                    );

                                    $totalTagihan = $totalPaket + $totalLayanan;

                                    $totalTerbayar = $pemesanan->pembayarans
                                        ?->where('status_pembayaran', 'Terverifikasi')
                                        ->sum('nominal') ?? 0;

                                    return (float) $totalTerbayar >= $totalTagihan
                                        ? 'success'
                                        : 'warning';
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('daftar_layanan')
                                ->label('Daftar Layanan Tambahan')
                                ->getStateUsing(function ($record) {
                                    $layananTambahan = $record->pemesanan
                                        ?->layananTambahan;

                                    if (! $layananTambahan || $layananTambahan->isEmpty()) {
                                        return 'Tidak ada layanan tambahan.';
                                    }

                                    return $layananTambahan
                                        ->map(function ($item) {
                                            $nama = $item->layanan?->nama_layanan
                                                ?? 'Layanan';

                                            $jumlah = (int) $item->jumlah;

                                            $harga = number_format(
                                                (float) $item->harga_satuan,
                                                0,
                                                ',',
                                                '.'
                                            );

                                            $subtotal = number_format(
                                                (float) $item->subtotal,
                                                0,
                                                ',',
                                                '.'
                                            );

                                            return "{$nama} ({$jumlah} x Rp {$harga}) = Rp {$subtotal}";
                                        })
                                        ->implode("\n");
                                })
                                ->placeholder('Tidak ada layanan tambahan.')
                                ->columnSpanFull()
                                ->extraEntryWrapperAttributes($whiteBox),

                        ]),

                ])
                ->columnSpanFull(),

            /*
             |--------------------------------------------------------------------------
             | 2. INFORMASI PEMBAYARAN
             |--------------------------------------------------------------------------
             */

            Section::make('Informasi Pembayaran')
                ->schema([

                    Grid::make(2)
                        ->schema([

                            TextEntry::make('id_pembayaran')
                                ->label('ID Pembayaran')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('id_pemesanan')
                                ->label('ID Pemesanan')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('tanggal_bayar')
                                ->label('Tanggal Pembayaran')
                                ->dateTime('d M Y H:i')
                                ->timezone('Asia/Jakarta')
                                ->placeholder('-')
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('status_pembayaran')
                                ->label('Status Pembayaran')
                                ->badge()
                                ->color(fn (?string $state): string => match ($state) {
                                    'Menunggu Pembayaran' => 'gray',
                                    'Menunggu Verifikasi' => 'warning',
                                    'Terverifikasi' => 'success',
                                    'Ditolak' => 'danger',
                                    default => 'gray',
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('metode_ringkasan')
                                ->label('Metode Pembayaran')
                                ->getStateUsing(function ($record) {
                                    return $record->pemesanan?->pembayarans
                                        ?->filter(fn ($p) =>
                                            $p->status_pembayaran !== 'Menunggu Pembayaran'
                                            && filled($p->metode_pembayaran)
                                            && $p->metode_pembayaran !== 'Belum Dibayar'
                                        )
                                        ?->sortByDesc('id_pembayaran')
                                        ?->first()
                                        ?->metode_pembayaran ?? 'Belum Dibayar';
                                })
                                ->badge()
                                ->color(fn (?string $state) => match ($state) {
                                    'Transfer Bank' => 'warning',
                                    'QRIS', 'Qris' => 'success',
                                    'Tunai' => 'info',
                                    default => 'gray',
                                })
                                ->extraEntryWrapperAttributes($whiteBox),

                            TextEntry::make('nominal')
                                ->label('Nominal Pembayaran')
                                ->formatStateUsing(fn ($state) => $state !== null
                                    ? 'Rp ' . number_format((float) $state, 0, ',', '.')
                                    : '-')
                                ->extraEntryWrapperAttributes($whiteBox),

                            ImageEntry::make('bukti_pembayaran')
                                ->label('Bukti Pembayaran')
                                ->getStateUsing(
                                    fn ($record) => $record->bukti_pembayaran
                                        ? asset('storage/' . $record->bukti_pembayaran)
                                        : null
                                )
                                ->imageHeight(190)
                                ->extraEntryWrapperAttributes($whiteBox)
                                ->columnSpanFull(),

                        ]),

                ])
                ->columnSpanFull(),

        ]);
    }
}
