<?php

namespace App\Filament\Resources\PihakPenerimas\Schemas;

use App\Models\JenisPihak;
use App\Models\PihakPenerima;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class PihakPenerimaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            // ==========================================
            // NAMA PIHAK PENERIMA
            // ==========================================
            TextInput::make('nama_pihak')
                ->label('Nama Pihak Penerima')
                ->required()
                ->maxLength(255),

            // ==========================================
            // JENIS PIHAK
            // ==========================================
            Select::make('jenis_pihak')
                ->label('Jenis Pihak')
                ->options(fn () => JenisPihak::query()
                    ->orderBy('nama_jenis_pihak')
                    ->pluck('nama_jenis_pihak', 'id_jenis_pihak')
                    ->toArray()
                )
                ->required()
                ->native(false)
                ->searchable()
                ->preload()

                // ======================================
                // TAMBAH JENIS PIHAK
                // ======================================
                ->createOptionForm([
                    TextInput::make('nama_jenis_pihak')
                        ->label('Nama Jenis Pihak')
                        ->required()
                        ->maxLength(100)
                        ->unique(
                            table: 'jenis_pihaks',
                            column: 'nama_jenis_pihak'
                        ),
                ])
                ->createOptionUsing(function (array $data): int {

                    $jenis = JenisPihak::create([
                        'nama_jenis_pihak' => trim(
                            $data['nama_jenis_pihak']
                        ),
                    ]);

                    return $jenis->getKey();
                })

                // ======================================
                // EDIT JENIS PIHAK
                // ======================================
                ->editOptionForm([
                    TextInput::make('nama_jenis_pihak')
                        ->label('Nama Jenis Pihak')
                        ->required()
                        ->maxLength(100),
                ])
                ->updateOptionUsing(function (
                    array $data,
                    $state
                ) {

                    $jenis = JenisPihak::find($state);

                    if (! $jenis) {
                        return $state;
                    }

                    $namaBaru = trim($data['nama_jenis_pihak']);

                    // CEK NAMA DUPLIKAT
                    $duplikat = JenisPihak::query()
                        ->where('nama_jenis_pihak', $namaBaru)
                        ->where(
                            'id_jenis_pihak',
                            '!=',
                            $jenis->id_jenis_pihak
                        )
                        ->exists();

                    if ($duplikat) {
                        Notification::make()
                            ->title('Jenis pihak sudah tersedia')
                            ->body('Gunakan nama jenis pihak yang berbeda.')
                            ->danger()
                            ->send();

                        return $state;
                    }

                    // UPDATE JENIS PIHAK
                    $jenis->update([
                        'nama_jenis_pihak' => $namaBaru,
                    ]);

                    Notification::make()
                        ->title('Jenis pihak berhasil diperbarui')
                        ->body('Nama jenis pihak berhasil diperbarui.')
                        ->success()
                        ->send();

                    return $jenis->getKey();
                })

                // ======================================
                // HAPUS JENIS PIHAK
                // ======================================
                ->suffixAction(
                    Action::make('hapusJenisPihak')
                        ->label('Hapus jenis pihak yang dipilih')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Hapus Jenis Pihak')
                        ->modalDescription(
                            'Jenis pihak yang dipilih akan dihapus. Jenis pihak yang masih digunakan tidak dapat dihapus.'
                        )
                        ->visible(fn (Get $get): bool =>
                            filled($get('jenis_pihak'))
                        )
                        ->action(function (Get $get, Set $set): void {

                            $idJenis = $get('jenis_pihak');

                            $jenis = JenisPihak::find($idJenis);

                            if (! $jenis) {
                                Notification::make()
                                    ->title('Jenis pihak tidak ditemukan')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            // CEK APAKAH MASIH DIGUNAKAN
                            $sedangDigunakan = PihakPenerima::query()
                                ->where('jenis_pihak', $idJenis)
                                ->exists();

                            if ($sedangDigunakan) {
                                Notification::make()
                                    ->title('Jenis pihak tidak dapat dihapus')
                                    ->body(
                                        'Jenis pihak ini masih digunakan oleh data pihak penerima.'
                                    )
                                    ->danger()
                                    ->send();

                                return;
                            }

                            // HAPUS JENIS PIHAK
                            $jenis->delete();

                            // KOSONGKAN PILIHAN
                            $set('jenis_pihak', null);

                            Notification::make()
                                ->title('Jenis pihak berhasil dihapus')
                                ->success()
                                ->send();
                        })
                ),

        ]);
    }
}
