<?php

namespace App\Filament\Resources\Pemesanans\Schemas;

use App\Models\JadwalKunjungan;
use App\Models\Layanan;
use App\Models\PaketWisata;
use App\Models\Pemesanan;
use App\Models\Wisatawan;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;

class PemesananForm
{
    /*
    |--------------------------------------------------------------------------
    | 1. HELPER LAYANAN TAMBAHAN
    |--------------------------------------------------------------------------
    */

    private static function getSatuan(int|string|null $idLayanan): string
    {
        if (! $idLayanan) {
            return '';
        }

        $layanan = Layanan::with('satuanHarga')->find($idLayanan);

        return strtolower(
            trim($layanan?->satuanHarga?->nama_satuan ?? '')
        );
    }

    private static function getJumlahLayanan(array $item): int
    {
        $satuan = self::getSatuan($item['id_layanan'] ?? null);

        if (str_contains($satuan, 'rombongan')) {
            return 1;
        }

        return max(1, (int) ($item['jumlah'] ?? 1));
    }

    private static function hitungTotalLayanan(array $daftarLayanan): float
    {
        $total = 0;

        foreach ($daftarLayanan as $item) {
            $layanan = Layanan::find($item['id_layanan'] ?? null);

            if (! $layanan) {
                continue;
            }

            $jumlah = self::getJumlahLayanan($item);

            $total += (float) $layanan->harga * $jumlah;
        }

        return $total;
    }

    private static function hitungTotalPemesanan(array $data): float
    {
        $paket = PaketWisata::find($data['id_paket'] ?? null);

        $jumlahWisatawan = (int) ($data['jumlah_wisatawan'] ?? 0);

        $totalPaket = $paket
            ? (float) $paket->harga * $jumlahWisatawan
            : 0;

        $totalLayanan = self::hitungTotalLayanan(
            $data['layanan'] ?? []
        );

        return $totalPaket + $totalLayanan;
    }

    /*
    |--------------------------------------------------------------------------
    | 2. DETAIL PAKET WISATA
    |--------------------------------------------------------------------------
    */

    private static function getDeskripsiPaket(Get $get): string
    {
        $paket = PaketWisata::find($get('id_paket'));

        return $paket?->deskripsi ?: 'Belum ada deskripsi paket.';
    }

    private static function getFasilitasPaket(Get $get): HtmlString|string
    {
        $paket = PaketWisata::find($get('id_paket'));

        if (! $paket || ! $paket->fasilitas) {
            return 'Belum ada fasilitas paket.';
        }

        $fasilitas = $paket->fasilitas;

        if (is_array($fasilitas)) {
            $daftarFasilitas = collect($fasilitas)
                ->flatten()
                ->filter()
                ->values();
        } else {
            $decoded = json_decode($fasilitas, true);

            if (is_array($decoded)) {
                $daftarFasilitas = collect($decoded)
                    ->flatten()
                    ->filter()
                    ->values();
            } else {
                $daftarFasilitas = collect(
                    preg_split('/\r\n|\r|\n/', $fasilitas)
                )->filter()->values();
            }
        }

        if ($daftarFasilitas->isEmpty()) {
            return 'Belum ada fasilitas paket.';
        }

        $html = '<ul class="list-disc pl-5 space-y-1">';

        foreach ($daftarFasilitas as $item) {
            $html .= '<li>' . e($item) . '</li>';
        }

        $html .= '</ul>';

        return new HtmlString($html);
    }

