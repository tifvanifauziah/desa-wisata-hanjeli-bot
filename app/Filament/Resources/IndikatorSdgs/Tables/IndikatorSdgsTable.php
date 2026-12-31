<?php

namespace App\Filament\Resources\IndikatorSdgs\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IndikatorSdgsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('id_indikator')
                    ->label('No.')
                    ->rowIndex()
                    ->alignCenter()
                    ->width('65px')
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 65px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 65px; white-space: nowrap;',
                    ]),

                TextColumn::make('nama_indikator')
                    ->label('Nama Indikator')
                    ->searchable()
                    ->sortable()
                    ->width('220px')
                    ->wrap()
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 220px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 220px; white-space: normal; overflow-wrap: break-word;',
                    ]),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->searchable()
                    ->width('280px')
                    ->wrap()
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 280px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 280px; white-space: normal; overflow-wrap: break-word;',
                    ]),

                TextColumn::make('kategoriSdg.nama_kategori')
                    ->label('Pilar SDGs')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable()
                    ->width('190px')
                    ->wrap()
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 190px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 190px; white-space: normal;',
                    ]),

                TextColumn::make('tujuan_sdg')
                    ->label('Tujuan SDGs')
                    ->placeholder('-')
                    ->searchable()
                    ->width('220px')
                    ->wrap()
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 220px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 220px; white-space: normal;',
                    ]),

                TextColumn::make('satuanSdg.nama_satuan')
                    ->label('Satuan')
                    ->placeholder('-')
                    ->searchable()
                    ->sortable()
                    ->width('130px')
                    ->wrap(false)
                    ->extraHeaderAttributes([
                        'style' => 'min-width: 130px; white-space: nowrap;',
                    ])
                    ->extraCellAttributes([
                        'style' => 'min-width: 130px; white-space: nowrap;',
                    ]),
            ])

            ->recordActions([
                ViewAction::make()
                    ->label('View')
                    ->color('info'),

                EditAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Berhasil')
                            ->body('Data berhasil diperbarui.')
                    ),

                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])

            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)

            ->extraAttributes([
                'class' => 'indikator-sdgs-table',
            ]);
    }
}
