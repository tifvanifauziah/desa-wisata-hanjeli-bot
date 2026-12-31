<?php

namespace App\Filament\Resources\PaketWisatas\Tables;

use App\Models\PaketWisata;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;

class PaketWisatasTable
{
    private static function getLayananPerKategori(PaketWisata $record): array
    {
        $details = DB::table('detail_paket_wisata')
            ->join(
                'layanan',
                'detail_paket_wisata.id_layanan',
                '=',
                'layanan.id_layanan'
            )
            ->join(
                'kategori_layanan',
                'layanan.id_kategori_layanan',
                '=',
                'kategori_layanan.id_kategori_layanan'
            )
            ->where(
                'detail_paket_wisata.id_paket_wisata',
                $record->getKey()
            )
            ->select(
                'kategori_layanan.nama_kategori',
                'layanan.nama_layanan'
            )
            ->orderBy('kategori_layanan.nama_kategori')
            ->orderBy('layanan.nama_layanan')
            ->get();

        return $details
            ->groupBy('nama_kategori')
            ->map(fn ($items, $kategori) => [
                'nama_kategori' => $kategori,
                'layanan' => $items->pluck('nama_layanan')->values()->all(),
            ])
            ->values()
            ->all();
    }

    private static function formatFasilitas($state): array
    {
        if (is_array($state)) {
            return collect($state)
                ->flatten()
                ->filter()
                ->values()
                ->all();
        }

        $decoded = json_decode($state ?? '', true);

        if (is_array($decoded)) {
            return collect($decoded)
                ->flatten()
                ->filter()
                ->values()
                ->all();
        }

        return collect(
            preg_split('/\r\n|\r|\n/', $state ?? '')
        )
            ->filter()
            ->values()
            ->all();
    }

