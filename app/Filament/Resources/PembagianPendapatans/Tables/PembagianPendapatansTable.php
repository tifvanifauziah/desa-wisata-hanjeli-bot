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
use Filament\Schemas\Components\Section;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembagianPendapatansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                // NOMOR URUT
                TextColumn::make('id_pembagian')
                    ->label('No.')
                    ->rowIndex(),

                // ID PEMBAYARAN
                TextColumn::make('id_pembayaran')
                    ->label('ID Pembayaran')
                    ->state(fn ($record) => $record->detailPembagianPendapatan
                        ->map(fn ($detail) => $detail->pemesanan?->pembayaran?->id_pembayaran)
                        ->filter()
                        ->unique()
                        ->sort()
                        ->implode(', ')
                    )
                    ->sortable(query: function (Builder $query, string $direction) {
                        $subquery = DB::table('detail_pembagian_pendapatan as dp')
                            ->join(
                                'pembayarans as p',
                                'p.id_pemesanan',
                                '=',
                                'dp.id_pemesanan'
                            )
                            ->whereColumn(
                                'dp.id_pembagian',
                                'pembagian_pendapatan.id_pembagian'
                            )
                            ->select('p.id_pembayaran')
                            ->orderBy('p.id_pembayaran')
                            ->limit(1);

                        $query->orderBy($subquery, $direction);
                    }),

                // PERIODE
                TextColumn::make('periode')
                    ->label('Periode')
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

                // TOTAL PENDAPATAN
                TextColumn::make('total_pendapatan')
                    ->label('Total Pendapatan')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format(
                        (float) $state,
                        0,
                        ',',
                        '.'
                    ))
                    ->sortable(),

                // TOTAL ALOKASI
                TextColumn::make('total_alokasi')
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
                    ->color('success'),

                // SISA ALOKASI
                TextColumn::make('sisa_alokasi')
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
                    ->color(fn ($state) => (float) $state < 0 ? 'danger' : 'success'),

                // TANGGAL PERHITUNGAN
                TextColumn::make('tanggal_perhitungan')
                    ->label('Tanggal Perhitungan')
                    ->formatStateUsing(fn ($state) =>
                        $state
                            ? Carbon::parse($state)
                                ->locale('id')
                                ->translatedFormat('d F Y')
                            : '-'
                    )
                    ->sortable(),

            ])

            // FILTER PERIODE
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

            // TOOLBAR TABEL
            // DOWNLOAD PDF SEJAJAR DENGAN SEARCH
            ->toolbarActions([

                // DOWNLOAD SEMUA PDF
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

                // BULK DELETE - ADMIN
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => Auth::user()?->isAdmin() ?? false),
                ]),

            ])

            // AKSI PER BARIS
            ->recordActions([

                // DOWNLOAD PDF SATUAN
                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('danger')
                    ->url(function ($record, $livewire) {

                        $records = $livewire->getTableRecords();

                        $index = 0;

                        foreach ($records as $key => $item) {

                            $isMatch = false;

                            // Jika item berupa Eloquent Model
                            if (
                                is_object($item) &&
                                method_exists($item, 'getKey')
                            ) {
                                $isMatch = (string) $item->getKey()
                                    === (string) $record->getKey();
                            }

                            // Jika item berupa ID integer/string
                            elseif (! is_object($item)) {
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

                        // Offset berdasarkan halaman tabel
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

                // VIEW DETAIL
                ViewAction::make()
                    ->label('View')
                    ->color('info')
                    ->modalHeading('Detail Pembagian Pendapatan')
                    ->modalWidth('5xl')
                    ->schema([

                        // INFORMASI PEMBAGIAN
                        Section::make('Informasi Pembagian')
                            ->description('Informasi periode dan pendapatan yang dibagikan.')
                            ->icon('heroicon-o-banknotes')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('id_pembagian')
                                    ->label('ID Pembagian')
                                    ->badge()
                                    ->color('gray'),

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

                        // RINGKASAN ALOKASI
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

                        // RINCIAN PEMBAGIAN
                        Section::make('Rincian Pembagian Pendapatan')
                            ->description('Daftar pemesanan, layanan, pihak penerima, dan nominal pembagian.')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([

                                RepeatableEntry::make('detailPembagianPendapatan')
                                    ->label('')
                                    ->columns(3)
                                    ->schema([

                                        TextEntry::make('id_pemesanan')
                                            ->label('ID Pemesanan'),

                                        TextEntry::make('pemesanan.wisatawan.nama')
                                            ->label('Nama Wisatawan')
                                            ->default('-'),

                                        TextEntry::make('pemesanan.nama_rombongan')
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

                        // REKAP PIHAK PENERIMA
                        Section::make('Rekap Pembagian per Pihak Penerima')
                            ->description('Total nominal yang diterima oleh setiap pihak penerima.')
                            ->icon('heroicon-o-users')
                            ->schema([

                                RepeatableEntry::make('rekap_penerima')
                                    ->label('')
                                    ->state(function ($record) {

                                        return $record->detailPembagianPendapatan
                                            ->groupBy(
                                                fn ($detail) => $detail->id_pihak_penerima
                                                    ?? 'tanpa-penerima'
                                            )
                                            ->map(function ($details) {

                                                return [
                                                    'nama_pihak_penerima' => $details->first()
                                                        ->nama_pihak_penerima ?? '-',

                                                    'total_diterima' => $details->sum(
                                                        'nominal_bagian'
                                                    ),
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

                // EDIT
                EditAction::make(),

                // DELETE
                DeleteAction::make()
                    ->visible(fn () => Auth::user()?->isAdmin() ?? false),

            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            // CSS CLASS KHUSUS PEMBAGIAN PENDAPATAN
            ->extraAttributes([
                'class' => 'pembagian-pendapatan-table',
            ]);
    }
}
