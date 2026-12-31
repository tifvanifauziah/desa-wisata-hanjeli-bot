<?php

namespace App\Filament\Resources\PembagianPendapatans\Tables;

use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class PembagianPendapatansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_pembagian')
                    ->label('No.')
                    ->width('60px')
                    ->alignCenter()
                    ->wrap(false)
                    ->rowIndex(),

                TextColumn::make('pembayaran.id_pembayaran')
                    ->label('ID Pembayaran')
                    ->width('130px')
                    ->wrap(false)
                    ->sortable(),

                TextColumn::make('periode')
                    ->label('Periode')
                    ->width('140px')
                    ->wrap(false)
                    ->formatStateUsing(function ($state) {
                        if (! $state) {
                            return '-';
                        }

                        try {
                            return Carbon::createFromFormat('Y-m', $state)
                                ->locale('id')
                                ->translatedFormat('F Y');
                        } catch (\Exception $e) {
                            return $state;
                        }
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_pendapatan')
                    ->label('Total Pendapatan')
                    ->width('175px')
                    ->wrap(false)
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                        (float) $state,
                        0,
                        ',',
                        '.'
                    ))
                    ->sortable(),

                TextColumn::make('total_alokasi')
                    ->label('Total Alokasi')
                    ->width('160px')
                    ->wrap(false)
                    ->state(fn ($record) => $record->detailPembagianPendapatan
                        ->sum('nominal_bagian')
                    )
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                        (float) $state,
                        0,
                        ',',
                        '.'
                    ))
                    ->color('success'),

                TextColumn::make('sisa_alokasi')
                    ->label('Sisa Alokasi')
                    ->width('160px')
                    ->wrap(false)
                    ->state(function ($record) {
                        $totalPendapatan = (float) $record->total_pendapatan;

                        $totalAlokasi = (float) $record->detailPembagianPendapatan
                            ->sum('nominal_bagian');

                        return $totalPendapatan - $totalAlokasi;
                    })
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                        (float) $state,
                        0,
                        ',',
                        '.'
                    ))
                    ->color(fn ($state) => (float) $state < 0 ? 'danger' : 'success'),

                TextColumn::make('tanggal_perhitungan')
                    ->label('Tanggal Perhitungan')
                    ->width('175px')
                    ->wrap(false)
                    ->formatStateUsing(fn ($state) =>
                        $state
                            ? Carbon::parse($state)
                                ->locale('id')
                                ->translatedFormat('d F Y')
                            : '-'
                    )
                    ->sortable(),

            ])

            ->filters([

                Filter::make('periode')
                    ->label('Filter Periode')
                    ->schema([

                        Select::make('bulan')
                            ->label('Bulan')
                            ->options([
                                '01' => 'Januari',
                                '02' => 'Februari',
                                '03' => 'Maret',
                                '04' => 'April',
                                '05' => 'Mei',
                                '06' => 'Juni',
                                '07' => 'Juli',
                                '08' => 'Agustus',
                                '09' => 'September',
                                '10' => 'Oktober',
                                '11' => 'November',
                                '12' => 'Desember',
                            ])
                            ->placeholder('Pilih bulan')
                            ->native(false),

                        TextInput::make('tahun')
                            ->label('Tahun')
                            ->numeric()
                            ->placeholder('Contoh: 2026')
                            ->minValue(2000)
                            ->maxValue(2100),

                    ])
                    ->columns(1)
                    ->query(function (Builder $query, array $data): Builder {

                        $bulan = $data['bulan'] ?? null;
                        $tahun = $data['tahun'] ?? null;

                        if ($bulan && $tahun) {
                            $query->where(
                                'periode',
                                $tahun . '-' . $bulan
                            );
                        } elseif ($tahun) {
                            $query->where(
                                'periode',
                                'like',
                                $tahun . '-%'
                            );
                        } elseif ($bulan) {
                            $query->where(
                                'periode',
                                'like',
                                '%-' . $bulan
                            );
                        }

                        return $query;
                    }),

            ])

            ->toolbarActions([

                Action::make('downloadAllPdf')
                    ->label('Download PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->url(function ($livewire) {

                        $filter = $livewire->getTableFilterState('periode') ?? [];

                        return route(
                            'pembagian-pendapatan.pdf.all',
                            array_filter([
                                'bulan' => $filter['bulan'] ?? null,
                                'tahun' => $filter['tahun'] ?? null,
                            ])
                        );
                    })
                    ->openUrlInNewTab(),

                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->isAdmin() ?? false),
                ]),

            ])

            ->recordActions([

                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(function ($record, $livewire) {

                        $records = $livewire->getTableRecords();

                        $index = 0;

                        foreach ($records as $key => $item) {

                            $isMatch = false;

                            if (
                                is_object($item) &&
                                method_exists($item, 'getKey')
                            ) {
                                $isMatch = (string) $item->getKey()
                                    === (string) $record->getKey();
                            } elseif (! is_object($item)) {
                                $isMatch = (
                                    (string) $item === (string) $record->getKey()
                                    || (string) $key === (string) $record->getKey()
                                );
                            }

                            if ($isMatch) {
                                break;
                            }

                            $index++;
                        }

                        $page = $livewire->getTablePage();
                        $perPage = $livewire->getTableRecordsPerPage();

                        $offset = is_numeric($perPage)
                            ? (($page - 1) * $perPage)
                            : 0;

                        $nomorPembagian = $offset + $index + 1;

                        return route(
                            'pembagian-pendapatan.pdf',
                            [
                                'id' => $record->id_pembagian,
                                'nomor' => $nomorPembagian,
                            ]
                        );
                    })
                    ->openUrlInNewTab(),

                ViewAction::make()
                    ->label('View')
                    ->color('info')
                    ->modalHeading('Detail Pembagian Pendapatan')
                    ->modalWidth('5xl')
                    ->schema([

                        Section::make('Informasi Pembagian')
                            ->description('Informasi periode dan pendapatan yang dibagikan.')
                            ->icon('heroicon-o-banknotes')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('id_pembagian')
                                    ->label('ID Pembagian')
                                    ->badge()
                                    ->color('gray'),

                                TextEntry::make('pembayaran.id_pembayaran')
                                    ->label('ID Pembayaran')
                                    ->default('-'),

                                TextEntry::make('bulan')
                                    ->label('Bulan')
                                    ->state(fn ($record) => $record->periode
                                        ? Carbon::createFromFormat('Y-m', $record->periode)
                                            ->locale('id')
                                            ->translatedFormat('F')
                                        : '-'
                                    ),

                                TextEntry::make('tahun')
                                    ->label('Tahun')
                                    ->state(fn ($record) => $record->periode
                                        ? Carbon::createFromFormat('Y-m', $record->periode)
                                            ->format('Y')
                                        : '-'
                                    ),

                                TextEntry::make('tanggal_perhitungan')
                                    ->label('Tanggal Perhitungan')
                                    ->date('d F Y'),

                                TextEntry::make('total_pendapatan')
                                    ->label('Total Pendapatan')
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                                        (float) $state,
                                        0,
                                        ',',
                                        '.'
                                    ))
                                    ->weight('bold')
                                    ->color('success'),

                            ]),

                        Section::make('Ringkasan Alokasi Pendapatan')
                            ->description('Ringkasan jumlah pendapatan yang telah dialokasikan.')
                            ->icon('heroicon-o-calculator')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('total_alokasi')
                                    ->label('Total Alokasi')
                                    ->state(fn ($record) => $record->detailPembagianPendapatan
                                        ->sum('nominal_bagian')
                                    )
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                                        (float) $state,
                                        0,
                                        ',',
                                        '.'
                                    ))
                                    ->weight('bold')
                                    ->color('success'),

                                TextEntry::make('sisa_alokasi')
                                    ->label('Sisa Alokasi')
                                    ->state(function ($record) {
                                        $totalPendapatan = (float) $record->total_pendapatan;

                                        $totalAlokasi = (float) $record->detailPembagianPendapatan
                                            ->sum('nominal_bagian');

                                        return $totalPendapatan - $totalAlokasi;
                                    })
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                                        (float) $state,
                                        0,
                                        ',',
                                        '.'
                                    ))
                                    ->weight('bold')
                                    ->color(fn ($state) => (float) $state < 0 ? 'danger' : 'success'),

                            ]),

                        Section::make('Rincian Pembagian Pendapatan')
                            ->description('Daftar pemesanan, layanan, pihak penerima, dan nominal pembagian.')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([

                                RepeatableEntry::make('rincian_view')
                                    ->label('')
                                    ->state(function ($record): array {
                                        $record->loadMissing([
                                            'detailPembagianPendapatan.pemesanan.wisatawan',
                                            'detailPembagianPendapatan.pihakPenerima',
                                            'pembayaran.pemesanan.wisatawan',
                                        ]);

                                        $pemesananFallback = $record->pembayaran?->pemesanan;

                                        return $record->detailPembagianPendapatan
                                            ->map(function ($detail) use ($pemesananFallback): array {
                                                $pemesanan = $detail->pemesanan ?: $pemesananFallback;

                                                return [
                                                    'id_pemesanan' => $detail->id_pemesanan
                                                        ?? $pemesanan?->id_pemesanan
                                                        ?? '-',
                                                    'nama_wisatawan' => $pemesanan?->wisatawan?->nama ?? '-',
                                                    'nama_rombongan' => $pemesanan?->nama_rombongan ?? '-',
                                                    'nama_layanan' => $detail->nama_layanan ?? '-',
                                                    'nama_pihak_penerima' => $detail->nama_pihak_penerima
                                                        ?: ($detail->pihakPenerima?->nama_pihak ?? '-'),
                                                    'nominal_bagian' => $detail->nominal_bagian ?? 0,
                                                ];
                                            })
                                            ->values()
                                            ->all();
                                    })
                                    ->columns(3)
                                    ->schema([

                                        TextEntry::make('id_pemesanan')
                                            ->label('ID Pemesanan'),

                                        TextEntry::make('nama_wisatawan')
                                            ->label('Nama Wisatawan')
                                            ->default('-'),

                                        TextEntry::make('nama_rombongan')
                                            ->label('Nama Rombongan')
                                            ->default('-'),

                                        TextEntry::make('nama_layanan')
                                            ->label('Layanan'),

                                        TextEntry::make('nama_pihak_penerima')
                                            ->label('Pihak Penerima'),

                                        TextEntry::make('nominal_bagian')
                                            ->label('Nominal Bagian')
                                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                                                (float) $state,
                                                0,
                                                ',',
                                                '.'
                                            ))
                                            ->weight('bold')
                                            ->color('success'),

                                    ]),

                            ]),

                        Section::make('Rekap Pembagian per Pihak Penerima')
                            ->description('Total nominal yang diterima oleh setiap pihak penerima.')
                            ->icon('heroicon-o-users')
                            ->schema([

                                RepeatableEntry::make('rekap_penerima')
                                    ->label('')
                                    ->state(function ($record) {
                                        $record->loadMissing([
                                            'detailPembagianPendapatan.pihakPenerima',
                                        ]);

                                        return $record->detailPembagianPendapatan
                                            ->groupBy(function ($detail) {
                                                return $detail->id_pihak_penerima
                                                    ?? ('nama:' . mb_strtolower(trim(
                                                        (string) ($detail->nama_pihak_penerima ?? '')
                                                    )));
                                            })
                                            ->map(function ($details) {
                                                $first = $details->first();

                                                return [
                                                    'nama_pihak_penerima' => $first->nama_pihak_penerima
                                                        ?: ($first->pihakPenerima?->nama_pihak ?? '-'),
                                                    'total_diterima' => $details->sum('nominal_bagian'),
                                                ];
                                            })
                                            ->values()
                                            ->all();
                                    })
                                    ->columns(2)
                                    ->schema([

                                        TextEntry::make('nama_pihak_penerima')
                                            ->label('Pihak Penerima'),

                                        TextEntry::make('total_diterima')
                                            ->label('Total Diterima')
                                            ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                                                (float) $state,
                                                0,
                                                ',',
                                                '.'
                                            ))
                                            ->weight('bold')
                                            ->color('success'),

                                    ]),

                            ]),

                    ]),

                EditAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make()
                    ->visible(fn () => Auth::user()?->isAdmin() ?? false)
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil Dihapus')
                            ->body('Data berhasil dihapus.')
                    ),

            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'pembagian-pendapatan-table',
            ]);
    }
}