    private static function getLayananPaket(Get $get): HtmlString|string
    {
        $paket = PaketWisata::find($get('id_paket'));

        if (! $paket) {
            return 'Pilih paket wisata terlebih dahulu.';
        }

        $details = DB::table('detail_paket_wisata')
            ->join(
                'layanan',
                'detail_paket_wisata.id_layanan',
                '=',
                'layanan.id_layanan'
            )
            ->join(
                'kategori_layanan',
                'layanan.id_kategori_layanan',
                '=',
                'kategori_layanan.id_kategori_layanan'
            )
            ->where(
                'detail_paket_wisata.id_paket_wisata',
                $paket->id_paket
            )
            ->select(
                'kategori_layanan.nama_kategori',
                'layanan.nama_layanan'
            )
            ->orderBy('kategori_layanan.nama_kategori')
            ->orderBy('layanan.nama_layanan')
            ->get();

        if ($details->isEmpty()) {
            return 'Belum ada layanan dalam paket ini.';
        }

        $kelompokLayanan = $details->groupBy('nama_kategori');

        $html = '';

        foreach ($kelompokLayanan as $kategori => $items) {
            $html .= '<div class="mb-3">';
            $html .= '<strong>' . e($kategori) . '</strong>';
            $html .= '<ul class="list-disc pl-5 mt-1 space-y-1">';

            foreach ($items as $item) {
                $html .= '<li>' . e($item->nama_layanan) . '</li>';
            }

            $html .= '</ul>';
            $html .= '</div>';
        }

        return new HtmlString($html);
    }

    /*
    |--------------------------------------------------------------------------
    | 3. MENGAMBIL TANGGAL KUNJUNGAN YANG TERSEDIA
    |--------------------------------------------------------------------------
    |
    | Ketentuan:
    | - Jadwal harus tersedia untuk seluruh durasi paket.
    | - Jadwal tidak boleh berstatus Ditutup.
    | - Tanggal dengan kuota 0 disembunyikan.
    | - Tanggal dengan kuota tersisa tetap ditampilkan.
    |
    */

    private static function getTanggalMulaiTersedia(Get $get): array
    {
        $paket = PaketWisata::find($get('id_paket'));

        if (! $paket) {
            return [];
        }

        $durasi = max(1, (int) $paket->durasi);

        $jadwals = JadwalKunjungan::query()
            ->whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->get()
            ->keyBy(fn ($jadwal) => Carbon::parse(
                $jadwal->getRawOriginal('tanggal')
            )->toDateString());

        $opsiTanggal = [];

        foreach ($jadwals as $tanggalMulai => $jadwalMulai) {
            $tanggalValid = true;

            for ($i = 0; $i < $durasi; $i++) {
                $tanggal = Carbon::parse($tanggalMulai)
                    ->addDays($i)
                    ->toDateString();

                $jadwal = $jadwals->get($tanggal);

                if (! $jadwal || $jadwal->status_jadwal === 'Ditutup') {
                    $tanggalValid = false;
                    break;
                }

                $jumlahTerpesan = Pemesanan::query()
                    ->where('status_pemesanan', '!=', 'Dibatalkan')
                    ->where(function ($query) use ($jadwal) {
                        $query->where('id_jadwal', $jadwal->id_jadwal)
                            ->orWhereHas('jadwals', function ($subQuery) use ($jadwal) {
                                $subQuery->where(
                                    'jadwal_kunjungan.id_jadwal',
                                    $jadwal->id_jadwal
                                );
                            });
                    })
                    ->sum('jumlah_wisatawan');

                $sisaKuota = (int) $jadwal->kuota
                    - (int) $jumlahTerpesan;

                if ($sisaKuota <= 0) {
                    $tanggalValid = false;
                    break;
                }
            }

            if ($tanggalValid) {
                $opsiTanggal[$tanggalMulai] = Carbon::parse($tanggalMulai)
                    ->locale('id')
                    ->translatedFormat('d F Y');
            }
        }

        return $opsiTanggal;
    }

    /*
    |--------------------------------------------------------------------------
    | 4. PERINGATAN KETERSEDIAAN KUOTA
    |--------------------------------------------------------------------------
    */

