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
use Illuminate\Validation\Rule;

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
                ->maxLength(255)
                ->validationMessages([
                    'required' => 'Nama pihak penerima wajib diisi.',
                    'max' => 'Nama pihak penerima maksimal 255 karakter.',
                ]),

            // ==========================================
            // JENIS PIHAK
            // 1 JENIS PIHAK = 1 PIHAK PENERIMA
            // ==========================================
            Select::make('jenis_pihak')
                ->label('Jenis Pihak')

                // HANYA MENAMPILKAN JENIS YANG BELUM DIGUNAKAN
                ->options(function (?PihakPenerima $record) {

                    $jenisTerpakai = PihakPenerima::query()
                        ->when(
                            $record,
                            fn ($query) => $query->where(
                                'id_pihak_penerima',
                                '!=',
                                $record->id_pihak_penerima
                            )
                        )
                        ->pluck('jenis_pihak')
                        ->toArray();

                    return JenisPihak::query()
                        ->whereNotIn(
                            'id_jenis_pihak',
                            $jenisTerpakai
                        )
                        ->orderBy('nama_jenis_pihak')
                        ->pluck(
                            'nama_jenis_pihak',
                            'id_jenis_pihak'
                        )
                        ->toArray();
                })

                ->required()
                ->placeholder('Pilih jenis pihak')

                ->noOptionsMessage(
                    'Semua jenis pihak sudah digunakan.'
                )

                ->searchPrompt(
                    'Ketik untuk mencari jenis pihak'
                )

                ->noSearchResultsMessage(
                    'Jenis pihak tidak ditemukan.'
                )

                // VALIDASI JENIS PIHAK DUPLIKAT
                ->rules(fn (?PihakPenerima $record) => [
                    Rule::unique(
                        'pihak_penerima',
                        'jenis_pihak'
                    )->ignore(
                        $record?->id_pihak_penerima,
                        'id_pihak_penerima'
                    ),
                ])

                // PESAN VALIDASI BAHASA INDONESIA
                ->validationMessages([
                    'unique' => 'Jenis pihak ini sudah digunakan oleh pihak penerima lain.',
                    'in' => 'Jenis pihak ini sudah digunakan. Silakan pilih jenis pihak yang lain.',
                    'exists' => 'Jenis pihak yang dipilih tidak ditemukan.',
                    'required' => 'Jenis pihak wajib dipilih.',
                ])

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
                        )
                        ->validationMessages([
                            'unique' => 'Nama jenis pihak sudah tersedia. Silakan gunakan nama lain.',
                            'required' => 'Nama jenis pihak wajib diisi.',
                            'max' => 'Nama jenis pihak maksimal 100 karakter.',
                        ]),
                ])

                ->createOptionUsing(function (array $data): int {

                    $nama = trim($data['nama_jenis_pihak']);

                    // CEK NAMA JENIS PIHAK DUPLIKAT
                    $duplikat = JenisPihak::query()
                        ->where('nama_jenis_pihak', $nama)
                        ->exists();

                    if ($duplikat) {
                        Notification::make()
                            ->title('Jenis pihak sudah tersedia')
                            ->body(
                                'Gunakan nama jenis pihak yang berbeda.'
                            )
                            ->danger()
                            ->send();

                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'mountedActionsData.0.nama_jenis_pihak' =>
                                'Nama jenis pihak sudah tersedia. Silakan gunakan nama lain.',
                        ]);
                    }

                    $jenis = JenisPihak::create([
                        'nama_jenis_pihak' => $nama,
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
                        ->maxLength(100)
                        ->validationMessages([
                            'required' => 'Nama jenis pihak wajib diisi.',
                            'max' => 'Nama jenis pihak maksimal 100 karakter.',
                        ]),
                ])

                ->updateOptionUsing(function (
                    array $data,
                    $state
                ) {

                    $jenis = JenisPihak::find($state);

                    if (! $jenis) {
                        Notification::make()
                            ->title('Jenis pihak tidak ditemukan')
                            ->warning()
                            ->send();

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
                            ->body(
                                'Gunakan nama jenis pihak yang berbeda.'
                            )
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
                        ->body(
                            'Nama jenis pihak berhasil diperbarui.'
                        )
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
                        ->modalSubmitActionLabel('Ya, Hapus')
                        ->modalCancelActionLabel('Batal')

                        ->visible(fn (Get $get): bool =>
                            filled($get('jenis_pihak'))
                        )

                        ->action(function (
                            Get $get,
                            Set $set
                        ): void {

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
                                    ->title(
                                        'Jenis pihak tidak dapat dihapus'
                                    )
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
                                ->title(
                                    'Jenis pihak berhasil dihapus'
                                )
                                ->body(
                                    'Data jenis pihak berhasil dihapus.'
                                )
                                ->success()
                                ->send();
                        })
                ),

        ]);
    }
}
