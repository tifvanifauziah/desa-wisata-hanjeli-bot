<?php

namespace App\Filament\Resources\PembagianPendapatans\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PembagianPendapatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // DATA PEMBAGIAN PENDAPATAN

                Select::make('id_pembayaran')
                    ->label('Pembayaran')
                    ->relationship('pembayaran', 'id_pembayaran')
                    ->searchable()
                    ->required(),

                Select::make('id_user')
                    ->label('Petugas')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('periode')
                    ->label('Periode')
                    ->placeholder('Contoh: 2026-11')
                    ->required(),

                TextInput::make('total_pendapatan')
                    ->label('Total Pendapatan (Rp)')
                    ->numeric()
                    ->minValue(0)
                    ->prefix('Rp')
                    ->required(),

                DatePicker::make('tanggal_perhitungan')
                    ->label('Tanggal Perhitungan')
                    ->required(),

                // DETAIL PEMBAGIAN PENDAPATAN

                Repeater::make('detailPembagianPendapatan')
                    ->label('Detail Pembagian Pendapatan')
                    ->relationship('detailPembagianPendapatan')
                    ->schema([

                        Select::make('id_pihak_penerima')
                            ->label('Pihak Penerima')
                            ->relationship(
                                'pihakPenerima',
                                'nama_pihak'
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('nominal_bagian')
                            ->label('Nominal Bagian (Rp)')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->required(),

                    ])
                    ->columns(2)
                    ->defaultItems(0)
                    ->addActionLabel('Tambah Pihak Penerima')
                    ->columnSpanFull(),

            ]);
    }
}
