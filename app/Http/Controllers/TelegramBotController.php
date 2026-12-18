<?php

namespace App\Http\Controllers;

use App\Models\JadwalKunjungan;
use App\Models\PaketWisata;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Wisatawan;
use App\Models\Rekening;
use App\Models\Layanan;
use App\Models\LayananTambahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TelegramBotController extends Controller
{
    public function webhook(Request $request)
    {
        $message = $request->input('message');
        $callback = $request->input('callback_query');
        if ($callback) {
            $chatId = $callback['message']['chat']['id'] ?? null;
            $menu = $callback['data'] ?? '';
        if (!$chatId) {
                return response()->json(['status' => 'ok']);
            }

            Http::post(
                'https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/answerCallbackQuery',
                ['callback_query_id' => $callback['id']]
            );
            $key = 'pemesanan_' . $chatId;

            if ($menu === 'pemesanan') {
                $wisatawan = Wisatawan::where(
                    'telegram_chat_id',
                    (string) $chatId
                )->first();

                if (!$wisatawan) {
                    $this->sendMessage(
                        $chatId,
                        'Data wisatawan belum terdaftar. Ketik /start untuk registrasi terlebih dahulu.'
                    );
                    return response()->json(['status' => 'ok']);
                }

                Cache::put($key, [
                    'step' => 'jenis_kedatangan',
                    'id_wisatawan' => $wisatawan->id_wisatawan,
                    'nama_wisatawan' => $wisatawan->nama,
                    'nama_rombongan' => null,
                ], now()->addHours(24));

                $this->sendMessage(
                    $chatId,
                    "💡 PETUNJUK PEMESANAN\n\n"
                    . "Ketik /batal jika ingin membatalkan proses pemesanan."
                );

                $this->sendMessage(
                    $chatId,
                    "📝 PEMESANAN WISATA HANJELI\n\n"
                    . "Anda datang sebagai perorangan atau rombongan?",
                    [
                        'inline_keyboard' => [
                            [[
                                'text' => '👤 Perorangan',
                                'callback_data' => 'jenis_kedatangan_perorangan',
                            ]],
                            [[
                                'text' => '👥 Rombongan',
                                'callback_data' => 'jenis_kedatangan_rombongan',
                            ]],
                        ],
                    ]
                );

                return response()->json(['status' => 'ok']);
            }

            if (
                $menu === 'jenis_kedatangan_perorangan' ||
                $menu === 'jenis_kedatangan_rombongan'
            ) {
                $state = Cache::get($key);

                if (!$state || ($state['step'] ?? '') !== 'jenis_kedatangan') {
                    $this->sendMessage($chatId, 'Sesi pemesanan tidak ditemukan. Silakan mulai kembali.');
                    return response()->json(['status' => 'ok']);
                }

                if ($menu === 'jenis_kedatangan_perorangan') {
                    $state['jenis_kedatangan'] = 'Perorangan';
                    $state['nama_rombongan'] = null;
                    $state['jumlah_wisatawan'] = 1;
                    $state['step'] = 'paket';

                    Cache::put($key, $state, now()->addHours(24));

                    $this->sendMessage(
                        $chatId,
                        "✅ Jenis kedatangan: Perorangan\n"
                        . "Jumlah wisatawan otomatis 1 orang.\n\n"
                        . "Silakan pilih paket wisata."
                    );

                    $this->sendPackageOptions(
                        $chatId,
                        'pilihpaket_',
                        'SILAKAN PILIH PAKET WISATA'
                    );
                } else {
                    $state['jenis_kedatangan'] = 'Rombongan';
                    $state['nama_rombongan'] = null;
                    $state['step'] = 'nama_rombongan';

                    Cache::put($key, $state, now()->addHours(24));

                    $this->sendMessage(
                        $chatId,
                        "👥 Silakan masukkan nama rombongan Anda."
                    );
                }

                return response()->json(['status' => 'ok']);
            }

            if ($menu === 'lokasi') {
                $reply = "📍 LOKASI DESA WISATA HANJELI\n\n"
                    . "Untuk melihat lokasi dan petunjuk arah menuju Desa Wisata Hanjeli, silakan tekan tombol di bawah ini.";
                $keyboard = [
                    'inline_keyboard' => [
                        [[
                            'text' => '📍 Buka Google Maps',
                            'url' => 'https://maps.app.goo.gl/fmX2uMGoQgHaJovK6?g_st=iw',
                        ]],
                    ],
                ];
                $this->sendMessage($chatId, $reply, $keyboard);
                return response()->json(['status' => 'ok']);
            }
            if ($menu === 'jadwal') {
                $this->sendAvailableSchedules($chatId);
                return response()->json(['status' => 'ok']);
            }
            if ($menu === 'informasi_paket') {
                $this->sendPackageOptions(
                    $chatId,
                    'detailpaket_',
                    '🎒 INFORMASI PAKET WISATA'
                );
                return response()->json(['status' => 'ok']);
            }
            if (preg_match('/^detailpaket_(\d+)$/', $menu, $matches)) {
                $this->sendPackageDetail(
                    $chatId,
                    (int) $matches[1],
                    false
                               );
                return response()->json(['status' => 'ok']);
            }
            if (preg_match('/^pilihpaket_(\d+)$/', $menu, $matches)) {
                $state = Cache::get($key);

                $paket = PaketWisata::with('detailPaketWisata.layanan')
                    ->find($matches[1]);

                if (!$state || ($state['step'] ?? '') !== 'paket') {
                    $this->sendMessage(
                    $chatId,
                    'Sesi pemesanan sudah tidak aktif atau sudah berubah. Silakan mulai pemesanan kembali.'
                );
                return response()->json(['status' => 'ok']);
                    }
                if (!$paket) {
                    $this->sendMessage(
                    $chatId,
                    'Maaf, paket wisata sudah tidak tersedia.'
                );
                return response()->json(['status' => 'ok']);
                }

                $state['id_paket'] = $paket->id_paket;
                $state['nama_paket'] = $paket->nama_paket;
                $state['harga'] = (float) $paket->harga;
                $state['step'] = 'konfirmasi_paket';

                Cache::put($key, $state, now()->addHours(24));
                $this->sendPackageDetail(
                    $chatId,
                    $paket->id_paket,
                    true
                );
                return response()->json(['status' => 'ok']);
            }
            if ($menu === 'konfirmasi_paket') {
                $state = Cache::get($key);

                if (
                    !$state ||
                    ($state['step'] ?? '') !== 'konfirmasi_paket' ||
                    empty($state['id_paket'])
                ) {
                    $this->sendMessage(
                        $chatId,
                        'Sesi pemilihan paket tidak ditemukan. Silakan mulai kembali.'
                    );
                    return response()->json(['status' => 'ok']);
                }

                $paket = PaketWisata::find($state['id_paket']);

                if (!$paket) {
                    $this->sendMessage(
                        $chatId,
                        'Maaf, paket wisata tersebut sudah tidak tersedia.'
                    );
                    return response()->json(['status' => 'ok']);
                }

                $state['id_paket'] = $paket->id_paket;
                $state['nama_paket'] = $paket->nama_paket;
                $state['harga'] = (float) $paket->harga;
                $state['step'] = 'jadwal';

                Cache::put($key, $state, now()->addHours(24));
                $this->sendScheduleOptions($chatId, $paket);
                return response()->json(['status' => 'ok']);
            }

            if ($menu === 'batal_pilih_paket') {
                $state = Cache::get($key);

                if (!$state) {
                    $this->sendMessage(
                        $chatId,
                        'Sesi pemesanan tidak ditemukan. Silakan mulai kembali.'
                    );
                    return response()->json(['status' => 'ok']);
                }
                unset(
                    $state['id_paket'],
                    $state['nama_paket'],
                    $state['harga']
                );
                $state['step'] = 'paket';
                Cache::put($key, $state, now()->addHours(24));

                $this->sendPackageOptions(
                    $chatId,
                    'pilihpaket_',
                    'SILAKAN PILIH PAKET WISATA'
                );
                return response()->json(['status' => 'ok']);
            }


            if (preg_match('/^pilihjadwal_(\d+)$/', $menu, $matches)) {
                $state = Cache::get($key);

                if (!$state || ($state['step'] ?? '') !== 'jadwal') {
                    $this->sendMessage(
                        $chatId,
                        'Sesi pemesanan tidak ditemukan. Silakan mulai kembali.'
                    );
                    return response()->json(['status' => 'ok']);
                }

                $paket = PaketWisata::find($state['id_paket'] ?? null);
                if (!$paket) {
                    $this->sendMessage($chatId, 'Paket wisata tidak ditemukan.');
                    return response()->json(['status' => 'ok']);
                }

                $jadwalAwal = JadwalKunjungan::where('id_jadwal', $matches[1])
                    ->whereDate('tanggal', '>=', today())
                    ->where('status_jadwal', '!=', 'Tutup')
                    ->first();

                if (!$jadwalAwal) {
                    $this->sendMessage($chatId, 'Maaf, jadwal tersebut tidak tersedia.');
                    return response()->json(['status' => 'ok']);
                }

                $durasi = max(1, (int) $paket->durasi);
                $jumlahWisatawan = (int) ($state['jumlah_wisatawan'] ?? 0);
                $idJadwals = [];
                $tanggalTerpilih = [];

                for ($i = 0; $i < $durasi; $i++) {
                    $tanggal = $jadwalAwal->tanggal->copy()
                        ->addDays($i)
                        ->toDateString();

                    $jadwalHarian = JadwalKunjungan::whereDate('tanggal', $tanggal)
                        ->where('status_jadwal', '!=', 'Tutup')
                        ->first();

                    if (!$jadwalHarian) {
                        $this->sendMessage(
                            $chatId,
                            "Maaf, jadwal tanggal " . date('d-m-Y', strtotime($tanggal))
                                . " tidak tersedia. Silakan pilih tanggal mulai lainnya."
                        );
                        return response()->json(['status' => 'ok']);
                    }

                    $kuotaTerpakai = $this->hitungKuotaTerpakai($jadwalHarian);
                    $sisaKuota = (int) $jadwalHarian->kuota - $kuotaTerpakai;

                    if ($jumlahWisatawan < 1 || $sisaKuota < $jumlahWisatawan) {
                        $this->sendMessage(
                            $chatId,
                            "Maaf, kuota tanggal " . $jadwalHarian->tanggal->format('d-m-Y')
                                . " tidak mencukupi.\n\n"
                                . "Sisa kuota: {$sisaKuota} orang.\n"
                                . "Jumlah rombongan Anda: {$jumlahWisatawan} orang.\n\n"
                                . "Silakan pilih tanggal mulai lainnya."
                        );
                        return response()->json(['status' => 'ok']);
                    }

                    $idJadwals[] = $jadwalHarian->id_jadwal;
                    $tanggalTerpilih[] = $jadwalHarian->tanggal->format('d-m-Y');
                }

                $state['id_jadwal'] = $idJadwals[0]; // kompatibilitas data lama
                $state['id_jadwals'] = $idJadwals;
                $state['tanggal_kunjungan_list'] = $tanggalTerpilih;
                $state['tanggal_kunjungan'] = implode(', ', $tanggalTerpilih);
                $state['layanan_tambahan'] = [];
                $state['step'] = 'layanan_tambahan';

                Cache::put($key, $state, now()->addHours(24));
                $this->sendAdditionalServiceOptions($chatId, $state);
                return response()->json(['status' => 'ok']);
            }

            if (preg_match('/^pilihlayanan_(\d+)$/', $menu, $matches)) {
                $state = Cache::get($key);

            if (!$state || ($state['step'] ?? '') !== 'layanan_tambahan') {
                $this->sendMessage($chatId, 'Sesi pemesanan tidak ditemukan.');
                    return response()->json(['status' => 'ok']);
                }

                $layanan = Layanan::with('satuanHarga')
                ->where('id_layanan', $matches[1])
                ->whereIn('id_satuan_harga', [1, 2])
                ->first();

            if (!$layanan) {
                $this->sendMessage($chatId, 'Layanan tersebut tidak tersedia.');
                    return response()->json(['status' => 'ok']);
                }

                $satuan = trim($layanan->satuanHarga->nama_satuan ?? 'Per Orang');
                $harga = (float) $layanan->harga;
                $isPerRombongan = mb_stripos($satuan, 'rombongan') !== false;

                $jenisKedatangan = $state['jenis_kedatangan'] ?? 'Rombongan';

                // Layanan per rombongan selalu dihitung satu kali.
                // Untuk pemesanan perorangan, layanan per orang otomatis satu orang.
                // Untuk rombongan, jumlah layanan per orang diminta dan divalidasi.
                if ($isPerRombongan || $jenisKedatangan === 'Perorangan') {
                    $state['layanan_tambahan'] ??= [];
                    $state['layanan_tambahan'][(string) $layanan->id_layanan] = [
                        'jumlah' => 1,
                        'harga_satuan' => $harga,
                        'subtotal' => $harga,
                        'satuan' => $isPerRombongan ? 'Per Rombongan' : 'Per Orang',
                    ];

                    unset($state['layanan_pending_id']);
                    $state['step'] = 'layanan_tambahan';
                    Cache::put($key, $state, now()->addHours(24));

                    $keteranganSatuan = $isPerRombongan
                        ? 'Per Rombongan'
                        : 'Per Orang (1 orang)';

                    $this->sendMessage(
                        $chatId,
                        "✅ {$layanan->nama_layanan} berhasil ditambahkan.\n"
                            . "Harga: Rp" . number_format($harga, 0, ',', '.')
                            . " / {$keteranganSatuan}"
                    );

                    $this->sendAdditionalServiceOptions($chatId, $state);
                    return response()->json(['status' => 'ok']);
                }

                $state['layanan_pending_id'] = (int) $layanan->id_layanan;
                $state['step'] = 'jumlah_layanan';
                Cache::put($key, $state, now()->addHours(24));

                $this->sendMessage(
                    $chatId,
                    "🛎️ Layanan dipilih: {$layanan->nama_layanan}\n"
                        . "Harga: Rp" . number_format($harga, 0, ',', '.')
                        . " / {$satuan}\n\n"
                        . "Layanan ini ingin digunakan untuk berapa orang?\n"
                        . "Jumlah maksimal: {$state['jumlah_wisatawan']} orang."
                );
                return response()->json(['status' => 'ok']);
            }

            if (
                $menu === 'selesai_layanan' ||
                $menu === 'lewati_layanan'
            ) {
                $state = Cache::get($key);

            if (!$state || ($state['step'] ?? '') !== 'layanan_tambahan') {
                $this->sendMessage($chatId, 'Sesi pemesanan tidak ditemukan.');
                return response()->json(['status' => 'ok']);
            }

                $state['step'] = 'konfirmasi';

                $totalPaket = (float) $state['harga']
                 * (int) $state['jumlah_wisatawan'];

                $totalLayanan = collect($state['layanan_tambahan'] ?? [])
                    ->sum('subtotal');

                $state['total_biaya'] = $totalPaket + $totalLayanan;

                Cache::put($key, $state, now()->addHours(24));

                $reply = "🌾 KONFIRMASI PEMESANAN\n\n"
                    . "👤 Nama Pemesan: {$state['nama_wisatawan']}\n"
                    . "👥 Nama Rombongan: " . (!empty($state['nama_rombongan']) ? $state['nama_rombongan'] : '-') . "\n"
                    . "👥 Jumlah Wisatawan: {$state['jumlah_wisatawan']} pax\n"
                    . "🎒 Paket: {$state['nama_paket']}\n"
                    . "📅 Tanggal Kunjungan: {$state['tanggal_kunjungan']}\n\n"
                    . "💰 Harga Paket Per Orang: Rp"
                    . number_format((float) $state['harga'], 0, ',', '.') . "\n"
                    . "💰 Total Harga Paket ({$state['jumlah_wisatawan']} orang): Rp"
                    . number_format($totalPaket, 0, ',', '.') . "\n";

                if (!empty($state['layanan_tambahan'])) {
                    $reply .= "\n🛎️ Layanan Tambahan:\n";

                foreach ($state['layanan_tambahan'] as $id => $detail) {
                     $layanan = Layanan::find($id);

                if ($layanan) {
                    $satuanDetail = $detail['satuan'] ?? 'Per Orang';

                    if (mb_stripos($satuanDetail, 'rombongan') !== false) {
                        $reply .= "• {$layanan->nama_layanan} (Per Rombongan): Rp"
                            . number_format($detail['subtotal'], 0, ',', '.')
                            . "\n";
                    } else {
                        $reply .= "• {$layanan->nama_layanan} ({$detail['jumlah']} orang x Rp"
                            . number_format($detail['harga_satuan'], 0, ',', '.')
                            . ") = Rp"
                            . number_format($detail['subtotal'], 0, ',', '.')
                            . "\n";
                    }
                    }
                }

                $reply .= "Total Layanan: Rp"
                    . number_format($totalLayanan, 0, ',', '.') . "\n";
                } else {
                $reply .= "🛎️ Layanan Tambahan: Tidak ada\n";
                }

                $reply .= "\n💵 TOTAL PEMBAYARAN: Rp"
                    . number_format($state['total_biaya'], 0, ',', '.') . "\n\n"
                    . "Apakah data pemesanan sudah benar?";

                $keyboard = [
                    'inline_keyboard' => [
                [[
                    'text' => '✅ Konfirmasi Pemesanan',
                    'callback_data' => 'konfirmasi_pemesanan',
                ]],
                [[
                    'text' => '❌ Batalkan',
                    'callback_data' => 'batal_pemesanan',
                ]],
            ],
        ];

                $this->sendMessage($chatId, $reply, $keyboard);
                    return response()->json(['status' => 'ok']);
                }

            if ($menu === 'konfirmasi_pemesanan') {
                $state = Cache::get($key);

                if (!$state || ($state['step'] ?? '') !== 'konfirmasi') {
                    $this->sendMessage(
                        $chatId,
                        'Sesi pemesanan tidak ditemukan. Silakan mulai kembali.'
                    );
                    return response()->json(['status' => 'ok']);
                }
                try {
                    $pemesanan = DB::transaction(function () use ($state, $chatId) {
                        $paket = PaketWisata::findOrFail($state['id_paket']);
                        $durasi = max(1, (int) $paket->durasi);
                        $jumlahWisatawan = (int) $state['jumlah_wisatawan'];
                        $idJadwals = $state['id_jadwals'] ?? [$state['id_jadwal']];

                        if (count($idJadwals) !== $durasi) {
                            throw new \RuntimeException('Data jadwal tidak sesuai dengan durasi paket.');
                        }

                        // Lock seluruh jadwal secara berurutan agar kuota tidak terlampaui.
                        $jadwals = JadwalKunjungan::whereIn('id_jadwal', $idJadwals)
                            ->orderBy('tanggal')
                            ->lockForUpdate()
                            ->get();

                        if ($jadwals->count() !== $durasi) {
                            throw new \RuntimeException('Salah satu jadwal kunjungan tidak ditemukan.');
                        }

                        foreach ($jadwals as $index => $jadwal) {
                            if ($jadwal->status_jadwal === 'Tutup' || $jadwal->tanggal->lt(today())) {
                                throw new \RuntimeException('Salah satu jadwal sudah tidak tersedia.');
                            }

                            if ($index > 0) {
                                $tanggalSeharusnya = $jadwals[$index - 1]
                                    ->tanggal->copy()->addDay()->toDateString();

                                if ($jadwal->tanggal->toDateString() !== $tanggalSeharusnya) {
                                    throw new \RuntimeException('Tanggal jadwal tidak berurutan.');
                                }
                            }

                            $kuotaTerpakai = $this->hitungKuotaTerpakai($jadwal);
                            $sisaKuota = (int) $jadwal->kuota - $kuotaTerpakai;

                            if ($sisaKuota < $jumlahWisatawan) {
                                throw new \RuntimeException(
                                    'Kuota tanggal ' . $jadwal->tanggal->format('d-m-Y')
                                    . ' sudah tidak mencukupi.'
                                );
                            }
                        }

                        $wisatawan = Wisatawan::where(
                            'telegram_chat_id',
                            (string) $chatId
                        )->lockForUpdate()->firstOrFail();

                        $pemesanan = Pemesanan::create([
                            'id_wisatawan' => $wisatawan->id_wisatawan,
                            'nama_rombongan' => !empty($state['nama_rombongan'])
                                ? $state['nama_rombongan']
                                : null,
                            'id_jadwal' => $jadwals->first()->id_jadwal,
                            'id_paket' => $paket->id_paket,
                            'tanggal_pesan' => today(),
                            'jumlah_wisatawan' => $jumlahWisatawan,
                            'total_biaya' => $state['total_biaya'],
                            'status_pemesanan' => 'Menunggu',
                        ]);

                        // Satu transaksi pemesanan terhubung ke semua tanggal kunjungan.
                        $pemesanan->jadwals()->sync($jadwals->pluck('id_jadwal')->all());

                        foreach ($state['layanan_tambahan'] ?? [] as $idLayanan => $detail) {
                            LayananTambahan::create([
                                'id_pemesanan' => $pemesanan->id_pemesanan,
                                'id_layanan' => $idLayanan,
                                'jumlah' => $detail['jumlah'],
                                'harga_satuan' => $detail['harga_satuan'],
                                'subtotal' => $detail['subtotal'],
                            ]);
                        }

                        foreach ($jadwals as $jadwal) {
                            $this->perbaruiStatusJadwal($jadwal);
                        }

                        return $pemesanan;
                    });

                    $state['id_pemesanan'] = $pemesanan->id_pemesanan;
                    $state['step'] = 'pilih_metode_pembayaran';
                    Cache::put($key, $state, now()->addHours(24));

                    $nominal = number_format(
                        (float) $pemesanan->total_biaya,
                         0,
                        ',',
                        '.'
                    );
                    $rekenings = Rekening::where('status', 'Aktif')
                        ->orderBy('id_rekening')
                        ->get();

                    if ($rekenings->isEmpty()) {
                        $this->sendMessage(
                            $chatId,
                            "Pemesanan berhasil dicatat, tetapi belum ada metode pembayaran yang aktif. Silakan hubungi admin."
                        );
                        return response()->json(['status' => 'ok']);
                    }

                    $buttons = [];
                    foreach ($rekenings as $rekening) {
                        $namaMetode = strtoupper($rekening->nama_bank) === 'QRIS'
                            ? 'QRIS'
                            : 'Bank ' . $rekening->nama_bank;
                        $buttons[] = [[
                            'text' => $namaMetode,
                            'callback_data' => 'metode_rekening_' . $rekening->id_rekening,
                        ]];
                    }
                    $keyboard = [
                        'inline_keyboard' => $buttons,
                    ];
                    $this->sendMessage(
                        $chatId,
                        "✅ PEMESANAN BERHASIL DICATAT!\n\n"
                            . "Terima kasih telah melakukan pemesanan di Desa Wisata Hanjeli.\n"
                            . "Kode pemesanan: #{$pemesanan->id_pemesanan}\n"
                            . "Total pembayaran: Rp{$nominal}\n\n"
                            . "Silakan pilih metode pembayaran yang tersedia.",
                        $keyboard
                    );
                } catch (\Throwable $e) {
                    report($e);

                    $this->sendMessage(
                        $chatId,
                        'Maaf, pemesanan belum berhasil disimpan. Silakan coba kembali atau hubungi admin.'
                    );
                }
                return response()->json(['status' => 'ok']);
            }
            if ($menu === 'batal_pemesanan') {
                Cache::forget($key);
                $this->sendMessage(
                      $chatId,
                    '❌ Pemesanan dibatalkan. Terima kasih telah menggunakan Bot Desa Wisata Hanjeli.'
                );

                return response()->json(['status' => 'ok']);
            }
            if (preg_match('/^metode_rekening_(\d+)$/', $menu, $matches)) {
                $state = Cache::get($key);

                if (!$state || empty($state['id_pemesanan'])) {
                    $this->sendMessage(
                        $chatId,
                        'Data pemesanan tidak ditemukan. Silakan mulai pemesanan kembali.'
                    );
                    return response()->json(['status' => 'ok']);
                }
                $rekening = Rekening::where('id_rekening', $matches[1])
                    ->where('status', 'Aktif')
                    ->first();
                if (!$rekening) {
                    $this->sendMessage(
                        $chatId,
                        'Metode pembayaran sudah tidak tersedia. Silakan mulai kembali pemilihan pembayaran.'
                    );
                    return response()->json(['status' => 'ok']);
                }
                $pemesanan = Pemesanan::find($state['id_pemesanan']);
                if (!$pemesanan) {
                    $this->sendMessage(
                        $chatId,
                        'Data pemesanan tidak ditemukan. Silakan hubungi admin.'
                    );
                    return response()->json(['status' => 'ok']);
                }
                $namaMetode = strtoupper($rekening->nama_bank) === 'QRIS'
                    ? 'QRIS'
                    : 'Bank ' . $rekening->nama_bank;

                $pembayaran = Pembayaran::where(
                    'id_pemesanan',
                    $pemesanan->id_pemesanan
                )
                    ->latest('id_pembayaran')
                    ->first();
                $dataPembayaran = [
                    'id_user' => null,
                    'tanggal_bayar' => null,
                    'status_pembayaran' => 'Menunggu Pembayaran',
                    'bukti_pembayaran' => null,
                     'metode_pembayaran' => $namaMetode,
                    'nominal' => $pemesanan->total_biaya,
                ];

                if ($pembayaran) {
                    $pembayaran->update($dataPembayaran);
                } else {
                    $pembayaran = Pembayaran::create(array_merge(
                        $dataPembayaran,
                        [
                            'id_pemesanan' => $pemesanan->id_pemesanan,
                        ]
                    ));
                }
                $state['id_pembayaran'] = $pembayaran->id_pembayaran;
                $state['metode_pembayaran'] = $namaMetode;
                $state['step'] = 'bukti_pembayaran';

                Cache::put($key, $state, now()->addHours(24));
                $nominal = number_format(
                    (float) $pemesanan->total_biaya,
                    0,
                    ',',
                    '.'
                );

                if (strtoupper($rekening->nama_bank) === 'QRIS') {
                    if (!$rekening->gambar_qris) {
                        $this->sendMessage(
                            $chatId,
                            'Maaf, gambar QRIS belum tersedia. Silakan hubungi admin.'
                        );
                        return response()->json(['status' => 'ok']);
                    }

                    $qrisPath = Storage::disk('public')->path(
                        $rekening->gambar_qris
                    );
                    if (!file_exists($qrisPath)) {
                        $this->sendMessage(
                            $chatId,
                            'Maaf, gambar QRIS tidak ditemukan. Silakan hubungi admin.'
                        );
                        return response()->json(['status' => 'ok']);
                    }
                    $this->sendPhoto(
                        $chatId,
                        $qrisPath,
                        "💳 PEMBAYARAN QRIS\n\n"
                            . "Kode Pemesanan: #{$pemesanan->id_pemesanan}\n"
                            . "Nama Merchant: {$rekening->atas_nama}\n"
                            . "Nominal: Rp{$nominal}\n\n"
                            . "Silakan scan QRIS di atas untuk melakukan pembayaran.\n"
                            . "Setelah pembayaran, kirimkan foto bukti pembayaran."
                    );
                } else {
                    $instruksi = "💳 PEMBAYARAN {$namaMetode}\n\n"
                        . "Kode Pemesanan: #{$pemesanan->id_pemesanan}\n"
                        . "Nominal: Rp{$nominal}\n"
                        . "Nomor Rekening: {$rekening->nomor_rekening}\n"
                        . "Atas Nama: {$rekening->atas_nama}\n\n"
                        . "Silakan lakukan pembayaran dan kirimkan foto bukti pembayaran.";
                    $this->sendMessage($chatId, $instruksi);
                }
                return response()->json(['status' => 'ok']);
            }
            if ($menu === 'riwayat') {
             $this->sendBookingHistory($chatId);

            return response()->json(['status' => 'ok']);
            }
            $reply = match ($menu) {
                'informasi' => "🌾 INFORMASI DESA WISATA HANJELI\n\n"
                    . "Desa Wisata Hanjeli merupakan destinasi wisata edukasi yang mengenalkan potensi tanaman hanjeli sebagai pangan lokal.\n\n"
                    . "Di sini pengunjung dapat mengenal pertanian, belajar mengolah hasil hanjeli, mengikuti kegiatan edukasi, serta menikmati pengalaman wisata berbasis budaya dan kehidupan masyarakat desa.",
                    
                'bantuan' => "❓ PUSAT BANTUAN DESA WISATA HANJELI\n\n"
                    . "Jika Anda mengalami kendala atau membutuhkan informasi lebih lanjut, silakan hubungi pengelola resmi Desa Wisata Hanjeli melalui WhatsApp.\n\n"
                    . "📌 Layanan bantuan:\n"
                    . "• Informasi wisata\n"
                    . "• Kendala pemesanan\n"
                    . "• Kendala pembayaran\n"
                    . "• Informasi paket dan jadwal kunjungan\n\n"
                    . "Tekan tombol di bawah ini untuk menghubungi pengelola.\n\n"
                    . "Terima kasih telah menggunakan Bot Desa Wisata Hanjeli! 🌾",

                default => 'Maaf, menu tidak ditemukan.',
            };

            $keyboard = null;

            if ($menu === 'bantuan') {
                $keyboard = [
                    'inline_keyboard' => [
                        [[
                            'text' => '📱 Hubungi Pengelola Hanjeli',
                            'url' => 'https://wa.me/6282219452383',
                        ]],
                    ],
                ];
                   }

            $this->sendMessage($chatId, $reply, $keyboard);
            return response()->json(['status' => 'ok']);
            }
                if (!$message) {
                return response()->json(['status' => 'ok']);
        }
            $chatId = $message['chat']['id'] ?? null;
            $text = trim($message['text'] ?? '');

        if (!$chatId) {
            return response()->json(['status' => 'ok']);
        }
            $key = 'pemesanan_' . $chatId;

        if (!empty($message['photo'])) {
            $state = Cache::get($key);
        if (
            !$state ||
            ($state['step'] ?? '') !== 'bukti_pembayaran' ||
            empty($state['id_pembayaran'])
        ) {
        $this->sendMessage(
            $chatId,
            'Sesi pembayaran tidak ditemukan atau bukti sudah diterima. Silakan tunggu verifikasi admin.'
        );
        return response()->json(['status' => 'ok']);
        }

        try {
            $photos = $message['photo'];
            $photo = end($photos);
            $fileId = $photo['file_id'] ?? null;
            $fileSize = (int) ($photo['file_size'] ?? 0);

        if (!$fileId) {
            throw new \RuntimeException('File ID foto tidak ditemukan.');
        }
        if ($fileSize > 5 * 1024 * 1024) {
            $this->sendMessage(
                $chatId,
                'Ukuran foto maksimal 5 MB. Silakan kirim foto yang lebih kecil.'
            );
            return response()->json(['status' => 'ok']);
        }
            $token = trim((string) config('services.telegram.bot_token'));
        if (!$token) {
            throw new \RuntimeException('Token Telegram tidak ditemukan.');
        }
        $pembayaran = Pembayaran::find($state['id_pembayaran']);
        if (!$pembayaran) {
            throw new \RuntimeException('Data pembayaran tidak ditemukan.');
        }
        $fileResponse = Http::withOptions([
            'force_ip_resolve' => 'v4',
            'connect_timeout' => 30,
            'timeout' => 60,
        ])
            ->retry(2, 1000)
            ->get(
                 "https://api.telegram.org/bot{$token}/getFile",
                ['file_id' => $fileId]
        );
        if (
            !$fileResponse->successful() ||
            !$fileResponse->json('ok')
        ) {
            throw new \RuntimeException(
                'Gagal mengambil informasi foto: ' . $fileResponse->body()
            );
        }
            $filePath = $fileResponse->json('result.file_path');
        if (!$filePath) {
            throw new \RuntimeException('Lokasi file Telegram tidak ditemukan.');
        }
            $download = Http::withOptions([
                'force_ip_resolve' => 'v4',
                'connect_timeout' => 30,
                'timeout' => 120,
        ])
            ->retry(2, 1000)
            ->get(
                "https://api.telegram.org/file/bot{$token}/{$filePath}"
            );
        if (!$download->successful() || empty($download->body())) {
            throw new \RuntimeException('Gagal mengunduh foto dari Telegram.');
        }
        $extension = strtolower(
            pathinfo($filePath, PATHINFO_EXTENSION) ?: 'jpg'
        );
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            $extension = 'jpg';
        }
        $namaFile = 'bukti-pembayaran/'
            . $pembayaran->id_pembayaran
            . '_'
            . uniqid()
            . '.'
            . $extension;
             Storage::disk('public')->makeDirectory('bukti-pembayaran');

            $berhasilSimpan = Storage::disk('public')->put(
            $namaFile,
            $download->body()
        );
        if (
            !$berhasilSimpan ||
            !Storage::disk('public')->exists($namaFile)
        ) {
            throw new \RuntimeException('Foto gagal disimpan ke storage.');
        }
        $pembayaran->update([
            'bukti_pembayaran' => $namaFile,
            'tanggal_bayar' => now(),
            'status_pembayaran' => 'Menunggu Verifikasi',
        ]);
        $state['step'] = 'menunggu_verifikasi';
        Cache::put(
            $key,
            $state,
            now()->addHours(24)
        );
        } catch (\Throwable $e) {

     report($e);

            \Illuminate\Support\Facades\Log::error(
        'GAGAL MEMPROSES FOTO PEMBAYARAN',
        [
            'chat_id' => $chatId,
            'id_pembayaran' => $state['id_pembayaran'] ?? null,
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]
    );
    return response()->json(['status' => 'ok']);
}

    // KIRIM KONFIRMASI SECARA TERPISAH
    try {
        $this->sendMessage(
            $chatId,
            "✅ BUKTI PEMBAYARAN BERHASIL DIKIRIM!\n\n"
                . "Metode: {$pembayaran->metode_pembayaran}\n"
                . "Status: Menunggu Verifikasi\n\n"
                . "Bukti pembayaran Anda sudah tersimpan. "
                . "Silakan menunggu verifikasi admin."
        );
    } catch (\Throwable $e) {
        report($e);

        \Illuminate\Support\Facades\Log::error(
            'GAGAL MENGIRIM KONFIRMASI PEMBAYARAN',
            [
                'chat_id' => $chatId,
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'error' => $e->getMessage(),
            ]
        );
    }

    return response()->json(['status' => 'ok']);
}


        // MEMBUKA MENU UTAMA DAN REGISTRASI WISATAWAN
        if ($text === '/start') {
            Cache::forget($key);

            $wisatawan = Wisatawan::where(
                'telegram_chat_id',
                (string) $chatId
            )->first();

            if (!$wisatawan) {
                Cache::put(
                    $key,
                    ['step' => 'registrasi_nama'],
                    now()->addHours(2)
                );

                $this->sendMessage(
                    $chatId,
                    "🌾 SELAMAT DATANG DI BOT DESA WISATA HANJELI!\n\n"
                        . "Silakan registrasi terlebih dahulu untuk menggunakan layanan pemesanan.\n\n"
                        . "👤 Masukkan nama lengkap Anda."
                );

                return response()->json(['status' => 'ok']);
            }

            $this->sendMainMenu($chatId, $wisatawan->nama);

            return response()->json(['status' => 'ok']);
        }

        // MEMBATALKAN PROSES PEMESANAN
        if ($text === '/batal') {
             $stateBatal = Cache::get($key);

            if (!empty($stateBatal['id_pemesanan'])) {
                DB::transaction(function () use ($stateBatal) {
                    $pemesanan = Pemesanan::where(
                        'id_pemesanan',
                        $stateBatal['id_pemesanan']
                    )->lockForUpdate()->first();

                    if ($pemesanan && $pemesanan->status_pemesanan !== 'Dibatalkan') {
                        $pemesanan->update([
                            'status_pemesanan' => 'Dibatalkan',
                        ]);

                        $jadwals = $pemesanan->jadwals()->get();

                        // Ambil juga jadwal utama untuk pemesanan lama yang belum memakai pivot.
                        if ($pemesanan->id_jadwal) {
                            $jadwalLama = JadwalKunjungan::find($pemesanan->id_jadwal);
                            if ($jadwalLama && !$jadwals->contains('id_jadwal', $jadwalLama->id_jadwal)) {
                                $jadwals->push($jadwalLama);
                            }
                        }

                        foreach ($jadwals as $jadwal) {
                            $this->perbaruiStatusJadwal($jadwal);
                        }
                    }
                });
            }

            Cache::forget($key);

$wisatawan = Wisatawan::where(
    'telegram_chat_id',
    (string) $chatId
)->first();

$this->sendMessage(
    $chatId,
    '❌ Proses pemesanan dibatalkan.'
);

if ($wisatawan) {
    $this->sendMainMenu($chatId, $wisatawan->nama);
}

            return response()->json(['status' => 'ok']);
        }

        $state = Cache::get($key);

        if ($state && ($state['step'] ?? '') === 'bukti_pembayaran') {
            $this->sendMessage(
                 $chatId,
                'Silakan kirim foto bukti pembayaran dalam bentuk gambar, bukan teks.'
            );

            return response()->json(['status' => 'ok']);
        }

        if ($state && ($state['step'] ?? '') === 'menunggu_verifikasi') {
            $this->sendMessage(
                $chatId,
                'Bukti pembayaran Anda sudah diterima dan sedang menunggu verifikasi admin.'
            );

            return response()->json(['status' => 'ok']);
        }

        if (!$state) {
            $this->sendMessage(
                $chatId,
                'Silakan gunakan tombol menu yang tersedia. Ketik /start untuk membuka menu utama.'
            );

            return response()->json(['status' => 'ok']);
        }
        
        
        // REGISTRASI WISATAWAN
        if (($state['step'] ?? '') === 'registrasi_nama') {
            if (mb_strlen($text) < 3) {
                $this->sendMessage(
                    $chatId,
                    'Nama terlalu singkat. Silakan masukkan nama lengkap.'
                );

                return response()->json(['status' => 'ok']);
            }

            $state['nama'] = $text;
            $state['step'] = 'registrasi_no_telp';

            $this->sendMessage(
                $chatId,
                '📱 Silakan masukkan nomor WhatsApp aktif Anda.'
            );

        } elseif (($state['step'] ?? '') === 'registrasi_no_telp') {

            $nomor = preg_replace('/[\s-]/', '', $text);

            if (!preg_match('/^[0-9]{11,13}$/', $nomor)) {
                $this->sendMessage(
                    $chatId,
                    '❌ Nomor WhatsApp tidak valid. Nomor harus terdiri dari 11 sampai 13 digit angka. Silakan masukkan ulang.'
                );

                return response()->json(['status' => 'ok']);
            }

            try {
                $wisatawan = Wisatawan::create([
                    'nama' => $state['nama'],
                    'no_telp' => $nomor,
                    'telegram_chat_id' => (string) $chatId,
                ]);

                Cache::forget($key);

                $this->sendMessage(
                    $chatId,
                    '✅ Registrasi berhasil! Data Anda sudah tersimpan.'
                );

                $this->sendMainMenu($chatId, $wisatawan->nama);

            } catch (\Throwable $e) {
                report($e);

                $this->sendMessage(
                    $chatId,
                    'Maaf, registrasi gagal disimpan. Silakan ketik /start untuk mencoba kembali.'
                );
            }

            return response()->json(['status' => 'ok']);
        }


        elseif (($state['step'] ?? '') === 'jumlah_layanan') {
            if (!ctype_digit($text) || (int) $text < 1) {
                $this->sendMessage(
                    $chatId,
                    'Jumlah orang harus berupa angka minimal 1. Silakan masukkan kembali.'
                );
                return response()->json(['status' => 'ok']);
            }

            $idLayanan = (int) ($state['layanan_pending_id'] ?? 0);
            $layanan = Layanan::find($idLayanan);
            if (!$layanan) {
                unset($state['layanan_pending_id']);
                $state['step'] = 'layanan_tambahan';
                Cache::put($key, $state, now()->addHours(24));
                $this->sendMessage($chatId, 'Layanan tidak ditemukan. Silakan pilih layanan kembali.');
                $this->sendAdditionalServiceOptions($chatId, $state);
                return response()->json(['status' => 'ok']);
            }

            $jumlah = (int) $text;
            $maksimalWisatawan = (int) ($state['jumlah_wisatawan'] ?? 0);

            if ($jumlah > $maksimalWisatawan) {
                $this->sendMessage(
                    $chatId,
                    "❌ Jumlah layanan tidak boleh melebihi jumlah wisatawan.\n"
                    . "Jumlah wisatawan terdaftar: {$maksimalWisatawan} orang.\n"
                    . "Silakan masukkan jumlah antara 1 sampai {$maksimalWisatawan}."
                );
                return response()->json(['status' => 'ok']);
            }

            $harga = (float) $layanan->harga;
            $state['layanan_tambahan'] ??= [];
            $state['layanan_tambahan'][(string) $idLayanan] = [
                'jumlah' => $jumlah,
                'harga_satuan' => $harga,
                'subtotal' => $harga * $jumlah,
                'satuan' => $layanan->satuanHarga->nama_satuan ?? 'Per Orang',
            ];
            unset($state['layanan_pending_id']);
            $state['step'] = 'layanan_tambahan';
            Cache::put($key, $state, now()->addHours(24));

            $this->sendMessage(
                $chatId,
                "✅ {$layanan->nama_layanan} ditambahkan untuk {$jumlah} orang."
            );
            $this->sendAdditionalServiceOptions($chatId, $state);
            return response()->json(['status' => 'ok']);
        }

        elseif (($state['step'] ?? '') === 'nama_rombongan') {
            if (mb_strlen($text) < 2) {
                $this->sendMessage(
                    $chatId,
                    'Nama rombongan terlalu singkat. Silakan masukkan kembali.'
                );

                return response()->json(['status' => 'ok']);
            }

            $state['nama_rombongan'] = $text;
            $state['step'] = 'jumlah_wisatawan';

            $this->sendMessage(
                $chatId,
            "👥 Berapa jumlah wisatawan dalam rombongan Anda?"
            );

            } elseif (($state['step'] ?? '') === 'jumlah_wisatawan') {
                if (!ctype_digit($text) || (int) $text < 1) {
            $this->sendMessage(
                $chatId,
                'Jumlah wisatawan harus berupa angka minimal 1 orang. Silakan masukkan kembali.');
                    return response()->json(['status' => 'ok']);
                }

            $state['jumlah_wisatawan'] = (int) $text;
            $state['step'] = 'paket';

            Cache::put($key, $state, now()->addHours(24));

            $this->sendPackageOptions(
                $chatId,
                'pilihpaket_',
                'SILAKAN PILIH PAKET WISATA'
            );

            return response()->json(['status' => 'ok']);
        }

        Cache::put($key, $state, now()->addHours(24));

        return response()->json(['status' => 'ok']);
    }

    // ==========================================
    // MENAMPILKAN MENU UTAMA
    // ==========================================

    private function sendMainMenu($chatId, $nama)
    {
        
        $reply = "🌾 SELAMAT DATANG KEMBALI DI BOT DESA WISATA HANJELI!\n\n"
            . "Halo, {$nama}! Ada yang bisa saya bantu?\n\n"
            . "Silakan pilih menu yang tersedia di bawah ini.";

        $keyboard = [
            'inline_keyboard' => [
                [
                    [
                        'text' => 'ℹ️ Informasi Wisata',
                        'callback_data' => 'informasi',
                    ],
                    [
                        'text' => '📍 Lokasi & Rute',
                        'callback_data' => 'lokasi',
                    ],
                ],
                [
                    [
                            'text' => '📝 Pemesanan Wisata',
                        'callback_data' => 'pemesanan',
                    ],
                    [
                        'text' => '🎒 Informasi Paket',
                        'callback_data' => 'informasi_paket',
                    ],
                ],
                [
                    [
                        'text' => '📅 Cek Jadwal',
                        'callback_data' => 'jadwal',
                    ],
                    [
                        'text' => '📋 Riwayat Pesanan',
                        'callback_data' => 'riwayat',
                    ],
                ],
                [
                    [
                        'text' => '❓ Bantuan',
                        'callback_data' => 'bantuan',
                    ],
                ],
            ],
        ];

        $this->sendMessage($chatId, $reply, $keyboard);
    }
        // ==========================================
    // MENAMPILKAN DAFTAR PAKET
    // ==========================================

    private function sendPackageOptions(
        $chatId,
        $callbackPrefix,
        $title
    ) {
        $pakets = PaketWisata::orderBy('id_paket')->get();

        if ($pakets->isEmpty()) {
            $this->sendMessage(
                $chatId,
                'Maaf, belum ada paket wisata yang tersedia.'
            );

            return;
        }

        $buttons = [];
        
        foreach ($pakets as $paket) {
            $buttons[] = [[
                'text' => $paket->nama_paket
                    . ' - Rp'
                    . number_format((float) $paket->harga, 0, ',', '.'),

                'callback_data' => $callbackPrefix . $paket->id_paket,
            ]];
        }

        $this->sendMessage(
            $chatId,
            $title . "\n\nSilakan pilih paket untuk melihat informasi lengkapnya.",
            ['inline_keyboard' => $buttons]
        );
    }

    // ==========================================
    // MENAMPILKAN DETAIL PAKET
    // ==========================================

    private function sendPackageDetail($chatId, $idPaket, $forBooking = false)
    {
        $paket = PaketWisata::with('detailPaketWisata.layanan')
            ->find($idPaket);

        if (!$paket) {
            $this->sendMessage(
                $chatId,
                'Maaf, paket wisata tidak ditemukan.'
            );

            return;
        }

        $reply = "<b>🎒 DETAIL PAKET WISATA</b>\n\n";
        $reply .= "<b>" . e($paket->nama_paket) . "</b>\n\n";

        $reply .= "<b>DESKRIPSI</b>\n";
        $reply .= e($paket->deskripsi ?: 'Belum ada deskripsi paket.');
        $reply .= "\n\n";

        $reply .= "<b>HARGA PAKET PERORANG</b>\n";
        $reply .= 'Rp ' . number_format(
            (float) $paket->harga,
            0,
            ',',
            '.'
        );
         $reply .= "\n\n";

        $reply .= "<b>FASILITAS</b>\n";

        if (!empty($paket->fasilitas)) {
            $fasilitas = preg_split(
                '/\r\n|\r|\n/',
                trim($paket->fasilitas)
            );

            $nomor = 1;

            foreach ($fasilitas as $item) {
                $item = trim($item);

                if ($item !== '') {
                    $reply .= $nomor . '. ' . e($item) . "\n";
                    $nomor++;
                }
            }
        } else {
            $reply .= "Belum ada informasi fasilitas.\n";
        }

        $reply .= "\n";
        $reply .= "<b>LAYANAN DALAM PAKET</b>\n";

        if ($paket->detailPaketWisata->isNotEmpty()) {
            foreach ($paket->detailPaketWisata as $index => $detail) {
                $namaLayanan = $detail->layanan->nama_layanan
                    ?? 'Layanan tidak ditemukan';

                $reply .= ($index + 1) . '. ' . e($namaLayanan) . "\n";
            }
        } else {
            $reply .= "Belum ada layanan yang ditambahkan.\n";
        }

        if ($forBooking) {
            $reply .= "\nApakah Anda ingin memilih paket ini?";

            $keyboard = [
                'inline_keyboard' => [
                    [[
                        'text' => '✅ Pilih Paket Ini',
                        'callback_data' => 'konfirmasi_paket',
                    ]],
                    [[
                        'text' => '↩️ Batal',
                        'callback_data' => 'batal_pilih_paket',
                                   ]],
                ],
            ];

            $this->sendMessage(
                $chatId,
                $reply,
                $keyboard,
                'HTML'
            );

            return;
        }

        $this->sendMessage(
            $chatId,
            $reply,
            null,
            'HTML'
        );
    }

    // Menghitung pemakaian kuota dari data lama (id_jadwal) dan data baru (pivot).
    private function hitungKuotaTerpakai(JadwalKunjungan $jadwal)
    {
        return (int) Pemesanan::where('status_pemesanan', '!=', 'Dibatalkan')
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
    }

    // Memperbarui status tanpa membuka jadwal yang memang ditutup admin.
    private function perbaruiStatusJadwal(JadwalKunjungan $jadwal)
    {
        if ($jadwal->status_jadwal === 'Tutup') {
            return;
        }

        $kuotaTerpakai = $this->hitungKuotaTerpakai($jadwal);

        $jadwal->update([
            'status_jadwal' => $kuotaTerpakai >= (int) $jadwal->kuota
                ? 'Penuh'
                : 'Tersedia',
        ]);
    }

    private function sendScheduleOptions($chatId, PaketWisata $paket)
    {
        $state = Cache::get('pemesanan_' . $chatId);
        $jumlahWisatawan = (int) ($state['jumlah_wisatawan'] ?? 0);
        $durasi = max(1, (int) $paket->durasi);

        if ($jumlahWisatawan < 1) {
            $this->sendMessage($chatId, 'Sesi pemesanan tidak valid. Silakan mulai kembali.');
            return;
        }

        $jadwals = JadwalKunjungan::whereDate('tanggal', '>=', today())
            ->where('status_jadwal', '!=', 'Tutup')
            ->orderBy('tanggal')
            ->get();

        $buttons = [];

        foreach ($jadwals as $jadwalAwal) {
            $tersedia = true;

            for ($i = 0; $i < $durasi; $i++) {
                $tanggal = $jadwalAwal->tanggal->copy()
                    ->addDays($i)
                    ->toDateString();

                $jadwalHarian = JadwalKunjungan::whereDate('tanggal', $tanggal)
                    ->where('status_jadwal', '!=', 'Tutup')
                    ->first();

                if (!$jadwalHarian) {
                    $tersedia = false;
                    break;
                }

                $sisaKuota = (int) $jadwalHarian->kuota
                    - $this->hitungKuotaTerpakai($jadwalHarian);

                if ($sisaKuota < $jumlahWisatawan) {
                    $tersedia = false;
                    break;
                }
            }

            if ($tersedia) {
                $buttons[] = [[
                    'text' => '📅 ' . $jadwalAwal->tanggal->format('d-m-Y'),
                    'callback_data' => 'pilihjadwal_' . $jadwalAwal->id_jadwal,
                ]];
            }
        }

        if (empty($buttons)) {
            $this->sendMessage(
                $chatId,
                'Maaf, belum ada tanggal yang memiliki kuota cukup untuk paket '
                    . $paket->nama_paket . ' selama ' . $durasi . ' hari.'
            );
            return;
        }

        $this->sendMessage(
            $chatId,
            "✅ Paket berhasil dipilih!\n\n"
                . "🎒 Paket: {$paket->nama_paket}\n"
                . "📆 Durasi: {$durasi} hari\n\n"
                . "Silakan pilih tanggal mulai kunjungan.",
            ['inline_keyboard' => $buttons]
        );
    }

