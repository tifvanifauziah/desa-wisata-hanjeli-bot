<?php

namespace App\Filament\Resources\Pembayarans\Pages;

use App\Filament\Resources\Pembayarans\PembayaranResource;
use App\Models\Pembayaran;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreatePembayaran extends CreateRecord
{
    protected static string $resource = PembayaranResource::class;

    protected function handleRecordCreation(array $data): Pembayaran
    {
        $pembayaran = Pembayaran::where(
            'id_pemesanan',
            $data['id_pemesanan']
        )->first();

        if ($pembayaran) {
            throw ValidationException::withMessages([
                'data.id_pemesanan' =>
                    'Pemesanan ini sudah memiliki data pembayaran. Silakan periksa data pembayaran yang sudah ada.',
            ]);
        }

        return Pembayaran::create($data);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
