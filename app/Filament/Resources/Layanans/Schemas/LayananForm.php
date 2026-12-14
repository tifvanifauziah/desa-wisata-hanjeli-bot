<?php

namespace App\Filament\Resources\Layanans\Schemas;

use App\Models\KategoriLayanan;
use App\Models\PihakPenerima;
use App\Models\SatuanHarga;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\RawJs;

class LayananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Layanan')
                ->description('Masukkan informasi layanan yang tersedia pada Desa Wisata Hanjeli.')
                ->schema([

                    TextInput::make('nama_layanan')
                        ->label('Nama Layanan')
                        ->placeholder('Masukkan nama layanan')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true),

                    TextInput::make('harga')
                        ->label('Harga Layanan (Rp)')
                        ->placeholder('Masukkan harga layanan')
                        ->prefix('Rp')
                        ->mask(RawJs::make(<<<'JS'
                            $money($input, ',', '.', 0)
                        JS))
                        ->stripCharacters('.')
                        ->numeric()
                        ->minValue(0)
                        ->nullable()
                        ->helperText(
                            'Kosongkan jika harga layanan belum ditentukan atau layanan tidak dikenakan biaya.'
                        ),

                    Select::make('id_satuan_harga')
                        ->label('Satuan Harga')
                        ->options(
                            fn () => SatuanHarga::query()
                                ->orderBy('nama_satuan')
                                ->pluck('nama_satuan', 'id_satuan_harga')
                                ->all()
                        )
                        ->placeholder('Pilih satuan harga')
                        ->native(false)
                        ->searchable()
                        ->preload()
                        ->nullable()
                        ->createOptionForm([
                            TextInput::make('nama_satuan')
                                ->label('Nama Satuan Harga')
                                ->placeholder('Contoh: Per Orang')
                                ->required()
                                ->maxLength(100)
                                ->rules([
                                    'unique:satuan_hargas,nama_satuan',
                                ]),
                        ])
                        ->createOptionUsing(function (array $data): int {
                            return SatuanHarga::create($data)->getKey();
                        })
                        ->editOptionForm([
                            TextInput::make('nama_satuan')
                                ->label('Nama Satuan Harga')
                                ->placeholder('Masukkan nama satuan harga')
                                ->required()
                                ->maxLength(100),
                        ])
                        ->updateOptionUsing(function (array $data, $state): void {
                            $satuan = SatuanHarga::find($state);

                            if (! $satuan) {
                                Notification::make()
                                    ->title('Satuan harga tidak ditemukan')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $satuan->update([
                                'nama_satuan' => $data['nama_satuan'],
                            ]);

                            Notification::make()
                                ->title('Satuan harga berhasil diperbarui')
                                ->success()
                                ->send();
                        })

                        ->suffixAction(
                            Action::make('hapusSatuanHarga')
                                ->label('Hapus satuan harga terpilih')
                                ->icon('heroicon-o-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Satuan Harga')
                                ->modalDescription(
                                    'Satuan harga hanya dapat dihapus jika belum digunakan oleh layanan.'
                                )
                                ->visible(fn (Get $get): bool =>
                                    filled($get('id_satuan_harga'))
                                )
                                ->action(function (Get $get, Set $set): void {

                                    $id = $get('id_satuan_harga');

                                    $satuan = SatuanHarga::find($id);

                                    if (! $satuan) {
                                        Notification::make()
                                            ->title('Satuan harga tidak ditemukan')
                                            ->warning()
                                            ->send();

                                        return;
                                    }

                                    if ($satuan->layanans()->exists()) {
                                        Notification::make()
                                            ->title('Satuan harga tidak dapat dihapus')
                                            ->body(
                                                'Satuan harga ini masih digunakan oleh layanan. Ubah satuan harga layanan tersebut terlebih dahulu.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $satuan->delete();

                                    $set('id_satuan_harga', null);

                                    Notification::make()
                                        ->title('Satuan harga berhasil dihapus')
                                        ->body('Data satuan harga berhasil dihapus.')
                                        ->success()
                                        ->send();
                                })
                        )
                        ->helperText('Pilih satuan harga.'),

                    Select::make('id_kategori_layanan')
                        ->label('Kategori Layanan')
                        ->relationship(
                            name: 'kategoriLayanan',
                            titleAttribute: 'nama_kategori'
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->createOptionForm([
                            TextInput::make('nama_kategori')
                                ->label('Nama Kategori')
                                ->required()
                                ->maxLength(255),

                            Textarea::make('deskripsi')
                                ->label('Deskripsi')
                                ->rows(3),
                        ])
                        ->createOptionUsing(function (array $data): int {
                            return KategoriLayanan::create($data)->getKey();
                        })
                        ->editOptionForm([
                            TextInput::make('nama_kategori')
                                ->label('Nama Kategori')
                                ->required()
                                ->maxLength(255),

                            Textarea::make('deskripsi')
                                ->label('Deskripsi')
                                ->rows(3),
                        ])
                        ->suffixAction(
                            Action::make('hapusKategori')
                                ->label('Hapus kategori terpilih')
                                ->icon('heroicon-o-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Kategori Layanan')
                                ->modalDescription(
                                    'Kategori hanya dapat dihapus jika belum digunakan oleh layanan.'
                                )
                                ->visible(fn (Get $get): bool =>
                                    filled($get('id_kategori_layanan'))
                                )
                                ->action(function (Get $get, Set $set): void {

                                    $id = $get('id_kategori_layanan');

                                    $kategori = KategoriLayanan::find($id);

                                    if (! $kategori) {
                                        Notification::make()
                                            ->title('Kategori tidak ditemukan')
                                            ->warning()
                                            ->send();

                                        return;
                                    }

                                    if ($kategori->layanan()->exists()) {
                                        Notification::make()
                                            ->title('Kategori tidak dapat dihapus')
                                            ->body(
                                                'Kategori ini masih digunakan oleh layanan. Hapus atau ubah layanan yang menggunakan kategori ini terlebih dahulu.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $kategori->delete();

                                    $set('id_kategori_layanan', null);

                                    Notification::make()
                                        ->title('Kategori berhasil dihapus')
                                        ->body('Data kategori layanan berhasil dihapus.')
                                        ->success()
                                        ->send();
                                })
                        ),

                    Select::make('pihakPenerimas')
                        ->label('Pihak Penerima')
                        ->relationship(
                            name: 'pihakPenerimas',
                            titleAttribute: 'nama_pihak',
                        )
                        ->multiple()
                        ->getOptionLabelFromRecordUsing(
                            function (PihakPenerima $record): string {
                                $jenis = $record->jenisPihak?->nama_jenis_pihak
                                    ?? 'Jenis pihak belum terdaftar';

                                return $record->nama_pihak . ' (' . $jenis . ')';
                            }
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->helperText(
                            'Pilih satu atau lebih pihak penerima yang berhak menerima pendapatan dari layanan ini.'
                        ),

                ])
                ->columns(2)
                ->columnSpanFull(),

        ]);
    }
}
