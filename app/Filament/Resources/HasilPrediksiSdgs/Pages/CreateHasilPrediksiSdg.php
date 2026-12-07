<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Pages;

use App\Filament\Resources\HasilPrediksiSdgs\HasilPrediksiSdgResource;
use App\Models\HasilPrediksiSdg;
use App\Models\IndikatorSdg;
use App\Services\PrediksiSdgService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class CreateHasilPrediksiSdg extends CreateRecord
{
    protected static string $resource = HasilPrediksiSdgResource::class;
    protected function handleRecordCreation(array $data): Model
    {
        $idIndikator = (int) $data['id_indikator'];
        $bulan = (int) $data['bulan'];
        $tahun = (int) $data['tahun'];
        $jumlahPeriode = (int) $data['jumlah_periode'];
        $jumlahBulanPrediksi = (int) $data['jumlah_bulan_prediksi'];
        $indikator = IndikatorSdg::find($idIndikator);

        if (!$indikator) {
            throw ValidationException::withMessages([
                'data.id_indikator' => 'Indikator SDGs tidak ditemukan.',
            ]);
        }

        $periodeAwal = sprintf('%04d-%02d', $tahun, $bulan);
        try {
            $hasilPrediksi = app(PrediksiSdgService::class)
                ->hitungBeberapaBulan(
                    $idIndikator,
                    $periodeAwal,
                    $jumlahPeriode,
                    $jumlahBulanPrediksi
                );
        } catch (InvalidArgumentException $e) {
            throw ValidationException::withMessages([
                'data.bulan' => $e->getMessage(),
            ]);
        }

        foreach ($hasilPrediksi as $hasil) {
            $sudahAda = HasilPrediksiSdg::query()
                ->where('id_indikator', $idIndikator)
                ->where('periode', $hasil['periode'])
                ->exists();
            if ($sudahAda) {
                throw ValidationException::withMessages([
                    'data.bulan' =>
                        'Prediksi untuk indikator ' .
                        $indikator->nama_indikator .
                        ' periode ' . $hasil['periode'] .
                        ' sudah tersedia.',
                ]);
            }
        }

        return DB::transaction(function () use (
            $hasilPrediksi,
            $idIndikator,
            $indikator,
            $jumlahPeriode
        ) {
            $recordPertama = null;
            foreach ($hasilPrediksi as $hasil) {
                $record = HasilPrediksiSdg::create([
                    'id_indikator' => $idIndikator,
                    'nama_indikator' => $indikator->nama_indikator,
                    'periode' => $hasil['periode'],
                    'nilai_prediksi' => $hasil['nilai_prediksi'],
                    'jumlah_periode' => $jumlahPeriode,
                    'tanggal_dibuat' => now()->toDateString(),
                    'keterangan' => $hasil['keterangan'],
                ]);

                if (!$recordPertama) {
                    $recordPertama = $record;
                }
            }
            return $recordPertama;
        });
    }

    protected function getRedirectUrl(): string
    {
        return HasilPrediksiSdgResource::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Hasil prediksi SDGs berhasil dibuat.';
    }
}