    private static function getPeringatanKuota(Get $get): ?string
    {
        $paket = PaketWisata::find($get('id_paket'));

        $tanggalMulai = $get('tanggal_mulai');

        $jumlahWisatawan = (int) ($get('jumlah_wisatawan') ?? 0);

        if (! $paket || ! $tanggalMulai || $jumlahWisatawan < 1) {
            return 'Pilih tanggal kunjungan untuk melihat ketersediaan kuota.';
        }

        $durasi = max(1, (int) $paket->durasi);

        for ($i = 0; $i < $durasi; $i++) {
            $tanggal = Carbon::parse($tanggalMulai)
                ->addDays($i)
                ->toDateString();

            $jadwal = JadwalKunjungan::query()
                ->whereDate('tanggal', $tanggal)
                ->first();

            if (! $jadwal) {
                return 'Peringatan: jadwal pada ' .
                    Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y') .
                    ' belum tersedia.';
            }

            if ($jadwal->status_jadwal === 'Ditutup') {
                return 'Peringatan: jadwal pada ' .
                    Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y') .
                    ' sedang ditutup.';
            }

            $jumlahTerpesan = Pemesanan::query()
                ->where('status_pemesanan', '!=', 'Dibatalkan')
                ->where(function ($query) use ($jadwal) {
                    $query->where('id_jadwal', $jadwal->id_jadwal)
                        ->orWhereHas('jadwals', function ($subQuery) use ($jadwal) {
                            $subQuery->where(
                                'jadwal_kunjungan.id_jadwal',
                                $jadwal->id_jadwal
                            );
                        });
                })
                ->sum('jumlah_wisatawan');

            $sisaKuota = (int) $jadwal->kuota
                - (int) $jumlahTerpesan;

            if ($sisaKuota <= 0) {
                return 'Kuota pada tanggal ' .
                    Carbon::parse($tanggal)
                        ->locale('id')
                        ->translatedFormat('d F Y') .
                    ' sudah habis.';
            }

            if ($sisaKuota < $jumlahWisatawan) {
                $tanggalFormat = Carbon::parse($tanggal)
                    ->locale('id')
                    ->translatedFormat('d F Y');

                return "Peringatan: kuota tanggal {$tanggalFormat} tidak mencukupi. Sisa kuota {$sisaKuota} orang, sedangkan jumlah wisatawan {$jumlahWisatawan} orang.";
            }
        }

        return 'Kuota tersedia untuk seluruh durasi paket wisata.';
    }

    /*
    |--------------------------------------------------------------------------
    | 5. FORM PEMESANAN
    |--------------------------------------------------------------------------
    */

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            /*
            |--------------------------------------------------------------------------
            | DATA WISATAWAN
            |--------------------------------------------------------------------------
            */

            Section::make('Data Wisatawan')
                ->schema([

                    Toggle::make('wisatawan_baru')
                        ->label('Tambah Wisatawan Baru')
                        ->default(false)
                        ->live()
                        ->columnSpanFull(),

                    Select::make('id_wisatawan')
                        ->label('Pilih Wisatawan')
                        ->placeholder('Pilih wisatawan')
                        ->options(fn () => Wisatawan::query()
                            ->orderBy('nama')
                            ->pluck('nama', 'id_wisatawan')
                            ->toArray())
                        ->searchable()
                        ->preload()
                        ->required(fn (Get $get) => ! $get('wisatawan_baru'))
                        ->validationMessages([
                            'required' => 'Wisatawan wajib dipilih.',
                        ])
                        ->visible(fn (Get $get) => ! $get('wisatawan_baru'))
                        ->columnSpanFull(),

                    TextInput::make('nama_wisatawan_baru')
                        ->label('Nama Wisatawan')
                        ->required(fn (Get $get) => (bool) $get('wisatawan_baru'))
                        ->validationMessages([
                            'required' => 'Nama wisatawan wajib diisi.',
                        ])
                        ->visible(fn (Get $get) => (bool) $get('wisatawan_baru')),

                    TextInput::make('no_telp_wisatawan_baru')
                        ->label('Nomor Telepon')
                        ->tel()
                        ->required(fn (Get $get) => (bool) $get('wisatawan_baru'))
                        ->validationMessages([
                            'required' => 'Nomor telepon wajib diisi.',
                        ])
                        ->visible(fn (Get $get) => (bool) $get('wisatawan_baru')),

                    TextInput::make('nama_rombongan')
                        ->label('Nama Rombongan')
                        ->maxLength(100)
                        ->validationMessages([
                            'max' => 'Nama rombongan maksimal 100 karakter.',
                        ])
                        ->columnSpanFull(),

                ])
                ->columns(2)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

