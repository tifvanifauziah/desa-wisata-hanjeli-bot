<?php

namespace App\Filament\Resources\Layanans\Schemas;

use App\Models\KategoriLayanan;
use App\Models\PihakPenerima;
use App\Models\JenisPihak;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class LayananForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // ==========================================
            // NAMA LAYANAN
            // ==========================================
            TextInput::make('nama_layanan')
                ->label('Nama Layanan')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // ==========================================
            // KATEGORI LAYANAN
            // ==========================================
            Select::make('id_kategori_layanan')
                ->label('Kategori Layanan')
                ->relationship(
                    name: 'kategoriLayanan',
                    titleAttribute: 'nama_kategori'
                )
                ->searchable()
                ->preload()
                ->required()

                // TAMBAH KATEGORI
                ->createOptionForm([
                    TextInput::make('nama_kategori')
                        ->label('Nama Kategori')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('deskripsi')
                        ->label('Deskripsi Kategori')
                        ->rows(3),
                ])
                ->createOptionUsing(function (array $data): int {
                    return KategoriLayanan::create($data)->getKey();
                })

                // EDIT KATEGORI
                ->editOptionForm([
                    TextInput::make('nama_kategori')
                        ->label('Nama Kategori')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('deskripsi')
                        ->label('Deskripsi Kategori')
                        ->rows(3),
                ])

                // HAPUS KATEGORI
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

                            // CEK APAKAH KATEGORI MASIH DIGUNAKAN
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

                            // HAPUS KATEGORI
                            $kategori->delete();

                            // KOSONGKAN PILIHAN KATEGORI
                            $set('id_kategori_layanan', null);

                            Notification::make()
                                ->title('Kategori berhasil dihapus')
                                ->body('Data kategori layanan berhasil dihapus.')
                                ->success()
                                ->send();
                        })
                ),

            // ==========================================
            // PIHAK PENERIMA
            // ==========================================
            Select::make('id_pihak_penerima')
                ->label('Pihak Penerima')
                ->options(function () {

                    // AMBIL SEMUA JENIS PIHAK
                    $jenisPihak = JenisPihak::query()
                        ->pluck(
                            'nama_jenis_pihak',
                            'id_jenis_pihak'
                        );

                    // AMBIL SEMUA PIHAK PENERIMA
                    return PihakPenerima::query()
                        ->orderBy('nama_pihak')
                        ->get()
                        ->mapWithKeys(function ($pihak) use ($jenisPihak) {

                            $jenis = $pihak->jenis_pihak;

                            // CEK APAKAH NILAI BERUPA ID ATAU NAMA
                            if (is_numeric($jenis)) {

                                $namaJenis = $jenisPihak->get(
                                    (int) $jenis
                                );

                                $namaJenis ??= 'Jenis pihak belum terdaftar';

                            } else {

                                // DATA LAMA YANG MENYIMPAN NAMA LANGSUNG
                                $namaJenis = $jenis;
                            }

                            return [
                                $pihak->id_pihak_penerima =>
                                    $pihak->nama_pihak . ' (' .
                                    $namaJenis . ')',
                            ];
                        })
                        ->toArray();
                })
                ->searchable()
                ->preload()
                ->required(),

        ]);
    }
}