    private static function getLayananUntukEdit(PaketWisata $record): array
    {
        $details = DB::table('detail_paket_wisata')
            ->join(
                'layanan',
                'detail_paket_wisata.id_layanan',
                '=',
                'layanan.id_layanan'
            )
            ->where(
                'detail_paket_wisata.id_paket_wisata',
                $record->getKey()
            )
            ->select(
                'layanan.id_kategori_layanan',
                'detail_paket_wisata.id_layanan'
            )
            ->get();

        return $details
            ->groupBy('id_kategori_layanan')
            ->map(fn ($items, $kategoriId) => [
                'id_kategori_layanan' => (string) $kategoriId,
                'layanan_ids' => $items
                    ->pluck('id_layanan')
                    ->map(fn ($id) => (string) $id)
                    ->all(),
            ])
            ->values()
            ->all();
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_paket')
                    ->label('No.')
                    ->width('55px')
                    ->rowIndex(),

                TextColumn::make('nama_paket')
                    ->label('Nama Paket Wisata')
                    ->width('170px')
                    ->limit(30)
                    ->tooltip(fn (PaketWisata $record): string =>
                        (string) $record->nama_paket
                    )
                    ->wrap()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->width('180px')
                    ->wrap()
                    ->limit(50),

                TextColumn::make('harga')
                    ->label('Harga Paket per Orang')
                    ->width('155px')
                    ->wrap()
                    ->formatStateUsing(
                        fn ($state) => 'Rp ' . number_format(
                            (float) $state,
                            0,
                            ',',
                            '.'
                        )
                    )
                    ->sortable(),

                TextColumn::make('durasi')
                    ->label('Durasi')
                    ->width('95px')
                    ->suffix(' Hari')
                    ->sortable(),

                TextColumn::make('fasilitas')
                    ->label('Fasilitas')
                    ->width('200px')
                    ->wrap()
                    ->limit(50),

            ])

            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->color('info')
                    ->modalHeading('Detail Paket Wisata')
                    ->modalWidth('3xl')
                    ->infolist([

                        Section::make('Informasi Paket')
                            ->icon('heroicon-o-ticket')
                            ->columns(2)
                            ->schema([

                                TextEntry::make('nama_paket')
                                    ->label('Nama Paket Wisata')
                                    ->weight('bold')
                                    ->size('lg')
                                    ->columnSpanFull(),

                                TextEntry::make('harga')
                                    ->label('Harga Paket per Orang')
                                    ->formatStateUsing(
                                        fn ($state) => 'Rp ' . number_format(
                                            (float) $state,
                                            0,
                                            ',',
                                            '.'
                                        )
                                    )
                                    ->color('success')
                                    ->weight('bold'),

                                TextEntry::make('durasi')
                                    ->label('Durasi Paket')
                                    ->suffix(' Hari'),

                                TextEntry::make('deskripsi')
                                    ->label('Deskripsi Paket')
                                    ->columnSpanFull(),

                            ]),

                        Section::make('Fasilitas Paket')
                            ->icon('heroicon-o-sparkles')
                            ->schema([

                                TextEntry::make('fasilitas')
                                    ->hiddenLabel()
                                    ->state(
                                        fn (PaketWisata $record) =>
                                            self::formatFasilitas(
                                                $record->fasilitas
                                            )
                                    )
                                    ->listWithLineBreaks()
                                    ->bulleted(),

                            ]),

                        Section::make('Layanan dan Aktivitas')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([

                                RepeatableEntry::make('layanan_per_kategori')
                                    ->hiddenLabel()
                                    ->state(
                                        fn (PaketWisata $record): array =>
                                            self::getLayananPerKategori($record)
                                    )
                                    ->schema([

                                        TextEntry::make('nama_kategori')
                                            ->hiddenLabel()
                                            ->weight('bold')
                                            ->size('md')
                                            ->color('primary'),

                                        TextEntry::make('layanan')
                                            ->hiddenLabel()
                                            ->listWithLineBreaks()
                                            ->bulleted(),

                                    ])
                                    ->contained()
                                    ->columnSpanFull(),

                            ]),

                    ]),

                EditAction::make()
                    ->label('Edit')
                    ->modalHeading('Edit Paket Wisata')
                    ->modalWidth('4xl')

                    ->fillForm(function (PaketWisata $record): array {
                        return [
                            'nama_paket' => $record->nama_paket,
                            'deskripsi' => $record->deskripsi,
                            'harga' => $record->harga,
                            'durasi' => $record->durasi,
                            'fasilitas' => implode(
                                "\n",
                                self::formatFasilitas($record->fasilitas)
                            ),
                            'layanan_per_kategori' =>
                                self::getLayananUntukEdit($record),
                        ];
                    })

                    ->schema([

                        Section::make('Informasi Paket')
                            ->icon('heroicon-o-ticket')
                            ->columns(2)
                            ->schema([

                                TextInput::make('nama_paket')
                                    ->label('Nama Paket Wisata')
                                    ->placeholder('Masukkan nama paket wisata')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('harga')
                                    ->label('Harga Paket per Orang (Rp)')
                                    ->placeholder('Masukkan harga paket')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required()
                                    ->minValue(0)
                                    ->helperText(
                                        'Masukkan harga untuk satu orang wisatawan.'
                                    ),

                                TextInput::make('durasi')
                                    ->label('Durasi Paket Wisata')
                                    ->placeholder('Masukkan durasi paket')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(1)
                                    ->suffix('Hari')
                                    ->required()
                                    ->dehydrated(),

                                Textarea::make('deskripsi')
                                    ->label('Deskripsi Paket')
                                    ->placeholder('Masukkan deskripsi paket wisata')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                Textarea::make('fasilitas')
                                    ->label('Fasilitas Paket')
                                    ->placeholder(
                                        "Contoh:\nKonsumsi\nDokumentasi Kegiatan\nHomestay"
                                    )
                                    ->rows(4)
                                    ->columnSpanFull(),

                            ]),

                        Section::make('Layanan dalam Paket Wisata')
                            ->icon('heroicon-o-clipboard-document-list')
                            ->schema([

                                Repeater::make('layanan_per_kategori')
                                    ->label('Kategori dan Layanan')
                                    ->schema([

                                        Select::make('id_kategori_layanan')
                                            ->label('Kategori Layanan')
                                            ->options(
                                                fn () => KategoriLayanan::query()
                                                    ->orderBy('nama_kategori')
                                                    ->pluck(
                                                        'nama_kategori',
                                                        'id_kategori_layanan'
                                                    )
                                                    ->all()
                                            )
                                            ->placeholder('Pilih kategori layanan')
                                            ->native(false)
                                            ->searchable()
                                            ->live()
                                            ->required(),

                                        CheckboxList::make('layanan_ids')
                                            ->label('Pilih Layanan')
                                            ->options(function (Get $get): array {

                                                $kategoriId = $get(
                                                    'id_kategori_layanan'
                                                );

                                                if (! $kategoriId) {
                                                    return [];
                                                }

                                                return Layanan::query()
                                                    ->where(
                                                        'id_kategori_layanan',
                                                        $kategoriId
                                                    )
                                                    ->orderBy('nama_layanan')
                                                    ->pluck(
                                                        'nama_layanan',
                                                        'id_layanan'
                                                    )
                                                    ->all();
                                            })
                                            ->columns(2)
                                            ->searchable()
                                            ->bulkToggleable()
                                            ->required(),

                                    ])
                                    ->defaultItems(0)
                                    ->addActionLabel('Tambah Kategori Layanan')
                                    ->reorderable(false)
                                    ->collapsible()
                                    ->columnSpanFull(),

                            ]),

                    ])

                    ->using(function (
                        PaketWisata $record,
                        array $data
                    ): PaketWisata {

                        $kategoriLayanan =
                            $data['layanan_per_kategori'] ?? [];

                        $selectedIds = collect($kategoriLayanan)
                            ->flatMap(
                                fn ($item) => $item['layanan_ids'] ?? []
                            )
                            ->map(fn ($id) => (int) $id)
                            ->unique()
                            ->values()
                            ->all();

                        return DB::transaction(function () use (
                            $record,
                            $data,
                            $selectedIds
                        ) {

                            $record->update([
                                'nama_paket' => $data['nama_paket'],
                                'deskripsi' => $data['deskripsi'] ?? null,
                                'harga' => $data['harga'],
                                'durasi' => $data['durasi'],
                                'fasilitas' => $data['fasilitas'] ?? '',
                            ]);

                            $record->detailPaketWisata()->delete();

                            foreach ($selectedIds as $layananId) {
                                $record->detailPaketWisata()->create([
                                    'id_layanan' => $layananId,
                                ]);
                            }

                            return $record;
                        });
                    })
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make()
                    ->label('Delete')
                        ->successNotificationTitle('Berhasil Dihapus')
                        ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Berhasil Dihapus')
                        ->body('Data berhasil dihapus.')),

            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->extraAttributes([
                'class' => 'paket-wisata-table',
            ]);
    }
}