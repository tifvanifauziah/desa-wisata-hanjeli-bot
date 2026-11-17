<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class TelegramBotController extends Controller
{
       public function webhook(Request $request)
    {
        $message = $request->input('message');
        $callback = $request->input('callback_query');

        if ($callback) {
            $chatId = $callback['message']['chat']['id'];
            $menu = $callback['data'];

            Http::post(
                'https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/answerCallbackQuery',
                [
                    'callback_query_id' => $callback['id'],
                ]
            );

            $reply = match ($menu) {
                'informasi' => "🌾 DESA WISATA HANJELI 🌾\n\nDesa Wisata Hanjeli merupakan destinasi wisata edukasi yang mengenalkan potensi tanaman hanjeli sebagai pangan lokal.\n\nDi sini pengunjung dapat mengenal pertanian, belajar mengolah hasil hanjeli, mengikuti kegiatan edukasi, serta menikmati pengalaman wisata berbasis budaya dan kehidupan masyarakat desa.\n\nSilakan pilih menu lainnya untuk mengetahui informasi lebih lanjut.",
                'lokasi' => 'Informasi lokasi Desa Wisata Hanjeli akan segera tersedia.',
                'pemesanan' => 'Silakan lanjutkan proses pemesanan wisata.',
                'jadwal' => 'Silakan pilih jadwal kunjungan yang tersedia.',
                'pembayaran' => 'Berikut informasi pembayaran pemesanan wisata.',
                'riwayat' => 'Berikut riwayat pemesanan Anda.',
                'admin' => 'Silakan hubungi admin Desa Wisata Hanjeli.',
                'bantuan' => 'Silakan pilih menu yang ingin Anda gunakan.',
                default => 'Maaf, menu tidak ditemukan.',
            };

            $this->sendMessage($chatId, $reply);

            return response()->json(['status' => 'ok']);
        }

        if (!$message) {
            return response()->json(['status' => 'ok']);
        }

        $chatId = $message['chat']['id'];
        $text = strtolower(trim($message['text'] ?? ''));

        if ($text === '/start') {
            $reply = "Halo! Selamat datang di Bot Desa Wisata Hanjeli 🌾\n\nAda yang bisa saya bantu? Silakan pilih menu di bawah ini.";

            $keyboard = [
                'inline_keyboard' => [
                    [
                        ['text' => 'Informasi Wisata', 'callback_data' => 'informasi'],
                        ['text' => 'Lokasi & Rute', 'callback_data' => 'lokasi'],
                    ],
                    [
                        ['text' => 'Pemesanan Wisata', 'callback_data' => 'pemesanan'],
                        ['text' => 'Cek Jadwal', 'callback_data' => 'jadwal'],
                    ],
                    [
                        ['text' => 'Pembayaran', 'callback_data' => 'pembayaran'],
                        ['text' => 'Riwayat Pesanan', 'callback_data' => 'riwayat'],
                    ],
                    [
                        ['text' => 'Hubungi Admin', 'callback_data' => 'admin'],
                        ['text' => 'Bantuan', 'callback_data' => 'bantuan'],
                    ],
                ],
            ];

            $this->sendMessage($chatId, $reply, $keyboard);
        } else {
            $this->sendMessage(
                $chatId,
                'Maaf, silakan gunakan tombol menu yang tersedia untuk memilih layanan kami.'
            );
        }

        return response()->json(['status' => 'ok']);
    }

    private function sendMessage($chatId, $text, $keyboard = null)
    {
        $data = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        if ($keyboard) {
            $data['reply_markup'] = $keyboard;
        }

        return Http::post(
            'https://api.telegram.org/bot' . config('services.telegram.bot_token') . '/sendMessage',
            $data
        );
    }
}