<?php

namespace App\Filament\Resources\Wisatawans\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class WisatawanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama')
                    ->label('Nama Lengkap')
                    ->placeholder('Masukkan nama lengkap wisatawan')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->label('Email')
                    ->placeholder('Masukkan email wisatawan')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                TextInput::make('no_telp')
                    ->label('Nomor WhatsApp')
                    ->placeholder('Contoh: 081234567890')
                    ->tel()
                    ->required()
                    ->maxLength(20),

                Textarea::make('alamat')
                    ->label('Alamat')
                    ->placeholder('Masukkan alamat wisatawan')
                    ->required()
                    ->rows(3),

                TextInput::make('telegram_chat_id')
                    ->label('Telegram Chat ID')
                    ->placeholder('ID akan terhubung melalui Telegram Bot')
                    ->disabled()
                    ->dehydrated(false),
            ]);
    }
}
