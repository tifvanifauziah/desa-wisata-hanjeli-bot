<?php

namespace App\Filament\Resources\Wisatawans\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder;

class WisatawansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_wisatawan')
                    ->label('No.')
                    ->rowIndex(),

                TextColumn::make('nama')
                    ->label('Nama Wisatawan')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('no_telp')
                    ->label('Nomor WhatsApp')
                    ->searchable(),

                TextColumn::make('telegram_chat_id')
                    ->label('Telegram')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'Terhubung' : 'Belum Terhubung')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),

                TextColumn::make('created_at')
                    ->label('Tanggal Terdaftar')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])

            ->filters([
                Filter::make('created_at')
                    ->label('Filter Data Wisatawan')
                    ->schema([
                        DatePicker::make('dari_tanggal')
                            ->label('Dari Tanggal'),

                        DatePicker::make('sampai_tanggal')
                            ->label('Sampai Tanggal'),

                        Select::make('urutan')
                            ->label('Urutkan Berdasarkan')
                            ->options([
                                'desc' => 'Terbaru ke Terlama',
                                'asc' => 'Terlama ke Terbaru',
                            ])
                            ->placeholder('Pilih urutan tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {

                        // FILTER RENTANG TANGGAL
                        $query
                            ->when(
                                $data['dari_tanggal'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['sampai_tanggal'] ?? null,
                                fn (Builder $query, $date) =>
                                    $query->whereDate('created_at', '<=', $date)
                            );

                        // SORTING TANGGAL
                        if (filled($data['urutan'] ?? null)) {
                            $query->reorder();

                            if ($data['urutan'] === 'desc') {
                                $query
                                    ->orderBy('created_at', 'desc')
                                    ->orderBy('id_wisatawan', 'desc');
                            } else {
                                $query
                                    ->orderBy('created_at', 'asc')
                                    ->orderBy('id_wisatawan', 'asc');
                            }
                        }

                        return $query;
                    }),
            ])

            // DEFAULT URUTAN DATA
            ->defaultSort('id_wisatawan', 'asc')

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

                DeleteAction::make()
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
                'class' => 'wisatawan-table',
            ]);
    }
}
