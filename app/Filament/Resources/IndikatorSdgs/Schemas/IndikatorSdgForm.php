<?php

namespace App\Filament\Resources\IndikatorSdgs\Schemas;

use App\Models\KategoriSdg;
use App\Models\TujuanSdg;
use App\Models\SatuanSdg;
use App\Models\IndikatorSdg;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Actions\Action;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get as SchemaGet;
use Filament\Schemas\Components\Utilities\Set as SchemaSet;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;

class IndikatorSdgForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Indikator SDGs')
                ->description('Kelola informasi indikator, pilar, tujuan, dan satuan SDGs.')
                ->schema([

                    TextInput::make('nama_indikator')
                        ->label('Nama Indikator')
                        ->required()
                        ->maxLength(255),

                    Textarea::make('deskripsi')
                        ->label('Deskripsi')
                        ->rows(2)
                        ->required(),

                    Select::make('id_kategori_sdg')
                        ->label('Pilar SDGs')
                        ->options(
                            fn () => KategoriSdg::pluck(
                                'nama_kategori',
                                'id_kategori_sdg'
                            )
                        )
                        ->createOptionForm([
                            TextInput::make('nama_kategori')
                                ->label('Nama Pilar')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->createOptionUsing(
                            fn (array $data) =>
                                KategoriSdg::create($data)->getKey()
                        )
                        ->editOptionForm([
                            TextInput::make('nama_kategori')
                                ->label('Nama Pilar')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->suffixAction(
                            Action::make('hapusPilar')
                                ->icon('heroicon-m-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Pilar SDGs')
                                ->modalDescription(
                                    'Yakin ingin menghapus pilar yang dipilih?'
                                )
                                ->action(function (
                                    SchemaGet $get,
                                    SchemaSet $set
                                ) {
                                    $id = $get('id_kategori_sdg');

                                    if (! $id) {
                                        return;
                                    }

                                    $pilar = KategoriSdg::find($id);

                                    if (! $pilar) {
                                        return;
                                    }

                                    if (
                                        TujuanSdg::where(
                                            'id_kategori_sdg',
                                            $id
                                        )->exists()
                                    ) {
                                        Notification::make()
                                            ->title('Pilar tidak bisa dihapus')
                                            ->body(
                                                'Pilar masih memiliki data Tujuan SDGs.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    if (
                                        IndikatorSdg::where(
                                            'id_kategori_sdg',
                                            $id
                                        )->exists()
                                    ) {
                                        Notification::make()
                                            ->title('Pilar tidak bisa dihapus')
                                            ->body(
                                                'Pilar masih digunakan oleh data indikator.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $pilar->delete();

                                    $set('id_kategori_sdg', null);
                                    $set('tujuan_sdg', null);

                                    Notification::make()
                                        ->title('Pilar berhasil dihapus')
                                        ->success()
                                        ->send();
                                })
                        )
                        ->live()
                        ->afterStateUpdated(function (SchemaSet $set) {
                            $set('tujuan_sdg', null);
                        })
                        ->searchable()
                        ->columnSpanFull(),

                    // TUJUAN SDGS
                    Select::make('tujuan_sdg')
                        ->label('Tujuan SDGs')
                        ->options(function (SchemaGet $get) {
                            $kategoriId = $get('id_kategori_sdg');

                            if (! $kategoriId) {
                                return [];
                            }

                            return TujuanSdg::where(
                                'id_kategori_sdg',
                                $kategoriId
                            )
                                ->orderBy('nomor_tujuan')
                                ->get()
                                ->mapWithKeys(fn ($tujuan) => [
                                    $tujuan->nama_tujuan =>
                                        'Tujuan ' . $tujuan->nomor_tujuan .
                                        ': ' . $tujuan->nama_tujuan,
                                ])
                                ->toArray();
                        })
                        ->disabled(
                            fn (SchemaGet $get) => ! $get('id_kategori_sdg')
                        )
                        ->placeholder('Pilih Pilar SDGs terlebih dahulu')
                        ->createOptionForm([
                            TextInput::make('nomor_tujuan')
                                ->label('Nomor Tujuan')
                                ->numeric()
                                ->required(),

                            TextInput::make('nama_tujuan')
                                ->label('Nama Tujuan')
                                ->required()
                                ->maxLength(255),
                        ])
                        ->createOptionUsing(function (
                            array $data,
                            Select $component
                        ) {
                            $livewire = $component->getLivewire();

                            $kategoriId = data_get(
                                $livewire,
                                'data.id_kategori_sdg'
                            );

                            if (! $kategoriId) {
                                Notification::make()
                                    ->title('Pilih Pilar terlebih dahulu')
                                    ->warning()
                                    ->send();

                                return null;
                            }

                            $tujuan = TujuanSdg::create([
                                'id_kategori_sdg' => $kategoriId,
                                'nomor_tujuan' => $data['nomor_tujuan'],
                                'nama_tujuan' => $data['nama_tujuan'],
                            ]);

                            return $tujuan->nama_tujuan;
                        })
                        ->suffixAction(
                            Action::make('hapusTujuan')
                                ->icon('heroicon-m-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Tujuan SDGs')
                                ->modalDescription(
                                    'Yakin ingin menghapus tujuan yang dipilih?'
                                )
                                ->action(function (
                                    SchemaGet $get,
                                    SchemaSet $set
                                ) {
                                    $namaTujuan = $get('tujuan_sdg');

                                    if (! $namaTujuan) {
                                        return;
                                    }

                                    $tujuan = TujuanSdg::where(
                                        'nama_tujuan',
                                        $namaTujuan
                                    )->first();

                                    if (! $tujuan) {
                                        return;
                                    }

                                    if (
                                        IndikatorSdg::where(
                                            'tujuan_sdg',
                                            $namaTujuan
                                        )->exists()
                                    ) {
                                        Notification::make()
                                            ->title('Tujuan tidak bisa dihapus')
                                            ->body(
                                                'Tujuan masih digunakan oleh data indikator.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $tujuan->delete();

                                    $set('tujuan_sdg', null);

                                    Notification::make()
                                        ->title('Tujuan berhasil dihapus')
                                        ->success()
                                        ->send();
                                })
                        )
                        ->searchable()
                        ->required()
                        ->columnSpanFull(),

                    Select::make('id_satuan')
                        ->label('Satuan')
                        ->relationship(
                            name: 'satuanSdg',
                            titleAttribute: 'nama_satuan'
                        )
                        ->createOptionForm([
                            TextInput::make('nama_satuan')
                                ->label('Nama Satuan')
                                ->placeholder('Contoh: Persen (%)')
                                ->required()
                                ->maxLength(100),
                        ])
                        ->createOptionUsing(
                            fn (array $data) =>
                                SatuanSdg::create($data)->getKey()
                        )
                        ->editOptionForm([
                            TextInput::make('nama_satuan')
                                ->label('Nama Satuan')
                                ->required()
                                ->maxLength(100),
                        ])
                        ->suffixAction(
                            Action::make('hapusSatuan')
                                ->icon('heroicon-m-trash')
                                ->color('danger')
                                ->requiresConfirmation()
                                ->modalHeading('Hapus Satuan')
                                ->modalDescription(
                                    'Yakin ingin menghapus satuan yang dipilih?'
                                )
                                ->action(function (
                                    SchemaGet $get,
                                    SchemaSet $set
                                ) {
                                    $id = $get('id_satuan');

                                    if (! $id) {
                                        return;
                                    }

                                    $satuan = SatuanSdg::find($id);

                                    if (! $satuan) {
                                        return;
                                    }

                                    if (
                                        IndikatorSdg::where(
                                            'id_satuan',
                                            $id
                                        )->exists()
                                    ) {
                                        Notification::make()
                                            ->title('Satuan tidak bisa dihapus')
                                            ->body(
                                                'Satuan masih digunakan oleh data indikator.'
                                            )
                                            ->danger()
                                            ->send();

                                        return;
                                    }

                                    $satuan->delete();

                                    $set('id_satuan', null);

                                    Notification::make()
                                        ->title('Satuan berhasil dihapus')
                                        ->success()
                                        ->send();
                                })
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull(),

        ]);
    }
}