            /*
            |--------------------------------------------------------------------------
            | INFORMASI PEMESANAN
            |--------------------------------------------------------------------------
            */

            Section::make('Informasi Pemesanan')
                ->schema([

                    Select::make('id_paket')
                        ->label('Paket Wisata')
                        ->placeholder('Pilih paket wisata')
                        ->options(fn () => PaketWisata::query()
                            ->orderBy('nama_paket')
                            ->pluck('nama_paket', 'id_paket')
                            ->toArray())
                        ->searchable()
                        ->preload()
                        ->required()
                        ->validationMessages([
                            'required' => 'Paket wisata wajib dipilih.',
                        ])
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('tanggal_mulai', null);
                        })
                        ->columnSpanFull(),

                    Placeholder::make('deskripsi_paket_preview')
                        ->label('Deskripsi Paket')
                        ->content(fn (Get $get) =>
                            self::getDeskripsiPaket($get)
                        )
                        ->columnSpanFull(),

                    Placeholder::make('fasilitas_paket_preview')
                        ->label('Fasilitas Paket')
                        ->content(fn (Get $get) =>
                            self::getFasilitasPaket($get)
                        )
                        ->columnSpanFull(),

                    Placeholder::make('layanan_paket_preview')
                        ->label('Layanan dalam Paket')
                        ->content(fn (Get $get) =>
                            self::getLayananPaket($get)
                        )
                        ->columnSpanFull(),