// ==========================================
// MENAMPILKAN PILIHAN LAYANAN TAMBAHAN
// ==========================================

private function sendAdditionalServiceOptions($chatId, array $state)
{
    $layanans = Layanan::with('satuanHarga')
        ->whereIn('id_satuan_harga', [1, 2])
        ->orderBy('nama_layanan')
        ->get()
        ->filter(function ($layanan) use ($state) {
            $satuan = trim($layanan->satuanHarga->nama_satuan ?? '');
            $isPerRombongan = mb_stripos($satuan, 'rombongan') !== false;
            $isPerOrang = mb_stripos($satuan, 'orang') !== false && !$isPerRombongan;

            if (($state['jenis_kedatangan'] ?? 'Rombongan') === 'Perorangan') {
                return $isPerOrang;
            }

            // Rombongan dapat memilih layanan per orang maupun per rombongan.
            return $isPerOrang || $isPerRombongan;
        });

    $reply = "🛎️ PILIH LAYANAN TAMBAHAN\n\n";
    $reply .= "Pilih layanan melalui tombol di bawah ini.\n";
    $reply .= "Harga dan satuan sudah tercantum pada setiap tombol.\n\n";

    $buttons = [];

    foreach ($layanans as $layanan) {
        $satuan = trim($layanan->satuanHarga->nama_satuan ?? 'Per Orang');
        $satuanSingkat = mb_stripos($satuan, 'rombongan') !== false
            ? 'Rombongan'
            : 'Orang';

        $harga = number_format(
            (float) $layanan->harga,
            0,
            ',',
            '.'
        );

        // Telegram membatasi teks tombol inline hingga 64 karakter.
        $labelTombol = $layanan->nama_layanan
            . ' - Rp' . $harga
            . ' / ' . $satuanSingkat;
        $labelTombol = mb_strimwidth($labelTombol, 0, 64, '…', 'UTF-8');

        $buttons[] = [[
            'text' => $labelTombol,
            'callback_data' => 'pilihlayanan_' . $layanan->id_layanan,
        ]];
    }

    if ($layanans->isEmpty()) {
        $reply .= "Saat ini belum ada layanan tambahan tersedia.\n\n";
    }

    $reply .= "Silakan pilih layanan yang diperlukan, atau tekan Lewati.";

    $buttons[] = [[
        'text' => '✅ Selesai Memilih',
        'callback_data' => 'selesai_layanan',
    ]];

    $buttons[] = [[
        'text' => '⏭️ Lewati',
        'callback_data' => 'lewati_layanan',
    ]];

    $this->sendMessage(
        $chatId,
        $reply,
        ['inline_keyboard' => $buttons]
    );
}


    // ==========================================
    // CEK JADWAL TERSEDIA
    // ==========================================

    private function sendAvailableSchedules($chatId)
    {
        $jadwals = JadwalKunjungan::whereDate('tanggal', '>=', today())
            ->where('status_jadwal', '!=', 'Tutup')
            ->orderBy('tanggal')
            ->get()
            ->filter(function ($jadwal) {
                return ((int) $jadwal->kuota - $this->hitungKuotaTerpakai($jadwal)) > 0;
            });

        if ($jadwals->isEmpty()) {
            $this->sendMessage(
                $chatId,
                "📅 JADWAL KUNJUNGAN DESA WISATA HANJELI\n\n"
                    . "Maaf, saat ini belum ada jadwal kunjungan yang tersedia.\n\n"
                    . "Silakan cek kembali di lain waktu."
            );

            return;
        }

        $reply = "📅 JADWAL KUNJUNGAN TERSEDIA\n";
        $reply .= "Desa Wisata Hanjeli\n\n";

        foreach ($jadwals as $index => $jadwal) {
            $tanggal = date('d-m-Y', strtotime($jadwal->tanggal));

            $sisaKuota = max(0, (int) $jadwal->kuota - $this->hitungKuotaTerpakai($jadwal));
            $reply .= ($index + 1) . '. ' . $tanggal . "\n";
            $reply .= "   Sisa kuota: {$sisaKuota} orang\n\n";
        }

        $reply .= "Untuk melakukan pemesanan, silakan pilih menu Pemesanan Wisata.";

        $this->sendMessage($chatId, $reply);
    }

   // ==========================================
    // NOTIFIKASI STATUS PEMBAYARAN KE WISATAWAN
    // ==========================================

    
