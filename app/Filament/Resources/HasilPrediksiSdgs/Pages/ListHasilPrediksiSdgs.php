<?php

namespace App\Filament\Resources\HasilPrediksiSdgs\Pages;

use App\Filament\Resources\HasilPrediksiSdgs\HasilPrediksiSdgResource;
use App\Models\HasilPrediksiSdg;
use App\Models\IndikatorSdg;
use App\Models\PengukuranSdg;
use App\Services\PrediksiSdgService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Page;
use Illuminate\Support\Facades\DB;
use Throwable;
use Filament\Support\Enums\Width;

class ListHasilPrediksiSdgs extends Page
{
    protected static string $resource = HasilPrediksiSdgResource::class;
    protected string $view = 'filament.pages.list-hasil-prediksi-sdgs';
    protected Width|string|null $maxContentWidth = Width::FiveExtraLarge;
    protected function getHeaderActions(): array
    {
        return [
            Action::make('prediksi')
                ->label('Proses Prediksi')
                ->icon('heroicon-o-sparkles')
                ->color('success')
                ->modalHeading('Prediksi SDGs Menggunakan Gemini AI')
                ->modalDescription(
                    'Pilih indikator SDGs dan jumlah bulan yang ingin diprediksi.'
                )
                ->modalSubmitActionLabel('Mulai Prediksi')
                ->form([
                    Select::make('id_indikator')
                        ->label('Indikator SDGs')
                        ->options(
                            IndikatorSdg::query()
                                ->pluck('nama_indikator', 'id_indikator')
                        )
                        ->searchable()
                        ->preload()
                        ->required(),
                    Select::make('jumlah_bulan')
                        ->label('Jumlah Bulan Prediksi')
                        ->options([
                            1 => '1 Bulan',
                            3 => '3 Bulan',
                            6 => '6 Bulan',
                            12 => '12 Bulan',
                        ])
                        ->default(3)
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $idIndikator = (int) $data['id_indikator'];
                    $jumlahBulanPrediksi = (int) $data['jumlah_bulan'];
                    if (! in_array($jumlahBulanPrediksi, [1, 3, 6, 12], true)) {
                        Notification::make()
                            ->warning()
                            ->title('Jumlah bulan tidak valid')
                            ->body('Pilih prediksi 1, 3, 6, atau 12 bulan.')
                            ->send();
                        return;
                    }

                    $indikator = IndikatorSdg::query()
                        ->where('id_indikator', $idIndikator)
                        ->first();

                    if (! $indikator) {
                        Notification::make()
                            ->warning()
                            ->title('Indikator tidak ditemukan')
                            ->body('Indikator SDGs yang dipilih tidak ditemukan.')
                            ->send();

                        return;
                    }

                    $dataAktual = PengukuranSdg::query()
                        ->where('id_indikator', $idIndikator)
                        ->where('jenis_periode', 'bulanan')
                        ->whereNotNull('bulan')
                        ->orderBy('tahun')
                        ->orderBy('bulan')
                        ->get();

                    if ($dataAktual->count() < 3) {
                        Notification::make()
                            ->warning()
                            ->title('Data aktual belum mencukupi')
                            ->body('Prediksi membutuhkan minimal 3 bulan data aktual.')
                            ->persistent()
                            ->send();
                        return;
                    }

                    $pengukuranTerakhir = $dataAktual->last();
                    $tanggalTerakhir = Carbon::create(
                        (int) $pengukuranTerakhir->tahun,
                        (int) $pengukuranTerakhir->bulan,
                        1
                    );

                    $periodeAwal = $tanggalTerakhir
                        ->copy()
                        ->addMonth()
                        ->format('Y-m');
                    try {
                        $hasilPrediksi = app(PrediksiSdgService::class)
                            ->hitungBeberapaBulan(
                                $idIndikator,
                                $periodeAwal,
                                $jumlahBulanPrediksi
                            );
                    } catch (Throwable $e) {
                        report($e);
                        Notification::make()
                            ->danger()
                            ->title('Prediksi gagal diproses')
                            ->body($e->getMessage())
                            ->persistent()
                            ->send();
                        return;
                    }

                    if (
                        ! is_array($hasilPrediksi) ||
                        count($hasilPrediksi) !== $jumlahBulanPrediksi
                    ) {
                        Notification::make()
                            ->danger()
                            ->title('Hasil prediksi tidak lengkap')
                            ->body(
                                'Jumlah hasil dari Gemini AI tidak sesuai dengan jumlah bulan yang diminta. Data lama tetap dipertahankan.')
                            ->persistent()
                            ->send();
                        return;
                    }

                    foreach ($hasilPrediksi as $hasil) {
                        if (
                            ! isset($hasil['periode'], $hasil['nilai_prediksi']) ||
                            ! is_numeric($hasil['nilai_prediksi']) ||
                            ! is_finite((float) $hasil['nilai_prediksi']) ||
                            (float) $hasil['nilai_prediksi'] < 0
                        ) {
                            Notification::make()
                                ->danger()
                                ->title('Data prediksi tidak valid')
                                ->body(
                                    'Data yang dikembalikan Gemini AI tidak valid. Data lama tetap dipertahankan.')
                                ->persistent()
                                ->send();
                            return;
                        }
                    }

                    try {
                        DB::transaction(function () use (
                            $idIndikator,
                            $indikator,
                            $hasilPrediksi,
                            $jumlahBulanPrediksi
                        ) {
                            HasilPrediksiSdg::query()
                                ->where('id_indikator', $idIndikator)
                                ->delete();
                            foreach ($hasilPrediksi as $hasil) {
                                HasilPrediksiSdg::create([
                                    'id_indikator' => $idIndikator,
                                    'nama_indikator' => $indikator->nama_indikator,
                                    'periode' => $hasil['periode'],
                                    'nilai_prediksi' => round(
                                        (float) $hasil['nilai_prediksi'],
                                        2
                                    ),
                                    'jumlah_periode' => $jumlahBulanPrediksi,
                                    'tanggal_dibuat' => now()->toDateString(),
                                    'keterangan' => $hasil['keterangan'] ?? null,
                                ]);
                            }
                        });
                    } catch (Throwable $e) {
                        report($e);
                        Notification::make()
                            ->danger()
                            ->title('Gagal menyimpan prediksi')
                            ->body($e->getMessage())
                            ->persistent()
                            ->send();
                        return;
                    }

                    Notification::make()
                        ->success()
                        ->title('Prediksi berhasil diperbarui')
                        ->body(
                            $jumlahBulanPrediksi .
                            ' bulan prediksi berhasil dihitung dan disimpan.'
                        )
                        ->persistent()
                        ->send();
                    $this->redirect(
                        static::getResource()::getUrl('index'),
                        navigate: false
                    );
                }),
        ];
    }
}