                    Placeholder::make('harga_paket_preview')
                        ->label('Harga Paket Per Orang')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            return $paket
                                ? 'Rp ' . number_format(
                                    (float) $paket->harga,
                                    0,
                                    ',',
                                    '.'
                                )
                                : '-';
                        })
                        ->columnSpanFull(),

                    Placeholder::make('durasi_paket_preview')
                        ->label('Durasi Paket')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            return $paket
                                ? $paket->durasi . ' Hari'
                                : '-';
                        })
                        ->columnSpanFull(),

                    TextInput::make('jumlah_wisatawan')
                        ->label('Jumlah Wisatawan')
                        ->numeric()
                        ->minValue(1)
                        ->default(1)
                        ->required()
                        ->validationMessages([
                            'required' => 'Jumlah wisatawan wajib diisi.',
                            'min' => 'Jumlah wisatawan minimal 1 orang.',
                        ])
                        ->live()
                        ->helperText(
                            fn (Get $get) => self::getPeringatanKuota($get)
                        )
                        ->columnSpanFull(),

                    Select::make('tanggal_mulai')
                        ->label('Tanggal Mulai Kunjungan')
                        ->placeholder('Pilih tanggal kunjungan')
                        ->options(
                            fn (Get $get) => self::getTanggalMulaiTersedia($get)
                        )
                        ->searchable()
                        ->preload()
                        ->required()
                        ->validationMessages([
                            'required' => 'Tanggal mulai kunjungan wajib dipilih.',
                        ])
                        ->live()
                        ->columnSpanFull(),

                    DatePicker::make('tanggal_pesan')
                        ->label('Tanggal Pemesanan')
                        ->default(now()->toDateString())
                        ->displayFormat('d F Y')
                        ->native(false)
                        ->disabled()
                        ->dehydrated()
                        ->required()
                        ->columnSpanFull(),

                    Select::make('metode_pembayaran')
                        ->label('Metode Pembayaran')
                        ->placeholder('Pilih metode pembayaran')
                        ->options([
                            'Transfer Bank' => 'Transfer Bank',
                            'Tunai' => 'Tunai',
                            'QRIS' => 'QRIS',
                        ])
                        ->required()
                        ->validationMessages([
                            'required' => 'Metode pembayaran wajib dipilih.',
                        ])
                        ->columnSpanFull(),

                    Placeholder::make('total_paket_preview')
                        ->label('Total Harga Paket')
                        ->content(function (Get $get) {
                            $paket = PaketWisata::find($get('id_paket'));

                            $jumlah = (int) ($get('jumlah_wisatawan') ?? 0);

                            if (! $paket || $jumlah < 1) {
                                return 'Rp 0';
                            }

                            $total = (float) $paket->harga * $jumlah;

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        })
                        ->columnSpanFull(),

                ])
                ->columns(1)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

            /*
            |--------------------------------------------------------------------------
            | LAYANAN TAMBAHAN
            |--------------------------------------------------------------------------
            */

            Section::make('Layanan Tambahan')
                ->description('Tambahkan layanan yang dipilih wisatawan.')
                ->schema([

                    Repeater::make('layanan')
                        ->label('Daftar Layanan')
                        ->defaultItems(0)
                        ->addActionLabel('Tambah Layanan')
                        ->reorderable(false)
                        ->schema([

                            Select::make('id_layanan')
                                ->label('Pilih Layanan')
                                ->placeholder('Pilih layanan tambahan')
                                ->options(fn () => Layanan::query()
                                    ->with('satuanHarga')
                                    ->orderBy('nama_layanan')
                                    ->get()
                                    ->mapWithKeys(fn ($layanan) => [
                                        $layanan->id_layanan =>
                                            $layanan->nama_layanan .
                                            ' - Rp ' .
                                            number_format(
                                                (float) $layanan->harga,
                                                0,
                                                ',',
                                                '.'
                                            ) .
                                            ' (' .
                                            ($layanan->satuanHarga?->nama_satuan
                                                ?? 'Satuan belum diatur') .
                                            ')',
                                    ])
                                    ->toArray())
                                ->searchable()
                                ->required()
                                ->validationMessages([
                                    'required' => 'Layanan tambahan wajib dipilih.',
                                ])
                                ->live(),

                            TextInput::make('jumlah')
                                ->label('Jumlah')
                                ->numeric()
                                ->minValue(1)
                                ->default(1)
                                ->visible(fn (Get $get) => ! str_contains(
                                    self::getSatuan($get('id_layanan')),
                                    'rombongan'
                                ))
                                ->required(fn (Get $get) => ! str_contains(
                                    self::getSatuan($get('id_layanan')),
                                    'rombongan'
                                ))
                                ->validationMessages([
                                    'required' => 'Jumlah layanan wajib diisi.',
                                    'min' => 'Jumlah layanan minimal 1.',
                                ])
                                ->live()
                                ->helperText(
                                    'Isi jumlah orang, jam, unit, atau satuan lainnya.'
                                ),

                        ])
                        ->columns(2)
                        ->columnSpanFull(),

                    Placeholder::make('total_layanan_preview')
                        ->label('Perkiraan Total Layanan Tambahan')
                        ->content(function (Get $get) {
                            $total = self::hitungTotalLayanan(
                                $get('layanan') ?? []
                            );

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        })
                        ->columnSpanFull(),

                    Placeholder::make('total_pembayaran_preview')
                        ->label('Total Tagihan')
                        ->content(function (Get $get) {
                            $total = self::hitungTotalPemesanan($get());

                            return 'Rp ' . number_format(
                                $total,
                                0,
                                ',',
                                '.'
                            );
                        })
                        ->columnSpanFull(),

                ])
                ->columns(1)
                ->columnSpanFull()
                ->extraAttributes([
                    'class' => 'mx-auto w-full max-w-4xl',
                ]),

        ]);
    }
}