public static function notifyPaymentStatus(Pembayaran $pembayaran)
{
    try {
        $pemesanan = Pemesanan::with([
            'wisatawan',
            'paketWisata',
            'jadwals',
        ])->find($pembayaran->id_pemesanan);

        if ($pemesanan) {
            $jadwalUtama = $pemesanan->jadwals->first()
                ?? JadwalKunjungan::find($pemesanan->id_jadwal);
            $pemesanan->setRelation('jadwalKunjungan', $jadwalUtama);
        }

        if (!$pemesanan || !$pemesanan->wisatawan) {
            return false;
        }

        $chatId = $pemesanan->wisatawan->telegram_chat_id;
        $token = config('services.telegram.bot_token');

        if (!$chatId || !$token) {
            return false;
        }

        $key = 'pemesanan_' . $chatId;
        $state = Cache::get($key, []);

        $state['id_pemesanan'] = $pemesanan->id_pemesanan;
        $state['id_pembayaran'] = $pembayaran->id_pembayaran;

        $nominal = number_format(
            (float) $pembayaran->nominal,
            0,
            ',',
            '.'
        );

        // PEMBAYARAN DITOLAK
        if ($pembayaran->status_pembayaran === 'Ditolak') {

            // Aktifkan kembali sesi pengiriman bukti pembayaran
            $state['step'] = 'bukti_pembayaran';

            Cache::put($key, $state, now()->addHours(24));

            $alasan = $pembayaran->alasan_penolakan
                ?: 'Alasan tidak tersedia.';

            if ($alasan === 'Alasan lainnya') {
                $alasan = $pembayaran->keterangan_penolakan
                         ?: 'Admin belum memberikan keterangan.';
            }

            $pesan = "❌ PEMBAYARAN BELUM DAPAT DIVERIFIKASI\n\n"
                . "Halo, {$pemesanan->wisatawan->nama}!\n\n"
                . "Bukti pembayaran untuk pemesanan "
                . "#{$pemesanan->id_pemesanan} belum dapat kami verifikasi.\n\n"
                . "💳 Metode: {$pembayaran->metode_pembayaran}\n"
                . "💰 Nominal: Rp{$nominal}\n\n"
                . "📌 ALASAN PENOLAKAN:\n"
                . $alasan . "\n\n"
                . "Silakan perbaiki bukti pembayaran Anda.\n\n"
                . "📸 Kirim ulang foto bukti pembayaran melalui chat ini.\n"
                . "Anda tidak perlu membuat pemesanan baru.\n\n"
                . "Terima kasih. 🌾";

        }

        // PEMBAYARAN TERVERIFIKASI
        elseif ($pembayaran->status_pembayaran === 'Terverifikasi') {

            $state['step'] = 'selesai';

            Cache::put($key, $state, now()->addHours(24));

            $pesan = "✅ PEMBAYARAN BERHASIL DIVERIFIKASI!\n\n"
                . "Halo, {$pemesanan->wisatawan->nama}!\n\n"
                . "Pembayaran untuk pemesanan "
                . "#{$pemesanan->id_pemesanan} berhasil diverifikasi oleh admin.\n\n"
                . "💳 Metode: {$pembayaran->metode_pembayaran}\n"
                . "💰 Nominal: Rp{$nominal}\n"
                . "📌 Status: Terverifikasi\n"
                . "📋 Status Pemesanan: Dikonfirmasi\n\n"
                . "E-ticket kunjungan Anda akan kami kirimkan dalam bentuk PDF.\n\n"
                . "Terima kasih telah melakukan pembayaran.\n"
                . "Kami tunggu kunjungan Anda di Desa Wisata Hanjeli! 🌾";

        } else {
            return false;
        }

        // KIRIM NOTIFIKASI TEKS KE TELEGRAM
        $response = Http::timeout(15)->post(
            'https://api.telegram.org/bot' . $token . '/sendMessage',
            [
                'chat_id' => $chatId,
                'text' => $pesan,
            ]
        );
        
        $pesanTerkirim = $response->successful()
            && $response->json('ok') === true;

        if (!$pesanTerkirim) {
            return false;
        }

        // KIRIM E-TICKET JIKA PEMBAYARAN TERVERIFIKASI
        if ($pembayaran->status_pembayaran === 'Terverifikasi') {

            $tiketTerkirim = self::sendETicket(
                $pembayaran,
                $chatId,
                $token
            );

            if (!$tiketTerkirim) {
                \Illuminate\Support\Facades\Log::error(
                    'GAGAL MENGIRIM E-TICKET',
                    [
                        'id_pemesanan' => $pemesanan->id_pemesanan,
                        'id_pembayaran' => $pembayaran->id_pembayaran,
                    ]
                );

                return false;
            }
        }

        return true;

    } catch (\Throwable $e) {

        report($e);

        \Illuminate\Support\Facades\Log::error(
            'NOTIFIKASI STATUS PEMBAYARAN GAGAL',
            [
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'error' => $e->getMessage(),
            ]
        );

        return false;
    }
}

