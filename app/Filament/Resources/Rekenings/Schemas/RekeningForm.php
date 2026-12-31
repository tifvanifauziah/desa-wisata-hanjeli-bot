<?php

namespace App\Filament\Resources\Rekenings\Schemas;

use App\Models\MetodePembayaran;
use App\Models\Rekening;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class RekeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Rekening & Pembayaran')
                ->description(
                    'Kelola rekening bank dan QRIS untuk pembayaran Desa Wisata.'
                )
                ->schema([

                    // NAMA BANK / PEMBAYARAN
                    Select::make('nama_bank')
                        ->label('Nama Bank / Pembayaran')
                        ->options(
                            fn () => MetodePembayaran::query()
                                ->orderBy('nama_metode')
                                ->pluck('nama_metode', 'nama_metode')
                                ->all()
                        )
                        ->placeholder('Pilih Bank atau QRIS')
                        ->searchable()
                        ->native(false)
                        ->live()
                        ->required()

                        // TAMBAH BANK / PEMBAYARAN
                        ->createOptionForm([
                            TextInput::make('nama_metode')
                                ->label('Nama Bank / Pembayaran')
                                ->placeholder('Contoh: BNI, BCA, QRIS')
                                ->required()
                                ->maxLength(100)
                                ->unique(
                                    table: 'metode_pembayaran',
                                    column: 'nama_metode'
                                ),
                        ])
                        ->createOptionUsing(function (array $data): string {
                            $metode = MetodePembayaran::create([
                                'nama_metode' => $data['nama_metode'],
                            ]);

                            return $metode->nama_metode;
                        })

                        // EDIT BANK / PEMBAYARAN
                        ->editOptionForm([
                            TextInput::make('nama_metode')
                                ->label('Nama Bank / Pembayaran')
                                ->required()
                                ->maxLength(100)
                                ->unique(
                                    table: 'metode_pembayaran',
                                    column: 'nama_metode',
                                    ignoreRecord: true
                                ),
                        ])
                        ->updateOptionUsing(function (
                            array $data,
                            $state
                        ): void {

                            $metode = MetodePembayaran::where(
                                'nama_metode',
                                $state
                            )->first();

                            if (! $metode) {
                                Notification::make()
                                    ->title('Metode pembayaran tidak ditemukan')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $namaLama = $metode->nama_metode;
                            $namaBaru = $data['nama_metode'];

                            $metode->update([
                                'nama_metode' => $namaBaru,
                            ]);

                            // PERBARUI NAMA PADA REKENING TERKAIT
                            Rekening::where('nama_bank', $namaLama)
                                ->update([
                                    'nama_bank' => $namaBaru,
                                ]);

                            Notification::make()
                                ->title('Metode pembayaran berhasil diperbarui')
                                ->success()
                                ->send();
                        })

                        // HAPUS BANK / PEMBAYARAN
                        ->suffixAction(
                            Action::make('hapusMetodePembayaran')
                                ->label('Hapus metode pembayaran terpilih')
                                ->icon('heroicon-o-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Metode Pembayaran')
                                ->modalDescription(
                                    'Metode pembayaran hanya dapat dihapus jika belum digunakan oleh data rekening.'
                                )
                                ->visible(fn (Get $get): bool =>
                                    filled($get('nama_bank'))
                                )
                                ->action(function (Get $get, Set $set): void {

                                    $namaBank = $get('nama_bank');

                                    $metode = MetodePembayaran::where(
                                        'nama_metode',
                                        $namaBank
                                    )->first();

                                    if (! $metode) {
                                        Notification::make()
                                            ->title('Metode pembayaran tidak ditemukan')
                                            ->warning()
                                            ->send();

                                        return;
                                    }

                                    // CEK PENGGUNAAN REKENING
                                    if (
                                        Rekening::where(
                                            'nama_bank',
                                            $namaBank
                                        )->exists()
                                    ) {
                                        Notification::make()
                                            ->title('Metode pembayaran tidak dapat dihapus')
                                            ->body(
                                                'Metode pembayaran ini masih digunakan oleh data rekening. Ubah atau hapus rekening terkait terlebih dahulu.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $metode->delete();

                                    $set('nama_bank', null);

                                    Notification::make()
                                        ->title('Metode pembayaran berhasil dihapus')
                                        ->success()
                                        ->send();
                                })
                        )
                        ->columnSpanFull(),

                    // NOMOR REKENING
                    TextInput::make('nomor_rekening')
                        ->label('Nomor Rekening')
                        ->placeholder('Masukkan nomor rekening')
                        ->tel()
                        ->extraInputAttributes([
                            'inputmode' => 'numeric',
                        ])
                        ->helperText('Masukkan angka saja. Huruf dan karakter lain tidak diperbolehkan.')
                        ->rule('regex:/^[0-9]+$/')
                        ->validationMessages([
                            'regex' => 'Nomor rekening hanya boleh berisi angka.',
                        ])
                        ->required(fn (Get $get) => $get('nama_bank') !== 'QRIS')
                        ->visible(fn (Get $get) => $get('nama_bank') !== 'QRIS')
                        ->maxLength(50),

                    // ATAS NAMA / NAMA MERCHANT
                    TextInput::make('atas_nama')
                        ->label(fn (Get $get) => $get('nama_bank') === 'QRIS'
                            ? 'Nama Merchant'
                            : 'Atas Nama')
                        ->placeholder(fn (Get $get) => $get('nama_bank') === 'QRIS'
                            ? 'Masukkan nama merchant'
                            : 'Masukkan nama pemilik rekening')
                        ->required()
                        ->maxLength(150),

                    // GAMBAR QRIS
                    FileUpload::make('gambar_qris')
                        ->label('Upload Gambar QRIS')
                        ->image()
                        ->imageEditor()
                        ->acceptedFileTypes([
                            'image/jpeg',
                            'image/png',
                            'image/webp',
                        ])
                        ->maxSize(5120)
                        ->disk('public')
                        ->directory('qris')
                        ->visibility('public')
                        ->required(fn (Get $get) => $get('nama_bank') === 'QRIS')
                        ->visible(fn (Get $get) => $get('nama_bank') === 'QRIS')
                        ->columnSpanFull(),

                    // STATUS REKENING
                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'Aktif' => 'Aktif',
                            'Tidak Aktif' => 'Tidak Aktif',
                        ])
                        ->default('Aktif')
                        ->native(false)
                        ->required()
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

        ]);
    }
}