// ==========================================
// MEMBUAT DAN MENGIRIM E-TICKET PDF
// ==========================================

private static function sendETicket(
    Pembayaran $pembayaran,
    $chatId,
    $token
) {
    try {

        // Ambil data pemesanan beserta relasinya
        $pemesanan = Pemesanan::with([
            'wisatawan',
            'paketWisata',
            'jadwals',
        ])->find($pembayaran->id_pemesanan);

        if ($pemesanan) {
            $jadwalUtama = $pemesanan->jadwals->first()
                ?? JadwalKunjungan::find($pemesanan->id_jadwal);
            $pemesanan->setRelation('jadwalKunjungan', $jadwalUtama);
        }

        if (
            !$pemesanan ||
            !$pemesanan->wisatawan ||
            !$pemesanan->paketWisata ||
            !$pemesanan->jadwalKunjungan
        ) {
            throw new \RuntimeException(
                'Data pemesanan atau relasi tidak lengkap.'
            );
        }

        if ($pembayaran->status_pembayaran !== 'Terverifikasi') {
            return false;
        }

        // Kode tiket unik berdasarkan ID pemesanan
        $kodeTiket = 'HANJELI-'
            . str_pad(
                $pemesanan->id_pemesanan,
                6,
                '0',
                STR_PAD_LEFT
            );

        // Membuat QR Code dalam format SVG
        $qrCode = QrCode::format('svg')
            ->size(220)
            ->margin(1)
            ->generate($kodeTiket);

        // Membuat dokumen PDF dari Blade
        $pdf = Pdf::loadView('pdf.e-ticket', [
            'pemesanan' => $pemesanan,
            'pembayaran' => $pembayaran,
             'kodeTiket' => $kodeTiket,
            'qrCode' => $qrCode,
        ])->setPaper('a4', 'portrait');

        $namaFile = 'E-Ticket-Hanjeli-'
            . $pemesanan->id_pemesanan
            . '.pdf';

        // Kirim PDF sebagai dokumen Telegram
       $response = Http::withOptions([
    'force_ip_resolve' => 'v4',
    'connect_timeout' => 30,
    'timeout' => 120,
])
    ->attach(
        'document',
        $pdf->output(),
        $namaFile
    )
    ->post(
        'https://api.telegram.org/bot'
            . $token
            . '/sendDocument',
        [
            'chat_id' => $chatId,
            'caption' =>
                "🎟️ E-TICKET DESA WISATA HANJELI\n\n"
                . "Kode Tiket: {$kodeTiket}\n"
                . "Kode Pemesanan: #{$pemesanan->id_pemesanan}\n\n"
                . "Simpan e-ticket ini dan tunjukkan kepada petugas saat kunjungan.\n\n"
                . "Terima kasih telah melakukan pemesanan di Desa Wisata Hanjeli! 🌾\n"
                . "Sampai jumpa pada kunjungan Anda."
            ,
        ]
    );

        $dokumenBerhasil = $response->successful()
            && $response->json('ok') === true;

        if (! $dokumenBerhasil) {
            return false;
        }

        // Setelah e-ticket terkirim, tampilkan kembali MENU UTAMA lengkap.
        // Tombol-tombol menggunakan callback yang sama dengan menu utama bot.
        $namaWisatawan = $pemesanan->wisatawan->nama ?: 'Wisatawan';
        $pesanMenuUtama = "🌾 SELAMAT DATANG KEMBALI DI BOT DESA WISATA HANJELI!\n\n"
            . "Halo, {$namaWisatawan}! Ada yang bisa saya bantu?\n\n"
            . "Silakan pilih menu yang tersedia di bawah ini.";

        $keyboardMenuUtama = [
            'inline_keyboard' => [
                [
                    [
                        'text' => 'ℹ️ Informasi Wisata',
                        'callback_data' => 'informasi',
                    ],
                    [
                        'text' => '📍 Lokasi & Rute',
                        'callback_data' => 'lokasi',
                    ],
                ],
                [
                    [
                        'text' => '📝 Pemesanan Wisata',
                        'callback_data' => 'pemesanan',
                    ],
                    [
                        'text' => '🎒 Informasi Paket',
                        'callback_data' => 'informasi_paket',
                    ],
                ],
                [
                    [
                        'text' => '📅 Cek Jadwal',
                        'callback_data' => 'jadwal',
                    ],
                    [
                        'text' => '📋 Riwayat Pesanan',
                        'callback_data' => 'riwayat',
                    ],
                ],
                [
                    [
                        'text' => '❓ Bantuan',
                        'callback_data' => 'bantuan',
                    ],
                ],
            ],
        ];

        Http::withOptions([
            'force_ip_resolve' => 'v4',
            'connect_timeout' => 15,
            'timeout' => 30,
        ])->post(
            'https://api.telegram.org/bot' . $token . '/sendMessage',
            [
                'chat_id' => $chatId,
                'text' => $pesanMenuUtama,
                'reply_markup' => $keyboardMenuUtama,
            ]
        );

        return true;

    } catch (\Throwable $e) {

        report($e);

        \Illuminate\Support\Facades\Log::error(
            'PROSES PEMBUATAN E-TICKET GAGAL',
            [
                'id_pembayaran' => $pembayaran->id_pembayaran,
                'error' => $e->getMessage(),
            ]
        );

        return false;
    }
}

    // ==========================================
    // MENGIRIM PESAN KE TELEGRAM
    // ==========================================

    private function sendMessage($chatId, $text, $keyboard = null, $parseMode = null)
    {
        $data = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        if ($keyboard) {
            $data['reply_markup'] = $keyboard;
        }

        if ($parseMode) {
            $data['parse_mode'] = $parseMode;
        }

        return Http::post(
            'https://api.telegram.org/bot'
                . config('services.telegram.bot_token')
                . '/sendMessage',
            $data
        );
    }

    // ==========================================
    // MENGIRIM FOTO QRIS KE TELEGRAM
    // ==========================================

    private function sendPhoto($chatId, $photoPath, $caption = null)
    {
        if (!file_exists($photoPath)) {
            $this->sendMessage(
                $chatId,
                'Maaf, gambar QRIS tidak ditemukan.'
            );

            return;
        }

        return Http::attach(
            'photo',
            file_get_contents($photoPath),
            basename($photoPath)
        )->post(
            'https://api.telegram.org/bot'
              . config('services.telegram.bot_token')
                . '/sendPhoto',
            [
                'chat_id' => $chatId,
                'caption' => $caption,
            ]
        );
    }
        // ==========================================
    // MENAMPILKAN RIWAYAT PEMESANAN WISATAWAN
    // ==========================================

    private function sendBookingHistory($chatId)
    {
        $wisatawan = Wisatawan::where(
            'telegram_chat_id',
            (string) $chatId
        )->first();

        if (!$wisatawan) {
            $this->sendMessage(
                $chatId,
                'Data wisatawan tidak ditemukan. Silakan ketik /start.'
            );
            return;
        }

        $pemesanans = Pemesanan::with([
            'paketWisata',
            'jadwals',
            'pembayaran',
        ])
            ->where('id_wisatawan', $wisatawan->id_wisatawan)
            ->orderByDesc('tanggal_pesan')
            ->orderByDesc('id_pemesanan')
            ->get();

        if ($pemesanans->isEmpty()) {
            $this->sendMessage(
                $chatId,
                "📋 RIWAYAT PEMESANAN\n\n"
                . "Anda belum memiliki riwayat pemesanan di Desa Wisata Hanjeli."
            );
            return;
        }

        $reply = "📋 RIWAYAT PEMESANAN ANDA\n";
        $reply .= "Halo, {$wisatawan->nama}!\n\n";

        foreach ($pemesanans as $pemesanan) {
            $pembayaran = $pemesanan->pembayaran;
            $jadwalUtama = $pemesanan->jadwals->first()
                ?? JadwalKunjungan::find($pemesanan->id_jadwal);

            $tanggalPemesanan = $pemesanan->tanggal_pesan
                ? date('d-m-Y', strtotime($pemesanan->tanggal_pesan))
                : '-';
            $tanggalKunjungan = $pemesanan->jadwals->isNotEmpty()
                ? $pemesanan->jadwals->sortBy('tanggal')->map(fn ($jadwal) => $jadwal->tanggal->format('d-m-Y'))->implode(', ')
                : ($jadwalUtama?->tanggal ? $jadwalUtama->tanggal->format('d-m-Y') : '-');

            $namaPaket = $pemesanan->paketWisata?->nama_paket
                ?? 'Tidak tersedia';

            $statusPembayaran = $pembayaran->status_pembayaran
                ?? 'Belum ada pembayaran';

            $metodePembayaran = $pembayaran->metode_pembayaran ?? '-';

            $reply .= "━━━━━━━━━━━━━━━━━━\n";
            $reply .= "📌 PESANAN #" . $pemesanan->id_pemesanan . "\n\n";
            $reply .= "👥 Rombongan: {$pemesanan->nama_rombongan}\n";
            $reply .= "🎒 Paket: {$namaPaket}\n";
            $reply .= "📝 Tanggal Pemesanan: {$tanggalPemesanan}\n";
            $reply .= "📅 Tanggal Kunjungan: {$tanggalKunjungan}\n";
            $reply .= "👤 Jumlah Wisatawan: {$pemesanan->jumlah_wisatawan} orang\n";
            $reply .= "💰 Total Biaya: Rp"
                . number_format((float) $pemesanan->total_biaya, 0, ',', '.') . "\n";
            $reply .= "💳 Metode Pembayaran: {$metodePembayaran}\n";
            $reply .= "📍 Status Pemesanan: {$pemesanan->status_pemesanan}\n";
            $reply .= "💵 Status Pembayaran: {$statusPembayaran}\n\n";
        }

        $reply .= "━━━━━━━━━━━━━━━━━━\n";
        $reply .= "Terima kasih telah menggunakan Bot Desa Wisata Hanjeli! 🌾";

        $this->sendMessage($chatId, $reply);
    }
}
     